<?php

namespace App\Extension;

use SilverStripe\Core\Extension;
use SilverStripe\Security\Security;
use SilverStripe\Security\Permission;

class OwnershipPermissionsExtension extends Extension
{
    public function canCreate($member = null, $context = [])
    {
        return Security::getCurrentUser() !== null;
    }

    public function canEdit($member = null)
    {
        $member = $member ?: Security::getCurrentUser();
        if (!$member) return false;

        return Permission::checkMember($member, 'ADMIN') || $this->owner->CreatedByID === $member->ID;
    }

    public function canDelete($member = null)
    {
        $member = $member ?: Security::getCurrentUser();
        if (!$member) return false;

        return Permission::checkMember($member, 'ADMIN') || $this->owner->CreatedByID === $member->ID;
    }
}
