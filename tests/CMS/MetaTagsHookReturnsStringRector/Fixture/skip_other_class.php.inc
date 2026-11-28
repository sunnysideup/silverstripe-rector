<?php

namespace Netwerkstatt\SilverstripeRector\Tests\CMS\MetaTagsHookReturnsStringRector\Fixture;

class SkipOtherClass
{
    public function updateMetaTags(&$tags)
    {
        $tags[] = '<meta name="robots" content="noindex">';
    }
}
?>
