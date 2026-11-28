<?php

namespace Netwerkstatt\SilverstripeRector\Tests\CMS\MetaTagsHookReturnsStringRector\Fixture;

use SilverStripe\Core\Extension;

class AppendToTagsArray extends Extension
{
    public function updateMetaTags(&$tags)
    {
        $tags[] = '<meta name="robots" content="noindex">';
    }
}
?>
-----
<?php

namespace Netwerkstatt\SilverstripeRector\Tests\CMS\MetaTagsHookReturnsStringRector\Fixture;

use SilverStripe\Core\Extension;

class AppendToTagsArray extends Extension
{
    public function updateMetaTags(&$tags)
    {
        $tags[] = '<meta name="robots" content="noindex">';
        if (is_array($tags)) {
            $tags = implode("\n", $tags);
        }
    }
}
?>
