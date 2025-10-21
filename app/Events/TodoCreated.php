<?php

namespace App\Events;

use Spatie\EventSourcing\StoredEvents\ShouldBeStored;

class TodoCreated extends ShouldBeStored
{
    public function __construct(
        public string $title,
        public string $ip,
    ) {}
}
