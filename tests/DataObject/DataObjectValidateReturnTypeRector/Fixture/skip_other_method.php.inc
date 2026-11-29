<?php

namespace Netwerkstatt\SilverstripeRector\Tests\DataObject\DataObjectValidateReturnTypeRector\Fixture;

use SilverStripe\ORM\DataObject;

class SkipOtherMethod extends DataObject
{
    public function validateSomething()
    {
        return true;
    }
}
?>
