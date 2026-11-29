<?php

namespace Netwerkstatt\SilverstripeRector\Tests\DataObject\DataObjectValidateReturnTypeRector\Fixture;

use Override;
use SilverStripe\ORM\DataObject;

class UntypedValidate extends DataObject
{
    /**
     * @return ValidationResult
     */
    #[Override]
    public function validate()
    {
        $result = parent::validate();

        return $result;
    }
}
?>
-----
<?php

namespace Netwerkstatt\SilverstripeRector\Tests\DataObject\DataObjectValidateReturnTypeRector\Fixture;

use Override;
use SilverStripe\ORM\DataObject;

class UntypedValidate extends DataObject
{
    /**
     * @return ValidationResult
     */
    #[Override]
    public function validate(): \SilverStripe\Core\Validation\ValidationResult
    {
        $result = parent::validate();

        return $result;
    }
}
?>
