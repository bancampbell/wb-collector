<?php

namespace App\Actions;

use App\Models\Income;
use App\Services\WildberriesApiService;

class SyncIncomesAction
{
    public function __construct(
        private WildberriesApiService $apiService
    ) {}

    public function execute(string $dateFrom, string $dateTo): int
    {
        $incomes = $this->apiService->fetchAllPages(
            fn($page) => $this->apiService->fetchIncomes($dateFrom, $dateTo, $page)
        );

        foreach ($incomes as $income) {
            Income::updateOrCreate(
                ['income_id' => $income['income_id'] ?? $income['id'] ?? null],
                [
                    'nm_id' => $income['nm_id'],
                    'warehouse_name' => $income['warehouse_name'] ?? null,
                    'amount' => $income['amount'] ?? 0,
                    'type' => $income['type'] ?? null,
                    'income_date' => $income['date'] ?? now()
                ]
            );
        }

        return count($incomes);
    }
}
