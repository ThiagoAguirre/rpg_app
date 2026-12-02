<?php
/**
 * Landing page.
 *
 * @var \App\View\AppView $this
 * @var string $lang
 */
$this->assign('title', __('Tabletop RPG, online'));
?>
<main id="top" class="md-hero">
    <div class="md-hero__content">
        <div class="md-kicker"><?= __('Tabletop RPG, online') ?></div>
        <h1 class="md-title"><?= __('Your story') ?><br><?= __('starts') ?> <em><?= __('here.') ?></em></h1>
        <p class="md-sub"><?= __('Build your character, gather your party and roll the dice. A simple place to play RPG with the people you like.') ?></p>

        <form class="pill" method="get" action="<?= $this->Url->build(['_name' => 'register', 'lang' => $lang]) ?>">
            <label for="email-hero" class="visually-hidden"><?= __('Your email') ?></label>
            <input class="email" id="email-hero" name="email" type="email" autocomplete="email" placeholder="<?= __('Enter your email') ?>">
            <button class="btn-red" type="submit">
                <?= __('Get started') ?>
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#FFFFFF" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"></path></svg>
            </button>
        </form>
    </div>
</main>
