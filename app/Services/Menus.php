<?php

namespace Boilerplate\Services;

class Menus
{
    public static function register()
    {
        register_nav_menus([
            'main'   => 'Main Menu',
            'legal'  => 'Legal Menu',
            'footer' => 'Footer Menu',
        ]);
    }

    public static function render(string $location, array $args = [])
    {
        if(!array_key_exists($location, get_registered_nav_menus())) {
            if (WP_DEBUG) {
                trigger_error("Menu location '{$location}' is not registered.", E_USER_WARNING);
            }
            return;
        }

        wp_nav_menu(
            array_merge([
                'theme_location' => $location,
                'container' => 'div',
                'fallback_cb' => false,
            ], $args)
        );
    }
}
