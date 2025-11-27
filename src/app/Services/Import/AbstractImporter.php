<?php

namespace App\Services\Import;

use Illuminate\Support\Facades\Http;
use Illuminate\Console\Command;

abstract class AbstractImporter
{
    protected $baseUrl = 'http://109.73.206.144:6969/api'; //лучше перенести в .env, но я не знаю кто и как будет это проверять,
    protected $apiKey = 'E6kUTYrYwZq2tN4QEtyzsbEBk3ie'; // и небезопасно передаётся в GET
    protected $dateFrom = '2025-11-26';
    protected $command;

    public function __construct(Command $command)
    {
        $this->command = $command;
    }

    public function import()
    {
        $this->command->info("Importing {$this->getEntityName()}...");
        $page = 1;
        $limit = 500;

        do {
            $response = Http::get("{$this->baseUrl}/{$this->getEndpoint()}", array_merge([
                'key' => $this->apiKey,
                'page' => $page,
                'limit' => $limit,
            ], $this->getQueryParams()));

            if ($response->failed()) {
                $this->command->error("Failed to fetch {$this->getEntityName()} on page {$page}: " . $response->body());
                break;
            }

            $data = $response->json('data');

            if (empty($data)) {
                break;
            }

            foreach ($data as $item) {
                $this->saveItem($item);
            }

            $this->command->info("{$this->getEntityName()} page {$page} imported (" . count($data) . " items).");
            $page++;

        } while (count($data) === $limit);
    }

    protected function getQueryParams(): array
    {
        return [
            'dateFrom' => $this->dateFrom,
            'dateTo' => date('Y-m-d'),
        ];
    }

    abstract protected function getEntityName(): string;

    abstract protected function getEndpoint(): string;

    abstract protected function saveItem(array $item): void;
}
