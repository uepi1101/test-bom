<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('model_number'); // 型式
            $table->string('name')->nullable(); // 部品名
            $table->string('maker')->nullable(); // メーカ
            $table->integer('shortage_quantity'); // 不足数（発注すべき個数）
            $table->string('status')->default('pending'); // 状態（pending:未発注, ordered:発注済）
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};