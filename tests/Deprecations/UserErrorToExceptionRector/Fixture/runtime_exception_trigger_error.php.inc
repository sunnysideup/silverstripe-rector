<?php

namespace Netwerkstatt\SilverstripeRector\Tests\Deprecations\UserErrorToExceptionRector\Fixture;

class RuntimeException
{
    public function run($file)
    {
        if (! file_exists($file)) {
            trigger_error('Could not find ' . $file, \E_USER_ERROR);
        }
    }
}
?>
-----
<?php

namespace Netwerkstatt\SilverstripeRector\Tests\Deprecations\UserErrorToExceptionRector\Fixture;

class RuntimeException
{
    public function run($file)
    {
        if (! file_exists($file)) {
            throw new \RuntimeException('Could not find ' . $file);
        }
    }
}
?>
