<?php
/**
 * "Estúdio": logged in home.
 *
 * Interface from the Estúdio mockup. Stories, entries and the timeline are
 * kept in the browser (localStorage) by webroot/js/studio.js until they get
 * their own database tables.
 *
 * @var \App\View\AppView $this
 * @var string $lang
 * @var array<string, string> $languages
 * @var array<string, string> $switchUrls
 * @var \App\Model\Entity\User $currentUser
 */
$this->assign('title', __('Studio'));

$icons = [
    'home' => '<path d="M3 11l9-7 9 7"></path><path d="M5 10v10h5v-6h4v6h5V10"></path>',
    'book' => '<path d="M2 5h7a3 3 0 0 1 3 3v12a2 2 0 0 0-2-2H2z"></path><path d="M22 5h-7a3 3 0 0 0-3 3v12a2 2 0 0 1 2-2h8z"></path>',
    'compass' => '<circle cx="12" cy="12" r="9"></circle><path d="M15.5 8.5l-2 5-5 2 2-5z"></path>',
    'hourglass' => '<path d="M6 3h12M6 21h12"></path><path d="M7 3v2c0 3 5 5 5 7s-5 4-5 7v2M17 3v2c0 3-5 5-5 7s5 4 5 7v2"></path>',
    'people' => '<circle cx="9" cy="8" r="3.5"></circle><path d="M2.5 20a6.5 6.5 0 0 1 13 0"></path><circle cx="17" cy="9" r="2.5"></circle><path d="M16 14a5 5 0 0 1 5.5 5"></path>',
    'box' => '<path d="M12 2.5 21 7v10l-9 4.5L3 17V7z"></path><path d="M3 7l9 4.5L21 7M12 11.5V21.5"></path>',
    'wand' => '<path d="M20 3C12 4 7 9 5 17l-1 4"></path><path d="M20 3c0 7-4 12-11 13M9 9h5"></path>',
    'image' => '<rect x="3" y="4" width="18" height="16" rx="2"></rect><circle cx="9" cy="10" r="2"></circle><path d="M21 17l-5-5-9 8"></path>',
    'sun' => '<circle cx="12" cy="12" r="3"></circle><path d="M12 2v3M12 19v3M2 12h3M19 12h3M4.9 4.9L7 7M17 17l2.1 2.1M4.9 19.1L7 17M17 7l2.1-2.1"></path>',
    'sword' => '<path d="M14.5 3H21v6.5L10 20.5 3.5 14z"></path><path d="M5 19l-2 2M7 13l4 4"></path>',
    'flame' => '<path d="M12 3c1 4 6 6 6 11a6 6 0 0 1-12 0c0-3 2-4 2-6 2 1 3 3 3 3s1-4 1-8z"></path>',
    'paw' => '<circle cx="6.5" cy="11" r="2"></circle><circle cx="17.5" cy="11" r="2"></circle><circle cx="10" cy="6" r="2"></circle><circle cx="14" cy="6" r="2"></circle><path d="M8 18c0-3 2-5 4-5s4 2 4 5c0 2-2 3-4 2-2 1-4 0-4-2z"></path>',
    'grimoire' => '<path d="M5 4h12a2 2 0 0 1 2 2v14H7a2 2 0 0 1-2-2z"></path><path d="M5 18a2 2 0 0 1 2-2h12"></path><path d="M12 7.5l1 2 2.2.3-1.6 1.5.4 2.2-2-1-2 1 .4-2.2-1.6-1.5 2.2-.3z"></path>',
    'shield' => '<path d="M12 3l8 3v6c0 5-4 8-8 9-4-1-8-4-8-9V6z"></path>',
    'globe' => '<circle cx="12" cy="12" r="9"></circle><path d="M3 12h18M12 3c3 3 3 15 0 18M12 3c-3 3-3 15 0 18"></path>',
];
$icon = fn(string $name, int $size = 24, float $stroke = 1.8): string => sprintf(
    '<svg width="%1$d" height="%1$d" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="%2$s" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">%3$s</svg>',
    $size,
    $stroke,
    $icons[$name],
);

