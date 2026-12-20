# PROMOTECH India Website: Project Brief

This file is the project brief for building the new PROMOTECH India website. Read it fully before starting any task, and follow it for every change.

## 1. Project summary

- **Client:** PROMOTECH India (PROMOTECH Fabrication Machines Pvt. Ltd.), Indian subsidiary of PROMOTECH Sp. z o.o., Białystok, Poland. Head office: Plot 231, Phase 5, Sector 53, HSIIDC Kundli, Sonipat, Haryana 131028. Branches: Chennai, Bangalore, Pune.
- **Agency:** Pro Web Squad (developer: Divas Kumar Gupta).
- **Goal:** replace the current site at promotech-india.in with a fast, secure PHP Laravel website: a full product catalogue of PROMOTECH machines, enquiry and lead capture, catalogue downloads synced from PROMOTECH's SharePoint, an after-sales service module with branch routing, and a documented REST API for a future product configurator and ERP/B2B integration.
- **Brand name rule:** always write "PROMOTECH India", with PROMOTECH in capital letters.
- **Go-live target:** 17 February 2027. Working days are Monday to Friday.

## 2. Tech stack

- PHP 8.3, Laravel (latest stable 11.x or 12.x), MySQL 8
- Blade templates with plain CSS and vanilla JavaScript on the public site. No heavy frontend framework on public pages.
- Admin panel: Filament v3, styled and configured for PROMOTECH India's workflow
- Roles and permissions: spatie/laravel-permission
- Activity log: spatie/laravel-activitylog
- Media and image conversions: spatie/laravel-medialibrary (WebP conversions, responsive sizes)
- Backups: spatie/laravel-backup (daily database and files)
- Sitemap: spatie/laravel-sitemap
- API auth: Laravel Sanctum
- API docs: OpenAPI 3 (generate with dedoc/scramble or l5-swagger)
- Microsoft Graph: HTTP client with OAuth2 client credentials (no heavy SDK needed)
- Queues: database driver, run by a cron-based `schedule:run` and `queue:work`
- Tests: Pest
- Hosting: Pro Web Squad's own Linux server (Apache or Nginx, PHP-FPM). Keep deployment simple: Git pull, composer install, migrate, build assets.

## 3. Design system (match the approved homepage)

The approved static homepage is in `promotech-site/` (index.html, assets/css/style.css, assets/js/main.js). Convert it into Blade layouts and components. Do not redesign it.

- **Colours:** graphite `#1B232C`, graphite-2 `#26313C`, steel `#5D6B79`, plate grey `#EDF0F2`, line `#D5DBE0`, white `#FFFFFF`, signal yellow `#F4B400`
- **Fonts:** Barlow Condensed (600, 700) for headings, Barlow (400, 500, 600) for body. Self-host the font files in production.
- **Signature shape:** one chamfered (bevelled) top-right corner on media frames, primary buttons and category tiles, with a yellow strip along the cut on media frames. Use it only in those places.
- **Writing style for all site copy:** plain, direct, sentence case. No em dashes. No promotional filler words (crucial, vibrant, leverage, boasts and similar).
- Accessibility: visible keyboard focus, alt text on images, labelled form fields, colour contrast AA, `prefers-reduced-motion` respected.
- Responsive down to 360 px, no horizontal scroll.

## 4. Sitemap and URLs

The approved sitemap is in the shared Google Sheet "PROMOTECH India Website - Sitemap and Page Tracker". Scope: up to 145 pages (25 ± 5 core pages, 110 ± 5 product pages).

| Page | URL |
|---|---|
| Home | `/` |
| About Us | `/about-us` |
| Products landing | `/products` |
| Category (8) | `/products/{category-slug}` |
| Product detail | `/products/{category-slug}/{product-slug}` (product slug = the promotech.eu slug) |
| Industries and Applications | `/industries` |
| Benefits | `/benefits` |
| Clients | `/clients` |
| Downloads and Catalogues | `/downloads` |
| Blog and News | `/blog`, `/blog/{slug}` |
| Contact Us | `/contact-us` |
| After-Sales Service | `/service` |
| Service sub-pages | `/service/installation-and-commissioning`, `/service/operator-training`, `/service/amc`, `/service/spare-parts` |
| Service request and ticket status | `/service/request`, `/service/ticket-status` |
| Utility | `/privacy-policy`, `/terms-of-use`, `/warranty-terms`, `/thank-you`, custom 404 |

