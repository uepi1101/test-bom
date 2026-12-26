<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>部品・在庫・発注管理</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root {
            --bg-gray: #64748b;
            --bg-card: #0c1017;
            --bg-table: #06080c;
            --text-main: #f8fafc;
            --text-muted: #94a3b8;
        }
        body {
            background: var(--bg-gray);
            color: var(--text-main);
            font-family: "Segoe UI", "Hiragino Kaku Gothic ProN", Meiryo, sans-serif;
            min-height: 100vh;
        }
        .app-shell {
            max-width: 1320px;
        }
        .page-title {
            text-shadow: 0 2px 8px rgba(0, 0, 0, 0.35);
        }
        .panel {
            background: var(--bg-card);
            border: 1px solid #1e293b;
            border-radius: 12px;
        }
        .panel-order {
            border: 1px solid #ef4444;
            border-left: 6px solid #ef4444;
            box-shadow: 0 10px 28px rgba(0, 0, 0, 0.35);
        }
        .panel-stock {
            border: 1px solid #38bdf8;
            border-left: 6px solid #38bdf8;
            box-shadow: 0 10px 28px rgba(0, 0, 0, 0.35);
        }
        .panel-bom {
            border: 1px solid #34d399;
            border-left: 6px solid #34d399;
            box-shadow: 0 10px 28px rgba(0, 0, 0, 0.35);
        }
        .mono {
            font-family: ui-monospace, SFMono-Regular, Menlo, Consolas, monospace;
            font-size: 0.9em;
        }
        .num {
            text-align: right;
            font-variant-numeric: tabular-nums;
            white-space: nowrap;
        }
        .form-control {
            background: #05070a;
            border: 1px solid #334155;
            color: #f8fafc;
        }
        .form-control:focus {
            background: #05070a;
            border-color: #38bdf8;
            color: #ffffff;
            box-shadow: 0 0 0 0.2rem rgba(56, 189, 248, 0.25);
        }
        .form-control::placeholder {
            color: #64748b;
        }
        .table-scroll {
            max-height: 380px;
            overflow-y: auto;
            border-radius: 8px;
            background: var(--bg-table);
        }
        .table-scroll-order {
            border: 1px solid rgba(239, 68, 68, 0.55);
        }
        .table-scroll-stock {
            border: 1px solid rgba(56, 189, 248, 0.55);
        }
        .table-scroll-bom {
            border: 1px solid rgba(52, 211, 153, 0.55);
        }
        .table-scroll thead th {
            position: sticky;
            top: 0;
            z-index: 2;
        }
        .table {
            --bs-table-bg: transparent;
            --bs-table-color: #f8fafc;
            --bs-table-hover-color: #ffffff;
        }
        .table th {
            font-size: 0.84rem;
            font-weight: 700;
            letter-spacing: 0.04em;
            white-space: nowrap;
        }
        .table td {
            vertical-align: middle;
            font-size: 0.95rem;
        }
        .thead-order th {
            background: #991b1b !important;
            color: #ffffff !important;
            border-bottom: 2px solid #f87171 !important;
        }
        .table-order tbody tr {
            border-bottom: 1px solid rgba(248, 113, 113, 0.22);
        }
        .table-order tbody tr:hover {
            background: rgba(239, 68, 68, 0.16) !important;
        }
        .thead-stock th {
            background: #0369a1 !important;
            color: #ffffff !important;
            border-bottom: 2px solid #38bdf8 !important;
        }
        .table-stock tbody tr {
            border-bottom: 1px solid rgba(56, 189, 248, 0.20);
        }
        .table-stock tbody tr:hover {
            background: rgba(56, 189, 248, 0.14) !important;
        }
        .thead-bom th {
            background: #047857 !important;
            color: #ffffff !important;
            border-bottom: 2px solid #34d399 !important;
        }
        .table-bom tbody tr {
            border-bottom: 1px solid rgba(52, 211, 153, 0.20);
        }
        .table-bom tbody tr:hover {
            background: rgba(52, 211, 153, 0.14) !important;
        }
        .row-zero td {
            background: rgba(220, 38, 38, 0.25) !important;
        }
    </style>
