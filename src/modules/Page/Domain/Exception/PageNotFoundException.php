<?php

declare(strict_types=1);

namespace Modules\Page\Domain\Exception;

use DomainException;

final class PageNotFoundException extends DomainException
{
    public static function withSlug(string $slug): self
    {
        return new self("Page with slug '{$slug}' not found");
    }

    public static function withId(string $id): self
    {
        return new self("Page with id '{$id}' not found");
    }
}
