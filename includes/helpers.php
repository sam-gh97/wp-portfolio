<?php

function partial(string $source) {
    return include(get_template_directory() . '/partials/' . $source);
}

function icon(string $name, int $size = 24, string $class = ''): string
{
    $name = sanitize_key($name);
    $path = get_template_directory() . "/assets/icons/{$name}.svg";

    if (!file_exists($path)) {
        return '';
    }

    $svg = file_get_contents($path);

    $svg = str_replace(
        ['width="24"', 'height="24"'],
        ["width=\"{$size}\"", "height=\"{$size}\""],
        $svg
    );

    if ($class) {
        $svg = str_replace('class="', 'class="' . esc_attr($class) . ' ', $svg);
    }

    return $svg;
}
