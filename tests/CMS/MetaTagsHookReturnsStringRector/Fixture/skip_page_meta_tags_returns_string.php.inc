<?php

namespace Netwerkstatt\SilverstripeRector\Tests\CMS\MetaTagsHookReturnsStringRector\Fixture;

use SilverStripe\CMS\Model\SiteTree;

class SkipPageMetaTagsReturnsString extends SiteTree
{
    public function MetaTags($includeTitle = true)
    {
        $tags = '<meta name="robots" content="noindex">';

        return $tags;
    }
}
?>
