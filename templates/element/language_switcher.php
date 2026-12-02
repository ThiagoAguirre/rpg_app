<?php
/**
 * EN / PT / ES switcher. Keeps the current page, only swaps the /{lang} prefix.
 *
 * @var \App\View\AppView $this
 * @var string $lang
 * @var array<string, string> $languages
 * @var array<string, string> $switchUrls
 */
?>
<details class="lang">
    <summary class="lang-btn" aria-label="<?= __('Change language') ?>" aria-haspopup="menu">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"></circle><path d="M3 12h18M12 3c2.5 2.6 3.8 5.6 3.8 9s-1.3 6.4-3.8 9c-2.5-2.6-3.8-5.6-3.8-9S9.5 5.6 12 3z"></path></svg>
        <?= h(strtoupper($lang)) ?>
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m6 9 6 6 6-6"></path></svg>
    </summary>
    <div class="lang-menu" role="menu">
        <?php foreach ($languages as $code => $label) : ?>
            <a class="lang-item" role="menuitemradio"
               aria-checked="<?= $code === $lang ? 'true' : 'false' ?>"
               hreflang="<?= h($code) ?>"
               href="<?= h($this->Url->build($switchUrls[$code] ?? '/' . $code)) ?>">
                <span><?= h($label) ?></span>
                <span class="lang-item__code"><?= h(strtoupper($code)) ?></span>
            </a>
        <?php endforeach; ?>
    </div>
</details>
