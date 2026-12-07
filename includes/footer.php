<?php
/**
 * Page footer: closes <main>, renders the site footer and scripts.
 */
declare(strict_types=1);

defined('LENITY') || exit;

$email = (string) config('mail.to');
?>
    </main>

    <!-- Footer Shell -->
    <footer class="bg-primary text-on-primary">
      <div class="max-w-7xl mx-auto px-page-margin py-12 grid grid-cols-1 md:grid-cols-12 gap-gutter-xl">
        <div class="md:col-span-5 flex flex-col gap-gutter-sm">
          <div class="flex items-center gap-gutter-sm">
            <img src="/assets/lenity-logo-reverse.png" alt="Lenity Management Services" width="300" height="102" class="h-14 w-auto shrink-0" loading="lazy" decoding="async">
          </div>
          <p class="font-body text-body-md text-on-primary/80 max-w-sm">
            Trusted international management consultancy supporting professional associations, member-governed communities, and mission-driven organisations.
          </p>
        </div>

        <div class="md:col-span-3 flex flex-col gap-gutter-sm">
          <span class="font-label text-label-sm uppercase text-accent">Navigation</span>
          <nav aria-label="Footer navigation" class="flex flex-col gap-gutter-xs">
            <a href="/" class="font-body text-body-md text-on-primary/85 hover:text-on-primary transition-colors">Home</a>
            <a href="/about" class="font-body text-body-md text-on-primary/85 hover:text-on-primary transition-colors">About</a>
            <a href="/services" class="font-body text-body-md text-on-primary/85 hover:text-on-primary transition-colors">Services</a>
            <a href="/contact" class="font-body text-body-md text-on-primary/85 hover:text-on-primary transition-colors">Contact</a>
          </nav>
        </div>

        <div class="md:col-span-4 flex flex-col gap-gutter-sm">
          <span class="font-label text-label-sm uppercase text-accent">Get In Touch</span>
          <a href="mailto:<?= e($email) ?>" class="font-body text-body-md text-on-primary/90 hover:text-on-primary underline underline-offset-4">
            <?= e($email) ?>
          </a>
          <p class="font-body text-body-md text-on-primary/80">Global Operations</p>
        </div>
      </div>

      <div class="border-t border-primary-container">
        <div class="max-w-7xl mx-auto px-page-margin py-gutter-md flex items-center justify-center">
          <p class="font-label text-label-lg text-on-primary/75 text-center">
            © <?= date('Y') ?> Lenity Management. All rights reserved.
          </p>
        </div>
      </div>
    </footer>

  </div>

  <script>
    (function () {
      var btn = document.getElementById('mobile-menu-toggle');
      var menu = document.getElementById('mobile-menu');
      if (btn && menu) {
        btn.addEventListener('click', function () {
          var isHidden = menu.classList.contains('hidden');
          menu.classList.toggle('hidden', !isHidden);
          btn.setAttribute('aria-expanded', String(isHidden));
        });
      }
    })();
  </script>
<?php foreach ($page['scripts'] ?? [] as $script): ?>
  <script src="<?= e($script) ?>" defer></script>
<?php endforeach; ?>
</body></html>
