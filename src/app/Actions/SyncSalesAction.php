<?php

namespace App\Actions;

use App\Models\Sale;
use App\Services\WildberriesApiService;

class SyncSalesAction
{
    public function __construct(
        private WildberriesApiService $apiService
    ) {}

    public function execute(string $dateFrom, string $dateTo): int
    {
        $sales = $this->apiService->fetchAllPages(
            fn($page) => $this->apiService->fetchSales($dateFrom, $dateTo, $page)
        );

        foreach ($sales as $sale) {
            Sale::updateOrCreate(
                ['sale_id' => $sale['sale_id'] ?? $sale['id'] ?? null],
                [
                    'nm_id' => $sale['nm_id'],
                    'warehouse_name' => $sale['warehouse_name'] ?? null,
                    'quantity' => $sale['quantity'] ?? 0,
                    'price' => $sale['price'] ?? null,
                    'total_price' => $sale['total_price'] ?? null,
                    'sale_date' => $sale['date'] ?? now()
                ]
            );
        }

        return count($sales);
    }
}
