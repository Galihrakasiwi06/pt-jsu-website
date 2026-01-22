<?php

namespace App\Events;

use Carbon\Carbon;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class StockUpdateEvent implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public int $productId;
    public int $oldStock;
    public int $newStock;
    public string $updatedBy;
    public Carbon $timestamp;
    public ?string $reason;

    /**
     * Create a new event instance.
     */
    public function __construct(
        int $productId,
        int $oldStock,
        int $newStock,
        string $updatedBy,
        ?string $reason = null
    ) {
        $this->productId = $productId;
        $this->oldStock = $oldStock;
        $this->newStock = $newStock;
        $this->updatedBy = $updatedBy;
        $this->reason = $reason;
        $this->timestamp = now();
    }

    /**
     * Get the channels the event should broadcast on.
     */
    public function broadcastOn(): array
    {
        return [
            new Channel('stock-monitoring'),
            new PrivateChannel('admin-dashboard'),
        ];
    }

    /**
     * Get the data to broadcast.
     */
    public function broadcastWith(): array
    {
        return [
            'product_id' => $this->productId,
            'old_stock' => $this->oldStock,
            'new_stock' => $this->newStock,
            'updated_by' => $this->updatedBy,
            'reason' => $this->reason,
            'timestamp' => $this->timestamp->toISOString(),
            'stock_change' => $this->newStock - $this->oldStock,
        ];
    }

    /**
     * Get the broadcast event name.
     */
    public function broadcastAs(): string
    {
        return 'stock.updated';
    }

    /**
     * Determine if the event should be broadcast.
     */
    public function shouldBroadcast(): bool
    {
        return $this->oldStock !== $this->newStock;
    }
}