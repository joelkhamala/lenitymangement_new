<?php
/**
 * Site configuration defaults.
 *
 * Do NOT put passwords here. Server-specific values (SMTP credentials,
 * transport) go in includes/config.local.php, which is not committed —
 * copy includes/config.local.example.php to get started.
 */
declare(strict_types=1);

defined('LENITY') || exit;

$defaults = [
    // Public base URL, no trailing slash. Used for canonical links, sitemap and social tags.
    'site_url' => 'https://lenitymanagement.com',

    'mail' => [
        // Where enquiries are delivered.
        'to'        => 'laura@lenitymanagement.com',
        'to_name'   => 'Laura — Lenity Management',

        // Sender address. Must be an address on a domain this server is
        // allowed to send for (SPF/DKIM), otherwise mail may land in spam.
        'from'      => 'laura@lenitymanagement.com',
        'from_name' => 'Lenity Management Website',

        // 'mail' = PHP mail() via the host's mail server (most shared hosting;
        //          not available on Vercel, where 'smtp' is used instead)
        // 'smtp' = authenticated SMTP (recommended: Google Workspace, Microsoft 365, cPanel mailbox)
        // 'log'  = write messages to storage/mail/ instead of sending (local development only)
        'transport' => 'mail',

        'smtp' => [
            'host'       => '',
            'port'       => 587,
            'encryption' => 'tls',   // 'tls' (STARTTLS, port 587) or 'ssl' (port 465)
            'username'   => '',
            'password'   => '',
            'timeout'    => 15,
        ],
    ],

    // Contact form abuse protection: max submissions per IP per window.
    'rate_limit' => [
        'max'    => 5,
        'window' => 900, // seconds
    ],
];

// Vercel functions have no local mail server, so PHP mail() cannot work there.
if (getenv('VERCEL')) {
    $defaults['mail']['transport'] = 'smtp';
}

$local = __DIR__ . '/config.local.php';
$overrides = is_file($local) ? require $local : [];
$config = array_replace_recursive($defaults, is_array($overrides) ? $overrides : []);

// Environment variables win over files (e.g. SetEnv in the host's panel or a
// local test server), so secrets never need to be written to disk.
$env = [
    'LENITY_SITE_URL'        => ['site_url'],
    'LENITY_MAIL_TRANSPORT'  => ['mail', 'transport'],
    'LENITY_MAIL_TO'         => ['mail', 'to'],
    'LENITY_MAIL_FROM'       => ['mail', 'from'],
    'LENITY_SMTP_HOST'       => ['mail', 'smtp', 'host'],
    'LENITY_SMTP_PORT'       => ['mail', 'smtp', 'port'],
    'LENITY_SMTP_ENCRYPTION' => ['mail', 'smtp', 'encryption'],
    'LENITY_SMTP_USERNAME'   => ['mail', 'smtp', 'username'],
    'LENITY_SMTP_PASSWORD'   => ['mail', 'smtp', 'password'],
];
foreach ($env as $name => $path) {
    $value = getenv($name);
    if ($value === false || $value === '') {
        $value = $_SERVER[$name] ?? null; // Apache SetEnv
    }
    if (!is_string($value) || $value === '') {
        continue;
    }
    $ref = &$config;
    foreach ($path as $key) {
        $ref = &$ref[$key];
    }
    $ref = $key === 'port' ? (int) $value : $value;
    unset($ref);
}

return $config;
