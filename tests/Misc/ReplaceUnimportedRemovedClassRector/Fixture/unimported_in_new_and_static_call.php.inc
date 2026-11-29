<?php

namespace Netwerkstatt\SilverstripeRector\Tests\Misc\ReplaceUnimportedRemovedClassRector\Fixture;

class UnimportedInNewAndStaticCall
{
    public function run(): void
    {
        $a = new DataExtension();
        $b = DataExtension::class;
    }
}
?>
-----
<?php

namespace Netwerkstatt\SilverstripeRector\Tests\Misc\ReplaceUnimportedRemovedClassRector\Fixture;

use SilverStripe\Core\Extension;

class UnimportedInNewAndStaticCall
{
    public function run(): void
    {
        $a = new Extension();
        $b = Extension::class;
    }
}
?>
