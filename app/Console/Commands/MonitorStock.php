<?php

namespace App\Console\Commands;

use App\Services\StockMonitoringService;
use Illuminate\Console\Command;

class MonitorStock extends Command
{
    /**
     * The name and signature of the console command.
     */
    protected $signature = 'stock:monitor {--force : Force monitoring even if recently run}';

    /**
     * The console command description.
     */
    protected $description = 'Monitor product stock levels and create automatic reports for low/out of stock items';

    /**
     * Execute the console command.
     */
    public function handle(StockMonitoringService $stockMonitoringService): int
    {
        $this->info('Starting stock monitoring...');

        // Check if we should run monitoring
        if (!$this->option('force') && !$stockMonitoringService->shouldRunMonitoring()) {
            $this->info('Stock monitoring was recently run. Use --force to override.');
            return self::SUCCESS;
        }

        // Run the monitoring
        $results = $stockMonitoringService->checkAllProductsStock();

        // Mark as completed
        $stockMonitoringService->markMonitoringCompleted();

        // Display results
        $this->info('Stock monitoring completed!');
        $this->table(
            ['Metric', 'Count'],
            [
                ['Products Checked', $results['checked']],
                ['Low Stock Found', $results['low_stock_found']],
                ['Critical Stock Found', $results['critical_stock_found']],
                ['Out of Stock Found', $results['out_of_stock_found']],
                ['Reports Created', $results['reports_created']],
            ]
        );

        if ($results['reports_created'] > 0) {
            $this->warn("⚠️  {$results['reports_created']} automatic stock reports were created!");
            $this->info('Admin will be notified on the dashboard.');
        } else {
            $this->info('✅ All products have adequate stock levels.');
        }

        return self::SUCCESS;
    }
}