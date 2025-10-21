<?php

namespace Database\Seeders;

use App\Commands\CompleteTodo;
use App\Commands\CreateTodo;
use Illuminate\Database\Seeder;

class TodoSeeder extends Seeder
{
    public function run(): void
    {
        // Create todos from different IPs
        $uuid1 = CreateTodo::handle('Learn Laravel Event Sourcing', '192.168.1.1');
        $uuid2 = CreateTodo::handle('Build a todo app', '192.168.1.1');
        $uuid3 = CreateTodo::handle('Deploy to production', '192.168.1.1');

        // Complete one of them
        CompleteTodo::handle($uuid2);

        // Create todos from another IP
        $uuid4 = CreateTodo::handle('Read Event Sourcing documentation', '192.168.1.2');
        $uuid5 = CreateTodo::handle('Practice with aggregates and projectors', '192.168.1.2');

        // Complete one
        CompleteTodo::handle($uuid4);

        $this->command->info('Created 5 sample todos with events!');
    }
}
