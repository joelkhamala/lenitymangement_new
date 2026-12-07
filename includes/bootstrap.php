<?php
/**
 * Shared bootstrap: configuration and small view helpers.
 */
declare(strict_types=1);

define('LENITY', true);
define('LENITY_ROOT', dirname(__DIR__));

$GLOBALS['lenity_config'] = require __DIR__ . '/config.php';

/** Read a config value using dot notation, e.g. config('mail.to'). */
function config(string $key, mixed $default = null): mixed
{
    $value = $GLOBALS['lenity_config'];
    foreach (explode('.', $key) as $part) {
        if (!is_array($value) || !array_key_exists($part, $value)) {
            return $default;
        }
        $value = $value[$part];
    }
    return $value;
}

/** Escape for HTML output. */
function e(string|int|float|null $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/** Absolute public URL for a root-relative path. */
function site_url(string $path = '/'): string
{
    return rtrim((string) config('site_url'), '/') . '/' . ltrim($path, '/');
}

/** Pixel dimensions of a local image, [width, height]. */
function image_size(string $relativePath): array
{
    $info = @getimagesize(LENITY_ROOT . '/' . ltrim($relativePath, '/'));
    return $info ? [(int) $info[0], (int) $info[1]] : [0, 0];
}

/** Contact form status messages shown after a non-JavaScript submission. */
function form_status_message(string $status): ?array
{
    $email = (string) config('mail.to');
    return match ($status) {
        'sent'    => ['success', 'Thank you — your message has been sent. We will be in touch shortly.'],
        'invalid' => ['error', 'Please complete the required fields with a valid email address.'],
        'limited' => ['error', 'Too many messages have been sent from your connection. Please try again later or email ' . $email . '.'],
        'error'   => ['error', 'Sorry, your message could not be sent right now. Please try again or email ' . $email . '.'],
        default   => null,
    };
}

/**
 * Render the feedback box for a contact form. Shows the result of a
 * non-JavaScript submission (?status=…&form=…) and is reused by
 * assets/js/contact-form.js for in-page messages.
 */
function form_feedback(string $formId, string $extraClasses = ''): string
{
    $base = trim('rounded-md p-gutter-md font-body text-body-md ' . $extraClasses);
    $status = is_string($_GET['status'] ?? null) ? $_GET['status'] : '';
    $forThisForm = ($_GET['form'] ?? '') === $formId;
    $message = $forThisForm ? form_status_message($status) : null;

    if ($message === null) {
        return '<div data-form-feedback tabindex="-1" aria-live="polite" class="hidden ' . e($base) . '"></div>';
    }

    [$type, $text] = $message;
    $style = $type === 'success' ? 'bg-success text-on-success' : 'bg-error text-on-error';
    $role = $type === 'success' ? 'status' : 'alert';
    return '<div data-form-feedback tabindex="-1" aria-live="polite" role="' . $role . '" class="'
        . e($base . ' ' . $style) . '">' . e($text) . '</div>';
}
