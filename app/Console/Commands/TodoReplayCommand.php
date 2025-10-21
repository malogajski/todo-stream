<?php

namespace App\Console\Commands;

use App\Models\Todo;
use App\Projectors\TodoProjector;
use Illuminate\Console\Command;

class TodoReplayCommand extends Command
{
    protected $signature = 'todo:replay';

    protected $description = 'Replay all todo events from event store';

    public function handle()
    {
        $this->info('Starting event replay...');

        // Clear current todos
        Todo::truncate();

        // Get all stored events
        $events = \Spatie\EventSourcing\StoredEvents\Models\EloquentStoredEvent::query()
            ->orderBy('id')
            ->get();

        $projector = app(TodoProjector::class);

        // Manually replay each event
        foreach ($events as $storedEvent) {
            $event = $storedEvent->toStoredEvent()->event;
            $uuid = $storedEvent->aggregate_uuid;

            match ($storedEvent->event_class) {
                \App\Events\TodoCreated::class   => $event instanceof \App\Events\TodoCreated ? $projector->handleTodoCreated($event, $uuid) : null,
                \App\Events\TodoCompleted::class => $event instanceof \App\Events\TodoCompleted ? $projector->handleTodoCompleted($event, $uuid) : null,
                \App\Events\TodoReopened::class  => $event instanceof \App\Events\TodoReopened ? $projector->handleTodoReopened($event, $uuid) : null,
                \App\Events\TodoDeleted::class   => $event instanceof \App\Events\TodoDeleted ? $projector->handleTodoDeleted($event, $uuid) : null,
                default                          => null,
            };
        }

        $count = Todo::count();

        $this->info("Event replay completed. Restored {$count} todos.");

        return Command::SUCCESS;
    }
}
