# Phase 253 — Contractor directory ranking recovery and rendering discrepancy

**Date:** 29 December 2026, Dubai (UTC+4)  
**URL:** https://dubaipropertydevelopment.com/list-of-contractor/  
**Status:** Search diagnosis and source comparison verified; production correction pending.

## Matched Google Search Console Web search weeks

Exact page filter, 9–15 December versus 16–22 December 2026.

| Metric | Earlier | Later | Change |
|---|---:|---:|---:|
| Impressions | 969 | 443 | −526 (−54.3%) |
| Clicks | 4 | 1 | −3 (−75%) |
| Calculated CTR | 0.413% | 0.226% | −0.187 percentage points |
| Average position | 25.6 | 40.2 | 14.6 positions worse |

Exact page and query "contracting companies in dubai": 39 → 36 impressions, zero clicks both weeks, average position 31.2 → 45.0. Additional query impressions: construction companies in dubai 44 → 25; building contractors in dubai 19 → 10; construction company in dubai 23 → 9; construction contractor 26 → 26; list of construction companies in dubai 11 → 9. Ranking recovery, not a near-page-one title-only test, is the immediate priority. Small click counts and search variation limit inference.

## Live and stored Google inspection

Fresh smartphone live test at approximately 3:01 PM Dubai: URL available to Google and can be indexed; one valid breadcrumb. Stored inspection: indexed, successful last crawl 23 December at 10:24:31 AM, crawl and indexing allowed, self canonical selected; URL-specific temporary sitemap processing warning. No evidence here of a sitewide sitemap failure. Live tested HTML metadata was checked; exact guide text in Google's tested body could not be conclusively verified. No new indexing request was made.

Live title: Find Contractors In Dubai | Construction Companies. Description: Explore Dubai contractor listings for building, civil and MEP work. Review company websites and verify relevant registrations before hiring. Self canonical and index/follow confirmed. Public H1 List Of Contractor; 43 listings observed.

## Verified implementation gap

- WordPress standard code editor and the two responsive Elementor text-editor widgets (da5bd13 and 37d918f) contain the improved practical contractor guidance. Both match the saved answer-first content.
- The public directory instead renders a separate section with class `dgGuide`, heading "List of Contractor in Dubai" and two older promotional paragraphs. The old public copy makes broad government-recognition, regulatory adherence and certification assertions that are not established for every listing.
- The active DPD Directory & Guide Navigation plugin (1.0.3) describes responsive directory cards sourced from existing Elementor content; the frontend loads its book.js asset and directory layout. The exact PHP rendering source and cache pathway could not be verified in the installed-plugin interface. A hardcoded, generated or cached copy remains possible; the plugin's presence alone does not establish its root cause.
- The improved stored content asks how to verify contractors, links to Dubai Municipality contractor information and licensing standards, distinguishes a developer from a contractor, offers tender due-diligence guidance, and links to the developer directory and property development services. It warns that historical listings are not endorsements or proof of current registration. No independent verification of every listed company was performed.

## Next production implementation and acceptance criteria

1. Back up and inspect the active directory plugin's exact contractor guide renderer and any generated/cache input using authorized read access. Identify the storage/rendering mechanism before modifying it.
2. Correct only the contractor guide to use the already saved approved content. Preserve the 43 listing records, directory behavior, current metadata, canonical, robots and responsive layout. Avoid global output-buffer substitutions, security changes or speculative plugin deactivation.
3. Test the change on staging if available, retain the exact original source for rollback, deploy through the authorized workflow, then perform a targeted page-cache refresh only if needed.
4. Verify fresh frontend rendering and both desktop/mobile text and contextual links; recheck listing controls, metadata and Google live inspection. Confirm exact revised answer text in tested HTML before requesting indexing.
5. Measure matched 7/28-day exact-page and exact-query ranking, impressions, clicks and CTR; separately measure genuine qualified enquiries and attributable conversions.

## Evidence boundary

No new production change, deployment, cache purge, enquiry or artificial traffic in Phase 253. No traffic, AI citation, ranking or lead uplift is established. The verified finding is the discrepancy between saved guidance and public rendering, plus fresh Google fetch accessibility. Metrics are sanitized page/query aggregates; no private visitor or account information included.
