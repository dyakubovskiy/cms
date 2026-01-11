<?php

declare(strict_types=1);

namespace Endpoints\Private\Page\CreatePage;

use Modules\Shared\Infrastructure\Request\ValidatedRequest;
use OpenApi\Attributes as OA;
use Webmozart\Assert\Assert;

#[OA\Schema(
    required: ['slug', 'title'],
    properties: [
        new OA\Property(property: 'slug', type: 'string', example: 'main-page'),
        new OA\Property(property: 'title', type: 'string', example: 'Main page'),
    ],
)]
final readonly class CreatePageRequest implements ValidatedRequest
{
    public function __construct(
        public string $slug,
        public string $title,
    ) {
        Assert::stringNotEmpty($slug);
        Assert::stringNotEmpty($title);
    }

    public static function fromArray(array $data): self
    {
        return new self(
            (string) ($data['slug'] ?? ''),
            (string) ($data['title'] ?? ''),
        );
    }
}