// Orbit categories: key => [name, description, placeholder, icon, left, top]
$categories = [
    'historia' => [__('Stories'), __('Arcs, chapters and plot.'), __('New arc or chapter…'), 'book', 67, 67],
    'personagens' => [__('Characters'), __('Heroes, villains and sidekicks.'), __('Character name…'), 'people', 225, 2],
    'itens' => [__('Items'), __('Weapons, relics and objects.'), __('Item name…'), 'sword', 383, 67],
    'magias' => [__('Spells'), __('Spells, powers and magic systems.'), __('Spell name…'), 'flame', 448, 225],
    'criaturas' => [__('Creatures'), __('Beasts, monsters and races.'), __('Creature name…'), 'paw', 383, 383],
    'grimorio' => [__('Grimoire'), __('Rules, rituals and hidden knowledge.'), __('New grimoire entry…'), 'grimoire', 225, 448],
    'armaduras' => [__('Armor'), __('Protection, shields and outfits.'), __('Armor name…'), 'shield', 67, 383],
    'universo' => [__('Universe'), __('Realms, places and geography.'), __('New place or realm…'), 'globe', 2, 225],
];

$tabs = [
    'estudio' => [__('Studio'), 'home'],
    'biblioteca' => [__('Library'), 'book'],
    'explorar' => [__('Explore'), 'compass'],
    'cronologia' => [__('Timeline'), 'hourglass'],
];

$initial = mb_strtoupper(mb_substr(trim((string)$currentUser->name) ?: '?', 0, 1));

