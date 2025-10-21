<?php

namespace App\Commands;

use App\Aggregates\TodoAggregate;

class ReopenTodo
{
    public static function handle(string $uuid): void
    {
        TodoAggregate::retrieve($uuid)
            ->reopenTodo()
            ->persist();
    }
}
