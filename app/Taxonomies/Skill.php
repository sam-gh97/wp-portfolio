<?php

namespace Boilerplate\Taxonomies;

class Skill extends Taxonomy
{
    public static string $slug = 'skill';
    protected static string $objectType = 'project';

    protected static array $labels = [
        'name' => 'Skills',
        'singular_name' => 'Skill',
        'plural' => 'Skills',
    ];

    protected static array $args = [
        'hierarchical' => false,
        'supports' => ['title', 'editor', 'page-attributes', 'excerpt'],
    ];
}
