<?php

declare(strict_types=1);

namespace Modules\Page\Domain\DTO;

final readonly class PageRead
{
    /**
     * @param array<PageBlockRead> $blocks
     */
    public function __construct(
        public string $id,
        public string $slug,
        public string $title,
        public string $status,
        public array $blocks,
        public string $createdAt,
        public string $updatedAt,
    ) {
    }

    /**
     * @return array{
     *     id: string,
     *     slug: string,
     *     title: string,
     *     status: string,
     *     blocks: array<array{
     *         id: string,
     *         templateId: string,
     *         templateName: string,
     *         fieldValues: array<string, mixed>
     *     }>,
     *     createdAt: string,
     *     updatedAt: string
     * }
     */
    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'slug' => $this->slug,
            'title' => $this->title,
            'status' => $this->status,
            'blocks' => array_map(
                fn (PageBlockRead $block) => $block->toArray(),
                $this->blocks
            ),
            'createdAt' => $this->createdAt,
            'updatedAt' => $this->updatedAt,
        ];
    }
}
