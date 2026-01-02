<?php

namespace App;

use SilverStripe\Model\List\PaginatedList;

class ReferenceServicePageController extends \PageController
{
    protected function init()
    {
        parent::init();
    }


    public function SearchQuery(): string
    {
        return $this->getRequest()->getVar('Search') ?? '';
    }

    public function paginatedReferenceServicePages(): PaginatedList
    {
        return $this->paginated($this->Children());
    }
}
