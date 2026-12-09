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
