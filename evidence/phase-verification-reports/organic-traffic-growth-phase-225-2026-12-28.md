# Phase 225 — Commercial enquiry journey and qualified organic lead recovery
**Date:** 28 December 2026 (Dubai)  
**Status:** public snapshot diagnosis, scoped CTA copy and measurement/QA specification completed; no production deployment.

## Prioritization from Phase 217, not fresh GSC data

| Landing page | Previous / latest impressions | Previous / latest clicks | Latest approximate CTR | Commercial intent |
|---|---:|---:|---:|---|
| /complete-list-of-developers-in-dubai/ | 9,563 / 12,133 | 43 / 18 | 0.148% | Directory lookup, developer shortlist |
| /top-50-property-developers-in-dubai/ | 2,989 / 1,595 | 43 / 15 | 0.940% | Developer comparison |
| / | 5,583 / 7,517 | 13 / 4 | 0.053% | Mixed brand, property and partnership |
| /top-10-real-estate-agencies-in-dubai/ | 296 / 552 | 0 / 0 | 0% | Exact query “top real estate companies in dubai” only |

The first three rows are page-level; the fourth is query-by-page only, so not directly comparable or summable. Historical 28-day comparison preset; calendar endpoints were not independently verified. These numbers signal click-capture potential, NOT conversion rates. The three investment query variants together generated 1,394 impressions and one click in Phase 217; investment query-to-page distribution and conversion rates remain unknown. A new landing-page-specific recommendation is based on content evidence, not a claim of high impressions on that specific URL.

## Verified public retrieval findings

- https://dubaipropertydevelopment.com/real-estate-development-investment/ — retrieved 400-line article representation (last-week crawl label). Revised opening gives useful project due-diligence questions, risk caveat, and links to pooled property/JV/comparison guides. Preserve. Lines 53–57 and 351–355 contain a generic CTA heading, visibly incomplete “Coming Soon – Real Est” in text extraction, and profit-maximizing promotional copy. Both representations require editor and live verification. A global “Speak to an advisor” link and footer enquiry links are already present; do not add duplicate sitewide widgets.
- https://dubaipropertydevelopment.com/jointventureindubaipropertydevelopment/ — retrieved 589-line representation (last-week crawl label), defines JV roles and contractual responsibilities and differentiates pooled investment. Use this distinct existing intent route; avoid promising that the same offer serves buyers, plot owners, and capital partners.
- Following the investment page's actual advisor/contact link resolves to https://dubaipropertydevelopment.com/top-property-development/ in the retrieval system. A historical contact extraction had numerous legacy form templates and registration options, not reliable current form state. Direct new retrieval returned a verification challenge. No form fields, current fees, routing, successful submission or CRM delivery newly confirmed. Guessing /contact/ also failed; do not redirect or change navigation blindly.
- Direct retrieval of the Top 50 and A–Z pages returned verification challenges. The Top 10 guide was inaccessible to the retrieval tool. No new status-code or Googlebot evidence.
- Phase 122 previously published and verified optional requirements textarea with budget/area/timeline/partnership prompts on the existing DPD Contact form. Preserve this earlier implementation and verify it rather than build a second form. Phase 74 previously implemented homepage-scoped success tracking; Phase 161 and subsequent tests did not establish exact-domain lead event receipt. Do not assume that the contact form shares the homepage handler.

## Publication-ready CTA replacement (conditional, not deployed)

Target only the existing development-investment CTA section, after verifying both editor representations. Replace the incomplete heading and generic profit promise, not the working guide. Use one action to the existing verified contact path after its current form and route pass live QA.

**Heading:** Discuss your Dubai development investment requirements

**Body:** Decide whether your goal is to acquire a property or participate in a development project. Share your indicative budget range, investment objective, preferred area, expected timeline and the role you want to take. We can use these details to identify the most relevant discussion, subject to current availability and individual project review.

**Primary CTA:** Discuss a development investment

**Supporting note:** An enquiry is a request for information, not an investment commitment or a promise of availability, return or financing. Obtain project-specific documents and independent professional advice before committing.

