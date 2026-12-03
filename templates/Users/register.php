<?php
/**
 * Register: "New traveler".
 *
 * @var \App\View\AppView $this
 * @var string $lang
 * @var \App\Model\Entity\User $user
 * @var array<string, string> $providers
 */
use App\Model\Table\UsersTable;
use App\View\AuthIcons;

$classes = [
    'wanderer' => [__('Wanderer'), __('Explores worlds')],
    'scholar' => [__('Lorekeeper'), __('Writes the lore')],
    'master' => [__('Game Master'), __('Runs campaigns')],
];
$selected = in_array($user->traveler_class, UsersTable::TRAVELER_CLASSES, true) ? $user->traveler_class : 'wanderer';
$email = $user->email ?? (string)$this->request->getQuery('email');
$nameless = __('Nameless one');

$this->assign('title', __('Create an account'));
$this->assign('kicker', __('Every journey begins with a name'));
$this->assign('heading', __('Begin your legend'));
$this->assign('passport', $this->element('auth/passport', [
    'name' => $user->name ?: $nameless,
    'className' => $classes[$selected][0],
    'emblem' => AuthIcons::CLASSES[$selected],
    'stamps' => [
        ['label' => __('NEW BLOOD'), 'color' => '#E2B57A', 'rot' => -8],
        ['label' => __('FIRST STEP'), 'color' => '#EFE3D3', 'rot' => 6],
    ],
    'note' => __('Your passport fills with stamps as you create campaigns, characters and worlds.'),
]));

$this->Form->setTemplates([
    'inputContainer' => '<div class="auth-field">{{content}}</div>',
    'inputContainerError' => '<div class="auth-field has-error">{{content}}{{error}}</div>',
    'error' => '<div class="error-message">{{content}}</div>',
]);
?>
<?= $this->element('auth/tabs', ['active' => 'register']) ?>

<?= $this->Form->create($user, ['url' => ['_name' => 'register', 'lang' => $lang], 'class' => 'auth-fields']) ?>
    <fieldset class="auth-classes">
        <legend><?= __('Choose your path') ?></legend>
        <div class="auth-classes__grid">
            <?php foreach ($classes as $id => [$className, $desc]) : ?>
                <label class="class-option">
                    <input type="radio" name="traveler_class" value="<?= h($id) ?>"
                           data-class-name="<?= h($className) ?>"
                           data-class-icon="<?= h(AuthIcons::CLASSES[$id]) ?>"
                           <?= $id === $selected ? 'checked' : '' ?>>
                    <span class="class-option__box">
                        <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round" aria-hidden="true"><path d="<?= h(AuthIcons::CLASSES[$id]) ?>"></path></svg>
                        <span class="class-option__name"><?= h($className) ?></span>
                        <span class="class-option__desc"><?= h($desc) ?></span>
                    </span>
                </label>
            <?php endforeach; ?>
        </div>
        <?= $this->Form->error('traveler_class') ?>
    </fieldset>

    <?= $this->Form->control('name', [
        'label' => __('Traveler name'),
        'class' => 'field',
        'required' => true,
        'autocomplete' => 'nickname',
        'placeholder' => __('How shall the bards call you?'),
        'data-passport-input' => 'name',
    ]) ?>
    <?= $this->Form->control('email', [
        'label' => __('Email'),
        'type' => 'email',
        'class' => 'field',
        'required' => true,
        'autocomplete' => 'email',
        'placeholder' => __('you@realm.com'),
        'value' => $email,
    ]) ?>
    <?= $this->Form->control('password', [
        'label' => __('Secret word'),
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
        <?= __('Stamp my passport') ?>
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"></path></svg>
    </button>
<?= $this->Form->end() ?>

<?= $this->element('social_buttons') ?>

<?php $this->start('scriptBottom'); ?>
<script>
// Live preview: the passport shows the typed name and the chosen path.
(function () {
    var nameless = <?= json_encode($nameless) ?>;
    var nameOut = document.querySelector('[data-passport-name]');
    var classOut = document.querySelector('[data-passport-class]');
    var emblem = document.querySelector('[data-passport-emblem]');
    var nameIn = document.querySelector('[data-passport-input="name"]');
    if (nameIn && nameOut) {
        nameIn.addEventListener('input', function () {
            nameOut.textContent = nameIn.value.trim() || nameless;
        });
    }
    document.querySelectorAll('input[name="traveler_class"]').forEach(function (radio) {
        radio.addEventListener('change', function () {
            if (classOut) { classOut.textContent = radio.dataset.className; }
            if (emblem) { emblem.setAttribute('d', radio.dataset.classIcon); }
        });
    });
})();
</script>
<?php $this->end(); ?>
