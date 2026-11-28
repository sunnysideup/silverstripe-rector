<?php

declare(strict_types=1);

use Netwerkstatt\SilverstripeRector\Rector\Deprecations\UserErrorToExceptionRector;
use Rector\Config\RectorConfig;

return RectorConfig::configure()
    ->withRules([
        UserErrorToExceptionRector::class,
    ]);
