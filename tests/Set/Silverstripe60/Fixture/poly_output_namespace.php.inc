<?php

namespace Netwerkstatt\SilverstripeRector\Tests\Set\Silverstripe60\Fixture;

use SilverStripe\Console\PolyOutput;
use SilverStripe\Dev\BuildTask;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;

class PolyOutputNamespace extends BuildTask
{
    protected function execute(InputInterface $input, PolyOutput $output): int
    {
        return Command::SUCCESS;
    }
}
?>
-----
<?php

namespace Netwerkstatt\SilverstripeRector\Tests\Set\Silverstripe60\Fixture;

use SilverStripe\PolyExecution\PolyOutput;
use SilverStripe\Dev\BuildTask;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;

class PolyOutputNamespace extends BuildTask
{
    protected function execute(InputInterface $input, PolyOutput $output): int
    {
        return Command::SUCCESS;
    }
}
?>
