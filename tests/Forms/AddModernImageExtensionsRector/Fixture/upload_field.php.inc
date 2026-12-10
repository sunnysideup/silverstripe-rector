<?php

namespace Netwerkstatt\SilverstripeRector\Tests\Forms\AddModernImageExtensionsRector\Fixture;

use SilverStripe\AssetAdmin\Forms\UploadField;
use SilverStripe\Forms\FileField;

class UploadFieldFixture
{
    public function run(): void
    {
        UploadField::create('Image')->setAllowedExtensions(['jpg', 'jpeg', 'png']);

        $field = UploadField::create('Logo');
        $field->setAllowedExtensions(['.png', '.svg']);

        // already has webp: only avif is added
        $field->setAllowedExtensions(['JPG', 'webp']);

        $field->getValidator()->setAllowedExtensions(['png']);

        FileField::create('Photo')->setAllowedExtensions(['jpg']);

        // no jpg/png: untouched
        $field->setAllowedExtensions(['pdf', 'docx']);
    }
}

?>
-----
<?php

namespace Netwerkstatt\SilverstripeRector\Tests\Forms\AddModernImageExtensionsRector\Fixture;

use SilverStripe\AssetAdmin\Forms\UploadField;
use SilverStripe\Forms\FileField;

class UploadFieldFixture
{
    public function run(): void
    {
        UploadField::create('Image')->setAllowedExtensions(['jpg', 'jpeg', 'png', 'webp', 'avif']);

        $field = UploadField::create('Logo');
        $field->setAllowedExtensions(['.png', '.svg', '.webp', '.avif']);

        // already has webp: only avif is added
        $field->setAllowedExtensions(['JPG', 'webp', 'avif']);

        $field->getValidator()->setAllowedExtensions(['png', 'webp', 'avif']);

        FileField::create('Photo')->setAllowedExtensions(['jpg', 'webp', 'avif']);

        // no jpg/png: untouched
        $field->setAllowedExtensions(['pdf', 'docx']);
    }
}

?>
