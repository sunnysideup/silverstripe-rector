<?php

declare(strict_types=1);

namespace Netwerkstatt\SilverstripeRector\Rector\Console;

use PhpParser\Node;
use PhpParser\Node\ArrayItem;
use PhpParser\Node\Expr\Array_;
use PhpParser\Node\Expr\New_;
use PhpParser\Node\Scalar\String_;
use PhpParser\Node\Stmt\Class_;
use PHPStan\Type\ObjectType;
use Rector\Rector\AbstractRector;
use Rector\RuleDoc\CodeSample\CodeSample;
use Rector\RuleDoc\Contract\DocumentedRuleInterface;
use Rector\RuleDoc\RuleDefinition;

/**
 * BuildTask and PolyCommand have a "verbose" option already (it comes with the Symfony console).
 * Defining it again in getOptions() throws an error.
 */
final class RemoveVerboseInputOptionRector extends AbstractRector implements DocumentedRuleInterface
{
    public function getRuleDefinition(): RuleDefinition
    {
        return new RuleDefinition(
            'Silverstripe 6.0: remove the "verbose" option from getOptions() of a BuildTask / PolyCommand, '
            . 'because it exists already.',
            [new CodeSample(
                <<<'CODE_SAMPLE'
use SilverStripe\Dev\BuildTask;
use Symfony\Component\Console\Input\InputOption;

class MyTask extends BuildTask
{
    public function getOptions(): array
    {
        return [
            new InputOption('verbose', 'v', InputOption::VALUE_NONE, 'Verbose output'),
            new InputOption('limit', 'l', InputOption::VALUE_REQUIRED, 'Limit'),
        ];
    }
}
CODE_SAMPLE,
                <<<'CODE_SAMPLE'
use SilverStripe\Dev\BuildTask;
use Symfony\Component\Console\Input\InputOption;

class MyTask extends BuildTask
{
    public function getOptions(): array
    {
        return [
            new InputOption('limit', 'l', InputOption::VALUE_REQUIRED, 'Limit'),
        ];
    }
}
CODE_SAMPLE
            )]
        );
    }

    /** @return array<class-string<Node>> */
    public function getNodeTypes(): array
    {
        return [Class_::class];
    }

    /**
     * @param Class_ $node
     */
    public function refactor(Node $node): ?Node
    {
        $method = $node->getMethod('getOptions');
        if ($method === null || $method->stmts === null) {
            return null;
        }

        if (! $this->isObjectType($node, new ObjectType('SilverStripe\\Dev\\BuildTask'))
            && ! $this->isObjectType($node, new ObjectType('SilverStripe\\PolyExecution\\PolyCommand'))
        ) {
            return null;
        }

        $hasChanged = false;
        $this->traverseNodesWithCallable($method->stmts, function (Node $subNode) use (&$hasChanged) {
            if (! $subNode instanceof Array_) {
                return null;
            }
            $items = array_values(array_filter(
                $subNode->items,
                fn (?ArrayItem $item): bool => $item === null || ! $this->isVerboseOption($item->value)
            ));
            if (count($items) === count($subNode->items)) {
                return null;
            }
            $subNode->items = $items;
            $hasChanged = true;

            return $subNode;
        });

        return $hasChanged ? $node : null;
    }

    /**
     * new InputOption('verbose', ...) or the array form ['verbose', 'v', ...]
     */
    private function isVerboseOption(Node\Expr $value): bool
    {
        $first = null;
        if ($value instanceof New_
            && $value->class instanceof Node\Name
            && $this->isName($value->class, 'Symfony\\Component\\Console\\Input\\InputOption')
        ) {
            $first = $value->getArgs()[0]->value ?? null;
        } elseif ($value instanceof Array_) {
            $first = ($value->items[0] ?? null)?->value;
        }

        return $first instanceof String_ && $first->value === 'verbose';
    }
}
