<?php

namespace SilverStripe\Forms;

use SilverStripe\Assets\Upload_Validator;

class FileField extends FormField
{
    public static function create(...$args): static { return new static(); }
    public function getValidator(): Upload_Validator { return new Upload_Validator(); }
    public function setAllowedExtensions(array $rules): static { return $this; }
}
