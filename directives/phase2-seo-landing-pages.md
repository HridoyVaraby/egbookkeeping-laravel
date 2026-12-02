# Directive — PHASE 2: Five SEO Landing Pages + Reusable Template + Internal Linking + www 301
Source brief: `directives/reference/egbookkeeping-amendment-doc.md` — **STEP 11, STEP 12.3/12.4, STEP 13 (seed keywords), STEP 14, STEP 15E (analytics), tech-SEO gap: www redirect.**
Phase 1 (STEPS 01–10, 12.1/12.2) is already implemented and live — do not regress it.

## Section 0 — Safety rules (non-negotiable)
- Build inside the EXISTING design system: reuse current Blade components (hero pattern, service sections, FAQ accordion, CTA, footer/header) — one reusable template, NOT five new designs. No new CSS frameworks, no JS additions except none; keep CSP-safe (no inline scripts — see GA4 task for the one exception and its CSP rule).
- SEO-URL routes only via `routes/web.php` view routes matching the existing closure pattern (like the other pages). No controllers, no DB tables, no migrations, no composer/npm installs, no `rm -rf`.
- NEVER run DB-mutating artisan commands. NEVER push. Commit locally per the commit messages at the end (ONE commit, message given).
- Do not modify existing page CONTENT except the specific internal-link swaps listed in Task 4.

