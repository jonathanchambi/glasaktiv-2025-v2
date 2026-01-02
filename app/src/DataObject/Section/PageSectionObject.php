<?php

namespace App\DataObject\Section;

use App\DataObject\GalleryObject;
use App\HomePage;
use App\PageSectionPage;
use App\Util\DataObjectUtilHelper;
use SilverStripe\Forms\CheckboxField;
use SilverStripe\Forms\CompositeField;
use SilverStripe\Forms\DropdownField;
use SilverStripe\Forms\GridField\GridField;
use SilverStripe\Forms\GridField\GridFieldConfig_RecordEditor;
use SilverStripe\Forms\LiteralField;
use SilverStripe\Forms\TextField;
use SilverStripe\ORM\DataObject;
use Symbiote\GridFieldExtensions\GridFieldOrderableRows;

class PageSectionObject extends DataObject
{
    private static $table_name = 'PageSectionObject';

    private static $default_sort = 'Sort ASC';

    private static $db = [
        'SectionTitle'   => 'Varchar(255)',
        'SectionType'    => 'Enum(array("ContentBlockObject","FeatureItemObject", "PageBlockObject", "GalleryObject"))',
        'ContentFullWidth'      => 'Boolean',
        'GreyBackground' => 'Boolean',
        'NoMarginTop' => 'Boolean',
        'NoMarginBottom' => 'Boolean',
        'IsDynamicRows' => 'Boolean',
        'MaxPerRow' => 'Int',
        'Sort'           => 'Int',
    ];

    private static $has_one = [
        'HomePage' => HomePage::class,
        'PageSectionPage' => PageSectionPage::class,
    ];

    private static $has_many = [
        'ContentBlockObjects' => ContentBlockObject::class,
        'FeatureItemObjects'  => FeatureItemObject::class,
        'PageBlockObjects'  => PageBlockObject::class,
        'GalleryObjects'  => GalleryObject::class,
    ];

    private static $owns = [
        'FeatureItemObjects',
        'ContentBlockObjects',
        'PageBlockObjects',
        'GalleryObjects'
    ];

    private static $summary_fields = [
        'SectionTitle'       => 'Titel',
        'SectionTypeNice'        => 'Typ',
        'ContentFullWidth.Nice'     => 'Volle Breite',
        'GreyBackground.Nice'=> 'Grauer Hintergrund',
        'NoMarginTop.Nice' => 'Kein Abstand nach Oben',
        'NoMarginBottom.Nice' => 'Kein Abstand nach Unten',
        'IsDynamicRows.Nice' => 'Dynamisches Grid',
        'MaxPerRow' => 'Maximale Elemente pro Reihe',
    ];

