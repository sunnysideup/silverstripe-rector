<?php

namespace SilverStripe\PolyExecution {
    class PolyCommand
    {
        public function getOptions(): array
        {
            return [];
        }
    }
}

namespace Netwerkstatt\SilverstripeRector\Tests\Console\RemoveVerboseInputOptionRector\Fixture {
    use SilverStripe\PolyExecution\PolyCommand;
    use Symfony\Component\Console\Input\InputOption;

    class PolyCommandWithMergedVerbose extends PolyCommand
    {
        public function getOptions(): array
        {
            return array_merge(
                parent::getOptions(),
                [
                    new InputOption('verbose', 'v', InputOption::VALUE_NONE, 'Verbose output'),
                ]
            );
        }
    }
}
?>
-----
<?php

namespace SilverStripe\PolyExecution {
    class PolyCommand
    {
        public function getOptions(): array
        {
            return [];
        }
    }
}

namespace Netwerkstatt\SilverstripeRector\Tests\Console\RemoveVerboseInputOptionRector\Fixture {
    use SilverStripe\PolyExecution\PolyCommand;
    use Symfony\Component\Console\Input\InputOption;

    class PolyCommandWithMergedVerbose extends PolyCommand
    {
        public function getOptions(): array
        {
            return array_merge(
                parent::getOptions(),
                []
            );
        }
    }
}
?>
