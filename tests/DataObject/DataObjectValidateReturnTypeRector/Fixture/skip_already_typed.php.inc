<?php

namespace Netwerkstatt\SilverstripeRector\Tests\DataObject\DataObjectValidateReturnTypeRector\Fixture;

use SilverStripe\Core\Validation\ValidationResult;
use SilverStripe\ORM\DataObject;

class SkipAlreadyTyped extends DataObject
{
    public function validate(): ValidationResult
    {
        return parent::validate();
    }
}
?>
