<?php

declare(strict_types=1);

use PhpCsFixer\Config;
use PhpCsFixer\Finder;

$finder = Finder::create()
    ->in(__DIR__ . '/src')
    ->in(__DIR__ . '/tests');

return new Config()
    ->setRules([
        '@PSR12' => true,
        'declare_strict_types' => true,

        'array_syntax' => ['syntax' => 'short'],
        'ordered_imports' => true,
        'single_import_per_statement' => true,
        'no_unused_imports' => true,

        'function_typehint_space' => true,
        'method_argument_space' => [
            'on_multiline' => 'ensure_fully_multiline',
            'keep_multiple_spaces_after_comma' => false,
        ],

        'binary_operator_spaces' => [
            'default' => 'single_space',
        ],
    ])
    ->setFinder($finder);
