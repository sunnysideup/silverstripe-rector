<?php

namespace Netwerkstatt\SilverstripeRector\Tests\DataObject\DataObjectValidateReturnTypeRector\Fixture;

use SilverStripe\ORM\DataObject;

class SkipStaticValidate extends DataObject
{
    public static function validate()
    {
        return true;
    }
}
?>
