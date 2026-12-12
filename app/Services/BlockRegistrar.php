<?php

namespace Boilerplate\Services;

class BlockRegistrar
{
    public static function register()
    {
        if (!function_exists('acf_register_block_type')) {
            return;
        }

        add_filter('block_categories_all', [self::class, 'addCustomBlockCategory'], 10, 2);

        $blocks = [
            'project-list' => [
                'title'       => 'Project List',
                'description' => 'The project list block.',
                'icon'        => 'format-image',
            ],

            'text-section' => [
                'title'       => 'Text Section',
                'description' => 'The text section block.',
                'icon'        => 'format-image',
            ],

            'info-boxes' => [
                'title'       => 'Info Boxes',
                'description' => 'The info boxes block.',
                'icon'        => 'format-image',
            ],
        ];

        foreach ($blocks as $name => $args) {
            acf_register_block_type(array_merge([
                'name'            => $name,
                'render_template' => get_template_directory() . "/blocks/{$name}.php",
                'category'        => 'benchmark-blocks',
                'mode'            => 'edit',
                'supports'        => [
                    'align' => true,
                    'mode'  => true,
                ],
                'align' => 'full',
                'example' => [
                    'attributes' => [
                        'mode' => 'preview',
                        'data' => [
                            '_is_preview' => true,
                        ],
                    ],
                ],
            ], $args));
        }
    }

    public static function addCustomBlockCategory(array $categories)
    {
        array_unshift($categories, [
            'slug'  => 'benchmark-blocks',
            'title' => 'benchmark Blocks',
            'icon'  => 'admin-customizer',
        ]);

        return $categories;
    }
}
