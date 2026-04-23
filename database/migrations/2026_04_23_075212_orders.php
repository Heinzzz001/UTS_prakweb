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
        Schema::create('orders', function (Blueprint $table) {
        $table->id();
        $table->foreignId('customer_id')->constrained(
            table : 'customers',
            column: 'id',
            indexName: 'customers_orders_id'
        )->onUpdate('cascade')->onDelete('retrict');
        $table->date('order_date');
        $table->string('total_price');
        $table->string('status');
        $table->date('created_at');
        $table->date('updated_at');
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
