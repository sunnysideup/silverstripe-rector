<?php

namespace Netwerkstatt\SilverstripeRector\Tests\DataObject\DataObjectValidateReturnTypeRector\Fixture;

use SilverStripe\ORM\DataObject;

class WrongReturnType extends DataObject
{
    public function validate(): ?bool
    {
        return true;
    }
}
?>
-----
<?php

namespace Netwerkstatt\SilverstripeRector\Tests\DataObject\DataObjectValidateReturnTypeRector\Fixture;

use SilverStripe\ORM\DataObject;

class WrongReturnType extends DataObject
{
    public function validate(): \SilverStripe\Core\Validation\ValidationResult
    {
        return true;
    }
}
?>
