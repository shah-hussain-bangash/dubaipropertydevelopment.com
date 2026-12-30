# Phase 282 — Local contractor query and accessibility discrepancy

**Date:** 30 December 2026 (Dubai)  
**URL:** https://dubaipropertydevelopment.com/list-of-contractor/  
**Status:** Diagnostic verification; proposed production change rolled back.

![Contractor query and access discrepancy](../portfolio/phase-282-contractor-click-recovery.svg)

## Search Console evidence
1–28 December 2026, Google Web search: exact query "contractor near me" recorded 272 impressions, zero clicks, average position 7.8. All recorded query page impressions were attributed to the contractor directory. This is average visibility, not a fixed rank or evidence of local commercial intent. Search geography remains to be verified.

## Accessibility findings
- Three direct browser navigation attempts timed out at the navigation command, leaving blank tabs. These were not confirmed HTTP 5xx responses.
- Homepage loaded and its resource accordion exposed the contractor link. Clicking that link initially timed out during DOM evaluation but eventually rendered the contractor directory.
- Rendered title: "Find Contractors In Dubai | Construction Companies"; existing description and self-canonical present. Generic H1 "List of Contractor" and existing strong local-search guide were present. 43 non-guide H2 elements recorded, one visible form.
- Google stored index: indexed. Fresh Google live smartphone test at 12:00 PM Dubai passed, crawl and indexing allowed. This test preceded the attempted copy edit.
- Hosting panel unavailable in inspected tabs. No PHP logs, cache-hit headers, network timing breakdown or confirmed root cause available.

## Attempted correction and rollback
Prepared a guarded, single exact hero-markup replacement using the existing page-specific output-buffer pattern. [Proposal code](../implementation/phase-282-contractor-hero-proposal.php). Activated briefly. Reload timed out and old copy remained observable; a subsequent diagnostic URL also timed out. Deactivated the new snippet and independently observed inactive/deactivated status. No verified new live heading; no final intended production change. Existing guide snippet not edited, metadata not changed. A fresh post-rollback canonical page response was not established.

## Next
Obtain host and edge request/error logs, compare normal browser and Google fetch of contractor URL, inspect cache-hit status and repeat ordinary canonical-page verification before activating any change. Review geographic/device segmentation for the exact query. No indexing request, no post-change click/lead uplift and no root cause claimed.