    public function getCMSFields()
    {
        $fields = parent::getCMSFields();


        $fields->removeByName([
            'FeatureItemObjects',
            'ContentBlockObjects',
            'PageBlockObjects',
            'ImageObjects',
            'GalleryObjects',
            'Sort',
            'HomePageID',
            'PageSectionPageID',

            'ContentFullWidth',
            'GreyBackground',
            'NoMarginTop',
            'NoMarginBottom',
            'IsDynamicRows',
            'MaxPerRow'
        ]);

        if (!$this->MaxPerRow) {
            $this->MaxPerRow = 4;
        }

        // Hauptfelder
        $fields->addFieldsToTab('Root.Main', [
            TextField::create('SectionTitle', 'Titel'),
            DropdownField::create('SectionType', 'Abschnittstyp', [
                'ContentBlockObject' => 'Textblock',
                'FeatureItemObject'  => 'Icons',
                'PageBlockObject'    => 'Seiten',
                'GalleryObject' => 'Galerie'
            ])->setEmptyString('Bitte wählen...'),
            CompositeField::create(
                CheckboxField::create('ContentFullWidth', 'Inhalt über die gesamte Breite'),
                CheckboxField::create('GreyBackground', 'Grauer Hintergrund'),
                CheckboxField::create('NoMarginTop', 'Kein Abstand nach Oben'),
                CheckboxField::create('NoMarginBottom', 'Kein Abstand nach Unten'),
                CheckboxField::create('IsDynamicRows', 'Dynamisches Grid'),
                DropdownField::create('MaxPerRow', 'Maximale Elemente pro Reihe',
                    [
                        1 => 1,
                        2 => 2,
                        3 => 3,
                        4 => 4
                    ]
                )->setEmptyString(null)->setValue($this->MaxPerRow)
            )->setTitle('Einstellungen'),
            LiteralField::create('Info', '<p>Nach Auswahl des Abschnittstyps unten erscheinen die Inhalte.</p>')
        ]);

        if ($this->SectionType != null) {
            if ($this->SectionType == 'ContentBlockObject') {
                $configBlocksContent = GridFieldConfig_RecordEditor::create();
                $configBlocksContent->addComponent(new GridFieldOrderableRows('Sort'));
                DataObjectUtilHelper::changeBackReturnToGridField($configBlocksContent);
                $this->changeButton($configBlocksContent, "Neuer Text Block hinzufügen");
                $listContentBlocks = $this->ID ? $this->ContentBlockObjects() : ContentBlockObject::get()->filter('ID', 0);
                $fields->addFieldToTab('Root.Content', GridField::create(
                    'ContentBlockObjects',
                    'Textblocks',
                    $listContentBlocks,
                    $configBlocksContent
                ));
            }

            if ($this->SectionType == 'FeatureItemObject') {
                $configFeaturesFeature = GridFieldConfig_RecordEditor::create();
                $configFeaturesFeature->addComponent(new GridFieldOrderableRows('Sort'));
                DataObjectUtilHelper::changeBackReturnToGridField($configFeaturesFeature);
                $this->changeButton($configFeaturesFeature, "Neuer Icon hinzufügen");
                $listFeature = $this->ID ? $this->FeatureItemObjects() : FeatureItemObject::get()->filter('ID', 0);
                $fields->addFieldToTab('Root.Feature', GridField::create(
                    'FeatureItemObjects',
                    'Icons' . $this->SectionType,
                    $listFeature,
                    $configFeaturesFeature
                ));
            }

            if ($this->SectionType == 'PageBlockObject') {
                $configPagesBlock = GridFieldConfig_RecordEditor::create();
                $configPagesBlock->addComponent(new GridFieldOrderableRows('Sort'));
                DataObjectUtilHelper::changeBackReturnToGridField($configPagesBlock);
                $this->changeButton($configPagesBlock, "Seite hinzufügen");
                $listPagesBlocks = $this->ID ? $this->PageBlockObjects() : PageBlockObject::get()->filter('ID', 0);
                $fields->addFieldToTab('Root.Pages', GridField::create(
                    'PageBlockObjects',
                    'Seiten',
                    $listPagesBlocks,
                    $configPagesBlock
                ));
            }
            if ($this->SectionType == 'GalleryObject') {
                $configImage = GridFieldConfig_RecordEditor::create();
                $configImage->addComponent(new GridFieldOrderableRows('Sort'));
                DataObjectUtilHelper::changeBackReturnToGridField($configImage);
                $this->changeButton($configImage, "Neue Gallery hinzufügen");
                $listGalleries = $this->ID ? $this->GalleryObjects() : GalleryObject::get()->filter('ID', 0);
                $fields->addFieldToTab('Root.Gallery', GridField::create(
                    'GalleryObjects',
                    'Galerie',
                    $listGalleries,
                    $configImage
                ));
            }
        }

        return $fields;
    }

    public function getSectionTypeNice()
    {
        $labels = [
            'ContentBlockObject'  => 'Textblocks',
            'FeatureItemObject'   => 'Icons',
            'PageBlockObject'     => 'Seiten',
            'GalleryObject' => 'Galerie',
        ];

        // aktueller gespeicherter Wert (Enum)
        $val = $this->getField('SectionType');

        // Rückfall: wenn leer oder unbekannt -> Rohwert zurückgeben
        if (!$val) {
            return '-';
        }

        return $labels[$val] ?? $val;
    }

    private function changeButton(
        GridFieldConfig_RecordEditor $gridFieldConfig_RecordEditor,
        string $newButtonTitle
    ) {
        DataObjectUtilHelper::changeButton($gridFieldConfig_RecordEditor, $newButtonTitle);
    }
}
