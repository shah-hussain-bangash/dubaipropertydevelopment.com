# Utility URL indexability review — 17 December 2026

Inspect current Google index reports (not fresh live tests). These two URLs were in the earlier captured XML sitemap inventory and are not counted as new priority excluded-URL live inspections.

| URL | Google index status | Last recorded crawl | Historical robots | Historical canonical |
|---|---|---|---|---|
| https://dubaipropertydevelopment.com/agent-login/ | Indexed | Dec 11, 2026, 12:03:25 AM | index, follow | Self |
| https://dubaipropertydevelopment.com/password-reset/ | Indexed | Oct 3, 2026, 11:13:05 AM | index, follow | Self |

Both historical fetches were successful, crawling/indexing allowed and one valid breadcrumb detected. Google reported no referring sitemaps but identified page-sitemap.xml as a referring page. Historical HTML title for agent login is "Agent-Login Dubai – Best Secure Property Portal 2026"; description promotes listings, agent tools and support. Preserve pending a current public intent review because it may provide a meaningful agent acquisition landing page. Historical password-reset title is "Password Reset - Dubai Property Development"; no description observed. This is a strong candidate for exclusion from search and XML if verified to be a purely functional reset route.

Public page navigation timed out twice for agent-login and once for password-reset. Do not infer HTTP error, downtime or actual form behavior from browser timeouts. Current signed-out content, current robots, functional controls and sitemap status remain unverified. No production change, removal, redirect, login submission or recrawl request performed.

Next step: verify current password-reset and signed-out form, apply noindex via page-level SEO controls only if strictly utility, exclude it from XML without blocking crawling, preserve route and form, and confirm live HTML and XML afterward. Monitor Google recrawl and ultimate index exclusion; do not request blanket removal. Review remaining utility candidates individually.

This is transcribed actual Search Console evidence. Credentials, profile and inspection IDs intentionally omitted.
