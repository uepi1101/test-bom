<?php

namespace App\Http\Controllers;

use App\Models\Part;
use App\Models\Bom;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BomController extends Controller
{
    // 一覧画面（在庫表・部品表・発注表をすべて表示）
    public function index()
    {
        $parts = Part::all();
        $boms = Bom::latest()->get();
        $orders = Order::where('status', 'pending')->latest()->get();

        return view('bom.index', compact('parts', 'boms', 'orders'));
    }

    // 部品表に登録 → 在庫引き算 → 足りない分を発注表へ
    public function store(Request $request)
    {
        $validated = $request->validate([
            'model_number' => 'required|string|max:255',
            'required_quantity' => 'required|integer|min:1',
            'name' => 'nullable|string|max:255',
            'maker' => 'nullable|string|max:255',
        ]);

        DB::transaction(function () use ($validated) {
            $modelNumber = $validated['model_number'];
            $requiredQty = $validated['required_quantity'];

            // 1. 在庫表から型式で検索（同時操作によるズレを防ぐためロック）
            $part = Part::where('model_number', $modelNumber)->lockForUpdate()->first();

            $partName = $part ? $part->name : ($validated['name'] ?? '未登録部品');
            $partMaker = $part ? $part->maker : ($validated['maker'] ?? '不明');

            $deductedQty = 0;
            $orderedQty = 0;

            // 2. 在庫計算と発注表への振り分け
            if ($part) {
                if ($part->quantity >= $requiredQty) {
                    // 在庫が足りる場合：在庫から引き算のみ
                    $deductedQty = $requiredQty;
                    $part->decrement('quantity', $deductedQty);
                } else {
                    // 在庫が足りない場合：ある分だけ引き、不足分を発注表へ
                    $deductedQty = $part->quantity;
                    $orderedQty = $requiredQty - $part->quantity;
                    $part->update(['quantity' => 0]);

                    $this->addToOrder($modelNumber, $partName, $partMaker, $orderedQty);
                }
            } else {
                // 在庫表に型式そのものが存在しない場合：必要数すべてを発注表へ
                $orderedQty = $requiredQty;
                $this->addToOrder($modelNumber, $partName, $partMaker, $orderedQty);
            }

            // 3. 部品表（BOM）に記録
            Bom::create([
                'model_number' => $modelNumber,
                'name' => $partName,
                'maker' => $partMaker,
                'required_quantity' => $requiredQty,
                'deducted_quantity' => $deductedQty,
                'ordered_quantity' => $orderedQty,
            ]);
        });

        return redirect()->route('bom.index')->with('success', '部品表に登録し、在庫と発注表を更新しました。');
    }

    // 部品表クリア：在庫を引き算前に戻し、部品表と未発注の発注表を全クリア（メッセージなし）
    public function clear()
    {
        DB::transaction(function () {
            $boms = Bom::lockForUpdate()->get();

            foreach ($boms as $bom) {
                // 1. 在庫表の引き算分を戻す
                if ($bom->deducted_quantity > 0) {
                    $part = Part::where('model_number', $bom->model_number)->lockForUpdate()->first();
                    if ($part) {
                        $part->increment('quantity', $bom->deducted_quantity);
                    }
                }
            }

            // 2. 部品表と未発注の発注表をクリア
            Bom::query()->delete();
            Order::where('status', 'pending')->delete();
        });

        return redirect()->route('bom.index');
    }

    // 発注表への追加（すでに同じ型式の未発注データがあれば合算）
    private function addToOrder(string $modelNumber, string $name, string $maker, int $quantity): void
    {
        $order = Order::where('model_number', $modelNumber)
            ->where('status', 'pending')
            ->lockForUpdate()
            ->first();

        if ($order) {
            $order->increment('shortage_quantity', $quantity);
        } else {
            Order::create([
                'model_number' => $modelNumber,
                'name' => $name,
                'maker' => $maker,
                'shortage_quantity' => $quantity,
                'status' => 'pending',
            ]);
        }
    }
}