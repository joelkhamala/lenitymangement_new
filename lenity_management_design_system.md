---
name: "Lenity Management"
description: "Premium, human-centred corporate design system with restrained glassmorphism, editorial serif typography, and a calm navy-ivory palette."
---

# Lenity Management --- Website Design Specification

## Google Stitch design brief

**Project:** Modernise the Lenity Management website\
**Reference website:** https://lenitymanagement.com/\
**Design direction:** Premium, human-centred corporate design using
restrained glassmorphism, layered cards, editorial typography and
authentic photography.

------------------------------------------------------------------------

## 1. Project objective

Redesign the existing Lenity Management website into a polished, modern
and trustworthy digital presence for an international management
consultancy serving professional associations, homeowners associations,
member-governed communities and mission-driven organisations.

The website should communicate:

-   Trust, integrity and accountability.
-   Strong governance and professional expertise.
-   Clear, transparent financial and administrative operations.
-   Strategic thinking and sustainable growth.
-   A human, collaborative partnership with boards, committees, members
    and residents.

The result should feel **premium, warm, confident and approachable** ---
not cold, overly corporate, futuristic or like a generic SaaS dashboard.

Use the existing website as the source of truth for the company,
services, contact details and claims. Improve the presentation and
information hierarchy without inventing testimonials, client logos,
awards, statistics, office addresses, team biographies or service
guarantees.

## 2. Brand and visual concept

### Core concept: Clarity through partnership

Create a visual language that combines the confidence of a professional
consultancy with the warmth of a people-focused organisation.

Use: - Restrained glassmorphism for selected navigation, floating panels
and feature overlays. - Well-designed cards to organise services,
values, benefits and calls to action. - Large editorial headings and
generous whitespace. - Authentic photography showing real collaboration,
leadership, meetings, communities and professional environments. -
Subtle gradients, soft shadows, fine borders and layered surfaces. -
Rounded corners that feel refined rather than playful.

**Important:** Glassmorphism must be an accent, not the entire
interface. Text must remain highly readable. Avoid placing long
paragraphs on transparent, busy photographic backgrounds.

### Suggested colour palette

  Token           Colour      Usage
  --------------- ----------- ----------------------------------------------
  Deep navy       `#142B3B`   Primary headings, footer, dark sections
  Midnight blue   `#1C3B50`   Navigation, overlays, strong surfaces
  Muted teal      `#3F7775`   Secondary brand accent, icons, links
  Soft sage       `#DCE8E2`   Light section backgrounds and subtle accents
  Warm ivory      `#F7F6F1`   Main page background
  Pure white      `#FFFFFF`   Cards and primary content surfaces
  Champagne       `#C7A878`   Restrained premium accent and fine details
  Slate           `#65737D`   Secondary body text
  Border          `#E4E9E7`   Card and input borders

Use navy and ivory as the dominant combination. Teal and sage should add
calmness; champagne should be used sparingly. Do not make the site look
gold-heavy.

```yaml
colors:
  deep-navy: "#142B3B"
  midnight-blue: "#1C3B50"
  muted-teal: "#3F7775"
  soft-sage: "#DCE8E2"
  warm-ivory: "#F7F6F1"
  pure-white: "#FFFFFF"
  champagne: "#C7A878"
  slate: "#65737D"
  border: "#E4E9E7"
  primary: "#142B3B"
  on-primary: "#FFFFFF"
  primary-container: "#1C3B50"
  on-primary-container: "#FFFFFF"
  secondary: "#3F7775"
  on-secondary: "#FFFFFF"
  secondary-container: "#DCE8E2"
  on-secondary-container: "#142B3B"
  accent: "#C7A878"
  on-accent: "#142B3B"
  background: "#F7F6F1"
  on-background: "#142B3B"
  surface: "#FFFFFF"
  on-surface: "#142B3B"
  surface-variant: "#F7F6F1"
  on-surface-variant: "#65737D"
  outline: "#E4E9E7"
  error: "#B3261E"
  on-error: "#FFFFFF"
  success: "#2E6B5E"
  on-success: "#FFFFFF"
```

### Typography

Use a refined editorial pairing: - **Headings:** `DM Serif Display` or
`Playfair Display`, with confident but not excessively decorative
proportions. - **Body and UI:** `DM Sans` or `Manrope`, for clear,
contemporary readability. - Use strong hierarchy, comfortable
line-height and short line lengths. - Use sentence case for headings and
navigation. Avoid excessive uppercase text.

