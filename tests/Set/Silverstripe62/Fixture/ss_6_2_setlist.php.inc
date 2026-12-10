<?php

namespace Netwerkstatt\SilverstripeRector\Tests\Set\Silverstripe62;

use SilverStripe\AssetAdmin\Forms\UploadField;
use SilverStripe\Forms\FieldList;
use SilverStripe\ORM\DataList;

class Silverstripe62SetList
{
    public function fieldList(FieldList $fields)
    {
        $dataFields = $fields->dataFields();
    }

    public function getIDList(DataList $list)
    {
        $ids = $list->getIDList();
    }

    public function uploadField()
    {
        UploadField::create('Image')->setAllowedExtensions(['jpg', 'png']);
    }
}
?>
-----
<?php

namespace Netwerkstatt\SilverstripeRector\Tests\Set\Silverstripe62;

use SilverStripe\AssetAdmin\Forms\UploadField;
use SilverStripe\Forms\FieldList;
use SilverStripe\ORM\DataList;

class Silverstripe62SetList
{
    public function fieldList(FieldList $fields)
    {
        $dataFields = $fields->getDataFields();
    }

    public function getIDList(DataList $list)
    {
        $ids = $list->sort(null)->column('ID');
    }

    public function uploadField()
    {
        UploadField::create('Image')->setAllowedExtensions(['jpg', 'png', 'webp', 'avif']);
    }
}
?>
