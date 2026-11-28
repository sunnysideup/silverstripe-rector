<?php

declare(strict_types=1);

use Netwerkstatt\SilverstripeRector\Rector\CMS\MetaTagsHookReturnsStringRector;
use Rector\Config\RectorConfig;

return RectorConfig::configure()
    ->withRules([
        MetaTagsHookReturnsStringRector::class,
    ]);
