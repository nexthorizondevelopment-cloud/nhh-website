"""Project page for the kitchen and primary bath renovation in The Point, Mooresville
(JobTread job Flie124Reno26-P1, "Kitchen & Primary (Master) Bathroom Renovation").

Photos: Marketing\\Collaterals\\For Marketing\\House\\124 Chesterwood Ct\\images-for-web-or-mls
(10 photos, all of the primary bath, 2048 x 1365). The street address and the owners' name
stay off the site; the page is named for the neighborhood.

Builds projects-the-point.zip for Tools > Import Projects (matched by slug, so it adds this one
project and leaves the others alone). Run: python3 tools/projects/the_point.py <photo folder>
"""
import json
import os
import shutil
import sys
import zipfile

from PIL import Image

SRC = sys.argv[1] if len(sys.argv) > 1 else '/mnt/user-data/uploads/images-for-web-or-mls'
OUT = '/tmp/the-point-project'
ZIP = '/tmp/dist/projects-the-point.zip'


def f(n, code):
    return os.path.join(SRC, f'{n}-web-or-mls-124 Chesterwood Ct HDR {code}.jpg')


project = dict(
    slug='the-point', title='The Point', type='renovation', location='Mooresville',
    staged=False, featured=False, order=7,
    summary='A kitchen and primary bathroom renovation in The Point on Lake Norman',
    story=[
        'We renovated the kitchen and primary bathroom in this home in The Point, a Lake Norman neighborhood on the Brawley School Road peninsula in Mooresville.',
        'In the primary bath, a freestanding tub sits in front of a tiled half-wall with a patterned mosaic inset. Marble-look tile runs from floor to ceiling, the walk-in shower has rain and handheld shower heads with built-in niches, and a dark-stained vanity anchors the room. High windows bring in daylight while keeping the room private.',
    ],
    images=[
        (f(1, '008'), 'Primary bathroom with a freestanding tub, a patterned tile half-wall and a dark-stained vanity'),
        (f(2, '002'), 'Renovated primary bathroom with a freestanding tub, a walk-in shower and marble-look tile'),
        (f(6, '017'), 'Freestanding tub in front of a tiled half-wall with a patterned mosaic inset'),
        (f(7, '020'), 'Tub filler and patterned mosaic tile behind a freestanding tub'),
        (f(4, '011'), 'Primary bathroom with a dark-stained vanity, a freestanding tub and a walk-in shower beyond'),
        (f(3, '005'), 'Vanity with dark-stained cabinets, a light countertop and a large mirror'),
        (f(8, '023'), 'Walk-in shower with marble-look tile, rain and handheld shower heads and high windows'),
        (f(10, '029'), 'Built-in shower niche in marble-look tile'),
    ],
)

shutil.rmtree(OUT, ignore_errors=True)
d = os.path.join(OUT, 'images', project['slug'])
os.makedirs(d)
imgs = []
for n, (src, alt) in enumerate(project['images'], 1):
    im = Image.open(src).convert('RGB')  # 2048 px wide: used as is, never enlarged
    fn = f'{n:02d}.jpg'
    im.save(os.path.join(d, fn), 'JPEG', quality=86, optimize=True, progressive=True)
    imgs.append({'file': fn, 'alt': alt})
    print(fn, im.size, os.path.getsize(os.path.join(d, fn)) // 1000, 'KB', os.path.basename(src))
data = [{k: v for k, v in project.items() if k != 'images'} | {'images': imgs}]
json.dump(data, open(os.path.join(OUT, 'projects.json'), 'w'), indent=1, ensure_ascii=False)
os.makedirs(os.path.dirname(ZIP), exist_ok=True)
with zipfile.ZipFile(ZIP, 'w', zipfile.ZIP_STORED) as zf:
    zf.write(os.path.join(OUT, 'projects.json'), 'projects.json')
    for root, _, files in os.walk(os.path.join(OUT, 'images')):
        for name in files:
            p = os.path.join(root, name)
            zf.write(p, os.path.relpath(p, OUT))
print(ZIP, os.path.getsize(ZIP) // 1000, 'KB')
