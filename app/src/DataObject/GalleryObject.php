<?php

namespace App\DataObject;

use App\DataObject\Section\PageSectionObject;
use App\GalleryPage;
use SilverStripe\AssetAdmin\Forms\UploadField;
use SilverStripe\Assets\Image;
use SilverStripe\Forms\FieldList;
use SilverStripe\Forms\TextareaField;
use SilverStripe\Forms\TextField;
use SilverStripe\ORM\DataObject;

class GalleryObject extends DataObject
{
    private static string $table_name = 'GalleryObject';

    private static $default_sort = 'Sort ASC';

    private static array $db = [
        'Title' => 'Varchar(255)',
        'ImageSeoTitle' => 'Varchar(255)',
        'Content' => 'Text',
        'Sort' => 'Int',
    ];

    // 1:1 Relation zu ImageObject
    private static array $has_one = [
        'Image' => Image::class,
        'GalleryPage' => GalleryPage::class,
        'PageSectionObject' => PageSectionObject::class,
    ];

    private static array $owns = [
        'Image',
    ];

    private static array $summary_fields = [
        'Image.CMSThumbnail' => 'Vorschaubild',
        'Title' => 'Titel',
    ];

    public function onAfterWrite(): void
    {
        parent::onAfterWrite();
        BaseDataObject::publishImages($this, ['Image']);
    }

    public function getCMSFields(): FieldList
    {
        $fields = parent::getCMSFields();
        $fields->removeByName(['Sort', 'ImageObject', 'GalleryPageID', 'PageSectionObjectID']);

        $fields->addFieldsToTab('Root.Main', [
            TextField::create('Title', 'Titel'),
            TextareaField::create('Content', 'Beschriftung')
                ->setRows(8) // Anzahl der sichtbaren Zeilen
                ->setDescription('Hier kannst du normalen Text eingeben (kein HTML).'),
            UploadField::create('Image', 'Bild'),
            TextField::create('ImageSeoTitle', 'Alt Text / SEO-Titel'),
        ]);

        return $fields;
    }
}
