<?php

declare(strict_types=1);

use PhpCsFixer\Fixer\Operator\ConcatSpaceFixer;
use PhpCsFixer\Fixer\PhpUnit\PhpUnitMethodCasingFixer;
use Symplify\EasyCodingStandard\Config\ECSConfig;

return ECSConfig::configure()
    ->withPaths([
        __DIR__ . '/src',
        __DIR__ . '/tests',
    ])
    ->withPreparedSets(
        psr12: true,
        common: true,
        cleanCode: true,
    )
    ->withConfiguredRule(PhpUnitMethodCasingFixer::class, [
        'case' => PhpUnitMethodCasingFixer::SNAKE_CASE,
    ])
    ->withSkip([
        ConcatSpaceFixer::class,
    ]);
