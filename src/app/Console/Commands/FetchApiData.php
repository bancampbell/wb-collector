<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Actions\SyncStocksAction;
use App\Actions\SyncOrdersAction;
use App\Actions\SyncSalesAction;
use App\Actions\SyncIncomesAction;

class FetchApiData extends Command
{
    protected $signature = 'api:fetch-data {--type=all} {--dateFrom=} {--dateTo=}';
    protected $description = 'Fetch data from WB API';

    public function handle(
        SyncStocksAction $syncStocks,
        SyncOrdersAction $syncOrders,
        SyncSalesAction $syncSales,
        SyncIncomesAction $syncIncomes
    ): int {
        $type = $this->option('type');
        $dateFrom = $this->option('dateFrom');
        $dateTo = $this->option('dateTo');

        $allowedTypes = ['all', 'stocks', 'orders', 'sales', 'incomes'];
        if (!in_array($type, $allowedTypes)) {
            $this->error("Invalid type: {$type}. Allowed: " . implode(', ', $allowedTypes));
            return self::FAILURE;
        }

        if ($dateFrom && !$this->isValidDate($dateFrom)) {
            $this->error("Invalid dateFrom format: {$dateFrom}. Expected YYYY-MM-DD");
            return self::FAILURE;
        }

        if ($dateTo && !$this->isValidDate($dateTo)) {
            $this->error("Invalid dateTo format: {$dateTo}. Expected YYYY-MM-DD");
            return self::FAILURE;
        }

        if ($dateFrom && $dateTo && $dateTo < $dateFrom) {
            $this->error("dateTo cannot be earlier than dateFrom");
            return self::FAILURE;
        }

        $dateFrom = $dateFrom ?? now()->format('Y-m-d');
        $dateTo = $dateTo ?? now()->format('Y-m-d');

        try {
            match($type) {
                'stocks' => $this->syncStocks($syncStocks, $dateFrom),
                'orders' => $this->syncOrders($syncOrders, $dateFrom, $dateTo),
                'sales' => $this->syncSales($syncSales, $dateFrom, $dateTo),
                'incomes' => $this->syncIncomes($syncIncomes, $dateFrom, $dateTo),
                default => $this->syncAll($syncStocks, $syncOrders, $syncSales, $syncIncomes, $dateFrom, $dateTo)
            };

            $this->info('Done!');
            return self::SUCCESS;

        } catch (\Exception $e) {
            $this->error('Error: ' . $e->getMessage());
            return self::FAILURE;
        }
    }

    private function isValidDate(string $date): bool
    {
        $d = \DateTime::createFromFormat('Y-m-d', $date);
        return $d && $d->format('Y-m-d') === $date;
    }

    private function syncAll(
        SyncStocksAction $stocks,
        SyncOrdersAction $orders,
        SyncSalesAction $sales,
        SyncIncomesAction $incomes,
        string $dateFrom,
        string $dateTo
    ): void {
        $this->syncStocks($stocks, $dateFrom);
        $this->syncOrders($orders, $dateFrom, $dateTo);
        $this->syncSales($sales, $dateFrom, $dateTo);
        $this->syncIncomes($incomes, $dateFrom, $dateTo);
    }

    private function syncStocks(SyncStocksAction $action, string $dateFrom): void
    {
        $this->info('Syncing stocks...');
        $count = $action->execute($dateFrom);
        $this->info("Saved {$count} stocks");
    }

    private function syncOrders(SyncOrdersAction $action, string $dateFrom, string $dateTo): void
    {
        $this->info('Syncing orders...');
        $count = $action->execute($dateFrom, $dateTo);
        $this->info("Saved {$count} orders");
    }

    private function syncSales(SyncSalesAction $action, string $dateFrom, string $dateTo): void
    {
        $this->info('Syncing sales...');
        $count = $action->execute($dateFrom, $dateTo);
        $this->info("Saved {$count} sales");
    }

    private function syncIncomes(SyncIncomesAction $action, string $dateFrom, string $dateTo): void
    {
        $this->info('Syncing incomes...');
        $count = $action->execute($dateFrom, $dateTo);
        $this->info("Saved {$count} incomes");
    }
}