**Destination:** existing /top-property-development/ only once fresh functioning public contact page and the intended form are verified. Use same-tab internal navigation; preserve existing submission settings. No new form or popup.

## Intent-specific routing proposals (not deployed)

| Source intent | Suggested CTA | Useful enquiry context |
|---|---|---|
| Developer directory | Discuss your property shortlist | Preferred community, budget range, move-in timeline |
| Agency comparison | Ask about your property requirements | Location, budget, timeline |
| Property investment | Discuss your investment objectives | Budget range, income or growth objective, timeframe |
| Development JV | Discuss a development partnership | Role (landowner, developer, capital partner), project stage, area, indicative budget |

Only publish directory/agency CTA copy after confirming the existing content and any earlier CTA; retain research intent and avoid implying agency rankings are endorsements. For JV, ask for a high-level project brief, not identity documents, title deeds or files through an unverified form. Keep the existing six interest options and optional requirements field from Phase 122; no additional required field unless the live form and team workflow justify it.

## Qualified enquiry and revenue measurement contract

Use exact-domain GA4 and CRM reporting independently until end-to-end attribution is verified. Google Analytics recommended events distinguish initial enquiry, qualification and conversion. See https://developers.google.com/analytics/devguides/collection/ga4/reference/events?client_type=gtm and https://support.google.com/analytics/answer/6366371.

| Stage | Event / record | Trigger and gate |
|---|---|---|
| CTA interaction | candidate custom commercial_cta_click | Explicit click; diagnostics only, not a lead/key event |
| Initial enquiry | existing generate_lead | Confirmed successful accepted submission only; prevent duplicates; exclude labelled test enquiries in business reporting |
| Qualified lead | existing or planned qualify_lead | Team validates genuine enquiry, stated intent and suitable next step in CRM, not a form click or auto-submitted field |
| Converted lead | existing or planned close_convert_lead | CRM confirms actual customer conversion; use actual permitted value only, never indicative budget as revenue |

Do not add these events before checking existing event configuration and destination. Candidate CTA dimensions: allowlisted CTA location and enquiry intent (property, investment, partnership, other); no name, email, phone, exact budget, free text, personal identifiers, or sensitive URL parameters in Google Analytics. Keep CRM details in approved private workflow; no public evidence containing personal info. No new event installed or lead submitted.

Track organic landing-page sessions, CTA clicks, confirmed initial leads, qualified leads and converted leads as separate metrics. Use distinct genuine lead records and explicitly define the denominators: CTA interactions / organic sessions; confirmed initial enquiries / organic sessions; CRM-qualified enquiries / confirmed initial enquiries; CRM-converted leads / qualified leads. Avoid interpreting event counts as distinct people; link CRM outcomes only using consented, approved privacy-preserving attribution, otherwise report separately. Withhold ratios when denominator is zero or tracking not established. Compare matched complete 28-day windows after publication and successful QA; no revenue or conversion forecast justified by search impression counts.

## Acceptance checklist

1. Restore origin access when authorized; verify public renders and actual contact route on desktop/mobile, no challenge or invalid form.
2. Backup page; identify exact CTA widget(s); edit only verified scope and preserve metadata, URL, internal links and existing revised checklist. Verify responsive content and CTA destination.
3. Review contact form's existing actions, required fields and consent text without altering production delivery or enabling new tracking. Confirm no PII in analytics URLs or event parameters.
4. Run a separately authorized single labelled test only after delivery path and recipient confirmed; verify server acceptance, repeat-click deduplication without sending duplicate leads, mailbox/CRM receipt, GA4 correct-destination event, and exclude test from marketing results. No test sent in this phase.
5. Verify Google live eligibility and compare real organic and CRM results in matched windows.

**Limitations:** no current private GSC/GA4 or CRM data, no browser-based visual/form test, no measured conversion rate, no live edit, Google crawl recovery or received lead. Hosting recovery deferred as requested. Public snapshots do not establish current production content. Sanitized report contains public paths, previously documented aggregate SEO numbers, and proposed copy/measurement specification only.
