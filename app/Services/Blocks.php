<?php

namespace Boilerplate\Services;

class Blocks
{
    public static function spacing(): string
    {
        return match (get_field('bottom_margin') ?: 'large') {
            'small' => 'mb-6',
            'none'  => 'mb-0',
            default => 'mb-12',
        };
    }
}
