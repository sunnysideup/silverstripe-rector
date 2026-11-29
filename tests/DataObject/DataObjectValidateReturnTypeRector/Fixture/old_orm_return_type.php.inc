<?php

namespace Netwerkstatt\SilverstripeRector\Tests\DataObject\DataObjectValidateReturnTypeRector\Fixture;

use SilverStripe\ORM\DataObject;
use SilverStripe\ORM\ValidationResult;

class OldOrmReturnType extends DataObject
{
    public function validate(): ValidationResult
    {
        return parent::validate();
    }
}
?>
-----
<?php

namespace Netwerkstatt\SilverstripeRector\Tests\DataObject\DataObjectValidateReturnTypeRector\Fixture;

use SilverStripe\ORM\DataObject;
use SilverStripe\ORM\ValidationResult;

class OldOrmReturnType extends DataObject
{
    public function validate(): \SilverStripe\Core\Validation\ValidationResult
    {
        return parent::validate();
    }
}
?>
