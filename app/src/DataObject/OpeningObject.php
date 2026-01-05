<?php

namespace App\DataObject;

use SilverStripe\Assets\Image;
use SilverStripe\CMS\Model\SiteTree;
use SilverStripe\Forms\FieldList;
use SilverStripe\Forms\TextareaField;
use SilverStripe\Forms\TextField;
use SilverStripe\ORM\DataObject;
use SilverStripe\SiteConfig\SiteConfig;

class OpeningObject extends DataObject
{
    private static string $table_name = 'Opening';

    private static $default_sort = 'Sort ASC';

    private static array $db = [
        'Day' => 'Varchar(255)',
        'OpeningInfos' => 'Text',
        'Sort' => 'Int',
    ];

    private static array $has_one = [
        'SiteConfig' => SiteConfig::class,
    ];

    private static array $summary_fields = [
        'Day' => 'Tag',
        'OpeningInfos' => 'Öffnungszeit',
    ];

    public function getCMSFields(): FieldList
    {
        $fields = parent::getCMSFields();
        $fields->removeByName(['Sort', 'SiteConfigID']);

        $fields->addFieldsToTab('Root.Main', [
            TextField::create('Day', 'Tag'),
            TextareaField::create('OpeningInfos', 'Öffnungszeiten')
                ->setRows(8)
                ->setDescription('')
        ]);
        return $fields;
    }
}
