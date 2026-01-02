<?php
namespace App\Tasks;

use SilverStripe\Dev\BuildTask;
use SilverStripe\Security\Member;
use SilverStripe\Security\Group;
use SilverStripe\Security\Permission;
use SilverStripe\PolyExecution\PolyOutput;
use SilverStripe\Security\Security;
use Symfony\Component\Console\Input\InputInterface;

class MakeAdminTask extends BuildTask
{
    protected string $title = 'Make Existing User Admin';

    protected static string $description = 'Adds a member to the administrators group with all permissions';

    protected static string $commandName = 'make-admin-task';

    private static bool $is_enabled = true;

    #[\Override]
    public function run(InputInterface $input, PolyOutput $output): int
    {
        return $this->createAdmin($input, $output);
    }

    #[\Override]
    protected function execute(InputInterface $input, PolyOutput $output): int
    {
        return $this->createAdmin($input, $output);
    }

    public function createAdmin(InputInterface $input, PolyOutput $output): int
    {
        $email = 'jonathancorrea@gmx.de';

        $member = Member::get()->filter('Email', $email)->first();
        if (!$member) {
            $output->writeForAnsi("User {$email} not found.\n", true);
            return 1;
        }

        // Admin-Gruppe holen oder erstellen
        $adminGroup = Group::get()->filter('Code', 'administrators')->first();
        if (!$adminGroup) {
            $adminGroup = Group::create();
            $adminGroup->Title = 'Administrators';
            $adminGroup->Code = 'administrators';
            $adminGroup->write();
        }

        // Benutzer dieser Gruppe hinzufügen
        $member->Groups()->add($adminGroup);
        $member->write();   // erzwingt Speicherung der Relation

        // Alle Berechtigungen der Gruppe setzen
        Permission::grant($adminGroup->ID, '*');                     // volle Rechte
        Permission::grant($adminGroup->ID, 'CMS_ACCESS_LeftAndMain'); // Zugriff auf Pages
        Permission::grant($adminGroup->ID, 'CMS_ACCESS_FileAdmin');   // Zugriff auf Assets
        Permission::grant($adminGroup->ID, 'CMS_ACCESS_SecurityAdmin');// Zugriff auf Security

        // Optional: Sudo Mode temporär aktivieren
        Security::setCurrentUser($member);

        $output->writeForAnsi("User {$email} is now a full administrator.\n", true);
        return 0;
    }
}
