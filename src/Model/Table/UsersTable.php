<?php
declare(strict_types=1);

namespace App\Model\Table;

use App\Model\Entity\User;
use Cake\I18n\DateTime;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;
use InvalidArgumentException;
use function Cake\I18n\__;

/**
 * @property \App\Model\Table\SocialAccountsTable&\Cake\ORM\Association\HasMany $SocialAccounts
 */
class UsersTable extends Table
{
    public const PASSWORD_MIN_LENGTH = 8;
    public const RESET_TOKEN_TTL = '+1 hour';

    /**
     * Paths a traveler can choose when signing up.
     *
     * @var list<string>
     */
    public const TRAVELER_CLASSES = ['wanderer', 'scholar', 'master'];

    /**
     * @param array<string, mixed> $config Config
     * @return void
     */
    public function initialize(array $config): void
    {
        parent::initialize($config);

        $this->setTable('users');
        $this->setDisplayField('name');
        $this->setPrimaryKey('id');

        $this->addBehavior('Timestamp');

        $this->hasMany('SocialAccounts', [
            'foreignKey' => 'user_id',
            'dependent' => true,
        ]);
    }

    /**
     * Base rules shared by every form. Password is optional because
     * social-only accounts have none.
     *
     * @param \Cake\Validation\Validator $validator Validator
     * @return \Cake\Validation\Validator
     */
    public function validationDefault(Validator $validator): Validator
    {
        $validator
            ->scalar('name')
            ->maxLength('name', 120)
            ->requirePresence('name', 'create')
            ->notEmptyString('name', __('Please enter your name.'));

        $validator
            ->email('email', false, __('Please enter a valid email address.'))
            ->maxLength('email', 255)
            ->requirePresence('email', 'create')
            ->notEmptyString('email', __('Please enter a valid email address.'));

        $validator
            ->scalar('password')
            ->allowEmptyString('password');

        $validator
            ->inList('traveler_class', self::TRAVELER_CLASSES, __('Please choose a valid path.'))
            ->allowEmptyString('traveler_class');

        $validator
            ->inList('locale', ['en', 'pt', 'es'])
            ->allowEmptyString('locale');

        return $validator;
    }

    /**
     * Sign up with email and password.
     *
     * @param \Cake\Validation\Validator $validator Validator
     * @return \Cake\Validation\Validator
     */
    public function validationRegister(Validator $validator): Validator
    {
        $validator = $this->validationDefault($validator);

        return $this->addPasswordRules($validator);
    }

    /**
     * Choosing a new password from the reset link.
     *
     * @param \Cake\Validation\Validator $validator Validator
     * @return \Cake\Validation\Validator
     */
    public function validationResetPassword(Validator $validator): Validator
    {
        return $this->addPasswordRules($validator);
    }

    /**
     * @param \Cake\Validation\Validator $validator Validator
     * @return \Cake\Validation\Validator
     */
    protected function addPasswordRules(Validator $validator): Validator
    {
        $validator
            ->requirePresence('password')
            ->notEmptyString('password', __('Please enter a password.'))
            ->minLength(
                'password',
                self::PASSWORD_MIN_LENGTH,
                __('The password must be at least {0} characters long.', self::PASSWORD_MIN_LENGTH),
            )
            ->requirePresence('password_confirm')
            ->notEmptyString('password_confirm', __('Please confirm your password.'))
            ->sameAs('password_confirm', 'password', __('The passwords do not match.'));

        return $validator;
    }

    /**
     * @param \Cake\ORM\RulesChecker $rules Rules
     * @return \Cake\ORM\RulesChecker
     */
    public function buildRules(RulesChecker $rules): RulesChecker
    {
        $rules->add(
            $rules->isUnique(['email']),
            ['errorField' => 'email', 'message' => __('This email is already registered.')],
        );

        return $rules;
    }

