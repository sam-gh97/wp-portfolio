<?php
use Boilerplate\Services\Blocks;
?>

<section <?= get_block_wrapper_attributes(['class' => Blocks::spacing()]) ?>>
    <div class="container-content py-4">

        <h2 class="text-4xl font-bold mb-4"><?= esc_html( get_field('title') ) ?></h2>

        <div class="prose max-w-none">
            <?= wpautop(wp_kses_post(get_field('content'))) ?>
        </div>

    </div>
</section>
