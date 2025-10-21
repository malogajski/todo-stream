<?php

namespace App\Commands;

use App\Aggregates\TodoAggregate;

class RestoreTodo
{
    public static function handle(string $uuid): void
    {
        TodoAggregate::retrieve($uuid)
            ->restoreTodo()
            ->persist();
    }
}
