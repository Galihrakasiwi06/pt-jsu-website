<?php

namespace App\Services;

class StockStatusSummary
{
    public int $habis;      // Products with 0 stock
    public int $kritis;     // Products with stock between 1 and threshold
    public int $ready;      // Products with stock above threshold
    public int $total;      // Total active products

    public function __construct(int $habis = 0, int $kritis = 0, int $ready = 0, int $total = 0)
    {
        $this->habis = $habis;
        $this->kritis = $kritis;
        $this->ready = $ready;
        $this->total = $total;
    }

    /**
     * Create from array data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            $data['habis'] ?? 0,
            $data['kritis'] ?? 0,
            $data['ready'] ?? 0,
            $data['total'] ?? 0
        );
    }

    /**
     * Convert to array
     */
    public function toArray(): array
    {
        return [
            'habis' => $this->habis,
            'kritis' => $this->kritis,
            'ready' => $this->ready,
            'total' => $this->total,
        ];
    }

    /**
     * Validate that totals are consistent
     */
    public function isValid(): bool
    {
        return ($this->habis + $this->kritis + $this->ready) === $this->total;
    }

    /**
     * Get percentage for each category
     */
    public function getPercentages(): array
    {
        if ($this->total === 0) {
            return [
                'habis' => 0,
                'kritis' => 0,
                'ready' => 0,
            ];
        }

        return [
            'habis' => round(($this->habis / $this->total) * 100, 1),
            'kritis' => round(($this->kritis / $this->total) * 100, 1),
            'ready' => round(($this->ready / $this->total) * 100, 1),
        ];
    }
}