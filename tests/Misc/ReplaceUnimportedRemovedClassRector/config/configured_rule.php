<?php

declare(strict_types=1);

use Netwerkstatt\SilverstripeRector\Rector\Misc\ReplaceUnimportedRemovedClassRector;
use Rector\Config\RectorConfig;

return static function (RectorConfig $rectorConfig): void {
    $rectorConfig->ruleWithConfiguration(ReplaceUnimportedRemovedClassRector::class, [
        'SilverStripe\\ORM\\DataExtension' => 'SilverStripe\\Core\\Extension',
        'SilverStripe\\CMS\\Model\\SiteTreeExtension' => 'SilverStripe\\Core\\Extension',
    ]);
    $rectorConfig->importNames();
};
