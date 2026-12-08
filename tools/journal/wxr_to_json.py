"""Turn the cleaned Journal WXR into journal.json for Tools → Import Journal (nhh-core).

Usage: python3 wxr_to_json.py <nhh-journal-import.xml> <journal.json>
"""
import json
import re
import sys
import xml.etree.ElementTree as ET

sys.path.insert(0, __import__('os').path.dirname(__file__))
from organize import TOPICS  # noqa: E402

NS = {'wp': 'http://wordpress.org/export/1.2/', 'content': 'http://purl.org/rss/1.0/modules/content/',
      'excerpt': 'http://wordpress.org/export/1.2/excerpt/', 'dc': 'http://purl.org/dc/elements/1.1/'}
UPLOAD = re.compile(r'https?://(?:www\.)?nexthorizonhomes\.com/wp-content/uploads/[^"\'\s)<>]+', re.I)


def t(el, path):
    x = el.find(path, NS)
    return x.text if x is not None and x.text is not None else ''


POOL_RX = [
    ('lakeview', re.compile(r'-print-800-Lakeview-Shores-Loop-HDR-\d+(-scaled)?\.jpg$'), 'Whole-home renovation by Next Horizon Homes on Lakeview Shores Loop, Mooresville, NC'),
    ('whitewash', re.compile(r'-print-7438-Whitewash-Trail-(EX|HDR)-\d+(-scaled)?\.jpg$'), 'Custom home Next Horizon Homes built on Whitewash Trail, Sherrills Ford, NC'),
    ('wateredge', re.compile(r'_7103_Wateredge_Dr-[A-Za-z_]+-\d+-scaled\.jpg$'), 'Lakefront custom home Next Horizon Homes built on Wateredge Drive, Sherrills Ford, NC'),
]


from build_journal_wxr import GONE


def unique_images(posts, export):
    """Give every article its own featured image: repeats (and articles with none) get an
    unused photo of NHH's own projects, renovation photos for renovation articles."""
    ch = ET.parse(export).getroot().find('channel')
    urls = [t(i, 'wp:attachment_url') for i in ch.findall('item') if t(i, 'wp:post_type') == 'attachment']
    pool = {k: [] for k, _, _ in POOL_RX}
    alts = {}
    for u in urls:
        for k, rx, alt in POOL_RX:
            if rx.search(u):
                pool[k].append(u)
                room = re.search(r'(Kitchen|Living_room|Bathroom|Bedroom|Exterior|EX)', u)
                label = {'Kitchen': 'kitchen', 'Living_room': 'living room', 'Bathroom': 'bathroom', 'Bedroom': 'bedroom', 'Exterior': 'exterior', 'EX': 'exterior'}.get(room.group(1)) if room else None
                alts[u] = alt.replace('Custom home', f'Custom home {label}').replace('Lakefront custom home', f'Lakefront custom home {label}') if label else alt
                break
    used = {p['image']['url'] for p in posts if p['image']}
    seen = set()
    changed = 0
    for p in posts:
        u = p['image']['url'] if p['image'] else None
        if u and u not in seen and not GONE.search(u):
            seen.add(u)
            continue
        order = ['lakeview', 'whitewash', 'wateredge'] if p['topic'] == 'renovations' else ['whitewash', 'wateredge', 'lakeview']
        pick = next((c for k in order for c in pool[k] if c not in used and c not in seen), None)
        if pick:
            p['image'] = {'url': pick, 'alt': alts[pick]}
            seen.add(pick)
            used.add(pick)
            changed += 1
    return changed


def main(src, dst, export=None):
    ch = ET.parse(src).getroot().find('channel')
    items = ch.findall('item')
    att = {t(i, 'wp:post_id'): i for i in items if t(i, 'wp:post_type') == 'attachment'}
    posts = []
    for p in items:
        if t(p, 'wp:post_type') != 'post':
            continue
        meta = {t(m, 'wp:meta_key'): t(m, 'wp:meta_value') for m in p.findall('wp:postmeta', NS)}
        image = None
        a = att.get(meta.get('_thumbnail_id', ''))
        if a is not None:
            am = {t(m, 'wp:meta_key'): t(m, 'wp:meta_value') for m in a.findall('wp:postmeta', NS)}
            image = {'url': t(a, 'wp:attachment_url'), 'alt': am.get('_wp_attachment_image_alt', '')}
        content = t(p, 'content:encoded')
        cats = [c.get('nicename') for c in p.findall('category') if c.get('domain') == 'category']
        posts.append({
            'slug': t(p, 'wp:post_name'),
            'title': t(p, 'title'),
            'date': t(p, 'wp:post_date'),
            'status': t(p, 'wp:status'),
            'content': content,
            'excerpt': t(p, 'excerpt:encoded'),
            'topic': cats[0] if cats else 'custom-homes',
            'image': image,
            'inline_images': sorted(set(UPLOAD.findall(content))),
            'meta': {k: v for k, v in meta.items() if k.startswith('_yoast_wpseo_')},
        })
    if export:
        print('featured images made unique:', unique_images(posts, export))
    out = {'format': 'nhh-journal', 'version': 1,
           'topics': [{'slug': s, 'name': n, 'description': d} for s, n, d, _ in TOPICS],
           'posts': posts}
    json.dump(out, open(dst, 'w'), ensure_ascii=False)
    print(len(posts), 'posts;', sum(len(p['inline_images']) for p in posts), 'inline image references')


if __name__ == '__main__':
    main(*sys.argv[1:4])