Suggested scale: - Hero headline: 56--68 px desktop; 38--46 px mobile. -
Section heading: 36--44 px desktop; 28--34 px mobile. - Card heading:
19--23 px. - Body: 16--18 px with 1.6--1.75 line-height. - Labels and
metadata: 12--14 px.

```yaml
typography:
  display-lg:
    fontFamily: "DM Serif Display"
    fontSize: 60px
    fontWeight: 400
    lineHeight: 68px
    letterSpacing: -0.5px
  display-lg-mobile:
    fontFamily: "DM Serif Display"
    fontSize: 32px
    fontWeight: 400
    lineHeight: 38px
    letterSpacing: -0.25px
  headline-lg:
    fontFamily: "DM Serif Display"
    fontSize: 40px
    fontWeight: 400
    lineHeight: 48px
    letterSpacing: -0.25px
  headline-lg-mobile:
    fontFamily: "DM Serif Display"
    fontSize: 30px
    fontWeight: 400
    lineHeight: 36px
    letterSpacing: -0.15px
  headline-md:
    fontFamily: "DM Serif Display"
    fontSize: 28px
    fontWeight: 400
    lineHeight: 36px
  title-lg:
    fontFamily: "DM Serif Display"
    fontSize: 22px
    fontWeight: 400
    lineHeight: 28px
  title-md:
    fontFamily: "DM Sans"
    fontSize: 18px
    fontWeight: 600
    lineHeight: 26px
  body-lg:
    fontFamily: "DM Sans"
    fontSize: 18px
    fontWeight: 400
    lineHeight: 30px
  body-md:
    fontFamily: "DM Sans"
    fontSize: 16px
    fontWeight: 400
    lineHeight: 26px
  label-lg:
    fontFamily: "DM Sans"
    fontSize: 14px
    fontWeight: 500
    lineHeight: 20px
  label-sm:
    fontFamily: "DM Sans"
    fontSize: 12px
    fontWeight: 600
    lineHeight: 16px
    letterSpacing: 1.2px
```

## 3. Global layout and UI system

### Navigation

Create a clean, responsive navigation bar: - Lenity Management logo on
the left. - Navigation links: Home, Services, Contact. - A prominent but
understated **"Schedule a Consultation"** or **"Contact Us"** CTA on the
right. - On scroll, the navigation may become a lightly blurred glass
panel with a white translucent background, subtle border and soft
shadow. - Keep the logo clear and correctly proportioned; do not
recreate or distort it. - Mobile navigation should use a compact menu
button and an accessible slide-down or slide-over menu.

### Glassmorphism rules

Use glass surfaces selectively: - `rgba(255,255,255,0.72–0.86)`
backgrounds. - `backdrop-filter: blur(14–22px)` where supported. - Fine
white or neutral borders. - Soft, diffuse shadows. - Adequate contrast
behind all text.

Apply glass surfaces to: 1. Floating hero information panel. 2.
Navigation on scroll. 3. Small callout panels over photography. 4.
Selected CTA or insight cards.

Do not apply glass effects to every card. Most content cards should use
solid white or warm neutral backgrounds for legibility and visual
balance.

### Cards

Build a consistent card system: - Border radius: 16--24 px. - Padding:
24--32 px. - Thin neutral borders. - Subtle shadows, not heavy
elevation. - Clear headings, concise supporting text and consistent icon
treatment. - Hover: slight elevation or 2--4 px upward movement, with a
smooth 180--250 ms transition. - Use cards to create visual rhythm;
avoid turning every paragraph into a separate card.

Use simple line icons from one consistent icon family. Icons should
support the content, not dominate it.

### Buttons

Primary button: - Deep navy background, white text. - Rounded corners
(10--14 px). - Comfortable horizontal padding. - Hover: slightly lighter
navy or muted teal.

Secondary button: - Transparent or white background. - Navy text and
fine navy/neutral border.

Text links: - Muted teal or navy with a subtle arrow treatment where
appropriate.

Use clear focus states and sufficiently large touch targets.

```yaml
spacing:
  gutter-xs: 4px
  gutter-sm: 8px
  gutter-md: 16px
  gutter-lg: 24px
  gutter-xl: 32px
  section: 64px
  page-margin: 24px
```

