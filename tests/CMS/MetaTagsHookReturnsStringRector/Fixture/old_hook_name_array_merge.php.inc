<?php

namespace Netwerkstatt\SilverstripeRector\Tests\CMS\MetaTagsHookReturnsStringRector\Fixture;

use SilverStripe\Core\Extension;

class OldHookNameArrayMerge extends Extension
{
    public function MetaTags(&$tags)
    {
        $tags = array_merge((array) $tags, ['<meta name="author" content="me">']);
    }
}
?>
-----
<?php

namespace Netwerkstatt\SilverstripeRector\Tests\CMS\MetaTagsHookReturnsStringRector\Fixture;

use SilverStripe\Core\Extension;

class OldHookNameArrayMerge extends Extension
{
    public function MetaTags(&$tags)
    {
        $tags = array_merge((array) $tags, ['<meta name="author" content="me">']);
        if (is_array($tags)) {
            $tags = implode("\n", $tags);
        }
    }
}
?>
