<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $tables = ['categories', 'suppliers', 'products', 'shops', 'stock_logs', 'ledgers', 'payments'];

        foreach ($tables as $table) {
            Schema::table($table, function (Blueprint $table) {
                $table->unsignedBigInteger('user_id')->nullable()->after('id');
                $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            });
        }
    }

    public function down(): void
    {
        $tables = ['categories', 'suppliers', 'products', 'shops', 'stock_logs', 'ledgers', 'payments'];

        foreach ($tables as $table) {
            Schema::table($table, function (Blueprint $blueprint) use ($table) {
                $blueprint->dropForeign([$table . '_user_id_foreign' ?? 'user_id']);
                $blueprint->dropColumn('user_id');
            });
        }
    }
};
