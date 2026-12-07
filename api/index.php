<?php
/**
 * Vercel entry point (vercel-php runtime).
 *
 * vercel.json routes every page request here; this maps the original URL to
 * the same page files the Apache/cPanel build serves directly, so both
 * hosts share one codebase. Also works as a router for PHP's built-in server:
 *   php -S localhost:8767 api/index.php
 */
declare(strict_types=1);

$root = dirname(__DIR__);
$path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
$path = is_string($path) ? rawurldecode($path) : '/';

// Local development only: let the built-in server serve real static assets.
if (PHP_SAPI === 'cli-server' && $path !== '/' && !str_ends_with($path, '.php')
    && preg_match('#^/(assets/|robots\.txt$|sitemap\.xml$)#', $path)
    && is_file($root . $path)) {
    return false;
}

$routes = [
    '/'               => 'index.php',
    '/about'          => 'about.php',
    '/services'       => 'services.php',
    '/contact'        => 'contact.php',
    '/contact-submit' => 'contact-submit.php',
];

$key = rtrim($path, '/');
$page = $routes[$key === '' ? '/' : $key] ?? '404.php';

// Pages use relative includes based on their own location and read
// $_SERVER['REQUEST_METHOD'] etc. directly, so a plain require is enough.
chdir($root);
require $root . '/' . $page;
