# Phase 229 — Commercial sitemap discovery and Google crawl recovery
**Date:** 28 December 2026 (Dubai). **Status:** three previously failed URLs passed fresh live Google tests; two indexing requests accepted; sitemap membership verified; underlying origin root cause and sustained reliability not verified.

## Submitted sitemap inspection
Exact URL-prefix Google Search Console property. Parent /sitemap_index.xml submitted Sep 1 2026, last read Dec 25 2026, Success, 285 discovered pages and 0 video. Parent details showed processed successfully:

| Child sitemap | Last read | Status | URLs |
|---|---|---|---:|
| /page-sitemap1.xml | Dec 27 2026 | Success | 199 |
| /page-sitemap2.xml | Dec 25 2026 | Success | 81 |
| /property-sitemap.xml | Dec 23 2026 | Success | 5 |

Direct Chrome navigation to both page child sitemaps returned readable raw XML (browser XSLT presentation unsupported, not an XML processing failure). Verified all three exact commercial URL entries in /page-sitemap1.xml: /buy-off-plan-property-dubai/, /comprehensive-property-development-services/, /high-roi-property-investments/. None matched in /page-sitemap2.xml. No need to resubmit or change a successful sitemap solely because URL Inspection displays a temporary discovery warning. No sitemap, DNS, firewall, hosting, WordPress or cache change made.

## Before/after Google inspection
Morning Phase 214 recorded all three fresh live 5xx failures. Retested the same URLs individually in exact-property Search Console on Dec 28 2026; all three displayed "Tested on: Dec 28, 2026, 12:56 PM" and "URL is available to Google", "Page can be indexed".

| URL | Stored index status before live test | Stored last successful crawl (UI time) | Morning live | Fresh live |
|---|---|---|---|---|
| / | Indexed | Dec 27, 8:23:24 AM | 5xx | Available / can be indexed |
| /buy-off-plan-property-dubai/ | Crawled - currently not indexed | Dec 16, 11:10:37 AM | 5xx | Available / can be indexed; 1 valid breadcrumb |
| /comprehensive-property-development-services/ | Crawled - currently not indexed | Dec 27, 4:04:26 AM | 5xx | Available / can be indexed; 1 valid breadcrumb |

Stored inspections show user-declared self-canonicals and successful page fetches. Off-plan and services display temporary sitemap processing warnings, despite current membership and successful parent/child processing. Services retains a legacy /page-sitemap.xml referring page; homepage has /sitemap.xml as discovery source. Do not infer that canonical selection or legacy sitemap routing has changed from this alone. Earlier Phase 228 high-ROI live pass at 12:52 PM is a separate observation.

## Action and verification
Following user authorization to request indexing after successful live tests, submitted one request per excluded off-plan and services URL only. Independently observed both Google confirmation dialogs "Indexing requested" and message that URL was added to a priority crawl queue. No request for already-indexed unchanged homepage or previously tested high-ROI page. Do not repeatedly submit. Accepted request is not actual index inclusion; no immediate ranking or click improvement verified.

## Follow-up
- Recheck stored index status for both queued pages after meaningful processing time rather than repeated immediate requests.
- Observe sustained server reliability and check origin logs when accessible; this is a verified point-in-time 3/3 crawl success, not root-cause resolution or a sitewide uptime guarantee. No hosting or WordPress corrections made and no causal attribution to intervention.
- Recheck commercial performance and submitted index coverage in subsequent reports. Preserve sitemap processing and existing canonicals; investigate discovery only if fresh URL-level warnings persist or actual inclusion/fetch fails.
- Sanitization: public paths, aggregate counts, Google test and queue statuses only. No private account information, server identifiers or customer data.
