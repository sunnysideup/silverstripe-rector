<?php

namespace Netwerkstatt\SilverstripeRector\Tests\Deprecations\UserErrorToExceptionRector\Fixture;

class InvalidArgument
{
    public function run(string $mode = '')
    {
        if ($mode && ! in_array($mode, ['add', 'remove'], true)) {
            user_error('Mode must be either "add" or "remove" or not set at all', E_USER_ERROR);
        }
    }
}
?>
-----
<?php

namespace Netwerkstatt\SilverstripeRector\Tests\Deprecations\UserErrorToExceptionRector\Fixture;

class InvalidArgument
{
    public function run(string $mode = '')
    {
        if ($mode && ! in_array($mode, ['add', 'remove'], true)) {
            throw new \InvalidArgumentException('Mode must be either "add" or "remove" or not set at all');
        }
    }
}
?>
