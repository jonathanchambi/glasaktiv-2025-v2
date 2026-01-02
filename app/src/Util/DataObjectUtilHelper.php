<?php

namespace App\Util;

use App\Form\ObjectGridFieldDetailForm;
use SilverStripe\Forms\GridField\GridFieldAddNewButton;
use SilverStripe\Forms\GridField\GridFieldConfig_RecordEditor;
use SilverStripe\Forms\GridField\GridFieldDetailForm;

class DataObjectUtilHelper
{
    public static function changeButton(
        GridFieldConfig_RecordEditor $gridFieldConfig_RecordEditor,
        string $newButtonTitle
    ) {
        $gridFieldConfig_RecordEditor->removeComponentsByType(GridFieldAddNewButton::class);
        $addButton = GridFieldAddNewButton::create();
        $addButton->setButtonName($newButtonTitle);
        $gridFieldConfig_RecordEditor->addComponent($addButton);
    }

    public static function changeBackReturnToGridField(
        GridFieldConfig_RecordEditor $gridFieldConfig_RecordEditor,
    ) {
        $detail = $gridFieldConfig_RecordEditor->getComponentByType(GridFieldDetailForm::class);
        if ($detail) {
            $detail->setItemRequestClass(ObjectGridFieldDetailForm::class);
        }
    }
}
