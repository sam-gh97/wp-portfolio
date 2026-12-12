<?php
$counter = $args['counter'];
$project = $args['project'];
$show_image = $args['show_image'] ?? true;
$skills = $project->getSkills();
$url = $project->getUrl();
$image = $show_image ? $project->getAcfImage('logo', 'logo', ['']) : '';

ob_start();

?>
<div>
    <p class="text-xs font-semibold uppercase text-accent">Agency</p>
    <p class="font-extrabold"><?= esc_html($project->getAgency()) ?></p>
</div>
<div>
    <p class="text-xs font-semibold uppercase text-accent">Role</p>
    <p class="font-extrabold"><?= esc_html($project->getRole()) ?></p>
</div>
<?php $meta = ob_get_clean(); ?>

<article class="grid grid-cols-1 items-start gap-4 py-6 md:grid-cols-4 md:gap-8">
    <div class="<?= $show_image ? 'md:col-span-3' : 'md:col-span-4' ?> flex gap-2 md:gap-4">
        <div class="w-12 shrink-0">
            <span class="text-3xl font-extrabold text-accent"><?= esc_html(sprintf('%02d', $counter)) ?></span>
        </div>

        <div>
            <h3 class="mb-1 text-3xl font-bold"><?= esc_html($project->getTitle()) ?></h3>
            <p class="mb-2 text-lg font-bold"><?= esc_html($project->getTagline()) ?></p>

            <div class="prose mb-4 max-w-none">
                <?= wp_kses_post(wpautop($project->getExcerpt())) ?>
            </div>

            <?php if (!empty($skills)) : ?>
                <div class="mb-6 flex flex-wrap items-center gap-1">
                    <?php foreach ($skills as $skill) : ?>
                        <?php get_template_part('partials/loop/taxonomy-pill', null, ['name' => $skill->name]); ?>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <div class="mb-4 flex gap-4 <?= $show_image ? 'md:hidden' : '' ?>">
                <?= $meta ?>
            </div>

            <a href="<?= esc_url($url) ?>" target="_blank" rel="nofollow noopener" class="inline-block text-lg font-bold text-accent">View site</a>
        </div>
    </div>

    <?php if ($show_image) : ?>
        <div class="hidden md:block">
            <div class="mb-4"><?= $image ?></div>
            <div class="flex flex-col gap-2"><?= $meta ?></div>
        </div>
    <?php endif; ?>
</article>
