# Phase 20 — Utility sitemap hygiene | 18 December 2026 (Dubai)

## Evidence and decision

Public page sitemap 2 contained /login/, /my-account/, /my-account-2/ and /payment-plan/. Two individual Google URL inspections were completed:

| URL | Recorded Google index | Live test (Dubai) | Fetch / crawl / indexing allowed | User-declared canonical |
|---|---|---|---|---|
| /login/ | Unknown to Google; no referring sitemap reported | 4:29:11 PM | Successful / yes / yes | Self |
| /my-account/ | Unknown to Google; no referring sitemap reported | 4:31:09 PM | Successful / yes / yes | Self |

Each live test detected one valid breadcrumb. Live eligibility is not actual indexing; no recrawl/indexing request made.

WordPress page 4236 had exact View URL /my-account/ and editor content `[woocommerce_my_account]`. This confirms its utility purpose. Excluded only that page from Rank Math sitemap settings. Previous exclusion 46197 preserved; new value 46197,4236; Save Changes disabled after save. No account functionality, page content, redirects, or robots settings changed.

## Public verification
[Page sitemap 2](https://dubaipropertydevelopment.com/page-sitemap2.xml): exact XML page locations 82 before → 81 after. /my-account/ absent; /my-account-2/ and /payment-plan/ remain. Other sitemap files were not re-counted this phase, so an expected site-wide total of 285 assumes prior counts unchanged. Actual traffic and indexing impact are not measured.

![Phase 20 verified utility cleanup](../sitemap-utility-cleanup-phase-20-2026-12-18.svg)

## Pending
/login/ public navigation timed out twice; WordPress title search returned only separate /agent-login/ (not modified). Do not exclude an unconfirmed ID. Inspect /my-account-2/ individually. Retain payment-plan pending intent/performance analysis. Continue 63 outstanding content URL inspections, CTR growth and Core Web Vitals.