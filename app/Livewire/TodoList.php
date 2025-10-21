<?php

namespace App\Livewire;

use App\Commands\CompleteTodo;
use App\Commands\CreateTodo;
use App\Commands\DeleteTodo;
use App\Commands\ReopenTodo;
use App\Commands\RestoreTodo;
use App\Enums\TodoStatus;
use App\Models\Todo;
use App\Projectors\TodoProjector;
use Illuminate\Support\Facades\Request;
use Livewire\Component;
use Spatie\EventSourcing\StoredEvents\Models\EloquentStoredEvent;

class TodoList extends Component
{
    public string $title = '';

    public bool $showEvents = false;

    public ?string $selectedTodoUuid = null;

    public bool $timeTravel = false;

    public bool $showTimeTravel = false;

    public ?int $currentEventStep = null;

    public int $totalEvents = 0;

    public function mount()
    {
        $this->totalEvents = EloquentStoredEvent::count();
        $this->currentEventStep = $this->totalEvents;
    }

    protected function isInReadOnlyMode(): bool
    {
        if ($this->timeTravel) {
            return true;
        }

        $latestEventCount = EloquentStoredEvent::count();
        if ($this->currentEventStep !== null && $this->currentEventStep < $latestEventCount) {
            return true;
        }

        return false;
    }

    public function addTodo()
    {
        if ($this->isInReadOnlyMode()) {
            session()->flash('error', 'Cannot create todos while viewing historical state! You must be on the latest event to create new todos.');

            return;
        }

        $this->validate([
            'title' => 'required|min:3|max:255',
        ]);

        $ip = Request::ip();

        // Check limit: 3 todos per IP per hour (skip for localhost)
        if (! in_array($ip, ['127.0.0.1', '::1', 'localhost'])) {
            $oneHourAgo = now()->subHour();

            $count = Todo::where('ip', $ip)
                ->whereNot('status', TodoStatus::DELETED)
                ->where('created_at', '>=', $oneHourAgo)
                ->count();

            if ($count >= 3) {
                session()->flash('error', 'Maximum 3 todos per IP per hour allowed! Please wait before creating more.');

                return;
            }
        }

        CreateTodo::handle($this->title, $ip);
        $this->replayEvents(false);
        $this->totalEvents = EloquentStoredEvent::count();
        $this->currentEventStep = $this->totalEvents;

        $this->title = '';
        session()->flash('success', 'Todo created successfully!');
    }

    public function toggleStatus($uuid)
    {
        if ($this->isInReadOnlyMode()) {
            session()->flash('error', 'Cannot modify todos while viewing historical state! This is a read-only snapshot.');

            return;
        }

        $todo = Todo::where('uuid', $uuid)->first();

        if (! $todo) {
            return;
        }

        if ($todo->status === TodoStatus::COMPLETED) {
            ReopenTodo::handle($uuid);
            $message = 'Todo reopened!';
        } else {
            CompleteTodo::handle($uuid);
            $message = 'Todo completed!';
        }

        $this->replayEvents(false);
        $this->totalEvents = EloquentStoredEvent::count();
        $this->currentEventStep = $this->totalEvents;

        session()->flash('success', $message);
    }

    public function deleteTodo($uuid)
    {
        if ($this->isInReadOnlyMode()) {
            session()->flash('error', 'Cannot delete todos while viewing historical state! This is a read-only snapshot.');

            return;
        }

        DeleteTodo::handle($uuid);

        $this->replayEvents(false);
        $this->totalEvents = EloquentStoredEvent::count();
        $this->currentEventStep = $this->totalEvents;

        session()->flash('success', 'Todo deleted!');
    }

    public function restoreTodo($uuid)
    {
        if ($this->isInReadOnlyMode()) {
            session()->flash('error', 'Cannot restore todos while viewing historical state! This is a read-only snapshot.');

            return;
        }

        RestoreTodo::handle($uuid);

        $this->replayEvents(false);
        $this->totalEvents = EloquentStoredEvent::count();
        $this->currentEventStep = $this->totalEvents;

        session()->flash('success', 'Todo restored!');
    }

