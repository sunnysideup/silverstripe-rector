<?php

declare(strict_types=1);

namespace Netwerkstatt\SilverstripeRector\Rector\Deprecations;

use PhpParser\Node;
use PhpParser\Node\Arg;
use PhpParser\Node\Expr\FuncCall;
use PhpParser\Node\Identifier;
use PhpParser\Node\Scalar\String_;
use Rector\Rector\AbstractRector;
use Rector\RuleDoc\CodeSample\CodeSample;
use Rector\RuleDoc\Contract\DocumentedRuleInterface;
use Rector\RuleDoc\RuleDefinition;

/**
 * As of PHP 8.4, relying on the default of the $escape parameter of the CSV functions is deprecated.
 * Rector's own AddEscapeArgumentRector does the same, but only when the project requires PHP 8.4 already,
 * which is not the case while a project is being upgraded.
 */
final class CsvFunctionsEscapeArgumentRector extends AbstractRector implements DocumentedRuleInterface
{
    /**
     * function => position (0 based) of the $escape argument
     *
     * @var array<string, int>
     */
    private const ESCAPE_POSITION = [
        'fputcsv' => 4,
        'fgetcsv' => 4,
        'str_getcsv' => 3,
    ];

    public function getRuleDefinition(): RuleDefinition
    {
        return new RuleDefinition(
            'PHP 8.4 (Silverstripe 6.0): set the escape argument of fputcsv(), fgetcsv() and str_getcsv() explicitly.',
            [new CodeSample(
                <<<'CODE_SAMPLE'
fputcsv($handle, $row);
CODE_SAMPLE,
                <<<'CODE_SAMPLE'
fputcsv($handle, $row, escape: '\\');
CODE_SAMPLE
            )]
        );
    }

    /** @return array<class-string<Node>> */
    public function getNodeTypes(): array
    {
        return [FuncCall::class];
    }

    /**
     * @param FuncCall $node
     */
    public function refactor(Node $node): ?Node
    {
        if ($node->isFirstClassCallable() || ! $node->name instanceof Node\Name) {
            return null;
        }

        $name = strtolower((string) $this->getName($node));
        if (! isset(self::ESCAPE_POSITION[$name])) {
            return null;
        }

        $args = $node->getArgs();
        if (count($args) > self::ESCAPE_POSITION[$name]) {
            return null;
        }
        foreach ($args as $arg) {
            if ($arg->unpack || ($arg->name instanceof Identifier && $arg->name->toString() === 'escape')) {
                return null;
            }
        }

        // keeps the behaviour of PHP < 8.4, where "\" is the default
        $node->args[] = new Arg(new String_('\\'), false, false, [], new Identifier('escape'));

        return $node;
    }
}
