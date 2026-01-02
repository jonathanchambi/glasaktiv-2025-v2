<?php

namespace App;

use SilverStripe\Forms\CheckboxField;
use SilverStripe\Forms\CompositeField;
use SilverStripe\Forms\DropdownField;
use SilverStripe\Forms\TextareaField;

class ReferenceServicePage extends \Page
{
    private static string $table_name = 'ReferenceServicePage';

    private static string $base_class_description = 'Detailseite einer Referenz oder Leistungsseite';

    private static array $db = [
        'IsDynamicRows' => 'Boolean',
        'MaxPerRow'     => 'Int',
        'PageSize' => 'Int'
    ];


    private static array $defaults = [
        'PageSize' => 4,
        'MaxPerRow' => 4
    ];

    private static array $has_one = [

    ];

    private static array $owns = [
    ];

    public function getCMSFields()
    {
        $fields = parent::getCMSFields();

        $fields->removeByName(['IsDynamicRows', 'MaxPerRow', 'PageSize']);

        if (!$this->MaxPerRow) {
            $this->MaxPerRow = 4;
        }

        $size = [];
        foreach (range(0, 20) as $counter) {
            $size[] = $counter;
        }

        $fields->addFieldsToTab('Root.Settings', [
            CompositeField::create(
                DropdownField::create(
                    'PageSize',
                    'Einträge pro Seite',
                    $size
                )
            )->setTitle('Paginierung'),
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
