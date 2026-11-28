<?php

namespace Netwerkstatt\SilverstripeRector\Tests\CMS\MetaTagsHookReturnsStringRector\Fixture;

use SilverStripe\ORM\DataExtension;

class AssignArrayToTags extends DataExtension
{
    public function updateMetaTags(&$metaTags)
    {
        $extra = $this->getOwner()->Title;
        $metaTags = [
            '<title>' . $extra . '</title>',
            '<meta name="robots" content="noindex">',
        ];
    }
}
?>
-----
<?php

namespace Netwerkstatt\SilverstripeRector\Tests\CMS\MetaTagsHookReturnsStringRector\Fixture;

use SilverStripe\ORM\DataExtension;

class AssignArrayToTags extends DataExtension
{
    public function updateMetaTags(&$metaTags)
    {
        $extra = $this->getOwner()->Title;
        $metaTags = [
            '<title>' . $extra . '</title>',
            '<meta name="robots" content="noindex">',
        ];
        if (is_array($metaTags)) {
            $metaTags = implode("\n", $metaTags);
        }
    }
}
?>
