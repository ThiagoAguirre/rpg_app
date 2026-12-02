<?php
/**
 * Logged in home. Empty for now.
 *
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\User|null $currentUser
 */
$this->assign('title', __('Home'));
?>
<section class="md-home">
    <h1><?= __('Hello,') ?> <em><?= h($currentUser->name ?? '') ?></em></h1>
    <p><?= __('Your adventures will appear here soon.') ?></p>
</section>
