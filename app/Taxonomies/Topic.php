<?php

namespace Boilerplate\Taxonomies;

class Topic extends Taxonomy
{
    protected static string $slug = 'topic';

    protected static array $labels = [
        'name' => 'Topics',
        'singular_name' => 'Topic',
        'plural' => 'Topics',
    ];

    protected static array $args = [
        'hierarchical' => true,
        'supports' => ['title', 'thumbnail', 'editor', 'page-attributes', 'excerpt'],
    ];
}
