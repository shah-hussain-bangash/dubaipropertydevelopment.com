# Utility indexability follow-up — 17 December 2026

## Password reset: post-change Google live verification
URL: https://dubaipropertydevelopment.com/password-reset/

Google Inspection Tool smartphone test, 17 December 2026, 5:12:04 PM Dubai.

| Field | Actual result |
|---|---|
| URL availability | URL is not available to Google |
| Page availability | Page cannot be indexed: Excluded by 'noindex' tag |
| Crawl allowed | Yes |
| Page fetch | Successful |
| Indexing allowed | No: 'noindex' detected in 'robots' meta tag |
| User-declared canonical | None |
| Request indexing | Disabled |

The preceding historical index inspection still reported indexed (October 3 last crawl). Current Google live eligibility is intentionally negative; actual removal from the historical index requires Google recrawl and reprocessing. No new removal or indexing request was submitted.

## Dashboard review
URL: https://dubaipropertydevelopment.com/user-dashboard/

Google historical URL inspection: URL is not on Google; Page with redirect. Last crawl December 14, 2026, 5:06:47 AM; Googlebot smartphone. Crawling allowed, successful fetch, indexing allowed, homepage user-declared and Google-selected canonical. Google lists sitemap.xml and sitemap_index.xml as referring sitemaps, and homepage and /agent/ as referring pages. This is not a fresh redirect-chain or authentication test. Preserve existing route and authentication behavior. Verify current sitemap inclusion and signed-out destination before deciding on targeted sitemap cleanup.

## Candidates from historical sitemap inventory

| URL | Status and proposed disposition |
|---|---|
| /password-reset/ | Noindex confirmed by Google live; absent from all current child sitemaps at prior check |
| /user-dashboard/ | Historical not indexed, redirect; confirm current route/sitemap before change |
| /developer-dashboard/ | Inspection initiated; result unavailable due to browser permission check |
| /agent-login/ | Previously indexed; preserve commercial intent pending review |
| /register/ | Pending inspection |
| /login/ | Pending inspection |
| /logout/ | Pending inspection; avoid invoking logout on authenticated session |
| /my-account/ | Pending inspection |
| /my-account-2/ | Pending inspection |
| /project-registration/ | Pending intent review; may be commercial lead generation |

No production changes in this follow-up, no new screenshot, no access or authentication changes. Evidence is a transcription of actual Google reports and the previously captured sitemap inventory. The utility review is distinct from the 79 historical crawled-not-indexed priority URLs; remains 11 tested, 68 pending.
