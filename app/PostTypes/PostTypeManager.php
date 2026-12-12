<?php

namespace Boilerplate\PostTypes;

use Boilerplate\PostTypes\Project;

class PostTypeManager
{
    public static function register()
    {
        add_action('init', [Project::class, 'register']);
        add_action('pre_get_posts', [self::class, 'order']);
    }

    public static function order(\WP_Query $query): void
    {
        if (is_admin() || !$query->is_main_query() || !$query->is_post_type_archive('project')) {
            return;
        }

        $query->set('orderby', 'menu_order');
        $query->set('order', 'ASC');
    }
}
