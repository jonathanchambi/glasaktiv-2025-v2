<?php

namespace App;

use App\DataObject\GalleryObject;
use App\DataObject\Section\PageSectionObject;
use App\Util\DataObjectUtilHelper;
use SilverStripe\Forms\CheckboxField;
use SilverStripe\Forms\CompositeField;
use SilverStripe\Forms\DropdownField;
use SilverStripe\Forms\GridField\GridField;
use SilverStripe\Forms\GridField\GridFieldConfig_RecordEditor;
use Symbiote\GridFieldExtensions\GridFieldOrderableRows;

class PageSectionPage extends \Page
{
    private static string $table_name = 'PageSectionPage';

    private static string $base_class_description = 'Seite für Seitenabschnitte';

    private static $has_many = [
        'PageSectionObjects' => PageSectionObject::class,
    ];

    public function getCMSFields()
    {
        $fields = parent::getCMSFields();
        $fields->removeByName([
            'PageSectionObjects'   // falls noch vorhanden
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
