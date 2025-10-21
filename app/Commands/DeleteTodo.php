<?php

namespace App\Commands;

use App\Aggregates\TodoAggregate;

class DeleteTodo
{
    public static function handle(string $uuid): void
    {
        TodoAggregate::retrieve($uuid)
            ->deleteTodo()
            ->persist();
    }
}
