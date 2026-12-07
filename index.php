<?php
use Boilerplate\Models\Post;

get_header();

$posts = get_posts();

foreach ($posts as $post):
    $article = new Post($post);
    include(partial('loop/post-card.php'));
endforeach;

?>
<div class="w-40 py-4">
    <?php get_search_form(['search_context' => 'blog']); ?>
</div>
<?php get_footer(); ?>
