<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\User $user
 * @var string $resetUrl
 */
?>
<p><?= __('Hello {0},', h($user->name)) ?></p>
<p><?= __('We received a request to reset your ManiaDiceRpg password. Click the link below to choose a new one. The link is valid for 1 hour.') ?></p>
<p><a href="<?= h($resetUrl) ?>"><?= __('Reset my password') ?></a></p>
<p><?= __('If you did not ask for this, you can ignore this email.') ?></p>
