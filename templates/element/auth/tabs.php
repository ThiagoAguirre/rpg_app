<?php
/**
 * "Continue journey / New traveler" tabs (links between login and register).
 *
 * @var \App\View\AppView $this
 * @var string $lang
 * @var string $active login|register
 */
?>
<nav class="auth-tabs" aria-label="<?= __('Account') ?>">
    <a class="auth-tab<?= $active === 'login' ? ' is-active' : '' ?>"
       <?= $active === 'login' ? 'aria-current="page"' : '' ?>
       href="<?= $this->Url->build(['_name' => 'login', 'lang' => $lang]) ?>"><?= __('Continue journey') ?></a>
    <a class="auth-tab<?= $active === 'register' ? ' is-active' : '' ?>"
       <?= $active === 'register' ? 'aria-current="page"' : '' ?>
       href="<?= $this->Url->build(['_name' => 'register', 'lang' => $lang]) ?>"><?= __('New traveler') ?></a>
</nav>
