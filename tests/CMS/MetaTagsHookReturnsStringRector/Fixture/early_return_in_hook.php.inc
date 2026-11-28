<?php

namespace Netwerkstatt\SilverstripeRector\Tests\CMS\MetaTagsHookReturnsStringRector\Fixture;

use SilverStripe\Core\Extension;

class EarlyReturnInHook extends Extension
{
    public function updateMetaTags(&$tags)
    {
        if (! $this->getOwner()->exists()) {
            return;
        }
        $tags[] = '<meta name="robots" content="noindex">';
    }
}
?>
-----
<?php

namespace Netwerkstatt\SilverstripeRector\Tests\CMS\MetaTagsHookReturnsStringRector\Fixture;

use SilverStripe\Core\Extension;

class EarlyReturnInHook extends Extension
{
    public function updateMetaTags(&$tags)
    {
        if (! $this->getOwner()->exists()) {
            if (is_array($tags)) {
                $tags = implode("\n", $tags);
            }
            return;
        }
        $tags[] = '<meta name="robots" content="noindex">';
        if (is_array($tags)) {
            $tags = implode("\n", $tags);
        }
    }
}
?>
