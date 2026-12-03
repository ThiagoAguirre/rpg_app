<?php
/**
 * Left panel of the auth pages: the traveler's passport.
 *
 * @var \App\View\AppView $this
 * @var string $name       Traveler name shown in italic
 * @var string $className  Value after "Class:"
 * @var string $emblem     SVG path drawn in the photo frame
 * @var array<array{label: string, color: string, rot: int}> $stamps
 * @var string $note       Text at the bottom
 */
?>
<aside class="passport" aria-label="<?= __('Traveler’s passport') ?>">
    <div class="passport__top">
        <div class="passport__row">
            <span class="passport__label"><?= __('TRAVELER’S PASSPORT') ?></span>
            <span class="passport__brand">ManiaDice</span>
        </div>
        <div class="passport__id">
            <div class="passport__photo">
                <svg width="60" height="60" viewBox="0 0 24 24" fill="none" stroke="#2A1A12" stroke-width="1.5" stroke-linejoin="round" aria-hidden="true"><path data-passport-emblem d="<?= h($emblem) ?>"></path></svg>
            </div>
            <div class="passport__info">
                <div class="passport__name" data-passport-name><?= h($name) ?></div>
                <div class="passport__meta"><?= __('Class') ?>: <b data-passport-class><?= h($className) ?></b></div>
                <div class="passport__meta"><?= __('Origin') ?>: <?= __('Unknown lands') ?></div>
            </div>
        </div>
    </div>
    <div class="passport__stamps">
        <?php foreach ($stamps as $stamp) : ?>
            <div class="stamp" style="border-color: <?= h($stamp['color']) ?>; color: <?= h($stamp['color']) ?>; transform: rotate(<?= (int)$stamp['rot'] ?>deg)"><?= h($stamp['label']) ?></div>
        <?php endforeach; ?>
    </div>
    <div class="passport__note"><?= h($note) ?></div>
</aside>
