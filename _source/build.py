#!/usr/bin/env python3
"""Generates the Lenity multi-page static site into ./dist from shared templates."""
import json, shutil, html
from pathlib import Path

ROOT = Path(__file__).parent
DIST = ROOT / 'dist'
DOMAIN = 'https://lenitymanagement.com/'
EMAIL = 'laura@lenitymanagement.com'
e = html.escape

# --------------------------------------------------------------------------- data
IMG = {  # served path, alt text
    'hero': ('images/hero-conference.jpg', 'Delegates at an international congress, with a panel on stage in front of a world map'),
    'nairobi': ('images/nairobi-skyline.jpg', 'Nairobi skyline at dusk'),
    'association': ('images/svc_association.jpg', 'Association leaders in a governance meeting'),
    'conference': ('images/svc_conference.jpg', 'Plenary session at an international conference'),
    'mice': ('images/svc_mice.jpg', 'Evening reception at an East African lodge overlooking the savanna'),
    'secretariat': ('images/svc_secretariat.jpg', 'Nairobi central business district skyline'),
    'sponsorship': ('images/svc_sponsorship.jpg', 'Delegates walking through a conference exhibition hall'),
    'advisory': ('images/svc_advisory.jpg', 'Institutional leaders in a strategy discussion'),
}

S = [
 dict(id='association-management', t='Association Management', short='Association Management', k='Division 01 · AMC', img='association',
  s='Governance, membership, financial administration and organizational growth.',
  lead='Comprehensive management solutions that enable associations and professional societies to focus on their mission while we manage their operations, governance, membership and growth.',
  body='We can serve as your management office — from executive director services and board support to financial administration and member programs — with clear reporting to your board at every stage.',
  o=['Executive director services','Governance and board support','Membership recruitment and retention','Financial administration','Committee management','Accreditation support','Professional development programs'],
  f='Professional associations, medical and scientific societies, trade bodies and international membership organizations in the United States and Africa.',
  aud='Associations and professional societies',
  v='Dedicated executive direction and institutional continuity, without the fixed overhead of building an internal administrative staff.',
  cta=('proposal','Request a Proposal'), ask='Looking for a management partner?', askp='Tell us about your association, your members and where you want to be in three years.',
  seo='Association Management Company USA and Africa'),
 dict(id='conference-management', t='Professional Conference Organization', short='Conference Organization', k='Division 02 · PCO', img='conference',
  s='End-to-end planning and delivery of international conferences, congresses and exhibitions.',
  lead='End-to-end management of international conferences, congresses, exhibitions, annual meetings and institutional forums.',
  body='From the bid to host through registration, programme, speakers, exhibition and on-site logistics, we manage the whole event cycle — including professional conference organization in Kenya with our proposed Nairobi partner.',
  o=['Conference bidding and feasibility','Delegate registration management','Scientific and abstract programs','Speaker management','Exhibitions and floor-plan logistics','Audiovisual production','On-site venue and protocol logistics'],
  f='International associations, medical societies and institutions planning congresses and annual meetings — including professional conference organization in Kenya with our proposed Nairobi partner.',
  aud='Associations, institutions, international bodies',
  v='Coordinated congress delivery from the first destination bid through programme execution and post-event reporting — with one accountable organizer.',
  cta=('bid','Conference Bidding Support'), ask='Planning a congress or a bid?', askp='Share the event, likely dates and host-city ambitions. We will outline how we would approach it.',
  seo='Professional Conference Organizer Kenya'),
 dict(id='mice', t='MICE & Destination Management', short='MICE & Destination', k='Division 03 · MICE', img='mice',
  s='Meetings, incentives, conferences, exhibitions and destination experiences.',
  lead='Integrated solutions for meetings, incentive travel, conferences, exhibitions, corporate retreats and international delegations.',
  body='We plan business events and destination programmes with Nairobi as a regional hub, working with tour and travel partners in Kenya and Uganda.',
  o=['Corporate meetings and summits','Incentive travel','International delegations','Board and leadership retreats','Trade and institutional exhibitions','Destination experiences in Kenya and Uganda'],
  f='Corporations, associations and public institutions bringing executive groups and delegations to East Africa, with Nairobi as a regional hub.',
  aud='Corporations, associations, delegations',
  v='Well-run business travel and events in East Africa, coordinated end to end by one team that knows the destination.',
  cta=('proposal','Plan an East Africa Delegation'), ask='Bringing a group to East Africa?', askp='Tell us about the group, the purpose of the trip and your preferred dates.',
  seo='MICE Management Company Nairobi'),
 dict(id='regional-secretariat', t='Africa Regional Secretariat', short='Regional Secretariat', k='Division 04 · Regional Secretariat', img='secretariat',
  s='A cost-effective regional presence for international organizations in Africa.',
  lead='A cost-effective solution for international organizations seeking regional representation, membership development and operational support in Africa.',
  body='We act as your regional office in Africa — representing your organization, developing chapters and members, administering regional activity and reporting back to your headquarters.',
  o=['Institutional African representation','Regional chapter development','Ongoing regional administration','Government and stakeholder engagement','Reporting to headquarters','Regional membership expansion'],
  f='International associations, medical societies, professional bodies, universities and development organizations that want an African presence without opening a permanent office.',
  aud='International associations and development organizations',
  v='A credible regional presence and chapter administration in Africa, without the fixed cost and compliance burden of opening a permanent branch office.',
  cta=('consult','Schedule a Consultation'), ask='Considering an African presence?', askp='Tell us which markets matter to you and what your members or stakeholders need locally.',
  seo='Africa Regional Secretariat Services'),
 dict(id='sponsorship', t='Sponsorship & Revenue Development', short='Sponsorship & Revenue', k='Division 05 · Revenue', img='sponsorship',
  s='Commercial partnerships, sponsorship acquisition and exhibition sales.',
  lead='Strategic commercial partnerships, sponsorship acquisition, exhibition sales and sustainable non-dues revenue development.',
  body='We help associations and conference organizers build sponsor programs, exhibition sales and member growth that last beyond a single event.',
  o=['Corporate sponsorship acquisition','Fundraising support','Membership growth campaigns','Commercial partner structuring','Exhibition and pavilion sales','Sponsor prospectus development'],
  f='Associations, scientific societies and conference organizers looking to diversify income and formalize long-term partner programs.',
  aud='Associations and conference organizers',
  v='Structured commercial programs that diversify non-dues revenue and turn one-off event sponsors into multi-year partners.',
  cta=('proposal','Discuss Revenue Strategy'), ask='Need to grow revenue?', askp='Tell us about your current income mix and the events or programs you want to commercialize.',
  seo='Conference Sponsorship Management'),
 dict(id='consulting', t='Institutional Advisory & Management Consulting', short='Institutional Advisory', k='Division 06 · Advisory', img='advisory',
  s='Strategy, governance review, market entry and operational improvement.',
  lead='Governance, strategic planning, organizational development, stakeholder engagement and operational transformation for cross-border institutions.',
  body='We advise boards and leadership teams on strategy, governance and operations — including organizations planning market entry in Africa.',
  o=['Multi-year strategic planning','Organizational development','African market entry advisory','Board and governance review','Stakeholder mapping and engagement','Operational improvement'],
  f='Boards of directors, government agencies, development institutions and organizations entering African markets or restructuring operations.',
  aud='Boards, institutions, government agencies',
  v='Board-level advice grounded in practical, cross-continental delivery — not theoretical reports.',
  cta=('consult','Schedule an Advisory Consultation'), ask='Facing a strategic decision?', askp='Tell us about the challenge and the timeline your board or leadership is working to.',
  seo='Institutional Management Consulting Africa'),
]
SVC_BY = {s['id']: s for s in S}

