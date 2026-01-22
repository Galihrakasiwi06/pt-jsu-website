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
            // Add new fields for manual entry
            $table->boolean('is_manual_entry')->default(false)->after('order_status');
            $table->text('manual_entry_notes')->nullable()->after('is_manual_entry');
            $table->foreignId('created_by')->nullable()->constrained('users')->onDelete('set null')->after('manual_entry_notes');
            
            // Update payment_method enum to include new options
            $table->enum('payment_method', ['qris', 'cash', 'transfer', 'other'])->default('qris')->change();
            
            // Make QRIS fields nullable
            $table->string('qris_merchant_name')->nullable()->change();
            $table->string('qris_nmid')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropForeign(['created_by']);
            $table->dropColumn(['is_manual_entry', 'manual_entry_notes', 'created_by']);
            
            // Revert payment_method enum
            $table->enum('payment_method', ['qris'])->default('qris')->change();
            
            // Revert QRIS fields to not nullable
            $table->string('qris_merchant_name')->nullable(false)->change();
            $table->string('qris_nmid')->nullable(false)->change();
        });
    }
};
