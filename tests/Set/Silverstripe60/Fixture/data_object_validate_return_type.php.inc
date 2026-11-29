<?php

namespace Netwerkstatt\SilverstripeRector\Tests\Set\Silverstripe60\Fixture;

use SilverStripe\ORM\DataObject;

class DataObjectValidateReturnType extends DataObject
{
    public function validate()
    {
        $result = parent::validate();

        return $result;
    }
}
?>
-----
<?php

namespace Netwerkstatt\SilverstripeRector\Tests\Set\Silverstripe60\Fixture;

use SilverStripe\Core\Validation\ValidationResult;
use SilverStripe\ORM\DataObject;

class DataObjectValidateReturnType extends DataObject
{
    public function validate(): ValidationResult
    {
        $result = parent::validate();

        return $result;
    }
}
?>