**Product categories (8):** Plate Bevelling Machines, Pipe Bevelling Machines, Welding Carriages and Tractors, Cutting Automation, Welding Heavy Automation, Rail Drilling Machines, Magnetic Drilling Machines, Hydraulic Punchers and Presses.

A product can belong to several categories but has **one canonical URL** (its primary category). Other category pages link to that same URL.

## 5. Data model (minimum)

- `categories`: name, slug, intro, description, hero media, video URL, sort order, SEO fields
- `products`: name, model code, slug, short description, description, applications, primary_category_id, video URL, is_discontinued, is_published, sort order, SEO fields (meta title, meta description, canonical, og image)
- `category_product`: many-to-many
- `product_specifications`: product_id, group, label, value, unit, sort order (imported from CSV)
- `product_related`: manual related products
- product media: featured image and gallery through medialibrary
- `documents` (downloads): title, slug, type, language, file path, file size, mime, source (`sharepoint` or `manual`), sharepoint_item_id, quick_xor_hash, sharepoint_modified_at, is_india_specific, is_published; many-to-many with products and categories
- `download_leads`: name, company, city, phone, email, document_id, utm fields, created_at
- `enquiries`: name, company, phone, email, product_id or category_id, message, source page, status (new, contacted, closed), assigned_to, notes
- `branches`: name, city, address, phone, email, map embed, is_head_office
- `branch_routing_rules`: branch_id, state, pin_prefix, priority; plus a fallback branch setting
- `service_tickets`: ticket_no (for example PTI-2027-00001), request type (installation, commissioning, training, AMC, spare parts, breakdown), product_id, serial number, company, contact name, phone, email, state, PIN code, description, branch_id, assigned engineer, status (new, assigned, in progress, resolved, closed), timestamps
- `service_ticket_updates`: ticket_id, user_id, status change, note, is_internal
- ticket attachments: up to 5 photos or 1 short video, through medialibrary
- `pages`: for editable core page content blocks
- `posts`: blog and news, type (blog, news), category, author, published_at, SEO fields
- `clients`, `testimonials`, `banners`
- `redirects`: from_path, to_path, status code (301), hits
- `settings`: GA4 ID, GTM ID, WhatsApp number, call number, notification emails, reCAPTCHA keys, Graph credentials (encrypted)

## 6. Features

### Public site
- Header with Products mega menu (8 categories), sticky on desktop, accessible mobile menu
- Product listing per category with filters (application, material, capacity, from specification data) and search
- Product detail: gallery, video embed, specifications table, applications, downloads, enquiry form, related products, breadcrumbs
- Site search across products, categories and posts
- Enquiry forms on every product and category page, with auto reply to the customer and email alert to sales
- Downloads library: filter by category, product and type. Short lead form (name, company, city, phone, email) before download, file emailed to the visitor, lead copied to sales. Remember a visitor who already submitted, for 30 days, through a signed cookie.
- Service request form with routing (section 7), ticket ID emailed to the customer, public ticket status lookup by ticket ID plus phone number
- Floating WhatsApp chat and click-to-call buttons on every page
- Videos: original PROMOTECH videos, self-hosted compressed MP4 or YouTube embed (lazy loaded, click to play on mobile)

### Admin panel (Filament)
- Roles: Super Admin, Sales, Service, Content Manager, each with the right permissions
- Manage: products, categories, specifications, media, documents, posts, pages, clients, testimonials, banners, branches, routing rules, redirects, settings
- Enquiry inbox and download leads with status, notes, filters and Excel export
- Service tickets: list, filters, assignment, status changes, internal notes, history, Excel export, dashboard widgets (open tickets per branch, average resolution time)
- Bulk import of products and specifications from CSV or Excel, with a dry-run preview and an error report
- Editable SEO fields on every page, product, category and post
- Activity log, login attempt limits, optional two-factor authentication

### SEO
- Clean URLs, unique meta tags, canonical tags, Open Graph tags
- Schema.org JSON-LD: Organization, LocalBusiness for each branch, Product, BreadcrumbList, Article
- XML sitemap (auto-generated), robots.txt
- 301 redirect manager, preloaded with the old promotech-india.in URLs mapped to new URLs
- 404 logging, so missed old URLs can be found and redirected after launch
- GA4 and Google Tag Manager through settings

### Security
- HTTPS only, secure headers (CSP, HSTS, X-Frame-Options, Referrer-Policy)
- Google reCAPTCHA v3 on all public forms, plus rate limiting
- CSRF, validation on every input, Eloquent and query bindings only, escaped output
- File upload checks: type, size, stored outside the public root where possible
- Secrets only in `.env` or encrypted settings, never in the repository
- Daily backups with restore steps written in `docs/backup-and-restore.md`