IND = [
 ('Professional Associations','Trade bodies, legal and professional societies, and membership organizations needing governance, membership and event support.',['association-management','conference-management','sponsorship']),
 ('Healthcare & Medical Societies','Medical and scientific societies running congresses, continuing education and international chapters.',['conference-management','regional-secretariat','association-management']),
 ('Government & Public Sector','Agencies and public institutions organizing forums, delegations and stakeholder programs.',['consulting','mice','conference-management']),
 ('NGOs & Development Agencies','Development organizations needing regional representation, convenings and partner engagement in Africa.',['regional-secretariat','consulting','conference-management']),
 ('Corporate Organizations','Companies planning meetings, incentives, exhibitions and market entry in East Africa.',['mice','consulting','sponsorship']),
 ('Education & Research','Universities and research bodies hosting conferences and building international networks.',['conference-management','association-management','regional-secretariat']),
]
AF = [
 ('Regional Secretariat','A regional office function for your organization, managed on your behalf with structured reporting to headquarters.'),
 ('Membership Expansion','Recruit and serve individual members, national chapters and institutional partners across priority African markets.'),
 ('International Conferences','Bid for, plan and deliver international congresses, scientific meetings and exhibitions in African host cities.'),
 ('Local Partnerships','Introductions to government, public-sector, university and private-sector stakeholders.'),
 ('Market Entry Support','Local research, stakeholder mapping and on-the-ground support for organizations entering East African markets.'),
 ('Institutional Representation','A trusted local presence representing your organization at regional meetings, forums and institutional engagements.'),
]
CAPS = ['International conferences and congresses','Association and professional society management','Regional secretariat services','Meetings, incentives, conferences and exhibitions','Institutional and corporate communications','Sponsorship and commercial development','Stakeholder engagement','African operational and logistical support']
NAV = [('index.html','Home'),('about.html','About Us'),('services.html','Our Services'),('industries.html','Industries'),('africa-solutions.html','Africa Solutions'),('partnerships.html','Partnerships'),('experience.html','Experience'),('insights.html','Insights'),('contact.html','Contact')]
MOBILE_NAV = [('index.html','Home'),('about.html','About Us'),('services.html','Our Services'),('industries.html','Industries We Serve'),('africa-solutions.html','Africa Solutions'),('partnerships.html','Strategic Partnerships'),('experience.html','Our Experience'),('insights.html','Insights'),('contact.html','Contact Us')]

def c(kind, service=None):
    """Contact link for a request type, optionally preselecting a service."""
    u = f'contact.html?type={kind}'
    if service: u += '&amp;service=' + service.replace('&', '%26').replace(' ', '+')
    return u
def pad(i): return f'{i:02d}'
AR = '<span class="ar" aria-hidden="true">→</span>'

def fig(key, ratio='r-land', cap='Illustrative photography', cls='', eager=False, w=1200, h=675):
    src, alt = IMG[key]
    load = 'fetchpriority="high"' if eager else 'loading="lazy" decoding="async"'
    capt = f'<figcaption>{cap}</figcaption>' if cap else ''
    return f'<figure class="fig {cls}"><div class="frame {ratio}"><img src="{src}" alt="{e(alt)}" width="{w}" height="{h}" {load}></div>{capt}</figure>'

LOGO = '<svg viewBox="0 0 118 16" aria-hidden="true"><path d="M4 14 C 34 1, 84 -1, 116 9" fill="none" stroke="#C6A66A" stroke-width="3" stroke-linecap="round"/></svg><b>LENITY</b><small>MANAGEMENT SERVICES</small>'

# --------------------------------------------------------------------------- shell
def shell(file, title, desc, body, current, routes=True, jsonld=None):
    cur = lambda h: ' aria-current="page"' if h == current else ''
    nav = ''.join(f'<a href="{h}"{cur(h)}>{l}</a>' for h, l in NAV if h != 'index.html')
    mnav = ''.join(f'<a href="{h}"{cur(h)}><span class="num">{pad(i+1)}</span>{l}</a>' for i, (h, l) in enumerate(MOBILE_NAV))
    canon = DOMAIN + ('' if file == 'index.html' else file)
    ld = f'<script type="application/ld+json">{json.dumps(jsonld, ensure_ascii=False)}</script>\n' if jsonld else ''
    svc_links = ''.join(f'<li><a href="{s["id"]}.html">{e(s["t"])}</a></li>' for s in S)
    routes_html = f'''
<section class="routes bg-navy dark sec" aria-labelledby="routesH">
  <div class="w">
    <div>
      <p class="eyebrow">Work with us</p>
      <h2 id="routesH">Your Vision. Our Expertise.</h2>
      <p>Let us help you build stronger organizations and deliver exceptional global experiences.</p>
      <p class="mail">Or write directly to <a class="inline-link" href="mailto:{EMAIL}">{EMAIL}</a></p>
    </div>
    <nav class="rlist" aria-label="Ways to engage">
      <a class="key" href="{c('proposal')}">Request a Proposal <span aria-hidden="true">→</span></a>
      <a class="key" href="{c('rfp')}">Submit an RFP <span aria-hidden="true">→</span></a>
      <a href="{c('consult')}">Schedule a Consultation <span aria-hidden="true">→</span></a>
      <a href="{c('bid')}">Conference Bidding Support <span aria-hidden="true">→</span></a>
      <a href="{c('partner')}">Become a Strategic Partner <span aria-hidden="true">→</span></a>
      <a href="{c('profile')}">Request Company Profile <span aria-hidden="true">→</span></a>
      <a href="{c('capability')}">Request Capability Statement <span aria-hidden="true">→</span></a>
    </nav>
  </div>
</section>''' if routes else ''
    return f'''<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>{e(title)}</title>
<meta name="description" content="{e(desc)}">
<link rel="canonical" href="{canon}">
<meta name="theme-color" content="#102C40">
<meta property="og:type" content="website">
<meta property="og:site_name" content="Lenity Management Services">
<meta property="og:title" content="{e(title)}">
<meta property="og:description" content="{e(desc)}">
<meta property="og:url" content="{canon}">
<meta property="og:image" content="{DOMAIN}images/hero-conference.jpg">
<meta name="twitter:card" content="summary_large_image">
<link rel="icon" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 32 32'%3E%3Crect width='32' height='32' fill='%23102C40'/%3E%3Cpath d='M6 12 C 13 7, 21 7, 27 10' fill='none' stroke='%23C6A66A' stroke-width='2.2' stroke-linecap='round'/%3E%3Ctext x='16' y='26' font-family='Georgia,serif' font-size='13' fill='white' text-anchor='middle'%3EL%3C/text%3E%3C/svg%3E">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@600;700&amp;family=Open+Sans:wght@400;600&amp;display=swap" rel="stylesheet">
<link rel="stylesheet" href="assets/site.css">
{ld}</head>
<body>
<a class="skip" href="#main">Skip to content</a>
<div class="util"><div class="w">
  <span class="regions">United States<i>·</i>Africa<i>·</i>International</span>
  <a href="mailto:{EMAIL}">{EMAIL}</a>
</div></div>
<header class="hd"><div class="w">
  <a class="logo" href="index.html" aria-label="Lenity Management Services — home">{LOGO}</a>
  <nav class="nav" aria-label="Primary">{nav}</nav>
  <a class="btn btn-gold btn-sm hd-cta" href="{c('proposal')}">Request a Proposal</a>
  <button class="burger" id="burger" type="button" aria-controls="mm" aria-expanded="false">Menu <i aria-hidden="true"></i></button>
</div></header>
<div class="mm dark" id="mm" role="dialog" aria-modal="true" aria-label="Site menu" aria-hidden="true">
  <div class="mm-top"><a class="logo" href="index.html" aria-label="Lenity Management Services — home">{LOGO}</a><button class="mm-x" id="mmClose" type="button">Close <i aria-hidden="true"></i></button></div>
  <nav aria-label="Mobile">{mnav}</nav>
  <div class="mm-foot">
    <a class="btn btn-gold" href="{c('proposal')}">Request a Proposal</a>
    <a class="btn btn-ghost" href="{c('rfp')}">Submit an RFP</a>
    <p>{EMAIL}<br>United States · Africa · International</p>
  </div>
</div>
<main id="main" tabindex="-1">
{body}
</main>
{routes_html}
<footer class="ft">
  <div class="w ft-grid">
    <div class="ft-brand">
      <a class="logo" href="index.html" aria-label="Lenity Management Services — home">{LOGO}</a>
      <p>Global Management Expertise. Local Execution. Lasting Impact.</p>
      <p><a class="inline-link" href="mailto:{EMAIL}">{EMAIL}</a></p>
    </div>
    <nav aria-labelledby="ftS"><h2 id="ftS">Services</h2><ul><li><a href="services.html">All Services</a></li>{svc_links}</ul></nav>
    <nav aria-labelledby="ftC"><h2 id="ftC">Company</h2><ul><li><a href="about.html">About Us</a></li><li><a href="industries.html">Industries We Serve</a></li><li><a href="africa-solutions.html">Africa Solutions</a></li><li><a href="partnerships.html">Strategic Partnerships</a></li><li><a href="experience.html">Our Experience</a></li><li><a href="insights.html">Insights</a></li></ul></nav>
    <nav aria-labelledby="ftW"><h2 id="ftW">Work With Us</h2><ul><li><a href="{c('proposal')}">Request a Proposal</a></li><li><a href="{c('rfp')}">Submit an RFP</a></li><li><a href="{c('consult')}">Schedule a Consultation</a></li><li><a href="{c('profile')}">Request Company Profile</a></li><li><a href="{c('partner')}">Become a Strategic Partner</a></li><li><a href="contact.html">Contact Us</a></li></ul></nav>
  </div>
  <div class="ft-legal"><div class="w"><span>© <span data-year>2026</span> Lenity Management Services</span><span>United States | Africa | International · Photography is illustrative</span></div></div>
</footer>
<script src="assets/site.js" defer></script>
</body>
</html>
'''

