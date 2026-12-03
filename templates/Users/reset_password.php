<?php
/**
 * Reset password: "Draw a new map".
 *
 * @var \App\View\AppView $this
 * @var string $lang
 * @var \App\Model\Entity\User $user
 * @var string $token
 */
use App\Model\Table\UsersTable;
use App\View\AuthIcons;

$this->assign('title', __('Choose a new password'));
$this->assign('kicker', __('Every road can be found again'));
$this->assign('heading', __('Draw a new map'));
$this->assign('passport', $this->element('auth/passport', [
    'name' => $user->name,
    'className' => '—',
    'emblem' => AuthIcons::KEY,
    'stamps' => [
        ['label' => __('NEW MAP'), 'color' => '#E2B57A', 'rot' => 6],
    ],
    'note' => __('Choose a new secret word. Your campaigns, characters and worlds stay where they are.'),
]));

$this->Form->setTemplates([
    'inputContainer' => '<div class="auth-field">{{content}}</div>',
    'inputContainerError' => '<div class="auth-field has-error">{{content}}{{error}}</div>',
    'error' => '<div class="error-message">{{content}}</div>',
]);
?>
<div class="auth-intro">
    <h2><?= __('Choose a new password') ?></h2>
    <p><?= __('Use at least {0} characters.', UsersTable::PASSWORD_MIN_LENGTH) ?></p>
</div>

<?= $this->Form->create($user, ['url' => ['_name' => 'resetPassword', 'lang' => $lang, 'token' => $token], 'class' => 'auth-fields']) ?>
    <?= $this->Form->control('password', [
        'label' => __('New secret word'),
        'type' => 'password',
        'class' => 'field',
        'required' => true,
        'autocomplete' => 'new-password',
        'placeholder' => '••••••••',
        'value' => '',
    ]) ?>
    <?= $this->Form->control('password_confirm', [
        'label' => __('Repeat the secret word'),
        'type' => 'password',
        'class' => 'field',
        'required' => true,
        'autocomplete' => 'new-password',
        'placeholder' => '••••••••',
        'value' => '',
    ]) ?>

    <button type="submit" class="btn-red auth-submit">
        <?= __('Save my new map') ?>
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"></path></svg>
    </button>
<?= $this->Form->end() ?>
