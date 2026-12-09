# Pilot location pages: Denver, Cornelius, Lake Hickory (theme 0.6.37, core 0.6.32)

Approved by Matt on 2026-12-09 from the doc "NHH Service Area Pages: Plan and Pilot Pages"
(https://claude.ai/artifact/XWuYt8bzCuwATqeg1BPFJD), which holds the planning table for all 15
locations, the full copy, and the source list for each page.

Generator: `tools/pages/town_pilots.py` → `patterns/town-denver-nc.php`, `town-cornelius-nc.php`,
`town-lake-hickory.php`. towns.py and town_local.py now skip these three slugs.

Each page answers one local question:
- Denver: what the property lets you build (lake, HOA, acreage, older in-town home).
- Cornelius: renovate, add on or rebuild under the Town's 50-ft lake setback (760' contour, all
  structures), nonconformity rules and the January 2026 infill front-setback rule.
- Lake Hickory: who governs the lot and shoreline (four counties, towns, watershed, state buffer, Duke).

The template sections (seven steps, home plans, land evaluation, area paragraph) are gone from these
three pages; Design & Discovery replaces them. FAQPage markup comes from the FAQ blocks automatically.
Yoast titles and descriptions are set once by core 0.6.32 (option `nhh_pilot_towns_seo_1`).

Dropped from the live Denver page: "the oldest camp meeting in North Carolina" (not supported by NCpedia).

## Open
- Professional hero photos for all three (only job-site photos exist).
- Lake Hickory: each county's own lake setback beyond the state buffer; Alexander, Caldwell and Burke permit offices.
- Re-check the facts yearly (sources listed on each page, checked December 2026).
- Remaining 12 locations: write in batches after the pilots go live.

## Batch 1 (theme 0.6.40, core 0.6.35): Sherrills Ford, Mooresville, Iron Station, Lincolnton
Approved 2026-12-09. Same generator (town_pilots.py); Sherrills Ford and Mooresville keep their local maps.
Yoast titles and descriptions set once by core 0.6.35 (option `nhh_batch1_towns_seo_1`).
Open: a Lincolnton project or firsthand note from Matt.

## Batch 2 (theme 0.6.41, core 0.6.36): Huntersville, Davidson, Troutman, Statesville
Approved 2026-12-09. Yoast titles set once by core 0.6.36 (option `nhh_batch2_towns_seo_1`).
Open: projects or firsthand notes for Davidson and Statesville; a larger Huntersville project.
Replace the third-party Huntersville ordinance link and the News of Davidson link with the towns' own pages when found.

## Batch 3 (theme 0.6.42, core 0.6.37): Hickory, Newton, Conover, Maiden
Approved 2026-12-09. All four use the Catawba County guide. Yoast titles set once by core 0.6.37 (option `nhh_batch3_towns_seo_1`).
All 15 location pages are now on the local-research format; towns.py no longer generates any of them.
Left out on purpose: Hickory's incorporation year (NCpedia says 1863, the city says 1870; the page uses the 1873 renaming and 1889 city status) and Newton's zoning phone (county documents disagree).
Open: a project, photo or firsthand note for any of the four (none exist; pages link to Lake Pointe Estate, Sherrills Ford and Denver work).
