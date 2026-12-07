<?php
/**
 * Outgoing mail for the contact forms (PHPMailer).
 */
declare(strict_types=1);

defined('LENITY') || exit;

use PHPMailer\PHPMailer\Exception as MailException;
use PHPMailer\PHPMailer\PHPMailer;

/**
 * Send a plain-text enquiry to the site inbox.
 *
 * @throws RuntimeException when the message cannot be handed to the mail server.
 */
function send_enquiry(string $subject, string $body, string $replyEmail, string $replyName): void
{
    $autoload = LENITY_ROOT . '/vendor/autoload.php';
    if (!is_file($autoload)) {
        throw new RuntimeException('vendor/autoload.php missing: run "composer install --no-dev".');
    }
    require_once $autoload;

    $transport = (string) config('mail.transport', 'mail');

    if ($transport === 'log') {
        log_enquiry($subject, $body, $replyEmail, $replyName);
        return;
    }

    $mail = new PHPMailer(true);
    try {
        $mail->CharSet = PHPMailer::CHARSET_UTF8;
        $mail->Encoding = PHPMailer::ENCODING_QUOTED_PRINTABLE;

        if ($transport === 'smtp') {
            $mail->isSMTP();
            $mail->Host = (string) config('mail.smtp.host');
            $mail->Port = (int) config('mail.smtp.port', 587);
            $mail->Timeout = (int) config('mail.smtp.timeout', 15);
            $mail->SMTPAuth = config('mail.smtp.username') !== '';
            $mail->Username = (string) config('mail.smtp.username');
            $mail->Password = (string) config('mail.smtp.password');
            $mail->SMTPSecure = config('mail.smtp.encryption') === 'ssl'
                ? PHPMailer::ENCRYPTION_SMTPS
                : PHPMailer::ENCRYPTION_STARTTLS;
            if ($mail->Host === '') {
                throw new RuntimeException('mail.smtp.host is not configured.');
            }
        } else {
            $mail->isMail();
        }

        $mail->setFrom((string) config('mail.from'), (string) config('mail.from_name'));
        $mail->addAddress((string) config('mail.to'), (string) config('mail.to_name'));
        $mail->addReplyTo($replyEmail, $replyName);
        $mail->Subject = $subject;
        $mail->Body = $body;
        $mail->isHTML(false);

        $mail->send();
    } catch (MailException $e) {
        throw new RuntimeException('Mail transport failed: ' . $mail->ErrorInfo, 0, $e);
    }
}

/** Development transport: store the message on disk instead of sending it. */
function log_enquiry(string $subject, string $body, string $replyEmail, string $replyName): void
{
    $dir = LENITY_ROOT . '/storage/mail';
    if (!is_dir($dir) && !mkdir($dir, 0770, true) && !is_dir($dir)) {
        throw new RuntimeException('Cannot create ' . $dir);
    }
    $file = $dir . '/' . gmdate('Ymd-His') . '-' . bin2hex(random_bytes(4)) . '.txt';
    $content = 'To: ' . config('mail.to') . "\n"
        . 'From: ' . config('mail.from_name') . ' <' . config('mail.from') . ">\n"
        . 'Reply-To: ' . $replyName . ' <' . $replyEmail . ">\n"
        . 'Subject: ' . $subject . "\n\n"
        . $body;
    if (file_put_contents($file, $content, LOCK_EX) === false) {
        throw new RuntimeException('Cannot write ' . $file);
    }
}
