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
        // Products table indexes for performance
        Schema::table('products', function (Blueprint $table) {
            $table->index(['category', 'is_active'], 'idx_products_category_active');
            $table->index(['is_active', 'created_at'], 'idx_products_active_created');
            $table->index('stock_threshold', 'idx_products_stock_threshold');
            $table->index('price', 'idx_products_price');
        });

        // Orders table indexes for performance
        Schema::table('orders', function (Blueprint $table) {
            $table->index(['payment_status', 'order_status'], 'idx_orders_payment_order_status');
            $table->index(['payment_status', 'created_at'], 'idx_orders_payment_created');
            $table->index(['order_status', 'created_at'], 'idx_orders_status_created');
            $table->index('paid_at', 'idx_orders_paid_at');
            $table->index('created_by', 'idx_orders_created_by');
        });

        // Stock batches table indexes for performance
        Schema::table('stock_batches', function (Blueprint $table) {
            $table->index(['product_id', 'quantity'], 'idx_stock_batches_product_quantity');
            $table->index(['product_id', 'expiry_date'], 'idx_stock_batches_product_expiry');
            $table->index(['expiry_date', 'quantity'], 'idx_stock_batches_expiry_quantity');
            $table->index(['entry_date', 'quantity'], 'idx_stock_batches_entry_quantity');
            $table->index('package_size', 'idx_stock_batches_package_size');
        });

        // Check if notifications table exists before adding indexes
        if (Schema::hasTable('notifications')) {
            Schema::table('notifications', function (Blueprint $table) {
                $table->index(['user_id', 'is_read'], 'idx_notifications_user_read');
                $table->index(['type', 'is_read'], 'idx_notifications_type_read');
                $table->index(['user_id', 'type', 'is_read'], 'idx_notifications_user_type_read');
                $table->index('created_at', 'idx_notifications_created_at');
            });
        }

        // Check if stock_reports table exists before adding indexes
        if (Schema::hasTable('stock_reports')) {
            Schema::table('stock_reports', function (Blueprint $table) {
                $table->index(['product_id', 'status'], 'idx_stock_reports_product_status');
                $table->index(['reported_by', 'status'], 'idx_stock_reports_reporter_status');
                $table->index(['status', 'created_at'], 'idx_stock_reports_status_created');
                $table->index('report_type', 'idx_stock_reports_type');
            });
        }

        // Check if order_items table exists before adding indexes
        if (Schema::hasTable('order_items')) {
            Schema::table('order_items', function (Blueprint $table) {
                $table->index(['order_id', 'product_id'], 'idx_order_items_order_product');
                $table->index('product_id', 'idx_order_items_product');
            });
        }

        // Check if users table exists and add performance indexes
        if (Schema::hasTable('users')) {
            Schema::table('users', function (Blueprint $table) {
                $table->index(['role', 'created_at'], 'idx_users_role_created');
                $table->index('role', 'idx_users_role');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Products table indexes
        Schema::table('products', function (Blueprint $table) {
            $table->dropIndex('idx_products_category_active');
            $table->dropIndex('idx_products_active_created');
            $table->dropIndex('idx_products_stock_threshold');
            $table->dropIndex('idx_products_price');
        });

        // Orders table indexes
        Schema::table('orders', function (Blueprint $table) {
            $table->dropIndex('idx_orders_payment_order_status');
            $table->dropIndex('idx_orders_payment_created');
            $table->dropIndex('idx_orders_status_created');
            $table->dropIndex('idx_orders_paid_at');
            $table->dropIndex('idx_orders_created_by');
        });

        // Stock batches table indexes
        Schema::table('stock_batches', function (Blueprint $table) {
            $table->dropIndex('idx_stock_batches_product_quantity');
            $table->dropIndex('idx_stock_batches_product_expiry');
            $table->dropIndex('idx_stock_batches_expiry_quantity');
            $table->dropIndex('idx_stock_batches_entry_quantity');
            $table->dropIndex('idx_stock_batches_package_size');
        });

        // Notifications table indexes
        if (Schema::hasTable('notifications')) {
            Schema::table('notifications', function (Blueprint $table) {
                $table->dropIndex('idx_notifications_user_read');
                $table->dropIndex('idx_notifications_type_read');
                $table->dropIndex('idx_notifications_user_type_read');
                $table->dropIndex('idx_notifications_created_at');
            });
        }

        // Stock reports table indexes
        if (Schema::hasTable('stock_reports')) {
            Schema::table('stock_reports', function (Blueprint $table) {
                $table->dropIndex('idx_stock_reports_product_status');
                $table->dropIndex('idx_stock_reports_reporter_status');
                $table->dropIndex('idx_stock_reports_status_created');
                $table->dropIndex('idx_stock_reports_type');
            });
        }

        // Order items table indexes
        if (Schema::hasTable('order_items')) {
            Schema::table('order_items', function (Blueprint $table) {
                $table->dropIndex('idx_order_items_order_product');
                $table->dropIndex('idx_order_items_product');
            });
        }

        // Users table indexes
        if (Schema::hasTable('users')) {
            Schema::table('users', function (Blueprint $table) {
                $table->dropIndex('idx_users_role_created');
                $table->dropIndex('idx_users_role');
            });
        }
    }
};