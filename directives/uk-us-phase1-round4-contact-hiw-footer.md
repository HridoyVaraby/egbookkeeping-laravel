# Directive — UK & US Repositioning, Round 4: CONTACT + HOW IT WORKS + HEADER/FOOTER
Source brief: `directives/reference/egbookkeeping-amendment-doc.md`
Scope: **STEP 07 (Contact Us), STEP 08 (How It Works), STEP 10 (Header & Footer)**. Nothing else.

## Section 0 — Safety rules (non-negotiable)
- Content-only round: text/link swaps inside existing Blade views. No redesign, no route/controller/config/composer/npm/DB changes, no `rm -rf`.
- NEVER push. Commit locally with the exact message at the end.
- Do not touch homepage, services, industries, benefits, about, pricing, blog, taxpreparer pages.

## Files you may edit (and ONLY these)
- `resources/views/pages/contact.blade.php`
- `resources/views/pages/how-it-works.blade.php`
- `resources/views/components/header.blade.php`
- `resources/views/components/footer.blade.php`

## Read first
`directives/reference/egbookkeeping-amendment-doc.md` STEP 07 (lines ~904–964), STEP 08 (~966–1008), STEP 10 (~1076–1156). Copy verbatim.

## Contact page spec (STEP 07)
1. Intro (7.1): "Let's Discuss Your Bookkeeping Requirements" + 4 paragraphs from doc.
2. Service dropdown (7.2): update the existing form's Service Requested options to cover the new service set — UK Sole Trader Bookkeeping, UK Landlord Bookkeeping, MTD Support, US Real Estate Bookkeeping, Law Firm Bookkeeping, Monthly Bookkeeping, Catch-Up & Clean-Up, Outsourced Accounting, Payroll & Tax Prep Support, Other. Keep the form's existing fields, styling and submit behavior — do NOT rebuild the form or change its endpoint.
3. Contact info (7.3): display email reaz@egbookkeeping.com, US phone +1 505 523 2471, WhatsApp/International +880 171 330 1465 and +880 197 330 1465, service coverage "United Kingdom & United States", delivery "Remote / Online". Add a "Bookkeeping Service Request Form" (Jotform) link → https://form.jotform.com/260064842411045 (external, new tab) as an ADDITIONAL enquiry option — existing form stays. Keep the existing Calendly booking link. If an Albuquerque address is shown, keep it but label it "Registered / Mailing Address" unless it is already labeled as a staffed office.
4. Three clear CTAs (7.4): Contact Us (scroll/form anchor) · Service Request Form (Jotform) · WhatsApp (wa.me link for +880 171 330 1465). Keep existing icon/button patterns.
5. SEO: title → `Contact EG Bookkeeping LLC | Free Consultation`; meta description → `Contact EG Bookkeeping LLC for reliable UK and US bookkeeping services. Book a free consultation or submit your bookkeeping service request.`
6. If the form posts to a controller/endpoint that validates service values against a fixed list, update that list to match the new dropdown options (check routes/web.php + app/Http/Controllers for the contact handler first; if the form emails via mail() or an Mailable with free-text service, no backend change is needed).

## How It Works spec (STEP 08)
1. New heading: "How Our Bookkeeping Services Work" + intro paragraph from doc.
2. 7 steps with exact titles + descriptions from doc (Free Initial Consultation → Bookkeeping Review & Assessment → Proposal & Service Agreement → Secure Onboarding → Bookkeeping & Reconciliation → Review & Financial Reporting → Ongoing Support & Communication). Keep existing step layout/icons; if the design holds fewer steps, combine adjacent steps (doc allows this) rather than redesigning.
3. Final CTA: "Start Your Bookkeeping Journey With a Free Consultation." → existing Calendly link.
4. SEO: title → `How Our Bookkeeping Services Work | EG Bookkeeping LLC`; meta description → `Discover our simple remote bookkeeping process, from free consultation and secure onboarding to reconciliations and financial reporting.`

## Header spec (STEP 10.1)
- NO structural change. Keep the existing menu exactly.
- OPTIONAL and only if trivial with the existing markup: add dropdowns under Services and Industries linking to the four industry anchors (/#sole-traders, /#landlords, /#real-estate, /#law-firms or /industries#... matching the ids from Round 2). If it needs any structural/CSS/JS work beyond simple list items — SKIP it and note that.

## Footer spec (STEP 10.2–10.3)
1. Replace the footer company description with the 3 paragraphs from doc 10.2 (ending with "Clean Books. Clear Numbers. Better Business Decisions.").
2. Organize footer links into: Who We Serve (4 segment links → /industries anchors: #sole-traders, #landlords, #real-estate, #law-firms) · Useful Links (Services, How It Works, Pricing, Blog as "Tools and Tips", Contact Us) · Important Links (Privacy Policy, Cookie Policy, Terms & Conditions, Cancellation & Refund Policy) — using the footer's existing column layout; keep ALL existing policy links working.
3. Contact column: reaz@egbookkeeping.com · +1 505 523 2471 · +880 197 330 1465 · "Serving UK & USA Remotely".
4. Copyright: "© 2026 EG Bookkeeping LLC. All Rights Reserved." — if the template uses a dynamic year already, keep it dynamic.
5. Keep existing social icons, payment icons, address block.

## DO-NOT-REGRESS
- Rounds 1–3 output untouched
- Existing contact form endpoint/behavior working; Calendly everywhere it was
- Header menu items and all legal page links intact
- CSP-safe markup: no new inline scripts, no hotlinked images; Jotform + WhatsApp links open safely (target=_blank rel=noopener)

## Verification gate (run all, report output)
- `/usr/bin/php8.3 artisan view:clear && /usr/bin/php8.3 artisan view:cache`
- Blade-render contact + how-it-works; confirm: "Let's Discuss Your Bookkeeping Requirements", "form.jotform.com/260064842411045", "+1 505 523 2471", "How Our Bookkeeping Services Work", all 7 step titles, "Start Your Bookkeeping Journey"
- Footer render (include footer component in a render) — confirm 3 new columns content, "Clean Books. Clear Numbers. Better Business Decisions.", all 4 policy links still present, dynamic or 2026 copyright
- Confirm contact form endpoint unchanged (report what it posts to)
- Report: files changed, gate output, whether header dropdowns were added or skipped, anything skipped.

## Commit (exact message, local only, NEVER push)
`content(pages): Phase 1 UK&US repositioning for Contact + How It Works + Header/Footer (STEP 07-10)`
