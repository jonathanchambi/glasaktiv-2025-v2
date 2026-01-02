<?php

namespace App\ModelData;

use SilverStripe\Core\Config\Configurable;
use SilverStripe\Assets\Image;
use SilverStripe\Model\ModelData;

class HeaderImageData extends ModelData
{
    private Image $image;
    private string $imageSeoTitle;

    public function __construct(Image $image, string $imageSeoTitle = '')
    {
        parent::__construct();
        $this->image = $image;
        $this->imageSeoTitle = $imageSeoTitle;
    }

    public function Image(): Image
    {
        return $this->image;
    }

    public function ImageSeoTitle(): string
    {
        return $this->imageSeoTitle;
    }
}
