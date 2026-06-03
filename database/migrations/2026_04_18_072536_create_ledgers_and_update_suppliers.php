<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Add balance to suppliers
        Schema::table('suppliers', function (Blueprint $table) {
            $table->decimal('balance', 15, 2)->default(0)->after('address');
        });

        // Create ledgers table
        Schema::create('ledgers', function (Blueprint $table) {
            $table->id();
            $table->string('type'); // 'shop' or 'supplier'
            $table->unsignedBigInteger('reference_id'); // shop_id or supplier_id
            $table->string('transaction_type'); // 'debit' or 'credit'
            $table->decimal('amount', 15, 2);
            $table->date('date');
            $table->string('note')->nullable();
            $table->decimal('running_balance', 15, 2)->default(0);
            $table->timestamps();
            
            $table->index(['type', 'reference_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ledgers');
        Schema::table('suppliers', function (Blueprint $table) {
            $table->dropColumn('balance');
        });
    }
};
