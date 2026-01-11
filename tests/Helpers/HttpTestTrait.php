<?php

declare(strict_types=1);

namespace Tests\Helpers;

use Nyholm\Psr7\Factory\Psr17Factory;
use Nyholm\Psr7Server\ServerRequestCreator;
use Psr\Http\Message\ResponseInterface;
use Slim\App;

trait HttpTestTrait
{
    private ?App $app = null;

    protected function httpPostJson(string $uri, array $payload = []): ResponseInterface
    {
        $app = $this->getApp();

        $factory = new Psr17Factory();
        $creator = new ServerRequestCreator(
            $factory,
            $factory,
            $factory,
            $factory
        );

        // Создаем пустой request
        $request = $creator->fromArrays([
            'REQUEST_METHOD' => 'POST',
            'REQUEST_URI' => $uri,
            'CONTENT_TYPE' => 'application/json',
        ]);

        // Устанавливаем parsedBody для теста (чтобы Middleware видел данные)
        $request = $request->withParsedBody($payload);

        // Опционально пишем тело JSON (тоже может пригодиться)
        $request->getBody()->write(json_encode($payload));
        $request->getBody()->rewind();

        // Проверим, что parsedBody действительно есть
        // var_dump($request->getParsedBody());

        return $app->handle($request);
    }

    protected function httpGetJson(string $uri, array $query = []): ResponseInterface
    {
        $app = $this->getApp();

        $factory = new Psr17Factory();
        $creator = new ServerRequestCreator(
            $factory,
            $factory,
            $factory,
            $factory
        );

        if ($query !== []) {
            $uri .= '?' . http_build_query($query);
        }

        $request = $creator->fromArrays([
            'REQUEST_METHOD' => 'GET',
            'REQUEST_URI' => $uri,
            'QUERY_STRING' => http_build_query($query),
            'CONTENT_TYPE' => 'application/json',
        ]);

        return $app->handle($request);
    }

    private function getApp(): App
    {
        if ($this->app !== null) {
            return $this->app;
        }

        /** @var callable $factory */
        $factory = require __DIR__ . '/../../src/config/app.php';

        return $this->app = $factory($this->container);
    }
}
