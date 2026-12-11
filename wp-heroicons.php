<?php

/**
 * Copyright (c) Chris Andersson
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 *
 * @see https://github.com/puredazzle/wp-heroicons
 */

/*
 * Plugin Name: WP Heroicons
 * Description: A WordPress plugin for using Heroicons in your blocks, post types and admin menus.
 * Author: Chris Andersson
 * Author URI: https://github.com/puredazzle
 * Version: 2.0.0
 * Requires PHP: 8.4
 * Plugin URI: https://github.com/puredazzle/wp-heroicons
 * GitHub Plugin URI: puredazzle/wp-heroicons
 */

declare(strict_types=1);

const WP_HEROICONS_VERSION = '2.0.0';

/**
 * Get the icon names for each style.
 *
 * @return array<string, list<string>>
 */
function wp_heroicons_icons(): array
{
    static $icons;

    return $icons ??= require __DIR__ . '/icons.php';
}

/**
 * Resolve an icon string such as "heroicons/outline-academic-cap". A name
 * without a style, such as "heroicons/academic-cap", is the solid icon.
 *
 * @return array{style: string, name: string}|null
 */
function wp_heroicons_resolve(string $icon): ?array
{
    if (!str_starts_with($icon, 'heroicons/')) {
        return null;
    }

    $icons = wp_heroicons_icons();
    $name = substr($icon, strlen('heroicons/'));

    foreach ($icons as $style => $names) {
        if (!str_starts_with($name, $style . '-')) {
            continue;
        }

        $unprefixed = substr($name, strlen($style) + 1);

        if (in_array($unprefixed, $names, true)) {
            return ['style' => $style, 'name' => $unprefixed];
        }
    }

    if (in_array($name, $icons['solid'], true)) {
        return ['style' => 'solid', 'name' => $name];
    }

    return null;
}

/**
 * Get the menu icons that WordPress can't render by itself, and optionally
 * add one to the list.
 *
 * @param array{style: string, name: string}|null $icon
 *
 * @return array<string, array{style: string, name: string}>
 */
function wp_heroicons_fallbacks(?array $icon = null): array
{
    static $icons = [];

    if ($icon !== null) {
        $icons["{$icon['style']}-{$icon['name']}"] = $icon;
    }

    return $icons;
}

/**
 * Turn a Heroicons string into a menu icon WordPress understands.
 */
function wp_heroicons_menu_icon(mixed $value): mixed
{
    if (!is_string($value)) {
        return $value;
    }

    $icon = wp_heroicons_resolve($value);

    if ($icon === null) {
        return $value;
    }

    $name = "heroicons/{$icon['style']}-{$icon['name']}";

    // WordPress 7.2 renders registered icons in the admin menu.
    if (function_exists('wp_is_valid_icon_name')) {
        return $name;
    }

    wp_heroicons_fallbacks($icon);

    // WordPress strips the slash from the class name in the admin menu.
    return "dashicons-heroicons-{$icon['style']}-{$icon['name']}";
}

/**
 * Normalize the icons in the admin menu.
 */
function wp_heroicons_admin_menu(): void
{
    global $menu;

    if (!is_array($menu)) {
        return;
    }

    foreach ($menu as $index => $item) {
        if (isset($item[6])) {
            $menu[$index][6] = wp_heroicons_menu_icon($item[6]);
        }
    }
}

add_action('init', function () {
    if (!function_exists('wp_register_icon_collection')) {
        return;
    }

    wp_register_icon_collection('heroicons', ['label' => 'Heroicons']);

    foreach (wp_heroicons_icons() as $style => $names) {
        foreach ($names as $name) {
            wp_register_icon("heroicons/{$style}-{$name}", [
                'label' => ucfirst(str_replace('-', ' ', $name)) . " ({$style})",
                'file_path' => __DIR__ . "/icons/{$style}/{$name}.svg",
            ]);
        }
    }
});

add_filter('register_post_type_args', function (array $args) {
    if (isset($args['menu_icon'])) {
        $args['menu_icon'] = wp_heroicons_menu_icon($args['menu_icon']);
    }

    return $args;
});

add_action('admin_menu', 'wp_heroicons_admin_menu', PHP_INT_MAX);
add_action('network_admin_menu', 'wp_heroicons_admin_menu', PHP_INT_MAX);
add_action('user_admin_menu', 'wp_heroicons_admin_menu', PHP_INT_MAX);

add_action('admin_enqueue_scripts', function () {
    $icons = wp_heroicons_fallbacks();

    if ($icons === []) {
        return;
    }

    $css = <<<'CSS'
    #adminmenu [class*='dashicons-heroicons-']:before {
      display: inline-block;
      width: 20px;
      height: 20px;
      background-color: currentColor;
      content: '';
      -webkit-mask: var(--heroicon) center / contain no-repeat;
      mask: var(--heroicon) center / contain no-repeat;
    }
    CSS;

    foreach ($icons as $class => $icon) {
        $url = plugins_url("/icons/{$icon['style']}/{$icon['name']}.svg", __FILE__);

        $css .= "\n#adminmenu .dashicons-heroicons-{$class}:before { --heroicon: url('{$url}'); }";
    }

    wp_register_style('wp-heroicons-menu', false, [], WP_HEROICONS_VERSION);
    wp_enqueue_style('wp-heroicons-menu');
    wp_add_inline_style('wp-heroicons-menu', $css);
});

add_action(
    'enqueue_block_editor_assets',
    function () {
        wp_enqueue_style(
            'wp-heroicons',
            plugins_url('/heroicons.css', __FILE__),
            [],
            WP_HEROICONS_VERSION,
            'all',
        );
    },
    102,
);
