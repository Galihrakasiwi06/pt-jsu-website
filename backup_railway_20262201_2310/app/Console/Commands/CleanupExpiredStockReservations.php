<?php

namespace App\Console\Commands;

use App\Services\StockService;
use Illuminate\Console\Command;

class CleanupExpiredStockReservations extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'stock:cleanup-reservations';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Clean up expired stock reservations';

    /**
     * Execute the console command.
     */
    public function handle(StockService $stockService): int
    {
        $this->info('Cleaning up expired stock reservations...');
        
        $deletedCount = $stockService->cleanupExpiredReservations();
        
        if ($deletedCount > 0) {
            $this->info("Cleaned up {$deletedCount} expired stock reservations.");
        } else {
            $this->info('No expired stock reservations found.');
        }
        
        return Command::SUCCESS;
    }
}