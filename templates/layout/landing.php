<?php
/**
 * Landing page layout (full-screen hero).
 *
 * @var \App\View\AppView $this
 * @var string $lang
 */
?>
<!DOCTYPE html>
<html lang="<?= h($lang) ?>">
<head>
    <?= $this->element('head') ?>
</head>
<body>
    <div class="md-page hero-bg">
        <div class="hero-overlay" aria-hidden="true"></div>
        <?= $this->element('header') ?>
        <div class="md-flash"><?= $this->Flash->render() ?></div>
        <?= $this->fetch('content') ?>
    </div>
</body>
</html>
