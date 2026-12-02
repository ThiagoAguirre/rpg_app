<?php
/**
 * @var \App\View\AppView $this
 * @var string $lang
 * @var array<string, string> $providers
 */
$this->assign('title', __('Sign in'));
?>
<section class="md-card">
    <h1><?= __('Welcome') ?> <em><?= __('back.') ?></em></h1>
    <p class="lead"><?= __('Sign in to continue your adventure.') ?></p>

    <?= $this->Form->create(null, ['url' => ['_name' => 'login', 'lang' => $lang, '?' => $this->request->getQueryParams()]]) ?>
        <div class="md-field">
            <?= $this->Form->label('email', __('Email')) ?>
            <?= $this->Form->email('email', ['id' => 'email', 'required' => true, 'autocomplete' => 'email', 'autofocus' => true]) ?>
        </div>
        <div class="md-field">
            <?= $this->Form->label('password', __('Password')) ?>
            <?= $this->Form->password('password', ['id' => 'password', 'required' => true, 'autocomplete' => 'current-password']) ?>
        </div>
        <div class="md-row">
            <span></span>
            <a href="<?= $this->Url->build(['_name' => 'forgotPassword', 'lang' => $lang]) ?>"><?= __('Forgot your password?') ?></a>
        </div>
        <div class="md-actions">
            <button type="submit" class="btn-red"><?= __('Sign in') ?></button>
        </div>
    <?= $this->Form->end() ?>

    <?= $this->element('social_buttons') ?>

    <p class="md-foot">
        <?= __('New here?') ?>
        <a href="<?= $this->Url->build(['_name' => 'register', 'lang' => $lang]) ?>"><?= __('Create an account') ?></a>
    </p>
</section>
