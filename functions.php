<?php

$autoload = get_template_directory() . '/vendor/autoload.php';
if (file_exists($autoload)) {
    require_once $autoload;
} else {
    wp_die('Missing Composer autoload. Run <code>composer install</code> in your theme folder.');
}

use Boilerplate\Theme;
Theme::get_instance();
