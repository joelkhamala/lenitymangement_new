<?php
declare(strict_types=1);

require __DIR__ . '/includes/bootstrap.php';

$page = [
    'id'          => 'about',
    'path'        => '/about',
    'title'       => 'About Lenity Management | Our Mission & Approach',
    'description' => 'How Lenity Management partners with boards, committees, members and residents to build resilient, well-governed organisations through trust and transparency.',
    'image'       => 'assets/images/boardroom-leader-presenting.jpg',
    'image_alt'   => 'Leader presenting to board members seated around a conference table',
    'schema_type' => 'AboutPage',
    'breadcrumb'  => 'About',
    'utility_links' => [
        ['/about', 'About', true],
        ['/services', 'Services'],
        ['#approach', 'Our Approach'],
        ['#mission-vision', 'Mission'],
    ],
];

require __DIR__ . '/includes/header.php';
?>

      <!-- 1. Editorial Page Hero -->
      <section class="relative overflow-hidden min-h-[380px] lg:min-h-[440px] flex items-center justify-center">
        <img src="/assets/images/boardroom-leader-presenting.jpg" alt="Leader presenting to board members seated around a conference table" class="absolute inset-0 w-full h-full object-cover" width="1920" height="1280" fetchpriority="high" decoding="async">
        <div class="absolute inset-0 bg-primary/85" aria-hidden="true"></div>
        <div class="relative z-10 max-w-4xl mx-auto px-page-margin py-section text-center flex flex-col items-center gap-gutter-md">
          <span class="font-label text-label-sm uppercase text-on-primary tracking-widest">ABOUT LENITY MANAGEMENT</span>
          <h1 class="font-display text-display-lg-mobile lg:text-display-lg text-on-primary text-balance">
            Clarity through partnership.
          </h1>
          <p class="font-body text-body-lg text-on-primary text-pretty max-w-2xl">
            An international management consultancy partnering with boards, committees, members, and residents to build resilient, well-governed organisations.
          </p>
        </div>
      </section>

      <!-- 2. Asymmetric Editorial Story + Framed Photo & 3-Column Commitment Strip -->
      <section class="bg-surface py-section border-b border-outline">
        <div class="max-w-7xl mx-auto px-page-margin flex flex-col gap-gutter-xl">
          <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl lg:gap-12 items-center">
            <!-- Left 7 cols: Editorial Story -->
            <div class="lg:col-span-7 flex flex-col gap-gutter-md">
              <span class="font-label text-label-sm uppercase text-primary">WHO WE ARE</span>
              <h2 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-primary text-balance">
                Behind every well-run organisation is a trusted management partner.
              </h2>
              <div class="grid grid-cols-1 md:grid-cols-2 gap-gutter-lg pt-gutter-xs">
                <p class="font-body text-body-md text-on-surface-variant text-pretty">
                  Lenity Management Services is a professional management firm specialising in the administration and growth of professional associations, homeowners associations and member-governed communities.
                </p>
                <p class="font-body text-body-md text-on-surface-variant text-pretty">
                  We work behind the scenes to help governance structures function effectively, operations run smoothly and leadership teams make informed decisions—combining consultancy rigour with human warmth.
                </p>
              </div>
              <div class="pt-gutter-sm">
                <a href="/services" class="inline-flex items-center justify-center min-h-[44px] px-gutter-xl py-gutter-sm bg-primary text-on-primary rounded-full font-label text-label-lg transition-colors duration-state-change ease-state-change hover:bg-primary-container focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary focus-visible:ring-offset-2">
                  <span>Explore Our Services</span>
                </a>
              </div>
            </div>

            <!-- Right 5 cols: Framed Editorial Photo with Offset Champagne Accent -->
            <div class="lg:col-span-5 relative">
              <div class="absolute -bottom-3 -right-3 inset-0 border-2 border-accent rounded-xl -z-10" aria-hidden="true"></div>
              <div class="relative rounded-xl overflow-hidden shadow-md border border-outline bg-background">
                <img src="/assets/images/signing-documents.jpg" alt="Professionals reviewing and signing governance documents together" class="w-full h-[340px] lg:h-[380px] object-cover" width="1200" height="800" loading="lazy" decoding="async">
                <div class="bg-surface/95 backdrop-blur-md border border-pure-white/80 rounded-lg px-gutter-md py-gutter-sm shadow-md absolute bottom-4 left-4 right-4 sm:right-auto flex items-center gap-gutter-sm">
                  <span class="w-2.5 h-2.5 rounded-full bg-accent shrink-0" aria-hidden="true"></span>
                  <span class="font-label text-label-lg text-primary">People-focused consultancy</span>
                </div>
              </div>
            </div>
          </div>

          <!-- Stepped 3-Column Commitment Strip -->
          <div class="bg-background border border-outline rounded-xl p-gutter-xl grid grid-cols-1 md:grid-cols-3 gap-gutter-xl">
            <div class="border-t-2 border-accent pt-gutter-md flex flex-col gap-gutter-xs">
              <div class="flex items-center gap-gutter-sm mb-gutter-xs">
                <span class="material-symbols-outlined text-primary text-[22px]" aria-hidden="true">verified_user</span>
                <span class="font-label text-label-sm uppercase text-primary">01 • Integrity</span>
              </div>
              <h3 class="font-headline text-title-lg text-primary">Trust, integrity &amp; accountability</h3>
              <p class="font-body text-body-md text-on-surface-variant">
                Every decision, financial record, and board action is handled with ethical care and consistent follow-through.
              </p>
            </div>

            <div class="border-t-2 border-accent pt-gutter-md flex flex-col gap-gutter-xs">
              <div class="flex items-center gap-gutter-sm mb-gutter-xs">
                <span class="material-symbols-outlined text-primary text-[22px]" aria-hidden="true">account_balance</span>
                <span class="font-label text-label-sm uppercase text-primary">02 • Governance</span>
              </div>
              <h3 class="font-headline text-title-lg text-primary">Strong governance &amp; expertise</h3>
              <p class="font-body text-body-md text-on-surface-variant">
                Clear bylaws, structured meeting facilitation, and dependable administrative operations that support boards with confidence.
              </p>
            </div>

            <div class="border-t-2 border-accent pt-gutter-md flex flex-col gap-gutter-xs">
              <div class="flex items-center gap-gutter-sm mb-gutter-xs">
                <span class="material-symbols-outlined text-primary text-[22px]" aria-hidden="true">handshake</span>
                <span class="font-label text-label-sm uppercase text-primary">03 • Partnership</span>
              </div>
              <h3 class="font-headline text-title-lg text-primary">Human, collaborative partnership</h3>
              <p class="font-body text-body-md text-on-surface-variant">
                Working closely with boards, committees, members, and residents so everyone has clarity to move forward together.
              </p>
            </div>
          </div>
        </div>
      </section>

      <!-- 3. Mission & Vision -->
      <section id="mission-vision" class="bg-surface py-section border-b border-outline">
        <div class="max-w-7xl mx-auto px-page-margin flex flex-col gap-gutter-xl">
          <div class="text-center max-w-2xl mx-auto flex flex-col items-center gap-gutter-sm">
            <span class="font-label text-label-sm uppercase text-primary">OUR PURPOSE</span>
            <h2 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-primary">
              Mission &amp; Vision
            </h2>
            <span class="w-16 h-0.5 bg-accent" aria-hidden="true"></span>
          </div>

          <div class="grid grid-cols-1 md:grid-cols-2 gap-gutter-lg items-stretch">
            <article class="bg-background border border-outline rounded-xl p-gutter-xl flex flex-col justify-between gap-gutter-md">
              <div>
                <div class="w-12 h-12 rounded-full bg-primary text-accent flex items-center justify-center mb-gutter-md">
                  <span class="material-symbols-outlined text-[22px]" aria-hidden="true">compass_calibration</span>
                </div>
                <span class="font-label text-label-sm uppercase text-primary block mb-gutter-xs">Mission</span>
                <h3 class="font-headline text-headline-md text-primary mb-gutter-md">Our Mission</h3>
                <p class="font-body text-body-lg text-on-surface-variant text-pretty">
                  To deliver dedicated, ethical, and transparent management services that strengthen governance, streamline operations, and empower associations and member-governed communities to serve their members with clarity and confidence.
                </p>
              </div>
            </article>

            <article class="bg-primary text-on-primary rounded-xl p-gutter-xl flex flex-col justify-between gap-gutter-md">
              <div>
                <div class="w-12 h-12 rounded-full bg-accent text-on-accent flex items-center justify-center mb-gutter-md">
                  <span class="material-symbols-outlined text-[22px]" aria-hidden="true">visibility</span>
                </div>
                <span class="font-label text-label-sm uppercase text-accent block mb-gutter-xs">Vision</span>
                <h3 class="font-headline text-headline-md text-on-primary mb-gutter-md">Our Vision</h3>
                <p class="font-body text-body-lg text-on-primary/90 text-pretty">
                  To be the trusted international management partner behind resilient, well-governed organisations—where boards lead effectively, communities flourish, and sustainable growth is built on human partnership.
                </p>
              </div>
            </article>
          </div>
        </div>
      </section>

      <!-- 4. Our Five Principles -->
      <section id="approach" class="bg-background py-section border-b border-outline">
        <div class="max-w-7xl mx-auto px-page-margin flex flex-col gap-gutter-xl">
          <div class="text-center max-w-2xl mx-auto flex flex-col items-center gap-gutter-sm">
            <span class="font-label text-label-sm uppercase text-primary">HOW WE WORK</span>
            <h2 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-primary">
              Five Principles That Guide Us
            </h2>
            <span class="w-16 h-0.5 bg-accent" aria-hidden="true"></span>
          </div>

          <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-gutter-lg items-stretch">
            <article class="bg-surface border border-outline rounded-xl p-gutter-lg flex flex-col gap-gutter-sm">
              <span class="font-label text-label-sm text-primary bg-background border border-outline w-8 h-8 rounded-full flex items-center justify-center">01</span>
              <h3 class="font-headline text-title-lg text-primary">Governance</h3>
              <p class="font-body text-body-md text-on-surface-variant">Clear roles, policies and accountability.</p>
            </article>

            <article class="bg-surface border border-outline rounded-xl p-gutter-lg flex flex-col gap-gutter-sm">
              <span class="font-label text-label-sm text-primary bg-background border border-outline w-8 h-8 rounded-full flex items-center justify-center">02</span>
              <h3 class="font-headline text-title-lg text-primary">Transparency</h3>
              <p class="font-body text-body-md text-on-surface-variant">Open communication and reliable reporting.</p>
            </article>

            <article class="bg-surface border border-outline rounded-xl p-gutter-lg flex flex-col gap-gutter-sm">
              <span class="font-label text-label-sm text-primary bg-background border border-outline w-8 h-8 rounded-full flex items-center justify-center">03</span>
              <h3 class="font-headline text-title-lg text-primary">Sustainability</h3>
              <p class="font-body text-body-md text-on-surface-variant">Systems designed for long-term success.</p>
            </article>

            <article class="bg-surface border border-outline rounded-xl p-gutter-lg flex flex-col gap-gutter-sm">
              <span class="font-label text-label-sm text-primary bg-background border border-outline w-8 h-8 rounded-full flex items-center justify-center">04</span>
              <h3 class="font-headline text-title-lg text-primary">Partnership</h3>
              <p class="font-body text-body-md text-on-surface-variant">Collaborative leadership support.</p>
            </article>

            <article class="bg-surface border border-outline rounded-xl p-gutter-lg flex flex-col gap-gutter-sm">
              <span class="font-label text-label-sm text-primary bg-background border border-outline w-8 h-8 rounded-full flex items-center justify-center">05</span>
              <h3 class="font-headline text-title-lg text-primary">Adaptability</h3>
              <p class="font-body text-body-md text-on-surface-variant">Solutions tailored to each organisation&#39;s environment.</p>
            </article>
          </div>
        </div>
      </section>

      <!-- 5. Closing Midnight Blue & Champagne Banner -->
      <section class="bg-primary-container text-on-primary-container py-12">
        <div class="max-w-4xl mx-auto px-page-margin text-center flex flex-col items-center gap-gutter-md">
          <h2 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-on-primary-container text-balance">
            Ready to strengthen your impact?
          </h2>
          <a href="/contact" class="inline-flex items-center justify-center min-h-[44px] px-gutter-xl py-gutter-sm bg-accent text-on-accent rounded-full font-label text-label-lg transition-colors duration-state-change ease-state-change hover:bg-background focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent focus-visible:ring-offset-2">
            <span>Start a Conversation</span>
          </a>
        </div>
      </section>

<?php require __DIR__ . '/includes/footer.php'; ?>