    public function replayEvents($showMessage = true)
    {
        Todo::truncate();

        $events = EloquentStoredEvent::query()->orderBy('id')->get();
        $projector = app(TodoProjector::class);

        foreach ($events as $storedEvent) {
            $event = $storedEvent->toStoredEvent()->event;
            $uuid = $storedEvent->aggregate_uuid;

            match ($storedEvent->event_class) {
                \App\Events\TodoCreated::class   => $event instanceof \App\Events\TodoCreated ? $projector->handleTodoCreated($event, $uuid) : null,
                \App\Events\TodoCompleted::class => $event instanceof \App\Events\TodoCompleted ? $projector->handleTodoCompleted($event, $uuid) : null,
                \App\Events\TodoReopened::class  => $event instanceof \App\Events\TodoReopened ? $projector->handleTodoReopened($event, $uuid) : null,
                \App\Events\TodoDeleted::class   => $event instanceof \App\Events\TodoDeleted ? $projector->handleTodoDeleted($event, $uuid) : null,
                \App\Events\TodoRestored::class  => $event instanceof \App\Events\TodoRestored ? $projector->handleTodoRestored($event, $uuid) : null,
                default                          => null,
            };
        }

        if ($showMessage) {
            session()->flash('success', 'Events replayed successfully! Projection rebuilt from '.$events->count().' events.');
        }
    }

    public function clearProjection()
    {
        Todo::truncate();
        session()->flash('success', 'Projection cleared! Use "Replay Events" to rebuild.');
    }

    public function showEventHistory($uuid)
    {
        $this->selectedTodoUuid = $uuid;
        $this->showEvents = true;
    }

    public function hideEventHistory()
    {
        $this->showEvents = false;
        $this->selectedTodoUuid = null;
    }

    public function enableTimeTravel()
    {
        $this->timeTravel = true;
        $this->showTimeTravel = true;
        $this->totalEvents = EloquentStoredEvent::count();
        $this->currentEventStep = $this->totalEvents;
        $this->replayToStep($this->currentEventStep);

        // Force Livewire to re-render
        $this->dispatch('timetravel-enabled');
    }

    public function applyTimeTravel()
    {
        $this->showTimeTravel = false;
    }

    public function disableTimeTravel()
    {
        $this->timeTravel = false;
        $this->showTimeTravel = false;
        $this->replayEvents(false);
        $this->totalEvents = EloquentStoredEvent::count();
        $this->currentEventStep = $this->totalEvents;
        $this->dispatch('timetravel-disabled');
    }

    public function updatedCurrentEventStep()
    {
        if ($this->timeTravel && $this->currentEventStep !== null) {
            $this->replayToStep($this->currentEventStep);
        }
    }

    public function replayToStep($step)
    {
        Todo::truncate();

        $events = EloquentStoredEvent::query()
            ->orderBy('id')
            ->limit($step)
            ->get();

        $projector = app(TodoProjector::class);

        foreach ($events as $storedEvent) {
            $event = $storedEvent->toStoredEvent()->event;
            $uuid = $storedEvent->aggregate_uuid;

            match ($storedEvent->event_class) {
                \App\Events\TodoCreated::class   => $event instanceof \App\Events\TodoCreated ? $projector->handleTodoCreated($event, $uuid) : null,
                \App\Events\TodoCompleted::class => $event instanceof \App\Events\TodoCompleted ? $projector->handleTodoCompleted($event, $uuid) : null,
                \App\Events\TodoReopened::class  => $event instanceof \App\Events\TodoReopened ? $projector->handleTodoReopened($event, $uuid) : null,
                \App\Events\TodoDeleted::class   => $event instanceof \App\Events\TodoDeleted ? $projector->handleTodoDeleted($event, $uuid) : null,
                \App\Events\TodoRestored::class  => $event instanceof \App\Events\TodoRestored ? $projector->handleTodoRestored($event, $uuid) : null,
                default                          => null,
            };
        }
    }

    public function stepForward()
    {
        if ($this->currentEventStep < $this->totalEvents) {
            $this->currentEventStep++;
            $this->replayToStep($this->currentEventStep);
        }
    }

    public function stepBackward()
    {
        if ($this->currentEventStep > 0) {
            $this->currentEventStep--;
            $this->replayToStep($this->currentEventStep);
        }
    }

    public function render()
    {
        $todos = Todo::latest()->get();

        $eventCount = EloquentStoredEvent::count();

        $selectedTodoEvents = null;
        if ($this->selectedTodoUuid) {
            $selectedTodoEvents = EloquentStoredEvent::where('aggregate_uuid', $this->selectedTodoUuid)
                ->orderBy('id')
                ->get();
        }

        $currentEvent = null;
        if ($this->timeTravel && $this->currentEventStep > 0) {
            $currentEvent = EloquentStoredEvent::query()
                ->orderBy('id')
                ->offset($this->currentEventStep - 1)
                ->first();
        }

        return view('livewire.todo-list', [
            'todos'              => $todos,
            'eventCount'         => $eventCount,
            'selectedTodoEvents' => $selectedTodoEvents,
            'currentEvent'       => $currentEvent,
        ])->layout('components.layout');
    }
}