def mast(crumbs, h1, lead, eyebrow=None):
    trail = '<a href="index.html">Home</a>' + ''.join(
        (f'<span aria-hidden="true">/</span><a href="{h}">{e(l)}</a>' if h else f'<span aria-hidden="true">/</span><span aria-current="page">{e(l)}</span>') for h, l in crumbs)
    eb = f'<p class="eyebrow">{eyebrow}</p>' if eyebrow else ''
    return f'''<section class="mast dark"><div class="w">
  <div><nav class="crumb" aria-label="Breadcrumb">{trail}</nav>{eb}<h1>{h1}</h1></div>
  <p class="lead">{lead}</p>
</div></section>'''

ORG_LD = {"@context":"https://schema.org","@type":"ProfessionalService","name":"Lenity Management Services","url":DOMAIN,"email":EMAIL,
          "slogan":"Global Management Expertise. Local Execution. Lasting Impact.",
          "description":"International association management, professional conference organization, MICE and regional secretariat solutions connecting the United States and Africa.",
          "areaServed":["United States","Africa","International"],"knowsAbout":[s['t'] for s in S]}
def crumb_ld(items):
    return {"@context":"https://schema.org","@type":"BreadcrumbList","itemListElement":[{"@type":"ListItem","position":i+1,"name":n,"item":DOMAIN+u} for i,(u,n) in enumerate([('', 'Home')]+items)]}

pages = {}

# =========================================================================== HOME
first = S[0]
dindex = ''.join(f'''<a href="{s["id"]}.html" data-pv data-img="{IMG[s["img"]][0]}" data-alt="{e(IMG[s["img"]][1])}" data-label="{e(s["k"])}" data-title="{e(s["t"])}" data-lead="{e(s["lead"])}" data-who="{e(s["f"])}" data-short="{e(s["short"])}"{' class="is-active"' if i == 0 else ''}>
  <span class="num">{pad(i+1)}</span><h3>{e(s["t"])}</h3><span class="go" aria-hidden="true">→</span><p>{e(s["s"])}</p></a>''' for i, s in enumerate(S))
