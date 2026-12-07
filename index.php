<?php
declare(strict_types=1);

require __DIR__ . '/includes/bootstrap.php';

$page = [
    'id'          => 'home',
    'path'        => '/',
    'title'       => 'Lenity Management | Association & Governance Consultancy',
    'description' => 'International management consultancy for associations, HOAs and mission-driven organisations: governance, administration, finance and member engagement.',
    'image'       => 'assets/images/board-meeting-presentation.jpg',
    'image_alt'   => 'Board members around a conference table listening to a leader present',
    'body_class'  => 'selection:bg-secondary-container selection:text-on-secondary-container',
    'utility_links' => [
        ['#who-we-are', 'About'],
        ['#services', 'Services'],
        ['#why-lenity', 'Why Lenity'],
        ['#mission-vision', 'Mission'],
    ],
    'scripts' => ['/assets/js/contact-form.js'],
];

require __DIR__ . '/includes/header.php';
?>

      <!-- 1. Full-Bleed Photographic Hero Banner -->
      <section class="relative overflow-hidden min-h-[540px] lg:min-h-[600px] flex items-center justify-center">
        <img src="/assets/images/board-meeting-presentation.jpg" alt="Board members around a conference table listening to a leader present" class="absolute inset-0 w-full h-full object-cover" width="1920" height="1282" fetchpriority="high" decoding="async">
        <div class="absolute inset-0 bg-primary/80" aria-hidden="true"></div>
        <div class="relative z-10 max-w-4xl mx-auto px-page-margin py-section text-center flex flex-col items-center gap-gutter-lg">
          <span class="font-label text-label-sm uppercase text-on-primary tracking-widest">
            STRATEGIC MANAGEMENT • GOVERNANCE • GROWTH
          </span>
          <h1 class="font-display text-display-lg-mobile lg:text-display-lg text-on-primary text-balance">
            Stronger organisations begin with better management.
          </h1>
          <p class="font-body text-body-lg text-on-primary text-pretty max-w-2xl">
            Partnering with professional associations, member-governed communities and mission-driven organisations to deliver strong governance, transparent operations and sustainable growth.
          </p>
          <div class="flex flex-col sm:flex-row items-center justify-center gap-gutter-md pt-gutter-xs">
            <a href="#contact" class="inline-flex items-center justify-center min-h-[44px] px-gutter-xl py-gutter-sm bg-accent text-on-accent rounded-full font-label text-label-lg transition-colors duration-state-change ease-state-change hover:bg-background focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent focus-visible:ring-offset-2">
              <span>Let&#39;s Talk</span>
            </a>
            <a href="#services" class="inline-flex items-center justify-center min-h-[44px] px-gutter-xl py-gutter-sm bg-surface text-primary rounded-full font-label text-label-lg transition-colors duration-state-change ease-state-change hover:bg-background focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent focus-visible:ring-offset-2">
              <span>Explore Our Services</span>
            </a>
          </div>
        </div>
      </section>

      <!-- 2. 50/50 Split: Who We Are (Warm Ivory) + 3 Trust Pillars (Deep Navy Panel) -->
      <section id="who-we-are" class="grid grid-cols-1 lg:grid-cols-2">
        <!-- Left 50%: Welcome / Who We Are -->
        <div class="bg-background px-page-margin py-section lg:px-16 flex flex-col justify-center gap-gutter-md">
          <div class="max-w-xl lg:ml-auto flex flex-col gap-gutter-md">
            <span class="font-label text-label-sm uppercase text-primary">WHO WE ARE</span>
            <h2 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-primary text-balance">
              Welcome to <span class="underline decoration-accent decoration-2 underline-offset-4">Lenity Management</span>
            </h2>
            <p class="font-body text-title-md text-primary text-pretty">
              Behind every well-run organisation is a trusted management partner.
            </p>
            <p class="font-body text-body-md text-on-surface-variant text-pretty">
              Lenity Management Services is a professional management firm specialising in the administration and growth of professional associations, homeowners associations and member-governed communities. We work behind the scenes to help governance structures function effectively, operations run smoothly and leadership teams make informed decisions.
            </p>
            <div class="pt-gutter-xs">
              <a href="#services" class="inline-flex items-center justify-center min-h-[44px] px-gutter-xl py-gutter-sm bg-primary text-on-primary rounded-full font-label text-label-lg transition-colors duration-state-change ease-state-change hover:bg-primary-container focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary focus-visible:ring-offset-2">
                <span>Discover our approach</span>
              </a>
            </div>
          </div>
        </div>

        <!-- Right 50%: Three Core Pillars on Deep Navy -->
        <div class="bg-primary text-on-primary px-page-margin py-section lg:px-16 flex flex-col justify-center">
          <div class="max-w-xl flex flex-col gap-gutter-xl">
            <div class="flex items-start gap-gutter-lg">
              <div class="w-14 h-14 rounded-full bg-accent text-on-accent flex items-center justify-center shrink-0 shadow-sm">
                <span class="material-symbols-outlined text-[26px]" aria-hidden="true">account_balance</span>
              </div>
              <div class="flex flex-col gap-gutter-xs">
                <h3 class="font-headline text-title-lg text-on-primary">Governance-first</h3>
                <p class="font-body text-body-md text-on-primary/90">
                  Management built around people, purpose and accountability—giving boards clear roles, policies, and structured meeting support.
                </p>
              </div>
            </div>

            <div class="flex items-start gap-gutter-lg">
              <div class="w-14 h-14 rounded-full bg-accent text-on-accent flex items-center justify-center shrink-0 shadow-sm">
                <span class="material-symbols-outlined text-[26px]" aria-hidden="true">visibility</span>
              </div>
              <div class="flex flex-col gap-gutter-xs">
                <h3 class="font-headline text-title-lg text-on-primary">Transparent operations</h3>
                <p class="font-body text-body-md text-on-primary/90">
                  Open communication, accessible financial reporting, and dependable administrative coordination for leadership and members.
                </p>
              </div>
            </div>

            <div class="flex items-start gap-gutter-lg">
              <div class="w-14 h-14 rounded-full bg-accent text-on-accent flex items-center justify-center shrink-0 shadow-sm">
                <span class="material-symbols-outlined text-[26px]" aria-hidden="true">trending_up</span>
              </div>
              <div class="flex flex-col gap-gutter-xs">
                <h3 class="font-headline text-title-lg text-on-primary">Sustainable growth</h3>
                <p class="font-body text-body-md text-on-primary/90">
                  Scalable programmes, member engagement, and digital systems designed to serve your organisation for years to come.
                </p>
              </div>
            </div>
          </div>
        </div>
      </section>

      <!-- 3. What We Offer (Centered Heading + Clean Icon-Badge Grid) -->
      <section id="services" class="bg-surface py-section border-b border-outline">
        <div class="max-w-7xl mx-auto px-page-margin flex flex-col gap-gutter-xl">
          <div class="text-center max-w-2xl mx-auto flex flex-col items-center gap-gutter-sm">
            <h2 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-primary">
              What We Offer
            </h2>
            <span class="w-16 h-0.5 bg-accent" aria-hidden="true"></span>
            <p class="font-body text-body-md text-on-surface-variant">
              Practical administrative, financial, and governance support tailored to associations and member-governed communities.
            </p>
          </div>

          <div class="grid grid-cols-1 md:grid-cols-2 gap-gutter-xl items-stretch">
            <!-- Service 1 -->
            <article class="bg-background border border-outline rounded-xl p-gutter-xl text-center flex flex-col items-center gap-gutter-md transition-all duration-card-hover ease-card-hover hover:-translate-y-0.5 hover:shadow-md">
              <div class="w-16 h-16 rounded-full bg-primary text-accent flex items-center justify-center shadow-sm">
                <span class="material-symbols-outlined text-[28px]" aria-hidden="true">groups</span>
              </div>
              <h3 class="font-headline text-title-lg text-primary">Association &amp; Community Management</h3>
              <p class="font-body text-body-md text-on-surface-variant max-w-md">
                Governance and board support, membership administration, policy and bylaws coordination, committee facilitation, and AGM and election support.
              </p>
            </article>

            <!-- Service 2 -->
            <article class="bg-background border border-outline rounded-xl p-gutter-xl text-center flex flex-col items-center gap-gutter-md transition-all duration-card-hover ease-card-hover hover:-translate-y-0.5 hover:shadow-md">
              <div class="w-16 h-16 rounded-full bg-primary text-accent flex items-center justify-center shadow-sm">
                <span class="material-symbols-outlined text-[28px]" aria-hidden="true">receipt_long</span>
              </div>
              <h3 class="font-headline text-title-lg text-primary">Financial &amp; Administrative Support</h3>
              <p class="font-body text-body-md text-on-surface-variant max-w-md">
                Budget preparation and planning, dues and service charge coordination, financial reporting and transparency tools, and daily operations support.
              </p>
            </article>

            <!-- Service 3 -->
            <article class="bg-background border border-outline rounded-xl p-gutter-xl text-center flex flex-col items-center gap-gutter-md transition-all duration-card-hover ease-card-hover hover:-translate-y-0.5 hover:shadow-md">
              <div class="w-16 h-16 rounded-full bg-primary text-accent flex items-center justify-center shadow-sm">
                <span class="material-symbols-outlined text-[28px]" aria-hidden="true">event_note</span>
              </div>
              <h3 class="font-headline text-title-lg text-primary">Programs, Training &amp; Events</h3>
              <p class="font-body text-body-md text-on-surface-variant max-w-md">
                Conferences and annual meetings, training and professional development programmes, sponsorship coordination, and stakeholder engagement events.
              </p>
            </article>

            <!-- Service 4 -->
            <article class="bg-background border border-outline rounded-xl p-gutter-xl text-center flex flex-col items-center gap-gutter-md transition-all duration-card-hover ease-card-hover hover:-translate-y-0.5 hover:shadow-md">
              <div class="w-16 h-16 rounded-full bg-primary text-accent flex items-center justify-center shadow-sm">
                <span class="material-symbols-outlined text-[28px]" aria-hidden="true">forum</span>
              </div>
              <h3 class="font-headline text-title-lg text-primary">Communication &amp; Engagement</h3>
              <p class="font-body text-body-md text-on-surface-variant max-w-md">
                Member and resident communications, digital communication systems, and feedback, issue tracking, and engagement strategies.
              </p>
            </article>
          </div>
        </div>
      </section>

      <!-- 4. Why Choose Lenity (3-Column Layout with Center Editorial Photo + Deep Navy Quote Card) -->
      <section id="why-lenity" class="bg-surface py-section">
        <div class="max-w-7xl mx-auto px-page-margin flex flex-col gap-gutter-xl">
          <div class="text-center max-w-2xl mx-auto flex flex-col items-center gap-gutter-sm">
            <h2 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-primary">
              Why Choose Lenity
            </h2>
            <span class="w-16 h-0.5 bg-accent" aria-hidden="true"></span>
          </div>

          <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-stretch">
            <!-- Left Column: Differentiators 1-5 -->
            <div class="lg:col-span-4 flex flex-col justify-between gap-gutter-lg">
              <div class="flex flex-col gap-gutter-xs">
                <div class="w-12 h-12 rounded-full bg-primary text-accent flex items-center justify-center mb-gutter-xs">
                  <span class="material-symbols-outlined text-[22px]" aria-hidden="true">tune</span>
                </div>
                <h3 class="font-headline text-title-lg text-primary">Customized Management Solutions</h3>
                <p class="font-body text-body-md text-on-surface-variant">Administrative frameworks tailored to your organisation&#39;s bylaws, culture, and goals.</p>
              </div>

              <div class="flex flex-col gap-gutter-xs">
                <div class="w-12 h-12 rounded-full bg-primary text-accent flex items-center justify-center mb-gutter-xs">
                  <span class="material-symbols-outlined text-[22px]" aria-hidden="true">groups</span>
                </div>
                <h3 class="font-headline text-title-lg text-primary">Expertise in Association Management</h3>
                <p class="font-body text-body-md text-on-surface-variant">Seasoned coordination of boards, committees, AGMs, and member-governed communities.</p>
              </div>

              <div class="flex flex-col gap-gutter-xs">
                <div class="w-12 h-12 rounded-full bg-primary text-accent flex items-center justify-center mb-gutter-xs">
                  <span class="material-symbols-outlined text-[22px]" aria-hidden="true">devices</span>
                </div>
                <h3 class="font-headline text-title-lg text-primary">Innovative Technology Integration</h3>
                <p class="font-body text-body-md text-on-surface-variant">Modern digital communication and reporting systems that keep members informed.</p>
              </div>

              <div class="flex flex-col gap-gutter-xs">
                <div class="w-12 h-12 rounded-full bg-primary text-accent flex items-center justify-center mb-gutter-xs">
                  <span class="material-symbols-outlined text-[22px]" aria-hidden="true">account_balance_wallet</span>
                </div>
                <h3 class="font-headline text-title-lg text-primary">Financial Stewardship</h3>
                <p class="font-body text-body-md text-on-surface-variant">Disciplined budgeting, dues coordination, and transparent financial reporting.</p>
              </div>

              <div class="flex flex-col gap-gutter-xs">
                <div class="w-12 h-12 rounded-full bg-primary text-accent flex items-center justify-center mb-gutter-xs">
                  <span class="material-symbols-outlined text-[22px]" aria-hidden="true">trending_up</span>
                </div>
                <h3 class="font-headline text-title-lg text-primary">Strategic Growth Initiatives</h3>
                <p class="font-body text-body-md text-on-surface-variant">Thoughtful planning and programmes built for long-term organisational resilience.</p>
              </div>
            </div>

            <!-- Center Column: Editorial Photo + Deep Navy Feature Statement -->
            <div class="lg:col-span-4 flex flex-col rounded-xl overflow-hidden shadow-md border border-outline">
              <div class="h-64 lg:h-1/2 min-h-[260px]">
                <img src="/assets/images/community-group-discussion.jpg" alt="Community members gathered around a table in an engaged group discussion" class="w-full h-full object-cover" width="1200" height="675" loading="lazy" decoding="async">
              </div>
              <div class="flex-1 bg-primary text-on-primary p-gutter-xl flex flex-col items-center justify-center text-center gap-gutter-md">
                <span class="w-10 h-0.5 bg-accent" aria-hidden="true"></span>
                <p class="font-body text-body-lg text-on-primary/95 text-pretty">
                  “Good governance is not just about processes. It is about giving people the clarity and confidence to move forward together.”
                </p>
                <a href="#contact" class="inline-flex items-center justify-center min-h-[44px] px-gutter-xl py-gutter-sm bg-surface text-primary rounded-full font-label text-label-lg transition-colors duration-state-change ease-state-change hover:bg-secondary-container focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent focus-visible:ring-offset-2 mt-gutter-xs">
                  <span>Learn More</span>
                </a>
              </div>
            </div>

            <!-- Right Column: Differentiators 6-10 -->
            <div class="lg:col-span-4 flex flex-col justify-between gap-gutter-lg">
              <div class="flex flex-col gap-gutter-xs">
                <div class="w-12 h-12 rounded-full bg-primary text-accent flex items-center justify-center mb-gutter-xs">
                  <span class="material-symbols-outlined text-[22px]" aria-hidden="true">policy</span>
                </div>
                <h3 class="font-headline text-title-lg text-primary">Governance-focused</h3>
                <p class="font-body text-body-md text-on-surface-variant">Every workflow is anchored in clear roles, compliant bylaws, and board accountability.</p>
              </div>

              <div class="flex flex-col gap-gutter-xs">
                <div class="w-12 h-12 rounded-full bg-primary text-accent flex items-center justify-center mb-gutter-xs">
                  <span class="material-symbols-outlined text-[22px]" aria-hidden="true">fact_check</span>
                </div>
                <h3 class="font-headline text-title-lg text-primary">Transparent</h3>
                <p class="font-body text-body-md text-on-surface-variant text-balance">Open communication, accessible documentation, and clear reporting at every step.</p>
              </div>

              <div class="flex flex-col gap-gutter-xs">
                <div class="w-12 h-12 rounded-full bg-primary text-accent flex items-center justify-center mb-gutter-xs">
                  <span class="material-symbols-outlined text-[22px]" aria-hidden="true">unfold_more</span>
                </div>
                <h3 class="font-headline text-title-lg text-primary">Scalable</h3>
                <p class="font-body text-body-md text-on-surface-variant">Operational systems designed to grow smoothly alongside emerging and established groups.</p>
              </div>

              <div class="flex flex-col gap-gutter-xs">
                <div class="w-12 h-12 rounded-full bg-primary text-accent flex items-center justify-center mb-gutter-xs">
                  <span class="material-symbols-outlined text-[22px]" aria-hidden="true">workspace_premium</span>
                </div>
                <h3 class="font-headline text-title-lg text-primary">Experienced</h3>
                <p class="font-body text-body-md text-on-surface-variant">Dependable administrative judgment across international associations and community boards.</p>
              </div>

              <div class="flex flex-col gap-gutter-xs">
                <div class="w-12 h-12 rounded-full bg-primary text-accent flex items-center justify-center mb-gutter-xs">
                  <span class="material-symbols-outlined text-[22px]" aria-hidden="true">handshake</span>
                </div>
                <h3 class="font-headline text-title-lg text-primary">Trusted</h3>
                <p class="font-body text-body-md text-on-surface-variant">A steady, collaborative partnership built on integrity and consistent follow-through.</p>
              </div>
            </div>
          </div>
        </div>
      </section>

      <!-- 5. 50/50 Split: Start a Conversation Form + Collaborative Photo -->
      <section id="contact" class="grid grid-cols-1 lg:grid-cols-2 border-y border-outline">
        <div class="bg-background px-page-margin py-section lg:px-16 flex flex-col justify-center">
          <div class="max-w-xl lg:ml-auto flex flex-col gap-gutter-md">
            <h2 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-primary text-balance">
              Ready to strengthen your impact?
            </h2>
            <p class="font-body text-body-md text-on-surface-variant text-pretty">
              Let&#39;s explore how thoughtful management, clear governance and practical support can help your organisation move forward.
            </p>
            <form data-contact-form action="/contact-submit" method="POST" class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md pt-gutter-xs">
              <input type="hidden" name="form" value="consultation">
              <label class="flex flex-col gap-gutter-xs">
                <span class="font-label text-label-lg text-on-surface">Full Name <span class="text-error" aria-hidden="true">*</span></span>
                <input type="text" name="name" required maxlength="200" autocomplete="name" placeholder="Your full name" class="min-h-[44px] w-full rounded-md border border-outline bg-surface px-gutter-md py-gutter-sm font-body text-body-md text-on-surface placeholder:text-on-surface-variant/70 focus:border-secondary focus:outline-none focus:ring-2 focus:ring-secondary/25">
              </label>

              <label class="flex flex-col gap-gutter-xs">
                <span class="font-label text-label-lg text-on-surface">Email Address <span class="text-error" aria-hidden="true">*</span></span>
                <input type="email" name="email" required maxlength="254" autocomplete="email" inputmode="email" placeholder="you@organisation.org" class="min-h-[44px] w-full rounded-md border border-outline bg-surface px-gutter-md py-gutter-sm font-body text-body-md text-on-surface placeholder:text-on-surface-variant/70 focus:border-secondary focus:outline-none focus:ring-2 focus:ring-secondary/25">
              </label>

              <label class="flex flex-col gap-gutter-xs">
                <span class="font-label text-label-lg text-on-surface">Service Area</span>
                <select name="service" class="min-h-[44px] w-full rounded-md border border-outline bg-surface px-gutter-md py-gutter-sm font-body text-body-md text-on-surface focus:border-secondary focus:outline-none focus:ring-2 focus:ring-secondary/25">
                  <option value="Association &amp; Community Management">Association &amp; Community Management</option>
                  <option value="Financial &amp; Administrative Support">Financial &amp; Administrative Support</option>
                  <option value="Programs, Training &amp; Events">Programs, Training &amp; Events</option>
                  <option value="Communication &amp; Engagement">Communication &amp; Engagement</option>
                </select>
              </label>

              <div class="flex items-end">
                <button type="submit" class="w-full min-h-[44px] px-gutter-lg py-gutter-sm bg-primary text-on-primary rounded-full font-label text-label-lg transition-colors duration-state-change ease-state-change hover:bg-secondary focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-secondary focus-visible:ring-offset-2">
                  <span>Contact Lenity</span>
                </button>
              </div>

              <!-- Honeypot field for spam protection -->
              <div class="hidden" aria-hidden="true">
                <label>Leave this field blank <input type="checkbox" name="botcheck" tabindex="-1" autocomplete="off"></label>
              </div>

              <?= form_feedback('consultation', 'sm:col-span-2') ?>
            </form>
          </div>
        </div>

        <div class="min-h-[340px] lg:min-h-[460px]">
          <img src="/assets/images/reviewing-governance-documents.jpg" alt="Two professionals reviewing governance documents together at a meeting table" class="w-full h-full object-cover" width="1200" height="800" loading="lazy" decoding="async">
        </div>
      </section>

      <!-- 6. 50/50 Split: Editorial Portrait + Mission & Vision -->
      <section id="mission-vision" class="grid grid-cols-1 lg:grid-cols-2 border-b border-outline">
        <div class="min-h-[360px] lg:min-h-[480px]">
          <img src="/assets/images/residential-community-street.jpg" alt="Tree-lined residential street in a well-kept homeowners community" class="w-full h-full object-cover" width="1400" height="1050" loading="lazy" decoding="async">
        </div>

        <div class="bg-surface px-page-margin py-section lg:px-16 flex flex-col justify-center">
          <div class="max-w-xl flex flex-col gap-gutter-lg">
            <div class="flex items-center gap-gutter-sm">
              <span class="font-label text-label-sm uppercase text-primary">OUR PURPOSE</span>
            </div>
            <h2 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-primary">
              Mission &amp; Vision
            </h2>

            <div class="flex flex-col gap-gutter-md border-l-2 border-accent pl-gutter-lg">
              <div>
                <h3 class="font-headline text-title-lg text-primary mb-gutter-xs">Our Mission</h3>
                <p class="font-body text-body-md text-on-surface-variant text-pretty">
                  To deliver dedicated, ethical, and transparent management services that strengthen governance, streamline operations, and empower associations and member-governed communities to serve their members with clarity and confidence.
                </p>
              </div>
              <div class="pt-gutter-sm border-t border-outline">
                <h3 class="font-headline text-title-lg text-primary mb-gutter-xs">Our Vision</h3>
                <p class="font-body text-body-md text-on-surface-variant text-pretty">
                  To be the trusted international management partner behind resilient, well-governed organisations—where boards lead effectively, communities flourish, and sustainable growth is built on human partnership.
                </p>
              </div>
            </div>
          </div>
        </div>
      </section>

      <!-- 7. Closing Midnight Blue & Champagne Banner -->
      <section class="bg-primary-container text-on-primary-container py-12">
        <div class="max-w-4xl mx-auto px-page-margin text-center flex flex-col items-center gap-gutter-md">
          <h2 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-on-primary-container text-balance">
            Let’s build a stronger foundation for your organisation.
          </h2>
          <a href="mailto:laura@lenitymanagement.com" class="inline-flex items-center justify-center min-h-[44px] px-gutter-xl py-gutter-sm bg-accent text-on-accent rounded-full font-label text-label-lg transition-colors duration-state-change ease-state-change hover:bg-background focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent focus-visible:ring-offset-2">
            <span>Start a Conversation</span>
          </a>
        </div>
      </section>

<?php require __DIR__ . '/includes/footer.php'; ?>
