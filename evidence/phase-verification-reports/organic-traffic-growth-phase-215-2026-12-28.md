# Phase 215 — Critical hosting recovery gate and Google crawl re-verification

**Website:** https://dubaipropertydevelopment.com/  
**Date:** 28 December 2026 (Dubai, UTC+4)  
**Status:** P0 — production remediation blocked; crawl failures independently reproduced.

## Baseline and fresh evidence

Phase 214 recorded three Google Inspection Tool smartphone live tests returning server errors (5xx). Phase 215 reopened the exact URL-prefix property in Google Search Console and ran three fresh live tests. These are observed UI results, transcribed rather than screenshots.

| Exact public URL | Phase 214 live test (Dubai) | Phase 215 live test (Dubai) | Crawl permitted | Phase 215 live page fetch |
| --- | --- | --- | --- | --- |
| https://dubaipropertydevelopment.com/ | 10:23:28 AM | 10:33:38 AM | Yes | Failed: Server error (5xx) |
| https://dubaipropertydevelopment.com/buy-off-plan-property-dubai/ | 10:22:44 AM | 10:34:31 AM | Yes | Failed: Server error (5xx) |
| https://dubaipropertydevelopment.com/comprehensive-property-development-services/ | 10:23:06 AM | 10:35:15 AM | Yes | Failed: Server error (5xx) |

In all three fresh tests, Google reported “URL is not available to Google”; the page indexing/request controls were unavailable. The homepage remains indexed according to Google Index inspection; both commercial URLs are crawled but not indexed. Prior successful historical fetches for commercial URLs do not contradict the fresh failure. No indexing request was submitted. The 3/3 failures reproduce Phase 214; neither actual recovery nor a particular 5xx subtype or root cause is established.

The browser's separate attempt to navigate to the public homepage timed out before a page loaded. This is not an independently established HTTP status code.

## Access gate and production scope

- Cloudflare dashboard presented a sign-in screen in the connected browser, despite the reported access readiness.
- No hosting control panel for the exact domain was visible; origin logs, PHP fatal errors, resource utilization, firewall and cache diagnostics remained unavailable.
- Search Console access was recovered by selecting the correct already authorized Google account and exact property.
- No production changes were applied to DNS, SSL/TLS, caching, firewall, WordPress, PHP, database, robots, or sitemaps. No claims of a fix, indexing improvement, ranking growth, conversions or traffic uplift.

## Controlled recovery procedure

1. Open the authenticated hosting/Cloudflare dashboard for this exact domain. Check origin response and edge error analytics for the test window.
2. Correlate server access/error logs, PHP worker and fatal-error logs, CPU/RAM, database and upstream timeouts with the failed requests. Identify the actual mechanism before changing anything.
3. Apply only the smallest evidence-backed, reversible correction; preserve existing security controls and record the original setting and rollback procedure.
4. Recheck public accessibility and rerun the same three Google live tests. Only after successful Google page fetch, consider indexing requests for eligible unindexed pages.
5. Monitor crawl stats and indexing coverage; only then resume commercial keyword and CTR initiatives.

## Evidence integrity

No private account identifiers, origin IPs, secrets or private logs are published. The prior phase provides the baseline; present observations were independently obtained through the Search Console live UI. The unresolved status is intentional, not a claim of server remediation.

## Additional independent retest — same day

A subsequent session again restored the exact Search Console property and repeated all three Google smartphone live inspections:

| URL path | Google crawl time (Dubai) | Result |
|---|---|---|
| / | 10:34:02 AM | Failed: Server error (5xx) |
| /buy-off-plan-property-dubai/ | 10:35:07 AM | Failed: Server error (5xx) |
| /comprehensive-property-development-services/ | 10:35:45 AM | Failed: Server error (5xx) |

Crawling permitted on all three; indexing permission N/A, tested-page view and indexing requests unavailable. Homepage historical index entry retained. Fresh Cloudflare navigation again redirected to sign-in, no authenticated hosting panel visible, and a bounded public homepage navigation timed out. This remains an access blocker, not a confirmed origin diagnosis. No production settings changed and no indexing request was submitted. No successful Google fetch or recovery claimed.