pages['index.html'] = ('Lenity Management Services | Global Association & Conference Management',
 'International association management, professional conference organization, MICE and regional secretariat solutions connecting the United States and Africa.', f'''
<section class="hero dark" aria-labelledby="heroH">
  <div class="w">
    <div>
      <p class="eyebrow">International management &amp; conference solutions</p>
      <h1 id="heroH">Empowering Organizations. Connecting Continents.</h1>
      <p class="sub">Global Management Expertise. Local Execution. Lasting Impact.</p>
      <p class="lead">We help international associations, professional societies, government agencies and institutions govern effectively, deliver global conferences and build a lasting presence across the United States and Africa.</p>
      <div class="ctas">
        <a class="btn btn-gold" href="{c('proposal')}">Request a Proposal {AR}</a>
        <a class="btn btn-ghost" href="{c('rfp')}">Submit an RFP</a>
      </div>
      <p class="aside">Prefer to talk first? <a class="inline-link" href="{c('consult')}">Schedule a consultation</a></p>
    </div>
    {fig('hero', 'r-hero', 'Illustrative photography', 'ruled', eager=True, w=1400, h=800)}
  </div>
  <div class="corridor"><div class="w">
    <div class="node"><b>United States</b><span>Association &amp; institutional management, governance and business development</span></div>
    <div class="bridge" aria-hidden="true"><i></i><i></i></div>
    <div class="node r"><b>Nairobi, Kenya</b><span>African delivery with our proposed strategic partner, Global Digital Centre</span></div>
  </div></div>
</section>

<section class="sec" aria-labelledby="posH">
  <div class="w">
    <div class="g-5-7">
      <div><p class="eyebrow">Who we are</p><h2 id="posH">One Partner. Integrated Solutions.</h2></div>
      <div>
        <p class="lead lead-ink">We go beyond traditional association administration. Lenity Management Services is an international management and consulting firm providing integrated association management, professional conference organization, institutional administration and strategic business solutions.</p>
        <p>We partner with professional associations, medical and scientific societies, corporations, government agencies and development organizations to strengthen their governance, deliver complex international meetings and expand into African markets with confidence.</p>
        <a class="tlink" href="about.html">About Lenity {AR}</a>
      </div>
    </div>
    <div class="models" role="list" aria-label="Three business models, one partner">
      <div role="listitem"><b>AMC</b><p class="t-md">Association Management</p><p>Managing organizations and professional societies — governance, membership and operations.</p></div>
      <div role="listitem"><b>PCO</b><p class="t-md">Professional Conference Organization</p><p>Managing international congresses, conferences and exhibitions, from bid to delivery.</p></div>
      <div role="listitem"><b>MICE</b><p class="t-md">MICE &amp; Institutional Solutions</p><p>Connecting global organizations with African markets, resources and opportunities.</p></div>
    </div>
  </div>
</section>

<section class="sec bg-grey" aria-labelledby="divH">
  <div class="w">
    <div class="sec-head">
      <div><p class="eyebrow">Our core services</p><h2 id="divH">Six Specialized Divisions</h2></div>
      <p class="lead">Engaged individually or as one coordinated international mandate.</p>
    </div>
    <div class="dossier" data-dossier>
      <aside class="preview" aria-label="Selected division">
        <div class="frame"><img id="pvImg" src="{IMG[first['img']][0]}" alt="{e(IMG[first['img']][1])}" width="1200" height="460" loading="lazy" decoding="async"></div>
        <div class="body" aria-live="polite">
          <span class="label" id="pvLabel">{e(first['k'])}</span>
          <h3 id="pvTitle">{e(first['t'])}</h3>
          <p id="pvLead" class="mb-0">{e(first['lead'])}</p>
          <p class="who"><b class="label">Intended audience</b><span id="pvWho">{e(first['f'])}</span></p>
          <a class="btn btn-navy btn-sm" id="pvLink" href="{first['id']}.html">Explore {e(first['short'])} {AR}</a>
        </div>
      </aside>
      <div>
        <nav class="dindex" aria-label="Service divisions">{dindex}</nav>
        <div class="dindex-foot">
          <p><strong>Also available:</strong> community management for homeowner associations, condominiums and member-governed communities.</p>
          <a class="tlink" href="services.html">All services {AR}</a>
        </div>
      </div>
    </div>
  </div>
</section>

<section class="sec bg-navy dark afx" aria-labelledby="afxH">
  <div class="w g-5-7 ai-c">
    <div class="afx-fig">{fig('nairobi', 'r-city', 'Nairobi, Kenya — illustrative photography', w=1000, h=600)}</div>
    <div>
      <p class="eyebrow">Flagship · Lenity Africa Solutions</p>
      <h2 id="afxH">Connecting Global Organizations with Africa</h2>
      <p>Africa presents significant opportunities for international collaboration, professional development, institutional growth and business expansion. Lenity helps organizations establish a credible regional presence — without the overhead of building a permanent office.</p>
      <ul class="clist">{''.join(f'<li><span class="num">{pad(i+1)}</span>{e(a[0])}</li>' for i, a in enumerate(AF))}</ul>
      <div class="ctas">
        <a class="btn btn-gold" href="africa-solutions.html">Your Gateway to Africa {AR}</a>
        <a class="btn btn-ghost" href="{c('bid')}">Conference Bidding Support</a>
      </div>
    </div>
  </div>
</section>

<section class="sec" aria-labelledby="allyH">
  <div class="w g-5-7">
    <div>
      <p class="eyebrow">Strategic partnership</p>
      <h2 id="allyH">Global Expertise. African Execution.</h2>
      <div class="lockup" role="img" aria-label="Lenity and GDC"><b>LENITY</b><i>×</i><b>GDC</b></div>
      <p class="status">Proposed alliance · subject to formal approval</p>
      <p style="margin-top:22px">Our proposed alliance with Global Digital Centre (GDC) in Nairobi pairs international association management with African event production and communications. Lenity remains an independent company.</p>
      <a class="tlink" href="partnerships.html">About the partnership {AR}</a>
    </div>
    <dl class="drows ruled">
      <div><dt class="term">Lenity Management Services<small>United States · independent firm</small></dt><dd style="margin:0"><p>Organizational leadership, association management, governance, membership development, institutional administration, sponsorship and international business development.</p></dd></div>
      <div><dt class="term">Global Digital Centre<small>Nairobi, Kenya · proposed partner</small></dt><dd style="margin:0"><p>Event management, audiovisual production, strategic communications, marketing, branding, exhibition support and interpretation services.</p></dd></div>
      <div><dt class="term">Together<small>One coordinated approach</small></dt><dd style="margin:0"><p>International conferences, regional secretariat services, stakeholder engagement and African operational support — through one accountable point of contact.</p></dd></div>
    </dl>
  </div>
</section>

<section class="sec bg-grey" aria-labelledby="whyH">
  <div class="w g-4-8">
    <div class="sticky"><p class="eyebrow">Why Lenity</p><h2 id="whyH">Built for organizations that work across borders.</h2></div>
    <dl class="drows ruled">
      <div><dt class="term"><span class="num" style="display:block;margin-bottom:8px">01</span>Global Perspective</dt><dd style="margin:0"><p>International management experience and an understanding of diverse organizational and regulatory environments.</p></dd></div>
      <div><dt class="term"><span class="num" style="display:block;margin-bottom:8px">02</span>Integrated Expertise</dt><dd style="margin:0"><p>Association management, conferences, communications and institutional development delivered through one coordinated approach.</p></dd></div>
      <div><dt class="term"><span class="num" style="display:block;margin-bottom:8px">03</span>Local Knowledge</dt><dd style="margin:0"><p>Strategic African partnerships supporting regional execution, venue logistics and stakeholder engagement.</p></dd></div>
      <div><dt class="term"><span class="num" style="display:block;margin-bottom:8px">04</span>Governance &amp; Accountability</dt><dd style="margin:0"><p>Transparent management practices, clear financial reporting and responsible leadership.</p></dd></div>
      <div><dt class="term"><span class="num" style="display:block;margin-bottom:8px">05</span>Results-Driven Solutions</dt><dd style="margin:0"><p>Services structured to strengthen organizational performance, member engagement and long-term sustainability.</p></dd></div>
    </dl>
  </div>
</section>

<section class="sec" aria-labelledby="indH">
  <div class="w">
    <div class="sec-head">
      <div><p class="eyebrow">Industries we serve</p><h2 id="indH">Sectors We Support</h2></div>
      <a class="tlink" href="industries.html">Explore sector capabilities {AR}</a>
    </div>
    <ul class="matrix">{''.join(f'<li><span class="num">{pad(i+1)}</span><h3>{e(x[0])}</h3><p>{e(x[1])}</p></li>' for i, x in enumerate(IND))}</ul>
  </div>
</section>''', 'index.html', [ORG_LD])

