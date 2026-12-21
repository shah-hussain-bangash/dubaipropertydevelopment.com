# Phase 72 — Top 20 live rendering recovery

Date: 21 December 2026 (Dubai)

## Observed issue
The [Top 20 guide](https://dubaipropertydevelopment.com/top-20-developers/) and Elementor preview used the same widget identity but different introductory text. Invoked the NitroPack current-page purge; no success confirmation was observed and public text remained unchanged. Active snippets were reviewed; the underlying source/cache delivery discrepancy was not conclusively diagnosed.

## Published scoped workaround
Activated a new Code Snippets PHP rule named **DPD Phase 72 — Top 20 editorial disclosure**, restricted to that page, with exact replacement of either of the two observed intro HTML variants. It leaves all other HTML unchanged and adds an upfront statement that the featured shortlist includes Zenith Developer and is not an independent performance ranking. Original editor source was not changed during this phase. [Deployed rule](../../implementation/phase-72-top20-editorial-disclosure-2026-12-21.php).

## Actual verification
- Normal public URL delivered the revised text; title, H1, self-canonical and index/follow directives remained intact.
- Directory showed 20 developer profiles. Entering Emaar narrowed to one result; reset restored 20. Links to the broader guides preserved.
- Sampled the Top 50 normal public URL; title and H1 remained in place and no Top 20 disclosure was injected.
- Google reported Top 20 indexed; fresh live inspection passed, and Google-tested HTML contained the exact revised paragraph. Recrawl request accepted.
- Snippet active after verification.

## Rollback
Deactivate only **DPD Phase 72 — Top 20 editorial disclosure** in Code Snippets. If needed, invalidate only the affected page cache and verify the original public paragraph and directory controls. Do not deactivate unrelated snippets or purge the entire site.

## Limitations
This is a verified page-scoped workaround rather than a permanent fix of template/cache architecture. Google-tested HTML and normal authenticated browser checks do not replace independent signed-out or full mobile visual QA. Top 50 recovery, remaining exclusions, independent editorial links and GA4 enquiry verification remain pending. No new private analytics values or traffic uplift are claimed.
