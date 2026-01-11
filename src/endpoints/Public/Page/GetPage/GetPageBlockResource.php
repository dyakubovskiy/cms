<?php

declare(strict_types=1);

namespace Endpoints\Public\Page\GetPage;

use Modules\Page\Domain\DTO\PageBlockRead;

final readonly class GetPageBlockResource
{
    /** @param array<string, mixed> $fields */
    public function __construct(
        public string $name,
        public array $fields,
    ) {
    }

    public static function fromPageBlockRead(PageBlockRead $blockRead): self
    {
        return new self($blockRead->templateName, $blockRead->fieldValues);
    }

    /**
     * @return array{
     *     name: string,
     *     fields: array<string, mixed>
     * }
     */
    public function toArray(): array
    {
        return [
            'name' => $this->name,
            'fields' => $this->fields,
        ];
    }
}
