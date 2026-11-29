<?php

namespace Netwerkstatt\SilverstripeRector\Tests\Set\Silverstripe60\Fixture;

use SilverStripe\Core\Validation\ValidationResult;
use SilverStripe\ORM\DataObject;

class SkipCoreValidationNamespace extends DataObject
{
    public function validate(): ValidationResult
    {
        return parent::validate();
    }
}
?>
