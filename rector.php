<?php

declare(strict_types=1);

use Rector\Config\RectorConfig;

return RectorConfig::configure()
    ->withPaths([
        __DIR__ . '/src',
        __DIR__ . '/tests',
    ])

    ->withPhpSets(php82: true) // version de PHP installée dans le projet
    ->withTypeCoverageLevel(0)
;
