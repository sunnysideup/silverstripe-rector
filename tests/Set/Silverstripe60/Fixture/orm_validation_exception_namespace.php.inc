<?php

namespace Netwerkstatt\SilverstripeRector\Tests\Set\Silverstripe60\Fixture;

use SilverStripe\ORM\Validation\ValidationException;

class OrmValidationExceptionNamespace
{
    public function fail(): void
    {
        throw new ValidationException('Nope');
    }
}
?>
-----
<?php

namespace Netwerkstatt\SilverstripeRector\Tests\Set\Silverstripe60\Fixture;

use SilverStripe\Core\Validation\ValidationException;

class OrmValidationExceptionNamespace
{
    public function fail(): void
    {
        throw new ValidationException('Nope');
    }
}
?>
