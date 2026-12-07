<?php

namespace Boilerplate\Taxonomies;

use Boilerplate\Taxonomies\Topic;

class TaxonomyManager
{
    private static array $taxonomies = [
        Topic::class,
    ];

    public static function register(): void
    {
        foreach (self::$taxonomies as $taxonomyClass) {
            if (class_exists($taxonomyClass) && is_subclass_of($taxonomyClass, Taxonomy::class)) {
                $taxonomyClass::register();
            }
        }
    }
}
