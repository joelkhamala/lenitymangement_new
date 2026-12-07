<?php
/**
 * Page header: <head>, loader, utility bar and navigation. Opens <main>.
 *
 * Expects $page (array) with: id, path, title, description, image, image_alt.
 * Optional: robots, schema_type, breadcrumb, services, body_class,
 * utility_links [[href, label, active?], ...], cta_href, scripts.
 */
declare(strict_types=1);

defined('LENITY') || exit;

require_once __DIR__ . '/schema.php';

$email = (string) config('mail.to');
$canonical = site_url($page['path']);
$ogImage = site_url($page['image']);
[$ogW, $ogH] = image_size($page['image']);
$robots = $page['robots'] ?? 'index, follow, max-image-preview:large, max-snippet:-1';
$bodyClass = $page['body_class'] ?? 'selection:bg-accent/30 selection:text-primary';
$ctaHref = $page['cta_href'] ?? '/contact';

$nav = [
    'home'     => ['/', 'Home'],
    'about'    => ['/about', 'About'],
    'services' => ['/services', 'Services'],
    'contact'  => ['/contact', 'Contact'],
];
?>
<!DOCTYPE html><html lang="en" class="scroll-smooth"><head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= e($page['title']) ?></title>
  <meta name="description" content="<?= e($page['description']) ?>">
  <meta name="robots" content="<?= e($robots) ?>">
<?php if (empty($page['robots'])): ?>
  <link rel="canonical" href="<?= e($canonical) ?>">
<?php endif; ?>
  <meta name="theme-color" content="#142B3B">
  <meta name="author" content="Lenity Management">
  <meta property="og:type" content="website">
  <meta property="og:site_name" content="Lenity Management">
  <meta property="og:locale" content="en_GB">
  <meta property="og:title" content="<?= e($page['title']) ?>">
  <meta property="og:description" content="<?= e($page['description']) ?>">
  <meta property="og:url" content="<?= e($canonical) ?>">
  <meta property="og:image" content="<?= e($ogImage) ?>">
  <meta property="og:image:width" content="<?= $ogW ?>">
  <meta property="og:image:height" content="<?= $ogH ?>">
  <meta property="og:image:alt" content="<?= e($page['image_alt']) ?>">
  <meta name="twitter:card" content="summary_large_image">
  <meta name="twitter:title" content="<?= e($page['title']) ?>">
  <meta name="twitter:description" content="<?= e($page['description']) ?>">
  <meta name="twitter:image" content="<?= e($ogImage) ?>">
  <meta name="twitter:image:alt" content="<?= e($page['image_alt']) ?>">
  <link rel="icon" type="image/png" href="/assets/lenity-favicon.png">
  <link rel="apple-touch-icon" href="/assets/lenity-favicon.png">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link rel="preload" as="image" href="/<?= e(ltrim($page['image'], '/')) ?>" fetchpriority="high">
<?php if (empty($page['robots'])): ?>
  <script type="application/ld+json">
<?= page_schema_json($page) ?>

  </script>
<?php endif; ?>
  <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
  <script id="tailwind-config">/** @type {import('tailwindcss').Config} */
