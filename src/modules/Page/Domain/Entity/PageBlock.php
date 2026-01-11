<?php

declare(strict_types=1);

namespace Modules\Page\Domain\Entity;

use DateTimeImmutable;
use Modules\Page\Domain\VO\Id;

final class PageBlock
{
    private Id $id;
    private Id $templateId;
    /** @var array<string, mixed> */
    private array $fieldValues;
    private DateTimeImmutable $createdAt;

    /** @param array<string, mixed> $fieldValues */
    public function __construct(
        Id $id,
        Id $templateId,
        /** @var array<string> $fieldValues  */
        array $fieldValues,
        DateTimeImmutable $createdAt,
    ) {
        $this->id = $id;
        $this->templateId = $templateId;
        $this->fieldValues = $fieldValues;
        $this->createdAt = $createdAt;
    }

    /** @param array<string, mixed> $newValues */
    public function updateFieldValues(array $newValues): void
    {
        $this->fieldValues = $newValues;
    }
}
