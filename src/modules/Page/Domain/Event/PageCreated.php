<?php

declare(strict_types=1);

namespace Modules\Page\Domain\Event;

use DateTimeImmutable;
use Modules\Page\Domain\VO\Id;
use Modules\Shared\Event\DomainEvent;

final class PageCreated extends DomainEvent
{
    public readonly string $pageId;
    public function __construct(
        Id $pageId,
        int $dataVersion,
        ?string $streamId,
        string $entityType,
        DateTimeImmutable $occurredAt,
    ) {
        $this->pageId = $pageId->toString();
        parent::__construct($dataVersion, $streamId, $entityType, $occurredAt);
    }
}
