# Phase 147 — Commercial developer comparison intent recovery

**Date:** 2026-12-22 (Dubai) | **Page:** [Top 20 Developers](https://dubaipropertydevelopment.com/top-20-developers/)

## Diagnosis (sanitized)
- Google Search Console Web report, matched latest and previous 28-day periods: impressions rose while clicks and CTR fell, and average position deteriorated slightly. The report's chart accessibility date text was malformed in comparison view, so no chart-date claim is made from it.
- Exact query-to-page review of broad UAE developer intent: the recently optimized Dubai A–Z directory was the dominant landing page and average rank remained well below first-page territory; homepage and other developer guides also appeared. No additional changes to the recently optimized directory were justified.
- Switched to three-month Web report (21 September–20 December 2026), selected the Top 20 developer landing page and examined its query rows. Multiple commercially relevant Dubai developer comparison variants showed substantial visibility but no clicks. Page aggregate CTR and average position remain weak. Selected a targeted buyer decision section rather than another title rewrite or a misleading UAE-wide ranking.
- Raw Search Console values, calculated private percentages, query-specific volumes and account identifiers intentionally excluded.

## Implementation and rollback
One existing Elementor HTML widget in the Top 20 guide (section `.dp-research`, widget `6a81688c`) was updated through the visual editor. Preserved the original Dubai-only disclosure, existing guidance and links. Inserted the new section before the existing wider-comparison paragraph. No theme, script, form, metadata or global settings altered.

### Published addition
**How to choose the best developer for your Dubai property purchase**

Compare two or three developers against the same unit type, location, budget and completion stage. Ask for evidence of comparable completed projects, not just a portfolio of announced launches. Check the legal developer name in the [DLD licensed developer register](https://dubailand.gov.ae/en/eservices/approved-real-estate-developers/approved-developers/) and match the specific project number to the [DLD project status service](https://dubailand.gov.ae/en/eservices/real-estate-project-status-landing/).

**Compare written terms:** request the unit reference, itemised price and payment milestones, estimated ownership costs, handover conditions and the procedure for reporting defects. For a ready property, inspect the actual unit; for an off-plan property, compare the registered project details and contract. Use our [ready versus off-plan buyer process guide](https://dubaipropertydevelopment.com/buying-property-in-dubai-process/) for the next research steps. No featured developer is automatically the best choice for every buyer.

Rollback: remove only the inserted heading and two paragraphs from the existing widget; retain the original shortlist disclosure, build-a-shortlist paragraph, wider-comparison paragraph and original links. External DLD links use a new tab with noopener/noreferrer; internal link remains same-tab. Both official DLD pages rechecked and their service identities confirmed.

## Verification
- Elementor Publish completed; Publish button returned to disabled.
- Independently reloaded public page and verified exact heading, both paragraphs and all three contextual links. Existing five wider-comparison links remained on the public page; three were present in the underlying Elementor widget before and after (the published template adds two).
- Verified all twenty named developer headings, unchanged H1, unchanged title/meta description and self-referencing canonical.
- Elementor mobile preview: section width and scroll width fit the preview viewport; exact content and six underlying widget links present. This is a scoped editor preview, not field CWV or an exhaustive public-device test.
- Google indexed state: URL is on Google; HTTPS and one valid breadcrumb item reported.
- Fresh Google live URL test at approximately 16:35 Dubai reported URL available to Google / Page can be indexed. Tested HTML viewer stayed disabled during review, so exact Google-rendered paragraphs and links remain unverified. Public browser verification is separate.
- Recrawl request deferred: Phase 144 recorded daily indexing-request quota exhaustion earlier on the same date. No new request attempted in this phase; retry after quota refresh if appropriate.
- No change to search title or description, profile ordering or ranking claims; no guarantee of CTR, click or ranking improvement.

## Measurement plan
After Google has recrawled the page, review exact landing-page query cohort, matched completed-period clicks, impressions, CTR and average position. Separate ranking improvement from click capture, monitor overlapping guide URLs, and avoid changing the same page again before collecting comparable evidence. No post-publication performance uplift claimed.

Public report excludes screenshots, account identifiers, private analytics values and calculated private percentages.
