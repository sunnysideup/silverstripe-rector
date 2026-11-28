<?php

namespace Netwerkstatt\SilverstripeRector\Tests\Set\Silverstripe60\Fixture;

class UserErrorAndCsvEscape
{
    public function export($handle, array $row, string $mode)
    {
        if ($mode !== 'add') {
            user_error('Mode must be "add"', E_USER_ERROR);
        }
        fputcsv($handle, $row);
    }
}
?>
-----
<?php

namespace Netwerkstatt\SilverstripeRector\Tests\Set\Silverstripe60\Fixture;

use InvalidArgumentException;

class UserErrorAndCsvEscape
{
    public function export($handle, array $row, string $mode)
    {
        if ($mode !== 'add') {
            throw new InvalidArgumentException('Mode must be "add"');
        }
        fputcsv($handle, $row, escape: '\\');
    }
}
?>
