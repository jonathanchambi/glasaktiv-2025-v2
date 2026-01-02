<?php

namespace App\Form;

use App\DataObject\GalleryObject;
use App\DataObject\Section\ContentBlockObject;
use App\DataObject\Section\FeatureItemObject;
use App\DataObject\Section\PageBlockObject;
use App\DataObject\Section\PageSectionObject;
use SilverStripe\Forms\GridField\GridFieldDetailForm_ItemRequest;

class ObjectGridFieldDetailForm extends GridFieldDetailForm_ItemRequest
{
    protected function getBackLink()
    {
        $link = parent::getBackLink();

        return $link;

        /*
        $record = $this->getRecord();

        $hashMap = [
            GalleryObject::class => '/#Root_Gallery',
            PageSectionObject::class => '/#Root_Sections',
            FeatureItem::class => '/#Root_Feature',
            ContentBlockObject::class => '/#Root_Content',
            PageBlockObject::class => '/#Root_Pages',
        ];

        $hash = '';
        foreach ($hashMap as $class => $classHash) {
            if ($record instanceof $class) {
                $hash = $classHash;
                break; // nur die erste passende Klasse
            }
        }

        if (!$hash) {
            return $link;
        }*/

       // $link = preg_replace('/\?gridstate.*/i', '', $link);

      //  return rtrim($link, '/') . $hash;
    }
}