globalThis.tailwind = globalThis.tailwind || {};
globalThis.tailwind.config = {
  darkMode: 'class',
  theme: {
    extend: {
      colors: {
        'deep-navy': '#142B3B',
        'midnight-blue': '#1C3B50',
        'muted-teal': '#3F7775',
        'soft-sage': '#DCE8E2',
        'warm-ivory': '#F7F6F1',
        'pure-white': '#FFFFFF',
        'champagne': '#C7A878',
        'slate': '#65737D',
        'border': '#E4E9E7',
        'primary': '#142B3B',
        'on-primary': '#FFFFFF',
        'primary-container': '#1C3B50',
        'on-primary-container': '#FFFFFF',
        'secondary': '#3F7775',
        'on-secondary': '#FFFFFF',
        'secondary-container': '#DCE8E2',
        'on-secondary-container': '#142B3B',
        'accent': '#C7A878',
        'on-accent': '#142B3B',
        'background': '#F7F6F1',
        'on-background': '#142B3B',
        'surface': '#FFFFFF',
        'on-surface': '#142B3B',
        'surface-variant': '#F7F6F1',
        'on-surface-variant': '#65737D',
        'outline': '#E4E9E7',
        'error': '#B3261E',
        'on-error': '#FFFFFF',
        'success': '#2E6B5E',
        'on-success': '#FFFFFF',
      },
      borderRadius: {
        'sm': '8px',
        'DEFAULT': '12px',
        'md': '12px',
        'lg': '16px',
        'xl': '24px',
        'full': '9999px',
      },
      spacing: {
        'gutter-xs': '4px',
        'gutter-sm': '8px',
        'gutter-md': '16px',
        'gutter-lg': '24px',
        'gutter-xl': '32px',
        'section': '64px',
        'page-margin': '24px',
      },
      fontFamily: {
        'display': ['"DM Serif Display"', 'sans-serif'],
        'headline': ['"DM Serif Display"', 'sans-serif'],
        'title': ['"DM Sans"', 'sans-serif'],
        'body': ['"DM Sans"', 'sans-serif'],
        'label': ['"DM Sans"', 'sans-serif'],
      },
      fontSize: {
        'display-lg': ['60px', { lineHeight: '68px', letterSpacing: '-0.5px', fontWeight: '400' }],
        'display-lg-mobile': ['32px', { lineHeight: '38px', letterSpacing: '-0.25px', fontWeight: '400' }],
        'headline-lg': ['40px', { lineHeight: '48px', letterSpacing: '-0.25px', fontWeight: '400' }],
        'headline-lg-mobile': ['30px', { lineHeight: '36px', letterSpacing: '-0.15px', fontWeight: '400' }],
        'headline-md': ['28px', { lineHeight: '36px', fontWeight: '400' }],
        'title-lg': ['22px', { lineHeight: '28px', fontWeight: '400' }],
        'title-md': ['18px', { lineHeight: '26px', fontWeight: '600' }],
        'body-lg': ['18px', { lineHeight: '30px', fontWeight: '400' }],
        'body-md': ['16px', { lineHeight: '26px', fontWeight: '400' }],
        'label-lg': ['14px', { lineHeight: '20px', fontWeight: '500' }],
        'label-sm': ['12px', { lineHeight: '16px', letterSpacing: '1.2px', fontWeight: '600' }],
      },
      transitionDuration: {
        'state-change': '180ms',
        'card-hover': '220ms',
        'surface-enter': '250ms',
        'surface-exit': '150ms',
      },
      transitionDelay: {
        'state-change': '0ms',
        'card-hover': '0ms',
        'surface-enter': '0ms',
        'surface-exit': '0ms',
      },
      transitionTimingFunction: {
        'state-change': 'ease-out',
        'card-hover': 'cubic-bezier(0.2, 0, 0, 1)',
        'surface-enter': 'cubic-bezier(0.2, 0, 0, 1)',
        'surface-exit': 'cubic-bezier(0.3, 0, 1, 1)',
      },
    },
  },
};
if (typeof module !== 'undefined') module.exports = globalThis.tailwind.config;
</script>
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,400..700;1,9..40,400..700&amp;family=DM+Serif+Display:ital@0;1&amp;display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=block" rel="stylesheet">
  <style>
    .material-symbols-outlined, .material-symbols-rounded, .material-symbols-sharp, .material-icons {
      display: inline-block; width: 1em; height: 1em; line-height: 1 !important;
      box-sizing: content-box; overflow: hidden; white-space: nowrap; direction: ltr; vertical-align: middle;
    }
    @media (prefers-reduced-motion: reduce) {
      *, *::before, *::after { transition-duration: 0.01ms !important; animation-duration: 0.01ms !important; }
    }

    /* Page loader */
    html.is-loading { overflow: hidden; }
    #page-loader {
      position: fixed; inset: 0; z-index: 9999;
      display: flex; flex-direction: column; align-items: center; justify-content: center; gap: 28px;
      background: #F7F6F1;
      transition: opacity 400ms ease, visibility 400ms ease;
    }
    #page-loader.is-hidden { opacity: 0; visibility: hidden; pointer-events: none; }
    #page-loader img { width: 180px; height: auto; animation: loader-breathe 1.8s ease-in-out infinite; }
    #page-loader .loader-track {
      position: relative; width: 160px; height: 3px; overflow: hidden;
      background: #E4E9E7; border-radius: 9999px;
    }
    #page-loader .loader-bar {
      position: absolute; top: 0; left: 0; height: 100%; width: 40%;
      background: #C7A878; border-radius: 9999px;
      animation: loader-slide 1.2s cubic-bezier(0.4, 0, 0.2, 1) infinite;
    }
    #page-loader .loader-sr {
      position: absolute; width: 1px; height: 1px; padding: 0; margin: -1px;
      overflow: hidden; clip: rect(0, 0, 0, 0); white-space: nowrap; border: 0;
    }
    @keyframes loader-slide { 0% { transform: translateX(-100%); } 100% { transform: translateX(250%); } }
    @keyframes loader-breathe { 0%, 100% { opacity: 1; } 50% { opacity: 0.7; } }
    @media (prefers-reduced-motion: reduce) {
      #page-loader img, #page-loader .loader-bar { animation: none; }
      #page-loader .loader-bar { width: 100%; }
    }
  </style>
  <noscript><style>#page-loader { display: none !important; } html.is-loading { overflow: auto; }</style></noscript>
