# Marketing photo library matched to JobTread

Source folder: `Marketing\Collaterals\For Marketing\House` (professional photos of completed NHH jobs).
A copy is in `NHH Website\source\assets\projects\`. Each folder is matched to JobTread by job address.

| Marketing folder | JobTread job | Address | Photos show | Where it goes on the site |
|---|---|---|---|---|
| `119-cider-mill-pl-mooresville-nc-28117 RENO` | Cook Lindsay - Reno | 119 Cider Mill Pl, Mooresville | Bathroom renovation (vanity, showers, built-ins) | Renovations, project page |
| `5563 NC-27 CUSTOM`, `5563 NC-27 Jenkins Hi Res`, `House Photos\5563 NC-27_Jenkins - Custom` | Jenkins Marleen - Custom | 5563 NC-27, Iron Station | Custom farmhouse plus a detached garage; interiors. Some exteriors carry a "Virtually Staged" watermark | Custom Homes, project page; detached garage is on the ADU page |
| `6961-wateredge-dr-sherrills-ford-nc-28673 RENO` | Watts Charley - Reno | 6961 Wateredge Dr, Sherrills Ford | Lake house renovation with a finished outdoor area: sunroom, long lakeside deck, covered patio below; also dock and aerial shots, interiors | Outdoor Living; Renovations, project page |
| `7103 Wateredge Dr CUSTOM`, `235343-print-7103-wateredge-dr-...`, `House Photos\7103 Wateredge Dr_Barnes - Reno` | Barnes Cecelia&Mike Hse-Custom (and BarnesHse-Finish) | 7103 Wateredge Dr, Sherrills Ford | Lakefront custom home with an outdoor area: exteriors, living, kitchen, baths | Custom Homes, project page; Outdoor Living once outdoor-area photos are picked |
| `7438 Whitewash Trail CUSTOM`, `House Photos\7438 Whitewash Trail_Martin - Custom` | Martin Angela - Custom | 7438 Whitewash Trail, Sherrills Ford | Custom home: exteriors (`Exterior-updated`), kitchen, living, baths | Custom Homes, project page |
| `800 Lakeview Shores RENO`, `800-lakeview-shores-loop-mooresville-nc-28117 RENO` | King Rick & Amy House- Reno (and King R&A Basement- Reno) | 800 Lakeview Shores Loop, Mooresville | Whole-house interior renovation: great room, kitchen, baths, bedrooms. No exterior or porch shots | Renovations, project page |
| `8161 Waterford Drive RENO`, `8161_waterford_dr_original_...` | Butler Dawn & Josh - Reno (closed 2026-08-31) | 8161 Waterford Dr, Stanley | Exterior renovation with long covered front and back porches (cedar posts), landscaping, interiors | Renovations, project page; porches on Outdoor Living |
| `124 Chesterwood Ct\images-for-web-or-mls` | Flie124Reno26-P1 (Kitchen & Primary Bathroom Renovation; P2 bonus room, new bath, office and garage is pending) | The Point, Mooresville | Primary bathroom only (10 photos, 2048 px): freestanding tub, patterned mosaic half-wall, walk-in shower, vanity. No kitchen photos yet | Project page "The Point", Renovations, The Point neighborhood page |
| `For LSAs` | (not matched) | — | 15 numbered photos for Local Services Ads; not yet reviewed | — |

## Notes

- 7103 Wateredge is a custom home with an outdoor area (confirmed by Matt, 2026-12-07). The `House Photos` folder label "Reno" is wrong.
- 7564 Katherine Dr is excluded from the site (Matt, 2026-12-07).
- Barnes also has boathouse jobs (Barnes Cecelia&Mike BtHse-Cus, Job BarneBoat-Finish, BarnesBot-Finish 330) and retaining-wall jobs. The professional set has no boathouse photos.
- King's exterior and porch work (King800ExtRen26-3, King800ExtRen26-31) is still open in JobTread. The professional set covers only the interior renovation.
- Several of these jobs are still open (status "approved") in JobTread even though the work is complete: Cook, Jenkins, Barnes house, Martin, King house.
- Outdoor jobs with no professional photos yet: Williams-Custom, 1750Barriger-Pergola26, Deck Solarium - Matthews, Sween5578-Outdoor26, Artistic Pools Hrtsll - Custom, the Barnes boathouse. JobTread phone photos stand in until a photo shoot.

## Used on the site so far

| Site file | Source |
|---|---|
| `assets/images/adu/detached-garage.webp` | 5563 NC-27 CUSTOM `047_dsc06272_print_487.jpg` (cropped to remove the watermark; caption says virtually staged) |
| `assets/images/outdoor/sunroom.webp`, `sunroom-lake.webp` | 6961 Wateredge `49-…HDR 071.jpg`, `48-…HDR 068.jpg` (NHH built the sunroom and the addition below it) |
| `assets/images/outdoor/lake-deck-sunroom.webp` | 6961 Wateredge `18-…EX 018.jpg` |
| `assets/images/outdoor/screened-porch.webp` | 7438 Whitewash Trail `52-print-…HDR 089.jpg` |
| `assets/images/projects/the-point-primary-bath*.webp` (Renovations), `the-point-primary-bath-room*.webp` (The Point page) | 124 Chesterwood Ct `1-…HDR 008.jpg`, `2-…HDR 002.jpg` (theme 0.6.78); home spotlight `the-point-tub`, `-tile`, `-shower` from `5-…HDR 014`, `6-…HDR 017`, `9-…HDR 026` (theme 0.6.79) |
| Project page "The Point" (`projects-the-point.zip`, built by `tools/projects/the_point.py`) | 124 Chesterwood Ct, 8 of the 10 photos. Named for the neighborhood; no street address or owner name on the site |
| Project pages (Tools → Import Projects, `source/projects/projects.zip`) | Built by `tools/projects/build.py`; the photo list for each project is in that script |

Not used until Matt confirms NHH built them: the 8161 Waterford porches (Butler scope was kitchen, two baths, framing, skylights, flooring) and the 6961 Wateredge deck, covered patio and dock.

## Barndominium plans (Dec 16, 2026)
Ten THD barndominium plans (collection "barndominium") in source/plans/plans-barndominium.json, 96 image rows in image-list.csv. Screenshots and AI-generated THD images were skipped. Images import from THD by URL on the live site, or from local copies after Download Plan Images. The local test site cannot reach THD, so plan cards there show placeholders.
