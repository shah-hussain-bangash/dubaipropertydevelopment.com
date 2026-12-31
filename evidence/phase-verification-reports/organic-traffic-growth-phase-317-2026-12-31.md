# Phase 317 — Developer-specific directory enquiry implementation

**Date:** 31 December 2026 · **Status:** Active and verified on production

[Complete list of developers in Dubai](https://dubaipropertydevelopment.com/complete-list-of-developers-in-dubai/)

## Implementation
A separate reversible, page-specific WordPress footer snippet changes only exact generic fallback anchors within the directory card container. The displayed company name is URL-encoded into the existing developer enquiry parameter, including names with ampersands and parentheses. MutationObserver updates regenerated cards after search, pagination and alphabet filtering. No original directory source or official-site link is replaced. [Implementation PHP](../implementation/phase-317-developer-enquiry-prefill.php)

## Public production verification
| Test | Result |
|---|---|
| A–Z company-name entries | 2,023 retained |
| Default 12 cards | 12/12 correct company parameters |
| Second page 12 cards | 12/12 correct |
| Emaar query | 7/7 correct |
| Z alphabet filter | 12/12 visible cards correct, 24 total results |
| Reset | 12/12 first page links, 2,023 overall entries |
| Actual Emaar enquiry click | Exact company name prefilled |
| Ampersand in company name | Correctly prefills when observed URL is opened directly |
| Forms and canonical | 3 forms and canonical retained |
| Page isolation | Snippet absent on Top 20 and enquiry destination |
| External DLD references | 5 still present |

No enquiry submitted. Rollback: deactivate the dedicated Phase 317 snippet, then verify generic links return and directory filters still operate.

![Enquiry prefill evidence](../portfolio/phase-317-developer-enquiry-prefill.svg)

[Structured public evidence](../implementation/phase-317-developer-enquiry-prefill.json)

## Limitations
- One automated first-card click navigated to adjacent agency directory; exact generated URL opened directly and prefills correctly. No confirmed cause; further visual interaction testing warranted.
- Official-site links are excluded by exact selector; no complete enumeration of every directory entry or official developer link was performed.
- No form submitted, no lead or organic traffic increase verified.
- Private Search Console data excluded from public evidence.
