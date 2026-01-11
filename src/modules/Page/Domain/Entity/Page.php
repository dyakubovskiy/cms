<?php

declare(strict_types=1);

namespace Modules\Page\Domain\Entity;

use DateTimeImmutable;
use InvalidArgumentException;
use Modules\Page\Domain\Event\PageCreated;
use Modules\Page\Domain\VO\Id;
use Modules\Page\Domain\VO\PageStatus;
use Modules\Page\Domain\VO\Slug;
use Modules\Shared\Event\DomainEvent;
use PhpParser\Node\Stmt\Block;
use Random\RandomException;

final class Page
{
    private Id $id;
    private Slug $slug;
    private string $title;
    private PageStatus $status;
    private int $dataVersion = 1;
    /** @var array<PageBlock> */
    private array $blocks;
    /** @var array<DomainEvent>  */
    private array $events;
    private DateTimeImmutable $createdAt;
    private DateTimeImmutable $updatedAt;
    private DateTimeImmutable $statusAt;

    public function __construct(
        Id $id,
        Slug $slug,
        string $title,
        DateTimeImmutable $createdAt,
    ) {
        if (empty(trim($title))) {
            throw new InvalidArgumentException('Page title cannot be empty');
        }

        if (mb_strlen($title) > 500) {
            throw new InvalidArgumentException('Page title cannot exceed 500 characters');
        }

        $this->id = $id;
        $this->slug = $slug;
        $this->title = $title;
        $this->status = PageStatus::Active;
        $this->blocks = [];
        $this->createdAt = $createdAt;
        $this->updatedAt = $createdAt;
        $this->statusAt = $createdAt;

        $this->collectEvents(new PageCreated(
            $this->id,
            $this->dataVersion,
            $this->id->toString(),
            'Page',
            $createdAt,
        ));
    }

    /**
     * @param array<string, mixed> $fieldValues
     * @throws RandomException
     */
    public function addBlock(
        Id $templateId,
        array $fieldValues,
        DateTimeImmutable $addedAt
    ): void {
        if ($this->hasBlockWithTemplate($templateId)) {
            throw new InvalidArgumentException(
                "Block with template {$templateId->toString()} already exists on this page"
            );
        }

        $block = new PageBlock(
            Id::generate(),
            $templateId,
            $fieldValues,
            $addedAt,
        );

        $this->blocks[] = $block;
        $this->updatedAt = $addedAt;
    }

    /** @param array<PageBlock> $pageBlocks */
    public function addPageBlocks(array $pageBlocks, DateTimeImmutable $addedAt): void
    {
        foreach ($pageBlocks as $block) {
            $this->blocks[] = $block;
        }

        $this->updatedAt = $addedAt;
    }

    /** @return array<DomainEvent> */
    public function exposeEvents(): array
    {
        $events = $this->events;
        $this->events = [];

        return $events;
    }

    private function collectEvents(DomainEvent $event): void
    {
        $this->events[] = $event;
    }

    private function hasBlockWithTemplate(Id $templateId): bool
    {
        return array_any($this->blocks, fn($block) => $block->templateId()->equals($templateId));
    }
}
