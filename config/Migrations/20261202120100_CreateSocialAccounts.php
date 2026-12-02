<?php
declare(strict_types=1);

use Migrations\BaseMigration;

class CreateSocialAccounts extends BaseMigration
{
    public function change(): void
    {
        $this->table('social_accounts')
            ->addColumn('user_id', 'integer', ['null' => false])
            ->addColumn('provider', 'string', ['limit' => 20, 'null' => false])
            ->addColumn('provider_user_id', 'string', ['limit' => 191, 'null' => false])
            ->addColumn('email', 'string', ['limit' => 255, 'null' => true, 'default' => null])
            ->addColumn('created', 'datetime', ['null' => false])
            ->addColumn('modified', 'datetime', ['null' => false])
            ->addIndex(['provider', 'provider_user_id'], ['unique' => true])
            ->addIndex(['user_id'])
            ->addForeignKey('user_id', 'users', 'id', ['delete' => 'CASCADE', 'update' => 'NO_ACTION'])
            ->create();
    }
}
