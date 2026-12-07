<?php
/**
 * Contact form endpoint (POST /contact-submit).
 *
 * Validates the submission, applies spam and rate-limit checks, and emails it
 * to the site inbox. Replies with JSON for in-page (fetch) submissions and
 * with a redirect back to the form for plain HTML submissions.
 */
declare(strict_types=1);

require __DIR__ . '/includes/bootstrap.php';
require __DIR__ . '/includes/mailer.php';

const SERVICE_OPTIONS = [
    'Association & Community Management',
    'Financial & Administrative Support',
    'Programs, Training & Events',
    'Communication & Engagement',
];

$forms = [
    'contact' => [
        'return'  => '/contact',
        'anchor'  => 'contact-form',
        'heading' => 'New enquiry from the Lenity Management website',
        'fields'  => [
            'firstName' => ['label' => 'First name', 'required' => true, 'max' => 100],
            'lastName'  => ['label' => 'Last name', 'required' => true, 'max' => 100],
            'email'     => ['label' => 'Email', 'required' => true, 'max' => 254, 'email' => true],
            'subject'   => ['label' => 'Subject', 'required' => true, 'max' => 200],
            'message'   => ['label' => 'Message', 'required' => true, 'max' => 5000, 'multiline' => true],
        ],
        'name'    => static fn (array $d): string => $d['firstName'] . ' ' . $d['lastName'],
        'subject' => static fn (array $d): string => 'Website enquiry: ' . $d['subject'],
    ],
    'consultation' => [
        'return'  => '/',
        'anchor'  => 'contact',
        'heading' => 'New consultation request from the Lenity Management website',
        'fields'  => [
            'name'    => ['label' => 'Full name', 'required' => true, 'max' => 200],
            'email'   => ['label' => 'Email', 'required' => true, 'max' => 254, 'email' => true],
            'service' => ['label' => 'Service area', 'required' => false, 'max' => 100, 'options' => SERVICE_OPTIONS],
        ],
        'name'    => static fn (array $d): string => $d['name'],
        'subject' => static fn (array $d): string => 'Consultation request: ' . $d['name'],
    ],
];

$wantsJson = str_contains($_SERVER['HTTP_ACCEPT'] ?? '', 'application/json');
$formId = is_string($_POST['form'] ?? null) ? $_POST['form'] : '';
$form = $forms[$formId] ?? null;

/** Finish the request with JSON or a redirect back to the form. */
function respond(int $code, string $status, ?array $form, string $formId, bool $wantsJson): never
{
    $message = form_status_message($status)[1] ?? 'Request not accepted.';
    if ($wantsJson || $form === null) {
        http_response_code($code);
        header('Content-Type: application/json; charset=utf-8');
        header('Cache-Control: no-store');
        echo json_encode(['success' => $status === 'sent', 'status' => $status, 'message' => $message]);
        exit;
    }
    $query = http_build_query(['status' => $status, 'form' => $formId]);
    header('Location: ' . $form['return'] . '?' . $query . '#' . $form['anchor'], true, 303);
    exit;
}

function text_length(string $value): int
{
    return function_exists('mb_strlen') ? mb_strlen($value, 'UTF-8') : strlen($value);
}

/** Normalise user input: valid UTF-8, no control characters, single line unless allowed. */
function clean_input(mixed $raw, bool $multiline): string
{
    if (!is_string($raw)) {
        return '';
    }
    if (!preg_match('//u', $raw)) {
        return ''; // invalid UTF-8
    }
    $value = str_replace(["\r\n", "\r"], "\n", $raw);
    $value = $multiline
        ? preg_replace('/[^\P{C}\n\t]/u', '', $value)
        : preg_replace('/\p{C}+/u', ' ', $value);
    return trim((string) $value);
}

