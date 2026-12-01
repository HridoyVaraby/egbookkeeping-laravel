# Directive — UK & US Repositioning, Round 2: SERVICES + INDUSTRIES pages
Source brief: `directives/reference/egbookkeeping-amendment-doc.md`
Scope: **STEP 02 (Services page, sections 2.1–2.8) + STEP 03 (Industries page, sections 3.1–3.6)**. Nothing else.

## Section 0 — Safety rules (non-negotiable)
- Content-only round: replace TEXT inside existing Blade views. No redesign, no new components beyond reusing existing section patterns, no route/controller/config/composer/npm changes, no DB commands, no `rm -rf`.
- NEVER push. Commit locally with the exact message at the end.
- Do not touch homepage components, `/taxpreparer`, `/blog`, header/footer, or legal pages.

## Files you may edit (and ONLY these)
- `resources/views/pages/services.blade.php`
- `resources/views/pages/industries.blade.php`
- (only if title/meta lives elsewhere: the same pattern home.blade.php used)

## Read first
`directives/reference/egbookkeeping-amendment-doc.md` — study STEP 02 (lines ~361–549) and STEP 03 (lines ~551–679). Implement copy VERBATIM (client-approved text).

## Services page spec
1. Page heading + intro (2.1): "Professional Bookkeeping & Outsourced Accounting Services" + 3 intro paragraphs from doc.
2. Seven service sections in this order, each with its exact heading, intro, bullet list and CTA line from the doc (2.2–2.8): Monthly Bookkeeping → Catch-Up & Clean-Up → **UK Bookkeeping & MTD Support** → Real Estate & Rental Property → Legal Bookkeeping → Outsourced Accounting & Financial Reporting → Payroll & Tax Prep Support. Reuse the existing section template/markup for each; keep alternating backgrounds if present.
3. CTA lines per section (e.g. "Request a Monthly Bookkeeping Quote", "Book a Free MTD Bookkeeping Consultation") → link to the existing Calendly (calendly.com/md-reazul-haque/30min) matching how the old page's CTAs linked; if old CTAs used /contact, keep /contact instead — match existing behavior.
4. IMPORTANT (doc 2.6): consolidate duplicate trust/IOLTA mentions — IOLTA/trust reconciliation appears ONLY in the Legal section. No "guaranteed compliance" wording anywhere.
5. Payroll section: use the support-focused wording from 2.8 (no direct payroll processing/tax filing claims).
6. SEO: title → `Remote Bookkeeping & Outsourced Accounting Services | EG Bookkeeping LLC`; meta description → `Reliable remote bookkeeping, MTD support, rental property accounting, legal bookkeeping, cleanup and outsourced accounting for UK and US businesses.`

## Industries page spec
1. Main heading + intro (3.1): "Specialised Bookkeeping Services for Your Industry" + 3 paragraphs.
2. FOUR industry sections using the EXISTING section design template, in this order (3.2–3.5): 01 UK Sole Traders, 02 UK Landlords & Property Investors, 03 US Real Estate Investors, 04 US Law Firms & Solo Practitioners — each with exact heading, 2 intro paragraphs, "How We Help" bullet list, closing line and Calendly CTA from the doc. Modify the two existing US sections' text in place; clone the same markup pattern for the two new UK sections (reuse suitable existing images from `public/images/` for UK cards if the template has images; no hotlinks).
3. After the four sections, add the short "Small Businesses & Startups" paragraph (3.6) as plain content in the existing layout — no new design component.
4. Add section anchor `id`s matching segment slugs (`sole-traders`, `landlords`, `real-estate`, `law-firms`) on the four industry sections so homepage cards can link to them later (do NOT change the homepage in this round).
5. SEO: title → `Bookkeeping for Landlords, Real Estate & Law Firms | EG Bookkeeping LLC`; meta description → `Specialised bookkeeping for UK sole traders and landlords, US real estate investors, law firms and solo practitioners. Request a free consultation.`

## DO-NOT-REGRESS
- Homepage untouched (Round 1 output stays exactly as committed)
- Calendly links + CSP-safe markup (no inline scripts added, no external hotlinked images)
- Legal/compliance wording: no guarantees (doc rule)
- Existing blog/portfolio/taxpreparer pages untouched

## Verification gate (run all, report output)
- `/usr/bin/php8.3 artisan view:clear && /usr/bin/php8.3 artisan view:cache`
- Blade-render both pages (`view('pages.services')->render()`, `view('pages.industries')->render()`) and confirm presence of: "Professional Bookkeeping & Outsourced Accounting", "Making Tax Digital Support", "IOLTA", "Specialised Bookkeeping Services for Your Industry", all 4 industry headings, "Small Businesses & Startups", `id="sole-traders"`, `id="landlords"`, `id="real-estate"`, `id="law-firms"`
- Confirm IOLTA appears in exactly ONE section per page (homepage already has one IOLTA mention — services page should have its own in the Legal section)
- Report: files changed, gate output, anything skipped.

## Commit (exact message, local only, NEVER push)
`content(pages): Phase 1 UK&US repositioning for Services + Industries (STEP 02-03)`
