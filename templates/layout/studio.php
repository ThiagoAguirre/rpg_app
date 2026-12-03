<?php
/**
 * Logged in area ("Estúdio").
 *
 * @var \App\View\AppView $this
 * @var string $lang
 */
$lang ??= 'en';
?>
<!DOCTYPE html>
<html lang="<?= h($lang) ?>">
<head>
    <?= $this->Html->charset() ?>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>ManiaDiceRpg<?= $this->fetch('title') ? ' — ' . h($this->fetch('title')) : '' ?></title>
    <?= $this->Html->meta('icon') ?>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,500;0,9..144,600;0,9..144,700;1,9..144,600;1,9..144,700&amp;family=Manrope:wght@400;500;600;700&amp;display=swap">
    <?= $this->Html->css(['maniadice', 'studio']) ?>
    <?= $this->fetch('css') ?>
</head>
<body class="studio">
    <?= $this->fetch('content') ?>
    <?= $this->fetch('script') ?>
</body>
</html>
