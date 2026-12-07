# House plans from The House Designers

Shortlist made 2026-12-07 from thehousedesigners.com, using THD's default
"Popular" order. NHH uses these plans under its THD Pro membership (see
docs/decisions.md).

| File | What it is |
|---|---|
| plans-shortlist.csv | The 33 plans: 12 luxury, 11 lake house, 10 ADU. Open in Excel to review. |
| plans.json | Everything the WordPress importer needs: specs, description, features, video, image list. |
| image-list.csv | Every image to download and the name it is saved under. |
| Download Plan Images.cmd | Double-click to download the images into source\assets\plans\. |

How the shortlist was picked:
- **Luxury:** the luxury collection (3,000 sq ft and up), plans with a video tour first, in popularity order; then the two most popular without video, plus Sea Cave (1456).
- **Lake house:** the lake collection over 1,800 sq ft, in popularity order, plus the plans with video tours. Willowbrook (5910) is in both collections.
- **ADU:** the most popular ADU plans that include living space (garage-only plans left out), plus the ones with video tours.
- Martha's Garden (9920) and Green Acres II (5089) are the same built home and share a video, so only 9920 is included.

Floor plans marked CHECK in the shortlist: THD shows those drawings in a separate
zoom viewer, so they were not in the photo list. Download them from the THD plan
page (or the plan's PDF) into the plan's folder, named floor-plan-01.webp etc.

Images skipped on purpose: files named as screenshots, AI-upscaled files and an
AI-generated image (on 9920).
