# Lenity Management Services — website

A static site: 15 HTML pages sharing `assets/site.css` and `assets/site.js`. There are no frameworks or build tools; the only external resource is Google Fonts. Upload the folder to any web host as it is.

## Pages
index · about · services · six division pages (association-management, conference-management, mice,
regional-secretariat, sponsorship, consulting) · industries · africa-solutions · partnerships · experience ·
insights · contact. `sitemap.xml` and `robots.txt` assume the domain https://lenitymanagement.com/.

## Photography
All photos live in `images/`. To upgrade one, replace the file and keep its name.
The current files are very low resolution, so replace them with approved photography at 1600px wide or more:
hero-conference.jpg, nairobi-skyline.jpg, svc_association.jpg, svc_conference.jpg, svc_mice.jpg,
svc_secretariat.jpg, svc_sponsorship.jpg, svc_advisory.jpg.
Do not use GDC project photos as Lenity's work, and use a real portrait of Laura only with her approval.

## Forms
The contact form validates the fields and prepares an email to laura@lenitymanagement.com. It does not send anything itself.
Links such as `contact.html?type=rfp&service=…` open the matching request type with the service already selected.
To submit forms directly, connect the form to a form service or WordPress endpoint later.

## Editing
`_source/build.py` generates every page from one content file (services, industries and shared header/footer).
Edit it, copy `images/` next to it, then run `python3 build.py`. The output goes to `dist/`.
