<?php

namespace Netwerkstatt\SilverstripeRector\Tests\Misc\ReplaceUnimportedRemovedClassRector\Fixture;

class ExtendsUnimportedSiteTreeExtension extends SiteTreeExtension
{
}
?>
-----
<?php

namespace Netwerkstatt\SilverstripeRector\Tests\Misc\ReplaceUnimportedRemovedClassRector\Fixture;

use SilverStripe\Core\Extension;

class ExtendsUnimportedSiteTreeExtension extends Extension
{
}
?>
