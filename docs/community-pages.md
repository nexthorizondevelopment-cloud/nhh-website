# Community (neighborhood) pages, Neighborhoods hub and Service Areas hub

Renamed 2026-12-09 (theme 0.6.43, core 0.6.38): menu, footer, breadcrumb and hub say "Neighborhoods"; the address stays /communities/. Plan for rewriting the nine pages and adding new ones: the planning doc, section "Neighborhood pages".


Built in 0.5.6 from the live pages' copy (captured 2026-12-07). Same addresses as today:
/sailview/, /sailview-south/, /sailview-east-harbor-oaks/, /the-peninsula/, /the-point/,
/verdict-ridge/, /westport/, /pebble-bay/, /the-farms/ and /service-areas/. New: /communities/
(the footer's Communities link, per decision Q1).

Generator: `tools/pages/communities.py`. The plugin creates the pages on first load after updating
(option `nhh_communities_done`).

The nine live community pages are one template with the neighborhood name swapped in. Sections:
intro, founder video (Vimeo 1034470138, the same video as today), "23 Years…" with the five values,
"See What We Build", and the "Let's Talk About Your [Neighborhood] Home" form.

## Differences from the live pages (for Matt to confirm)
- The form moves from the top of the page to the bottom, like every other page on the new site; the top button jumps to it.
- "See What We Build" shows the three latest renovation projects instead of three static cards (the cards' "View Projects" button went to "#").
- The empty "Gallery" heading is left out (the live gallery has no photos).
- Westport: a leftover template block ("Don't hesitate to contact us", Lorem ipsum, a Jakarta address) is left out.
- Service Areas: "Lincoln, NC" is corrected to "Lincolnton, NC"; each town name links to its town page with a short link line ("Building and renovating in …"), which is new wording; the photo (image6-4, 1024 px) is left out because it is too small for the page width; the "Free Land Evaluation" and renovation buttons go to the form on the same page instead of /contact-us/.
- Communities hub: new page, so its two sentences of intro are new wording.

## Neighborhoods batch 1 (theme 0.6.44, core 0.6.39): The Peninsula, Westport, The Point, Sailview
Approved 2026-12-09. Generator: `tools/pages/neighborhoods.py` (slugs in `neighborhoods_list.py`; communities.py skips them).
Each page: county guide card beside the header, local angle, checklists, FAQ, sources, inquiry form.
Sailview South merged into Sailview: core 0.6.39 sets the sailview-south page to draft once (option `nhh_hoods_batch1_1`)
and the redirect map sends /sailview-south/ to /sailview/ (301). Yoast titles set by the same option.
Facts from public sources and Canopy MLS listing fields (counts only, no addresses or individual sales on the site).
Matt's YouTube videos stay on Sailview, The Peninsula and The Point (theme 0.6.45), as on Verdict Ridge.
Open: photos for all four; Matt's OK to mention our Westport job; Harbor Oaks page (rename of Sailview East / Harbor Oaks).

## Veteran-owned mark (theme 0.6.44)
Matt Phillips is a veteran (confirmed 2026-12-09). The mark (assets/images/badges/veteran-owned.webp, 480 px from Matt's file)
is in the footer credentials (white chip) and on the About page. "Builder of the Year 2025/2026" badges are on hold until
Matt sends the awarding organization or a certificate.

## Neighborhoods batch 2 (theme 0.6.46, core 0.6.40): The Farms, Verdict Ridge, Pebble Bay, Harbor Oaks
Approved 2026-12-09. Pebble Bay has a Denver mailing address but Catawba County parcels (R-30 zoning, Catawba schools):
Catawba County guide and rules. Harbor Oaks keeps the /sailview-east-harbor-oaks/ address; core 0.6.40 retitles the
WordPress page "Harbor Oaks" once (option `nhh_hoods_batch2_1`, which also sets the Yoast titles). Verdict Ridge keeps
Matt's YouTube video. All nine neighborhood pages are now on the researched format; communities.py writes only the hub.

## Neighborhoods batch 3: new pages (theme 0.6.47, core 0.6.41): Trilogy Lake Norman, Lakeview Shores, The Harbour at the Pointe, Birkdale
Approved 2026-12-09. Core 0.6.41 creates the four pages once as DRAFTS (option `nhh_hoods_batch3_1`, which also sets Yoast
titles). Matt reviews and publishes them; after that, add them to COMMUNITIES (hub) and service_map.py in a later release.
Matt confirmed the Patio & Four-Season Room project is inside Trilogy, so the Trilogy page names it.
Published by Matt 2026-12-09; theme 0.6.48 adds them to the hub list and map. Lakeview Shores wording changed from "Langtree peninsula" to "Mooresville side of Lake Norman" (sources disagreed on the location). Core 0.6.42 fixes the hub's stored Yoast title (option `nhh_hub_seo_1`).


## Neighborhoods hub copy (theme 0.6.52, Dec 10, 2026)
Rank Math asked for 600+ words on /neighborhoods/ (it counted about 390). Matt approved the added copy in the neighborhoods doc on Dec 10. It adds about 400 words:
- how we work with HOA architectural review;
- what we check first on a lake or golf-course lot (permit office, 50-ft buffer and setback, Duke Energy, pre-1978 lead-safe work, the survey);
- neighborhoods by town;
- three FAQs;
- a sources list.

Every rule was already sourced on the neighborhood pages. The page now renders about 950 words in its main content locally.

The generator (tools/pages/communities.py) now also skips the batch 3 pages (NEW). Regenerating had overwritten them with the old template; that was caught and reverted before commit.
