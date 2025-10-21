<?php

namespace App\Console\Commands;

use App\Models\Todo;
use App\Projectors\TodoProjector;
use Illuminate\Console\Command;
use Spatie\EventSourcing\StoredEvents\Models\EloquentStoredEvent;

class TodoRollbackCommand extends Command
{
    protected $signature = 'todo:rollback {uuid}';

    protected $description = 'Rollback last event for a given todo UUID';

    public function handle()
    {
        $uuid = $this->argument('uuid');

        // Find the last event for this aggregate
        $lastEvent = EloquentStoredEvent::query()
            ->where('aggregate_uuid', $uuid)
            ->orderBy('id', 'desc')
            ->first();

        if (! $lastEvent) {
            $this->error("No events found for UUID: {$uuid}");

            return Command::FAILURE;
        }

        $this->info("Last event: {$lastEvent->event_class} (ID: {$lastEvent->id})");

        if (! $this->confirm('Do you want to delete this event and replay?')) {
            $this->info('Rollback cancelled.');

            return Command::SUCCESS;
        }

        // Delete the last event
        $lastEvent->delete();

        // Clear the todo
        Todo::where('uuid', $uuid)->delete();

        // Replay all remaining events for this UUID
        $events = EloquentStoredEvent::query()
            ->where('aggregate_uuid', $uuid)
            ->orderBy('id')
            ->get();

        $projector = app(TodoProjector::class);

        foreach ($events as $event) {
            $projector->handle($event->toStoredEvent());
        }

        $this->info('Rollback completed. Last event removed and state replayed.');

        return Command::SUCCESS;
    }
}