// Everything the script needs, already translated.
$config = [
    'storageKey' => 'maniadice.studio.' . $currentUser->id,
    'locale' => str_replace('_', '-', \Cake\I18n\I18n::getLocale()),
    'categories' => array_map(fn(array $c): array => ['name' => $c[0], 'desc' => $c[1], 'placeholder' => $c[2]], $categories),
    'statuses' => [
        'draft' => __('Draft'),
        'editing' => __('Editing'),
        'progress' => __('In progress'),
    ],
    't' => [
        'record' => __('{0} record'),
        'records' => __('{0} records'),
        'chapter' => __('{0} chapter'),
        'chapters' => __('{0} chapters'),
        'remove' => __('Remove'),
        'added' => __('{0}: “{1}” added'),
        'storyCreated' => __('Story “{0}” created'),
        'welcome' => __('Welcome to ManiaDiceRpg, {0}! Start by creating your first story.', $currentUser->name),
    ],
];
?>
<div class="st-page">
    <?= $this->Html->image('studio/decor-right.png', ['class' => 'st-decor-r', 'alt' => '']) ?>
    <?= $this->Html->image('studio/decor-left.png', ['class' => 'st-decor-l', 'alt' => '']) ?>

    <header class="st-header">
        <a class="st-brand" href="<?= $this->Url->build(['_name' => 'home', 'lang' => $lang]) ?>" data-tab-link="estudio">
            <svg width="38" height="38" viewBox="0 0 32 32" fill="none" stroke="#2A1A12" stroke-width="1.8" stroke-linejoin="round" aria-hidden="true"><path d="M16 2.5 28 9.5v13L16 29.5 4 22.5v-13z"></path><path d="M16 2.5 9.5 20h13z"></path><path d="M4 9.5 9.5 20 4 22.5M28 9.5 22.5 20l5.5 2.5M9.5 20 16 29.5 22.5 20"></path><circle cx="16" cy="14.5" r="1.8" fill="#D2432F" stroke="none"></circle></svg>
            <span class="st-brand__name">ManiaDice</span>
            <span class="st-brand__tag">RPG</span>
        </a>

        <nav class="st-tabs" aria-label="<?= __('Main') ?>">
            <?php foreach ($tabs as $key => [$label, $tabIcon]) : ?>
                <button type="button" class="st-tab<?= $key === 'estudio' ? ' on' : '' ?>" data-tab="<?= $key ?>"><?= $icon($tabIcon, 22) ?><span><?= h($label) ?></span></button>
            <?php endforeach; ?>
        </nav>

        <div class="st-actions">
            <div class="st-pop">
                <button type="button" class="st-icon-btn" aria-label="<?= __('Notifications') ?>" aria-expanded="false" data-toggle="notif-menu">
                    <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M6 16V11a6 6 0 0 1 12 0v5l2 2H4z"></path><path d="M10 21h4"></path></svg>
                    <span class="st-unread" data-unread hidden></span>
                </button>
                <div class="st-menu" id="notif-menu" hidden>
                    <div class="st-menu__head">
                        <strong><?= __('Notifications') ?></strong>
                        <button type="button" class="st-menu__link" data-action="mark-read"><?= __('Mark as read') ?></button>
                    </div>
                    <div data-notifs></div>
                </div>
            </div>

            <div class="st-pop">
                <button type="button" class="st-user-btn" aria-label="<?= __('Account menu') ?>" aria-expanded="false" data-toggle="user-menu">
                    <?php if (!empty($currentUser->avatar_url)) : ?>
                        <img class="st-avatar" src="<?= h($currentUser->avatar_url) ?>" alt="" referrerpolicy="no-referrer">
                    <?php else : ?>
                        <span class="st-avatar" aria-hidden="true"><?= h($initial) ?></span>
                    <?php endif; ?>
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M6 9l6 6 6-6"></path></svg>
                </button>
                <div class="st-menu st-menu--user" id="user-menu" hidden>
                    <div class="st-menu__who"><b><?= h($currentUser->name) ?></b><?= h($currentUser->email) ?></div>
                    <button type="button" class="st-menu-item" data-tab="biblioteca"><?= __('My stories') ?></button>
                    <button type="button" class="st-menu-item" data-tab="cronologia"><?= __('Activity') ?></button>
                    <button type="button" class="st-menu-item" data-action="open-modal"><?= __('New story') ?></button>
                    <div class="st-menu-sep"></div>
                    <div class="st-menu-label"><?= __('Language') ?></div>
                    <?php foreach ($languages as $code => $label) : ?>
                        <a class="st-menu-item<?= $code === $lang ? ' is-current' : '' ?>" hreflang="<?= h($code) ?>"
                           <?= $code === $lang ? 'aria-current="true"' : '' ?>
                           href="<?= h($this->Url->build($switchUrls[$code] ?? '/' . $code)) ?>"><?= h($label) ?><span><?= h(strtoupper($code)) ?></span></a>
                    <?php endforeach; ?>
                    <div class="st-menu-sep"></div>
                    <?= $this->Form->postLink(
                        __('Log out'),
                        ['_name' => 'logout', 'lang' => $lang],
                        ['class' => 'st-menu-item st-menu-item--danger'],
                    ) ?>
                </div>
            </div>
        </div>
    </header>

    <div class="st-flash md-flash"><?= $this->Flash->render() ?></div>

    <div class="st-layout">
        <aside class="st-side" aria-label="<?= __('Shortcuts') ?>">
            <div class="st-side-inner">
                <svg class="st-side-banner" width="96" height="150" viewBox="0 0 96 150" aria-hidden="true">
                    <rect x="6" y="6" width="84" height="5" rx="2.5" fill="#8C6A44"></rect>
                    <circle cx="8" cy="8.5" r="4.5" fill="#C9A063"></circle><circle cx="88" cy="8.5" r="4.5" fill="#C9A063"></circle>
                    <path d="M18 11h60v118l-30-16-30 16z" fill="#7A2216" stroke="#C9A063" stroke-width="1.5"></path>
                    <path d="M24 15h48v104l-24-12.5L24 119z" fill="none" stroke="rgba(233,196,138,.35)" stroke-width="1"></path>
                    <g transform="translate(30 38)" fill="none" stroke="#E9C48A" stroke-width="1.8" stroke-linejoin="round"><path d="M18 1.5 33 10v17L18 35.5 3 27V10z"></path><path d="M18 1.5 10 23h16z"></path><path d="M3 10l7 13-7 4M33 10l-7 13 7 4M10 23l8 12.5L26 23"></path></g>
                </svg>
                <button type="button" class="st-side-btn on" aria-label="<?= __('New story') ?>" data-action="open-modal"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" aria-hidden="true"><path d="M12 5v14M5 12h14"></path></svg></button>
                <button type="button" class="st-side-btn" aria-label="<?= h($categories['historia'][0]) ?>" data-cat="historia"><?= $icon('book') ?></button>
                <button type="button" class="st-side-btn" aria-label="<?= h($categories['personagens'][0]) ?>" data-cat="personagens"><?= $icon('people') ?></button>
                <button type="button" class="st-side-btn" aria-label="<?= h($categories['itens'][0]) ?>" data-cat="itens"><?= $icon('box') ?></button>
                <button type="button" class="st-side-btn" aria-label="<?= h($categories['magias'][0]) ?>" data-cat="magias"><?= $icon('wand') ?></button>
                <button type="button" class="st-side-btn" aria-label="<?= __('Explore') ?>" data-tab="explorar"><?= $icon('image') ?></button>
                <button type="button" class="st-side-btn" aria-label="<?= __('Timeline') ?>" data-tab="cronologia"><?= $icon('sun') ?></button>
            </div>
        </aside>

        <main class="st-content">
            <!-- Estúdio -->
            <div data-panel="estudio">
                <section class="st-hero" aria-label="<?= __('Studio') ?>">
                    <div class="st-intro">
                        <h1 class="st-title"><?= __('Your Worlds,') ?><br><span><?= __('Your Stories') ?></span></h1>
                        <p class="st-lead"><?= __('Create, organize and expand your universes in one place.') ?></p>
                        <svg width="380" height="16" viewBox="0 0 380 16" aria-hidden="true" style="max-width: 100%"><path d="M0 8h170M210 8h170" stroke="#B08850" stroke-width="1.5"></path><path d="M190 1l8 7-8 7-8-7z" fill="#B08850"></path><circle cx="190" cy="8" r="2.2" fill="#F4E9D5"></circle><circle cx="174" cy="8" r="2" fill="#B08850"></circle><circle cx="206" cy="8" r="2" fill="#B08850"></circle></svg>
                        <div><button type="button" class="st-btn-primary" data-action="open-modal"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" aria-hidden="true"><path d="M12 5v14M5 12h14"></path></svg><?= __('New Story') ?></button></div>

                        <div class="st-parch st-cat" aria-live="polite">
                            <div class="st-cat__head">
                                <div class="st-cat__title">
                                    <svg width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="#2A1A12" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><?= $icons['wand'] ?></svg>
                                    <h2 data-cat-name><?= h($categories['historia'][0]) ?></h2>
                                </div>
                                <span class="st-cat__count" data-cat-count></span>
                            </div>
                            <p class="st-cat__desc" data-cat-desc><?= h($categories['historia'][1]) ?></p>
                            <p class="st-cat__empty" data-cat-empty><?= __('Nothing here yet. Add the first one.') ?></p>
                            <ul class="st-cat__list" data-cat-list></ul>
                            <form class="st-cat__form" data-cat-form>
                                <label class="st-sr" for="new-item"><?= __('Add entry') ?></label>
                                <input id="new-item" class="st-field" autocomplete="off" maxlength="120" placeholder="<?= h($categories['historia'][2]) ?>">
                                <button type="submit" class="st-add" aria-label="<?= __('Add') ?>"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"></path></svg></button>
                            </form>
                        </div>
                    </div>

                    <div class="st-orbit">
                        <div class="st-orbit__ring"></div>
                        <svg class="st-orbit__lines" width="560" height="560" viewBox="0 0 560 560" aria-hidden="true">
                            <circle cx="280" cy="280" r="186" fill="none" stroke="rgba(244,233,213,.35)" stroke-width="1" stroke-dasharray="2 6"></circle>
                            <circle cx="280" cy="280" r="204" fill="none" stroke="rgba(244,233,213,.25)" stroke-width="1"></circle>
                            <g stroke="rgba(244,233,213,.3)" stroke-width="1"><path d="M280 76v32M280 452v32M76 280h32M452 280h32M136 136l22 22M402 402l22 22M424 136l-22 22M158 402l-22 22"></path></g>
                            <g fill="#C9A063"><path d="M280 140l7 10-7 10-7-10z"></path><path d="M280 400l7 10-7 10-7-10z"></path><path d="M140 280l10-7 10 7-10 7z"></path><path d="M400 280l10-7 10 7-10 7z"></path></g>
                        </svg>
                        <div class="st-orbit__center">
                            <?= $this->Html->image('studio/castle.png', ['alt' => __('Castle on a cliff at sunset')]) ?>
                        </div>
                        <?php foreach ($categories as $key => [$name, , , $catIcon, $left, $top]) : ?>
                            <button type="button" class="st-node<?= $key === 'historia' ? ' on' : '' ?>" data-cat="<?= $key ?>" aria-pressed="<?= $key === 'historia' ? 'true' : 'false' ?>" style="left: <?= $left ?>px; top: <?= $top ?>px"><?= $icon($catIcon, 30) ?><?= h($name) ?></button>
                        <?php endforeach; ?>
                    </div>
                    <div></div>
                </section>

                <section class="st-stories" aria-label="<?= __('Your Stories') ?>">
                    <div class="st-section-head">
                        <svg width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="#2A1A12" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><?= $icons['book'] ?></svg>
                        <h2><?= __('Your Stories') ?></h2>
                        <div class="st-section-rule"><span></span><svg width="14" height="14" viewBox="0 0 14 14" aria-hidden="true"><path d="M7 1l6 6-6 6-6-6z" fill="#B08850"></path></svg></div>
                    </div>
                    <div class="st-stories__row">
                        <div class="st-stories__grid">
                            <div data-stories style="display: contents"></div>
                            <button type="button" class="st-new-card" data-action="open-modal"><svg width="44" height="44" viewBox="0 0 24 24" fill="none" stroke="#8A2318" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="M12 4v16M4 12h16"></path></svg><?= __('New Project') ?></button>
                        </div>
                        <div class="st-arrows">
                            <button type="button" class="st-arrow" aria-label="<?= __('Previous') ?>" data-action="prev"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M15 6l-6 6 6 6"></path></svg></button>
                            <button type="button" class="st-arrow" aria-label="<?= __('Next') ?>" data-action="next"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 6l6 6-6 6"></path></svg></button>
                        </div>
                    </div>
                </section>
            </div>

            <!-- Biblioteca -->
            <section class="st-panel" data-panel="biblioteca" aria-label="<?= __('Library') ?>" hidden>
                <div class="st-panel__bar">
                    <h1><?= __('Library') ?></h1>
                    <div class="st-panel__tools">
                        <label class="st-sr" for="search"><?= __('Search stories') ?></label>
                        <input id="search" class="st-field" style="width: 280px" placeholder="<?= __('Search by title…') ?>" data-search>
                        <button type="button" class="st-btn-primary st-btn-primary--sm" data-action="open-modal"><?= __('New Story') ?></button>
                    </div>
                </div>
                <p class="st-muted" data-no-results hidden><?= __('No stories found.') ?></p>
                <div class="st-grid-lib" data-library></div>
            </section>

            <!-- Explorar -->
            <section class="st-panel" data-panel="explorar" aria-label="<?= __('Explore') ?>" hidden>
                <h1><?= __('Explore your world') ?></h1>
                <div class="st-grid-tiles" data-tiles></div>
            </section>

            <!-- Cronologia -->
            <section class="st-panel" data-panel="cronologia" aria-label="<?= __('Timeline') ?>" hidden>
                <h1><?= __('Timeline') ?></h1>
                <p class="st-muted" data-no-log><?= __('Your actions show up here: new stories, characters, items and more.') ?></p>
                <ol class="st-timeline" data-log></ol>
            </section>
        </main>
    </div>
