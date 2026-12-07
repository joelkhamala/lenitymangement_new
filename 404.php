<?php
declare(strict_types=1);

require __DIR__ . '/includes/bootstrap.php';

http_response_code(404);

$page = [
    'id'          => '404',
    'path'        => '/404',
    'title'       => 'Page Not Found | Lenity Management',
    'description' => 'The page you were looking for could not be found.',
    'image'       => 'assets/images/conference-room.jpg',
    'image_alt'   => 'Bright, modern conference room',
    'robots'      => 'noindex, follow',
    'utility_links' => [
        ['/about', 'About'],
        ['/services', 'Services'],
        ['/contact', 'Contact'],
    ],
];

require __DIR__ . '/includes/header.php';
?>
      <section class="bg-background py-section">
        <div class="max-w-3xl mx-auto px-page-margin flex flex-col items-center text-center gap-gutter-lg">
          <span class="font-label text-label-sm uppercase text-primary">Error 404</span>
          <h1 class="font-display text-display-lg-mobile lg:text-display-lg text-primary text-balance">This page could not be found.</h1>
          <p class="font-body text-body-lg text-on-surface-variant text-pretty max-w-xl">
            The link may be out of date or the page may have moved. Try one of the pages below, or get in touch and we will help.
          </p>
          <div class="flex flex-wrap items-center justify-center gap-gutter-md">
            <a href="/" class="inline-flex items-center justify-center min-h-[44px] px-gutter-xl py-gutter-sm bg-primary text-on-primary rounded-full font-label text-label-lg transition-colors duration-state-change ease-state-change hover:bg-primary-container focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary focus-visible:ring-offset-2">
              <span>Back to Home</span>
            </a>
            <a href="/contact" class="inline-flex items-center justify-center min-h-[44px] px-gutter-xl py-gutter-sm bg-surface text-primary border border-outline rounded-full font-label text-label-lg transition-colors duration-state-change ease-state-change hover:bg-background focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary focus-visible:ring-offset-2">
              <span>Contact Us</span>
            </a>
          </div>
        </div>
      </section>
<?php require __DIR__ . '/includes/footer.php'; ?>
