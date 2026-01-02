<?php

namespace App\DataObject;

use SilverStripe\ORM\DataObject;
use SilverStripe\Assets\Image;
use SilverStripe\AssetAdmin\Forms\UploadField;
use SilverStripe\Forms\TextField;
use SilverStripe\Forms\FieldList;
use SilverStripe\CMS\Model\SiteTree;
use SilverStripe\SiteConfig\SiteConfig;

class IconObject extends DataObject
{
    private static string $table_name = 'Icon';

    private static $default_sort = 'Sort ASC';

    private static array $db = [
        'Title' => 'Varchar(255)',
        'Sort' => 'Int',
    ];

    private static array $has_one = [
        'Image' => Image::class,
        'Page' => SiteTree::class,
        'SiteConfig' => SiteConfig::class,
    ];

    private static array $owns = [
        'Image',
    ];

    private static array $summary_fields = [
        'Image.CMSThumbnail' => 'Vorschaubild',
        'Title' => 'Alt Text / SEO-Titel',
    ];

    public function onAfterWrite(): void
    {
        parent::onAfterWrite();
        BaseDataObject::publishImages($this, ['Image']);
    }

    public function getCMSFields(): FieldList
    {
        $fields = parent::getCMSFields();

        $fields->removeByName(['Sort', 'PageID', 'PageSectionObjectID', 'SiteConfigID']);

        $uploadField = UploadField::create('Image', 'Bild');
        $uploadField->setFolderName('Uploads/Icon');

        $fields->removeByName('Sort');
        $fields->addFieldToTab('Root.Main', TextField::create('Title', 'Alt Text / SEO-Titel'));
        $fields->addFieldToTab('Root.Main', $uploadField);

        /*$fields->addFieldToTab('Root.Main', DropdownField::create(
            'PageID',
            'Seite auswählen',
            SiteTree::get()->map('ID', 'Title')
        )->setEmptyString('-- Bitte auswählen --'));*/

        return $fields;
    }
}
