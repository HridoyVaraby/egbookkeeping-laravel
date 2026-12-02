# Directive — PHASE 3 (developer scope only): Blog growth features + Free resources section
Source brief: `directives/reference/egbookkeeping-amendment-doc.md` — **STEP 9.2–9.4 (blog categories, author bio, publishing requirements), STEP 17 (free downloadable resources), STEP 18–19 (LinkedIn/backlinks = NOT developer scope, excluded).**
PREREQUISITE: Phase 2 must be merged and verified BEFORE this round starts (landing URLs must exist for blog-to-landing links).

## Section 0 — Safety rules (non-negotiable)
- CONTENT-ONLY + presentation layer. The blog is WordPress-imported and DB-driven (Post model, `posts` table) — NEVER migrate, seed, edit DB data, or change BlogController's queries beyond what's listed. No composer/npm installs, no `rm -rf`.
- NEVER push. Commit locally with the exact message at the end.
- Do not touch the Phase 2 landing pages, Phase 1 page content, pricing figures, or the contact form endpoint.

## What is NOT in this directive (do not attempt)
- STEP 18 LinkedIn posting/destinations — management/marketing task, no code
- STEP 19 backlinks, directories, guest posts — off-page SEO, not developer work
- STEP 9.3 article WRITING — content project, quoted separately (16-topic plan is in the doc; articles get published via the existing blog system by the client or a content writer)
- Testimonials/case studies — wait for REAL client-supplied content; never fabricate logos, quotes or ratings; sections stay hidden/absent until real content exists

## Task 1 — Author bio block on blog articles (STEP 9.4)
Add a reusable partial `resources/views/components/blog/author-bio.blade.php` rendered on the blog ARTICLE detail page (find it via BlogController@show's view) below the article body:
- "About the Author" heading + the exact paragraph from doc STEP 9.4 (Md. Reazul Haque (Reaz), Founder & CEO, 20+ years, MBA in Finance, ICAB C.A.-c.c., QuickBooks Online Advanced Certified ProAdvisor, Xero Certified Advisor, specialisms).
- Link "More about EG Bookkeeping" → /about and "Book a Free Consultation" → existing Calendly.
- Style it with the existing site components (avatar optional — reuse the founder image from /about only if trivially available; otherwise initials block — no new images).
- ALSO add a Tax/MTD/trust-accounting disclaimer partial line under author bio: "Articles about tax, Making Tax Digital or trust accounting are informational only — verify details against official sources such as GOV.UK or your tax professional before acting." (plain text block, matches doc rule).

## Task 2 — Free downloadable resources section (STEP 17)
Add a "Free Bookkeeping Resources" section to the BLOG INDEX page (resources/views/pages/blog/index.blade.php) below the article list, reusing the existing card component pattern:
- Heading: "Free Bookkeeping Resources" + one-line intro: "Practical templates and checklists from EG Bookkeeping LLC — free to download."
- FIVE resource cards (doc STEP 17), each: title, one-line description from the doc, and a "Get the Resource" button linking to the EXISTING Jotform form (https://form.jotform.com/260064842411045 — prefill the service dropdown if the Jotform URL supports ?service= query; if unsure, plain link) with target=_blank rel=noopener:
  1. UK Sole Trader Income & Expense Tracker — Free Excel bookkeeping template for self-employed professionals.
  2. UK Landlord Rental Income & Expense Tracker — Track rental income, property costs and cash flow.
  3. Making Tax Digital Readiness Checklist — Practical guide for sole traders and landlords preparing for MTD.
  4. US Real Estate Investor Bookkeeping Template — Property-level income, expenses and cash flow tracking.
  5. Law Firm Monthly Bookkeeping Checklist — Operating accounts, client funds, reconciliations and month-end review.
- Small consent line under the section: "We may contact you about your enquiry. See our Privacy Policy." linking to /privacy-policy (doc: consent/privacy note where emails are collected).
- COST-SAVING doc rule: NO resource-file storage system, NO new download endpoints, NO gated-PDF machinery — the Jotform IS the delivery mechanism until real files exist.
- Add a "Free Resources" footer link → /blog#free-resources (give the section that anchor id).

## Task 3 — Blog category labels (STEP 9.2, light-touch)
If the Post model/DB has category support already (check `category_id` + categories table usage in the existing blog views): add the category NAME as a small label/chip on article cards (list + article page) using existing chip/badge styling. If categories aren't populated in the DB, code defensively (`$post->category?->name` — blank when null) so nothing breaks. Do NOT build category-filter pages or new queries (doc: no paid category-filter development yet).

## Task 4 — Internal links from existing blog articles to landing pages
In the blog ARTICLE template only (not the DB content): add a related-services strip under the author bio — "Related services" with 2–3 links chosen by category if available, defaulting to sole-trader + landlord + MTD landing pages (Phase 2 URLs). Plain static links, no per-article DB logic.

## DO-NOT-REGRESS
- Phase 1 + Phase 2 output everywhere
- Blog articles themselves: not one character of DB content changes
- Contact form, Calendly, CSP rules (Jotform links are plain anchors — no scripts)
- All existing footer links keep working; only ADD "Free Resources"

## Verification gate (run all, report output)
- `/usr/bin/php8.3 artisan view:clear && /usr/bin/php8.3 artisan view:cache`
- Blog INDEX render (stub posts/collections like the local preview does — in-memory sqlite with empty posts): confirm "Free Bookkeeping Resources", all 5 resource titles, Jotform link, consent line with /privacy-policy link, #free-resources anchor, article cards unaffected when posts exist AND when posts is empty (empty state must not error)
- Blog ARTICLE render (stub one post): author bio paragraph present, disclaimer line present, related-services strip present with 3 landing-page links, category chip renders null-safe
- `grep -rn "guarantee" resources/views/components/blog resources/views/pages/blog` → 0
- Report: files created/changed, gate output, whether Jotform prefill query was used, anything skipped.

## Commit (exact message, local only, NEVER push)
`feat(blog): Phase 3 — author bio, free resources section, category chips, related-service links`
