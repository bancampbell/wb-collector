<?php

return [
    'wb' => [
        'host' => env('WB_API_HOST'),
        'key' => env('WB_API_KEY'),
        'timeout' => (int) env('WB_API_TIMEOUT', 30),
        'retries' => (int) env('WB_API_RETRIES', 3),
        'limit' => (int) env('WB_API_LIMIT', 500),
    ],
];
