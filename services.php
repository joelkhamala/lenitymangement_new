<?php
declare(strict_types=1);

require __DIR__ . '/includes/bootstrap.php';

$page = [
    'id'          => 'services',
    'path'        => '/services',
    'title'       => 'Association Management Services | Lenity Management',
    'description' => 'Association and community management, financial and administrative support, programmes, training, events, communication and member engagement services.',
    'image'       => 'assets/images/pen-and-notebook.jpg',
    'image_alt'   => 'Fountain pen resting on an open notebook, ready for planning and administration',
    'breadcrumb'  => 'Services',
    'services'    => [
        ['Association & Community Management', 'Structured governance and daily administrative continuity for boards, committees, and members.'],
        ['Financial & Administrative Support', 'Disciplined financial coordination and transparent reporting that leadership teams can rely on.'],
        ['Programs, Training & Events', 'Thoughtfully organised gatherings and development programmes that bring members together.'],
        ['Communication & Engagement', 'Clear, responsive communication channels that keep members and residents informed and heard.'],
    ],
    'utility_links' => [
        ['/about', 'About'],
        ['/services', 'Services', true],
        ['#who-we-support', 'Who We Support'],
        ['#approach', 'Our Approach'],
    ],
];

require __DIR__ . '/includes/header.php';
?>

      <!-- A. Services Hero -->
      <section class="relative overflow-hidden min-h-[380px] lg:min-h-[440px] flex items-center justify-center">
        <img src="/assets/images/pen-and-notebook.jpg" alt="Fountain pen resting on an open notebook, ready for planning and administration" class="absolute inset-0 w-full h-full object-cover" width="1920" height="1442" fetchpriority="high" decoding="async">
        <div class="absolute inset-0 bg-primary/85" aria-hidden="true"></div>
        <div class="relative z-10 max-w-4xl mx-auto px-page-margin py-section text-center flex flex-col items-center gap-gutter-md">
          <span class="font-label text-label-sm uppercase text-on-primary tracking-widest">OUR SERVICES</span>
          <h1 class="font-display text-display-lg-mobile lg:text-display-lg text-on-primary text-balance">
            Practical management. Stronger organisations.
          </h1>
          <p class="font-body text-body-lg text-on-primary text-pretty max-w-2xl">
            From governance and administration to financial coordination, programmes and member engagement, Lenity provides the support that helps organisations operate with confidence.
          </p>
        </div>
      </section>

      <!-- B. Service Categories (2x2 Grid) -->
      <section class="bg-surface py-section border-b border-outline">
        <div class="max-w-7xl mx-auto px-page-margin flex flex-col gap-gutter-xl">
          <div class="text-center max-w-2xl mx-auto flex flex-col items-center gap-gutter-sm">
            <span class="font-label text-label-sm uppercase text-primary">CORE CAPABILITIES</span>
            <h2 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-primary">
              Four Pillars of Service
            </h2>
            <span class="w-16 h-0.5 bg-accent" aria-hidden="true"></span>
          </div>

          <div class="grid grid-cols-1 md:grid-cols-2 gap-gutter-xl items-stretch">
            <!-- Category 1 -->
            <article class="bg-background border border-outline rounded-xl p-gutter-xl flex flex-col justify-between gap-gutter-lg transition-all duration-card-hover ease-card-hover hover:-translate-y-0.5 hover:shadow-md">
              <div>
                <header class="flex items-start justify-between gap-gutter-md mb-gutter-md">
                  <div class="w-12 h-12 rounded-full bg-primary text-accent flex items-center justify-center shrink-0">
                    <span class="material-symbols-outlined text-[24px]" aria-hidden="true">groups</span>
                  </div>
                  <span class="font-label text-label-sm text-on-surface-variant">01</span>
                </header>
                <h3 class="font-headline text-title-lg text-primary mb-gutter-xs">Association &amp; Community Management</h3>
                <p class="font-body text-body-md text-on-surface-variant mb-gutter-md">
                  Structured governance and daily administrative continuity for boards, committees, and members.
                </p>
                <ul class="space-y-gutter-xs font-body text-body-md text-on-surface">
                  <li class="flex items-center gap-gutter-sm"><span class="w-1.5 h-1.5 rounded-full bg-accent shrink-0"></span><span>Governance and board support</span></li>
                  <li class="flex items-center gap-gutter-sm"><span class="w-1.5 h-1.5 rounded-full bg-accent shrink-0"></span><span>Membership and resident administration</span></li>
                  <li class="flex items-center gap-gutter-sm"><span class="w-1.5 h-1.5 rounded-full bg-accent shrink-0"></span><span>Policy, bylaws and house rules administration</span></li>
                  <li class="flex items-center gap-gutter-sm"><span class="w-1.5 h-1.5 rounded-full bg-accent shrink-0"></span><span>Committee coordination and meeting facilitation</span></li>
                  <li class="flex items-center gap-gutter-sm"><span class="w-1.5 h-1.5 rounded-full bg-accent shrink-0"></span><span>AGM and election support</span></li>
                </ul>
              </div>
              <footer class="pt-gutter-md border-t border-outline">
                <a href="/contact" class="inline-flex items-center gap-gutter-xs font-label text-label-lg text-primary hover:text-primary-container transition-colors">
                  <span>Discuss this service</span>
                  <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_forward</span>
                </a>
              </footer>
            </article>

            <!-- Category 2 -->
            <article class="bg-surface border border-outline rounded-xl p-gutter-xl flex flex-col justify-between gap-gutter-lg transition-all duration-card-hover ease-card-hover hover:-translate-y-0.5 hover:shadow-md">
              <div>
                <header class="flex items-start justify-between gap-gutter-md mb-gutter-md">
                  <div class="w-12 h-12 rounded-full bg-primary text-accent flex items-center justify-center shrink-0">
                    <span class="material-symbols-outlined text-[24px]" aria-hidden="true">receipt_long</span>
                  </div>
                  <span class="font-label text-label-sm text-on-surface-variant">02</span>
                </header>
                <h3 class="font-headline text-title-lg text-primary mb-gutter-xs">Financial &amp; Administrative Support</h3>
                <p class="font-body text-body-md text-on-surface-variant mb-gutter-md">
                  Disciplined financial coordination and transparent reporting that leadership teams can rely on.
                </p>
                <ul class="space-y-gutter-xs font-body text-body-md text-on-surface">
                  <li class="flex items-center gap-gutter-sm"><span class="w-1.5 h-1.5 rounded-full bg-accent shrink-0"></span><span>Budget preparation and planning</span></li>
                  <li class="flex items-center gap-gutter-sm"><span class="w-1.5 h-1.5 rounded-full bg-accent shrink-0"></span><span>Dues and service charge coordination</span></li>
                  <li class="flex items-center gap-gutter-sm"><span class="w-1.5 h-1.5 rounded-full bg-accent shrink-0"></span><span>Financial reporting and transparency tools</span></li>
                  <li class="flex items-center gap-gutter-sm"><span class="w-1.5 h-1.5 rounded-full bg-accent shrink-0"></span><span>Administrative operations support</span></li>
                </ul>
              </div>
              <footer class="pt-gutter-md border-t border-outline">
                <a href="/contact" class="inline-flex items-center gap-gutter-xs font-label text-label-lg text-primary hover:text-primary-container transition-colors">
                  <span>Discuss this service</span>
                  <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_forward</span>
                </a>
              </footer>
            </article>

            <!-- Category 3 -->
            <article class="bg-surface border border-outline rounded-xl p-gutter-xl flex flex-col justify-between gap-gutter-lg transition-all duration-card-hover ease-card-hover hover:-translate-y-0.5 hover:shadow-md">
              <div>
                <header class="flex items-start justify-between gap-gutter-md mb-gutter-md">
                  <div class="w-12 h-12 rounded-full bg-primary text-accent flex items-center justify-center shrink-0">
                    <span class="material-symbols-outlined text-[24px]" aria-hidden="true">event_note</span>
                  </div>
                  <span class="font-label text-label-sm text-on-surface-variant">03</span>
                </header>
                <h3 class="font-headline text-title-lg text-primary mb-gutter-xs">Programs, Training &amp; Events</h3>
                <p class="font-body text-body-md text-on-surface-variant mb-gutter-md">
                  Thoughtfully organised gatherings and development programmes that bring members together.
                </p>
                <ul class="space-y-gutter-xs font-body text-body-md text-on-surface">
                  <li class="flex items-center gap-gutter-sm"><span class="w-1.5 h-1.5 rounded-full bg-accent shrink-0"></span><span>Conferences and annual meetings</span></li>
                  <li class="flex items-center gap-gutter-sm"><span class="w-1.5 h-1.5 rounded-full bg-accent shrink-0"></span><span>Training and professional development programmes</span></li>
                  <li class="flex items-center gap-gutter-sm"><span class="w-1.5 h-1.5 rounded-full bg-accent shrink-0"></span><span>Sponsorship and partnership coordination</span></li>
                  <li class="flex items-center gap-gutter-sm"><span class="w-1.5 h-1.5 rounded-full bg-accent shrink-0"></span><span>Community and stakeholder engagement events</span></li>
                </ul>
              </div>
              <footer class="pt-gutter-md border-t border-outline">
                <a href="/contact" class="inline-flex items-center gap-gutter-xs font-label text-label-lg text-primary hover:text-primary-container transition-colors">
                  <span>Discuss this service</span>
                  <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_forward</span>
                </a>
              </footer>
            </article>

            <!-- Category 4 -->
            <article class="bg-background border border-outline rounded-xl p-gutter-xl flex flex-col justify-between gap-gutter-lg transition-all duration-card-hover ease-card-hover hover:-translate-y-0.5 hover:shadow-md">
              <div>
                <header class="flex items-start justify-between gap-gutter-md mb-gutter-md">
                  <div class="w-12 h-12 rounded-full bg-primary text-accent flex items-center justify-center shrink-0">
                    <span class="material-symbols-outlined text-[24px]" aria-hidden="true">forum</span>
                  </div>
                  <span class="font-label text-label-sm text-on-surface-variant">04</span>
                </header>
                <h3 class="font-headline text-title-lg text-primary mb-gutter-xs">Communication &amp; Engagement</h3>
                <p class="font-body text-body-md text-on-surface-variant mb-gutter-md">
                  Clear, responsive communication channels that keep members and residents informed and heard.
                </p>
                <ul class="space-y-gutter-xs font-body text-body-md text-on-surface">
                  <li class="flex items-center gap-gutter-sm"><span class="w-1.5 h-1.5 rounded-full bg-accent shrink-0"></span><span>Member and resident communications</span></li>
                  <li class="flex items-center gap-gutter-sm"><span class="w-1.5 h-1.5 rounded-full bg-accent shrink-0"></span><span>Digital communication systems</span></li>
                  <li class="flex items-center gap-gutter-sm"><span class="w-1.5 h-1.5 rounded-full bg-accent shrink-0"></span><span>Feedback, issue tracking and engagement strategies</span></li>
                </ul>
              </div>
              <footer class="pt-gutter-md border-t border-outline">
                <a href="/contact" class="inline-flex items-center gap-gutter-xs font-label text-label-lg text-primary hover:text-primary-container transition-colors">
                  <span>Discuss this service</span>
                  <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_forward</span>
                </a>
              </footer>
            </article>
          </div>
        </div>
      </section>

      <!-- C. Who We Support -->
      <section id="who-we-support" class="bg-background py-section border-b border-outline">
        <div class="max-w-7xl mx-auto px-page-margin flex flex-col gap-gutter-xl">
          <div class="max-w-2xl flex flex-col gap-gutter-sm">
            <span class="font-label text-label-sm uppercase text-primary">WHO WE SUPPORT</span>
            <h2 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-primary text-balance">
              Management that adapts to your organisation.
            </h2>
            <p class="font-body text-body-md text-on-surface-variant text-pretty">
              Lenity’s governance-first model is industry-agnostic—built to support member-governed and mission-driven groups across diverse sectors.
            </p>
          </div>

          <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-gutter-lg items-stretch">
            <article class="bg-surface border border-outline rounded-xl p-gutter-lg flex items-center gap-gutter-md">
              <div class="w-10 h-10 rounded-full bg-primary text-accent flex items-center justify-center shrink-0">
                <span class="material-symbols-outlined text-[20px]" aria-hidden="true">work</span>
              </div>
              <h3 class="font-headline text-title-lg text-primary">Professional and trade associations</h3>
            </article>

            <article class="bg-surface border border-outline rounded-xl p-gutter-lg flex items-center gap-gutter-md">
              <div class="w-10 h-10 rounded-full bg-primary text-accent flex items-center justify-center shrink-0">
                <span class="material-symbols-outlined text-[20px]" aria-hidden="true">home_work</span>
              </div>
              <h3 class="font-headline text-title-lg text-primary">Member-governed residential communities</h3>
            </article>

            <article class="bg-surface border border-outline rounded-xl p-gutter-lg flex items-center gap-gutter-md">
              <div class="w-10 h-10 rounded-full bg-primary text-accent flex items-center justify-center shrink-0">
                <span class="material-symbols-outlined text-[20px]" aria-hidden="true">volunteer_activism</span>
              </div>
              <h3 class="font-headline text-title-lg text-primary">Nonprofit and mission-based organisations</h3>
            </article>

            <article class="bg-surface border border-outline rounded-xl p-gutter-lg flex items-center gap-gutter-md">
              <div class="w-10 h-10 rounded-full bg-primary text-accent flex items-center justify-center shrink-0">
                <span class="material-symbols-outlined text-[20px]" aria-hidden="true">school</span>
              </div>
              <h3 class="font-headline text-title-lg text-primary">Educational and training bodies</h3>
            </article>

            <article class="bg-surface border border-outline rounded-xl p-gutter-lg flex items-center gap-gutter-md">
              <div class="w-10 h-10 rounded-full bg-primary text-accent flex items-center justify-center shrink-0">
                <span class="material-symbols-outlined text-[20px]" aria-hidden="true">hub</span>
              </div>
              <h3 class="font-headline text-title-lg text-primary">Industry networks</h3>
            </article>

            <article class="bg-surface border border-outline rounded-xl p-gutter-lg flex items-center gap-gutter-md">
              <div class="w-10 h-10 rounded-full bg-primary text-accent flex items-center justify-center shrink-0">
                <span class="material-symbols-outlined text-[20px]" aria-hidden="true">rocket_launch</span>
              </div>
              <h3 class="font-headline text-title-lg text-primary">Emerging associations</h3>
            </article>
          </div>
        </div>
      </section>

      <!-- D. Our Approach -->
      <section id="approach" class="bg-surface py-section border-b border-outline">
        <div class="max-w-7xl mx-auto px-page-margin flex flex-col gap-gutter-xl">
          <div class="text-center max-w-2xl mx-auto flex flex-col items-center gap-gutter-sm">
            <span class="font-label text-label-sm uppercase text-primary">OUR APPROACH</span>
            <h2 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-primary">
              Five Principles in Practice
            </h2>
            <span class="w-16 h-0.5 bg-accent" aria-hidden="true"></span>
          </div>

          <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-gutter-lg items-stretch">
            <article class="bg-background border border-outline rounded-xl p-gutter-lg flex flex-col gap-gutter-sm">
              <span class="font-label text-label-sm text-primary bg-surface border border-outline w-8 h-8 rounded-full flex items-center justify-center">01</span>
              <h3 class="font-headline text-title-lg text-primary">Governance</h3>
              <p class="font-body text-body-md text-on-surface-variant">Clear roles, policies and accountability.</p>
            </article>

            <article class="bg-background border border-outline rounded-xl p-gutter-lg flex flex-col gap-gutter-sm">
              <span class="font-label text-label-sm text-primary bg-surface border border-outline w-8 h-8 rounded-full flex items-center justify-center">02</span>
              <h3 class="font-headline text-title-lg text-primary">Transparency</h3>
              <p class="font-body text-body-md text-on-surface-variant">Open communication and reliable reporting.</p>
            </article>

            <article class="bg-background border border-outline rounded-xl p-gutter-lg flex flex-col gap-gutter-sm">
              <span class="font-label text-label-sm text-primary bg-surface border border-outline w-8 h-8 rounded-full flex items-center justify-center">03</span>
              <h3 class="font-headline text-title-lg text-primary">Sustainability</h3>
              <p class="font-body text-body-md text-on-surface-variant">Systems designed for long-term success.</p>
            </article>

            <article class="bg-background border border-outline rounded-xl p-gutter-lg flex flex-col gap-gutter-sm">
              <span class="font-label text-label-sm text-primary bg-surface border border-outline w-8 h-8 rounded-full flex items-center justify-center">04</span>
              <h3 class="font-headline text-title-lg text-primary">Partnership</h3>
              <p class="font-body text-body-md text-on-surface-variant">Collaborative leadership support.</p>
            </article>

            <article class="bg-background border border-outline rounded-xl p-gutter-lg flex flex-col gap-gutter-sm">
              <span class="font-label text-label-sm text-primary bg-surface border border-outline w-8 h-8 rounded-full flex items-center justify-center">05</span>
              <h3 class="font-headline text-title-lg text-primary">Adaptability</h3>
              <p class="font-body text-body-md text-on-surface-variant">Solutions tailored to each organisation&#39;s environment.</p>
            </article>
          </div>
        </div>
      </section>

      <!-- E. Services CTA -->
      <section class="bg-primary-container text-on-primary-container py-12">
        <div class="max-w-4xl mx-auto px-page-margin text-center flex flex-col items-center gap-gutter-md">
          <h2 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-on-primary-container text-balance">
            Let’s build a stronger foundation for your organisation.
          </h2>
          <a href="/contact" class="inline-flex items-center justify-center min-h-[44px] px-gutter-xl py-gutter-sm bg-accent text-on-accent rounded-full font-label text-label-lg transition-colors duration-state-change ease-state-change hover:bg-background focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent focus-visible:ring-offset-2">
            <span>Start a Conversation</span>
          </a>
        </div>
      </section>

<?php require __DIR__ . '/includes/footer.php'; ?>
