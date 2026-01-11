<?php

declare(strict_types=1);

namespace Tests\Page\Dataset;

use DateTimeImmutable;
use Modules\Page\Domain\Entity\Page;
use Modules\Page\Domain\Entity\PageBlock;
use Modules\Page\Domain\VO\Id;
use Modules\Page\Domain\VO\Slug;
use Random\RandomException;
use ReflectionClass;

final class PageBuilder
{
    private Id $id;
    private Slug $slug;
    private string $title;
    private DateTimeImmutable $createdAt;
    /** @var array<PageBlock> */
    private array $blocks;

    /** @throws RandomException */
    private function __construct()
    {
        $this->id = Id::generate();
        $this->slug = new Slug('test-page');
        $this->title = 'Test Page';
        $this->createdAt = new DateTimeImmutable();
        $this->blocks = [];
    }

    public static function make(): self
    {
        return new self();
    }

    public function withId(Id $id): self
    {
        $this->id = $id;
        return $this;
    }

    public function withSlug(string $slug): self
    {
        $this->slug = new Slug($slug);
        return $this;
    }

    public function withTitle(string $title): self
    {
        $this->title = $title;
        return $this;
    }

    public function withCreatedAt(DateTimeImmutable $createdAt): self
    {
        $this->createdAt = $createdAt;
        return $this;
    }

    /**
     * @param Id $templateId ID шаблона блока
     * @param array<string, mixed> $fieldValues Данные полей блока
     * @throws RandomException
     */
    public function withBlock(Id $templateId, array $fieldValues = []): self
    {
        $this->blocks[] = new PageBlock(
            id: Id::generate(),
            templateId: $templateId,
            fieldValues: $fieldValues,
            createdAt: new DateTimeImmutable(),
        );

        return $this;
    }

    public function withPageBlock(PageBlock $block): self
    {
        $this->blocks[] = $block;
        return $this;
    }

    /** @param array<PageBlock> $blocks */
    public function withBlocks(array $blocks): self
    {
        $this->blocks = $blocks;
        return $this;
    }

    public function build(): Page
    {
        $page = new Page(
            $this->id,
            $this->slug,
            $this->title,
            $this->createdAt,
        );

        if (!empty($this->blocks)) {
            $reflection = new ReflectionClass($page);
            $blocksProperty = $reflection->getProperty('blocks');
            $blocksProperty->setValue($page, $this->blocks);
        }

        return $page;
    }
}
