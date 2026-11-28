<?php

namespace Netwerkstatt\SilverstripeRector\Tests\Deprecations\CsvFunctionsEscapeArgumentRector\Fixture;

class FputcsvWithoutEscape
{
    public function run($handle, array $row)
    {
        fputcsv($handle, $row);
        fputcsv($handle, $row, ';');
        fputcsv($handle, $row, ';', '"');
    }
}
?>
-----
<?php

namespace Netwerkstatt\SilverstripeRector\Tests\Deprecations\CsvFunctionsEscapeArgumentRector\Fixture;

class FputcsvWithoutEscape
{
    public function run($handle, array $row)
    {
        fputcsv($handle, $row, escape: '\\');
        fputcsv($handle, $row, ';', escape: '\\');
        fputcsv($handle, $row, ';', '"', escape: '\\');
    }
}
?>
