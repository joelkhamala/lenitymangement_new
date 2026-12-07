<?php
/**
 * Server-specific settings. Only needed if you change how mail is sent.
 * Copy to includes/config.local.php on the server (it is git-ignored, so the
 * password never ends up in the repository). Include only the keys you change.
 *
 * lenitymanagement.com facts (checked December 2026):
 *  - Laura's inbox is Microsoft 365 (MX: lenitymanagement-com.mail.protection.outlook.com).
 *  - The website is on GoDaddy cPanel hosting.
 *  - SPF authorises GoDaddy's mail relays and Microsoft 365 only, and DMARC is
 *    p=reject: mail that fails SPF/DKIM is refused outright, not sent to spam.
 *
 * DEFAULT (no file needed): transport 'mail' = cPanel's mail server.
 * Before testing, in cPanel > Email > Email Routing, set lenitymanagement.com
 * to "Remote Mail Exchanger". With "Local", cPanel keeps enquiries in a local
 * mailbox and they never reach Microsoft 365.
 *
 * ONLY IF cPanel mail is rejected: send through Microsoft 365 instead. This
 * needs "Authenticated SMTP" enabled for the mailbox in the Microsoft 365 admin
 * centre, and the host must allow outgoing connections on port 587.
 */
declare(strict_types=1);

defined('LENITY') || exit;

return [
    'mail' => [
        'transport' => 'smtp',
        'smtp' => [
            'host'       => 'smtp.office365.com',
            'port'       => 587,
            'encryption' => 'tls',
            'username'   => 'laura@lenitymanagement.com',
            'password'   => 'mailbox-password-here',
        ],
    ],
];
