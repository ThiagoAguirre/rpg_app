<?php
/**
 * Login: "Continue journey".
 *
 * @var \App\View\AppView $this
 * @var string $lang
 * @var array<string, string> $providers
 */
use App\View\AuthIcons;

$this->assign('title', __('Sign in'));
$this->assign('kicker', __('Every journey begins with a name'));
$this->assign('heading', __('Welcome back, traveler'));
$this->assign('passport', $this->element('auth/passport', [
    'name' => __('Welcome home'),
    'className' => '—',
    'emblem' => AuthIcons::PIN,
    'stamps' => [
        ['label' => 'EMBERFALL', 'color' => '#E2B57A', 'rot' => -10],
        ['label' => 'NORTH PASS', 'color' => '#EFE3D3', 'rot' => 7],
        ['label' => 'SALT COAST', 'color' => '#F0937A', 'rot' => -3],
    ],
    'note' => __('Your campaigns, characters and worlds are waiting where you left them.'),
]));
?>
<?= $this->element('auth/tabs', ['active' => 'login']) ?>

<?= $this->Form->create(null, [
    'url' => ['_name' => 'login', 'lang' => $lang, '?' => $this->request->getQueryParams()],
    'class' => 'auth-fields',
]) ?>
    <label class="auth-field">
        <?= __('Email') ?>
        <?= $this->Form->email('email', [
            'class' => 'field',
            'required' => true,
            'autocomplete' => 'email',
            'autofocus' => true,
            'placeholder' => __('you@realm.com'),
        ]) ?>
    </label>
    <label class="auth-field">
        <?= __('Secret word') ?>
        <?= $this->Form->password('password', [
            'class' => 'field',
            'required' => true,
            'autocomplete' => 'current-password',
            'placeholder' => '••••••••',
        ]) ?>
    </label>

    <a class="auth-reset" href="<?= $this->Url->build(['_name' => 'forgotPassword', 'lang' => $lang]) ?>"><?= __('Lost your map? Reset password') ?></a>

    <button type="submit" class="btn-red auth-submit">
        <?= __('Resume the journey') ?>
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"></path></svg>
    </button>
<?= $this->Form->end() ?>

<?= $this->element('social_buttons') ?>
