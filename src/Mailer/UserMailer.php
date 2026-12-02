<?php
declare(strict_types=1);

namespace App\Mailer;

use App\Model\Entity\User;
use Cake\Mailer\Mailer;
use function Cake\I18n\__;

/**
 * Emails sent to users.
 */
class UserMailer extends Mailer
{
    /**
     * Password reset link.
     *
     * @param \App\Model\Entity\User $user User
     * @param string $resetUrl Absolute reset URL
     * @return void
     */
    public function resetPassword(User $user, string $resetUrl): void
    {
        $this
            ->setTo($user->email, $user->name)
            ->setSubject(__('Reset your ManiaDiceRpg password'))
            ->setEmailFormat('both')
            ->setViewVars(['user' => $user, 'resetUrl' => $resetUrl])
            ->viewBuilder()
                ->setTemplate('reset_password');
    }
}
