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
            $table->timestamp('webhook_processed_at')->nullable()->after('paid_at');
            $table->timestamp('payment_confirmed_at')->nullable()->after('webhook_processed_at');
            $table->string('last_webhook_signature')->nullable()->after('payment_confirmed_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn(['webhook_processed_at', 'payment_confirmed_at', 'last_webhook_signature']);
        });
    }
};
