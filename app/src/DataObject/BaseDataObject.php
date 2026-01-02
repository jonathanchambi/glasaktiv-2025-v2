<?php

namespace App\DataObject;

use SilverStripe\ORM\DataObject;
class BaseDataObject
{
    /**
     * Felder automatisch veröffentlichen
     *
     * @param \SilverStripe\ORM\DataObject $obj Das DataObject, das geprüft werden soll
     * @param array $imageFields Liste der Bildfelder
     */
    public static function publishImages($obj, array $imageFields): void
    {
        foreach ($imageFields as $field) {
            if ($obj->hasMethod($field)) {
                $file = $obj->{$field}();
                if ($file && $file->hasMethod('isPublished') && !$file->isPublished()) {
                    $file->publishSingle();
                }
            }
        }
    }
}
