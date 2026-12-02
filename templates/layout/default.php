<?php
/**
 * Default layout for auth pages and the logged in area.
 *
 * @var \App\View\AppView $this
 * @var string $lang
 */
$lang ??= 'en';
?>
<!DOCTYPE html>
<html lang="<?= h($lang) ?>">
<head>
    <?= $this->element('head') ?>
</head>
<body>
    <div class="md-page hero-bg">
        <div class="hero-overlay hero-overlay--full" aria-hidden="true"></div>
        <?= $this->element('header') ?>
        <main class="md-main">
            <div class="md-flash"><?= $this->Flash->render() ?></div>
            <?= $this->fetch('content') ?>
        </main>
    </div>
</body>
</html>
