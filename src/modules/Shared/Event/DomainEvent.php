<?php

declare(strict_types=1);

namespace Modules\Shared\Event;

use DateTimeImmutable;
use ReflectionClass;

abstract class DomainEvent
{
    public string $eventName;

    public function __construct(
        public int $dataVersion,
        public ?string $streamId,
        public string $entityType,
        public DateTimeImmutable $occurredAt,
    ) {
        $this->eventName = new ReflectionClass(static::class)->getShortName();
    }
}
