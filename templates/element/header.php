<?php
/**
 * Site header: brand, navigation, language switcher and account button.
 *
 * @var \App\View\AppView $this
 * @var string $lang
 * @var \App\Model\Entity\User|null $currentUser
 */
$landing = $this->Url->build(['_name' => 'landing', 'lang' => $lang]);
?>
<header class="md-header">
    <?= $this->element('brand') ?>
    <nav class="md-nav" aria-label="Main">
        <a class="nav-link" href="<?= $landing ?>#about"><?= __('About') ?></a>
        <a class="nav-link" href="<?= $landing ?>#community"><?= __('Community') ?></a>
        <a class="nav-link" href="<?= $landing ?>#blog">Blog</a>
        <?= $this->element('language_switcher') ?>
        <?php if (!empty($currentUser)) : ?>
            <a class="nav-link" href="<?= $this->Url->build(['_name' => 'home', 'lang' => $lang]) ?>"><?= h($currentUser->name) ?></a>
            <?= $this->Form->postLink(
                __('Log out'),
                ['_name' => 'logout', 'lang' => $lang],
                ['class' => 'btn-line'],
            ) ?>
        <?php else : ?>
            <a class="btn-line" href="<?= $this->Url->build(['_name' => 'login', 'lang' => $lang]) ?>"><?= __('Sign in') ?></a>
        <?php endif; ?>
    </nav>
</header>
