<?php
/**
 * @var \App\View\AppView $this
 * @var string $lang
 * @var \App\Model\Entity\User $user
 * @var string $token
 */
$this->assign('title', __('Choose a new password'));
$this->Form->setTemplates([
    'inputContainer' => '<div class="md-field">{{content}}</div>',
    'inputContainerError' => '<div class="md-field error">{{content}}{{error}}</div>',
]);
?>
<section class="md-card">
    <h1><?= __('Choose a new') ?> <em><?= __('password.') ?></em></h1>
    <p class="lead"><?= __('Use at least {0} characters.', 8) ?></p>

    <?= $this->Form->create($user, ['url' => ['_name' => 'resetPassword', 'lang' => $lang, 'token' => $token]]) ?>
        <?= $this->Form->control('password', ['label' => __('New password'), 'type' => 'password', 'required' => true, 'autocomplete' => 'new-password', 'value' => '']) ?>
        <?= $this->Form->control('password_confirm', ['label' => __('Confirm password'), 'type' => 'password', 'required' => true, 'autocomplete' => 'new-password', 'value' => '']) ?>
        <div class="md-actions">
            <button type="submit" class="btn-red"><?= __('Save password') ?></button>
        </div>
    <?= $this->Form->end() ?>
</section>
