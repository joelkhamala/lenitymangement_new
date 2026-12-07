# Lenity Management website

PHP 8.1+ site with clean URLs (`/about`, `/services`, `/contact`) and a
server-side contact form that emails enquiries to laura@lenitymanagement.com.

## Structure

| Path | Purpose |
|---|---|
| `index.php`, `about.php`, `services.php`, `contact.php`, `404.php` | Pages: per-page settings (`$page`) + page content |
| `includes/header.php`, `includes/footer.php` | Shared `<head>`, SEO tags, loader, navigation, footer |
| `includes/schema.php` | schema.org structured data |
| `includes/config.php` | Defaults (recipient, sender, mail transport, rate limit) |
| `includes/mailer.php`, `contact-submit.php` | Contact form handler (PHPMailer) |
| `assets/js/contact-form.js` | In-page form submission |
| `.htaccess` | Clean URLs, 301s from old `.html` URLs, blocks internal folders, caching/security headers |

## Deploy (Apache or LiteSpeed shared hosting, e.g. cPanel)

1. Run `composer install --no-dev` (creates `vendor/`).
2. Upload everything **except** `.git/`, `.claude/` and `storage/` to the site's web root (`public_html`).
3. Configure mail (see below), then send a test from `/contact`.
4. In Google Search Console, resubmit `https://lenitymanagement.com/sitemap.xml`.

## Mail setup on Vercel (Resend)

Vercel has no mail server, so the form sends through Resend's SMTP service.

1. Create a Resend account and add the domain `lenitymanagement.com` under **Domains**.
2. In GoDaddy DNS, add the records Resend shows: a DKIM `TXT` record
   (`resend._domainkey`) plus an `MX` and an SPF `TXT` record on the `send` subdomain.
   The root domain's MX and SPF stay as they are, so Microsoft 365 mail is unaffected.
   Wait until Resend shows the domain as **Verified**. DKIM lets the messages pass the domain's
   `p=reject` DMARC policy.
3. In Resend, create an API key with **Sending access** for that domain.
4. In Vercel, go to **Settings → Environment Variables** and add these for Production (and Preview if wanted):

   | Name | Value |
   |---|---|
   | `LENITY_SMTP_HOST` | `smtp.resend.com` |
   | `LENITY_SMTP_PORT` | `465` |
   | `LENITY_SMTP_ENCRYPTION` | `ssl` |
   | `LENITY_SMTP_USERNAME` | `resend` |
   | `LENITY_SMTP_PASSWORD` | the API key (mark it **Sensitive**) |
   | `LENITY_MAIL_FROM` | optional, e.g. `website@lenitymanagement.com`; defaults to `laura@lenitymanagement.com` |

5. Redeploy, because environment variables apply only to new deployments. Then send a test from `/contact`.

If sending fails, Vercel's **Logs** show the reason; search for `Contact form`.

## Mail setup on cPanel

The website is on GoDaddy cPanel hosting. Laura's inbox is **Microsoft 365**,
not cPanel: the domain's MX points to `*.mail.protection.outlook.com`. The domain
has a strict DMARC policy (`p=reject`), so mail that fails SPF/DKIM is refused,
not sent to spam.

**Default: cPanel mail. No configuration file is needed.**

1. In cPanel, open **Email → Email Routing**, select lenitymanagement.com and
   choose **Remote Mail Exchanger**. With the default *Local* setting, cPanel
   stores enquiries in a cPanel mailbox nobody reads, and they never reach
   Microsoft 365.
2. Send a test from `/contact` and check Laura's inbox and junk folder.
3. If nothing arrives, check whether Laura received a bounce report ("Undeliverable"
   or "rejected by DMARC"), and look in cPanel's **Track Delivery** and **Errors** logs.

The form sends as laura@lenitymanagement.com, which passes SPF when GoDaddy
routes it through its mail relays (GoDaddy's normal setup). The web server's own
IP (198.12.238.130) is not in the domain's SPF record. If cPanel sends from that
IP directly, Microsoft 365 rejects the message.

**Fallback: send through Microsoft 365.** Copy
`includes/config.local.example.php` to `includes/config.local.php` on the server
and enter Laura's mailbox password. You can also set the `LENITY_MAIL_TRANSPORT`,
`LENITY_SMTP_HOST`, `LENITY_SMTP_PORT`, `LENITY_SMTP_ENCRYPTION`,
`LENITY_SMTP_USERNAME` and `LENITY_SMTP_PASSWORD` environment variables instead.
This only works if Authenticated SMTP is enabled for the mailbox in the
Microsoft 365 admin centre, and if the host allows outgoing connections on port 587.

`config.local.php` is git-ignored. Never commit passwords.

If a submission fails, the visitor is shown Laura's email address and the
reason is written to the PHP error log. The site cannot detect mail that the
mail server accepts but Microsoft 365 later rejects, so always send a test
after any change.

## Local development

`.claude/launch.json` starts XAMPP's Apache on http://localhost:8766 with
`.htaccess` enabled. It sets `LENITY_MAIL_TRANSPORT=log`, so messages are
written to `storage/mail/` instead of being sent.
