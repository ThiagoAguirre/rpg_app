<?php
/**
 * Forgot password: "Lost your map?".
 *
 * @var \App\View\AppView $this
 * @var string $lang
 */
use App\View\AuthIcons;

$this->assign('title', __('Reset password'));
$this->assign('kicker', __('Every road can be found again'));
$this->assign('heading', __('Lost your map?'));
$this->assign('passport', $this->element('auth/passport', [
    'name' => __('Lost traveler'),
    'className' => '—',
    'emblem' => AuthIcons::COMPASS,
    'stamps' => [
        ['label' => __('LOST MAP'), 'color' => '#F0937A', 'rot' => -8],
    ],
    'note' => __('Tell us your email and a messenger will bring you a new path.'),
]));
?>
<div class="auth-intro">
    <h2><?= __('Reset password') ?></h2>
    <p><?= __('Enter the email of your passport and we will send you a link to choose a new secret word.') ?></p>
</div>

<?= $this->Form->create(null, ['url' => ['_name' => 'forgotPassword', 'lang' => $lang], 'class' => 'auth-fields']) ?>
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

    <button type="submit" class="btn-red auth-submit">
        <?= __('Send me a new map') ?>
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"></path></svg>
    </button>
<?= $this->Form->end() ?>

<a class="auth-link-back" href="<?= $this->Url->build(['_name' => 'login', 'lang' => $lang]) ?>"><?= __('Back to sign in') ?></a>
