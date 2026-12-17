# Indexation recovery priorities — 17 December 2026

## Scope and status
This is a follow-up review of the existing [technical audit](technical-seo-audit.md), captured [292-entry sitemap inventory](../evidence/phase-verification-reports/sitemap-inventory-2026-12-17.csv), and [live 404 inspections](../evidence/google-search-console/live-url-inspections-2026-12-17.md). These are dated observations, not a fresh full crawl or proof of production changes.

## Historical crawled-currently-not-indexed cohort
190 examples: 97 page/other, 42 admin AJAX endpoints, 31 assets, 17 query variants, 2 feeds, 1 taxonomy. 79 exact sitemap matches across the cohort; this count is a separate overlap, not an additional category. 97 page/other examples merit content-level triage; other URL types require purpose-specific review, not blanket index requests.

| Priority | Cohort | Decision gate |
|---|---|---|
| P1 | 79 exact sitemap matches across the cohort | Prioritize legitimate canonical pages: confirm 200, indexable robots, canonical, rendered main content, internal links and search intent. Do not request indexing for utility pages. |
| P2 | Remaining page/other | Determine whether substantial, unique and relevant; restore discoverability or consolidate only after equivalence/backlink review. |
| P3 | Assets, AJAX, query variants, feeds, taxonomy | Preserve functional resources; investigate discovery sources and avoid indexing non-content or duplicate URLs by default. Taxonomy may be retained if uniquely useful. |

## Sitemap utility / sample candidates
Ten explicit candidates observed in the captured XML inventory (not a fresh indexability test):
- /agent-login/
- /user-dashboard/
- /developer-dashboard/
- /register/
- /login/
- /signup/
- /sample-landing-page/
- /password-reset/
- /my-account/
- /my-account-2/

For each, verify current public status, rendered robots directive and canonical; determine whether an indexable acquisition landing page or functional utility. Exclude genuinely non-indexable pages from XML after verifying no disruption to sign-in, registration, account, and password reset functionality. Do not remove or redirect functional routes solely for SEO. Retest sitemap and page after any authorized change.

## Developer content and CTR
Use [developer intent and CTR review](developer-intent-and-ctr-review-2026-12-17.md). Prioritize per-query page allocations for dubai property developers and property development dubai. Preserve the stronger top-50 query. Do not consolidate pages solely on keyword overlap. Confirm content, source-backed comparison criteria, internal link context and titles, then test.

## Performance
Existing lab baseline: mobile 76, desktop 82; CLS approximately 0.36 in both. First identify shifting elements (reserve dimensions for images, delayed widgets and changing header/hero), then address unused CSS and image delivery; verify form and navigation after changes. Target CLS <=0.1 and LCP <=2.5s at the 75th percentile in field data when available, not guaranteed by a single lab run. Repeat identical mobile/desktop lab runs and retain measured evidence.

No new production changes, indexing requests, measured gains or individual 190-URL re-inspections are claimed by this document.
