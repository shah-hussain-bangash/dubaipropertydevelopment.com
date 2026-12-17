# Initial SEO audit — 2026-12-17
Scope: live homepage DOM and authenticated Google Search Console URL-prefix property (read-only). Partial baseline; site-wide crawl, admin access, HTTP response checks, mobile and lab tests are outstanding. No production changes.

## Search Console (16 Sep–15 Dec 2026, web search)
538 clicks; 130,005 impressions; 0.4% CTR; average position 35.7.
Index report last updated 14 Dec: 205 indexed, 420 excluded, 625 known. Exclusion counts in displayed rows: 190 crawled not indexed, 102 alternate canonical, 47 redirect, 32 noindex, 14 redirect error, 8 404, 1 other 4xx, 2 server error (validation passed), 0 soft 404 and 0 robots blocked. The positive counts shown sum to 396; remaining 24 not classified in this capture. Do not assume they are errors.
Sitemap index /sitemap_index.xml: Success; 289 discovered pages; last read 16 Dec; submitted 1 Sep 2026. CWV field report: no data for either device. Breadcrumbs 20 valid, 0 invalid. HTTPS report 23 HTTPS, 0 non-HTTPS.

## Homepage
WordPress generator metadata and wp-content assets establish the platform; Elementor and admin access not verified. Self-referencing canonical; title repeats site name; terse description (“Begin development project with our support”) lacks Dubai-specific service intent. Hero leads with generic Dubai living messaging rather than development services. 18 images, none missing alt attribute (quality and empty alt still to check). Organization and Place JSON-LD exist; legalName field needs verification against official company records before correction. Home links to development services, investment, agency, projects, insights and developer directory pages.

## Priorities
1. Inspect URL-level examples for 14 redirect errors, 8 404s and other 4xx; distinguish valid exclusions.
2. Confirm WordPress access; inventory sitemap and all canonical pages before changing.
3. Review 190 crawled-not-indexed URLs against search intent, uniqueness and content quality.
4. Improve title, description, headings and entity/schema consistency; retain branding, URLs and functionality.
5. Run mobile/desktop PageSpeed and full crawl; verify all claims and forms.
## Scoring methodology
Use a fixed checklist per category: 100 × passed applicable checks / tested applicable checks, with untested checks reported separately. Do not equate indexing ratio, rankings or traffic with readiness. No aggregate readiness score yet: insufficient coverage. Targets in README are aspirations, not results.
