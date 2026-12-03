<?php
declare(strict_types=1);

namespace App\Test\TestCase\Model\Table;

use App\Model\Table\UsersTable;
use App\Test\Fixture\UsersFixture;
use Authentication\PasswordHasher\DefaultPasswordHasher;
use Cake\TestSuite\TestCase;
use InvalidArgumentException;

class UsersTableTest extends TestCase
{
    protected array $fixtures = [
        'app.Users',
        'app.SocialAccounts',
    ];

    protected UsersTable $Users;

    protected function setUp(): void
    {
        parent::setUp();
        $this->Users = $this->fetchTable('Users');
    }

    protected function tearDown(): void
    {
        unset($this->Users);
        parent::tearDown();
    }

    /**
     * @return array<string, string>
     */
    protected function validRegistration(): array
    {
        return [
            'name' => 'New Player',
            'email' => 'New.Player@Example.com',
            'password' => 'password123',
            'password_confirm' => 'password123',
        ];
    }

    public function testRegisterValidData(): void
    {
        $user = $this->Users->newEntity($this->validRegistration(), ['validate' => 'register']);

        $this->assertFalse($user->hasErrors());
        $this->assertNotFalse($this->Users->save($user));
        $this->assertSame('new.player@example.com', $user->email, 'Email is lower-cased');
        $this->assertNotSame('password123', $user->password, 'Password is hashed');
        $this->assertTrue((new DefaultPasswordHasher())->check('password123', (string)$user->password));
    }

    public function testTravelerClass(): void
    {
        foreach (UsersTable::TRAVELER_CLASSES as $class) {
            $user = $this->Users->newEntity(['traveler_class' => $class] + $this->validRegistration(), ['validate' => 'register']);
            $this->assertArrayNotHasKey('traveler_class', $user->getErrors(), $class);
        }

        $user = $this->Users->newEntity(['traveler_class' => 'necromancer'] + $this->validRegistration(), ['validate' => 'register']);
        $this->assertArrayHasKey('traveler_class', $user->getErrors());
    }

    public function testRegisterRequiresFields(): void
    {
        $user = $this->Users->newEntity([], ['validate' => 'register']);

        $errors = $user->getErrors();
        $this->assertArrayHasKey('name', $errors);
        $this->assertArrayHasKey('email', $errors);
        $this->assertArrayHasKey('password', $errors);
        $this->assertArrayHasKey('password_confirm', $errors);
    }

    public function testRegisterRejectsInvalidEmail(): void
    {
        $data = ['email' => 'not-an-email'] + $this->validRegistration();
        $user = $this->Users->newEntity($data, ['validate' => 'register']);

        $this->assertArrayHasKey('email', $user->getErrors());
    }

    public function testRegisterRejectsShortPassword(): void
    {
        $data = ['password' => 'short', 'password_confirm' => 'short'] + $this->validRegistration();
        $user = $this->Users->newEntity($data, ['validate' => 'register']);

        $this->assertArrayHasKey('minLength', $user->getError('password'));
    }

    public function testRegisterRejectsPasswordMismatch(): void
    {
        $data = ['password_confirm' => 'different123'] + $this->validRegistration();
        $user = $this->Users->newEntity($data, ['validate' => 'register']);

        $this->assertArrayHasKey('password_confirm', $user->getErrors());
    }

    public function testEmailMustBeUnique(): void
    {
        $data = ['email' => 'HERO@example.com'] + $this->validRegistration();
        $user = $this->Users->newEntity($data, ['validate' => 'register']);

        $this->assertFalse($this->Users->save($user));
        $this->assertArrayHasKey('email', $user->getErrors());
    }

    public function testPasswordIsHiddenWhenSerialized(): void
    {
        $user = $this->Users->get(1);

        $this->assertArrayNotHasKey('password', $user->toArray());
        $this->assertArrayNotHasKey('password_reset_token', $user->toArray());
    }

    public function testCreatePasswordResetTokenStoresOnlyTheHash(): void
    {
        $user = $this->Users->get(1);
        $token = $this->Users->createPasswordResetToken($user);

        $this->assertMatchesRegularExpression('/^[a-f0-9]{64}$/', $token);

        $reloaded = $this->Users->get(1);
        $this->assertSame(UsersTable::hashToken($token), $reloaded->password_reset_token);
        $this->assertNotSame($token, $reloaded->password_reset_token);
        $this->assertTrue($reloaded->password_reset_expires->isFuture());
    }

