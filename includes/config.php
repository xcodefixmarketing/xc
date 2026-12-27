<?php
/**
 * Shared settings and helpers for every page.
 * Include this file first, before any other include.
 */

// Address of the current live site. Menu and page links use it.
define('SITE_URL', 'https://www.xcodefix.com/');

// Folder that holds the assets, relative to the site root.
define('ASSETS', 'assets/');

/** Full link to an existing page: page_url('local-seo-services-company'). */
function page_url(string $slug = ''): string
{
    return SITE_URL . $slug;
}

/** Asset path with the file date added, so browsers fetch a file again after it changes. */
function asset(string $path): string
{
    $file = __DIR__ . '/../' . ASSETS . $path;
    return ASSETS . $path . (is_file($file) ? '?v=' . filemtime($file) : '');
}

/** Prints an SVG icon from assets/images/icons. Icons are decorative, so screen readers skip them. */
function icon(string $name, string $class = ''): string
{
    static $cache = [];
    if (!isset($cache[$name])) {
        $file = __DIR__ . '/../' . ASSETS . 'images/icons/' . $name . '.svg';
        $svg = is_file($file) ? file_get_contents($file) : '';
        $cache[$name] = preg_match('/<svg[^>]*>(.*)<\/svg>/s', $svg, $m) ? $m[1] : '';
    }
    return '<svg class="icon' . ($class ? ' ' . $class : '') . '" viewBox="0 0 256 256" aria-hidden="true" focusable="false">' . $cache[$name] . '</svg>';
}

/** Escapes text for HTML. */
function e(string $text): string
{
    return htmlspecialchars($text, ENT_QUOTES, 'UTF-8');
}
