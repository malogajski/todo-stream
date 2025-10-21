<?php

namespace App\Commands;

use App\Aggregates\TodoAggregate;

class CompleteTodo
{
    public static function handle(string $uuid): void
    {
        TodoAggregate::retrieve($uuid)
            ->completeTodo()
            ->persist();
    }
}
