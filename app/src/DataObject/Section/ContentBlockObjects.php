<?php

namespace App\DataObject\Section;

use SilverStripe\Forms\HTMLEditor\HTMLEditorField;
use SilverStripe\Forms\TextField;
use SilverStripe\ORM\DataObject;

class ContentBlockObject extends DataObject
{
    private static $table_name = 'ContentBlockObject';

    private static $default_sort = 'Sort ASC';

    private static $db = [
        'Title' => 'Varchar(255)',
        'Content' => 'HTMLText',
        'Sort' => 'Int'
    ];

    private static $has_one = [
        'PageSectionObject' => PageSectionObject::class,
    ];

    private static $summary_fields = [
        'Title' => 'Titel',
        'Content.Summary' => 'Inhalt',
    ];

    public function getCMSFields()
    {
        $fields = parent::getCMSFields();

        $fields->removeByName(['Sort', 'PageSectionObjectID', 'Image', 'ImageSeoTitle']);

        $fields->replaceField(
            'Title',
            TextField::create('Title', 'Titel')
        );

        $fields->replaceField(
            'Content',
            HTMLEditorField::create('Content', 'Inhalt')
        );

        return $fields;
    }
}
