<?php

declare(strict_types=1);

namespace Modules\Page\Infrastructure;

use DateMalformedStringException;
use DateTimeImmutable;
use Modules\Page\Domain\Entity\PageBlockTemplate;
use Modules\Page\Domain\VO\Id;
use ReflectionClass;
use ReflectionException;

final class PageBlockTemplateMapper
{
    /**
     * @param PageBlockTemplate $template
     * @return array<string, mixed>
     * @throws ReflectionException
     */
    public function toArray(PageBlockTemplate $template): array
    {
        $r = new ReflectionClass($template);

        return [
            'id' => $this->get($r, $template, 'id')->toString(),
            'name' => $this->get($r, $template, 'name'),
            'field_definitions' => json_encode(
                $this->get($r, $template, 'fieldDefinitions')
            ),
            'created_at' => $this->get($r, $template, 'createdAt')->format('Y-m-d H:i:s'),
            'updated_at' => $this->get($r, $template, 'updatedAt')->format('Y-m-d H:i:s'),
        ];
    }

    /**
     * @param array{
     *   id: string,
     *   name: string,
     *   field_definitions: string,
     *   created_at: string,
     *   updated_at: string
     * } $data
     * @return PageBlockTemplate
     * @throws DateMalformedStringException
     */
    public function fromArray(array $data): PageBlockTemplate
    {
        return new PageBlockTemplate(
            new Id($data['id']),
            $data['name'],
            json_decode($data['field_definitions'], true),
            new DateTimeImmutable($data['created_at']),
            new DateTimeImmutable($data['updated_at']),
        );
    }

    /**
     * @param ReflectionClass<PageBlockTemplate> $r
     * @param PageBlockTemplate $o
     * @param string $p
     * @return mixed
     * @throws ReflectionException
     */
    private function get(ReflectionClass $r, PageBlockTemplate $o, string $p): mixed
    {
        $prop = $r->getProperty($p);
        return $prop->getValue($o);
    }
}
