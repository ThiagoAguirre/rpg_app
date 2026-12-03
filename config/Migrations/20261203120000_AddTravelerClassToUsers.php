<?php
declare(strict_types=1);

use Migrations\BaseMigration;

class AddTravelerClassToUsers extends BaseMigration
{
    public function change(): void
    {
        $this->table('users')
            ->addColumn('traveler_class', 'string', [
                'limit' => 20,
                'null' => false,
                'default' => 'wanderer',
                'after' => 'avatar_url',
            ])
            ->update();
    }
}
