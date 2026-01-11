<?php

declare(strict_types=1);

namespace Modules\Page\Domain\DTO;

final readonly class PageBlockRead
{
    /**
     * @param array<string, mixed> $fieldValues
     */
    public function __construct(
        public string $id,
        public string $templateId,
        public string $templateName,
        public array $fieldValues,
    ) {
    }

    /**
     * @return array{
     *     id: string,
     *     templateId: string,
     *     templateName: string,
     *     fieldValues: array<string, mixed>
     * }
     */
    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'templateId' => $this->templateId,
            'templateName' => $this->templateName,
            'fieldValues' => $this->fieldValues,
        ];
    }
}
