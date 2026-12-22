# Phase 110 — Developer-directory click recovery

**Date:** 22 December 2026 (Dubai)  
**Scope:** Query and landing-page performance comparison, targeted native responsive content edit, live and Google verification. Private analytics counts withheld.

## Diagnosis
- Opened the correct URL-prefix property in Google Search Console. Search type Web, selected "Compare last 28 days to previous period". Report cards and rows displayed the comparison labels; chart date metadata was invalid, so exact date endpoints are not asserted.
- The exact query "top 50 real estate developers in dubai" lost substantial click-through rate and clicks despite broadly unchanged impressions and average first-page position. Filtered by the exact query and selected Pages: the Top 50 page captured all current clicks and accounted for the overwhelming majority of lost clicks. Homepage, complete A–Z directory and Top 20 page contributed little or no click traffic for this exact query. This is a query-specific breakdown, not overall URL traffic.
- Broader developer terms gained impressions but remained low-click; prioritize separate query-to-page mapping rather than conflating the Top 50 and comprehensive directory intent.
- Current Top 50 page title, description, H1 and canonical were relevant and already established; retain these rather than risk disrupting the current ranking or confounding measurement with a simultaneous snippet change. No demonstrated causal explanation for the CTR decline; competitor snippets, SERP features and query/device mix could contribute.
- Public HTML audit found a repetitive residential section in both native responsive versions, with unsupported promotional promises and keyword variants. Other prior substantive sections and profiles remain untouched.

## Production change
URL: https://dubaipropertydevelopment.com/top-50-property-developers-in-dubai/  
WordPress page 40735; existing Elementor widgets:
- Desktop H2 3d280eb and mobile H2 1c8ac71: "How to compare apartments, villas and mixed-use developments" (preserved H2).
- Desktop text 0d7fe97 and mobile text af3b76f: identical, practical comparison across apartments, villas/townhouses and mixed-use developments; written specifications and completed-property checks for off-plan homes; removed unsupported claims of guaranteed appreciation and discounts in this targeted section.
- Same-tab contextual link to the live complete developer directory, keeping the distinct broader research intent. Destination opened and self-canonical confirmed.
- No changes to global template, slug, existing developer profiles, page title, description, H1, canonical, robots, analytics or cache.

## Verification
| Check | Result |
|---|---|
| Native editor preview | Desktop and mobile copy matched; 544px/544px desktop and 311px/311px mobile client/scroll widths for updated text container (no horizontal overflow) |
| Publish | Elementor save completed |
| Public browser reload | Both H2s updated; both text widgets identical in delivered HTML, three list items each, two same-tab directory links, zero instances of targeted former opening |
| Title | Top 50 Property Developers In Dubai \| Investor Directory (unchanged) |
| Description | Browse 50 Dubai property developer profiles by name. Compare projects and communities, find official websites and request available brochures. (unchanged) |
| Canonical and robots | Self canonical; index, follow |
| Existing Google index | URL is on Google, indexed, Google-selected canonical inspected URL; previous crawl 21 Dec 2026 |
| Fresh Google live inspection | 22 Dec 2026: URL available to Google, page can be indexed; smartphone fetch successful, crawling/indexing allowed; one valid breadcrumb item |
| Priority recrawl | Accepted "Indexing requested" |
| Google-tested source | View tested page was disabled; exact revised copy verified via independent public browser, not Google's tested-source pane |

## Implementation artifacts
- [Published widget sources](../../implementation/phase-110-developer-directory-comparison-2026-12-22.html)
- [Original widget sources for rollback](../../implementation/phase-110-developer-directory-comparison-rollback-2026-12-22.html)

Rollback only the four identified native widgets: set both old heading titles, retain H2, restore the exact text-source fragment for both Code mode fields, preview responsive layouts, publish and verify via public reload.

## Measurement gates
- Wait for Google reprocessing; compare the same exact query and URL over consecutive complete 28-day periods with clicks, impressions, CTR and average position.
- Track broader terms separately and examine device, country and SERP context before testing snippet revisions. Avoid changing multiple ranking signals concurrently; prior rank is not a guarantee of retained ranking.
- No claim of newly indexed page, recovered clicks, higher rank, conversion growth or newly acquired backlinks. The updated page was already indexed; new content recrawl was requested, not completed. Other legacy sections and profile accuracy require ongoing review. No mass edits or artificial traffic.
