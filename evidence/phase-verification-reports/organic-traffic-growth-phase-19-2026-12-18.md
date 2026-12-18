# Organic traffic growth — Phase 19 | Redirect and canonical sitemap hygiene

**Verified 18 December 2026, Dubai.** Production website: https://dubaipropertydevelopment.com/

## Google live URL inspection

| URL | Previous Google report | Live test (Dubai time) | Fetch / crawl / index allowed | User-declared canonical | Decision |
|---|---|---|---|---|---|
| /user-dashboard/ | Page with redirect; last crawl 14 Dec 2026 | 18 Dec, 4:08:35 PM | Successful / yes / yes | Homepage | Exclude from sitemap only |
| /property/ | Page with redirect; last crawl 20 Jun 2026 | 18 Dec, 4:09:50 PM | Successful / yes / yes | Self | Retain; one valid breadcrumb |

The test checks live eligibility, not actual indexing. The earlier property redirect report may be stale; no current HTTP redirect chain was independently proven. No redirect rule was changed.

## Production change
- WordPress Pages: confirmed User Dashboard page ID 46197 and its exact public permalink.
- Rank Math SEO > Sitemap Settings > General > Exclude Posts: previously empty; saved `46197` only. Save control returned to disabled state.
- No page deleted, no cache/redirect/robots setting altered, no property page exclusion, and no new indexing request made.

## Public verification after save
| Source | URL count | Verification |
|---|---:|---|
| [Page sitemap 1](https://dubaipropertydevelopment.com/page-sitemap1.xml) | 199 | Dashboard absent |
| [Page sitemap 2](https://dubaipropertydevelopment.com/page-sitemap2.xml) | 82 | Dashboard absent |
| [Property sitemap](https://dubaipropertydevelopment.com/property-sitemap.xml) | 5 | /property/ present |
| Combined | 286 | Down one from phase 18's 287 unique URLs |

Count is exact XML `<loc>` elements, excluding image location elements. This is a sitemap hygiene improvement, not a measured traffic or index coverage increase. Previously observed dated Google counts (184 indexed of 289 discovered, 105 excluded) remain historical, not a post-change measurement.

![Verified sitemap cleanup](../sitemap-cleanup-phase-19-2026-12-18.svg)

## Next step
Monitor Google reprocessing and redirect status; review low-value login/utility sitemap entries individually, and continue 63 remaining priority content inspections. No blanket exclusions or repeated recrawl requests. Preserve historic metrics and compare fresh Search Console data after sufficient time.
