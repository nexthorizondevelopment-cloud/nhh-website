# Relocation guides (Lake Norman, Lake Hickory)

Content lives in `data.py` (copy approved by Matt, Dec 15, 2026).

- `python3 pages.py` writes the theme patterns `relocation.php`, `relocation-lake-norman.php`, `relocation-lake-hickory.php`.
- `python3 pdf.py` writes `lake-norman.html` and `lake-hickory.html`. Render them in a folder that also holds
  `logo-oval-400.png`, `Inter-Variable.ttf` and JPEG copies of the photos (hero-video-poster.jpg at 1920 px,
  the project photos at 1500 px), with `node ../guides/render.js <key>.html <key>.pdf`. The render must print OK.
  Copy each PDF to the theme as `assets/guides/<key>-relocation-guide.pdf`, and page 1 at 144 dpi to
  `assets/images/guides/<key>-relocation-cover.webp` (plus a 480w copy).
- Recheck the tax rates each July.
