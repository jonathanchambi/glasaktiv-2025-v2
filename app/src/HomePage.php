<?php

namespace App;

use App\DataObject\Section\PageSection;
use App\Util\DataObjectUtilHelper;
use SilverStripe\Forms\GridField\GridField;
use SilverStripe\Forms\GridField\GridFieldAddNewButton;
use SilverStripe\Forms\GridField\GridFieldConfig_RecordEditor;
use Symbiote\GridFieldExtensions\GridFieldOrderableRows;

class HomePage extends \Page
{
    private static string $table_name = 'HomePage';

    private static string $base_class_description = 'Startseite';

    private static array $db = [
    ];

    private static array $has_one = [

    ];

    private static array $owns = [
    ];

    private static $has_many = [
        'PageSections' => PageSection::class,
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
            'PageSections'   // falls noch vorhanden
        ]);

        $config = GridFieldConfig_RecordEditor::create();
        $config->addComponent(new GridFieldOrderableRows('Sort'));

        DataObjectUtilHelper::changeBackReturnToGridField($config);
        DataObjectUtilHelper::changeButton($config, 'Neuer Seitenabschnitt hinzufügen');

        $fields->addFieldToTab('Root.Sections', GridField::create(
            'PageSections',
            'Seitenabschnitte',
            $this->PageSections(),
            $config
        ));


        return $fields;
    }
}
