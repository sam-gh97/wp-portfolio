<section <?= get_block_wrapper_attributes(['class' => 'bg-red-600']) ?>>
    <div class="container-content py-4">
        <h2 class="text-2xl"><?= esc_html( get_field('title') ) ?></h2>
        <p><?php the_field('content') ?></p>
    </div>
</section>
