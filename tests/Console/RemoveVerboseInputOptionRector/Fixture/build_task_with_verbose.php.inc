<?php

namespace Netwerkstatt\SilverstripeRector\Tests\Console\RemoveVerboseInputOptionRector\Fixture;

use SilverStripe\Dev\BuildTask;
use Symfony\Component\Console\Input\InputOption;

class BuildTaskWithVerbose extends BuildTask
{
    public function getOptions(): array
    {
        return [
            new InputOption('verbose', 'v', InputOption::VALUE_NONE, 'Verbose output'),
            new InputOption('limit', 'l', InputOption::VALUE_REQUIRED, 'Limit'),
        ];
    }
}
?>
-----
<?php

namespace Netwerkstatt\SilverstripeRector\Tests\Console\RemoveVerboseInputOptionRector\Fixture;

use SilverStripe\Dev\BuildTask;
use Symfony\Component\Console\Input\InputOption;

class BuildTaskWithVerbose extends BuildTask
{
    public function getOptions(): array
    {
        return [
            new InputOption('limit', 'l', InputOption::VALUE_REQUIRED, 'Limit'),
        ];
    }
}
?>