/** True when this IP has exceeded the submission limit; records the attempt otherwise. */
function rate_limited(string $ip): bool
{
    $max = (int) config('rate_limit.max', 5);
    $window = (int) config('rate_limit.window', 900);
    $dir = sys_get_temp_dir() . '/lenity-rate-limit';
    if (!is_dir($dir) && !@mkdir($dir, 0700, true) && !is_dir($dir)) {
        error_log('Contact form: rate-limit directory unavailable, limit not enforced.');
        return false;
    }
    $handle = @fopen($dir . '/' . hash('sha256', $ip) . '.json', 'c+');
    if ($handle === false) {
        return false;
    }
    try {
        flock($handle, LOCK_EX);
        $now = time();
        $hits = json_decode((string) stream_get_contents($handle), true);
        $hits = array_values(array_filter(
            is_array($hits) ? $hits : [],
            static fn ($t): bool => is_int($t) && $t > $now - $window
        ));
        if (count($hits) >= $max) {
            return true;
        }
        $hits[] = $now;
        ftruncate($handle, 0);
        rewind($handle);
        fwrite($handle, json_encode($hits));
        return false;
    } finally {
        flock($handle, LOCK_UN);
        fclose($handle);
    }
}

// --- Request checks -------------------------------------------------------

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    header('Allow: POST');
    respond(405, 'error', null, '', true);
}

// Cross-site protection: browsers send Origin on POST; it must be this site.
$origin = $_SERVER['HTTP_ORIGIN'] ?? '';
if ($origin !== '') {
    $originHost = parse_url($origin, PHP_URL_HOST);
    $requestHost = strtolower((string) preg_replace('/:\d+$/', '', $_SERVER['HTTP_HOST'] ?? ''));
    if (!is_string($originHost) || strtolower($originHost) !== $requestHost) {
        respond(403, 'error', null, '', true);
    }
}

if ($form === null) {
    respond(400, 'invalid', null, '', true);
}

// Honeypot: real visitors never see or tick this box. Pretend success.
if (!empty($_POST['botcheck'])) {
    respond(200, 'sent', $form, $formId, $wantsJson);
}

// --- Validation -----------------------------------------------------------

$data = [];
$valid = true;
foreach ($form['fields'] as $name => $rules) {
    $value = clean_input($_POST[$name] ?? '', !empty($rules['multiline']));
    if ($value === '' && $rules['required']) {
        $valid = false;
    }
    if (text_length($value) > $rules['max']) {
        $valid = false;
    }
    if ($value !== '' && !empty($rules['email']) && filter_var($value, FILTER_VALIDATE_EMAIL) === false) {
        $valid = false;
    }
    if ($value !== '' && isset($rules['options']) && !in_array($value, $rules['options'], true)) {
        $valid = false;
    }
    $data[$name] = $value;
}

if (!$valid) {
    respond(422, 'invalid', $form, $formId, $wantsJson);
}

if (rate_limited($_SERVER['REMOTE_ADDR'] ?? 'unknown')) {
    respond(429, 'limited', $form, $formId, $wantsJson);
}

// --- Compose and send -----------------------------------------------------

$lines = [$form['heading'], str_repeat('=', 48), ''];
foreach ($form['fields'] as $name => $rules) {
    if (!empty($rules['multiline'])) {
        continue;
    }
    $lines[] = str_pad($rules['label'] . ':', 15) . ($data[$name] !== '' ? $data[$name] : '—');
}
foreach ($form['fields'] as $name => $rules) {
    if (!empty($rules['multiline'])) {
        $lines[] = '';
        $lines[] = $rules['label'] . ':';
        $lines[] = $data[$name];
    }
}
$lines[] = '';
$lines[] = str_repeat('-', 48);
$lines[] = 'Sent from ' . site_url($form['return']) . ' on ' . gmdate('j M Y, H:i') . ' UTC.';
$lines[] = 'Reply to this email to respond directly to the sender.';

$subject = ($form['subject'])($data);
if (text_length($subject) > 150) {
    $subject = (function_exists('mb_substr') ? mb_substr($subject, 0, 147, 'UTF-8') : substr($subject, 0, 147)) . '...';
}

try {
    send_enquiry($subject, implode("\n", $lines), $data['email'], ($form['name'])($data));
} catch (Throwable $e) {
    error_log('Contact form: ' . $e->getMessage());
    respond(500, 'error', $form, $formId, $wantsJson);
}

respond(200, 'sent', $form, $formId, $wantsJson);
