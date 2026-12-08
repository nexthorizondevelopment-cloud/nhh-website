# House plans from The House Designers

Shortlist made 2026-12-07 from thehousedesigners.com, using THD's default
"Popular" order. NHH uses these plans under its THD Pro membership (see
docs/decisions.md).

| File | What it is |
|---|---|
| plans-shortlist.csv | The 56 plans: luxury, lake house and ADU. Open in Excel to review. |
| plans.json | Everything the WordPress importer needs: specs, description, features, video, image list. |
| image-list.csv | Every image to download and the name it is saved under. |
| Download Plan Images.cmd | Double-click to download the images into source\assets\plans\. |

How the shortlist was picked:
- **Luxury:** the luxury collection (3,000 sq ft and up), plans with a video tour first, in popularity order; then the two most popular without video, plus Sea Cave (1456).
- **Lake house:** the lake collection over 1,800 sq ft, in popularity order, plus the plans with video tours. Willowbrook (5910) is in both collections.
- **ADU:** the most popular ADU plans that include living space (garage-only plans left out), plus the ones with video tours.
- Martha's Garden (9920) and Green Acres II (5089) are the same built home and share a video, so only 9920 is included.

Revision 2 (2026-12-07): every plan must have proper floor plan drawings.
Dropped for missing or unusable floor plans: 4607, 1950, 6900, 1456 (drawings too
small), 8582 (second floor only), 8052, 7623, 10081, 10501 and 10507 (elevation and
garage level only), 9383, 6949, 9385, 5712. Added: 10788, 7280, 6600, 4547, 9089
(luxury), 10496, 10853 (lake), 1072, 10250, 13216, 6592, 8734 (ADU).

Run Download Plan Images.cmd again to fetch the new plans' images; files already
downloaded are skipped. The folders for dropped plans in source\assets\plans can
be deleted; the importer ignores them.

Images skipped on purpose: files named as screenshots, AI-upscaled files and an
AI-generated image (on 9920).

Revision 3 (2026-12-07): 25 more home plans, all 3,000 sq ft and up, picked for a
Lake Norman look (farmhouse, craftsman, transitional, shingle and lake walkout styles;
no Mediterranean, desert-modern, chateau or beach-on-stilts designs).
- 15 from the luxury collection, in THD's popularity order: 13368, 1053, 3313, 9953,
  6748, 10793, 13392, 13400, 13399, 13276, 13402, 13287, 8644, 8036, 13252.
- 10 best sellers over 3,000 sq ft, in best-seller order: 8735, 10455, 10376, 7876,
  9381, 10004, 5085, 10069, 8058, 8046.
- Every new plan is in "luxury". Plans with a sloping-lot fit, a walkout basement option
  or a lower-level floor plan are also in "lake" (10 of the 25).
- Passed over:
  - 6630 (floor plan drawings about 800 px, too small to read)
  - 6603 (same floor plan as 3313)
  - 10850 (French Quarter style)
  - 7295, 7535, 8038, 6057 and 4975 (modern, beach or mountain styles)
- 1053 has no plan name on THD, so it is listed as "Modern Farmhouse 1053".
- 8036 has no description on THD; its description was written from THD's specs.
- 6748 lists 2 bedrooms on THD's spec line, but its heated area includes the finished
  lower level with 2 more, so it is listed as 4.
- Thin galleries (2 photos or fewer): 13287, 8644, 8735 and 8058.
