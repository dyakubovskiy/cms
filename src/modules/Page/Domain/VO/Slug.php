<?php

declare(strict_types=1);

namespace Modules\Page\Domain\VO;

use InvalidArgumentException;

final readonly class Slug
{
    public function __construct(
        private string $value
    ) {
        if (!$this->isValid($value)) {
            throw new InvalidArgumentException(
                "Invalid slug format: '{$value}'. Must contain only lowercase letters, numbers, and hyphens."
            );
        }
    }

    public static function fromString(string $value): self
    {
        $normalized = strtolower(trim($value));

        return new self($normalized);
    }

    public function toString(): string
    {
        return $this->value;
    }

    public function equals(self $other): bool
    {
        return $this->value === $other->value;
    }

    private function isValid(string $value): bool
    {
        if (empty($value) || strlen($value) > 255) {
            return false;
        }

        return (bool) preg_match('/^[a-z0-9-]+$/', $value);
    }
}
