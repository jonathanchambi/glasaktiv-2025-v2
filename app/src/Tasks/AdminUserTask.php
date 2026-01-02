<?php

namespace App\Tasks;

use SilverStripe\Dev\BuildTask;
use SilverStripe\Security\Member;
use SilverStripe\PolyExecution\PolyOutput;
use Symfony\Component\Console\Input\InputInterface;

class AdminUserTask extends BuildTask
{
    protected string $title = 'Create Admin User';

    protected static string $description = 'Creates an admin user if not exists';

    protected static string $commandName = 'admin-user-task';

    private static bool $is_enabled = true;

    public static function getName(): string
    {
        return 'tasks:admin-user';
    }

    #[\Override]
    public function run(InputInterface $input, PolyOutput $output): int
    {
        return $this->createUser($input, $output);
    }

    #[\Override]
    protected function execute(InputInterface $input, PolyOutput $output): int
    {
        return $this->createUser($input, $output);
    }

    private function createUser(InputInterface $input, PolyOutput $output): int
    {
        $email = 'jonathancorrea@gmx.de';
        $password = 'Welcome1!#?7394';

        // Prüfen ob User existiert
        if (Member::get()->filter('Email', $email)->count() === 0) {
            $admin = Member::create();
            $admin->FirstName = 'Jonathan';
            $admin->Surname = 'Correa';
            $admin->Email = $email;
            $admin->changePassword($password);
            $admin->write();

            $output->writeForAnsi("Admin user created: {$email}\n", true);
        } else {
            $output->writeForAnsi("Admin user already exists\n", true);
        }

        return 0;
    }
}