# =========================================================================== ABOUT
pages['about.html'] = ('About Us | International Association Management Company',
 'Background, leadership, mission and cross-continental capabilities of Lenity Management Services across the United States and Africa.',
 mast([(None, 'About Us')], 'An international management company built for institutional trust.',
      'Lenity serves boards, societies and institutions that operate across borders — and need one accountable partner to manage their organization, their meetings and their growth into new markets.', 'About Lenity') + f'''
<section class="sec" aria-labelledby="whoH">
  <div class="w g-7-5 ai-s">
    <div>
      <p class="eyebrow">Who we are</p>
      <h2 id="whoH" style="margin-bottom:28px">Operating at the intersection of governance, congresses and regional delivery.</h2>
      <p class="lead lead-ink">Lenity Management Services is an international management and consulting firm providing integrated association management, professional conference organization, institutional administration and strategic business solutions.</p>
      <p>Rather than separating organizational administration from international event delivery, we bring three complementary disciplines together under one independent company: Association Management (AMC), Professional Conference Organization (PCO), and MICE and Institutional Solutions.</p>
      <p>This lets international associations, medical societies, government agencies and development bodies engage one accountable partner for their governance, their flagship congresses and their expansion into African markets.</p>
    </div>
    <aside class="panel" aria-labelledby="footH">
      <p class="label" style="color:var(--teal)">Geographic footprint</p>
      <h3 id="footH" class="sr">Geographic footprint</h3>
      <dl class="drows" style="margin:0">
        <div style="grid-template-columns:1fr;padding:18px 0;border-bottom:1px solid var(--hairline)"><dt class="term">United States<small>Tampa, Florida</small></dt><dd style="margin:0"><p>Association management, board governance, financial administration and professional society operations.</p></dd></div>
        <div style="grid-template-columns:1fr;padding:18px 0;border-bottom:1px solid var(--hairline)"><dt class="term">East Africa<small>Nairobi, Kenya</small></dt><dd style="margin:0"><p>Regional secretariat and conference delivery, coordinated with proposed strategic partner Global Digital Centre (GDC), subject to formal approval.</p></dd></div>
        <div style="grid-template-columns:1fr;padding:18px 0 0"><dt class="term">International<small>Clients and members</small></dt><dd style="margin:0"><p>Congress bidding, chapter development and member support across continents.</p></dd></div>
      </dl>
    </aside>
  </div>
</section>

<section class="sec bg-navy dark" aria-labelledby="misH">
  <div class="w g-4-8 ai-s">
    <div><p class="eyebrow">Our mission</p><h2 id="misH" class="sr">Our mission</h2></div>
    <p class="statement">To strengthen organizations by managing their operations, governance, membership and international meetings with rigor and transparency — so boards and executives can focus on mission and impact.</p>
  </div>
</section>

<section class="sec" aria-labelledby="leadH">
  <div class="w g-4-8 ai-s">
    <div class="profile">
      <p class="eyebrow">Leadership</p>
      <h2 id="leadH">Laura M. Wright</h2>
      <p class="role">Founder &amp; Principal, Lenity Management Services</p>
      <dl>
        <dt>Based between</dt><dd>Tampa, Florida · Nairobi, Kenya</dd>
        <dt>Core sectors</dt><dd>Legal, medical, education and sports associations</dd>
        <dt>Direct contact</dt><dd><a class="inline-link" href="mailto:{EMAIL}">{EMAIL}</a></dd>
      </dl>
    </div>
    <div>
      <p class="lead lead-ink">Laura brings more than 15 years of experience in global membership and association management, with senior roles spanning executive direction, membership leadership and volunteer relations across legal, medical and sports associations.</p>
      <p>Working between Tampa, Florida and Nairobi, Kenya, she has built working relationships with government, public-sector and private-sector stakeholders across East Africa, alongside tour, travel and conference partners in Kenya and Uganda.</p>
      <h3 style="margin:44px 0 6px">How we work</h3>
      <ul class="ticks">
        <li>Transparent management practices and board-ready reporting</li>
        <li>One accountable point of contact for each client</li>
        <li>Responsive, mission-first administration for boards and committees</li>
        <li>Local partners for on-the-ground conference and secretariat delivery in Africa</li>
      </ul>
    </div>
  </div>
</section>

<section class="sec bg-grey" aria-labelledby="delH">
  <div class="w">
    <div class="sec-head"><div><p class="eyebrow">How engagements are delivered</p><h2 id="delH">Executive accountability, cross-continental delivery.</h2></div>
    <p class="lead">Every engagement is led by Lenity's principal, with delivery organized around three areas of practice.</p></div>
    <ul class="matrix">
      <li><span class="num">01 · United States</span><h3>Association &amp; Governance</h3><p>Executive director services, board preparation, bylaws and committee support, financial administration and community management.</p></li>
      <li><span class="num">02 · International</span><h3>Conference &amp; PCO Delivery</h3><p>Congress bidding, scientific program coordination, speaker and registration management, exhibition sales and sponsor fulfilment.</p></li>
      <li><span class="num" style="color:var(--teal)">03 · Nairobi · proposed alliance</span><h3>East Africa Delivery</h3><p>Coordinated with Global Digital Centre (GDC), subject to formal approval — audiovisual production, interpretation, communications and on-site logistics.</p></li>
    </ul>
  </div>
</section>

<section class="sec" aria-labelledby="credH">
  <div class="w g-5-7 ai-s">
    <div>
      <p class="eyebrow">Institutional credibility</p>
      <h2 id="credH" style="margin-bottom:20px">Standards built for boards and procurement officers.</h2>
      <p>International associations, government agencies and development organizations need transparent reporting, clear boundaries and verifiable experience.</p>
      <div class="ctas" style="margin-top:28px"><a class="btn btn-navy" href="{c('profile')}">Request Company Profile {AR}</a><a class="btn btn-line" href="experience.html">View Sector Experience</a></div>
    </div>
    <dl class="drows ruled">
      <div><dt class="term">Independent corporate identity</dt><dd style="margin:0"><p>Lenity operates as an independent U.S. management firm. Proposed regional alliances are clearly disclosed and attributed.</p></dd></div>
      <div><dt class="term">Sector experience</dt><dd style="margin:0"><p>Experience serving state and local legal associations in Florida, global medical and education associations, chambers of commerce and international sports associations.</p></dd></div>
      <div><dt class="term">Transparent financial stewardship</dt><dd style="margin:0"><p>Structured board reporting and transparent financial administration for association and event budgets.</p></dd></div>
      <div><dt class="term">Procurement &amp; RFP readiness</dt><dd style="margin:0"><p>Company profile, capability statement and client references provided on request for vendor evaluations.</p></dd></div>
    </dl>
  </div>
</section>''', 'about.html', [ORG_LD, crumb_ld([('about.html','About Us')])])

# =========================================================================== SERVICES
jump = ''.join(f'<a href="#{s["id"]}"><span class="num">{pad(i+1)}</span><b>{e(s["short"])}</b></a>' for i, s in enumerate(S))
divs = ''
for i, s in enumerate(S):
    flip = ' flip' if i % 2 else ''
    bg = ' bg-grey' if i % 2 else ''
    divs += f'''
<section class="division sec{flip}{bg}" id="{s['id']}" aria-labelledby="h-{s['id']}">
  <div class="w">
    <div class="media">
      {fig(s['img'], 'r-wide', None, w=1200, h=400)}
      <div class="vp"><p class="label">Value proposition</p><p>{e(s['v'])}</p></div>
    </div>
    <div>
      <span class="label">{e(s['k'])}</span>
      <h2 id="h-{s['id']}">{e(s['t'])}</h2>
      <p class="lead">{e(s['lead'])}</p>
      <ul class="clist">{''.join(f'<li><span class="num">{pad(n+1)}</span>{e(o)}</li>' for n, o in enumerate(s['o']))}</ul>
      <p class="aud"><strong>Intended audience.</strong> {e(s['f'])}</p>
      <div class="ctas"><a class="btn btn-navy" href="{s['id']}.html">Explore the Division {AR}</a><a class="tlink" href="{c(s['cta'][0], s['t'])}">{e(s['cta'][1])} {AR}</a></div>
    </div>
  </div>
</section>'''
pages['services.html'] = ('Our Services | Association, Conference & Institutional Management',
 'Six specialized divisions: Association Management, Professional Conference Organization, MICE, Africa Regional Secretariat, Sponsorship & Revenue Development and Institutional Advisory.', f'''
<section class="mast dark"><div class="w" style="grid-template-columns:1fr;align-items:start">
  <div><nav class="crumb" aria-label="Breadcrumb"><a href="index.html">Home</a><span aria-hidden="true">/</span><span aria-current="page">Our Services</span></nav>
  <div class="g-7-5 ai-e" style="gap:24px clamp(36px,6vw,96px)"><h1>Six specialized management &amp; advisory divisions.</h1>
  <p class="lead">Association management, international conferences, MICE, regional secretariat, revenue development and institutional consulting — engaged individually or as one integrated mandate.</p></div></div>
  <nav class="jump" aria-label="Jump to a division" style="margin-top:clamp(40px,5vw,64px)">{jump}</nav>
</div></section>
{divs}
<section class="sec" aria-labelledby="glH">
  <div class="w">
    <div class="sec-head"><div><p class="eyebrow">Reference</p><h2 id="glH">Services at a Glance</h2></div></div>
    <table class="glance">
      <caption class="sr">Lenity service divisions and the services each offers</caption>
      <thead><tr><th scope="col">Division</th><th scope="col">Core scope</th></tr></thead>
      <tbody>{''.join(f'<tr><th scope="row"><a href="{s["id"]}.html">{e(s["t"])}</a></th><td>{e(", ".join(s["o"]))}</td></tr>' for s in S)}</tbody>
    </table>
    <div class="panel row" style="margin-top:56px">
      <div><p class="label">Secondary offering</p><h3>Community Management</h3><p>We continue to support homeowner associations, condominiums and member-governed communities with governance, board and committee support, financial administration, member communications and events.</p></div>
      <a class="btn btn-navy" href="{c('consult','Community management')}">Ask About Community Management</a>
    </div>
  </div>
</section>''', 'services.html', [ORG_LD, crumb_ld([('services.html','Our Services')])])

