<?php
/**
 * @var \App\View\AppView $this
 * @var string $lang
 * @var \App\Model\Entity\User $user
 * @var array<string, string> $providers
 */
$this->assign('title', __('Create an account'));
$this->Form->setTemplates([
    'inputContainer' => '<div class="md-field">{{content}}</div>',
    'inputContainerError' => '<div class="md-field error">{{content}}{{error}}</div>',
]);
$email = $user->email ?? (string)$this->request->getQuery('email');
?>
<section class="md-card">
    <h1><?= __('Your story') ?> <em><?= __('starts here.') ?></em></h1>
    <p class="lead"><?= __('Create your account and gather your party.') ?></p>

    <?= $this->Form->create($user, ['url' => ['_name' => 'register', 'lang' => $lang]]) ?>
        <?= $this->Form->control('name', ['label' => __('Name'), 'required' => true, 'autocomplete' => 'name']) ?>
        <?= $this->Form->control('email', ['label' => __('Email'), 'type' => 'email', 'required' => true, 'autocomplete' => 'email', 'value' => $email]) ?>
        <?= $this->Form->control('password', ['label' => __('Password'), 'type' => 'password', 'required' => true, 'autocomplete' => 'new-password', 'value' => '']) ?>
        <?= $this->Form->control('password_confirm', ['label' => __('Confirm password'), 'type' => 'password', 'required' => true, 'autocomplete' => 'new-password', 'value' => '']) ?>
        <div class="md-actions">
            <button type="submit" class="btn-red"><?= __('Create account') ?></button>
        </div>
    <?= $this->Form->end() ?>

    <?= $this->element('social_buttons') ?>

    <p class="md-foot">
        <?= __('Already have an account?') ?>
        <a href="<?= $this->Url->build(['_name' => 'login', 'lang' => $lang]) ?>"><?= __('Sign in') ?></a>
    </p>
</section>
