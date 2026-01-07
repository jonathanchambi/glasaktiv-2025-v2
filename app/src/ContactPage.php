<?php

namespace App;

use SilverStripe\CMS\Model\SiteTree;
use SilverStripe\Forms\DropdownField;
use SilverStripe\Forms\TextareaField;
use SilverStripe\Forms\TextField;

class ContactPage extends \Page
{
    private static string $table_name = 'ContactPage';

    private static string $base_class_description = 'Kontaktseite';

    private static $db = [
        'ContactEmail' => 'Varchar(255)',
        'ContactText' => 'Text',
        'GDPRText' => 'Varchar(255)',
        'SuccessMessage' => 'Text',
        'Latitude' => 'Varchar(50)',
        'Longitude' => 'Varchar(50)',
        'MapZoom' => 'Int'
    ];


    private static $defaults = [
        'ContactEmail' => 'info@glasaktiv.de',
        'ContactText' => 'Oder schreiben Sie uns an',
        'GDPRText' => 'Ich habe die {{link}} gelesen und bin mit der Verwendung meiner Daten einverstanden.',
        'MapZoom' => 15
    ];

    private static $has_one = [
        'GDPRPage' => SiteTree::class
    ];

    private static array $owns = [
    ];

    public function getCMSFields()
    {
        $fields = parent::getCMSFields();
        $fields->addFieldsToTab('Root.Main', [
            TextField::create(
                'ContactEmail',
                'Kontakt-E-Mail'
            ),
            TextareaField::create(
                'ContactText',
                'Text vor der E-Mail'
            ),
            TextField::create(
                'GDPRText',
                'DSGVO Text (verwenden Sie {{link}} für den Link zur Datenschutzerklärung)'
            ),
            DropdownField::create(
                'GDPRPageID',
                'Datenschutzerklärung Link',
                SiteTree::get()->map('ID', 'Title')
            )->setEmptyString('-- Bitte auswählen --'),
            TextareaField::create(
                'SuccessMessage',
                'Text für "Nachricht Erfolgreich versende"'
            )->setRows(8)
        ], 'Content');

        $fields->addFieldsToTab('Root.GoogleMaps', [
            TextField::create('Latitude', 'Breitengrad (Latitude)'),
            TextField::create('Longitude', 'Längengrad (Longitude)'),
            TextField::create('MapZoom', 'Zoom-Level (1–21)')
        ]);

        return $fields;
    }
}
