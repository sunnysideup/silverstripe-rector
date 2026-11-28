<?php

namespace Netwerkstatt\SilverstripeRector\Tests\Console\RemoveVerboseInputOptionRector\Fixture;

use SilverStripe\Dev\BuildTask;
use Symfony\Component\Console\Input\InputOption;

class SkipOtherOptions extends BuildTask
{
    public function getOptions(): array
    {
        return [
            new InputOption('limit', 'l', InputOption::VALUE_REQUIRED, 'Limit'),
            new InputOption('verbosity', null, InputOption::VALUE_NONE, 'Not the built in one'),
        ];
    }
}
?>
