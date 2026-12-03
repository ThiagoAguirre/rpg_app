<?php
/**
 * Login / register / password pages: the "Traveler's passport" pop-up
 * opened on top of the landing page (background and image unchanged).
 *
 * Templates set:
 * - $this->assign('kicker', ...)   small line above the title
 * - $this->assign('heading', ...)  pop-up title
 * - $this->assign('passport', ...) left panel (element "auth/passport")
 * - content                         right panel (the form)
 *
 * @var \App\View\AppView $this
 * @var string $lang
 */
$lang ??= 'en';
$closeUrl = $this->Url->build(['_name' => 'landing', 'lang' => $lang]);
?>
<!DOCTYPE html>
<html lang="<?= h($lang) ?>">
<head>
    <?= $this->element('head') ?>
</head>
<body class="has-modal">
    <!-- Landing page behind the pop-up (not interactive while it is open) -->
    <div class="md-page hero-bg" inert aria-hidden="true">
        <div class="hero-overlay" aria-hidden="true"></div>
        <?= $this->element('header') ?>
        <?= $this->element('landing_hero') ?>
    </div>

    <div class="auth-modal">
        <a class="auth-modal__backdrop" href="<?= $closeUrl ?>" tabindex="-1" aria-hidden="true"></a>

        <div class="auth-dialog" role="dialog" aria-modal="true" aria-labelledby="auth-heading">
            <div class="auth-title">
                <div class="auth-kicker"><?= $this->fetch('kicker') ?></div>
                <h1 id="auth-heading"><?= $this->fetch('heading') ?></h1>
            </div>

            <div class="md-flash auth-flash"><?= $this->Flash->render() ?></div>

            <div class="auth-card">
                <a class="auth-close" href="<?= $closeUrl ?>" data-auth-close aria-label="<?= __('Close') ?>" title="<?= __('Close') ?>">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" aria-hidden="true"><path d="M6 6l12 12M18 6 6 18"></path></svg>
                </a>
                <?= $this->fetch('passport') ?>
                <section class="auth-form">
                    <?= $this->fetch('content') ?>
                </section>
            </div>
        </div>
    </div>

    <script>
    // Esc closes the pop-up (back to the landing page).
    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') {
            window.location.href = document.querySelector('[data-auth-close]').href;
        }
    });
    </script>
    <?= $this->fetch('scriptBottom') ?>
</body>
</html>