</head>
<body class="bg-surface text-on-surface font-body antialiased <?= e($bodyClass) ?>">
  <!-- Page Loader -->
  <div id="page-loader" role="status" aria-live="polite">
    <img src="/assets/lenity-logo.png" alt="" width="300" height="102" decoding="async">
    <div class="loader-track" aria-hidden="true"><div class="loader-bar"></div></div>
    <span class="loader-sr">Loading Lenity Management&hellip;</span>
  </div>
  <script>
    (function () {
      var root = document.documentElement;
      var loader = document.getElementById('page-loader');
      if (!loader) return;
      root.classList.add('is-loading');
      var done = false;
      function hide() {
        if (done) return;
        done = true;
        root.classList.remove('is-loading');
        loader.classList.add('is-hidden');
        loader.setAttribute('aria-hidden', 'true');
        window.setTimeout(function () {
          if (loader.parentNode) loader.parentNode.removeChild(loader);
        }, 450);
      }
      if (document.readyState === 'complete') {
        hide();
      } else {
        window.addEventListener('load', hide, { once: true });
        // Never block the page if a resource stalls.
        window.setTimeout(hide, 5000);
      }
      // Restored from the back/forward cache: make sure it stays hidden.
      window.addEventListener('pageshow', function (e) { if (e.persisted) hide(); });
    })();
  </script>
  <div class="min-h-screen flex flex-col">

    <!-- Top Utility Bar -->
    <div class="hidden md:block bg-background border-b border-outline">
      <div class="max-w-7xl mx-auto px-page-margin flex items-center justify-between">
        <div class="flex items-center gap-gutter-lg py-gutter-xs">
<?php foreach ($page['utility_links'] ?? [] as $link): ?>
          <a href="<?= e($link[0]) ?>" class="font-label text-label-lg transition-colors duration-state-change <?= !empty($link[2]) ? 'text-primary underline underline-offset-4' : 'text-on-surface-variant hover:text-primary' ?>"><?= e($link[1]) ?></a>
