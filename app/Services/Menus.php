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

        add_filter('nav_menu_css_class', [self::class, 'applyItemClasses'], 10, 4);
        add_filter('nav_menu_link_attributes', [self::class, 'applyLinkClasses'], 10, 4);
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

    public static function applyItemClasses(array $classes, $item, \stdClass $args, int $depth): array
    {
        if (!empty($args->li_class)) {
            $classes[] = $args->li_class;
        }

        return $classes;
    }

    public static function applyLinkClasses(array $atts, $item, \stdClass $args, int $depth): array
    {
        if (empty($args->link_class)) {
            return $atts;
        }

        $atts['class'] = isset($atts['class'])
            ? $atts['class'] . ' ' . $args->link_class
            : $args->link_class;

        return $atts;
    }
}
