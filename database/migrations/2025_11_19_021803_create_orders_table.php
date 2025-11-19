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
            $table->uuid('id')->primary();
            $table->uuid('user_id');
            $table->string('order_number', 50)->unique();
            $table->decimal('total_amount', 12, 2);
            $table->decimal('shipping_cost', 12, 2);
            $table->enum('status', ['pending','paid','packed','shipped','delivered','canceled'])->default('pending');
            $table->enum('payment_method', ['qris','bank_transfer','ewallet']);
            $table->uuid('shipping_address_id')->nullable();
            $table->timestamps();
            $table->foreign('user_id')->references('id')->on('users');
            $table->foreign('shipping_address_id')->references('id')->on('shipping_addresses');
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
