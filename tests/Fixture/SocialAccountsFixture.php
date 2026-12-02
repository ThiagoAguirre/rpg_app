<?php
declare(strict_types=1);

namespace App\Test\Fixture;

use Cake\I18n\DateTime;
use Cake\TestSuite\Fixture\TestFixture;

/**
 * User #1 is linked to GitHub id 1001.
 */
class SocialAccountsFixture extends TestFixture
{
    /**
     * @return void
     */
    public function init(): void
    {
        $now = DateTime::now();

        $this->records = [
            [
                'user_id' => 1,
                'provider' => 'github',
                'provider_user_id' => '1001',
                'email' => 'hero@example.com',
                'created' => $now,
                'modified' => $now,
            ],
        ];

        parent::init();
    }
}
