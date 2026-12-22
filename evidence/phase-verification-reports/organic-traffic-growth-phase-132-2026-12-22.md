# Phase 132 — Dubai property investment keyword relevance and click recovery

**Date:** 22 December 2026 (Dubai)  
**Target:** [Real estate investment in Dubai](https://dubaipropertydevelopment.com/real-estate-investment-in-dubai/)  
**Status:** Published and independently verified; Google indexed status and live eligibility confirmed; post-change search impact pending.

## Search evidence and prioritization
Reopened the matched Google Web search comparison for 14–20 December 2026 vs 7–13 December 2026 and filtered the exact query `dubai property investment`. Impressions increased, average position deteriorated and clicks/CTR remained zero in both windows. Page-level impression distribution showed the how-to guide had the highest current exposure and the investment overview gained significant exposure from a small baseline; the high-ROI guide lost exposure. Other existing how-to and deals URLs also appeared. This is overlapping search visibility, not proof of cannibalization; do not add a duplicate page or change canonicals solely because several URLs appear.

Phase 128 already revised the how-to guide. Selected the distinct investment overview to help users compare investment routes instead of duplicating the procedural guide. Keep the main investment hub for commercial options, the how-to guide for purchase steps, and this overview for route comparison and downside checks. Private Search Console numerical data and identifiers are intentionally withheld.

## Implementation
The public overview contained repetitive exact-match promotional passages and unqualified optimism. Replaced the introduction and risk section in four equivalent desktop/mobile Elementor text widgets. The introduction explains completed buy-to-let, off-plan and pooled/development partnership routes, differences in cash-flow timing, due diligence and exit options, and links to existing investment options and the step-by-step buying guide. Risk text distinguishes vacancy/operating costs, payment schedules and handover risk, and contractual/ownership/cost/reporting/exit checks for partnership arrangements; it explicitly rejects guaranteed returns and encourages downside scenarios. No new yield claims or personalized recommendations. Existing H1, title, description, self-canonical, index/follow, other page sections and navigation preserved. Other legacy promotional copy and offers remain outside this scoped change.

## Evidence and verification
- Desktop intro widget `4ca0364`; mobile intro `63239e4`; desktop risk `b4ec76b`; mobile risk `96a90ba`. Confirmed equivalent revised paragraphs in editor previews and freshly reloaded production DOM for all four widgets.
- Eight revised paragraph instances and four contextual link placements confirmed; both relative hrefs are same-site, same-tab: `/investment/` and `/how-to-invest-in-dubai-real-estate/`. The investment destination appeared in existing public navigation; the how-to URL was previously verified in Phase 128 and appeared in the exact-query landing-page comparison. No separate fresh navigation to either destination in this phase.
- Google URL Inspection: URL is on Google, indexed, served over HTTPS, one valid breadcrumb.
- Google live test at 13:43 Dubai: URL available to Google, page can be indexed, one valid breadcrumb. Exact revised introduction and both hrefs, plus exact revised downside section and caution against guaranteed returns, located via the HTML finder in Google's tested page. Existing title, description, robots, canonical also appeared in tested HTML.
- Previous indexing request indicated by UI; no redundant request submitted. Monitor scheduled recrawl. Live eligibility is not proof of updated indexed contents or search-result appearance.

## Measurement and follow-up
Compare complete post-recrawl seven- and 28-day windows for the exact investment query and both relevant landing pages. Track clicks, impressions, CTR, average position and genuine organic enquiry events once GA4 collection/attribution is verified. No actual ranking or click recovery claimed: the observation period predates deployment. Prioritize removing remaining unsupported promotional claims in a later scoped accuracy review.

[Phase 130 baseline](organic-traffic-growth-phase-130-2026-12-22.md) · [Phase 128 guide update](organic-traffic-growth-phase-128-2026-12-22.md) · [Implementation and rollback](../../implementation/phase-132-investment-overview-relevance-2026-12-22.json)
