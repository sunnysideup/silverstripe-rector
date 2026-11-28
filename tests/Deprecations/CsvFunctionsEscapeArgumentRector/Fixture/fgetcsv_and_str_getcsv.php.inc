<?php

namespace Netwerkstatt\SilverstripeRector\Tests\Deprecations\CsvFunctionsEscapeArgumentRector\Fixture;

class FgetcsvAndStrGetcsv
{
    public function run($handle, string $line)
    {
        $a = fgetcsv($handle);
        $b = str_getcsv($line);
        $c = str_getcsv($line, ';');
    }
}
?>
-----
<?php

namespace Netwerkstatt\SilverstripeRector\Tests\Deprecations\CsvFunctionsEscapeArgumentRector\Fixture;

class FgetcsvAndStrGetcsv
{
    public function run($handle, string $line)
    {
        $a = fgetcsv($handle, escape: '\\');
        $b = str_getcsv($line, escape: '\\');
        $c = str_getcsv($line, ';', escape: '\\');
    }
}
?>
