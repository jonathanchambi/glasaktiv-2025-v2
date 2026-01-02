<?php

namespace App\Extension;

use SilverStripe\Core\Extension;
use SilverStripe\Forms\FieldList;
use SilverStripe\Forms\TextField;
use SilverStripe\Forms\TextareaField;
use SilverStripe\Forms\DropdownField;
use SilverStripe\Assets\Image;

use SilverStripe\AssetAdmin\Forms\UploadField;


class PageSeoExtension extends Extension
{
    private static array $db = [
        /*
        'SubTitel' => 'Varchar(255)',

        //SEO
        'MetaTitle' => 'Varchar(255)',
        'MetaDescription' => 'Varchar(320)',
        'MetaKeywords' => 'Varchar(512)',
        'MetaRobots' => 'Varchar(32)',
        'CanonicalURL' => 'Varchar(255)',

        // Social Media
        'OpenGraphTitle' => 'Varchar(255)',
        'OpenGraphDescription' => 'Varchar(320)',
        'TwitterCardType' => 'Varchar(32)',*/
    ];

    private static array $has_one = [
        //'OpenGraphImage' => Image::class,
    ];

    private static array $owns = [
        //'OpenGraphImage',
    ];

    /**
     * SEO Felder im CMS hinzufügen
     */
    public function updateCMSFields(FieldList $fields)
    {
        /*
        $fields->findOrMakeTab('Root.SEO');

        $fields->addFieldsToTab('Root.SEO', [
            TextField::create('MetaTitle', 'Meta Title'),
            TextareaField::create('MetaDescription', 'Meta Description'),
            UploadField::create('OpenGraphImage', 'OpenGraph Bild'),
        ]);*/

        /*
        error_log('PageSeoExtension::updateCMSFields for ' . get_class($this->owner));



        $fields->push(TextField::create('SubTitel', 'H2 Untertitel'));


        $fields->addFieldToTab('Root.Main', TextField::create('SubTitel', 'H2 Untertitel'));


        $fields->findOrMakeTab('Root.SEO');

        // UploadField konfigurieren
        $uploadField = UploadField::create('OpenGraphImage', 'OpenGraph Bild');
        $uploadField->setFolderName('Uploads/Banners');
        $uploadField->getValidator()->setAllowedExtensions(['jpg', 'jpeg', 'png', 'gif']);
        $uploadField->setAllowedMaxFileSize(2 * 1024 * 1024); // 2 MB

        // Tab SEO
        $fields->addFieldsToTab('Root.SEO', [

            TextField::create('MetaTitle', 'Meta Title'),
            TextareaField::create('MetaDescription', 'Meta Description'),
            TextField::create('MetaKeywords', 'Meta Keywords'),

            DropdownField::create('MetaRobots', 'Meta Robots', [
                'index, follow' => 'Indexieren & Links folgen',
                'noindex, follow' => 'Nicht indexieren, Links folgen',
                'index, nofollow' => 'Indexieren, aber Links nicht folgen',
                'noindex, nofollow' => 'Nicht indexieren & Links nicht folgen',
            ])->setEmptyString('Standard (index, follow)'),

            TextField::create('CanonicalURL', 'Canonical URL'),

            TextField::create('OpenGraphTitle', 'OpenGraph Titel'),
            TextareaField::create('OpenGraphDescription', 'OpenGraph Beschreibung'),

            $uploadField,

            DropdownField::create('TwitterCardType', 'Twitter Card Typ', [
                'summary' => 'Summary',
                'summary_large_image' => 'Summary mit großem Bild'
            ])->setEmptyString('summary_large_image (Standard)')
        ]);*/
    }
}
