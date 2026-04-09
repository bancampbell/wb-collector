<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Http\Client\Response;

class WildberriesApiService
{
    private string $host;
    private string $key;
    private int $timeout;
    private int $retries;
    private int $limit;

    public function __construct()
    {
        $this->host = config('api.wb.host');
        $this->key = config('api.wb.key');
        $this->timeout = config('api.wb.timeout');
        $this->retries = config('api.wb.retries');
        $this->limit = config('api.wb.limit');
    }

    private function getClient()
    {
        return Http::timeout($this->timeout)
            ->retry($this->retries, 100)
            ->withOptions(['verify' => false]);
    }

    public function fetchStocks(string $dateFrom, int $page = 1): Response
    {
        return $this->getClient()->get($this->host . '/api/stocks', [
            'key' => $this->key,
            'dateFrom' => $dateFrom,
            'page' => $page,
            'limit' => $this->limit
        ]);
    }

    public function fetchOrders(string $dateFrom, string $dateTo, int $page = 1): Response
    {
        return $this->getClient()->get($this->host . '/api/orders', [
            'key' => $this->key,
            'dateFrom' => $dateFrom,
            'dateTo' => $dateTo,
            'page' => $page,
            'limit' => $this->limit
        ]);
    }

    public function fetchSales(string $dateFrom, string $dateTo, int $page = 1): Response
    {
        return $this->getClient()->get($this->host . '/api/sales', [
            'key' => $this->key,
            'dateFrom' => $dateFrom,
            'dateTo' => $dateTo,
            'page' => $page,
            'limit' => $this->limit
        ]);
    }

    public function fetchIncomes(string $dateFrom, string $dateTo, int $page = 1): Response
    {
        return $this->getClient()->get($this->host . '/api/incomes', [
            'key' => $this->key,
            'dateFrom' => $dateFrom,
            'dateTo' => $dateTo,
            'page' => $page,
            'limit' => $this->limit
        ]);
    }

    public function fetchAllPages(callable $fetcher): array
    {
        $page = 1;
        $allItems = [];

        do {
            $response = $fetcher($page);

            if (!$response->successful()) {
                throw new \Exception('API error: ' . $response->status() . ' - ' . $response->body());
            }

            $data = $response->json();
            $items = $data['data'] ?? [];
            $allItems = array_merge($allItems, $items);

            $page++;
            $hasNextPage = isset($data['links']['next']);

        } while ($hasNextPage);

        return $allItems;
    }
}
