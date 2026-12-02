<?php
/**
 * @var \App\View\AppView $this
 * @var string $lang
 */
$this->assign('title', __('Forgot your password?'));
?>
<section class="md-card">
    <h1><?= __('Forgot your') ?> <em><?= __('password?') ?></em></h1>
    <p class="lead"><?= __('Enter your email and we will send you a link to choose a new password.') ?></p>

    <?= $this->Form->create(null, ['url' => ['_name' => 'forgotPassword', 'lang' => $lang]]) ?>
        <div class="md-field">
            <?= $this->Form->label('email', __('Email')) ?>
            <?= $this->Form->email('email', ['id' => 'email', 'required' => true, 'autocomplete' => 'email', 'autofocus' => true]) ?>
        </div>
        <div class="md-actions">
            <button type="submit" class="btn-red"><?= __('Send reset link') ?></button>
        </div>
    <?= $this->Form->end() ?>

    <p class="md-foot">
        <a href="<?= $this->Url->build(['_name' => 'login', 'lang' => $lang]) ?>"><?= __('Back to sign in') ?></a>
    </p>
</section>
