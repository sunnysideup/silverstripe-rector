<?php

namespace Netwerkstatt\SilverstripeRector\Tests\CMS\MetaTagsHookReturnsStringRector\Fixture;

use SilverStripe\CMS\Model\SiteTree;

class PageMetaTagsReturnsArray extends SiteTree
{
    public function MetaTags($includeTitle = true)
    {
        $tags = [];
        $tags[] = '<meta name="robots" content="noindex">';

        return $tags;
    }
}
?>
-----
<?php

namespace Netwerkstatt\SilverstripeRector\Tests\CMS\MetaTagsHookReturnsStringRector\Fixture;

use SilverStripe\CMS\Model\SiteTree;

class PageMetaTagsReturnsArray extends SiteTree
{
    public function MetaTags($includeTitle = true)
    {
        $tags = [];
        $tags[] = '<meta name="robots" content="noindex">';

        return implode("\n", $tags);
    }
}
?>
