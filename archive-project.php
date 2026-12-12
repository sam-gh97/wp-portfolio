<?php
get_header();
use Boilerplate\Models\Project;
$i=0;
?>

<main id="main-content" class="wp-block-post-content">
    <div class="container-content py-4">

        <h2 class="text-4xl font-bold mb-4">Past work</h2>

        <div class="divide-y-3 divide-black border-y-3 border-black">
            <?php if (have_posts()) :
            ?>
                <?php while (have_posts()) : the_post();
                    $project = new Project(get_post());
                    $i++;
                    ?>

                    <?php
                        get_template_part('partials/loop/project-card', null, [
                            'project' => $project,
                            'counter' => $i,
                            'show_image' => false,
                        ]);
                    ?>

                <?php endwhile; ?>

                <?php the_posts_pagination(); ?>
            <?php endif; ?>
        </div>

    </div>

</main>

<?php get_footer(); ?>
