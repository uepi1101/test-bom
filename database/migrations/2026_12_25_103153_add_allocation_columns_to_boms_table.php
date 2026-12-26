<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('boms', function (Blueprint $table) {
            $table->integer('deducted_quantity')->default(0)->after('required_quantity');
            $table->integer('ordered_quantity')->default(0)->after('deducted_quantity');
        });
    }

    public function down(): void
    {
        Schema::table('boms', function (Blueprint $table) {
            $table->dropColumn(['deducted_quantity', 'ordered_quantity']);
        });
    }
};