# Phase 148 — Commercial off-plan guide indexing recovery
**Verified:** 22 December 2026 (Dubai)  
**Production page:** [Buy Off Plan Property Dubai](https://dubaipropertydevelopment.com/buy-off-plan-property-dubai/)

## Selection and diagnosis
Reviewed the current Search Console coverage report and individually inspected commercially relevant examples. The market-analysis guide appeared in the older crawled-not-indexed report, but individual URL inspection reported that it is already indexed; no change or recovery credit was claimed for that page. The off-plan purchase guide was individually confirmed as crawled but currently not indexed. Google reported a successful previous smartphone fetch, crawl and indexing permission, and matching declared/selected canonical. Sitemap discovery in the inspection showed a temporary processing error and no detected referring page; this does not establish a site-wide sitemap defect or the cause of exclusion.

Intentional canonical alternatives, redirect URLs, technical resources and non-indexable assets were not treated as recovery opportunities. The selected guide has clear purchase-research intent and already contains substantive project, payment and contract due-diligence sections.

## Production implementation
In the existing Step-by-Step Guide section, replaced the generic introductory paragraph (which described the process as relatively simple) with two matching paragraphs in the wide article and original mobile article Elementor text widgets. No new URL, metadata, sitewide setting, redirect, or template change was needed.

New public copy:

> **Before reserving an off-plan home, work through these six checks.** Shortlist comparable units and developers; confirm the specific project and payment instructions; calculate the total cost and each instalment; review the reservation terms and proposed sale agreement; retain registration and payment evidence; and track construction and handover milestones.
>
> Keep a dated comparison sheet with the evidence for each check, the unanswered questions and your maximum affordable cash commitment. Use our [Dubai property buying process guide](https://dubaipropertydevelopment.com/buying-property-in-dubai-process/) to compare the wider purchase steps, and our [developer risk assessment guide](https://dubaipropertydevelopment.com/risk-of-developer/) to identify unresolved project risks before committing.

Both anchors use same-tab relative internal URLs. They are consistent with the guide's existing purchase and risk content. The existing DLD reference and detailed developer, community, payment, booking and SPA guidance were retained. The new wording is a verification checklist, not a promise of return, approval or a legal determination.

## Verification
- Elementor published successfully; Publish returned to its disabled/saved state. Both matching widgets were edited via their existing text controls, including Mobile Portrait preview.
- A fresh production navigation exposed the exact two paragraphs and the two intended link hrefs in both article variants; the obsolete paragraph was absent. The original title, self-canonical and index/follow robots directive were observed.
- Fresh Google live URL inspection: **URL is available to Google; Page can be indexed**. The tested HTML viewer returned the full new text and both relative link destinations in each responsive widget (two separate matches). This independently confirms Google can retrieve the revised content.
- Individual Google index status before publication: **Crawled – currently not indexed**. Live eligibility is not index inclusion. No post-change indexation, search rankings, clicks, leads or traffic gain is claimed.
- Direct destination navigation could not be completed reliably in this phase due to browser navigation timeout; exact links were verified in public and Google-tested HTML, and the linked pages are existing campaign resources.

## Recrawl and monitoring
Daily request-indexing quota was exhausted in an earlier same-day phase. No duplicate request was made in this phase. Retry the exact URL when the quota resets; monitor URL Inspection for actual inclusion, then compare matched-period query clicks and CTR when sufficient search data exists. Investigate sitemap discovery separately if the temporary processing error persists.

## Rollback
Restore the previous single introductory paragraph through the two original Elementor Text Editor widgets in the existing step-by-step section, using the WordPress revision history if needed. No shared settings or unrelated resources need rollback.

## Evidence privacy
This public report contains only public URLs, public site copy, implementation observations and qualitative Google verification. Private Search Console raw counts, calculated percentages, screenshots, inspection identifiers, login/account information and private analytics are excluded.
