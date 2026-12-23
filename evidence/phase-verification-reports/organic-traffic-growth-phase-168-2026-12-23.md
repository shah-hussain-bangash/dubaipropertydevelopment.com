# Phase 168 — Origin reliability and Google crawl accessibility

**Verified:** 23 December 2026 (Dubai)  
**Website:** [DubaiPropertyDevelopment.com](https://dubaipropertydevelopment.com/)  
**Status:** Diagnostic investigation completed within available access; incident recovery verified; root cause and corrective deployment pending hosting evidence.

## Verified incident and diagnostic results

- A user-provided browser screenshot documented a Cloudflare HTTP 520 response on the existing [developer investment guide](https://dubaipropertydevelopment.com/best-dubai-property-developers/) with a tracking query parameter. Browser and Cloudflare were marked operational and the origin was marked as failing. The same tracked URL recovered on a subsequent browser check in the preceding phase. This is an intermittent failure, not evidence of permanent resolution.
- WordPress Site Health remained accessible. It detected page caching but a median homepage response slower than its recommended threshold; identified maintenance and PHP/object-cache optimization opportunities. Site Health is a point-in-time diagnostic, not field Core Web Vitals or a root-cause trace.
- Active-plugin inventory and cache dashboard reviewed. An active page-cache solution and cache drop-in were present; warmup and update-triggered invalidation were enabled. No second active page-cache plugin was identified in the inventory. This does not exclude interactions between origin, CDN, theme, plugins or cache layers.
- Google Search Console Crawl Stats recorded predominantly successful responses and a small proportion of historical server errors. Host status reported historical connectivity problems, with acceptable recent connectivity and acceptable DNS and robots retrieval fail rates. Aggregated crawl stats do not attribute errors to this specific incident.
- A fresh Google live inspection of the affected clean URL at 13:20 Dubai time, after the observed error, reported the URL available to Google, eligible for indexing, and one valid breadcrumb item. This verifies retrieval at the test time, not uninterrupted uptime.

## Implementation boundary

Hosting and Cloudflare account access were unavailable; the owner authorized proceeding with WordPress and Google diagnostics only. Origin/PHP error logs, resource exhaustion and edge/origin response correlation could not be verified. No production configuration changes, plugin deactivations, global cache purges, logging changes or duplicate indexing requests were performed; no root cause was confirmed. Existing content and SEO configuration were preserved.

## Next corrective gates

1. Obtain hosting-side access/error/PHP logs around the incident and resource limits; privately correlate the edge incident with the origin response and cache status if available.
2. Establish whether failures arise from resource contention, malformed responses, PHP errors, security rules or caching interactions. These are hypotheses, not diagnoses.
3. Review the maintenance policy and PHP/object-cache prerequisites with the host; take a verified backup and test any scoped change before production rollout.
4. Compare normal and tracked URLs, logged-out retrieval, Google live inspection and Crawl Stats after any correction. Monitor repeat server errors, latency and indexing; do not claim organic traffic or conversion uplift without measured evidence.

## Reference documentation

- [Cloudflare HTTP 520 troubleshooting](https://developers.cloudflare.com/support/troubleshooting/http-status-codes/cloudflare-5xx-errors/error-520/)
- [Google crawler handling of HTTP response codes](https://developers.google.com/crawling/docs/troubleshooting/http-status-codes)

Public report excludes private analytics counts, raw logs, screenshots, server implementation details, account identifiers, credentials, paths and network identifiers.
