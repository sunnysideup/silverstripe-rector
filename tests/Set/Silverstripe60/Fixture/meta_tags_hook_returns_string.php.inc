<?php

namespace Netwerkstatt\SilverstripeRector\Tests\Set\Silverstripe60\Fixture;

use SilverStripe\ORM\DataExtension;

class MetaTagsHookReturnsString extends DataExtension
{
    public function MetaTags(&$tags)
    {
        $tags[] = '<meta name="robots" content="noindex">';
    }
}
?>
-----
<?php

namespace Netwerkstatt\SilverstripeRector\Tests\Set\Silverstripe60\Fixture;

use SilverStripe\Core\Extension;

class MetaTagsHookReturnsString extends Extension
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