```yaml
rounded:
  sm: 8px
  DEFAULT: 12px
  md: 12px
  lg: 16px
  xl: 24px
  full: 9999px
```

## 4. Page 1 --- Home

### A. Hero section

Create a memorable, spacious hero section with a two-column composition
on desktop.

**Left column:** - Small eyebrow: "STRATEGIC MANAGEMENT • GOVERNANCE •
GROWTH" - Main headline: **"Stronger organisations begin with better
management."** - Supporting text: "Partnering with professional
associations, member-governed communities and mission-driven
organisations to deliver strong governance, transparent operations and
sustainable growth." - Primary CTA: "Let's Talk" - Secondary CTA:
"Explore Our Services"

**Right column:** - Use a large, high-quality photograph of a genuine
professional meeting or diverse group of people collaborating around a
table. - The image should feel candid, warm and editorial --- not staged
stock photography with exaggerated smiles. - Overlay one or two small
glassmorphism cards: - "Governance with clarity" - "People. Purpose.
Progress." - Use a soft sage or muted teal gradient shape behind the
image to add depth. - Keep the visual composition uncluttered.

On mobile, stack the text before the image and keep the CTA buttons easy
to tap.

### B. Trust / positioning strip

Below the hero, add a compact statement strip:

**"Management built around people, purpose and accountability."**

Use three short pillars: - Governance-first - Transparent operations -
Sustainable growth

Keep this section understated, with small icons or typographic markers.

### C. Who we are

Use an editorial split layout: - Left: section eyebrow "WHO WE ARE" and
heading **"Behind every well-run organisation is a trusted management
partner."** - Right: concise description of Lenity Management Services.

Suggested copy, retaining the existing meaning:

"Lenity Management Services is a professional management firm
specialising in the administration and growth of professional
associations, homeowners associations and member-governed communities.
We work behind the scenes to help governance structures function
effectively, operations run smoothly and leadership teams make informed
decisions."

Include a restrained "Discover our approach" link to the Services page.

### D. Mission and vision

Present Mission and Vision as two balanced, visually distinct cards: -
Mission card: warm ivory or white surface, small icon and clear
heading. - Vision card: deep navy surface with white text and a
restrained teal/champagne accent.

Preserve the current mission and vision statements and their meaning. Do
not shorten them to the point that the organisation's purpose is lost.

### E. Why choose Lenity

Use a responsive card grid, preferably 3 columns on desktop and 1 column
on narrow mobile screens.

Include the existing differentiators: 1. Customized Management Solutions
2. Expertise in Association Management 3. Innovative Technology
Integration 4. Financial Stewardship 5. Strategic Growth Initiatives 6.
Governance-focused 7. Transparent 8. Scalable 9. Experienced 10. Trusted

Because ten cards can feel repetitive, organise them into a visually
coherent grid with varied but consistent card sizes or group them into
two sections. Keep all ten ideas represented. Use concise copy derived
from the existing website; do not invent new claims.

### F. Human-centred feature section

Create a full-width photographic section with a dark navy overlay and an
editorial statement:

**"Good governance is not just about processes. It is about giving
people the clarity and confidence to move forward together."**

Use imagery of a real collaborative discussion, board meeting or
community engagement. Keep the text readable and the image secondary to
the message.

### G. Closing CTA

Create a strong but welcoming CTA panel: - Heading: **"Ready to
strengthen your impact?"** - Supporting copy: "Let's explore how
thoughtful management, clear governance and practical support can help
your organisation move forward." - Button: "Contact Lenity"

Use a dark navy or muted teal background with a subtle gradient and
restrained decorative shapes.

## 5. Page 2 --- Services

### A. Services hero

Use a clean, confident heading:

**"Practical management. Stronger organisations."**

Supporting text: "From governance and administration to financial
coordination, programmes and member engagement, Lenity provides the
support that helps organisations operate with confidence."

Use a smaller supporting photograph or abstract editorial image, rather
than repeating the exact homepage hero composition.

### B. Service categories

Present the four existing service categories as substantial cards. Use a
2 × 2 grid on desktop, stacking on mobile.

**1. Association & Community Management** - Governance and board
support - Membership and resident administration - Policy, bylaws and
house rules administration - Committee coordination and meeting
facilitation - AGM and election support

