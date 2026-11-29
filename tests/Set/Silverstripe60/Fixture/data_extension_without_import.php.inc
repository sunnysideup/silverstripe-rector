<?php

namespace Netwerkstatt\SilverstripeRector\Tests\Set\Silverstripe60\Fixture;

use SilverStripe\Forms\FieldList;

class DataExtensionWithoutImport extends DataExtension
{
    public function updateCMSFields(FieldList $fields)
    {
    }
}
?>
-----
<?php

namespace Netwerkstatt\SilverstripeRector\Tests\Set\Silverstripe60\Fixture;

use SilverStripe\Core\Extension;
use SilverStripe\Forms\FieldList;

class DataExtensionWithoutImport extends Extension
{
    public function updateCMSFields(FieldList $fields)
    {
    }
}
?>
