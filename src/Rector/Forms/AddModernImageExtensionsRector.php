<?php

declare(strict_types=1);

namespace Netwerkstatt\SilverstripeRector\Rector\Forms;

use PhpParser\Node;
use PhpParser\Node\ArrayItem;
use PhpParser\Node\Expr;
use PhpParser\Node\Expr\Array_;
use PhpParser\Node\Expr\MethodCall;
use PhpParser\Node\Scalar\String_;
use PHPStan\Type\ObjectType;
use Rector\Contract\Rector\ConfigurableRectorInterface;
use Rector\Rector\AbstractRector;
use Rector\RuleDoc\CodeSample\ConfiguredCodeSample;
use Rector\RuleDoc\Contract\DocumentedRuleInterface;
use Rector\RuleDoc\RuleDefinition;

/**
 * Where an upload field allows a classic raster format (jpg/jpeg/png),
 * also allow the modern formats (webp/avif).
 *
 * Matches:
 *   UploadField::create('Image')->setAllowedExtensions(['jpg', 'png']);
 *   $field->setAllowedExtensions(['.jpg', '.png']);
 *   $field->getValidator()->setAllowedExtensions(['png']);
 *
 * Only literal arrays are changed; variables and constants are left alone.
 */
final class AddModernImageExtensionsRector extends AbstractRector implements
    ConfigurableRectorInterface,
    DocumentedRuleInterface
{
    public const TRIGGER_EXTENSIONS = 'trigger_extensions';
    public const EXTENSIONS_TO_ADD = 'extensions_to_add';
    public const TARGET_CLASSES = 'target_classes';

    /** @var list<string> */
    private array $triggerExtensions = ['jpg', 'jpeg', 'png'];

    /** @var list<string> */
    private array $extensionsToAdd = ['webp', 'avif'];

    /** @var list<class-string> */
    private array $targetClasses = [
        'SilverStripe\AssetAdmin\Forms\UploadField',
        'SilverStripe\Forms\FileField',
        'SilverStripe\Assets\Upload_Validator',
    ];

    public function getRuleDefinition(): RuleDefinition
    {
        return new RuleDefinition(
            'Add webp/avif to setAllowedExtensions() on upload fields that already allow jpg or png',
            [
                new ConfiguredCodeSample(
                    <<<'CODE_SAMPLE'
UploadField::create('Image')->setAllowedExtensions(['jpg', 'jpeg', 'png']);
CODE_SAMPLE
                    ,
                    <<<'CODE_SAMPLE'
UploadField::create('Image')->setAllowedExtensions(['jpg', 'jpeg', 'png', 'webp', 'avif']);
CODE_SAMPLE
                    ,
                    [
                        self::TRIGGER_EXTENSIONS => ['jpg', 'jpeg', 'png'],
                        self::EXTENSIONS_TO_ADD => ['webp', 'avif'],
                    ]
                ),
            ]
        );
    }

    /**
     * @param array<string, mixed> $configuration
     */
    public function configure(array $configuration): void
    {
        foreach ([self::TRIGGER_EXTENSIONS, self::EXTENSIONS_TO_ADD, self::TARGET_CLASSES] as $key) {
            if (isset($configuration[$key]) && ! is_array($configuration[$key])) {
                throw new \InvalidArgumentException(sprintf('"%s" must be an array of strings', $key));
            }
        }

        if (isset($configuration[self::TRIGGER_EXTENSIONS])) {
            $this->triggerExtensions = array_map($this->normalise(...), $configuration[self::TRIGGER_EXTENSIONS]);
        }

        if (isset($configuration[self::EXTENSIONS_TO_ADD])) {
            $this->extensionsToAdd = array_map($this->normalise(...), $configuration[self::EXTENSIONS_TO_ADD]);
        }

        if (isset($configuration[self::TARGET_CLASSES])) {
            $this->targetClasses = array_values($configuration[self::TARGET_CLASSES]);
        }
    }

    /**
     * @return array<class-string<Node>>
     */
    public function getNodeTypes(): array
    {
        return [MethodCall::class];
    }

    /**
     * @param MethodCall $node
     */
    public function refactor(Node $node): ?Node
    {
        if (! $this->isName($node->name, 'setAllowedExtensions')) {
            return null;
        }

        if ($node->isFirstClassCallable() || ! $this->isTargetCaller($node->var)) {
            return null;
        }

        $args = $node->getArgs();
        if (! isset($args[0]) || ! $args[0]->value instanceof Array_) {
            return null;
        }

        $array = $args[0]->value;

        $existing = [];
        $hasTrigger = false;
        $useLeadingDot = false;

        foreach ($array->items as $item) {
            if (! $item instanceof ArrayItem || ! $item->value instanceof String_) {
                continue;
            }

            $raw = $item->value->value;
            $extension = $this->normalise($raw);
            $existing[$extension] = true;

            if (in_array($extension, $this->triggerExtensions, true)) {
                $hasTrigger = true;
                // Keep the file's existing style: ['.jpg'] gets '.webp', ['jpg'] gets 'webp'
                $useLeadingDot = $useLeadingDot || str_starts_with($raw, '.');
            }
        }

        if (! $hasTrigger) {
            return null;
        }

        $hasChanged = false;
        foreach ($this->extensionsToAdd as $extension) {
            if (isset($existing[$extension])) {
                continue;
            }

            $array->items[] = new ArrayItem(new String_($useLeadingDot ? '.' . $extension : $extension));
            $existing[$extension] = true;
            $hasChanged = true;
        }

        return $hasChanged ? $node : null;
    }

    private function isTargetCaller(Expr $caller): bool
    {
        foreach ($this->targetClasses as $class) {
            if ($this->isObjectType($caller, new ObjectType($class))) {
                return true;
            }
        }

        return false;
    }

    private function normalise(string $extension): string
    {
        return strtolower(ltrim(trim($extension), '.'));
    }
}