# =========================================================================== SERVICE DETAIL PAGES
for i, s in enumerate(S):
    prev, nxt = S[(i - 1) % len(S)], S[(i + 1) % len(S)]
    ctype, clabel = s['cta']
    second = '' if ctype == 'consult' else f'<a class="btn btn-ghost" href="{c("consult", s["t"])}">Schedule a Consultation</a>'
    body = f'''
<section class="mast sd-mast dark"><div class="w">
  <div>
    <nav class="crumb" aria-label="Breadcrumb"><a href="index.html">Home</a><span aria-hidden="true">/</span><a href="services.html">Our Services</a><span aria-hidden="true">/</span><span aria-current="page">{e(s['short'])}</span></nav>
    <p class="eyebrow">{e(s['k'])}</p>
    <h1 style="margin-bottom:22px">{e(s['t'])}</h1>
    <p class="lead" style="max-width:56ch">{e(s['lead'])}</p>
  </div>
  {fig(s['img'], 'r-wide', 'Illustrative photography', 'ruled', eager=True, w=1200, h=400)}
</div></section>
<section class="sec"><div class="w sd-body">
  <div>
    <div class="sd-block"><p class="eyebrow">Overview</p><p class="lead lead-ink">{e(s['body'])}</p></div>
    <div class="sd-block"><h2>Specific Capabilities</h2><ul class="clist">{''.join(f'<li><span class="num">{pad(n+1)}</span>{e(o)}</li>' for n, o in enumerate(s['o']))}</ul></div>
    <div class="sd-block"><h2>Intended Audience</h2><p>{e(s['f'])}</p></div>
    <div class="sd-block"><h2>Value Proposition</h2><p class="statement">{e(s['v'])}</p></div>
  </div>
  <aside class="aside-card dark" aria-labelledby="askH">
    <p class="label" style="margin-bottom:12px">Next step</p>
    <h3 id="askH">{e(s['ask'])}</h3>
    <p>{e(s['askp'])}</p>
    <a class="btn btn-gold" href="{c(ctype, s['t'])}">{e(clabel)}</a>
    {second}
    <p class="fine">Or email <a class="inline-link" href="mailto:{EMAIL}">{EMAIL}</a></p>
  </aside>
</div></section>
<section class="sec-sm bg-grey"><div class="w">
  <nav class="pn" aria-label="Other divisions"><a href="{prev['id']}.html"><small>← Previous division</small><b>{e(prev['t'])}</b></a><a href="{nxt['id']}.html"><small>Next division →</small><b>{e(nxt['t'])}</b></a></nav>
</div></section>'''
    ld = {"@context":"https://schema.org","@type":"Service","name":s['t'],"description":s['lead'],"serviceType":s['t'],
          "provider":{"@type":"ProfessionalService","name":"Lenity Management Services","url":DOMAIN},"areaServed":["United States","Africa"]}
    pages[f"{s['id']}.html"] = (f"{s['t']} | {s['seo']} | Lenity", s['lead'], body, 'services.html',
        [ld, crumb_ld([('services.html','Our Services'), (f"{s['id']}.html", s['t'])])])

# =========================================================================== INDUSTRIES
rows = ''.join(f'''<div><dt class="term"><span class="num" style="display:block;margin-bottom:8px">{pad(i+1)}</span>{e(x[0])}</dt><dd style="margin:0"><p>{e(x[1])}</p>
<p class="small" style="margin-top:12px"><span class="label" style="margin-right:10px">Relevant services</span>{' <span aria-hidden="true" style="color:var(--gold)">/</span> '.join(f'<a class="inline-link" href="{sid}.html">{e(SVC_BY[sid]["short"])}</a>' for sid in x[2])}</p></dd></div>''' for i, x in enumerate(IND))
pages['industries.html'] = ('Industries We Serve | Lenity Management Services',
 'Professional associations, medical societies, government, NGOs and development agencies, corporations, and education and research institutions.',
 mast([(None, 'Industries We Serve')], 'Industries we serve.', 'Associations, government, healthcare, corporate, education and development sectors — organizations whose work depends on good governance, well-run meetings and trusted relationships.') + f'''
<section class="sec"><div class="w g-4-8 ai-s">
  <div class="sticky"><p class="eyebrow">Sectors</p><h2>Six sectors, one integrated approach.</h2></div>
  <dl class="drows ruled">{rows}
    <div><dt class="term"><span class="label" style="display:block;margin-bottom:8px">Secondary service</span>Community Associations</dt><dd style="margin:0"><p>Homeowner associations, condominiums and member-governed communities.</p><p class="small" style="margin-top:12px"><a class="inline-link" href="{c('consult','Community management')}">Ask about community management</a></p></dd></div>
  </dl>
</div></section>''', 'industries.html', [ORG_LD, crumb_ld([('industries.html','Industries We Serve')])])

# =========================================================================== AFRICA
pages['africa-solutions.html'] = ('Africa Solutions | Africa Regional Secretariat Services | Lenity',
 "Lenity Africa Solutions: regional secretariat, membership expansion, international conference bidding and institutional representation across Africa.", f'''
<section class="mast-split dark"><div class="w">
  <div>
    <nav class="crumb" aria-label="Breadcrumb"><a href="index.html">Home</a><span aria-hidden="true">/</span><span aria-current="page">Africa Solutions</span></nav>
    <p class="eyebrow">Lenity Africa Solutions</p>
    <h1>Your Gateway to Africa.</h1>
    <p class="lead">Establish your organization's African presence without the complexity of building a permanent regional office.</p>
    <div class="ctas">
      <a class="btn btn-gold" href="{c('consult','Africa Regional Secretariat')}">Explore African Opportunities {AR}</a>
      <a class="btn btn-ghost" href="{c('bid')}">Conference Bidding Support</a>
    </div>
  </div>
  {fig('nairobi', 'r-city', 'Nairobi, Kenya — illustrative photography', 'ruled', eager=True, w=1000, h=600)}
</div></section>

<section class="sec" aria-labelledby="capH"><div class="w">
  <div class="sec-head"><div><p class="eyebrow">Regional capabilities</p><h2 id="capH">How We Support Your Presence in Africa</h2></div>
  <p class="lead">Regional representation, conference management, strategic partnerships and institutional support — coordinated from Nairobi with our proposed partner, Global Digital Centre (GDC).</p></div>
  <ul class="nlist border-top">{''.join(f'<li><span class="num">{pad(i+1)}</span><div><h3>{e(a[0])}</h3><p>{e(a[1])}</p></div></li>' for i, a in enumerate(AF))}</ul>
</div></section>

<section class="sec bg-deep dark" aria-labelledby="engH"><div class="w">
  <div class="sec-head"><div><p class="eyebrow">Engagement model</p><h2 id="engH">From first conversation to regional presence.</h2></div></div>
  <ol class="steps">
    <li><span class="num">01</span><b>Scope</b><p>We clarify your objectives in Africa — members, meetings, markets or representation — and agree what success looks like.</p></li>
    <li><span class="num">02</span><b>Structure</b><p>We propose a secretariat, project or advisory structure with defined responsibilities and reporting.</p></li>
    <li><span class="num">03</span><b>Deliver</b><p>We manage operations, stakeholders and events on the ground, working with local partners where required.</p></li>
    <li><span class="num">04</span><b>Report</b><p>You receive regular, transparent reporting and a single accountable point of contact.</p></li>
  </ol>
</div></section>

<section class="sec" aria-labelledby="audH"><div class="w g-5-7 ai-s">
  <div><p class="eyebrow">Target audience</p><h2 id="audH">Organizations expanding into Africa.</h2></div>
  <div>
    <ul class="aud-list"><li>International associations</li><li>Medical societies</li><li>Professional bodies</li><li>Chambers of commerce</li><li>Universities</li><li>International development organizations</li><li>Multinational corporations</li></ul>
    <div class="panel" style="margin-top:44px">
      <p class="label" style="color:var(--teal)">Congress &amp; host-city advisory</p>
      <h3>Hosting a congress in Africa?</h3>
      <p>We support conference bidding — preparing destination proposals to bring your international congress or annual meeting to an African host city, backed by venue assessment, audiovisual planning and stakeholder engagement on the ground.</p>
      <a class="btn btn-navy" href="{c('bid')}" style="margin-top:8px">Conference Bidding Support {AR}</a>
    </div>
  </div>
</div></section>

<section class="sec bg-grey" aria-labelledby="gdcH"><div class="w g-5-7 ai-s">
  <div><p class="eyebrow">Proposed African delivery partner</p><h2 id="gdcH">Lenity × Global Digital Centre</h2></div>
  <div>
    <p class="status">Proposed alliance · subject to formal approval</p>
    <p class="lead lead-ink" style="margin-top:22px">Lenity Management Services retains its independent U.S. corporate identity, working with Global Digital Centre (GDC) in Nairobi, Kenya as a proposed strategic African delivery partner.</p>
    <p>Lenity directs association governance, international strategy and sponsorship development; GDC provides Nairobi-based event production, audiovisual services, interpretation, branding and strategic communications.</p>
    <a class="tlink" href="partnerships.html">View strategic partnerships {AR}</a>
  </div>
</div></section>''', 'africa-solutions.html', [ORG_LD, crumb_ld([('africa-solutions.html','Africa Solutions')])])

