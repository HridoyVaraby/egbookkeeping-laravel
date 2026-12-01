# Directive — UK & US Repositioning, Round 5: BLOG heading + SITEWIDE SEO cleanup (final Phase 1 round)
Source brief: `directives/reference/egbookkeeping-amendment-doc.md`
Scope: **STEP 09 section 9.1 only (blog heading/intro), STEP 12.1–12.2 (site-wide titles/metas audit), plus the structured-data email typo fix.** Nothing else.

## Section 0 — Safety rules (non-negotiable)
- Minimal edit round. No redesign, no routes/controllers/config/composer/npm/DB changes beyond reading, no `rm -rf`.
- NEVER push. Commit locally with the exact message at the end.
- Do not touch any page content other than the blog index heading/intro and the items listed below.

## Files you may edit
- `resources/views/components/schema/business.blade.php` (one-line typo fix)
- blog index view (find it: `routes/web.php` → `BlogController@index` → its view file — likely `resources/views/pages/blog/index.blade.php` or similar; heading/intro text only)
- any page/component file ONLY where its `<title>`/meta description differs from the doc 12.1/12.2 table below (report each fix)
- `public/robots.txt` and the `/sitemap.xml` route closure — READ-ONLY unless a listed page is missing from the sitemap (then add it following the existing pattern)

## Tasks

1. **Schema email typo (correctness bug):** `resources/views/components/schema/business.blade.php` contains `reaaz@egbookkeeping.com` — fix to `reaz@egbookkeeping.com`. Then grep the whole `resources/views/` + `app/` tree for `reaaz@` and fix every occurrence (report count).
2. **Blog index (STEP 09.1):** heading → "Bookkeeping Resources, Tools & Practical Tips"; intro → the 2 paragraphs from doc section 9.1. Keep the existing article list/cards/markup untouched. SEO: title → `Bookkeeping Tips, MTD & Accounting Resources | EG Bookkeeping LLC`; meta description → `Explore practical bookkeeping guides, Making Tax Digital updates, landlord accounting, real estate bookkeeping and legal accounting tips.`
3. **Site-wide title/meta audit (doc 12.1/12.2):** verify each page's rendered title + meta description matches EXACTLY this table (the `| EG Bookkeeping LLC` suffix is added by the seo component where the pattern does so — match the rendered output to these):
   - Home: `UK & US Bookkeeping Services | EG Bookkeeping LLC` / `Expert bookkeeping for UK sole traders, landlords, US real estate investors and law firms. QuickBooks, Xero, MTD support and financial reporting.`
   - Services: `Remote Bookkeeping & Outsourced Accounting Services | EG Bookkeeping LLC` / doc 12.2 Services description
   - Industries: `Bookkeeping for Landlords, Real Estate & Law Firms | EG Bookkeeping LLC` / doc 12.2 Industries description
   - Benefits: `Benefits of Outsourced Bookkeeping | EG Bookkeeping LLC` / doc 12.2 Benefits description
   - About: `About EG Bookkeeping LLC | Certified Bookkeeping` / doc 12.2 About description
   - Pricing: `Affordable UK & US Bookkeeping Service Pricing | EG Bookkeeping LLC` / doc 12.2 Pricing description
   - Contact: `Contact EG Bookkeeping LLC | Free Consultation` / doc 12.2 Contact description
   - How It Works: `How Our Bookkeeping Services Work | EG Bookkeeping LLC` / doc 12.2 How It Works description
   - Blog: per task 2 above
   Fix ONLY pages that differ. The earlier rounds already set most of these — expect few or zero changes; report the audit result per page (match / fixed / not found).
4. **Sitemap + robots sanity (READ-only unless fixing):** confirm `/sitemap.xml` route includes: /, /about, /services, /how-it-works, /industries, /benefits, /pricing, /contact, /blog + legal pages. Confirm robots.txt exists and does not block those. If the sitemap is missing a main page, add it following the file's existing entry pattern; otherwise leave untouched.
5. **Legacy-claim sweep:** `grep -rniE "15\+ years|guarantee|40,000" resources/views/pages resources/views/components` — fix any hit inside the Phase-1 pages (about/benefits/pricing/contact/how-it-works/home/services/industries + footer/header) by removing or rewording per the doc's no-guarantees rule; report every hit even if out of scope.

## DO-NOT-REGRESS
- Rounds 1–4 output untouched (except title/meta mismatches per task 3 and the typo fix)
- Blog articles, categories, article detail pages: untouched
- No new inline scripts/hotlinks anywhere

## Verification gate (run all, report output)
- `/usr/bin/php8.3 artisan view:clear && /usr/bin/php8.3 artisan view:cache`
- Blade-render blog index: confirm new heading + intro present, article cards still render
- `grep -rn "reaaz@" resources/ app/` → 0 matches
- Title audit table for all 9 pages (rendered `<title>` + meta description), each marked MATCH or FIXED
- `php artisan route:list` output lines for the 9 main routes (prove nothing changed)

## Commit (exact message, local only, NEVER push)
`content+seo: Phase 1 blog heading, sitewide SEO audit, schema email fix (STEP 09+12)`
