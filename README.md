# WP Heroicons

A WordPress plugin for using [Heroicons](https://heroicons.com/) in your blocks, post types and admin menus.

[![Monthly Downloads](https://badgen.net/packagist/dm/puredazzle/wp-heroicons)](https://packagist.org/packages/puredazzle/wp-heroicons/stats)
[![Latest Version](https://badgen.net/packagist/v/puredazzle/wp-heroicons)](https://packagist.org/packages/puredazzle/wp-heroicons)

## Installation

Require the package, with Composer, in the root directory of your project.

```sh
composer require puredazzle/wp-heroicons
```

The plugin will be installed as a [must-use plugin](https://github.com/vinkla/wordplate#must-use-plugins). It requires WordPress 7.2 and PHP 8.4 or later.

## How to use

Every icon is available in all four styles. Prefix the icon name with the style:

| Style   | Size | Name                             |
| ------- | ---- | -------------------------------- |
| Outline | 24   | `heroicons/outline-academic-cap` |
| Solid   | 24   | `heroicons/solid-academic-cap`   |
| Mini    | 20   | `heroicons/mini-academic-cap`    |
| Micro   | 16   | `heroicons/micro-academic-cap`   |

A name without a style, such as `heroicons/academic-cap`, is the solid icon.

### Blocks

```json
"icon": "heroicons/outline-academic-cap",
```

### Post types

```php
register_post_type('course', [
    'menu_icon' => 'heroicons/outline-academic-cap',
]);
```

### Admin menu

```php
add_menu_page(
    'Courses',
    'Courses',
    'manage_options',
    'courses',
    'render_courses_page',
    'heroicons/outline-academic-cap',
);
```

### Admin bar

The admin bar requires the full icon name, including the style.

```php
add_action('admin_bar_menu', function (WP_Admin_Bar $bar) {
    $bar->add_node([
        'id' => 'courses',
        'title' => 'Courses',
        'href' => admin_url('admin.php?page=courses'),
        'icon' => 'heroicons/outline-academic-cap',
    ]);
}, 100);
```

The icons are also registered in the `heroicons` icon collection.

## Updating the icons

The icons are synced from a Heroicons release. Pass the version to update to.

```sh
bin/sync 2.2.0
```
