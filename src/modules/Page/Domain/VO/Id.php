<?php

declare(strict_types=1);

namespace Modules\Page\Domain\VO;

use InvalidArgumentException;
use Random\RandomException;

final readonly class Id
{
    public function __construct(
        private string $value
    ) {
        if (!$this->isValid($value)) {
            throw new InvalidArgumentException("Invalid UUID format: {$value}");
        }
    }

    public static function fromString(string $value): self
    {
        return new self($value);
    }

    /** @throws RandomException */
    public static function generate(): self
    {
        return new self(self::generateV7());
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
        return (bool) preg_match(
            '/^[0-9a-f]{8}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{12}$/i',
            $value
        );
    }

    /** @throws RandomException */
    private static function generateV7(): string
    {
        $timestampMs = (int) (microtime(true) * 1000);
        $randomBytes = random_bytes(10);

        $timestampHex = str_pad(dechex($timestampMs), 12, '0', STR_PAD_LEFT);
        $randomHex = bin2hex($randomBytes);

        return sprintf(
            '%s-%s-7%s-%04x-%s',
            substr($timestampHex, 0, 8),
            substr($timestampHex, 8, 4),
            substr($randomHex, 0, 3),
            hexdec(substr($randomHex, 3, 4)) & 0x3fff | 0x8000,
            substr($randomHex, 7, 12)
        );
    }
}
