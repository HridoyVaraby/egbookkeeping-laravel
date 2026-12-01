# Directive — UK & US Repositioning, Round 3: BENEFITS + ABOUT + PRICING
Source brief: `directives/reference/egbookkeeping-amendment-doc.md`
Scope: **STEP 04 (Benefits), STEP 05 (About Us), STEP 06 (Pricing)**. Nothing else.

## Section 0 — Safety rules (non-negotiable)
- Content-only round: text swaps inside existing Blade views, reusing existing card/section markup. No redesign, no routes/controllers/config/composer/npm/DB changes, no `rm -rf`.
- NEVER push. Commit locally with the exact message at the end.
- Do not touch homepage, services, industries pages, or any other pages.

## Files you may edit (and ONLY these)
- `resources/views/pages/benefits.blade.php`
- `resources/views/pages/about.blade.php`
- `resources/views/pages/pricing.blade.php`

## Read first
`directives/reference/egbookkeeping-amendment-doc.md` STEP 04 (lines ~680–707), STEP 05 (lines ~709–810), STEP 06 (lines ~812–902). Copy is client-approved — implement verbatim.

## Benefits page spec (STEP 04)
1. Page introduction: heading "Why Choose EG Bookkeeping LLC?" + 2 intro paragraphs from doc.
2. Keep all SIX existing benefit cards + icons; replace headings + descriptions per the doc's table: Save Time & Reduce Administrative Costs / Make Better Business Decisions / Improve Financial Visibility / Accurate & Organised Records / Meaningful Financial Reporting / Technology-Enabled Efficiency.
3. CRITICAL (doc STEP 04 note): REMOVE any guaranteed-savings claims (e.g. "save $40,000 a year"), guaranteed accuracy, guaranteed tax deductions, guaranteed compliance wording. Grep the page for "guarantee", "$40,000", "40,000" and eliminate such claims.

## About page spec (STEP 05)
1. Intro (5.1): "Your Trusted Bookkeeping Partner in the UK & USA" + 3 paragraphs from doc.
2. Who We Are (5.2): new heading + 3 paragraphs from doc.
3. Vision (5.3) + Mission (5.4): exact text from doc; keep existing section design.
4. Founder profile (5.5): keep photo + design. Name "Md. Reazul Haque (Reaz)", "Founder & CEO | EG Bookkeeping LLC", **"20+ Years of Experience"** (update ANY existing 15+ figure sitewide on this page), role line "Accounting & Finance Professional | Cloud Accounting Specialist | Remote Bookkeeping Consultant". Credentials list (6 items) + 5-paragraph bio exactly from doc 5.5.
5. Certificates section (5.6): keep existing genuine certificates; update intro line to the sentence in doc 5.6.
6. Platforms (5.7): keep existing logos/layout. The doc lists QuickBooks Online, Xero, Wave, Clio, CosmoLex, LawPay, LEAP, Buildium — keep whatever of these the page already shows; do NOT invent logos for platforms not present. No partnership claims.
7. SEO: title → `About EG Bookkeeping LLC | Certified Bookkeeping`; meta description → `Meet EG Bookkeeping LLC, led by a finance professional with 20+ years of experience and QuickBooks Online and Xero certifications.`

## Pricing page spec (STEP 06)
1. Page heading (6.1): "Affordable & Transparent Bookkeeping Pricing" + intro paragraphs from doc.
2. NEW UK section ABOVE the existing US pricing (6.2), using the EXISTING pricing card design, heading "🇬🇧 UK Bookkeeping & MTD Packages", four cards: Sole Trader Bookkeeping (From £49/month), Landlord Bookkeeping (From £59/month), MTD Bookkeeping Package (From £89/month), Multi-Property Portfolio Bookkeeping (From £149/month) — with each card's description line from the doc. Under the section add the fine print: "Transaction limits, property limits, software fees, applicable taxes and exact deliverables to be confirmed at onboarding." (publish-ready wording of the doc's note — the owner has these prices pending final approval, handled outside the code).
3. Existing US pricing (6.3): keep ALL existing plans, prices, transaction limits and tiers EXACTLY as they are. Add/rename the section heading to "🇺🇸 US Bookkeeping Packages" if not already similarly headed.
4. Add the disclaimer (6.4) once near the bottom of the pricing content: "All prices are indicative starting prices. Final fees depend on the agreed scope of work, transaction volume, number of bank accounts or properties, record complexity and reporting requirements. Accounting software subscriptions, additional services and applicable taxes may be charged separately where agreed."
5. NO currency converter, country selector or pricing calculator (doc cost-saving instruction).
6. SEO: title → `Affordable UK & US Bookkeeping Service Pricing | EG Bookkeeping LLC`; meta description → `Explore affordable bookkeeping packages for UK sole traders, landlords, US real estate investors and law firms. Get a personalised quotation.`

## DO-NOT-REGRESS
- Rounds 1–2 output untouched (homepage, services, industries)
- Founder photo, certificate images, platform logos, existing US pricing numbers/tiers: UNCHANGED
- Calendly links preserved; no new inline scripts; no hotlinked images
- No "guarantee" claims anywhere on these three pages

## Verification gate (run all, report output)
- `/usr/bin/php8.3 artisan view:clear && /usr/bin/php8.3 artisan view:cache`
- Blade-render all three pages; confirm: benefits — all 6 new headings + zero matches for "guarantee" and "40,000"; about — "20+ Years of Experience", "Your Trusted Bookkeeping Partner in the UK", "C.A.-c.c.", zero matches for "15+ years"; pricing — "UK Bookkeeping & MTD Packages", "£49", "£59", "£89", "£149", "US Bookkeeping Packages", "All prices are indicative starting prices", and existing US prices still present ("$199", "$249", "$325" or whatever figures the page currently uses — list what you find)
- Report: files changed, gate output, existing US price figures found, anything skipped.

## Commit (exact message, local only, NEVER push)
`content(pages): Phase 1 UK&US repositioning for Benefits + About + Pricing (STEP 04-06)`