## Task 1 — Reusable landing-page template
Create `resources/views/pages/services/landing.blade.php`-style reusable partial structure. Suggested mechanism: a single Blade view driven by a `$landing` data array from `routes/web.php` closures (follows the site's existing route-closure pattern; keeps it data-driven, one template, five route entries passing config arrays). Layout sections in doc STEP 11 order:
1. SEO H1 · 2. intro (customer's bookkeeping problems) · 3. detailed services & deliverables · 4. benefits of outsourcing · 5. relevant software + credentials (QuickBooks/Xero certifications, Wave; Clio/CosmoLex/LawPay/LEAP/Buildium ONLY on law-firm/real-estate pages where genuinely used) · 6. how the service works (condensed 4–5 step version of the How It Works flow) · 7. starting price or "Request a Quote" (use the LIVE UK prices for UK pages ONLY if they match what's currently on /pricing — check first; for US pages use "Personalised Quotation" + link to /pricing) · 8. four to six FAQs specific to the segment (draft NEW segment-specific FAQs — do not copy homepage FAQ verbatim; keep no-guarantees wording, UK tax facts must match GOV.UK's MTD framing used on the homepage banner) · 9. free-consultation CTA (existing Calendly link) · 10. related articles (2–3 links to existing /blog posts if titles match the segment; otherwise omit) + related service links.
Content foundation: STEP 02–03 copy already live on /services and /industries — EXPAND it per segment (more detail, examples, FAQs). Do NOT copy the Industries page word-for-word (doc rule).
**Draft-FAQ caveat:** you are drafting marketing copy for the client — keep every claim support-focused, no guarantees, no tax advice ("coordination with your accountant/authorised agent" phrasing).

## Task 2 — The five routes (exact URLs from STEP 11)
| URL | SEO title (12.3) | H1 (12.3) | Meta description (12.4) |
|---|---|---|---|
| /services/sole-trader-bookkeeping-uk | Sole Trader Bookkeeping Services UK \| MTD Support | Online Bookkeeping Services for UK Sole Traders | 12.4 row 1 |
| /services/landlord-bookkeeping-uk | Landlord Bookkeeping Services UK \| MTD Support | Bookkeeping Services for UK Landlords & Property Investors | 12.4 row 2 |
| /services/making-tax-digital-support | Making Tax Digital Bookkeeping Support UK | Making Tax Digital Bookkeeping for Sole Traders & Landlords | 12.4 row 3 |
| /services/real-estate-bookkeeping | Real Estate Investor Bookkeeping \| QuickBooks & Xero | Bookkeeping Services for US Real Estate Investors | 12.4 row 4 |
| /services/law-firm-bookkeeping | Law Firm Bookkeeping Services \| IOLTA Support | Bookkeeping Services for US Law Firms & Solo Practitioners | 12.4 row 5 |
Seed keywords (STEP 13.1–13.5) go naturally into headings/body/link text — NO stuffing, no hidden text (doc rule). MTD page cross-links to sole-trader + landlord pages.

## Task 3 — Sitemap + robots
Add the five URLs to the sitemap generation (follow the existing `/sitemap.xml` pattern — `app/Console/Commands/GenerateSitemap.php` + `public/sitemap.xml` static copy; update BOTH consistently with how they currently work). Do not change robots.txt.

## Task 4 — Internal linking (STEP 14)
- Homepage (resources/views/components/home/industries.blade.php): the 4 segment cards currently link to `/industries` — point each card to its landing URL. Keep the "We also provide..." line linking to /industries as before.
- Homepage (components/home/mtd-banner.blade.php): make the banner's main CTA/"Get Your Books Ready" text link to /services/making-tax-digital-support (keep the Calendly button too if both exist; Calendly stays regardless).
- /services page: in each matching service section add a descriptive link (e.g. "Explore UK Landlord Bookkeeping Services") to its landing page — descriptive anchors per STEP 14, not generic "Learn more".
- /industries page: in each of the 4 industry sections add a link to the corresponding landing page.
- /pricing: UK cards link to matching landing pages; US legal/real-estate cards link to law-firm/real-estate landing pages.
- Footer (components/footer.blade.php): "Who We Serve" column — repoint the 4 links from /industries#anchors to the landing URLs (keep anchor links working on the Industries page itself).
- LANDING pages must link back: each landing links to /pricing and /contact; MTD links to sole-trader + landlord landings.

## Task 5 — www → apex 301 redirect (tech-SEO gap, doc STEP 15A)
Add a Laravel middleware `app/Http/Middleware/RedirectWwwToApex.php`: if host starts with `www.`, 301-redirect to the apex host, preserving path + query string. Register it globally (earliest, web group or global middleware per Laravel 11 conventions) EXCEPT when APP_ENV=local (so local preview is unaffected). Gate with an env flag `FORCE_APEX_REDIRECT` defaulting to true in production .env handling — implementation detail: check `env('FORCE_APEX_REDIRECT', true)` so it can be disabled without code edits. Do NOT touch .env. Canonical `<link rel="canonical">` tags: add apex-preferred canonical to the seo.blade.php component if not already present (use the configured APP_URL host).

## Task 6 — GA4 readiness (STEP 15E — staged, no live analytics yet)
Do NOT hardcode any Google scripts. Add a Blade partial `resources/views/components/analytics-ga4.blade.php` that renders the standard gtag snippet ONLY when `env('GOOGLE_ANALYTICS_ID')` is non-empty (client hasn't supplied an ID yet). Include it from the layout via the seo/layout component pattern. If the ID gets set later, update `app/Http/Middleware/SetSecurityHeaders.php` CSP to allow `https://www.googletagmanager.com` script-src/connect — add that CSP allowance NOW (harmless without the script) so future enablement is one .env line. Also make form submissions trackable: add `data-track="contact-form"` attribute to the contact form and Calendly buttons (`data-track="calendly-click"`) — pure attributes, no JS.

## DO-NOT-REGRESS
- Phase 1 content everywhere (home/services/industries/benefits/about/pricing/contact/how-it-works/footer/header) — the ONLY permitted edits are the internal-link swaps in Task 4
- Calendly links, CSP-safe markup, contact form endpoint
- Existing US pricing figures and UK prices: landing pages reference them, never invent numbers
- Legal pages, blog articles, taxpreparer: untouched

## Verification gate (run all, report output)
- `/usr/bin/php8.3 artisan view:clear && /usr/bin/php8.3 artisan view:cache`
- Render all 5 landing URLs via `route('...')` names or `view()` with the data arrays — confirm: correct `<title>` per 12.3, H1 per 12.3, meta per 12.4, 4–6 FAQ items, Calendly link present, no "guarantee" wording (grep each rendered page)
- Homepage rendered: 4 segment cards point to the new landing URLs; MTD banner links /services/making-tax-digital-support
- Footer links updated; /industries anchor links still intact on the Industries page itself
- www redirect: simulate — instantiate the middleware with a Request to www.egbookkeeping.com/pricing and assert 301 Location header (unit-style test in the gate report; do not touch real DNS)
- Sitemap contains the 5 new URLs
- `php artisan route:list` shows the 5 new GET routes
- Report: files created/changed, gate output, FAQ drafts summary (list the FAQ questions per landing page for owner review)

## Commit (exact message, local only, NEVER push)
`feat(seo): Phase 2 — reusable landing template, 5 segment pages, internal linking, www redirect, GA4 readiness`
