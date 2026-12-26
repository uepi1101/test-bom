<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('boms', function (Blueprint $table) {
            $table->id();
            $table->string('model_number'); // 型式
            $table->string('name')->nullable(); // 部品名（入力補助用）
            $table->string('maker')->nullable(); // メーカ（入力補助用）
            $table->integer('required_quantity'); // 必要個数
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('boms');
    }
};