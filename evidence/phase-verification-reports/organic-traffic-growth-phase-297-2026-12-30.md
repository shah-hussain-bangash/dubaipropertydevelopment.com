# Phase 297 — Crawl reliability and commercial page recovery

**Date:** 30 December 2026, Dubai UTC+4

## Search Console crawl evidence
90-day Crawl Stats report, last updated 28 December 2026: 10,582 total crawl requests; 382,225,698 bytes downloaded; average response 1,228 ms. HTTP 200: 95%; 301: 2%; other 4xx: 1%; 304: 1%; 5xx: less than 1% (rounded report categories). The 5xx drilldown reports 44 requests and average response 9,365 ms, about 7.6 times the overall average; 42 sample rows available. Google reports host problems last week, specifically high server connectivity failure rate; robots.txt fetch and DNS resolution have acceptable failure rates.

Examples dated 28 December include project development funding, joint-venture offers for plot owners, Top 20 developers, market forecast, an article and a media resource. These are historical crawl failures, not necessarily current outages. No precise origin error or root cause verified.

## Fresh URL inspection
https://dubaipropertydevelopment.com/project-development-funding/ — existing indexed status verified; new live test 30 December at 3:26 PM Dubai: URL available to Google, smartphone fetch successful, crawling and indexing permitted, one valid breadcrumb.

## WordPress health diagnostics
Current native page-cache test indicates a plugin detected and 77 ms median server response from three homepage checks; no client caching response headers detected. Earlier Phase 276 recorded 747 ms median; the current point sample is 670 ms lower (~89.7%), but timing samples are not controlled or proof of durable server improvement. REST API, loopback requests, scheduled events and HTTPS passed. WP health reports one critical maintenance issue and five recommended improvements, including opcode cache not enabled and persistent object cache recommended. Detailed security configuration is excluded from public evidence.

## Action and limitations
No production settings changed. No hosting or edge logs available in the connected tabs; origin resource exhaustion, edge-to-origin failures and exact underlying HTTP status remain unconfirmed. Preserve the working cache and collect hosting logs with timestamps, PHP worker/CPU/memory/I/O constraints, and edge error records. Confirm safe maintenance and caching changes with rollback before deployment. Recheck multiple affected URLs when access is available. No verified additional clicks, enquiries or backlinks.
