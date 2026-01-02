<?php

namespace App\DataObject\Section;

use SilverStripe\CMS\Model\SiteTree;
use SilverStripe\Forms\DropdownField;
use SilverStripe\ORM\DataObject;

class PageBlock extends DataObject
{
    private static string $table_name = 'PageBlock';

    private static $default_sort = 'Sort ASC';

    private static array $db = [
        'Sort' => 'Int'
    ];

    private static $has_one = [
        'Page' => SiteTree::class,
        'PageSection' => PageSection::class,
    ];

    private static array $summary_fields = [
        'Page.Title' => 'Seite',
    ];


    public function getCMSFields(): \SilverStripe\Forms\FieldList
    {
        $fields = parent::getCMSFields();

        $fields->removeByName(['Sort', 'PageSectionID']);

        $fields->addFieldsToTab('Root.Main', [
            DropdownField::create(
                'PageID',
                'Seite auswählen',
                SiteTree::get()->map('ID', 'Title')
            )->setEmptyString('-- Bitte auswählen --'),
        ]);

        return $fields;
    }
}
