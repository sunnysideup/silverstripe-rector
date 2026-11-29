<?php

namespace Netwerkstatt\SilverstripeRector\Tests\Set\Silverstripe60\Fixture;

use SilverStripe\ORM\Validation\ValidationResult;
use SilverStripe\ORM\DataObject;

class OrmValidationNamespace extends DataObject
{
    public function validate(): ValidationResult
    {
        return parent::validate();
    }
}
?>
-----
<?php

namespace Netwerkstatt\SilverstripeRector\Tests\Set\Silverstripe60\Fixture;

use SilverStripe\Core\Validation\ValidationResult;
use SilverStripe\ORM\DataObject;

class OrmValidationNamespace extends DataObject
{
    public function validate(): ValidationResult
    {
        return parent::validate();
    }
}
?>
