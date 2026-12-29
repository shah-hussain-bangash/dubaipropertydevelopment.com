# Phase 240 — Developer directory intent differentiation
Date: 29 December 2026 (Dubai).
Scope: public directory content, internal links, two current page sitemaps and Search Console URL Inspection.

## Verified routing and content
| Requested URL (relative to https://dubaipropertydevelopment.com/) | Final browser URL | Declared canonical |
|---|---|---|
| /top-50-property-developers-in-dubai/ | same | same |
| /top-20-developers/ | same | same |
| /list-of-next-top-20-developers-in-dubai/ | /top-20-developers/ | /top-20-developers/ |

Legacy navigation resolved to Top 20; exact redirect HTTP status and chain were not verified.
All 20 profile headings in Top 20 match profile headings in Top 50; 20/20 intersection. Shared profile text was also observed in samples, not a full text duplication percentage.
Top 50 has 50 profiles, broader investment guide, link to shortlist and A–Z. Top 20 has 20 profiles, editorial disclosure (includes Zenith Developer, not an independent ranking), buyer comparison guidance, and links to Top 50 and A–Z. Both clarify Dubai focus, no nationwide ranking. No links to legacy Next Top 20 detected in the two active pages' anchor DOM. Both active URLs in page-sitemap1.xml; legacy URL absent in page-sitemap1.xml and page-sitemap2.xml. No sitewide internal link crawl was performed.

## Indexed versus live Google evidence (legacy URL)
Stored: URL is on Google; last crawl 13 Dec 2026 3:43:55 AM as displayed; Googlebot smartphone, crawl permitted, successful fetch, indexing allowed. Stored declared canonical legacy URL and Google-selected inspected URL. Temporary sitemap processing warning; referring legacy page-sitemap.xml.
Fresh live test: 29 Dec 2026 10:18:51 AM as displayed; URL available to Google, page can be indexed, smartphone inspection tool; fetch successful; crawl/indexing allowed; user-declared canonical /top-20-developers/; one valid breadcrumbs item. Live test does not establish selected canonical; no updated indexed record verified.
Phase 239 exact query mapping remains baseline: broader Top 50 surfaced for 70 impressions on top 20 developers in Dubai and 93 on top 20 developers in UAE vs 12 and 6 for dedicated Top 20. Dates: 30 Nov–27 Dec 2026. Search intent overlap does not prove causation.

## Decisions
No production edits made. Existing redirect destination, current sitemap membership and contextual link differentiation verified; avoid recreating the legacy directory, changing canonicals, or requesting indexing of the redirected URL. Destination itself was verified indexed and live-accessible in Phase 239. Preserve differentiated shortlisting and comparison function; monitor Google legacy consolidation and exact query clicks. If sustained overlap and evidence justify it, test unique shortlist-specific decision content rather than another duplicate profile directory. Investigate other high-impression pages in the next phase. No traffic uplift claimed. Public URLs and sanitized aggregated metrics only.
