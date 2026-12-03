<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Authentication\PasswordHasher\DefaultPasswordHasher;
use Cake\ORM\Entity;

/**
 * User Entity
 *
 * @property int $id
 * @property string $name
 * @property string $email
 * @property string|null $password
 * @property string|null $avatar_url
 * @property string $traveler_class wanderer|scholar|master
 * @property string $locale
 * @property string|null $password_reset_token
 * @property \Cake\I18n\DateTime|null $password_reset_expires
 * @property \Cake\I18n\DateTime $created
 * @property \Cake\I18n\DateTime $modified
 * @property array<\App\Model\Entity\SocialAccount> $social_accounts
 */
class User extends Entity
{
    /**
     * Mass-assignable fields. Tokens, ids and social accounts are set explicitly.
     *
     * @var array<string, bool>
     */
    protected array $_accessible = [
        'name' => true,
        'email' => true,
        'password' => true,
        'password_confirm' => true,
        'avatar_url' => true,
        'traveler_class' => true,
        'locale' => true,
    ];

    /**
     * Never expose secrets when the entity is serialized (e.g. in the session).
     *
     * @var list<string>
     */
    protected array $_hidden = [
        'password',
        'password_confirm',
        'password_reset_token',
    ];

    /**
     * Hashes the password whenever it is set.
     *
     * @param string|null $password Plain password
     * @return string|null
     */
    protected function _setPassword(?string $password): ?string
    {
        if ($password === null || $password === '') {
            return $password;
        }

        return (new DefaultPasswordHasher())->hash($password);
    }

    /**
     * Normalizes emails to lower case so logins are case-insensitive.
     *
     * @param string|null $email Email
     * @return string|null
     */
    protected function _setEmail(?string $email): ?string
    {
        return $email === null ? null : mb_strtolower(trim($email));
    }
}
