"""Make smaller copies of the theme's photos for responsive images, and a manifest.

For every .webp/.jpg/.png photo under assets/images (except icons, badges and social),
writes NAME-480w.webp, NAME-800w.webp and NAME-1400w.webp when the original is wider than that width,
recompresses originals over 260 KB (same pixel size, WebP quality 82, only if smaller),
and writes assets/images/manifest.json: { "projects/x.webp": [width, height, [800, 1400]] }.
The theme reads the manifest to add width, height and srcset to <img> tags.
Run: python3 tools/images/variants.py   (needs Pillow). Never enlarges an image.
"""
import json, os, sys
from PIL import Image

ROOT = os.path.join(os.path.dirname(__file__), '../../wordpress/themes/nhh-theme/assets/images')
SKIP_DIRS = {'icon', 'badges', 'social'}
WIDTHS = (480, 800, 1400)
manifest = {}
for dirpath, dirs, files in os.walk(ROOT):
    rel_dir = os.path.relpath(dirpath, ROOT)
    if rel_dir.split(os.sep)[0] in SKIP_DIRS:
        continue
    for f in sorted(files):
        if not f.lower().endswith(('.webp', '.jpg', '.jpeg', '.png')) or any(f.endswith(f'-{w}w.webp') for w in WIDTHS):
            continue
        path = os.path.join(dirpath, f)
        rel = os.path.normpath(os.path.join(rel_dir, f)).replace(os.sep, '/')
        im = Image.open(path)
        w, h = im.size
        has_alpha = im.mode in ('RGBA', 'LA') or 'transparency' in im.info
        # Recompress heavy WebP/JPEG originals at the same size.
        if f.lower().endswith('.webp') and os.path.getsize(path) > 260 * 1024 and not has_alpha:
            tmp = path + '.tmp.webp'
            im.convert('RGB').save(tmp, 'WEBP', quality=82, method=6)
            if os.path.getsize(tmp) < os.path.getsize(path) * 0.92:
                os.replace(tmp, path)
            else:
                os.remove(tmp)
        made = []
        for tw in WIDTHS:
            if w > tw * 1.15:
                out = os.path.splitext(path)[0] + f'-{tw}w.webp'
                th = round(h * tw / w)
                src = Image.open(path)
                src = src.convert('RGBA' if has_alpha else 'RGB')
                src.resize((tw, th), Image.LANCZOS).save(out, 'WEBP', quality=80, method=6)
                made.append(tw)
        manifest[rel] = [w, h, made]
json.dump(manifest, open(os.path.join(ROOT, 'manifest.json'), 'w'), separators=(',', ':'), sort_keys=True)
print(len(manifest), 'images;', sum(len(v[2]) for v in manifest.values()), 'variants')
