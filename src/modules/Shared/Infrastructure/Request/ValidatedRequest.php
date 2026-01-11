<?php

declare(strict_types=1);

namespace Modules\Shared\Infrastructure\Request;

interface ValidatedRequest
{
    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self;
}