</div>

<!-- Nova história -->
<div class="st-modal" data-modal hidden>
    <button type="button" class="st-modal__backdrop" aria-label="<?= __('Close') ?>" data-action="close-modal"></button>
    <form class="st-modal__box" role="dialog" aria-modal="true" aria-labelledby="modal-title" data-story-form novalidate>
        <h2 id="modal-title"><?= __('New Story') ?></h2>
        <div class="st-form-field">
            <label for="f-title"><?= __('Title') ?></label>
            <input id="f-title" class="st-field" name="title" maxlength="120" placeholder="<?= __('E.g.: The Vermilion Chronicles') ?>">
            <span class="st-form-error" data-form-error hidden><?= __('Give your story a title.') ?></span>
        </div>
        <div class="st-form-row">
            <div class="st-form-field">
                <label for="f-status"><?= __('Status') ?></label>
                <select id="f-status" class="st-field" name="status">
                    <option value="draft"><?= __('Draft') ?></option>
                    <option value="editing"><?= __('Editing') ?></option>
                    <option value="progress"><?= __('In progress') ?></option>
                </select>
            </div>
            <div class="st-form-field">
                <label for="f-ch"><?= __('Chapters') ?></label>
                <input id="f-ch" class="st-field" name="chapters" type="number" min="0" max="9999" value="0">
            </div>
        </div>
        <div class="st-modal__actions">
            <button type="button" class="st-btn-ghost" data-action="close-modal"><?= __('Cancel') ?></button>
            <button type="submit" class="st-btn-primary st-btn-primary--sm"><?= __('Create') ?></button>
        </div>
    </form>
</div>

<script type="application/json" id="studio-config"><?= json_encode($config, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE) ?></script>
<?= $this->Html->script('studio', ['block' => true]) ?>
