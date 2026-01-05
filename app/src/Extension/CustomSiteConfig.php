<?php

namespace App\Extension;

use App\DataObject\IconObject;
use App\DataObject\OpeningObject;
use App\DataObject\PartnerObject;
use SilverStripe\AssetAdmin\Forms\UploadField;
use SilverStripe\Assets\Image;
use SilverStripe\Core\Extension;
use SilverStripe\Forms\FieldList;
use SilverStripe\Forms\GridField\GridField;
use SilverStripe\Forms\GridField\GridFieldAddNewButton;
use SilverStripe\Forms\GridField\GridFieldConfig_RecordEditor;
use SilverStripe\Forms\TextareaField;
use SilverStripe\Forms\TextField;
use Symbiote\GridFieldExtensions\GridFieldOrderableRows;

class CustomSiteConfig extends Extension
{
    private static $db = [
        'LogoImageSeoTitle' => 'Varchar(255)',
        'HeaderImageSeoTitle' => 'Varchar(255)',
        'CtaWelcomeText' => 'Varchar(255)',
        'CtaContactFullName' => 'Varchar(255)',
        'CtaContactPhone' => 'Varchar(255)',
        'CtaImageSeoTitle' => 'Varchar(255)',
    ];

    private static $has_one = [
        'HeaderImage' => Image::class,
        'CtaImage' => Image::class,
        'LogoImage' => Image::class,
    ];


    private static $has_many = [
        'Icons' => IconObject::class,
        'Partners' => PartnerObject::class,
        'Openings' => OpeningObject::class,
    ];

    private static array $owns = [
        'LogoImage',
        'HeaderImage'
    ];

    protected function updateCMSFields(FieldList $fields)
    {
        $configIcon = GridFieldConfig_RecordEditor::create();
        $configIcon->addComponent(new GridFieldOrderableRows('Sort'));
        $configIcon->removeComponentsByType(GridFieldAddNewButton::class);
        $addButton = GridFieldAddNewButton::create();
        $addButton->setButtonName('Neues Icon hinzufügen');
        $configIcon->addComponent($addButton);
        $fields->addFieldToTab('Root.Icons', GridField::create(
            'Icons',
            'Icons',
            $this->owner->Icons(),
            $configIcon
        ));

        $configPartner = GridFieldConfig_RecordEditor::create();
        $configPartner->addComponent(new GridFieldOrderableRows('Sort'));
        $configPartner->removeComponentsByType(GridFieldAddNewButton::class);
        $addButton = GridFieldAddNewButton::create();
        $addButton->setButtonName('Neuen Partner hinzufügen');
        $configPartner->addComponent($addButton);
        $fields->addFieldToTab('Root.Partner', GridField::create(
            'Partners',
            'Partner',
            $this->owner->Partners(),
            $configPartner
        ));

        // UploadField konfigurieren
        $logoImageSeoTitle = TextField::create('LogoImageSeoTitle', 'Alt Text / SEO-Titel');
        $fields->insertBefore('Title', $logoImageSeoTitle);

        $uploadField = UploadField::create('LogoImage', 'Logo');
        $uploadField->setFolderName('Uploads/Logo');
        $uploadField->getValidator()->setAllowedExtensions(['jpg', 'svg', 'jpeg', 'png', 'gif']);
        //$uploadField->setAllowedMaxFileNumber(2 * 1024 * 1024);

        $fields->insertBefore('LogoImageSeoTitle', $uploadField);
        $fields->addFieldToTab('Root.Main', UploadField::create('Image', 'Bild'));
        $fields->findOrMakeTab('Root.Header');
        $fields->addFieldsToTab('Root.Header', [
            UploadField::create('HeaderImage', 'Header Bild'),
            TextField::create('HeaderImageSeoTitle', 'Alt Text / SEO-Titel')
        ]);

        $fields->addFieldsToTab('Root.CTA', [
            TextareaField::create('CtaWelcomeText', 'Begrüßungstext')->setRows(8),
            TextField::create('CtaContactFullName', 'Kontakt Person (Name)'),
            TextField::create('CtaContactPhone', 'Telefonnummer'),
            UploadField::create('CtaImage', 'Foto Kontakt Person'),
            TextField::create('CtaImageSeoTitle', 'Foto Kontakt Person - Alt Text / SEO-Titel')
        ]);

        $configOpening = GridFieldConfig_RecordEditor::create();
        $configOpening->addComponent(new GridFieldOrderableRows('Sort'));
        $configOpening->removeComponentsByType(GridFieldAddNewButton::class);
        $addButton = GridFieldAddNewButton::create();
        $addButton->setButtonName('Öffnungszeit hinzufügen');
        $configOpening->addComponent($addButton);
        $fields->addFieldToTab('Root.Öffnungszeiten', GridField::create(
            'Openings',
            'Opening',
            $this->owner->Openings(),
            $configOpening
        ));


        $fields->removeByName(['Image']);
    }
}
