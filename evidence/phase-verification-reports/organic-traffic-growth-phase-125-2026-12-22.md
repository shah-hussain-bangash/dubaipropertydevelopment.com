# Phase 125 — Commercial off-plan projects indexing recovery
**Verified 22 December 2026 (Dubai)**

## Coverage and selection
- Rechecked authenticated Google Search Console Page indexing dated 18 December 2026 using All known pages and submitted /sitemap_index.xml cohort. Most submitted URLs are indexed; remaining excluded URLs are primarily crawled-but-not-indexed, then discovered-but-not-indexed and a small redirect group. Counts unchanged from Phase 121; no new inclusion claimed. Private account-derived numerical figures withheld.
- Reviewed 50 example excluded URLs. Existing community area comparison guide had substantial prior improvements and was preserved. Chose https://dubaipropertydevelopment.com/dubai-off-plan-property-projects/ as a distinct project-shortlisting intent, separate from the buying-process guide.
- URL-specific inspection confirmed not on Google, Crawled - currently not indexed, last successful smartphone crawl on 17 October, crawl and indexing allowed, self canonical selected by Google, sitemaps shown and no referring page detected. This does not establish why Google excluded the page.

## Production change
- Found two repetitive versions of the opening discussion in each of the desktop and original mobile articles. Replaced the two pairs of text-editor widgets (6053f26/61c9f3c and 49637c2/333df62) with distinct project-shortlisting/payment schedule guidance and project evidence-sheet/risk comparison guidance respectively.
- Removed the old repeated capital-appreciation and lower-price opening claims in all four widgets. Three contextual internal destinations now appear in each responsive article: property listings, off-plan versus ready comparison, and developer risk checklist.
- Verified public DOM on a fresh load: all four exact widget IDs have their intended passages and hrefs; old opening phrase occurs zero times. Existing title, description, canonical, index/follow and article layout preserved. Two target URLs loaded with matching self canonicals. Developer-risk destination is a known submitted URL with existing site links, but two direct navigation attempts timed out; its new href was verified in both public and Google-tested source, not its destination availability.
- Subsequent sections and existing promotional metadata retain legacy keyword-heavy or unsupported language, including tax/return claims. They were not modified in this scoped change and should receive a separate review. This is not a comprehensive content rewrite or audit.

## Google verification and recrawl
- Live URL inspection at 12:47 PM Dubai: "URL is available to Google", "Page can be indexed", one valid breadcrumb.
- Searched tested page HTML for both precise new passages. Google source displayed both revised paragraphs, including property-listings link and developer-risk href; fresh public DOM confirmed all three hrefs in both responsive variants. The tested HTML head showed preserved title, description, canonical and index/follow.
- Submitted one request after successful live test. Google confirmed "Indexing requested" and URL added to priority crawl queue.
- Actual index inclusion and traffic/conversion gains remain pending; do not repeatedly submit the same URL merely to accelerate the queue.

[Implementation and rollback](../../implementation/phase-125-off-plan-projects-2026-12-22.json).
