<?php

declare(strict_types=1);

namespace Modules\Shared\AppService;

use OpenApi\Attributes as OA;

#[OA\Info(version: '1.0.0', title: 'CMS api documentation')]
#[OA\Server(
    url: '{scheme}://{host}/api/{apiVersion}',
    description: 'CMS api server',
    variables: [
        new OA\ServerVariable(serverVariable: 'scheme', default: 'http', enum: ['http', 'https']),
        new OA\ServerVariable(serverVariable: 'host', default: 'localhost', enum: [
            'localhost',
        ]),
        new OA\ServerVariable(serverVariable: 'apiVersion', default: 'v1', enum: ['v1']),
    ],
)]
abstract class Controller
{
}
