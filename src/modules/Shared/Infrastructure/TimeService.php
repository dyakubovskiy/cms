<?php

declare(strict_types=1);

namespace Modules\Shared\Infrastructure;

use DateTimeImmutable;

final class TimeService
{
    private ?DateTimeImmutable $fake = null;

    public function setFake(DateTimeImmutable $dateTime): void
    {
        $this->fake = $dateTime;
    }

    public function getCurrent(): DateTimeImmutable
    {
        if ($this->fake !== null) {
            return $this->fake;
        }

        return new DateTimeImmutable();
    }
}