    public function testFindByPasswordResetToken(): void
    {
        $this->assertSame(1, $this->Users->findByPasswordResetToken(UsersFixture::VALID_TOKEN)?->id);
        $this->assertNull($this->Users->findByPasswordResetToken(UsersFixture::EXPIRED_TOKEN), 'Expired token');
        $this->assertNull($this->Users->findByPasswordResetToken(str_repeat('c', 64)), 'Unknown token');
        $this->assertNull($this->Users->findByPasswordResetToken('not-a-token'), 'Malformed token');
    }

    public function testResetPasswordChangesPasswordAndClearsToken(): void
    {
        $user = $this->Users->get(1);

        $ok = $this->Users->resetPassword($user, ['password' => 'brandnew123', 'password_confirm' => 'brandnew123']);
        $this->assertTrue($ok);

        $reloaded = $this->Users->get(1);
        $this->assertNull($reloaded->password_reset_token);
        $this->assertNull($reloaded->password_reset_expires);
        $this->assertTrue((new DefaultPasswordHasher())->check('brandnew123', (string)$reloaded->password));
    }

    public function testResetPasswordValidatesInput(): void
    {
        $user = $this->Users->get(1);

        $this->assertFalse($this->Users->resetPassword($user, ['password' => 'brandnew123', 'password_confirm' => 'nope']));
        $this->assertNotNull($this->Users->get(1)->password_reset_token, 'Token is kept on failure');
    }

    public function testResetPasswordIgnoresOtherFields(): void
    {
        $user = $this->Users->get(1);

        $this->Users->resetPassword($user, [
            'password' => 'brandnew123',
            'password_confirm' => 'brandnew123',
            'email' => 'hacker@example.com',
        ]);

        $this->assertSame('hero@example.com', $this->Users->get(1)->email);
    }

    public function testFindOrCreateFromSocialReturnsLinkedUser(): void
    {
        $user = $this->Users->findOrCreateFromSocial('github', [
            'id' => '1001', 'email' => 'other@example.com', 'name' => 'Whatever', 'avatar' => null,
        ]);

        $this->assertSame(1, $user->id);
        $this->assertSame(1, $this->Users->SocialAccounts->find()->count(), 'No new link created');
    }

    public function testFindOrCreateFromSocialLinksExistingEmail(): void
    {
        $user = $this->Users->findOrCreateFromSocial('google', [
            'id' => 'g-1', 'email' => 'Hero@Example.com', 'name' => 'Hero G', 'avatar' => 'https://img/hero.png',
        ]);

        $this->assertSame(1, $user->id);
        $this->assertTrue($this->Users->SocialAccounts->exists(['provider' => 'google', 'provider_user_id' => 'g-1', 'user_id' => 1]));
        $this->assertSame('https://img/hero.png', $this->Users->get(1)->avatar_url, 'Avatar filled when missing');
    }

    public function testFindOrCreateFromSocialCreatesNewUser(): void
    {
        $before = $this->Users->find()->count();

        $user = $this->Users->findOrCreateFromSocial('discord', [
            'id' => 'd-9', 'email' => 'newbie@discord.com', 'name' => '', 'avatar' => null,
        ], 'es');

        $this->assertSame($before + 1, $this->Users->find()->count());
        $this->assertSame('newbie', $user->name, 'Name falls back to the email user part');
        $this->assertSame('es', $user->locale);
        $this->assertNull($user->password, 'Social users have no password');
        $this->assertTrue($this->Users->SocialAccounts->exists(['provider' => 'discord', 'provider_user_id' => 'd-9', 'user_id' => $user->id]));
    }

    public function testFindOrCreateFromSocialRequiresEmail(): void
    {
        $this->expectException(InvalidArgumentException::class);

        $this->Users->findOrCreateFromSocial('github', ['id' => '777', 'email' => null, 'name' => 'x', 'avatar' => null]);
    }

    public function testFindOrCreateFromSocialRejectsUnknownProvider(): void
    {
        $this->expectException(InvalidArgumentException::class);

        $this->Users->findOrCreateFromSocial('facebook', ['id' => '1', 'email' => 'a@b.com', 'name' => 'x', 'avatar' => null]);
    }
}
