<?php
/**
 * Search form
 *
 * Usage:
 *   get_search_form();                                  // default context
 *   get_search_form(['search_context' => 'blog']);      // blog-only search
 *   get_search_form(['placeholder' => 'Search posts…']);
 */

$context     = $args['search_context'] ?? '';
$placeholder = $args['placeholder'] ?? 'Search…';
$input_id    = wp_unique_id('search-');
?>

<form role="search" method="get" class="search-form flex gap-2" action="<?= esc_url(home_url('/')) ?>">
    <label for="<?= esc_attr($input_id) ?>" class="sr-only">Search for:</label>

    <input
        type="search"
        id="<?= esc_attr($input_id) ?>"
        name="s"
        value="<?= get_search_query() ?>"
        placeholder="<?= esc_attr($placeholder) ?>"
        class="search-form__input flex-1 border px-3 py-2"
        required
    >

    <?php if ($context) : ?>
        <input type="hidden" name="search_context" value="<?= esc_attr($context) ?>">
    <?php endif; ?>

    <button type="submit" class="search-form__button px-4 py-2">Search</button>
</form>
