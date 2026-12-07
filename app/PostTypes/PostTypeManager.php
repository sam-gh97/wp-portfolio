<?php

namespace Boilerplate\PostTypes;

use Boilerplate\PostTypes\Project;

class PostTypeManager
{
    public static function register()
    {
        add_action('init', [Project::class, 'register']);
    }
}
