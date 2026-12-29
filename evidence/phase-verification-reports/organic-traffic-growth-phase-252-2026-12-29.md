# Phase 252 — Developer search-intent recovery and enquiry validation

**29 December 2026, Dubai** · Google Search Console Web search (exact query: property developers in uae).  
**Scope:** Existing A–Z Dubai developer directory and Top 20 featured shortlist.

## Matched-week query evidence

| KPI | 9–15 December | 16–22 December | Change |
|---|---:|---:|---:|
| Impressions | 97 | 132 | +36.1% |
| Average position | 52.9 | 26.9 | 26.0 positions better |
| Clicks | 0 | 0 | unchanged |
| CTR | 0% | 0% | unchanged |

| Page | Previous impressions | Latest impressions |
|---|---:|---:|
| /complete-list-of-developers-in-dubai/ | 57 | 90 |
| /top-20-developers/ | 21 | 42 |
| / | 20 | 0 |
| /top-50-property-developers-in-dubai/ | 1 | 0 |

Page-level impression counts need not sum to property-level totals. This is a pre-existing trend, not causal proof of prior implementation. The exact query includes the UAE, whereas the site pages specifically cover Dubai. Do not misrepresent them as complete UAE-wide directories.

## Current production verification

- [A–Z directory](https://dubaipropertydevelopment.com/complete-list-of-developers-in-dubai/): title Dubai Real Estate Developers List | 2,000+ A–Z Entries; self-canonical; index/follow. Directory displays 2,023 entries (not verified currently licensed companies); explicit Dubai-only scope and links to DLD register and project status. Search for Zenith returned five name matches; reset restored 2,023 entries. A–Z navigation and directory link to shortlist present.
- [Top 20 shortlist](https://dubaipropertydevelopment.com/top-20-developers/): title Top 20 Developers In Dubai | Property Projects & Brochures; distinct self-canonical; index/follow. Current URL serves its own 20 featured profiles, not a redirect to the A–Z directory. Existing copy discloses editorial shortlist, not independent ranking or UAE-wide list; links back to A–Z directory and DLD verification resources.
- Clicked the first profile's Enquire button: existing form opened with interest, contact and timing fields and developer-specific message prefilled. Closed without entering personal data or submitting an enquiry. Lead delivery and conversion attribution not checked.
- Frontend checks were made in an authenticated WordPress browser; independent Google live test below.
- Promotional ROI illustrations outside the editorial directory scope remain a future review item.

## Google verification

For the A–Z directory: stored URL is on Google, page indexed; last crawl 21 Dec 2026 at 12:16:19 PM, Googlebot smartphone, successful fetch, crawl and index permitted, Google-selected canonical is inspected URL. Fresh test 29 Dec 2026 at 2:44 PM Dubai: URL available to Google; page can be indexed. Top 20 current frontend metadata verified but no fresh Google live test for that page in this phase. No extra indexing request or duplicate page created.

## Decision and next actions

The two current URLs answer different intents: complete name lookup versus selected project/profile comparison. Preserve both and their truthful Dubai scope; query overlap alone does not establish harmful cannibalization. Monitor exact query and related Dubai-specific queries across comparable periods, prioritize page-one or near-page-one zero-click opportunities, and investigate qualified enquiry attribution. No production source edit was warranted in this diagnostic phase, and no traffic, lead, AI citation or conversion growth is asserted.

[Visual summary](../portfolio/phase-252-developer-query.svg). Actual UI observations transcribed; no screenshot retained.
