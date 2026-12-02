<?php
/**
 * Shared <head> content.
 *
 * @var \App\View\AppView $this
 * @var string $lang
 * @var array<string, string> $switchUrls
 */
?>
<?= $this->Html->charset() ?>
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>ManiaDiceRpg<?= $this->fetch('title') ? ' — ' . h($this->fetch('title')) : '' ?></title>
<?= $this->Html->meta('icon') ?>
<?php foreach ($switchUrls ?? [] as $code => $url) : ?>
    <link rel="alternate" hreflang="<?= h($code) ?>" href="<?= h($this->Url->build($url, ['fullBase' => true])) ?>">
<?php endforeach; ?>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,500;0,9..144,600;1,9..144,500&amp;family=Manrope:wght@400;500;600;700&amp;display=swap">
<?= $this->Html->css('maniadice') ?>
<?= $this->fetch('meta') ?>
<?= $this->fetch('css') ?>
<?= $this->fetch('script') ?>
