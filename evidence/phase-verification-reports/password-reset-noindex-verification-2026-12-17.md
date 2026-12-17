# Password-reset utility indexability correction — 17 December 2026

## Scope and evidence

URL: https://dubaipropertydevelopment.com/password-reset/

Historical Google Search Console URL inspection showed the page indexed, last crawl 3 October 2026. This historical report is not a post-change test.

| Field | Before | After |
|---|---|---|
| Robots meta | `index, follow, max-snippet:-1, max-video-preview:-1, max-image-preview:large` | `follow, noindex` |
| URL | /password-reset/ | Unchanged |
| Title | Password Reset - Dubai Property Development | Unchanged |
| Canonical | Self-referencing | No canonical tag observed after noindex |
| Page content | Existing password-reset shortcode | Unchanged |
| Redirect | No page-level redirect enabled | No change |

Rank Math Advanced page-level robots setting was changed from Index to No Index. Nofollow and redirect were left disabled. WordPress displayed the successful Page updated message. The normal page URL was opened again and its rendered document robots meta showed `follow, noindex`. This is browser DOM evidence from an authenticated browser session, not an independent Googlebot test.

## Sitemap check after save

The sitemap index listed three child sitemaps. Exact URL matching against their displayed links yielded:

| Child sitemap | Listed URLs | Password-reset matches |
|---|---:|---:|
| /page-sitemap1.xml | 200 | 0 |
| /page-sitemap2.xml | 85 | 0 |
| /property-sitemap.xml | 5 | 0 |
| Total | 290 | 0 |

The earlier 292-entry inventory remains a historical baseline. No attribution of the entire two-entry difference to this single change is made; a full inventory diff was not performed.

## Limitations and follow-up

- The immediate post-change Google test was initially unavailable; a later live test at 5:12:04 PM Dubai confirmed successful fetch, crawling allowed, and indexing disallowed specifically due to noindex in the robots meta tag. Actual index removal is not established. [Google follow-up](../google-search-console/utility-indexability-followup-2026-12-17.md).
- The page already displayed its unrendered password-reset shortcode before the SEO change, and this remained unchanged. No reset email or end-to-end authentication test was performed. This is a separate functional issue requiring investigation.
- No access/security settings, shortcode content, or global robots settings were modified.
- Agent-login was not changed pending review of its landing-page purpose.
- This utility URL was historically indexed, not part of the 79 unindexed URL recovery cohort. Progress remains 11/79 tested, 68 remaining.
- Evidence format: direct observation transcription, supplemented by the later Google live-test transcription; no new screenshot. No new rankings, CTR or SEO readiness scores are claimed.
