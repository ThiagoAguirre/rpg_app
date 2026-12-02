<?php
/**
 * ManiaDiceRpg logo + name.
 *
 * @var \App\View\AppView $this
 * @var string $lang
 */
?>
<a href="<?= $this->Url->build(['_name' => 'landing', 'lang' => $lang]) ?>" class="md-brand">
    <svg width="30" height="30" viewBox="0 0 32 32" fill="none" stroke="#F5ECDF" stroke-width="1.8" stroke-linejoin="round" aria-hidden="true"><path d="M16 2.5 28 9.5v13L16 29.5 4 22.5v-13z"></path><path d="M16 2.5 9.5 20h13z"></path><path d="M4 9.5 9.5 20 4 22.5M28 9.5 22.5 20l5.5 2.5M9.5 20 16 29.5 22.5 20"></path><circle cx="16" cy="14.5" r="1.8" fill="#D2603F" stroke="none"></circle></svg>
    <span class="md-brand__name">ManiaDice</span>
    <span class="md-brand__tag">RPG</span>
</a>
