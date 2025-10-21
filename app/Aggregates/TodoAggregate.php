<?php

namespace App\Aggregates;

use App\Events\TodoCompleted;
use App\Events\TodoCreated;
use App\Events\TodoDeleted;
use App\Events\TodoReopened;
use App\Events\TodoRestored;
use Spatie\EventSourcing\AggregateRoots\AggregateRoot;

class TodoAggregate extends AggregateRoot
{
    private bool $deleted = false;

    public function createTodo(string $title, string $ip): self
    {
        $this->recordThat(new TodoCreated($title, $ip));

        return $this;
    }

    public function completeTodo(): self
    {
        if (! $this->deleted) {
            $this->recordThat(new TodoCompleted);
        }

        return $this;
    }

    public function reopenTodo(): self
    {
        if (! $this->deleted) {
            $this->recordThat(new TodoReopened);
        }

        return $this;
    }

    public function deleteTodo(): self
    {
        $this->recordThat(new TodoDeleted);

        return $this;
    }

    public function restoreTodo(): self
    {
        if ($this->deleted) {
            $this->recordThat(new TodoRestored);
        }

        return $this;
    }

    protected function applyTodoCreated(TodoCreated $event): void
    {
        // State is managed in the projector
    }

    protected function applyTodoCompleted(TodoCompleted $event): void
    {
        // State is managed in the projector
    }

    protected function applyTodoReopened(TodoReopened $event): void
    {
        // State is managed in the projector
    }

    protected function applyTodoDeleted(TodoDeleted $event): void
    {
        $this->deleted = true;
    }

    protected function applyTodoRestored(TodoRestored $event): void
    {
        $this->deleted = false;
    }
}
