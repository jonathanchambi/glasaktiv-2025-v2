<?php

namespace App\DataObject\Section;

use App\DataObject\BaseDataObject;
use App\DataObject\IconObject;
use SilverStripe\Forms\DropdownField;
use SilverStripe\Forms\LiteralField;
use SilverStripe\Forms\TextareaField;
use SilverStripe\Forms\TextField;
use SilverStripe\ORM\DataObject;
use SilverStripe\SiteConfig\SiteConfig;

class FeatureItemObject extends DataObject
{
    private static $table_name = 'FeatureItemObject';

    private static $default_sort = 'Sort ASC';

    private static $db = [
        'Title' => 'Varchar(255)',
        'Content' => 'Text',
        'IconSeoTitle' => 'Varchar(255)',
        'Sort' => 'Int'
    ];

    private static $has_one = [
        'PageSectionObject' => PageSectionObject::class,
        'Icon' => IconObject::class
    ];

    private static $owns = [
        'Icon'
    ];

    public function onAfterWrite(): void
    {
        parent::onAfterWrite();
        BaseDataObject::publishImages($this, ['Icon']);
    }

    public function getCMSFields()
    {
        $fields = parent::getCMSFields();

        $fields->removeByName(['Sort', 'PageSectionObjectID', 'IconId', 'IconClass']);

        $titleField = TextField::create('Title', 'Titel');
        $contentField = TextareaField::create('Content', 'Inhalt');
        $iconSeoTitle = TextField::create('IconSeoTitle', 'Alt Text / SEO-Titel');
        /*
        $iconField = TextField::create('IconClass', 'Icon auswählen')
            ->setDescription(
                'Font Awesome Icon hier eintragen (z. B. <code>fa-solid fa-star</code>).<br>'
                . 'Icon auswählen unter <a href="https://fontawesome.com/search?o=r" target="_blank">fontawesome.com</a>.'
            );*/

        $siteConfig = SiteConfig::current_site_config();
        $icons = $siteConfig->Icons();


        // eigene Map mit Dateinamen
        $iconMap = [];

        foreach ($icons as $icon) {
            if ($icon->Image()->exists()) {
                $filename = $icon->Image()->Name;
                $iconMap[$icon->ID] = $filename;
            } else {
                $iconMap[$icon->ID] = '(Unbenanntes Icon)';
            }
        }

        $dropdown = DropdownField::create(
            'IconID',
            'Icon auswählen',
            $iconMap
        )->setEmptyString('Bitte Icon wählen');

        $fields->addFieldsToTab('Root.Main', [
            $titleField,
            $contentField,
            $dropdown,
            $iconSeoTitle
        ]);


        // Vorschau (SVG/PNG)
        $preview = "";
        if ($this->IconID && $this->Icon()->Image()->exists()) {
            $preview = sprintf(
                '<div style="margin-top:10px;">
                    <strong>Icon Vorschau:</strong><br>
                    <img src="%s" style="width:50px;height:auto;" />
                </div>',
                $this->Icon()->Image()->getURL()
            );
        }

        $fields->addFieldToTab(
            'Root.Main',
            LiteralField::create('IconPreview', $preview)
        );

        return $fields;
    }

    private static $summary_fields = [
        'Title' => 'Titel',
        'Icon.Image.Name' => 'Icon',
        'IconSeoTitle' => 'Alt Text / SEO-Titel'
    ];
}
