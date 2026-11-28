<?php

namespace Netwerkstatt\SilverstripeRector\Tests\CMS\MetaTagsHookReturnsStringRector\Fixture;

use SilverStripe\Core\Extension;

class AssignFromMethodCall extends Extension
{
    public function updateMetaTags(&$tags)
    {
        $tags = $this->getOwner()->getMyTags();
    }
}
?>
-----
<?php

namespace Netwerkstatt\SilverstripeRector\Tests\CMS\MetaTagsHookReturnsStringRector\Fixture;

use SilverStripe\Core\Extension;

class AssignFromMethodCall extends Extension
{
    public function updateMetaTags(&$tags)
    {
        $tags = $this->getOwner()->getMyTags();
        if (is_array($tags)) {
            $tags = implode("\n", $tags);
        }
    }
}
?>
