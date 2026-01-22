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
        Schema::table('orders', function (Blueprint $table) {
            // Add index for order_number for faster webhook lookups
            $table->index('order_number');
            
            // Add index for payment_status for faster queries
            $table->index('payment_status');
            
            // Add index for webhook signature for idempotency checks
            $table->index('last_webhook_signature');
            
            // Add composite index for webhook processing
            $table->index(['order_number', 'payment_status']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropIndex(['order_number']);
            $table->dropIndex(['payment_status']);
            $table->dropIndex(['last_webhook_signature']);
            $table->dropIndex(['order_number', 'payment_status']);
        });
    }
};