# =========================================================================== PARTNERSHIPS
pages['partnerships.html'] = ('Strategic Partnerships | International Conference Management Africa | Lenity',
 'The proposed Lenity × Global Digital Centre alliance: international association management combined with Nairobi-based event production and communications.',
 mast([(None, 'Strategic Partnerships')], 'Global Expertise. African Execution.', 'Lenity Management Services believes that meaningful international growth is built through strong, complementary partnerships.', 'Strategic partnerships') + f'''
<section class="sec" aria-labelledby="pairH"><div class="w">
  <div class="sec-head">
    <div><h2 id="pairH" class="sr">Lenity Management Services and Global Digital Centre</h2><div class="lockup" role="img" aria-label="Lenity and GDC" style="margin-top:0"><b>LENITY</b><i>×</i><b>GDC</b></div><p class="status">Proposed alliance · subject to formal approval</p></div>
    <p class="lead">United States | Nairobi, Kenya. Our proposed alliance with Global Digital Centre brings together international association management, institutional strategy, conference management, event production and strategic communications.</p>
  </div>
  <div class="pair">
    <article><span class="label">United States · independent firm</span><h3>Lenity Management Services</h3><p>Provides the organizational leadership and the client relationship.</p>
      <ul class="ticks"><li>Organizational leadership</li><li>Association management and governance</li><li>Membership development</li><li>Institutional administration</li><li>Sponsorship development</li><li>International business development</li></ul></article>
    <article><span class="label">Nairobi, Kenya · proposed delivery partner</span><h3>Global Digital Centre (GDC)</h3><p>Would provide African production, communications and operational delivery.</p>
      <ul class="ticks"><li>Event management</li><li>Audiovisual production</li><li>Strategic communications and marketing</li><li>Branding</li><li>Exhibition support</li><li>Interpretation services</li></ul></article>
  </div>
</div></section>

<section class="sec bg-navy dark" aria-labelledby="comboH"><div class="w">
  <div class="sec-head"><div><p class="eyebrow">Combined capabilities</p><h2 id="comboH">One Coordinated Approach</h2></div><p class="lead">An integrated management and delivery solution, combining international expertise with local knowledge and operational capabilities.</p></div>
  <ul class="clist">{''.join(f'<li><span class="num">{pad(i+1)}</span>{e(x)}</li>' for i, x in enumerate(CAPS))}</ul>
</div></section>

<section class="sec" aria-labelledby="joinH"><div class="w g-5-7 ai-s">
  <div><p class="eyebrow">Partner with us</p><h2 id="joinH">Build the next initiative together.</h2></div>
  <div>
    <p class="lead lead-ink">Discover how our combined expertise can support your organization's next conference, regional expansion or institutional development initiative.</p>
    <div class="ctas" style="margin:30px 0 52px"><a class="btn btn-gold" href="{c('partner')}">Become a Strategic Partner {AR}</a><a class="btn btn-line" href="{c('capability')}">Request Capability Statement</a></div>
    <div class="disclosure"><span class="status">Disclosure</span><div>
      <p>The Lenity × GDC alliance is <strong style="color:var(--ink)">proposed</strong> and subject to formal approval. Lenity Management Services retains its independent corporate identity.</p>
      <p>GDC's previous projects, client work and photography belong to GDC and are attributed to GDC. They are not presented on this website as Lenity's work.</p></div></div>
  </div>
</div></section>''', 'partnerships.html', [ORG_LD, crumb_ld([('partnerships.html','Strategic Partnerships')])])

# =========================================================================== EXPERIENCE
pages['experience.html'] = ('Our Experience | Lenity Management Services',
 'More than 15 years of association and membership management for organizations in the United States and internationally.',
 mast([(None, 'Our Experience')], 'Experience across sectors and continents.', 'More than 15 years of association and membership management for organizations in the United States and internationally.') + f'''
<section class="sec" aria-labelledby="wwH"><div class="w g-4-8 ai-s">
  <div class="sticky"><p class="eyebrow">Sector experience</p><h2 id="wwH">Where we have worked.</h2></div>
  <dl class="drows ruled">
    <div><dt class="term">Legal associations<small>Florida, United States</small></dt><dd style="margin:0"><p>State and local legal associations in Florida — governance, board administration, membership engagement and member programs.</p></dd></div>
    <div><dt class="term">Medical &amp; education associations<small>Global</small></dt><dd style="margin:0"><p>Global education and medical associations managing international memberships, continuing education and annual meetings.</p></dd></div>
    <div><dt class="term">Chambers of commerce<small>Local</small></dt><dd style="margin:0"><p>Local chambers of commerce — member engagement, business community programs, sponsorship and stakeholder events.</p></dd></div>
    <div><dt class="term">Sports associations<small>International</small></dt><dd style="margin:0"><p>Sports associations operating internationally, including membership administration and volunteer relations.</p></dd></div>
  </dl>
</div></section>
<section class="sec bg-grey" aria-labelledby="csH"><div class="w">
  <div class="sec-head"><div><p class="eyebrow">Case studies</p><h2 id="csH">Published only with client approval.</h2></div>
  <p class="lead">We do not publish unverified metrics or client logos. The following case studies are being prepared with our clients.</p></div>
  <ul class="planned">
    <li><h3>Association management</h3><p>Governance and membership outcomes for a professional association.</p><span class="tag">In preparation</span></li>
    <li><h3>Conference delivery</h3><p>Planning and delivery of an international meeting.</p><span class="tag">In preparation</span></li>
    <li><h3>Africa engagement</h3><p>Regional presence and stakeholder engagement in East Africa.</p><span class="tag">In preparation</span></li>
  </ul>
  <p style="margin:40px 0 0">Need references for a procurement process? <a class="tlink" href="{c('profile')}">Request our company profile {AR}</a></p>
</div></section>''', 'experience.html', [ORG_LD, crumb_ld([('experience.html','Our Experience')])])

