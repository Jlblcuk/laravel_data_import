<?php

namespace App\Services\Import;

use App\Models\Stock;

class StocksImporter extends AbstractImporter
{
    protected function getEntityName(): string
    {
        return 'Stocks';
    }

    protected function getEndpoint(): string
    {
        return 'stocks';
    }

    protected function getQueryParams(): array
    {
        // Для складов нужна только dateFrom (текущая дата)
        return [
            'dateFrom' => date('Y-m-d'),
        ];
    }

    protected function saveItem(array $item): void
    {
        Stock::updateOrCreate(
            [
                'date' => $item['date'],
                'supplier_article' => $item['supplier_article']
            ],
            [
                'quantity' => $item['quantity'],
            ]
        );
    }
}
