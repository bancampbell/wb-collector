<?php

namespace App\Actions;

use App\Models\Stock;
use App\Services\WildberriesApiService;

class SyncStocksAction
{
    public function __construct(
        private WildberriesApiService $apiService
    ) {}

    public function execute(string $dateFrom): int
    {
        $stocks = $this->apiService->fetchAllPages(
            fn($page) => $this->apiService->fetchStocks($dateFrom, $page)
        );

        foreach ($stocks as $stock) {
            Stock::updateOrCreate(
                [
                    'nm_id' => $stock['nm_id'],
                    'warehouse' => $stock['warehouse'] ?? null
                ],
                [
                    'quantity' => $stock['quantity'] ?? 0,
                    'recorded_at' => now()
                ]
            );
        }

        return count($stocks);
    }
}
