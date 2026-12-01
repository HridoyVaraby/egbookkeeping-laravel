# Directive — UK & US Repositioning, Round 1: HOMEPAGE
Source brief: `directives/reference/egbookkeeping-amendment-doc.md` (committed copy of the client amendment doc)
Scope: **PART A, STEP 01 only** (sections 1.1–1.7). Other pages come in later rounds — DO NOT touch them.

## Section 0 — Safety rules (non-negotiable)
- Content-only round: replace TEXT inside existing Blade components. Do NOT redesign, do NOT change layout structure, class naming, colors, fonts, header/footer, routes, controllers, config, composer.json, package.json, .env.
- NEVER run: `migrate`, `db:seed`, `db:wipe`, any `php artisan` command that writes to a database, `rm -rf`, or composer/pnpm installs.
- NEVER push. Commit locally only, with the exact commit message at the end of this file.
- Do not touch `/taxpreparer`, `/blog`, or any page other than the homepage components listed below.

## Files you may edit (and ONLY these)
- `resources/views/pages/home.blade.php` (section order + title/meta only)
- `resources/views/components/home/hero.blade.php`
- `resources/views/components/home/industries.blade.php`
- `resources/views/components/home/services.blade.php`
- `resources/views/components/home/why-us.blade.php`
- `resources/views/components/home/faq.blade.php`
- `resources/views/components/home/cta.blade.php`
- ONE new file: `resources/views/components/home/mtd-banner.blade.php`

## Read first
Open `directives/reference/egbookkeeping-amendment-doc.md` and study STEP 01 carefully (search for `STEP 01: Homepage`). Implement its copy VERBATIM — the client wrote and approved this text.

## Implementation spec (order on the page)

1. **Hero** (1.1): brand slogan "CLEAN BOOKS. CLEAR NUMBERS. BETTER BUSINESS DECISIONS." displayed prominently ABOVE the H1; H1 = "Professional Bookkeeping Services for UK & US Businesses"; supporting line + intro paragraph from doc; keep both CTAs (Book a Free Consultation → existing Calendly link, Explore Our Services → /services); keep hero images/visual identity; display QuickBooks Online Advanced Certified ProAdvisor + Xero Certified Advisor credentials prominently (reuse existing credential markup if present).
2. **Who We Serve** (1.2) — modify the existing `industries` component, heading "Who We Serve", supporting headline + intro from doc. FOUR cards (2×2 desktop, stacked mobile): 🇬🇧 UK Sole Traders, 🇬🇧 UK Landlords & Property Investors, 🇺🇸 US Real Estate Investors, 🇺🇸 US Law Firms & Solo Practitioners — exact card copy from doc. Reuse the two existing US images; for the two new UK cards pick the most suitable EXISTING images from `public/images/` (owner will replace later — choose professional finance/property imagery, no hotlinks). Each card links to the matching section of the existing /industries page (anchor to its section id; if no section ids exist, link /industries plainly). Below the grid add the "We also provide..." line from doc.
3. **Services** (1.3): keep the existing component/layout; update the 8 service headings + descriptions EXACTLY per the doc's table (Monthly Bookkeeping, Catch-Up & Clean-Up, MTD Support, Rental Property & Real Estate, Legal Bookkeeping, Outsourced Accounting, Financial Reporting & Cash Flow, Payroll & Tax Prep Support). If the current layout holds fewer cards, combine related services as the doc instructs — do not rebuild the layout.
4. **NEW MTD banner** (1.4): create `mtd-banner.blade.php` reusing the styling of an existing compact banner/CTA component; heading "Making Tax Digital for Income Tax: Are You Ready?", body copy from doc, CTA "Book a Free MTD Consultation" → existing Calendly link, secondary link "Check your MTD eligibility on GOV.UK" → https://www.gov.uk/guidance/find-out-if-and-when-you-need-to-use-making-tax-digital-for-income-tax (target=_blank rel=noopener). Include the threshold note ("2026/27 tax year… HMRC eligibility rules and exemptions…") as fine print. Place it between Services and Why Choose Us in `home.blade.php`. Include it in the homepage `<x-`-component registration pattern used by other home components (follow existing conventions).
5. **Why Choose Us** (1.5): replace card/section content with the 7 items from doc (20+ Years, Certified Cloud Accounting Expertise, Industry-Specific, Affordable & Transparent Pricing, Technology with Human Accountability, Confidentiality & Professional Integrity, Reliable Financial Reporting) — keep existing icon/heading/description markup pattern.
6. **FAQ** (1.6): replace with the 10 Q&As from doc, keeping the existing FAQ component's markup/behavior (accordion/structure untouched).
7. **Final CTA** (1.7): "Ready to Simplify Your Bookkeeping?" + copy + "Book Your Free Consultation Today" + the "Accurate Records | Reliable Support | Financial Clarity" line — existing CTA component styling.
8. **SEO**: home page title → `UK & US Bookkeeping Services | EG Bookkeeping LLC`; meta description → `Expert bookkeeping for UK sole traders, landlords, US real estate investors and law firms. QuickBooks, Xero, MTD support and financial reporting.` (wherever the home title/meta is set — follow the existing pattern).

## DO-NOT-REGRESS (must survive this round)
- Calendly links work (calendly.com/md-reazul-haque/30min)
- Existing CSP-safe markup: no inline scripts, no external hotlinked images (except the GOV.UK text link)
- No changes to header/footer/nav, routes, controllers
- All other pages untouched

## Verification gate (run all, report output)
- `/usr/bin/php8.3 artisan view:clear && /usr/bin/php8.3 artisan view:cache` (all blades must compile)
- `grep -c "calendly.com" resources/views/components/home/hero.blade.php` ≥ 1
- homepage contains: "Professional Bookkeeping Services for UK &amp; US Businesses" or plain & equivalent, "Making Tax Digital", all 4 segment card headings
- Report: files changed, verification outputs, anything you could not do.

## Commit (exact message, local only, NEVER push)
`content(home): Phase 1 UK&US repositioning per amendment STEP 01`
