<?php

namespace App\Actions;

use App\Models\Order;
use App\Services\WildberriesApiService;

class SyncOrdersAction
{
    public function __construct(
        private WildberriesApiService $apiService
    ) {}

    public function execute(string $dateFrom, string $dateTo): int
    {
        $orders = $this->apiService->fetchAllPages(
            fn($page) => $this->apiService->fetchOrders($dateFrom, $dateTo, $page)
        );

        foreach ($orders as $order) {
            Order::updateOrCreate(
                ['order_id' => $order['order_id']],
                [
                    'nm_id' => $order['nm_id'],
                    'quantity' => $order['quantity'] ?? 0,
                    'total_price' => $order['total_price'] ?? null,
                    'status' => $order['status'] ?? null,
                    'order_date' => $order['date'] ?? now()
                ]
            );
        }

        return count($orders);
    }
}
