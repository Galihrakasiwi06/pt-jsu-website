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
        Schema::create('payment_audit_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained()->onDelete('cascade');
            $table->string('old_payment_status')->nullable();
            $table->string('new_payment_status');
            $table->string('old_order_status')->nullable();
            $table->string('new_order_status');
            $table->string('webhook_signature')->nullable();
            $table->timestamp('processed_at');
            $table->integer('processing_duration_ms')->nullable();
            $table->json('webhook_data')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payment_audit_logs');
    }
};
