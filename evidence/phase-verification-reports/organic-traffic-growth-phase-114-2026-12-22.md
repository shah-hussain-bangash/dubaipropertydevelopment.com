# Phase 114 — Query-to-page CTR recovery and Google verification

**Date:** 22 December 2026 (Dubai)  
**Status:** Published, live tested, recrawl accepted; growth outcome pending.

## Diagnosis
Reviewed the Google Search Console web performance report for 23 November–20 December 2026, expanding the query table to 50 rows and mapping selected queries to landing pages. Broad property-developer terms have substantial visibility but low click capture and mostly lower rankings. The near-page-one agency-company query was a strong CTR candidate, but its mapped Top 10 agencies page had already received matching metadata and a recent comparison-content improvement. Preserved this experiment rather than immediately rewriting it. The public-facing agency page reload was not completed during this audit; no fresh front-end verification is claimed for that page. The homepage also had recent relevance changes. A contractor-near-me query was not targeted because its local service intent did not match the chosen content.

The investment query showed impressions but no clicks and was distributed across three existing guides:
- /how-to-invest-in-dubai/
- /how-to-invest-in-dubai-real-estate/
- /real-estate-investment-in-dubai/

Selected the second guide for its more specific intent, stronger relative average position among these URLs, existing investor guidance and recent impression growth signal. Page-level and query-level impressions are not additive. No forced canonical change or redirect was justified by this snapshot. Exact private Search Console figures and account identifiers remain outside the public repository.

## Production change
Target: [How to invest in Dubai real estate](https://dubaipropertydevelopment.com/how-to-invest-in-dubai-real-estate/)

| Field | Before | After |
|---|---|---|
| Rank Math title input | How to invest in Dubai real estate: Comprehensive Guide | How to Invest in Dubai Real Estate: Costs, Yield & Risks |
| Description | Discover How to invest in Dubai real estate with expert insights, step-by-step guidance, high ROI strategies and investment opportunities. | Learn how to invest in Dubai real estate: compare ready and off-plan homes, check DLD records, estimate net yield, and assess costs and risks. |
| Rendered title | How To Invest In Dubai Real Estate: Comprehensive Guide | How To Invest In Dubai Real Estate: Costs, Yield & Risks |

The updated description emphasizes ownership choices, official record checks, net yield, costs and risks rather than generic high-return marketing. Rank Math preview indicated 56/60 title characters and 142/160 description characters. Saved through WordPress; observed “Page updated.” No body, H1, URL, focus keyword, canonical, or robots settings changed. Existing guide contains a no-guarantee disclosure but legacy promotional claims elsewhere in its text merit later review. Metadata alone cannot resolve low rankings or overlapping intent.

## Verification log
| Check | Observed result |
|---|---|
| Separate live page navigation | Updated rendered title and description; H1 unchanged; self-canonical and index/follow confirmed (signed-in browser) |
| Google indexed inspection | URL is on Google; Page is indexed; HTTPS; one valid breadcrumb item |
| Google live inspection (10:37 AM displayed) | URL is available to Google; Page can be indexed |
| Tested HTML | Exact rendered title and description, self-canonical and robots directive; matching Open Graph title/description |
| Indexing request | “Indexing requested”; URL added to priority crawl queue |

Google live test independently verifies the public crawler response, not anonymous browser QA. Accepted crawl request does not mean Google has refreshed its index or chosen the supplied title/description for search results.

## Reproduction and rollback
See [metadata implementation record](../../implementation/phase-114-investment-guide-metadata-2026-12-22.json). Inspect the target in WordPress Rank Math and the rendered HTML; use GSC URL Inspection for eligibility and tested source. Restore both prior Rank Math inputs and save if rollback is justified; do not change unrelated page settings.

## Growth measurement
After Google recrawls, compare matched 28-day windows and monitor weekly for the exact investment query, page clicks, impressions, CTR, average position and conversions where verified. Assess associated query variants and the three overlapping landing pages separately. Preserve the recently updated agency and homepage experiments unless new evidence supports intervention. Prioritize contextual links and finer intent differentiation rather than repeated metadata rewrites. No post-change organic click uplift, rank improvement or new conversion is claimed.
