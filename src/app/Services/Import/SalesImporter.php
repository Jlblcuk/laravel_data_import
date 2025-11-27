<?php

namespace App\Services\Import;

use App\Models\Sale;

class SalesImporter extends AbstractImporter
{
    protected function getEntityName(): string
    {
        return 'Sales';
    }

    protected function getEndpoint(): string
    {
        return 'sales';
    }

    protected function saveItem(array $item): void
    {
        Sale::updateOrCreate(
            ['g_number' => $item['g_number']],
            [
                'date' => $item['date'],
                'total_price' => $item['total_price'] ?? 0,
            ]
        );
    }
}
