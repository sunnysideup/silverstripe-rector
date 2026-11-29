<?php

declare(strict_types=1);

namespace Netwerkstatt\SilverstripeRector\Rector\Misc;

use PhpParser\Node;
use PhpParser\Node\Name;
use PhpParser\Node\Name\FullyQualified;
use PhpParser\Node\Stmt\GroupUse;
use PhpParser\Node\Stmt\Use_;
use PHPStan\Reflection\ReflectionProvider;
use Rector\Contract\Rector\ConfigurableRectorInterface;
use Rector\NodeTypeResolver\Node\AttributeKey;
use Rector\PhpParser\Node\BetterNodeFinder;
use Rector\Rector\AbstractRector;
use Rector\RuleDoc\CodeSample\ConfiguredCodeSample;
use Rector\RuleDoc\Contract\DocumentedRuleInterface;
use Rector\RuleDoc\RuleDefinition;

/**
 * Silverstripe: replaces references to removed classes that are used by their short name without an import.
 *
 * Other upgrade tools sometimes swap the `use` statement of a removed class but leave the usages untouched
 * (e.g. `extends DataExtension`). PHP then resolves the name inside the current namespace and the class cannot be
 * found. RenameClassRector cannot fix this, because the name it sees is `My\Namespace\DataExtension`.
 */
final class ReplaceUnimportedRemovedClassRector extends AbstractRector implements
    ConfigurableRectorInterface,
    DocumentedRuleInterface
{
    /**
     * @var array<string, string> short class name => new fully qualified class name
     */
    private array $newClassByShortName = [];

    public function __construct(
        private readonly ReflectionProvider $reflectionProvider,
        private readonly BetterNodeFinder $betterNodeFinder
    ) {
    }

    public function getRuleDefinition(): RuleDefinition
    {
        return new RuleDefinition(
            'Silverstripe: Replace removed classes that are used by short name without being imported',
            [
                new ConfiguredCodeSample(
                    <<<'CODE_SAMPLE'
namespace App\Extensions;

class MyExtension extends DataExtension
{
}
CODE_SAMPLE
                    ,
                    <<<'CODE_SAMPLE'
namespace App\Extensions;

use SilverStripe\Core\Extension;

class MyExtension extends Extension
{
}
CODE_SAMPLE
                    ,
                    [
                        'SilverStripe\ORM\DataExtension' => 'SilverStripe\Core\Extension',
                    ]
                ),
            ]
        );
    }

    /**
     * @param array<string, string> $configuration old fully qualified class name => new fully qualified class name
     */
    public function configure(array $configuration): void
    {
        $this->newClassByShortName = [];
        foreach ($configuration as $oldClass => $newClass) {
            $oldClass = ltrim($oldClass, '\\');
            $parts = explode('\\', $oldClass);
            $this->newClassByShortName[strtolower(end($parts))] = ltrim($newClass, '\\');
        }
    }

    public function getNodeTypes(): array
    {
        return [FullyQualified::class];
    }

    /**
     * @param FullyQualified $node
     */
    public function refactor(Node $node): ?Node
    {
        $originalName = $node->getAttribute(AttributeKey::ORIGINAL_NAME);
        if (! $originalName instanceof Name || $originalName instanceof FullyQualified) {
            return null;
        }

        if (! $originalName->isUnqualified()) {
            return null;
        }

        $newClass = $this->newClassByShortName[strtolower($originalName->toString())] ?? null;
        if ($newClass === null) {
            return null;
        }

        // a `use` statement for the short name means the class was imported on purpose
        if ($this->isImported($originalName->toString())) {
            return null;
        }

        $resolvedName = $node->toString();
        if ($this->reflectionProvider->hasClass($resolvedName)) {
            return null;
        }

        return new FullyQualified($newClass);
    }

    private function isImported(string $shortName): bool
    {
        $useStatements = $this->betterNodeFinder->findInstancesOf(
            $this->getFile()->getNewStmts(),
            [Use_::class, GroupUse::class]
        );

        foreach ($useStatements as $useStatement) {
            foreach ($useStatement->uses as $use) {
                if (strtolower($use->getAlias()->toString()) === strtolower($shortName)) {
                    return true;
                }
            }
        }

        return false;
    }
}
