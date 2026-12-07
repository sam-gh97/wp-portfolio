<?php

namespace Boilerplate\Services;

use WP_Query;

class Search
{
    public const CONTEXTS = [
        'default' => [
            'post_type' => ['post', 'page'],
            'posts_per_page' => 12,
            'orderby' => 'relevance',
        ],
        'blog' => [
            'post_type' => ['post'],
            'posts_per_page' => 12,
            'orderby' => 'ASC',
        ],
    ];

    public static function register()
    {
        add_action('pre_get_posts', [self::class, 'modifyQuery']);
    }

    public static function context(): string
    {
        $key = sanitize_key($_GET['search_context'] ?? '');

        return isset(self::CONTEXTS[$key]) ? $key : 'default';
    }

    public static function modifyQuery(WP_Query $query)
    {
        if (is_admin() || !$query->is_main_query() || !$query->is_search()) {
            return;
        }

        foreach (self::CONTEXTS[self::context()] as $key => $value) {
            $query->set($key, $value);
        }
    }
}
