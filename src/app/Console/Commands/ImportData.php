<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\Import\SalesImporter;
use App\Services\Import\OrdersImporter;
use App\Services\Import\StocksImporter;
use App\Services\Import\IncomesImporter;

class ImportData extends Command
{
    protected $signature = 'app:import-data';
    protected $description = 'Import data from external API to local database';

    public function __construct()
    {
        parent::__construct();
    }

    public function handle()
    {
        $this->info('Starting import...');

        // Создаем и запускаем каждый импортер
        (new SalesImporter($this))->import();
        (new OrdersImporter($this))->import();
        (new StocksImporter($this))->import();
        (new IncomesImporter($this))->import();

        $this->info('Import completed successfully!');
        return 0;
    }
}
