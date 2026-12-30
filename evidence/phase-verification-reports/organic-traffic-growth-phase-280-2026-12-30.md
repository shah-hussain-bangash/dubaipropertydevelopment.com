# Phase 280 — Hypothetical investment scenario disclosure

**Date:** 30 December 2026 (Dubai)  
**Page:** https://dubaipropertydevelopment.com/top-20-developers/  
**Status:** Production verified.

![Scenario disclosure and verification](../portfolio/phase-280-investment-disclosure.svg)

## Scope and reason
Phase 279 fixed two separate promotional cards but the dynamic two-mode calculator retained “Projected ROI,” “Projected profit,” and “Projected total” labels. Both calculator modes have preselected, fixed hypothetical assumptions. No independent investment forecast, due diligence, fees, taxes or actual project return validated. This is a content-credibility correction, not evidence of ranking or click improvement.

## Implementation
A separate page-scoped PHP footer action targets only the existing calculator and clarifies exact text labels, with a bounded discovery observer and a scoped rerender observer. No financial calculation or numerical input was changed. The two investment modes, original numbers, links and profile directory remain. [Exact implementation and rollback](../implementation/phase-280-top20-scenario-disclosure.php).

| Before | After |
|---|---|
| Explore the potential | Hypothetical examples — not forecasts |
| Projected ROI | Assumed return |
| Projected profit | Illustrative gain |
| Projected total | Illustrative total |
| Illustration only. Returns are not guaranteed. | Fixed hypothetical assumptions, not expected returns. Simple arithmetic excludes costs and fees; actual returns may be lower or negative and capital may be lost. |

## Production and crawl verification
- Default pooled scenario, switch to partnership, switch back: new wording persisted; original arithmetic and link retained.
- 20 profile markers, 20 official links, visible enquiry form and self-canonical preserved.
- Destination https://dubaipropertydevelopment.com/investment/ rendered with one visible form. No lead submission performed.
- Google stored index: indexed. Fresh live smartphone inspection 11:43 AM Dubai: successful fetch, crawling and indexing allowed.
- Exact Google-tested rendered labels not independently inspected. No new indexing request.
- The new wording is browser-rendered; no claim of improved server HTML or guaranteed Google rendering. Source-level calculator template replacement remains preferable if accessible.
- No verified traffic/ranking or conversion uplift. Hosting performance remains outstanding.