**2. Financial & Administrative Support** - Budget preparation and
planning - Dues and service charge coordination - Financial reporting
and transparency tools - Administrative operations support

**3. Programs, Training & Events** - Conferences and annual meetings -
Training and professional development programmes - Sponsorship and
partnership coordination - Community and stakeholder engagement events

**4. Communication & Engagement** - Member and resident communications -
Digital communication systems - Feedback, issue tracking and engagement
strategies

Each card should include: - A simple line icon. - Category number or
small label. - A concise introductory sentence. - The service list with
clear spacing. - A subtle link or CTA: "Discuss this service".

Use a mixture of solid white cards and one or two softly tinted cards.
Avoid four identical oversized blocks with excessive empty space.

### C. Who we support

Create a section titled:

**"Management that adapts to your organisation."**

Use a row or grid of compact cards for the organisation types already
identified: - Professional and trade associations. - Member-governed
residential communities. - Nonprofit and mission-based organisations. -
Educational and training bodies. - Industry networks. - Emerging
associations.

Explain that Lenity's governance-first model is industry-agnostic. Do
not imply that every organisation type is an existing client.

### D. Our approach

Show the five principles as a horizontal process or five connected
cards:


 **Governance** --- Clear roles, policies and accountability.

 **Transparency** --- Open communication and reliable reporting.

 **Sustainability** --- Systems designed for long-term success.

 **Partnership** --- Collaborative leadership support.

 **Adaptability** --- Solutions tailored to each organisation's
    environment.
Use subtle connector lines or numbered markers. On mobile, turn this
into a vertical sequence.

### E. Services CTA

Heading: **"Let's build a stronger foundation for your organisation."**

CTA: "Start a Conversation"

## 6. Page 3 --- Contact

### A. Contact hero

Heading: **"Let's start a conversation."**

Supporting copy: "Whether you are strengthening an established
organisation or building the systems for what comes next, we would be
glad to hear from you."

Use a warm, welcoming layout with a small photograph or calm abstract
background.

### B. Contact information

Create a prominent contact card showing the verified details currently
on the website: - Email: `laura@lenitymanagement.com` - Operations:
"Global Operations"

Make the email address a working `mailto:` link.

Do not invent a phone number, street address, office location or social
media handle. Only show social links if verified URLs are supplied.

### C. Contact form

Use a clean, accessible form card with: - First name (required) - Last
name (required) - Email (required) - Subject (required) - Message
(required) - Submit button: "Send Message"

Include: - Clear labels above fields. - Helpful validation messages. -
Visible required-field indicators. - Focus and error states. - A clear
success confirmation after successful submission. - Loading/disabled
state while submitting. - A spam-protection mechanism that does not
inconvenience legitimate users.

Do not create a fake submission success state if no backend integration
exists. Preserve the current form's intended functionality when
implementing the redesign.

## 7. Footer

Use a deep navy footer with: - Lenity Management logo. - A short company
positioning statement. - Navigation: Home, Services, Contact. - Contact
email: `laura@lenitymanagement.com`. - "Global Operations" where
appropriate. - Copyright: "© 2026 Lenity Management. All rights
reserved."

Keep the footer elegant and compact. Do not add invented social links or
office details.

## 8. Photography and imagery direction

Photography is essential to making the website feel human.

Use authentic-looking, premium editorial photography featuring: -
Diverse professionals collaborating in a boardroom. - Association or
community leaders in discussion. - People reviewing documents and
planning together. - Professional training, workshops and stakeholder
engagement. - Welcoming residential community environments where
relevant.

Image treatment: - Natural daylight. - Warm, neutral colour grading. -
Realistic expressions and body language. - Contemporary professional
environments. - A mix of close-up human moments and wider contextual
scenes.

Avoid: - Generic handshake photos. - Overly posed corporate stock
imagery. - Artificial-looking AI faces or hands. - Excessive abstract 3D
shapes. - Random technology imagery unrelated to association
management. - Reusing the same hero photograph on every page.

Use image placeholders only where necessary, and make the intended
subject clear to Google Stitch.

## 9. Motion and interaction

