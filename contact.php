<?php
declare(strict_types=1);

require __DIR__ . '/includes/bootstrap.php';

$page = [
    'id'          => 'contact',
    'path'        => '/contact',
    'title'       => 'Contact Lenity Management | Schedule a Consultation',
    'description' => 'Get in touch with Lenity Management to discuss governance, administration or member engagement support for your association or organisation.',
    'image'       => 'assets/images/conference-room.jpg',
    'image_alt'   => 'Bright, modern conference room ready for a consultation',
    'schema_type' => 'ContactPage',
    'breadcrumb'  => 'Contact',
    'cta_href'    => '#contact-form',
    'utility_links' => [
        ['/about', 'About'],
        ['/services', 'Services'],
        ['#contact-details', 'Direct Contact'],
        ['#contact-form', 'Send Inquiry', true],
    ],
    'scripts' => ['/assets/js/contact-form.js'],
];

require __DIR__ . '/includes/header.php';
?>

      <!-- A. Contact Hero -->
      <section class="relative overflow-hidden min-h-[360px] lg:min-h-[400px] flex items-center justify-center">
        <img src="/assets/images/conference-room.jpg" alt="Bright, modern conference room ready for a consultation" class="absolute inset-0 w-full h-full object-cover" width="1920" height="1280" fetchpriority="high" decoding="async">
        <div class="absolute inset-0 bg-primary/85" aria-hidden="true"></div>
        <div class="relative z-10 max-w-4xl mx-auto px-page-margin py-section text-center flex flex-col items-center gap-gutter-md">
          <span class="font-label text-label-sm uppercase text-on-primary tracking-widest">CONTACT LENITY MANAGEMENT</span>
          <h1 class="font-display text-display-lg-mobile lg:text-display-lg text-on-primary text-balance">
            Let&#39;s start a conversation.
          </h1>
          <p class="font-body text-body-lg text-on-primary text-pretty max-w-2xl">
            Whether you are strengthening an established organisation or building the systems for what comes next, we would be glad to hear from you.
          </p>
        </div>
      </section>

      <!-- B & C. 50/50 Split: Verified Contact Card + Accessible Contact Form -->
      <section class="bg-surface py-section border-b border-outline">
        <div class="max-w-7xl mx-auto px-page-margin grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-start">

          <!-- B. Contact Information -->
          <div id="contact-details" class="lg:col-span-5 flex flex-col gap-gutter-lg">
            <article class="bg-primary text-on-primary rounded-xl p-gutter-xl shadow-md flex flex-col gap-gutter-lg">
              <div class="flex flex-col gap-gutter-xs">
                <span class="font-label text-label-sm uppercase text-accent">DIRECT CONTACT</span>
                <h2 class="font-headline text-headline-md text-on-primary">
                  Reach our team directly
                </h2>
                <p class="font-body text-body-md text-on-primary/85">
                  Share a few details about your association or community, and we will follow up to arrange a conversation.
                </p>
              </div>

              <div class="flex flex-col gap-gutter-md pt-gutter-md border-t border-primary-container">
                <div class="flex items-start gap-gutter-md">
                  <div class="w-11 h-11 rounded-full bg-accent text-on-accent flex items-center justify-center shrink-0">
                    <span class="material-symbols-outlined text-[20px]" aria-hidden="true">mail</span>
                  </div>
                  <div>
                    <span class="font-label text-label-sm uppercase text-accent block">Email</span>
                    <a href="mailto:laura@lenitymanagement.com" class="font-body text-body-lg text-on-primary hover:underline underline-offset-4">
                      laura@lenitymanagement.com
                    </a>
                  </div>
                </div>

                <div class="flex items-start gap-gutter-md">
                  <div class="w-11 h-11 rounded-full bg-accent text-on-accent flex items-center justify-center shrink-0">
                    <span class="material-symbols-outlined text-[20px]" aria-hidden="true">public</span>
                  </div>
                  <div>
                    <span class="font-label text-label-sm uppercase text-accent block">Operations</span>
                    <p class="font-body text-body-lg text-on-primary">Global Operations</p>
                  </div>
                </div>
              </div>
            </article>

            <div class="bg-background border border-outline rounded-xl p-gutter-xl flex flex-col gap-gutter-xs">
              <h3 class="font-headline text-title-lg text-primary">How we begin</h3>
              <p class="font-body text-body-md text-on-surface-variant text-pretty">
                Every partnership starts with listening—understanding your governance structure, board priorities, and member needs before recommending practical next steps.
              </p>
            </div>
          </div>

          <!-- C. Contact Form -->
          <div id="contact-form" class="lg:col-span-7 bg-background border border-outline rounded-xl p-gutter-xl">
            <div class="mb-gutter-lg">
              <h2 class="font-headline text-headline-md text-primary mb-gutter-xs">
                Send us a message
              </h2>
              <p class="font-body text-body-md text-on-surface-variant">
                Fields marked with <span class="text-error font-semibold">*</span> are required.
              </p>
            </div>

            <form id="lenity-contact-form" data-contact-form action="/contact-submit" method="POST" class="flex flex-col gap-gutter-md">
              <input type="hidden" name="form" value="contact">
              <div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md">
                <label class="flex flex-col gap-gutter-xs">
                  <span class="font-label text-label-lg text-on-surface">First name <span class="text-error" aria-hidden="true">*</span></span>
                  <input id="first-name" name="firstName" type="text" required maxlength="100" autocomplete="given-name" placeholder="Enter your first name" class="min-h-[44px] w-full rounded-md border border-outline bg-surface px-gutter-md py-gutter-sm font-body text-body-md text-on-surface placeholder:text-on-surface-variant/70 focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/25">
                </label>

                <label class="flex flex-col gap-gutter-xs">
                  <span class="font-label text-label-lg text-on-surface">Last name <span class="text-error" aria-hidden="true">*</span></span>
                  <input id="last-name" name="lastName" type="text" required maxlength="100" autocomplete="family-name" placeholder="Enter your last name" class="min-h-[44px] w-full rounded-md border border-outline bg-surface px-gutter-md py-gutter-sm font-body text-body-md text-on-surface placeholder:text-on-surface-variant/70 focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/25">
                </label>
              </div>

              <label class="flex flex-col gap-gutter-xs">
                <span class="font-label text-label-lg text-on-surface">Email <span class="text-error" aria-hidden="true">*</span></span>
                <input id="email" name="email" type="email" required maxlength="254" autocomplete="email" inputmode="email" placeholder="you@organisation.org" class="min-h-[44px] w-full rounded-md border border-outline bg-surface px-gutter-md py-gutter-sm font-body text-body-md text-on-surface placeholder:text-on-surface-variant/70 focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/25">
              </label>

              <label class="flex flex-col gap-gutter-xs">
                <span class="font-label text-label-lg text-on-surface">Subject <span class="text-error" aria-hidden="true">*</span></span>
                <input id="subject" name="subject" type="text" required maxlength="200" placeholder="Governance, administration, or general inquiry" class="min-h-[44px] w-full rounded-md border border-outline bg-surface px-gutter-md py-gutter-sm font-body text-body-md text-on-surface placeholder:text-on-surface-variant/70 focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/25">
              </label>

              <label class="flex flex-col gap-gutter-xs">
                <span class="font-label text-label-lg text-on-surface">Message <span class="text-error" aria-hidden="true">*</span></span>
                <textarea id="message" name="message" rows="5" required maxlength="5000" placeholder="Tell us a little about your organisation and how we can help..." class="w-full rounded-md border border-outline bg-surface px-gutter-md py-gutter-sm font-body text-body-md text-on-surface placeholder:text-on-surface-variant/70 focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/25"></textarea>
              </label>

              <!-- Honeypot field for spam protection without inconveniencing users -->
              <div class="hidden" aria-hidden="true">
                <label>Leave this field blank <input type="checkbox" name="botcheck" tabindex="-1" autocomplete="off"></label>
              </div>

              <?= form_feedback('contact') ?>

              <div class="pt-gutter-xs flex flex-col sm:flex-row sm:items-center justify-between gap-gutter-md">
                <button type="submit" class="inline-flex items-center justify-center min-h-[44px] px-gutter-xl py-gutter-sm bg-primary text-on-primary rounded-full font-label text-label-lg transition-colors duration-state-change ease-state-change hover:bg-primary-container focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary focus-visible:ring-offset-2">
                  <span>Send Message</span>
                </button>
                <span class="font-label text-label-lg text-on-surface-variant">
                  Or email <a href="mailto:laura@lenitymanagement.com" class="text-primary underline underline-offset-4">laura@lenitymanagement.com</a>
                </span>
              </div>
            </form>
          </div>

        </div>
      </section>

<?php require __DIR__ . '/includes/footer.php'; ?>
