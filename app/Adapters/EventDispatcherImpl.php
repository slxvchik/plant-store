<?php

namespace App\Adapters;

use App\Domain\Shared\Event\EventDispatcherInterface;
use Override;
use Psr\Container\ContainerInterface;

class EventDispatcherImpl implements EventDispatcherInterface
{
    private array $listeners = [];

    public function __construct(
        private ContainerInterface $container,
    ) {}

    #[Override]
    public function listen(string $eventClass, string $listener): void
    {
        $this->listeners[$eventClass][] = $listener;
    }

    #[Override]
    public function dispatch(object $event): void
    {
        foreach (($this->listeners[$event::class] ?? []) as $listener) {
            $instance = is_string($listener) ? $this->container->get($listener) : $listener;

            if (is_callable($instance)) {
                $instance($event);
            }
        }
    }
}
