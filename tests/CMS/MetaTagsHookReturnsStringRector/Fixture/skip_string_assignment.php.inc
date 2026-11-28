<?php

namespace Netwerkstatt\SilverstripeRector\Tests\CMS\MetaTagsHookReturnsStringRector\Fixture;

use SilverStripe\Core\Extension;

class SkipStringAssignment extends Extension
{
    public function updateMetaTags(&$tags)
    {
        $tags = $tags . '<meta name="robots" content="noindex">';
        $tags = '<meta name="robots" content="noindex">';
    }
}
?>
