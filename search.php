<?php

get_header();

global $wp_query;
$search_query = get_search_query();
?>

<main id="main-content" class="wp-block-post-content">
    <h1>Showing results for <strong>"<?= $search_query ?>"</strong></h1>

    <?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>
        <p><?php the_title() ?></p>
    <?php endwhile; else : ?>
        <p><?php esc_html_e( 'Sorry, no posts matched your criteria.' ); ?></p>
    <?php endif; ?>
</main>

<?php get_footer(); ?>
