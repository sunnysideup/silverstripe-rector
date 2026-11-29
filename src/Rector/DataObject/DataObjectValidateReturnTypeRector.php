<?php

declare(strict_types=1);

namespace Netwerkstatt\SilverstripeRector\Rector\DataObject;

use PhpParser\Node;
use PhpParser\Node\Name\FullyQualified;
use PhpParser\Node\Stmt\Class_;
use PHPStan\Type\ObjectType;
use Rector\Rector\AbstractRector;
use Rector\RuleDoc\CodeSample\CodeSample;
use Rector\RuleDoc\Contract\DocumentedRuleInterface;
use Rector\RuleDoc\RuleDefinition;

/**
 * @see \Netwerkstatt\SilverstripeRector\Tests\DataObject\DataObjectValidateReturnTypeRector\DataObjectValidateReturnTypeRectorTest
 */
final class DataObjectValidateReturnTypeRector extends AbstractRector implements DocumentedRuleInterface
{
    private const VALIDATION_RESULT = 'SilverStripe\Core\Validation\ValidationResult';

    public function getRuleDefinition(): RuleDefinition
    {
        return new RuleDefinition(
            'Silverstripe 6.0: DataObject::validate() has the return type ValidationResult, so overrides need it too',
            [
                new CodeSample(
                    <<<'CODE_SAMPLE'
class MyObject extends \SilverStripe\ORM\DataObject
{
    public function validate()
    {
        return parent::validate();
    }
}
CODE_SAMPLE
                    ,
                    <<<'CODE_SAMPLE'
class MyObject extends \SilverStripe\ORM\DataObject
{
    public function validate(): \SilverStripe\Core\Validation\ValidationResult
    {
        return parent::validate();
    }
}
CODE_SAMPLE
                ),
            ]
        );
    }

    /**
     * @return array<class-string<Node>>
     */
    public function getNodeTypes(): array
    {
        return [Class_::class];
    }

    /**
     * @param Class_ $node
     */
    public function refactor(Node $node): ?Node
    {
        if (! $this->isObjectType($node, new ObjectType('SilverStripe\ORM\DataObject'))) {
            return null;
        }

        $method = $node->getMethod('validate');
        if ($method === null || $method->isStatic()) {
            return null;
        }

        // a subclass of ValidationResult is a valid (covariant) return type
        if ($method->returnType instanceof Node\Name
            && $this->isObjectType($method->returnType, new ObjectType(self::VALIDATION_RESULT))
        ) {
            return null;
        }

        $method->returnType = new FullyQualified(self::VALIDATION_RESULT);

        return $node;
    }
}
