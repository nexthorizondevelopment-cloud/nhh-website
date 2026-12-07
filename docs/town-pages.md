# Town (service area) pages

Built in 0.5.4 from the live pages' copy (captured 2026-12-07). Ten pages, same addresses as today:
/denver-nc/, /lincolnton-nc/, /sherrills-ford-nc/, /iron-station-nc/, /cornelius-nc/,
/huntersville-nc/, /davidsonnc/, /mooresville-nc/, /maiden-nc/, /lake-hickory/.

Generator: `tools/pages/towns.py` → `wordpress/themes/nhh-theme/patterns/town-<slug>.php`.
The plugin creates the pages on first load after updating (option `nhh_towns_done`); a leftover
old-site page at the same address gets the new layout, a page already built from a pattern is left alone.

Sections, in the live order: intro, "Discover what makes…" with four features, the 7 steps,
home plans, Free Land Evaluation, area and contact details, FAQs (where the live page has them),
where-we-build links, and a town-specific inquiry form.

## Differences from the live pages (for Matt to confirm)
- Typos fixed: "Linolnton" (Lincolnton intro) and "Davison" (Davidson form heading); "Claim You Free Land Evaluation" → "Claim Your…".
- Cornelius "Discover" paragraph is cut off mid-sentence on the live site ("…and local"); kept only its first, complete sentence.
- Lake Hickory FAQs left out: the live page shows the Denver FAQs (they mention Denver by name). Its form heading also says "Denver" once on the live page; fixed.
- Financing FAQs ("Do you help with financing?" on Denver, "Do you offer financing or work with lenders?" on Sherrills Ford) left out, matching the financing removal on the service pages.
- Huntersville's first feature has no heading on the live site; it stays without one.
- Free Land Evaluation button goes to the form on the same page instead of /contact-us/.
- Testimonials section ("What are our clients saying") not included — waiting on the Google review testimonials.
- No photos: the live pages' only content photo (004_dsc05829_91.jpg, 1077 px wide) is too small for the width it would be shown at.
- Cornelius, Huntersville, Davidson, Mooresville and Lake Hickory have no FAQs (none on the live pages, apart from Lake Hickory's copies).
