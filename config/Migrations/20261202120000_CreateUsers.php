<?php
declare(strict_types=1);

use Migrations\BaseMigration;

class CreateUsers extends BaseMigration
{
    public function change(): void
    {
        $this->table('users')
            ->addColumn('name', 'string', ['limit' => 120, 'null' => false])
            ->addColumn('email', 'string', ['limit' => 255, 'null' => false])
            ->addColumn('password', 'string', ['limit' => 255, 'null' => true, 'default' => null])
            ->addColumn('avatar_url', 'string', ['limit' => 500, 'null' => true, 'default' => null])
            ->addColumn('locale', 'string', ['limit' => 5, 'null' => false, 'default' => 'en'])
            ->addColumn('password_reset_token', 'string', ['limit' => 64, 'null' => true, 'default' => null])
            ->addColumn('password_reset_expires', 'datetime', ['null' => true, 'default' => null])
            ->addColumn('created', 'datetime', ['null' => false])
            ->addColumn('modified', 'datetime', ['null' => false])
            ->addIndex(['email'], ['unique' => true])
            ->addIndex(['password_reset_token'], ['unique' => true])
            ->create();
    }
}
