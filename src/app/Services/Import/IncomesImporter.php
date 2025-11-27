<?php

namespace App\Services\Import;

use App\Models\Income;

class IncomesImporter extends AbstractImporter
{
    protected function getEntityName(): string
    {
        return 'Incomes';
    }

    protected function getEndpoint(): string
    {
        return 'incomes';
    }

    protected function saveItem(array $item): void
    {
        Income::updateOrCreate(
            ['number' => $item['number']],
            [
                'date' => $item['date'],
                'quantity' => $item['quantity'],
            ]
        );
    }
}