## 7. After-sales service routing

1. The customer submits the request with state and PIN code.
2. Match `branch_routing_rules` by PIN prefix first, then by state, highest priority wins. No match: use the fallback branch from settings.
3. Create the ticket, generate the ticket number, and email: the customer (ticket number and next steps), the assigned branch, and the service head.
4. Every status change emails the customer, except internal notes.

Default mapping (editable in admin): Delhi NCR, Haryana, Punjab, Rajasthan, UP and North India to Kundli; Tamil Nadu, Kerala and Andhra Pradesh to Chennai; Karnataka and Telangana to Bangalore; Maharashtra, Gujarat, Goa and MP to Pune. Fallback: Kundli. Confirm the final mapping with PROMOTECH India.

## 8. Downloads sync with SharePoint (Microsoft Graph)

PROMOTECH Poland IT will register an Entra app with read-only access to one SharePoint document library. Credentials (tenant ID, client ID, client secret, site ID, drive ID) are stored encrypted in settings or `.env`. Access may not be ready at the start; build the manual downloads module first and keep the sync behind a feature flag.

- Get a token with OAuth2 client credentials.
- Daily scheduled job, plus a "Sync now" button in admin.
- Call `GET /sites/{site-id}/drives/{drive-id}/root/delta` and store the returned `deltaLink` for the next run.
- For each changed item, read its list item fields: type, slug, lang, title, product_categories, products.
- Import only `lang = en` (configurable).
- Compare `quickXorHash`; download the file over HTTPS only when it changed, and store it on our server.
- Items marked deleted in the delta response are unpublished and removed from the site.
- Link documents to products and categories by matching slugs; log any slug with no match.
- Log every run (counts of added, updated, removed, failed). Email the admin on failure.
- India-specific documents uploaded manually are never touched by the sync.

## 9. REST API (for the 2027 configurator and ERP)

- Versioned under `/api/v1`
- Endpoints: products (list, detail, filters), categories, specifications, documents, branches; enquiries (create, list, update status), service tickets (create, list, detail, update status)
- Sanctum tokens with abilities, separate read-only and read-write keys per connected system, managed in admin
- Rate limiting and request logging
- Consistent JSON resources, pagination, error format
- OpenAPI 3 documentation, published at `/docs/api` behind auth, and exported to `docs/openapi.json`
- Feature tests for every endpoint

## 10. Code standards

- PSR-12, strict types, typed properties and return types
- Thin controllers. Business logic in service or action classes (for example `RouteServiceTicket`, `SyncSharePointDocuments`, `ImportProducts`)
- Form Request classes for validation, Policies for authorization, API Resources for JSON
- Database migrations and seeders for everything, including the 8 categories, branches, default routing rules and roles
- Clear names, short methods, and comments only where the reason is not obvious
- Feature tests for forms, routing, sync (with faked Graph responses), import and API
- No secrets, client data exports or large media files in Git
- Before each commit: run the tests and Laravel Pint

## 11. Build phases

Work through the phases in order. At the end of each phase, list what was done, what needs client input, and how to test it.

1. **Setup:** Laravel project, Git, environment files, base packages, roles, seeders, admin login, Blade layout converted from `promotech-site/` (header, footer, quick contact buttons)
2. **Core pages:** home, about, industries, benefits, clients, contact, service pages, utility pages, all editable from admin
3. **Catalogue:** categories, products, specifications, media, filters, search, product detail template, related products, enquiry forms
4. **Downloads:** manual documents module and lead capture, then the SharePoint sync behind a feature flag
5. **Service module:** request form, routing, tickets, emails, status lookup, admin tools and dashboard
6. **Blog and news:** posts, categories, listing and detail
7. **Import and migration:** CSV/Excel product import, migration of 110 ± 5 products, old URL map and 301 redirects
8. **SEO, API and hardening:** schema, sitemap, GA4/GTM, REST API and OpenAPI docs, security headers, backups, performance (Lighthouse 90+ on mobile for home and product pages)
9. **Handover:** admin user guide, deployment notes, backup and restore steps, API docs

## 12. Open items from the client

- Names of the 2 to 3 additional core pages discussed on the call
- Final product list, product data (images, specification CSV, descriptions, video links, slugs) and decisions on 9 discontinued products
- Logo files and brand guidelines
- Machine videos
- WhatsApp and call numbers, per branch if needed
- Graph API credentials and ready date from Poland IT
- Final branch routing map
