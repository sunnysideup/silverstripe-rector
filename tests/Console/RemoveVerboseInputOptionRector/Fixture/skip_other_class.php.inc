<?php

namespace Netwerkstatt\SilverstripeRector\Tests\Console\RemoveVerboseInputOptionRector\Fixture;

use Symfony\Component\Console\Input\InputOption;

class SkipOtherClass
{
    public function getOptions(): array
    {
        return [
            new InputOption('verbose', 'v', InputOption::VALUE_NONE, 'Verbose output'),
        ];
    }
}
?>
