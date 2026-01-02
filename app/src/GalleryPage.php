<?php

namespace App;

use App\DataObject\GalleryObject;
use App\DataObject\ImageObject;
use App\Form\ObjectGridFieldDetailForm;
use App\Util\DataObjectUtilHelper;
use SilverStripe\Forms\CheckboxField;
use SilverStripe\Forms\CompositeField;
use SilverStripe\Forms\DropdownField;
use SilverStripe\Forms\GridField\GridField;
use SilverStripe\Forms\GridField\GridFieldAddNewButton;
use SilverStripe\Forms\GridField\GridFieldConfig_RecordEditor;
use SilverStripe\Forms\GridField\GridFieldDetailForm;
use SilverStripe\Versioned\Versioned;
use Symbiote\GridFieldExtensions\GridFieldOrderableRows;

class GalleryPage extends \Page
{
    private static string $table_name = 'GalleryPage';

    private static string $base_class_description = 'Gallerie Seite';

    private static array $db = [
        'IsDynamicRows' => 'Boolean',
        'MaxPerRow' => 'Int'
    ];

    private static array $defaults = [
        'MaxPerRow' => 4
    ];

    private static $has_many = [
        'GalleryObjects' => GalleryObject::class,
    ];

    private static array $has_one = [

    ];

    private static array $owns = [
    ];

    public function getCMSFields()
    {
        $fields = parent::getCMSFields();
        $fields->removeByName(['IsDynamicRows', 'MaxPerRow', 'GalleryObjects', 'ImageObjects']);

        $config = GridFieldConfig_RecordEditor::create();
        $config->addComponent(new GridFieldOrderableRows('Sort'));

        DataObjectUtilHelper::changeBackReturnToGridField($config);
        DataObjectUtilHelper::changeButton($config, 'Neues Bild hinzufügen');

        $fields->addFieldsToTab('Root.Gallery', [
            GridField::create(
                'GalleryObjects',
                'Gallerie',
                $this->GalleryObjects(),
                $config
            )
        ]);

        if (!$this->MaxPerRow) {
            $this->MaxPerRow = 4;
        }

        $fields->addFieldsToTab('Root.Settings', [
            CompositeField::create(
                CheckboxField::create('IsDynamicRows', 'Dynamisches Grid'),
                DropdownField::create(
                    'MaxPerRow',
                    'Maximale Elemente pro Reihe',
                    [
                        1 => 1,
                        2 => 2,
                        3 => 3,
                        4 => 4
                    ]
                )->setEmptyString(null)->setValue($this->MaxPerRow)
            )->setTitle('Grid'),
        ]);

        return $fields;
    }
}