    /**
     * Creates a password reset token for the user.
     *
     * Only the SHA-256 hash is stored; the plain token is returned to be sent by email.
     *
     * @param \App\Model\Entity\User $user User
     * @return string Plain token (64 hex chars)
     */
    public function createPasswordResetToken(User $user): string
    {
        $token = bin2hex(random_bytes(32));
        $user->password_reset_token = self::hashToken($token);
        $user->password_reset_expires = DateTime::now()->modify(self::RESET_TOKEN_TTL);
        $this->saveOrFail($user, ['checkRules' => false]);

        return $token;
    }

    /**
     * Finds the user owning a still valid reset token.
     *
     * @param string $token Plain token from the email link
     * @return \App\Model\Entity\User|null
     */
    public function findByPasswordResetToken(string $token): ?User
    {
        if (!preg_match('/^[a-f0-9]{64}$/', $token)) {
            return null;
        }

        /** @var \App\Model\Entity\User|null $user */
        $user = $this->find()
            ->where([
                'password_reset_token' => self::hashToken($token),
                'password_reset_expires >' => DateTime::now(),
            ])
            ->first();

        return $user;
    }

    /**
     * Applies a new password and invalidates the reset token.
     *
     * @param \App\Model\Entity\User $user User
     * @param array<string, mixed> $data Must contain password and password_confirm.
     * @return bool
     */
    public function resetPassword(User $user, array $data): bool
    {
        $this->patchEntity($user, $data, [
            'fields' => ['password', 'password_confirm'],
            'validate' => 'resetPassword',
        ]);
        if ($user->hasErrors()) {
            return false;
        }

        $user->password_reset_token = null;
        $user->password_reset_expires = null;

        return (bool)$this->save($user);
    }

    /**
     * Returns the user linked to a social profile, linking or creating it when needed.
     *
     * 1. Known provider id  -> its user.
     * 2. Known email        -> link the provider to that user.
     * 3. Otherwise          -> create a new user (no password) and link it.
     *
     * @param string $provider google|github|discord
     * @param array{id: string, email: ?string, name: ?string, avatar: ?string} $profile Normalized profile
     * @param string $locale Current site language
     * @return \App\Model\Entity\User
     * @throws \InvalidArgumentException When the provider did not share a (verified) email.
     */
    public function findOrCreateFromSocial(string $provider, array $profile, string $locale = 'en'): User
    {
        if (!in_array($provider, SocialAccountsTable::PROVIDERS, true)) {
            throw new InvalidArgumentException(sprintf('Unknown provider "%s".', $provider));
        }
        if (empty($profile['id'])) {
            throw new InvalidArgumentException('The social profile has no id.');
        }

        /** @var \App\Model\Entity\SocialAccount|null $account */
        $account = $this->SocialAccounts->find()
            ->where(['provider' => $provider, 'provider_user_id' => (string)$profile['id']])
            ->contain(['Users'])
            ->first();
        if ($account !== null) {
            return $account->user;
        }

        $email = empty($profile['email']) ? null : mb_strtolower(trim((string)$profile['email']));
        if ($email === null) {
            throw new InvalidArgumentException('The social profile has no verified email.');
        }

        return $this->getConnection()->transactional(function () use ($provider, $profile, $email, $locale): User {
            /** @var \App\Model\Entity\User|null $user */
            $user = $this->find()->where(['email' => $email])->first();

            if ($user === null) {
                $name = trim((string)($profile['name'] ?? ''));
                $user = $this->newEntity([
                    'name' => $name !== '' ? $name : (string)strstr($email, '@', true),
                    'email' => $email,
                    'avatar_url' => $profile['avatar'] ?? null,
                    'locale' => $locale,
                ]);
                $this->saveOrFail($user);
            } elseif (empty($user->avatar_url) && !empty($profile['avatar'])) {
                $user->avatar_url = $profile['avatar'];
                $this->saveOrFail($user);
            }

            $account = $this->SocialAccounts->newEntity([
                'user_id' => $user->id,
                'provider' => $provider,
                'provider_user_id' => (string)$profile['id'],
                'email' => $email,
            ]);
            $this->SocialAccounts->saveOrFail($account);

            return $user;
        });
    }

    /**
     * @param string $token Plain token
     * @return string
     */
    public static function hashToken(string $token): string
    {
        return hash('sha256', $token);
    }
}
