# Phase 172 — Deferred third-party chatbot loading and verified mobile performance improvement

**Verified:** 23 December 2026 (Dubai)  
**Scope:** Production homepage, existing WPCode body embed, Google PageSpeed Insights mobile lab audit.  
**Website:** https://dubaipropertydevelopment.com/

## Baseline dependency diagnosis

Phase 171 mobile Lighthouse identified 787 KiB estimated unused JavaScript: Landbot 521.0 KiB (811.1 KiB audited resources), Google tag scripts 152.5 KiB, and Houzez theme scripts 113.7 KiB. Render-blocking estimate 1,460 ms. The public audit identified WordPress/Elementor scripts and styles, jQuery, Google Fonts, popup scripts and theme CSS. Logged-in DOM also includes admin-only resources; these were not treated as public performance targets.

Landbot was loaded eagerly through an isolated existing global body-code embed. Its runtime was the largest initial unused-JS opportunity. Directly removing GA4/Google tags or unconditionally deferring Elementor, forms, jQuery or theme scripts would risk conversion or UI regressions. WordPress dependency-aware strategies should be used for subsequent targeted first-party work.

## Reversible production change and verification

- Replaced only the existing Landbot body embed with a bounded loader retaining the same vendor SDK and existing chatbot configuration.
- On the homepage, load on first pointer, keyboard, touch or scroll interaction, or eight seconds after window load, whichever occurs first. Guard against duplicated initialization. On other paths, start module loading immediately and initialize after window load. No plugin deactivation, cache or hosting settings changes.
- WPCode reported saved. Confirmed new loader in production DOM; existing single module and chatbot iframe subsequently present on homepage and a commercial developer guide. Homepage primary links, heading, hero image, Elementor enquiry form, Google tag and lead-success listener remained present.
- The chat launcher can appear later on homepage than before. No new synthetic enquiry or end-to-end lead submission was performed; preserved markup/listener is not proof of new event delivery. No GA4 configuration changes. No claim of field-wide chat interaction testing.

## Fresh Google PageSpeed Insights mobile audit

https://pagespeed.web.dev/analysis/https-dubaipropertydevelopment-com/7zmdfdtsb5s7khguyrkhty?form_factor=mobile

| Metric | Phase 171 | Phase 172 |
|---|---:|---:|
| Performance | 58 | 65 |
| LCP | 9.491 s | 7.308 s |
| FCP | 2.579 s | 2.576 s |
| TBT | 267 ms | 173 ms |
| CLS | 0.000 | 0.020 |
| Estimated unused JS | 787 KiB | 266 KiB |
| Render-blocking estimate | 1,460 ms | 1,420 ms |

Fresh audit no longer listed Landbot among unused-JS rows; remaining Google tags 152.5 KiB and first-party Houzez scripts 113.7 KiB. The observed unused-JS estimate decreased 66.2%, LCP 23.0%, and TBT 35.2%. Deferred chat still downloads when triggered; these are initial-audit savings, not permanent total-download elimination.

LCP remains poor. CLS rose slightly but stayed below the good threshold. Fresh Lighthouse LCP breakdown reported 1,390 ms TTFB, 150 ms resource load delay, 60 ms resource load duration and 1,180 ms element render delay; trace timing and simulated LCP scoring use different timing models. Document request latency estimated savings 1,290 ms. Render-blocking estimate remains significant. Insufficient CrUX data shown; no sustained real-user CWV, SEO ranking, organic traffic or lead uplift claimed.

## Next work

- Further compress the verified hero image and logo without sacrificing visual quality.
- Audit specific unused CSS/JS dependencies on a reversible, page-by-page basis; preserve Elementor, theme UI, enquiry handling, and GA4 tags.
- Investigate origin response/cache constraints before considering cache migration.
- Monitor chatbot usability and lead event receipt; synthetic submission only with specific authorization if needed.

## Sanitization

Public-facing technical evidence only, excluding internal account/stream identifiers, chatbot configuration identifiers, original embed code, access details, analytics exports, visitor records and private screenshots.
