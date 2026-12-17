# Technical SEO audit — 17 December 2026
Status: read-only audit and baseline; implementation blocked by WordPress login. No production changes.

## Live XML inventory
Rank Math generated sitemap_index.xml with three children: page-sitemap1.xml 200 URLs, page-sitemap2.xml 87, property-sitemap.xml 5. All 292 entries are recorded in the [public sitemap inventory](../evidence/phase-verification-reports/sitemap-inventory-2026-12-17.csv). These are unique within each child sitemap. Google previously reported 289 discovered pages. This is an inventory, not a full HTTP/status crawl. Login, signup, registration, account, password-reset, dashboard, sample landing and similar pages require individual public visibility and indexability review; retain utility functions.

## Historical Google Search Console report
All-known indexing report dated 14 December: 14 redirect errors (last crawled June 23–25), 8 404 URLs, 190 crawled not indexed. All examples reviewed by URL type, not individual live HTTP status. The previously uncaptured 24 exclusions are discovered-currently-not-indexed with validation passed. 
Crawled-not-indexed classification: 97 page/other, 42 admin AJAX endpoints, 31 assets, 17 URL query variants, 2 feeds, 1 property taxonomy. 79 exact URL matches in public sitemap. Tokens and query variants excluded from public evidence. Do not index administrative endpoints or feeds solely because Google discovered them.

## Redirect/404 triage
14 redirect examples identified; first six public browser navigation attempts timed out, leaving current state unknown. 13 have the same or trailing-slash equivalent in the sitemap (verify exact matching and behavior before changes), not proof of successful redirects. 404 examples include four property-feature archives, test, download, wildcard plugin path, and one investment article. Investigate only legitimate content or links to these paths; leave intentional removals 404/410 and never redirect unrelated URLs to the homepage. Current HTTP headers, canonical destinations and replacement equivalence remain unverified. No validation request submitted.
[Historical examples and current triage](../evidence/phase-verification-reports/legacy-url-triage-2026-12-17.csv).

## Public PageSpeed baseline
Single Lighthouse 13.8.0 lab run, 12:27 PM Dubai. Mobile 76 performance, 100 accessibility, 100 best practices, 100 SEO; FCP 1.4 s, LCP 3.1 s, TBT 50 ms, CLS 0.36, SI 2.5 s. Desktop 82/99/96/100; FCP 0.3 s, LCP 0.7 s, TBT 10 ms, CLS 0.358, SI 0.9 s. Agentic browsing 2/4 both; experimental metric, not GEO score. No field data. Layout shift main priority; report identifies layout shift culprits, image aspect ratio (desktop), unused CSS 139 KiB, image delivery 88 mobile / 39 desktop KiB potential, and excessive preconnect origins.
[Mobile](https://pagespeed.web.dev/analysis/https-dubaipropertydevelopment-com/0ymkaknrxmrw4ywkb6hovd?form_factor=mobile) · [Desktop](https://pagespeed.web.dev/analysis/https-dubaipropertydevelopment-com/0ymkaknrxmrw4ywkb6hovd?form_factor=desktop). [Actual cropped-by-viewport mobile screenshot](../evidence/screenshots/pagespeed-mobile-2026-12-17.jpg) · [Actual desktop screenshot](../evidence/screenshots/pagespeed-desktop-2026-12-17.jpg).

## Implementation gate
WordPress admin endpoint reached a login page; no authenticated editing session. Sign in, verify permissions, inspect Rank Math redirect settings and utility-page controls. Verify backup before hosting/cache or bulk changes. Full public HTTP/canonical audit of 292 URLs, individual 190-content review, live remediation and retest remain pending.