# =========================================================================== INSIGHTS
pages['insights.html'] = ('Insights | Industry Intelligence & Conference Opportunities | Lenity',
 'Perspectives on association governance, international meetings and doing business in Africa.',
 mast([(None, 'Insights')], 'Industry intelligence &amp; conference opportunities.', 'Perspectives on association governance, international meetings and doing business in Africa.') + f'''
<section class="sec" aria-labelledby="insH"><div class="w">
  <div class="sec-head"><div><p class="eyebrow">Upcoming briefings</p><h2 id="insH">Publishing soon.</h2></div></div>
  <div class="feature">
    <article class="brief lead-brief">
      {fig('conference', 'r-wide', None, w=1200, h=400)}
      <div class="body"><span class="label" style="color:var(--teal)">Conferences · Featured briefing</span><h2>Bidding to host your international congress in Africa</h2>
      <p>What international associations and medical societies should evaluate when preparing host-city bids, assessing venue capacity and engaging regional stakeholders in East Africa.</p><span class="tag">Forthcoming</span></div>
    </article>
    <div>
      <article class="brief"><span class="label">Africa Solutions</span><h3>Regional secretariats: a presence without a permanent office</h3><p>How international organizations can serve African members, build local chapters and maintain institutional reporting cost-effectively.</p><span class="tag">Forthcoming</span></article>
      <article class="brief"><span class="label">Revenue development</span><h3>Building a sponsorship program that lasts</h3><p>Moving from one-off event sponsors to structured, multi-year commercial partnerships.</p><span class="tag">Forthcoming</span></article>
    </div>
  </div>
</div></section>
<section class="sec bg-grey" aria-labelledby="nlH"><div class="w g-6-6 ai-e">
  <div><p class="eyebrow">Newsletter</p><h2 id="nlH" style="margin-bottom:12px">Stay informed.</h2><p class="mb-0">Briefings on international conference opportunities, RFP trends and association management, sent occasionally.</p></div>
  <div id="nlWrap">
    <form class="nl" id="nlForm" novalidate>
      <div class="fld"><label for="nlE">Work email address</label><input id="nlE" name="Email" type="email" autocomplete="email" required aria-describedby="nlE-err"><p class="err" id="nlE-err">Please enter a valid email address.</p></div>
      <button class="btn btn-navy" type="submit">Subscribe</button>
    </form>
  </div>
</div></section>''', 'insights.html', [ORG_LD, crumb_ld([('insights.html','Insights')])])

# =========================================================================== CONTACT
svc_opts = '<option value="">Select a service division</option>' + ''.join(f'<option>{e(s["t"])}</option>' for s in S) + '<option>Community management</option><option>Not sure yet</option>'
pages['contact.html'] = ('Contact Us | Request a Proposal or Submit an RFP | Lenity',
 'Request a proposal, submit an RFP, schedule a consultation or explore a partnership with Lenity Management Services.',
 mast([(None, 'Contact Us')], "Let's Build Something Exceptional.", "Whether you are seeking an association management partner, planning an international conference or establishing your organization's presence in Africa, we are ready to support your objectives.") + f'''
<section class="sec"><div class="w ct">
  <div class="ct-side">
    <p class="eyebrow" id="typesLbl">What can we help with?</p>
    <div class="types" id="types" role="group" aria-labelledby="typesLbl"></div>
    <div class="ct-info">
      <span class="label">Direct contact</span>
      <p><a class="inline-link" href="mailto:{EMAIL}">{EMAIL}</a><br>United States | Africa | International</p>
      <span class="label">How this form works</span>
      <p>Submitting prepares your request as an email to Lenity. Nothing is sent until you send it from your own email app — or copy it into any email.</p>
    </div>
  </div>
  <div class="ct-main">
    <form class="fm" id="inquiry" novalidate>
      <div class="fm-head"><h2 id="fTitle">Request a Proposal</h2><p id="fDesc"></p></div>
      <p class="fm-alert" id="fmAlert" role="alert" hidden></p>
      <div class="fgrid">
        <div class="fld"><label for="fName">Full name</label><input id="fName" name="Name" required autocomplete="name" aria-describedby="fName-err"><p class="err" id="fName-err">Please enter your name.</p></div>
        <div class="fld"><label for="fOrg">Organization</label><input id="fOrg" name="Organization" required autocomplete="organization" aria-describedby="fOrg-err"><p class="err" id="fOrg-err">Please enter your organization.</p></div>
        <div class="fld"><label for="fEmail">Work email</label><input id="fEmail" name="Email" type="email" required autocomplete="email" aria-describedby="fEmail-err"><p class="err" id="fEmail-err">Please enter a valid email address.</p></div>
        <div class="fld"><label for="fCountry">Country / region <span class="opt">optional</span></label><input id="fCountry" name="Country" autocomplete="country-name"></div>
        <div class="fld full"><label for="fSvc">Service of interest <span class="opt">optional</span></label><select id="fSvc" name="Service">{svc_opts}</select></div>
        <div class="fld" id="dWrap"><label for="fDate">Deadline or event date <span class="opt">optional</span></label><input id="fDate" name="Date" type="date" aria-describedby="fDate-err"><p class="err" id="fDate-err">Please choose a date that is not in the past.</p></div>
        <div class="fld" id="bWrap"><label for="fBudget">Estimated budget <span class="opt">optional</span></label><select id="fBudget" name="Budget"><option value="">Prefer not to say</option><option>Under $25,000</option><option>$25,000–$100,000</option><option>$100,000–$250,000</option><option>Over $250,000</option></select></div>
        <div class="fld full"><label for="fMsg"><span id="fMsgLbl">Your objectives</span> <span class="opt" id="fMsgOpt"></span></label><textarea id="fMsg" name="Message" maxlength="3000" aria-describedby="fMsg-err"></textarea><p class="err" id="fMsg-err">Please tell us a little about your request (at least 20 characters).</p></div>
        <div class="hp" aria-hidden="true"><label for="fWeb">Leave this field empty</label><input id="fWeb" name="website" tabindex="-1" autocomplete="off"></div>
      </div>
      <div class="fm-foot"><button class="btn btn-gold" type="submit" id="fBtn">Prepare Request</button><p>Prepares an email to {EMAIL}. Nothing is sent automatically.</p></div>
    </form>
    <div class="done" id="done" tabindex="-1" aria-labelledby="doneH" hidden>
      <p class="eyebrow">Almost done</p>
      <h2 id="doneH">Your request is ready — it has not been sent yet.</h2>
      <p>Online submission is not yet connected. To reach us, send the request below from your email app, or copy it into an email to <strong style="color:var(--ink)">{EMAIL}</strong>.</p>
      <label class="sr" for="doneTx">Your prepared request</label>
      <textarea id="doneTx" readonly></textarea>
      <div class="ctas"><a class="btn btn-gold" id="mailB" href="mailto:{EMAIL}">Open in Email App {AR}</a><button class="btn btn-line" id="copyB" type="button">Copy Request</button><button class="btn-plain" id="againB" type="button">Edit or start again</button></div>
      <p class="live" id="copyLive" aria-live="polite"></p>
    </div>
  </div>
</div></section>''', 'contact.html', [ORG_LD, crumb_ld([('contact.html','Contact Us')])])

# --------------------------------------------------------------------------- write
def build():
    if DIST.exists(): shutil.rmtree(DIST)
    (DIST / 'assets').mkdir(parents=True)
    shutil.copy(ROOT / 'src/site.css', DIST / 'assets/site.css')
    shutil.copy(ROOT / 'src/site.js', DIST / 'assets/site.js')
    shutil.copytree(ROOT / 'images', DIST / 'images')
    for file, (title, desc, body, current, ld) in pages.items():
        lds = ld if isinstance(ld, list) else [ld]
        out = shell(file, title, desc, body, current, routes=(file != 'contact.html'), jsonld=None)
        ldhtml = ''.join(f'<script type="application/ld+json">{json.dumps(x, ensure_ascii=False)}</script>\n' for x in lds)
        out = out.replace('</head>', ldhtml + '</head>', 1)
        (DIST / file).write_text(out, encoding='utf-8')
    (DIST / 'robots.txt').write_text(f'User-agent: *\nAllow: /\nSitemap: {DOMAIN}sitemap.xml\n')
    urls = ''.join(f'  <url><loc>{DOMAIN}{"" if f == "index.html" else f}</loc></url>\n' for f in pages)
    (DIST / 'sitemap.xml').write_text(f'<?xml version="1.0" encoding="UTF-8"?>\n<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">\n{urls}</urlset>\n')
    print(f'Built {len(pages)} pages into {DIST}')

if __name__ == '__main__':
    build()