Keep motion restrained and purposeful: - Smooth anchor scrolling. -
Subtle card elevation on hover. - Gentle image reveal or fade-in as
sections enter view. - Soft navigation background transition on
scroll. - Clear button hover, pressed and focus states. - Mobile menu
transition that feels quick and unobtrusive.

Avoid: - Large parallax effects. - Constant floating animations. -
Excessive scroll-triggered effects. - Animated gradients that compete
with content. - Long entrance animations that delay access to
information.

Respect `prefers-reduced-motion`.

```yaml
motion:
  state-change:
    duration: 180ms
    delay: 0ms
    timingFunction: ease-out
  card-hover:
    duration: 220ms
    delay: 0ms
    timingFunction: cubic-bezier(0.2, 0, 0, 1)
  surface-enter:
    duration: 250ms
    delay: 0ms
    timingFunction: cubic-bezier(0.2, 0, 0, 1)
  surface-exit:
    duration: 150ms
    delay: 0ms
    timingFunction: cubic-bezier(0.3, 0, 1, 1)
```

## 10. Responsive behaviour

Design mobile-first and ensure the desktop composition scales down
gracefully.

**Desktop (≥1200 px):** - Wide editorial layouts. - Two-column hero. -
Three-column benefit grids. - Two-column service cards. - Generous
whitespace.

**Tablet (768--1199 px):** - Reduced heading sizes and section
spacing. - Two-column card grids where appropriate. - Navigation adapts
before it becomes crowded.

**Mobile (\<768 px):** - Single-column content. - Compact navigation
with accessible menu. - Full-width or stacked CTA buttons. - Cards with
comfortable padding. - No horizontal overflow. - Body text at least 16
px. - Large, readable form controls. - Hero image placed after the main
message and CTAs.

## 11. Accessibility and usability

-   Maintain WCAG AA contrast for text and interactive elements.
-   Never rely on colour alone to communicate status.
-   Use semantic heading order and clear labels.
-   Provide keyboard-visible focus indicators.
-   Add meaningful alt text to informative images.
-   Ensure buttons and links have descriptive names.
-   Keep touch targets approximately 44 × 44 px or larger.
-   Avoid low-contrast glass panels over photographs.
-   Ensure forms are keyboard accessible and announce validation
    feedback appropriately.

## 12. Content and implementation guardrails


 Preserve the Lenity Management name, logo and business positioning.

 Retain the existing Home, Services and Contact information
    architecture.

 Preserve the existing service categories, service lists, mission,
    vision, values and contact email.

 Improve grammar and readability where needed without changing the
    meaning.

 Do not fabricate client names, testimonials, case studies, awards,
    certifications, metrics, team members or office locations.

 Do not turn the site into a software product landing page or a
    generic property-management-only website.

 Do not remove the professional association and member-governed
    organisation focus.

 Keep the visual language consistent across all pages.

 Use reusable components and a consistent spacing, typography, colour
    and card system.

Prioritise clarity, credibility, accessibility, responsive behaviour
    and conversion over decoration.
## 13. Desired final impression

When a visitor lands on the website, they should immediately understand:

-   What Lenity Management does.
-   Who the organisation serves.
-   Why governance, transparency and partnership matter.
-   What services are available.
-   How to begin a conversation.

The website should feel like a **trusted international management
partner: composed, capable, thoughtful and genuinely human.**

### Final instruction to Google Stitch

Generate a cohesive, high-fidelity, responsive website design for all
three pages --- Home, Services and Contact --- using this specification
and the existing website as the content reference.

Prioritise a distinctive homepage, a clear services experience and a
welcoming contact journey. Use restrained glassmorphism, sophisticated
card layouts, strong editorial typography, authentic human photography
and generous whitespace. Maintain a consistent design system across
every page. Do not invent company information or use generic
dashboard-style layouts.

## Components

Component implementations live as individual HTML sticker sheet files in
`components/`. Each file contains the canonical, styled HTML components with
`<!-- COMPONENT: name -->` comment markers. Read each file before use.

- **Button** → `@components/button.html` — `button-primary`, `button-icon`, `button-with-icon`
- **Card** → `@components/card.html` — `card-elevated`, `card-action`, `card-interactive`, `card-interactive-2`
- **Input Field** → `@components/input-field.html` — `input-field-text`, `input-field-icon`
- **Typography** → `@components/typography.html` — `typography-display`, `typography-body`, `typography-label`
