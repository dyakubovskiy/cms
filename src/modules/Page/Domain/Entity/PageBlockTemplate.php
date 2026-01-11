<?php

declare(strict_types=1);

namespace Modules\Page\Domain\Entity;

use DateTimeImmutable;
use InvalidArgumentException;
use Modules\Page\Domain\VO\Id;

final class PageBlockTemplate
{
    public function __construct(
        private Id $id,
        private string $name,
        /** @var array<string, mixed> */
        private array $fieldDefinitions,
        private DateTimeImmutable $createdAt,
        private DateTimeImmutable $updatedAt,
    ) {
        if (trim($name) === '') {
            throw new InvalidArgumentException('Template name cannot be empty');
        }
    }
}
