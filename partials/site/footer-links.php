<?php
use Boilerplate\Services\Settings;
?>

<div class="flex flex-wrap md:justify-between gap-3 md:gap-2">
    <div class="flex flex-wrap gap-3 md:gap-2">
        <a href="<?= Settings::get('source_code') ?>" target="_blank" class="inline-flex shrink-0 items-center gap-1 rounded-lg border-2 px-4 py-2 shadow-brutal transition-all duration-100 hover:translate-y-0.5 hover:shadow-[0_2px_0_0_#000] active:translate-y-1 active:shadow-none">
            <?= icon('github', 25, 'text-accent') ?>
            <span class="font-semibold text-sm">View source code</span>
        </a>

        <a href="<?= Settings::get('cv') ?>" target="_blank" class="inline-flex shrink-0 items-center gap-1 rounded-lg border-2 px-4 py-2 shadow-brutal transition-all duration-100 hover:translate-y-0.5 hover:shadow-[0_2px_0_0_#000] active:translate-y-1 active:shadow-none">
            <?= icon('cv', 25, 'text-accent') ?>
            <span class="font-semibold text-sm">Download CV</span>
        </a>
    </div>

    <div class="flex flex-wrap gap-3 md:gap-2">
        <a href="<?= Settings::get('linkedin') ?>" target="_blank" class="inline-flex items-center gap-1 rounded-lg border-2 px-4 py-2 shadow-brutal transition-all duration-100 hover:translate-y-0.5 hover:shadow-[0_2px_0_0_#000] active:translate-y-1 active:shadow-none">
            <?= icon('linkedin', 25, 'text-accent') ?>
            <span class="font-semibold text-sm">LinkedIn</span>
        </a>

        <a href="mailto:<?= antispambot(Settings::get('email')) ?>" class="inline-flex items-center gap-1 rounded-lg border-2 px-4 py-2 shadow-brutal transition-all duration-100 hover:translate-y-0.5 hover:shadow-[0_2px_0_0_#000] active:translate-y-1 active:shadow-none">
            <?= icon('mail', 25, 'text-accent') ?>
            <span class="font-semibold text-sm">Email</span>
        </a>
    </div>
</div>
