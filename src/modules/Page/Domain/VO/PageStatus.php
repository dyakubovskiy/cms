<?php

declare(strict_types=1);

namespace Modules\Page\Domain\VO;

use InvalidArgumentException;

enum PageStatus: string
{
    case Active = 'active';
    case Inactive = 'inactive';

    public static function fromString(string $value): self
    {
        return match (strtolower($value)) {
            'active' => self::Active,
            'inactive' => self::Inactive,
            default => throw new InvalidArgumentException("Invalid status: {$value}. Must be 'active' or 'inactive'.")
        };
    }

    public function isActive(): bool
    {
        return $this === self::Active;
    }

    public function isInactive(): bool
    {
        return $this === self::Inactive;
    }
}
