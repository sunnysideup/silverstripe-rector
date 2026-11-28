<?php

namespace Netwerkstatt\SilverstripeRector\Tests\CMS\MetaTagsHookReturnsStringRector\Fixture;

use Some\Unknown\Module\MyBaseExtension;

class UnresolvableParentExtension extends MyBaseExtension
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

use Some\Unknown\Module\MyBaseExtension;

class UnresolvableParentExtension extends MyBaseExtension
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
