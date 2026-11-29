<?php

namespace Netwerkstatt\SilverstripeRector\Tests\Misc\ReplaceUnimportedRemovedClassRector\Fixture;

class SkipFullyQualified extends \Some\Other\Vendor\DataExtension
{
}
?>
-----
<?php

namespace Netwerkstatt\SilverstripeRector\Tests\Misc\ReplaceUnimportedRemovedClassRector\Fixture;

use Some\Other\Vendor\DataExtension;

class SkipFullyQualified extends DataExtension
{
}
?>
