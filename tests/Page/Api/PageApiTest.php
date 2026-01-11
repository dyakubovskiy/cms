<?php

declare(strict_types=1);

use Tests\Page\Dataset\PageSeeder;

uses(Tests\TestCase::class);

describe('Page api tests', function (): void {
    it('creates page', function () {
        // Action
        $response = $this->httpPostJson('/api/v1/private/page', [
            'slug' => 'hello-world',
            'title' => 'Hello world',
        ]);

        // Assert
        expect($response->getStatusCode())->toBe(201);
    });

    it('get page by slug', function () {
        // Arrange
        /** @var PageSeeder $pageSeeder */
        $slug = 'main-page-site';
        $title = 'Main Page Site';
        $pageId = '019b8e93-cfaa-7e4d-ad01-4c442ea9500f';

        $pageSeeder = $this->container->get(PageSeeder::class);

        $pageSeeder
            ->page()
            ->withSlug($slug)
            ->withTitle($title)
            ->withId($pageId)
            ->withCreatedAt(new DateTimeImmutable('2026-01-05 17:00:00'))
            ->withBlocks([
                [
                    'template' => [
                        'id' => '019b8e94-6bdd-7d76-b6f5-7246a063994c',
                        'name' => 'hero',
                        'fields' => [
                            ['key' => 'title', 'type' => 'string'],
                            ['key' => 'desc', 'type' => 'string'],
                        ],
                    ],
                    'block' => [
                        'id' => '019b8e94-9b33-7d6d-b5e9-a2925cc3e53a',
                        'templateId' => '019b8e94-6bdd-7d76-b6f5-7246a063994c',
                        'fields' => [
                            'title' => 'Hello! Main page',
                            'desc' => 'Its a site main page',
                        ],
                    ],
                ],
            ])
            ->save();

        // Action
        $response = $this->httpGetJson("/api/v1/page/$slug");

        // Assert
        expect($response->getStatusCode())->toBe(200);
        $data = json_decode((string) $response->getBody(), true);

        expect($data)->toMatchArray([
            'title' => $title,
            'slug' => $slug,
            'blocks' => [
                [
                    'name' => 'hero',
                    'fields' => [
                        'title' => 'Hello! Main page',
                        'desc' => 'Its a site main page',
                    ],
                ],
            ],
        ]);

    });
});
