<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\User $user
 * @var string $resetUrl
 */
?>
<?= __('Hello {0},', $user->name) ?>


<?= __('We received a request to reset your ManiaDiceRpg password. Click the link below to choose a new one. The link is valid for 1 hour.') ?>


<?= $resetUrl ?>


<?= __('If you did not ask for this, you can ignore this email.') ?>
