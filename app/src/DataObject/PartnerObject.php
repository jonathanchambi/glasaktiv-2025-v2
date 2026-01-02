<?php

namespace App\DataObject;

use App\DataObject\Section\PageSectionObject;
use App\GalleryPage;
use SilverStripe\ORM\DataObject;
use SilverStripe\Assets\Image;
use SilverStripe\AssetAdmin\Forms\UploadField;
use SilverStripe\Forms\TextField;
use SilverStripe\Forms\FieldList;
use SilverStripe\SiteConfig\SiteConfig;

class PartnerObject extends DataObject
{
    private static string $table_name = 'PartnerObject';

    private static $default_sort = 'Sort ASC';

    private static array $db = [
        'Title' => 'Varchar(255)',
        'ImageSeoTitle' => 'Varchar(255)',
        'Sort' => 'Int',
    ];

    // 1:1 Relation zu ImageObject
    private static array $has_one = [
        'Image' => Image::class,
        'SiteConfig' => SiteConfig::class,
    ];

    private static array $owns = [
        'Image',
    ];

    private static array $summary_fields = [
        'Image.CMSThumbnail' => 'Vorschaubild',
    ];

    public function onAfterWrite(): void
    {
        parent::onAfterWrite();
        BaseDataObject::publishImages($this, ['Image']);
    }

    public function getCMSFields(): FieldList
    {
        $fields = parent::getCMSFields();
        $fields->removeByName(['Sort', 'Image']);

        $uploadField = UploadField::create('Image', 'Bild');
        $uploadField->setFolderName('Uploads/Partners');

        $fields->addFieldsToTab('Root.Main', [
            TextField::create('Title', 'Titel'),
            $uploadField,
            TextField::create('ImageSeoTitle', 'Alt Text / SEO-Titel'),
        ]);

        return $fields;
    }
}
