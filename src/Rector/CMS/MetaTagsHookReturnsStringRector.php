<?php

declare(strict_types=1);

namespace Netwerkstatt\SilverstripeRector\Rector\CMS;

use PhpParser\Node;
use PhpParser\Node\Arg;
use PhpParser\Node\Expr\ArrayDimFetch;
use PhpParser\Node\Expr\ArrowFunction;
use PhpParser\Node\Expr\Assign;
use PhpParser\Node\Expr\Closure;
use PhpParser\Node\Expr\FuncCall;
use PhpParser\Node\Expr\Variable;
use PhpParser\Node\Expr\Array_;
use PhpParser\Node\Scalar\String_;
use PhpParser\Node\Stmt\Class_;
use PhpParser\Node\Param;
use PhpParser\Node\Stmt;
use PhpParser\Node\Stmt\ClassMethod;
use PhpParser\Node\Stmt\Expression;
use PhpParser\Node\Stmt\Foreach_;
use PhpParser\Node\Stmt\If_;
use PhpParser\Node\Stmt\Return_;
use PhpParser\NodeVisitor;
use PHPStan\Type\ObjectType;
use Rector\Rector\AbstractRector;
use Rector\RuleDoc\CodeSample\CodeSample;
use Rector\RuleDoc\Contract\DocumentedRuleInterface;
use Rector\RuleDoc\RuleDefinition;

/**
 * SiteTree::MetaTags() passes a STRING to the updateMetaTags() extension hook
 * (an array of tag definitions is only used by updateMetaComponents()).
 * Extensions that still treat the value as an array break the page, so we make sure a string comes back:
 *
 * 1. hook with a by-reference parameter: a guard is added at the end of the method (and before every return).
 *    This is done when the value is used as an array or is set to something that is not a string.
 * 2. MetaTags() / updateMetaTags() that return an array: the returned array is imploded.
 */
final class MetaTagsHookReturnsStringRector extends AbstractRector implements DocumentedRuleInterface
{
    /**
     * the hook (updateMetaTags) and its old name (MetaTags)
     *
     * @var list<string>
     */
    private const HOOK_METHOD_NAMES = ['updateMetaTags', 'MetaTags'];

