<?php

namespace Netwerkstatt\SilverstripeRector\Tests\Forms\AddModernImageExtensionsRector\Fixture;

class SomethingElse
{
    public function setAllowedExtensions(array $extensions): static
    {
        return $this;
    }
}

class SkipNonUploadField
{
    public function run(array $fromConfig): void
    {
        // not an upload field
        (new SomethingElse())->setAllowedExtensions(['jpg', 'png']);

        // not a literal array: can't be changed safely
        \SilverStripe\AssetAdmin\Forms\UploadField::create('Image')->setAllowedExtensions($fromConfig);
    }
}
