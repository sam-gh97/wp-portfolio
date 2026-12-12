<?php

namespace Boilerplate\Services;

class Settings
{
    public static function get(string $key, mixed $default = null): mixed
    {
        return get_field($key, 'option') ?? $default;
    }
}
