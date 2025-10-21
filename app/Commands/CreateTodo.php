<?php

namespace App\Commands;

use App\Aggregates\TodoAggregate;
use Illuminate\Support\Str;

class CreateTodo
{
    public static function handle(string $title, string $ip): string
    {
        $uuid = Str::uuid()->toString();

        TodoAggregate::retrieve($uuid)
            ->createTodo($title, $ip)
            ->persist();

        return $uuid;
    }
}
