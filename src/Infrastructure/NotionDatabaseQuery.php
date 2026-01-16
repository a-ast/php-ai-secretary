<?php

namespace App\Infrastructure;

use App\Domain\QueryTasks;
use Notion\Databases\Query;
use Notion\Notion;

final class NotionDatabaseQuery implements QueryTasks
{
    public function __construct(
        private readonly string $notionToken,
        private readonly string $notionDatabaseId,
    ) {
    }

    public function getTasks(): array
    {
        $notion = Notion::create($this->notionToken);
        $database = $notion->databases()->find($this->notionDatabaseId);
        $query = Query::create();

        // See how to customise filters https://mariosimao.github.io/notion-sdk-php/how-to/query-database.html
        $result = $notion->databases()->query($database, $query);

        $tasks = [];
        foreach ($result->pages as $page) {
            $tasks[] = $page->toArray();
        }

        return $tasks;
    }
}
