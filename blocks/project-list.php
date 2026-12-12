<?php
use Boilerplate\Models\Project;

$ids = get_field('projects') ?: [];
$projects = array_map(fn ($id) => new Project($id), $ids);
?>

<section <?= get_block_wrapper_attributes(['class' => '']) ?>>
    <div class="container-content py-4">

        <h2 class="text-4xl font-bold mb-4"><?= esc_html( get_field('title') ) ?></h2>

        <div class="divide-y-3 divide-black border-y-3 border-black">
            <?php
                foreach ($projects as $i => $project) {
                    get_template_part('partials/loop/project-card', null, [
                        'project' => $project,
                        'counter' => $i + 1,
                        'show_image' => true,
                    ]);
                }
            ?>
        </div>

    </div>
</section>
