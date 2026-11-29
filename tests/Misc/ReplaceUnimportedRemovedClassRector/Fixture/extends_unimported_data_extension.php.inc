<?php

namespace Netwerkstatt\SilverstripeRector\Tests\Misc\ReplaceUnimportedRemovedClassRector\Fixture;

use SilverStripe\Forms\FieldList;

class ExtendsUnimportedDataExtension extends DataExtension
{
    public function updateCMSFields(FieldList $fields)
    {
    }
}
?>
-----
<?php

namespace Netwerkstatt\SilverstripeRector\Tests\Misc\ReplaceUnimportedRemovedClassRector\Fixture;

use SilverStripe\Core\Extension;
use SilverStripe\Forms\FieldList;

class ExtendsUnimportedDataExtension extends Extension
{
    public function updateCMSFields(FieldList $fields)
    {
    }
}
?>
