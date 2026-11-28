<?php

declare(strict_types=1);

use Netwerkstatt\SilverstripeRector\Rector\Console\RemoveVerboseInputOptionRector;
use Rector\Config\RectorConfig;

return RectorConfig::configure()
    ->withRules([
        RemoveVerboseInputOptionRector::class,
    ]);
