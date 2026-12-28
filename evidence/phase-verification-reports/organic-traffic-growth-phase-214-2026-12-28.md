# Phase 214 — Google 5xx crawl failure and server reliability
Verification: 28 December 2026 (Dubai). Production domain: https://dubaipropertydevelopment.com/

## Verified diagnosis
Fresh Google Search Console URL Inspection live tests independently reproduced server errors for the two Phase 213 targets and an additional indexed homepage control. All three reported crawling permitted, page fetch failed (server error 5xx), indexing allowed not available, and disabled request-indexing controls.

| Public URL path | Historical index state | Fresh live fetch |
|---|---|---|
| /buy-off-plan-property-dubai/ | Crawled, currently not indexed | Failed — 5xx |
| /comprehensive-property-development-services/ | Crawled, currently not indexed | Failed — 5xx |
| / | Indexed | Failed — 5xx |

The homepage control establishes that the fresh failures extend beyond the two commercial URLs. It does not establish that every URL is inaccessible, that the homepage has been removed from the index, or what exact HTTP status Google received. Earlier successful historical crawls are distinct from today's live results. The prior Phase 213 report documented successful sitemap processing and historical server-connectivity issues; sitemap status alone does not prove current page fetch availability.

## Access and safe-change decision
- Search Console: accessible; all three tests completed.
- WordPress admin: attempted access and a bounded retry; no dashboard loaded; retry timed out.
- Cloudflare: dashboard requires authentication; zone telemetry and proxy configuration were unavailable.
- Hosting: no authorized control-panel or origin-log access available. PHP fatal logs, resource-limit faults, origin status and connection resets could not be verified.
- Historical user-provided 520 evidence is consistent with an intermittent origin-response problem, but it is not proof that this specific failure has the same cause.
- No production changes, cache purge, plugin deactivation, DNS/proxy changes, firewall relaxation, or indexing requests made. No reliable basis to choose a correction without logs; no successful live recovery verified.

## Recovery runbook
1. Privately correlate the fresh test window with Cloudflare edge/origin response codes, request IDs, connection errors, and hosting access/error logs. Check CPU, RAM, worker/entry-process saturation, I/O, PHP-FPM fatal/timeout logs, database connection failures and OOM records.
2. Verify origin availability, origin TLS/HTTP protocol compatibility, firewall allowlisting and PHP/cache behavior. Confirm current backups and rollback plan before any scoped change. Do not expose the origin or disable security protections as an unverified workaround.
3. Implement only the correction supported by evidence; retest public homepage, both commercial URLs, robots and submitted sitemap with low-volume checks. Verify normal desktop/mobile rendering, forms and analytics functionality without creating a fake lead.
4. Repeat Google live URL inspections. Request indexing only for eligible commercial URLs after successful fetch. Monitor crawl stats, 5xx trend, index status and legitimate organic clicks/qualified enquiries; do not attribute changes prematurely.

References: [Google HTTP status guidance](https://developers.google.com/crawling/docs/troubleshooting/http-status-codes) · [Cloudflare 520 troubleshooting](https://developers.cloudflare.com/support/troubleshooting/http-status-codes/cloudflare-5xx-errors/error-520/) · [Phase 213](organic-traffic-growth-phase-213-2026-12-28.md).

Status: diagnosis verified, production recovery blocked on administrative access and origin logs. No traffic uplift claimed. Public evidence excludes account information, private analytics, IP addresses, raw request IDs and logs.