</head>
<body class="py-4 px-3 px-md-4">
    <div class="container app-shell">
        <!-- ヘッダー -->
        <div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-4">
            <div>
                <div class="text-uppercase small fw-bold page-title" style="color: #e0f2fe;">BOM / Inventory / Procurement</div>
                <h1 class="h3 fw-bold mb-0 text-white page-title">部品表・在庫表・発注表 システム</h1>
            </div>
            <div class="d-flex flex-wrap gap-2 small">
                <span class="badge" style="background: #991b1b; color: #fff;">赤：発注表</span>
                <span class="badge" style="background: #0369a1; color: #fff;">青：在庫表</span>
                <span class="badge" style="background: #047857; color: #fff;">緑：部品表</span>
            </div>
        </div>

        @if(session('success'))
            <div class="alert alert-success border-0 rounded-3 mb-4">
                {{ session('success') }}
            </div>
        @endif

        <!-- 入力フォーム -->
        <div class="panel p-4 mb-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h2 class="h6 fw-bold mb-0 text-white">部品表に登録（在庫引き当て・不足分は自動発注）</h2>
                <span class="badge bg-black border border-secondary text-light">部品名 / 型式 / メーカ / 個数</span>
            </div>
            <form action="{{ route('bom.store') }}" method="POST" class="row g-3">
                @csrf
                <div class="col-md-3">
                    <label class="form-label small fw-semibold text-light">型式 <span class="text-danger">*</span></label>
                    <input type="text" name="model_number" class="form-control mono" required placeholder="例: RES-100">
                </div>
                <div class="col-md-2">
                    <label class="form-label small fw-semibold text-light">必要個数 <span class="text-danger">*</span></label>
                    <input type="number" name="required_quantity" class="form-control" min="1" required placeholder="10">
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-semibold text-light">部品名（未登録時）</label>
                    <input type="text" name="name" class="form-control" placeholder="在庫にあれば自動取得">
                </div>
                <div class="col-md-2">
                    <label class="form-label small fw-semibold text-light">メーカ（未登録時）</label>
                    <input type="text" name="maker" class="form-control" placeholder="在庫にあれば自動取得">
                </div>
                <div class="col-md-2 d-flex align-items-end">
                    <button type="submit" class="btn btn-light w-100 fw-bold text-dark">
                        登録・引当
                    </button>
                </div>
            </form>
        </div>

        <!-- 発注表（赤） -->
        <div class="panel panel-order p-4 mb-4">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                <div class="d-flex align-items-center gap-2">
                    <span class="badge rounded-pill" style="background: #dc2626; color: #fff;">要手配</span>
                    <h2 class="h4 fw-bold mb-0" style="color: #fca5a5;">発注表</h2>
                </div>
                <div class="small text-light">
                    合計発注数: <strong class="fs-6" style="color: #f87171;">{{ number_format($orders->sum('shortage_quantity')) }} 個</strong>
                </div>
            </div>

            <div class="table-scroll table-scroll-order">
                <table class="table table-order mb-0">
                    <thead class="thead-order">
                        <tr>
                            <th>部品名</th>
                            <th>型式</th>
                            <th>メーカ</th>
                            <th class="num">個数</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($orders as $order)
                            <tr>
                                <td class="fw-semibold text-white">{{ $order->name }}</td>
                                <td class="mono" style="color: #fca5a5;">{{ $order->model_number }}</td>
                                <td class="text-light">{{ $order->maker }}</td>
                                <td class="num fw-bold" style="color: #f87171;">{{ number_format($order->shortage_quantity) }} 個</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center py-4" style="color: var(--text-muted);">
                                    現在、発注が必要な部品はありません。
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- 在庫表（青） & 部品表（緑） -->
        <div class="row g-4">
            <!-- 在庫表 -->
            <div class="col-lg-6">
                <div class="panel panel-stock p-4 h-100">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div class="d-flex align-items-center gap-2">
                            <span class="badge rounded-pill" style="background: #0284c7; color: #fff;">現在庫</span>
                            <h2 class="h4 fw-bold mb-0" style="color: #7dd3fc;">在庫表</h2>
                        </div>
                        <div class="small text-light">
                            総在庫: <strong class="fs-6" style="color: #38bdf8;">{{ number_format($parts->sum('quantity')) }} 個</strong>
                        </div>
                    </div>

                    <div class="table-scroll table-scroll-stock">
                        <table class="table table-stock mb-0">
                            <thead class="thead-stock">
                                <tr>
                                    <th>部品名</th>
                                    <th>型式</th>
                                    <th>メーカ</th>
                                    <th class="num">個数</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($parts as $part)
                                    <tr class="{{ $part->quantity == 0 ? 'row-zero' : '' }}">
                                        <td class="fw-semibold text-white">{{ $part->name }}</td>
                                        <td class="mono" style="color: #7dd3fc;">{{ $part->model_number }}</td>
                                        <td class="text-light">{{ $part->maker }}</td>
                                        <td class="num">
                                            @if($part->quantity == 0)
                                                <span class="badge" style="background: #dc2626; color: #fff;">0 個（欠品）</span>
                                            @elseif($part->quantity <= 5)
                                                <span class="fw-bold" style="color: #fde047;">{{ number_format($part->quantity) }} 個</span>
                                            @else
                                                <span class="fw-semibold text-white">{{ number_format($part->quantity) }} 個</span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center py-4" style="color: var(--text-muted);">
                                            在庫データがありません。
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- 部品表 -->
            <div class="col-lg-6">
                <div class="panel panel-bom p-4 h-100">
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                        <div class="d-flex align-items-center gap-2">
                            <span class="badge rounded-pill" style="background: #059669; color: #fff;">引当履歴</span>
                            <h2 class="h4 fw-bold mb-0" style="color: #6ee7b7;">部品表</h2>
                        </div>
                        <form action="{{ route('bom.clear') }}"
                              method="POST"
                              onsubmit="return confirm('部品表と発注表をクリアし、在庫を引き算前の状態に戻しますか？');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-outline-danger btn-sm fw-semibold">
                                部品表クリア
                            </button>
                        </form>
                    </div>

                    <div class="table-scroll table-scroll-bom">
                        <table class="table table-bom mb-0">
                            <thead class="thead-bom">
                                <tr>
                                    <th>部品名</th>
                                    <th>型式</th>
                                    <th>メーカ</th>
                                    <th class="num">個数</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($boms as $bom)
                                    <tr>
                                        <td class="fw-semibold text-white">{{ $bom->name }}</td>
                                        <td class="mono" style="color: #6ee7b7;">{{ $bom->model_number }}</td>
                                        <td class="text-light">{{ $bom->maker }}</td>
                                        <td class="num fw-semibold text-white">{{ number_format($bom->required_quantity) }} 個</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center py-4" style="color: var(--text-muted);">
                                            部品表は空です。
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>