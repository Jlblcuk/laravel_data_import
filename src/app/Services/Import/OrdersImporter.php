<?php

namespace App\Services\Import;

use App\Models\Order;

class OrdersImporter extends AbstractImporter
{
    protected function getEntityName(): string
    {
        return 'Orders';
    }

    protected function getEndpoint(): string
    {
        return 'orders';
    }

    protected function saveItem(array $item): void
    {
        Order::updateOrCreate(
            ['g_number' => $item['g_number']],
            [
                'date' => $item['date'],
            ]
        );
    }
}