<?php endforeach; ?>
        </div>
        <div class="flex items-center gap-gutter-lg bg-primary text-on-primary px-gutter-lg py-gutter-xs rounded-bl-lg">
          <a href="mailto:<?= e($email) ?>" class="inline-flex items-center gap-gutter-xs font-label text-label-lg text-on-primary hover:underline">
            <span class="material-symbols-outlined text-[16px] text-accent" aria-hidden="true">mail</span>
            <span><?= e($email) ?></span>
          </a>
          <span class="text-on-primary/40" aria-hidden="true">|</span>
          <span class="inline-flex items-center gap-gutter-xs font-label text-label-lg text-on-primary">
            <span class="material-symbols-outlined text-[16px] text-accent" aria-hidden="true">public</span>
            <span>Global Operations</span>
          </span>
        </div>
      </div>
    </div>

    <!-- Main Sticky Navigation -->
    <header class="sticky top-0 z-40 bg-surface/95 backdrop-blur-md border-b border-outline shadow-sm">
      <div class="max-w-7xl mx-auto px-page-margin h-20 flex items-center justify-between gap-gutter-lg">
        <a href="/" class="flex items-center gap-gutter-sm focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary rounded-md p-gutter-xs">
          <img src="/assets/lenity-logo.png" alt="Lenity Management Services" width="300" height="102" class="h-12 w-auto shrink-0" decoding="async">
        </a>

        <nav aria-label="Primary navigation" class="hidden md:flex items-center gap-gutter-xl">
<?php foreach ($nav as $id => [$href, $label]): ?>
<?php if ($id === $page['id']): ?>
          <a href="<?= $href ?>" aria-current="page" class="font-label text-label-lg text-primary border-b-2 border-accent py-1"><?= $label ?></a>
<?php else: ?>
          <a href="<?= $href ?>" class="font-label text-label-lg text-on-surface-variant hover:text-primary transition-colors duration-state-change py-1"><?= $label ?></a>
<?php endif; ?>
<?php endforeach; ?>
        </nav>

        <div class="flex items-center gap-gutter-sm">
          <a href="<?= e($ctaHref) ?>" class="hidden md:inline-flex items-center justify-center min-h-[44px] px-gutter-lg py-gutter-sm bg-primary text-on-primary rounded-full font-label text-label-lg transition-colors duration-state-change ease-state-change hover:bg-primary-container focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary focus-visible:ring-offset-2">
            <span>Schedule a Consultation</span>
          </a>

          <button id="mobile-menu-toggle" class="md:hidden inline-flex items-center justify-center w-[44px] h-[44px] bg-surface text-primary border border-outline rounded-md transition-colors duration-state-change ease-state-change hover:bg-background focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary focus-visible:ring-offset-2" type="button" aria-label="Open navigation menu" aria-expanded="false" aria-controls="mobile-menu">
            <span class="material-symbols-outlined text-[22px]" aria-hidden="true">menu</span>
          </button>
        </div>
      </div>

      <!-- Mobile Slide-Down Menu -->
      <div id="mobile-menu" class="hidden md:hidden border-t border-outline bg-surface px-page-margin py-gutter-lg">
        <nav aria-label="Mobile navigation" class="flex flex-col gap-gutter-md">
<?php foreach ($nav as $id => [$href, $label]): ?>
<?php if ($id === $page['id']): ?>
          <a href="<?= $href ?>" aria-current="page" class="font-label text-label-lg text-primary py-gutter-xs"><?= $label ?></a>
<?php else: ?>
          <a href="<?= $href ?>" class="font-label text-label-lg text-on-surface-variant py-gutter-xs"><?= $label ?></a>
<?php endif; ?>
<?php endforeach; ?>
          <a href="<?= e($ctaHref) ?>" class="inline-flex items-center justify-center min-h-[44px] px-gutter-lg py-gutter-sm bg-primary text-on-primary rounded-full font-label text-label-lg mt-gutter-xs">
            <span>Schedule a Consultation</span>
          </a>
        </nav>
      </div>
    </header>

    <main id="top" class="flex-1">
