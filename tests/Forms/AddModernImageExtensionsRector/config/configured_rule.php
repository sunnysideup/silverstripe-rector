<?php

declare(strict_types=1);

use Rector\Config\RectorConfig;
use Netwerkstatt\SilverstripeRector\Rector\Forms\AddModernImageExtensionsRector;

return RectorConfig::configure()
    ->withConfiguredRule(AddModernImageExtensionsRector::class, [
        AddModernImageExtensionsRector::TRIGGER_EXTENSIONS => ['jpg', 'jpeg', 'png'],
        AddModernImageExtensionsRector::EXTENSIONS_TO_ADD => ['webp', 'avif'],
    ]);
