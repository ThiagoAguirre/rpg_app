<?php
declare(strict_types=1);

namespace App\Test\Fixture;

use App\Model\Table\UsersTable;
use Authentication\PasswordHasher\DefaultPasswordHasher;
use Cake\I18n\DateTime;
use Cake\TestSuite\Fixture\TestFixture;

/**
 * Users used by the tests.
 *
 * - #1 hero@example.com / secret123 (valid reset token "a…a")
 * - #2 expired@example.com (expired reset token "b…b")
 */
class UsersFixture extends TestFixture
{
    public const PASSWORD = 'secret123';
    public const VALID_TOKEN = 'aaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaa';
    public const EXPIRED_TOKEN = 'bbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbb';

    /**
     * @return void
     */
    public function init(): void
    {
        $hash = (new DefaultPasswordHasher())->hash(self::PASSWORD);
        $now = DateTime::now();

        $this->records = [
            [
                'name' => 'Hero',
                'email' => 'hero@example.com',
                'password' => $hash,
                'avatar_url' => null,
                'locale' => 'en',
                'password_reset_token' => UsersTable::hashToken(self::VALID_TOKEN),
                'password_reset_expires' => $now->modify('+30 minutes'),
                'created' => $now,
                'modified' => $now,
            ],
            [
                'name' => 'Expired',
                'email' => 'expired@example.com',
                'password' => $hash,
                'avatar_url' => null,
                'locale' => 'pt',
                'password_reset_token' => UsersTable::hashToken(self::EXPIRED_TOKEN),
                'password_reset_expires' => $now->modify('-1 hour'),
                'created' => $now,
                'modified' => $now,
            ],
        ];

        parent::init();
    }
}
