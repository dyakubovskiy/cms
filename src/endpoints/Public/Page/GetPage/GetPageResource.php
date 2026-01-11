<?php

declare(strict_types=1);

namespace Endpoints\Public\Page\GetPage;

use Modules\Page\Domain\DTO\PageRead;

final readonly class GetPageResource
{
    /** @param array<GetPageBlockResource> $blocks */
    public function __construct(
        public string $slug,
        public string $title,
        public array $blocks,
    ) {
    }

    public static function fromPageRead(PageRead $pageRead): self
    {
        return new self(
            $pageRead->slug,
            $pageRead->title,
            array_map(
                fn ($block) => GetPageBlockResource::fromPageBlockRead($block),
                $pageRead->blocks
            )
        );
    }

    /**
     * @return array{
     *     slug: string,
     *     title: string,
     *     blocks: array<array{
     *         name: string,
     *         fields: array<string, mixed>
     *     }>
     * }
     */
    public function toArray(): array
    {
        return [
            'slug' => $this->slug,
            'title' => $this->title,
            'blocks' => array_map(
                fn (GetPageBlockResource $block) => $block->toArray(),
                $this->blocks
            ),
        ];
    }
}
