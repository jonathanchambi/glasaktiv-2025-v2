<?php

namespace App;

use App\DataObject\Section\PageSectionObject;
use App\Util\DataObjectUtilHelper;
use SilverStripe\AssetAdmin\Forms\UploadField;
use SilverStripe\Assets\Image;
use SilverStripe\Forms\GridField\GridField;
use SilverStripe\Forms\GridField\GridFieldAddNewButton;
use SilverStripe\Forms\GridField\GridFieldConfig_RecordEditor;
use SilverStripe\Forms\TextareaField;
use SilverStripe\Forms\TextField;
use Symbiote\GridFieldExtensions\GridFieldOrderableRows;

class HomePage extends \Page
{
    private static string $table_name = 'HomePage';

    private static string $base_class_description = 'Startseite';

    private static array $db = [
        'TitleMeineGlasdusche' => 'Varchar(255)',
        'ImageSeoTitleMeineGlasdusche' => 'Varchar(255)',
        'LinkMeineGlasdusche' => 'Varchar(255)',
        'ContentMeineGlasdusche' => 'Text',
        'HeaderContactEmail' => 'Varchar(255)',
    ];

    private static array $has_one = [
        'ImageMeineGlasdusche' => Image::class,
    ];

    private static array $owns = [
        'ImageMeineGlasdusche'
    ];

    private static $has_many = [
        'PageSectionObjects' => PageSectionObject::class,
    ];

    /*
         public function getCMSFields()
    {
        $fields = parent::getCMSFields();

        $config = GridFieldConfig_RecordEditor::create();
        $config->addComponent(new GridFieldOrderableRows('Sort'));

        $fields->addFieldToTab('Root.Features', GridField::create(
            'Features',
            'Feature Items',
            $this->Features(),
            $config
        ));


        return $fields;
    }

     * */


    public function getCMSFields()
    {
        $fields = parent::getCMSFields();

        $fields->removeByName([
            'PageSectionObjects'   // falls noch vorhanden
        ]);

        $imageMeineGlasdusche = UploadField::create('ImageMeineGlasdusche', 'Bild');

        $fields->addFieldsToTab('Root.Header', [
            TextField::create('HeaderContactEmail', 'Kontakt Email'),
        ]);

        $fields->addFieldsToTab('Root.Meine Glasdusche', [
            TextField::create('TitleMeineGlasdusche', 'Titel'),
            TextField::create('LinkMeineGlasdusche', 'Link'),
            TextareaField::create('ContentMeineGlasdusche', 'Content')->setRows(15),
            $imageMeineGlasdusche,
            TextField::create('ImageSeoTitleMeineGlasdusche', 'Alt Text / SEO-Titel'),
        ]);

        $config = GridFieldConfig_RecordEditor::create();
        $config->addComponent(new GridFieldOrderableRows('Sort'));
        DataObjectUtilHelper::changeBackReturnToGridField($config);
        DataObjectUtilHelper::changeButton($config, 'Neuer Seitenabschnitt hinzufügen');
        $fields->addFieldToTab('Root.Sections', GridField::create(
            'PageSectionObjects',
            'Seitenabschnitte',
            $this->PageSectionObjects(),
            $config
        ));


        return $fields;
    }
}
