<?php

declare(strict_types=1);

namespace Netwerkstatt\SilverstripeRector\Rector\Deprecations;

use PhpParser\Node;
use PhpParser\Node\Arg;
use PhpParser\Node\Expr\BinaryOp\Concat;
use PhpParser\Node\Expr\ConstFetch;
use PhpParser\Node\Expr\FuncCall;
use PhpParser\Node\Expr\New_;
use PhpParser\Node\Expr\Throw_;
use PhpParser\Node\Name\FullyQualified;
use PhpParser\Node\Scalar\String_;
use PhpParser\Node\Stmt\Expression;
use Rector\Rector\AbstractRector;
use Rector\RuleDoc\CodeSample\CodeSample;
use Rector\RuleDoc\Contract\DocumentedRuleInterface;
use Rector\RuleDoc\RuleDefinition;

/**
 * Passing E_USER_ERROR to trigger_error() / user_error() is deprecated in PHP 8.4 (and removed in PHP 9).
 * It is replaced by throwing an exception.
 */
final class UserErrorToExceptionRector extends AbstractRector implements DocumentedRuleInterface
{
    /**
     * if the message talks like this, a wrong argument is the problem
     */
    private const INVALID_ARGUMENT_HINTS = '/\b(must|should|invalid|expected|required|not set|cannot be|can not be|'
        . 'needs? to be|has to be|have to be|may not)\b/i';

    public function getRuleDefinition(): RuleDefinition
    {
        return new RuleDefinition(
            'Silverstripe 6.0 / PHP 8.4: replace user_error() / trigger_error() with E_USER_ERROR by throwing an '
            . 'exception. InvalidArgumentException is used for messages about wrong values ("must be", "invalid", '
            . '...), RuntimeException for everything else.',
            [new CodeSample(
                <<<'CODE_SAMPLE'
user_error('Mode must be either "add" or "remove" or not set at all', E_USER_ERROR);
CODE_SAMPLE,
                <<<'CODE_SAMPLE'
throw new \InvalidArgumentException('Mode must be either "add" or "remove" or not set at all');
CODE_SAMPLE
            )]
        );
    }

    /** @return array<class-string<Node>> */
    public function getNodeTypes(): array
    {
        return [Expression::class];
    }

    /**
     * @param Expression $node
     */
    public function refactor(Node $node): ?Node
    {
        $call = $node->expr;
        if (! $call instanceof FuncCall || ! $this->isNames($call, ['user_error', 'trigger_error'])) {
            return null;
        }

        $args = $call->getArgs();
        if (count($args) !== 2 || $args[0]->unpack || $args[1]->unpack || ! $this->isUserErrorConstant($args[1])) {
            return null;
        }

        $exceptionClass = $this->exceptionClassFor($args[0]->value);

        return new Expression(new Throw_(new New_(new FullyQualified($exceptionClass), [new Arg($args[0]->value)])));
    }

    private function isUserErrorConstant(Arg $arg): bool
    {
        return $arg->value instanceof ConstFetch && $this->isName($arg->value, 'E_USER_ERROR');
    }

    private function exceptionClassFor(Node\Expr $message): string
    {
        return preg_match(self::INVALID_ARGUMENT_HINTS, $this->literalPartsOf($message)) === 1
            ? 'InvalidArgumentException'
            : 'RuntimeException';
    }

    /**
     * the text we can read without running the code: 'a ' . $b . ' c' => 'a  c'
     */
    private function literalPartsOf(Node\Expr $expr): string
    {
        if ($expr instanceof String_) {
            return $expr->value;
        }
        if ($expr instanceof Concat) {
            return $this->literalPartsOf($expr->left) . $this->literalPartsOf($expr->right);
        }

        return '';
    }
}
