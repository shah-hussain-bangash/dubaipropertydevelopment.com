# Phase 18 — XML sitemap and indexing coverage diagnosis (18 December 2026 Dubai)

## Google Search Console
URL-prefix property: https://dubaipropertydevelopment.com/
- Agency guide historical URL inspection remains crawled-currently-not-indexed; discovery shows temporary processing error and no referring page detected; last crawl Oct 30, 2026 2:32:04 AM. This historical report is not a new live test. Prior phase 16 live test passed and indexing request was accepted.
- Submitted /sitemap_index.xml: submitted Sep 1, last read Dec 16, Success; 289 discovered URLs, zero discovered videos. Detail: sitemap index processed successfully.

| Child sitemap | Google last read | Google status | Google discovered URLs | Live XML 18 Dec |
|---|---|---|---:|---:|
| /page-sitemap1.xml | Dec 17 | Success | 200 | 200 |
| /page-sitemap2.xml | Dec 13 | Success | 84 | 82 |
| /property-sitemap.xml | Dec 13 | Success | 5 | 5 |
| Total | | | 289 | 287 |

Live browser XML rendered raw because browser does not support stylesheet transformation; all loc entries counted, 287 unique HTTPS URLs within correct host. Target agency guide appears exactly once in first child sitemap. robots.txt: User-agent *; Disallow /wp-admin/; Allow /wp-admin/admin-ajax.php; sitemap https://dubaipropertydevelopment.com/sitemap_index.xml. The two-URL discrepancy between dated Google discovery and live file is not itself proof of an error; exact historical removals not reconciled here.

## Actual sitemap-filtered indexation (Google report last updated Dec 14)
- 184 indexed; 105 not indexed; total 289; 63.67% indexed, 36.33% not indexed.
- 79 crawled currently not indexed; 24 discovered currently not indexed; 2 page with redirect. These are submitted-sitemap counts, not all-known-pages totals.
- Both dated redirected examples remain present in current live XML: /user-dashboard/ (Google last crawl Dec 14), /property/ (last crawl June 20). Browser navigation attempts to property archive timed out, so current redirect destination and HTTP status were not verified; dashboard behavior not tested signed out. Do not remove or change redirects blindly. Check live destinations, page purpose and sitemap exclusion settings, then confirm redirect URLs removed only if they still redirect.
- Additional utility candidates present in live XML: /agent-login/, /register/, /login/, /custom-request/, /my-account/; no current indexability conclusion (login navigation timed out).
- No website settings, sitemap submissions, redirect rules or indexing requests changed in this audit. Keep successful sitemap submission, avoid needless resubmission. Prior content changes remain published.

## Next
Confirm current behavior of two sitemap redirect URLs and exclude only confirmed noncanonical/redirecting URLs; review utility pages individually. Continue 63 pending priority URL inspections and CTR improvements. Actual index inclusion and traffic gains unverified. Prior 76% readiness estimate unchanged. 196 headings, 110 contextual placements, 20 Google-tested unique URLs, 16/79 priority URLs inspected, 22 metadata URLs verified, 18 guides.
