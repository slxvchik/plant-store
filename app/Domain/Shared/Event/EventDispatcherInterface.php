<?php

declare(strict_types=1);

namespace App\Domain\Shared\Event;

interface EventDispatcherInterface
{
    public function listen(string $eventClass, callable $listener): void;

    public function dispatch(object $event): void;
}
