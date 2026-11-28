<?php

declare(strict_types=1);

use Netwerkstatt\SilverstripeRector\Rector\Deprecations\CsvFunctionsEscapeArgumentRector;
use Rector\Config\RectorConfig;

return RectorConfig::configure()
    ->withRules([
        CsvFunctionsEscapeArgumentRector::class,
    ]);
