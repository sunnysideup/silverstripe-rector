<?php

namespace Netwerkstatt\SilverstripeRector\Tests\Deprecations\UserErrorToExceptionRector\Fixture;

class SkipOtherLevels
{
    public function run()
    {
        user_error('careful', E_USER_WARNING);
        user_error('deprecated', E_USER_DEPRECATED);
        user_error('notice');
        trigger_error('notice', E_USER_NOTICE);
    }
}
?>
