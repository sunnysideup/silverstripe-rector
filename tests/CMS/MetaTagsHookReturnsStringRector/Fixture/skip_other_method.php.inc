<?php

namespace Netwerkstatt\SilverstripeRector\Tests\CMS\MetaTagsHookReturnsStringRector\Fixture;

use SilverStripe\Core\Extension;

class SkipOtherMethod extends Extension
{
    public function updateMetaComponents(&$tags)
    {
        $tags['robots'] = ['attributes' => ['name' => 'robots', 'content' => 'noindex']];
    }
}
?>
