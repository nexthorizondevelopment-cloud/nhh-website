# Rank Math SEO (switched from Yoast, Dec 10, 2026)

Matt chose Rank Math. Both plugins had been active, which duplicated descriptions, social tags and structured data.

## What was done on the live site (Dec 10, 2026)
- Rank Math settings backup taken first (Status & Tools → Import & Export → Settings Backup, 10:45 am).
- Rank Math switched to Advanced Mode.
- **Yoast import:** settings, post meta (2,093 items), term meta, author meta and redirects. Blocks, locations, news and video were not imported.
  - Rank Math's importer then deactivated Yoast automatically. Yoast is deactivated, not deleted.
- **Local SEO**, from Google Business Profile data:
  - business type GeneralContractor;
  - address 7680 Townsend Dr., Denver, NC 28037;
  - phone +1-704-966-0510;
  - hours Mon–Fri 08:00–18:00, Sat–Sun 08:00–17:00;
  - geo 35.458242,-80.9944821;
  - logo: Next-Horizon-Homes-Logo-512-X-512.png (id 11550), replacing a house photo;
  - one-line description;
  - About and Contact pages;
  - email left blank (site rule).
- **Titles & Meta:**
  - separator changed to "|";
  - the page default rich snippet "Article" turned off;
  - author and date archives disabled.
- **Modules:** Image SEO and 404 Monitor turned on.
- **Image alt text:** missing alt text is filled with "%title%" (the page title), not the filename.
- **Breadcrumbs:** Rank Math's are off. The theme's nhh/breadcrumbs block already outputs BreadcrumbList.
- **Sitemap:**
  - attachments and authors removed;
  - featured images and categories (journal topics) added;
  - My Project is not listed.

## Code (nhh-core 0.6.46)
`includes/rank-math.php`:
- copies Yoast-field writes to Rank Math fields, with a one-time backfill;
- adds project descriptions through `rank_math/frontend/description`;
- keeps the portal noindex;
- puts the business details (address, phone, areas served) into Rank Math's Organization entity.

`schema.php` no longer prints a second business block when Rank Math carries it.

## Checked after the changes
- **Six pages** (home, Denver, Sailview, the luxury custom homes landing page, a journal post, Neighborhoods): same titles as before, one description and one og:title each.
- **Home page structured data:** GeneralContractor with address, phone, hours, geo and logo.
  - Until 0.6.46 is installed, the home page also shows the old separate HomeAndConstructionBusiness block.

## Open
- Install nhh-core 0.6.46.
- Search Console / Bing verification:
  - Rank Math's Analytics module is on but not connected (Site Kit is installed);
  - connecting needs Matt's Google login.
- Delete Yoast once Matt is satisfied (deactivated only).
- Review the 404 Monitor log after a few weeks and add redirects in the Redirection plugin.

## Rank Math suggestions pass (theme 0.6.54, nhh-core 0.6.49, Dec 10, 2026)

Rank Math's own analyzer (rankMathAnalyzer, run from the page editor) was applied to 54 pages and 191 posts. Full report: Claude doc "Rank Math SEO changes, Dec 10, 2026".

- **Pages, one-time update** (`nhh_rm_meta_3`):
  - focus keywords for 46 pages matched to each page's wording ("Conover NC", "Sailview" and so on);
  - 25 descriptions rewritten to name the place and stay within 160 characters.
- **Guide cover alt text** (blocks.py `guide_place`) now names the town or neighborhood on all 27 local pages.
- **Posts, one-time update** (`nhh_rm_posts_1`):
  - 45 long descriptions rewritten to 155 characters or fewer, in Rank Math's field only (site summaries read Yoast's field and stay unchanged);
  - focus keywords for 16 posts that had none.
- **Left alone:** keyword density, subheadings, external links on service pages, URL changes, title power/sentiment words, table of contents, Content AI, keywords on projects and plans.
