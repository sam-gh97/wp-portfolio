<?php

namespace Boilerplate\Services;


class Security
{
    public static function register()
    {
        self::cleanHead();
        self::disableXmlRpc();
    }

    private static function cleanHead()
    {
        remove_action('wp_head', 'wp_generator');          // WP version meta tag
        remove_action('wp_head', 'rsd_link');              // Really Simple Discovery link
        remove_action('wp_head', 'wp_shortlink_wp_head');  // ?p=123 shortlink

        add_filter('the_generator', '__return_empty_string'); // version in RSS feeds
    }

    private static function disableXmlRpc(): void
    {
        add_filter('xmlrpc_enabled', '__return_false');

        add_filter('wp_headers', function (array $headers): array {
            unset($headers['X-Pingback']);
            return $headers;
        });
    }
}
