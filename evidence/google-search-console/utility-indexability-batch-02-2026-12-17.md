# Utility URL index status — completion of candidate review, 17 December 2026

Seven additional historical Google Search Console URL reports were individually inspected. These are indexed-report observations, not live tests, new indexing results following implementation, or current HTTP response checks.

| URL path | Google index status | Recorded crawl | Fetch / crawl / index eligibility (historical) | Canonical |
|---|---|---|---|---|
| /developer-dashboard/ | Indexed | Oct 30, 2026, 2:32:56 AM | Successful / Yes / Yes | Self, Google selected inspected URL |
| /login/ | Unknown to Google, not indexed | N/A | N/A | N/A |
| /register/ | Crawled - currently not indexed | Oct 16, 2026, 12:02:15 PM | Successful / Yes / Yes | Self, Google selected inspected URL |
| /my-account/ | Unknown to Google, not indexed | N/A | N/A | N/A |
| /my-account-2/ | Unknown to Google, not indexed | N/A | N/A | N/A |
| /logout/ | Unknown to Google, not indexed | N/A | N/A | N/A |
| /project-registration/ | Crawled - currently not indexed | Nov 6, 2026, 10:08:08 AM | Successful / Yes / Yes | Self, Google selected inspected URL |

All URLs are on https://dubaipropertydevelopment.com/. Developer dashboard historical crawled HTML title: Developer Dashboard - Dubai Property Development; description invites developers to list off-plan units and reach professional agents and brokers. Historical robots: index, follow, with standard snippet-preview directives. One valid breadcrumb. Treat as a potential commercial landing page; do not blanket-noindex it without signed-out content/traffic review. The register report showed temporary sitemap processing error; other six reported no referring sitemap detected. All seven paths appeared in the earlier website sitemap inventory; historical Google discovery reports do not establish current XML presence or absence.

## Consolidated 10-candidate review
- Password-reset: prior live Google test confirms noindex, actual index removal pending.
- User-dashboard: previously reported redirect and not indexed; preserve authentication flow and confirm current XML and destination.
- Developer-dashboard and agent-login: indexed historically; review commercial purpose before changing.
- Login, logout, my-account, my-account-2: unknown to Google; verify current page-level robots and XML before making changes. Do not delete, redirect, or disable account routes without checking functionality. Logout was inspected only in Search Console, not invoked.
- Register and project-registration: crawled-not-indexed; determine whether pure form utilities or valuable commercial lead-generation content before deciding noindex vs content optimization.

## Next action
Verify signed-out page function and current XML membership; apply page-level noindex only where appropriate, then independently live-test corrections. Prioritize commercial content recovery; register and project-registration historical report checks are not counted as newly live-tested URLs. Priority recovery live-test counter remains 11/79, 68 remaining.

No production configuration changes, recrawl requests, new screenshots, or claims of new indexing/ranking outcomes. This is evidence transcribed from actual observed Search Console status. No account identifiers included.
