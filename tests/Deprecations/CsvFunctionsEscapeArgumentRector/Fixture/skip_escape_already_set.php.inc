<?php

namespace Netwerkstatt\SilverstripeRector\Tests\Deprecations\CsvFunctionsEscapeArgumentRector\Fixture;

class SkipEscapeAlreadySet
{
    public function run($handle, array $row, string $line)
    {
        fputcsv($handle, $row, ',', '"', '');
        fputcsv($handle, $row, escape: '');
        fgetcsv($handle, null, ',', '"', '\\');
        str_getcsv($line, ',', '"', '');
        fputcsv(...$row);
    }
}
?>
