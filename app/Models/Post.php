<?php

namespace Boilerplate\Models;

class Post extends PostModel
{
    public static function getLatestPosts(int $count = 4): array
    {
        $query = new \WP_Query([
            'posts_per_page' => $count,
            'post_status'    => 'publish',
            'orderby'        => 'date',
            'order'          => 'DESC',
            'no_found_rows'  => true,
        ]);

        if (!$query->have_posts()) {
            return [];
        }

        return array_map(
            fn($post) => new self($post),
            $query->posts
        );
    }

    public static function getAllPosts(): array
    {
        $query = new \WP_Query([
            'post_type'      => 'post',
            'posts_per_page' => -1,
            'orderby'        => 'date',
            'order'          => 'DESC',
            'no_found_rows'  => true,
        ]);

        if (!$query->have_posts()) {
            return [];
        }

        return array_map(
            fn($post) => new self($post),
            $query->posts
        );
    }

    public static function getPaginated(int $page, int $perPage, array $args = []): array
    {
        $defaults = [
            'post_type'      => 'post',
            'post_status'    => 'publish',
            'orderby'        => 'date',
            'order'          => 'DESC',
            'paged'          => $page,
            'posts_per_page' => $perPage,
            'no_found_rows'  => false,
        ];

        $query = new \WP_Query(array_merge($defaults, $args));

        $posts = $query->have_posts()
            ? array_map(fn($p) => new self($p), $query->posts)
            : [];

        $total   = (int) $query->found_posts;
        $hasMore = ($perPage * max(1, $page)) < $total;

        wp_reset_postdata();

        return [
            'posts'    => $posts,
            'total'    => $total,
            'has_more' => $hasMore,
        ];
    }
}
