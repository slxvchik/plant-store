<?php

namespace App\Adapters;

use App\Domain\Shared\Event\EventDispatcherInterface;
use Override;

class EventDispatcherImpl implements EventDispatcherInterface
{
    private array $listeners = [];

    #[Override]
    public function listen(string $eventClass, callable $listener): void
    {
        $this->listeners[$eventClass][] = $listener;
    }

    #[Override]
    public function dispatch(object $event): void
    {
        foreach (($this->listeners[$event::class] ?? []) as $listener) {
            $listener($event);
        }
    }
}
