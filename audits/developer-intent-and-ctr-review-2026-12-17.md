# Developer landing-page intent and CTR review — 17 December 2026

## Evidence and scope
All original 14 redirect-error examples passed individual Google live tests; index inclusion remains unconfirmed. See [live inspection evidence](../evidence/google-search-console/live-url-inspections-2026-12-17.md). Below is an editorial audit and implementation proposal, not production changes.

Public page observations:
- https://dubaipropertydevelopment.com/real-estate-developers-in-dubai/ — public search retrieval crawled today: title refers to Top 20 real estate developers, while main heading and body are a general Dubai property journal / article catalog. Search intent mismatch; verify the live rendered route and title before editing.
- https://dubaipropertydevelopment.com/top-10-developers-in-dubai/ — retrieval from July 2026 contains repetitive top-10 terms, older year wording and sends readers elsewhere for the list. Fresh live test establishes accessibility and self-declared canonical; content retrieval is older, so verify rendered copy before rewrite.
- https://dubaipropertydevelopment.com/top-property-developers-in-dubai/ — earlier public retrieval exposed plugin warnings; recent live Googlebot fetch passed. Verify the current visible page before making any changes; do not infer an active cache fault from the old retrieval.

## Baseline GSC query opportunities
Source: [keyword observations](../keywords/keyword-research.csv), 16 September–15 December 2026. CTR calculated from clicks/impressions; these are historical query totals, not per-page allocations.

| Query | Clicks | Impressions | CTR | Proposed intent |
|---|---:|---:|---:|---|
| dubai property developers | 2 | 1,311 | 0.15% | Developer directory / compare developer attributes |
| property development dubai | 2 | 726 | 0.28% | Development services and project process |
| dubai property development | 5 | 599 | 0.83% | Brand/platform homepage or development services, depending on page-level query results |
| top 20 developers in uae | 6 | 601 | 1.00% | UAE-wide researched comparison, only if actual geographic coverage supports it |
| top 50 real estate developers in dubai | 52 | 439 | 11.85% | Protect stronger existing intent; verify landing-page allocation before edits |

## Proposed editorial action (not implemented)
- Directory: suggested title “Real Estate Developers in Dubai | Developer Directory & Comparison”; H1 “Real estate developers in Dubai”; direct opening describing comparison by location, project status, public delivery evidence and developer registration. Restore a substantive developer directory if the URL is intended to host one, rather than showing only the journal.
- Top 10 comparison: suggested title “10 Dubai Property Developers to Compare | Buyer Guide”; present a transparent comparison methodology, date checked, non-promotional selection criteria, factual project examples and links to official developer and regulator resources. Avoid unsupported ranking or guarantees. Include a direct answer and explain difference between off-plan and ready project diligence.
- Broader top-property-developers page: decide whether to retain as differentiated buyer due diligence guide or consolidate only after comparing query-by-page GSC performance, content similarity, backlinks, live HTTP response and rendered canonical.
- Add contextual links linking comparison guides to the directory and development services. Use one primary query intent per page rather than identical titles/H1s. Verify FAQ visibility and valid structured data, avoid promising rich result inclusion.
- AEO/GEO: readable direct answers, comparison tables with sources and review date, factual evidence and clear author/editor identification. Use authoritative references; avoid unsupported expected returns.

No title, canonical, sitemap, or content changes made in this checkpoint. Fresh per-page search queries, live rendered metadata and edit-access confirmation are outstanding. Do not judge success from simulated metrics; verify later via actual impressions, CTR and query positions.