    public function getRuleDefinition(): RuleDefinition
    {
        return new RuleDefinition(
            'Silverstripe 6.0: make sure the updateMetaTags() extension hook ends up with a string, not an array.',
            [new CodeSample(
                <<<'CODE_SAMPLE'
use SilverStripe\Core\Extension;

class MyExtension extends Extension
{
    public function updateMetaTags(&$tags)
    {
        $tags[] = '<meta name="robots" content="noindex">';
    }
}
CODE_SAMPLE,
                <<<'CODE_SAMPLE'
use SilverStripe\Core\Extension;

class MyExtension extends Extension
{
    public function updateMetaTags(&$tags)
    {
        $tags[] = '<meta name="robots" content="noindex">';
        if (is_array($tags)) {
            $tags = implode("\n", $tags);
        }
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
        $isExtension = $this->isExtensionClass($node);
        $hasChanged = false;
        foreach ($node->getMethods() as $method) {
            if (! $this->isNames($method, self::HOOK_METHOD_NAMES) || $method->stmts === null) {
                continue;
            }
            $param = $method->params[0] ?? null;
            $isHook = $param !== null && $param->byRef && $param->var instanceof Variable;
            if ($isHook) {
                if ($isExtension && $this->refactorHook($method, $param)) {
                    $hasChanged = true;
                }
            } elseif ($this->implodeReturnedArrays($method)) {
                $hasChanged = true;
            }
        }

        return $hasChanged ? $node : null;
    }

    private function isExtensionClass(Class_ $class): bool
    {
        if ($this->isObjectType($class, new ObjectType('SilverStripe\\Core\\Extension'))) {
            return true;
        }

        // the parent class can not always be resolved (e.g. a module that is not installed): go by the name
        return $class->extends instanceof Node\Name && str_ends_with($class->extends->getLast(), 'Extension');
    }

    private function refactorHook(ClassMethod $method, Param $param): bool
    {
        $name = $this->getName($param->var);
        if ($name === null || $method->stmts === null) {
            return false;
        }

        if ($this->hasArrayGuard($method->stmts, $name) || ! $this->mayBeNotAString($method->stmts, $name)) {
            return false;
        }

        $method->stmts = $this->guardBeforeReturns($method->stmts, $name);
        $this->traverseNodesWithCallable($method->stmts, function (Node $node) use ($name) {
            if ($node instanceof Closure || $node instanceof ArrowFunction) {
                return NodeVisitor::DONT_TRAVERSE_CHILDREN;
            }
            if ($node instanceof Stmt && property_exists($node, 'stmts') && is_array($node->stmts)) {
                $node->stmts = $this->guardBeforeReturns($node->stmts, $name);
            }

            return null;
        });

        if (! end($method->stmts) instanceof Return_) {
            $method->stmts[] = $this->createGuard($name);
        }

        return true;
    }

    /**
     * @param Stmt[] $stmts
     * @return Stmt[]
     */
    private function guardBeforeReturns(array $stmts, string $name): array
    {
        $result = [];
        foreach ($stmts as $stmt) {
            if ($stmt instanceof Return_) {
                $result[] = $this->createGuard($name);
            }
            $result[] = $stmt;
        }

        return $result;
    }

    private function implodeReturnedArrays(ClassMethod $method): bool
    {
        $changed = false;
        $this->traverseNodesWithCallable((array) $method->stmts, function (Node $node) use (&$changed) {
            if ($node instanceof Closure || $node instanceof ArrowFunction) {
                return NodeVisitor::DONT_TRAVERSE_CHILDREN;
            }
            if ($node instanceof Return_ && $node->expr !== null && $this->getType($node->expr)->isArray()->yes()) {
                $node->expr = $this->createImplode($node->expr);
                $changed = true;

                return $node;
            }

            return null;
        });

        return $changed;
    }

    private function createGuard(string $name): If_
    {
        return new If_(
            new FuncCall(new Node\Name('is_array'), [new Arg(new Variable($name))]),
            ['stmts' => [new Expression(new Assign(new Variable($name), $this->createImplode(new Variable($name))))]]
        );
    }

    private function createImplode(Node\Expr $array): FuncCall
    {
        return new FuncCall(new Node\Name('implode'), [
            new Arg(new String_("\n", ['kind' => String_::KIND_DOUBLE_QUOTED])),
            new Arg($array),
        ]);
    }

    /**
     * @param Node[] $stmts
     */
    private function hasArrayGuard(array $stmts, string $name): bool
    {
        return $this->findInMethod(
            $stmts,
            fn (Node $node): bool => $node instanceof FuncCall
                && $this->isName($node, 'is_array')
                && isset($node->args[0])
                && $node->args[0] instanceof Arg
                && $node->args[0]->value instanceof Variable
                && $this->isName($node->args[0]->value, $name)
        );
    }

    /**
     * The value is used as an array ($tags[] = ..., foreach, array_*()) or is set to something that is not a string.
     *
     * @param Node[] $stmts
     */
    private function mayBeNotAString(array $stmts, string $name): bool
    {
        return $this->findInMethod($stmts, function (Node $node) use ($name): bool {
            if ($node instanceof ArrayDimFetch) {
                return $node->var instanceof Variable && $this->isName($node->var, $name);
            }
            if ($node instanceof Assign) {
                return $node->var instanceof Variable
                    && $this->isName($node->var, $name)
                    && ! $this->getType($node->expr)->isString()->yes();
            }
            if ($node instanceof Foreach_) {
                return $node->expr instanceof Variable && $this->isName($node->expr, $name);
            }
            if ($node instanceof FuncCall && $node->name instanceof Node\Name) {
                $functionName = strtolower((string) $this->getName($node));
                if (! str_starts_with($functionName, 'array_') && $functionName !== 'explode') {
                    return false;
                }
                foreach ($node->args as $arg) {
                    if ($arg instanceof Arg && $arg->value instanceof Variable && $this->isName($arg->value, $name)) {
                        return true;
                    }
                }
            }

            return false;
        });
    }

    /**
     * Looks at the method body only (not at closures or arrow functions).
     *
     * @param Node[] $stmts
     * @param callable(Node): bool $matcher
     */
    private function findInMethod(array $stmts, callable $matcher): bool
    {
        $found = false;
        $this->traverseNodesWithCallable($stmts, function (Node $node) use ($matcher, &$found) {
            if ($node instanceof Closure || $node instanceof ArrowFunction) {
                return NodeVisitor::DONT_TRAVERSE_CHILDREN;
            }
            if ($matcher($node)) {
                $found = true;
            }

            return null;
        });

        return $found;
    }
}
