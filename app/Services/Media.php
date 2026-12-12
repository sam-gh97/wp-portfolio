<?php

namespace Boilerplate\Services;

class Media
{
    public const SIZES = [
        'logo' => [
            'width' => 140,
            'height' => 0,
            'crop' => false,
        ],
    ];

    public static function register()
    {
        add_action('after_setup_theme', [self::class, 'addSizes']);
    }

    public static function addSizes(): void
    {
        foreach (self::SIZES as $name => $size) {
            add_image_size($name, $size['width'], $size['height'], $size['crop']);
        }
    }
}
