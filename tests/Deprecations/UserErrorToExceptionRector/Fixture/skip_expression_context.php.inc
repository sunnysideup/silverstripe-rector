<?php

namespace Netwerkstatt\SilverstripeRector\Tests\Deprecations\UserErrorToExceptionRector\Fixture;

class SkipExpressionContext
{
    public function run($value)
    {
        $value or user_error('Value must be set', E_USER_ERROR);
    }
}
?>
