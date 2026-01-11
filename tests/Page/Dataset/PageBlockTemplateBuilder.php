<?php

declare(strict_types=1);

namespace Tests\Page\Dataset;

use DateTimeImmutable;
use Modules\Page\Domain\Entity\PageBlockTemplate;
use Modules\Page\Domain\VO\Id;
use Random\RandomException;

final class PageBlockTemplateBuilder
{
    private Id $id;
    private string $name;
    /** @var array<string, mixed> */
    private array $fieldDefinitions;
    private DateTimeImmutable $createdAt;
    private DateTimeImmutable $updatedAt;

    /** @throws RandomException */
    private function __construct()
    {
        $this->id = Id::generate();
        $this->name = 'default-template';
        $this->fieldDefinitions = [];
        $this->createdAt = new DateTimeImmutable();
        $this->updatedAt = new DateTimeImmutable();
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

    public function withName(string $name): self
    {
        $this->name = $name;
        return $this;
    }

    /**
     * @param array<string, mixed> $fieldDefinitions
     */
    public function withFieldDefinitions(array $fieldDefinitions): self
    {
        $this->fieldDefinitions = $fieldDefinitions;
        return $this;
    }

    public function withCreatedAt(DateTimeImmutable $createdAt): self
    {
        $this->createdAt = $createdAt;
        return $this;
    }

    public function withUpdatedAt(DateTimeImmutable $updatedAt): self
    {
        $this->updatedAt = $updatedAt;
        return $this;
    }

    public function build(): PageBlockTemplate
    {
        return new PageBlockTemplate(
            $this->id,
            $this->name,
            $this->fieldDefinitions,
            $this->createdAt,
            $this->updatedAt,
        );
    }
}
