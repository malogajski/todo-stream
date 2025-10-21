<?php

namespace App\Projectors;

use App\Enums\TodoStatus;
use App\Events\TodoCompleted;
use App\Events\TodoCreated;
use App\Events\TodoDeleted;
use App\Events\TodoReopened;
use App\Events\TodoRestored;
use App\Models\Todo;
use Spatie\EventSourcing\EventHandlers\Projectors\Projector;

class TodoProjector extends Projector
{
    public function onStartingEventReplay(): void
    {
        Todo::truncate();
    }

    public function handleTodoCreated(TodoCreated $event, string $aggregateUuid): void
    {
        Todo::create([
            'uuid'   => $aggregateUuid,
            'title'  => $event->title,
            'status' => TodoStatus::PENDING,
            'ip'     => $event->ip,
        ]);
    }

    public function handleTodoCompleted(TodoCompleted $event, string $aggregateUuid): void
    {
        $todo = Todo::where('uuid', $aggregateUuid)->first();

        if ($todo) {
            $todo->update(['status' => TodoStatus::COMPLETED]);
        }
    }

    public function handleTodoReopened(TodoReopened $event, string $aggregateUuid): void
    {
        $todo = Todo::where('uuid', $aggregateUuid)->first();

        if ($todo) {
            $todo->update(['status' => TodoStatus::PENDING]);
        }
    }

    public function handleTodoDeleted(TodoDeleted $event, string $aggregateUuid): void
    {
        $todo = Todo::where('uuid', $aggregateUuid)->first();

        if ($todo) {
            $todo->update(['status' => TodoStatus::DELETED]);
        }
    }

    public function handleTodoRestored(TodoRestored $event, string $aggregateUuid): void
    {
        $todo = Todo::where('uuid', $aggregateUuid)->first();

        if ($todo) {
            $todo->update(['status' => TodoStatus::PENDING]);
        }
    }
}
