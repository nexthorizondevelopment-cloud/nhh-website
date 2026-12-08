"""Build a cleaned WordPress import file (WXR) holding only the Journal posts.

Usage: python3 build_journal_wxr.py <full-export.xml> <out.xml> <report.md>

What it keeps from the full export:
- published and scheduled posts, their categories and tags, and Yoast SEO fields;
- the featured image of each post and every image the posts show inline.

Clean-up (no wording changes):
- removes markup pasted in from an AI chat app (div/section wrappers, data-* attributes,
  utility classes) and the leftover inline styles on spans;
- turns any H1 inside a post into an H2 (the post title is the page's H1) and drops
  bold tags wrapped around whole headings;
- makes links to nexthorizonhomes.com pages relative, so they work on staging and after launch;
- removes the "utm_source=chatgpt.com" tag from outside links and repairs links that pointed
  at a chat page instead of the address shown;
- gives images without alt text an alt taken from the post title;
- uses (704) 966-0510 for every phone number and phone link;
- swaps the three ChatGPT-made featured images for NHH's own project photos;
- fills the 13 missing meta descriptions with the post's own first sentences;
- credits every post to Matt (the original authors were the agency's staff accounts).
"""
import re
import sys
import copy
import html
import xml.etree.ElementTree as ET
from collections import Counter

from bs4 import BeautifulSoup, Comment

sys.path.insert(0, __import__('os').path.dirname(__file__))
from organize import DUPLICATES, OVERLAPS, TOPICS, topic_for, merge_sections, looks_truncated  # noqa: E402

NS = {
    'excerpt': 'http://wordpress.org/export/1.2/excerpt/',
    'content': 'http://purl.org/rss/1.0/modules/content/',
    'wfw': 'http://wellformedweb.org/CommentAPI/',
    'dc': 'http://purl.org/dc/elements/1.1/',
    'wp': 'http://wordpress.org/export/1.2/',
}
for k, v in NS.items():
    ET.register_namespace(k, v)

KEEP_META = re.compile(r'^(_thumbnail_id|_yoast_wpseo_(title|metadesc|focuskw|primary_category|primary_keyword|estimated-reading-time-minutes))$')
SITE = re.compile(r'^https?://(www\.)?nexthorizonhomes\.com', re.I)
UPLOAD = re.compile(r'https?://(?:www\.)?nexthorizonhomes\.com/wp-content/uploads/[^"\'\s)<>]+', re.I)
SIZE = re.compile(r'-\d+x\d+(?=\.\w+$)')
PHONE = re.compile(r'\(?\b704\)?[-. ]?\d{3}[-. ]\d{4}\b')
MAIN_PHONE, MAIN_TEL = '(704) 966-0510', 'tel:+17049660510'
# Featured images made in ChatGPT, replaced with NHH's own photos (attachment id, alt text).
# Images the export links to that no longer exist on the live site (404, checked 2026-12-08).
# They are removed from the articles rather than left as broken images.
GONE = re.compile(r'(bigstock-Mature-smiling-couple-sitting-365289844|shutterstock_2368939205|/Deck16\.|'
                  r'custom-lake-norman-home-stone-exterior-landscaped-yard|Next-Horizon-Homes-Logo-350X100|/outdoor-rooms\.)')

# Design & discovery pricing changed (Matt, 2026-12-08): $2,500 and up, billed by the hours
# involved, outside the construction agreement.
DD_PRICE = [
    ('typically costs between $500 and $2,500 depending on complexity', 'typically starts at $2,500, depending on the hours involved'),
    ('typically $500 to $2,500 depending on project scope', 'typically $2,500 or more depending on the hours involved'),
    ('an investment of $500 to $2,500 depending on project scope', 'an investment of $2,500 or more depending on the hours involved'),
    ('The typical cost ranges from $500 to $2,500 depending on project complexity.', 'The typical cost starts at $2,500, depending on the hours involved.'),
    ('an investment of $500 to $2,500 depending on project complexity', 'an investment of $2,500 or more depending on the hours involved'),
    ('typically $500 to $2,500 depending on project complexity', 'typically $2,500 or more depending on the hours involved'),
    ('typically costs between $500 and $2,500, depending on the project scope', 'typically costs $2,500 or more, depending on the hours involved'),
    ('The typical investment of $500 to $2,500 for this phase', 'The typical investment of $2,500 or more for this phase'),
]

FEATURED_OVERRIDE = {
    'what-to-look-for-in-build-on-your-lot-custom-home-builders': ('16953', 'Custom home Next Horizon Homes built on Whitewash Trail in Sherrills Ford, NC'),
    'building-on-your-own-land-in-lake-norman': ('16966', 'Aerial view of a custom home Next Horizon Homes built on a wooded lot on Whitewash Trail, Sherrills Ford, NC'),
    'phase-by-phase-ground-up-construction-in-lake-norman': ('16483', 'Lakefront custom home Next Horizon Homes built on Wateredge Drive in Sherrills Ford, NC'),
}
ALLOWED_ATTRS = {
    'a': {'href', 'target', 'rel', 'title'},
    'img': {'src', 'alt', 'width', 'height', 'srcset', 'sizes', 'title', 'class'},
    'td': {'colspan', 'rowspan'}, 'th': {'colspan', 'rowspan', 'scope'},
    'ol': {'start', 'type'}, 'li': set(), 'table': {'class'}, 'figure': {'class'},
}


def old_redirects():
    """The old-address map from the plugin (journal-seo.php), so post links skip the redirect."""
    import os
    php = open(os.path.join(os.path.dirname(__file__), '../../wordpress/plugins/nhh-core/includes/journal-seo.php')).read()
    body = php[php.index('function nhh_old_redirects'):]
    var = dict(re.findall(r"\$(\w+)\s*=\s*'([^']+)';", body[:body.index('$map')]))
    m = {}
    for k, v in re.findall(r"'([a-z0-9/-]+)'\s*=>\s*(\$\w+|'[^']*')", body):
        m[k] = var[v[1:]] if v.startswith('$') else v.strip("'")
    plans = var['plans']
    lst = body[body.index('foreach ( array('):]
    for k in re.findall(r"'([a-z0-9-]+)'", lst[:lst.index(') as $old')]):
        m[k] = plans
    return m


OLD = old_redirects()
JOURNAL_REDIRECTS = {}


def t(el, path):
    x = el.find(path, NS)
    return x.text if x is not None and x.text is not None else ''


def clean_html(src, title, stats):
    # Gutenberg block comments must survive; BeautifulSoup keeps comments.
    # html.parser drops whitespace-only text between tags, which would merge paragraphs
    # (WordPress turns blank lines into paragraphs): mark blank lines first.
    src = re.sub(r'\r\n', '\n', src)
    src = re.sub(r'\n[ \t]*\n', '\nNHHPARABREAK\n', src)
    soup = BeautifulSoup(src, 'html.parser')
    # 1. Unwrap layout wrappers that carry no meaning in a post.
    for tag in soup.find_all(['div', 'section', 'article', 'main', 'font']):
        if tag.name == 'div' and any(c.startswith('wp-block') for c in tag.get('class', [])):
            continue
        tag.unwrap()
        stats['wrappers_removed'] += 1
    # 2. Spans: drop style-only spans.
    for tag in soup.find_all('span'):
        attrs = {k: v for k, v in tag.attrs.items() if k not in ('style', 'class', 'dir', 'lang') and not k.startswith('data-')}
        if not attrs:
            tag.unwrap()
            stats['spans_removed'] += 1
    # 3. Strip data-*, chat-app classes and inline styles from everything else.
    for tag in soup.find_all(True):
        for k in list(tag.attrs):
            if k.startswith('data-') or k in ('dir', 'tabindex', 'aria-hidden'):
                del tag[k]
                stats['attrs_removed'] += 1
            elif k == 'style' and tag.name not in ('td', 'th', 'table'):
                del tag[k]
                stats['attrs_removed'] += 1
            elif k == 'class':
                keep = [c for c in tag.get('class', []) if c.startswith(('wp-', 'has-', 'aligncenter', 'alignleft', 'alignright', 'size-', 'is-'))]
                if keep:
                    tag['class'] = keep
                else:
                    del tag[k]
    # 4. Headings.
    for h1 in soup.find_all('h1'):
        h1.name = 'h2'
        stats['h1_to_h2'] += 1
    for h in soup.find_all(['h2', 'h3', 'h4', 'h5', 'h6']):
        kids = [c for c in h.contents if not (isinstance(c, str) and not c.strip())]
        if len(kids) == 1 and getattr(kids[0], 'name', None) in ('strong', 'b'):
            kids[0].unwrap()
            stats['heading_bold_removed'] += 1
    # 5. Links to the site become relative.
    for a in soup.find_all('a', href=True):
        href = a['href'].strip()
        # Links pasted from an AI chat: tracking tag, or a chat URL behind a site address.
        if 'utm_source=chatgpt.com' in href:
            href = re.sub(r'[?&]utm_source=chatgpt\.com', '', href)
            stats['chat_tracking_removed'] += 1
        if re.search(r'//(chatgpt\.com|chat\.openai\.com)', href):
            txt = a.get_text().strip()
            if re.match(r'https?://|nexthorizonhomes\.com', txt):
                href = txt if txt.startswith('http') else 'https://' + txt
            else:
                a.unwrap()
                stats['chat_links_removed'] += 1
                continue
            stats['chat_links_fixed'] += 1
        if a.get('target') == '_new':
            a['target'] = '_blank'
        a['href'] = href
        if SITE.match(href) and '/wp-content/uploads/' not in href:
            rel = SITE.sub('', href) or '/'
            href = rel
            stats['links_made_relative'] += 1
        if href.startswith('/') and not href.startswith('/wp-content/'):
            path, _, frag = href.partition('#')
            key = path.split('?')[0].strip('/')
            if key in OLD:
                href = OLD[key] + ('#' + frag if frag else '')
                stats['links_pointed_to_new_pages'] += 1
    # 6. One phone number everywhere.
    for a in soup.find_all('a', href=True):
        if a['href'].startswith('tel:') and a['href'] != MAIN_TEL:
            a['href'] = MAIN_TEL
            stats['phone_links_fixed'] += 1
    for node in soup.find_all(string=PHONE):
        if node.parent.name in ('script', 'style'):
            continue
        new = PHONE.sub(MAIN_PHONE, str(node))
        if new != str(node):
            stats['phone_numbers_set'] += len(PHONE.findall(str(node)))
            node.replace_with(new)
    # 6b. Images that no longer exist on the live site.
    for img in soup.find_all('img'):
        if GONE.search(img.get('src') or ''):
            box = img
            while box.parent is not None and box.parent.name in ('a', 'figure', 'p', 'div') and len(box.parent.get_text(strip=True)) == 0 and len(box.parent.find_all('img')) == 1:
                box = box.parent
            box.decompose()
            stats['gone_images_removed'] += 1
    # 7. Alt text.
    for img in soup.find_all('img'):
        if not (img.get('alt') or '').strip():
            img['alt'] = title
            stats['alt_added'] += 1
    out = str(soup).replace('NHHPARABREAK', '\n')
    for old, new in DD_PRICE:
        if old in out:
            out = out.replace(old, new)
            stats['design_discovery_price_updated'] += 1
    # Empty paragraphs and runs of blank lines left by unwrapping.
    out = re.sub(r'<p>\s*(&nbsp;|\xa0)?\s*</p>', '', out)
    out = re.sub(r'\n{3,}', '\n\n', out)
    return out.strip()


def first_sentences(html_text, limit=155):
    text = BeautifulSoup(html_text, 'html.parser').get_text(' ')
    text = re.sub(r'\s+', ' ', text).strip()
    out = ''
    for s in re.split(r'(?<=[.!?])\s+', text):
        if len(out) + len(s) + 1 > limit:
            break
        out = (out + ' ' + s).strip()
    if not out:
        out = text[:limit].rsplit(' ', 1)[0] + '…'
    return out


def main(src, dst, report):
    tree = ET.parse(src)
    root = tree.getroot()
    ch = root.find('channel')
    items = ch.findall('item')
    by_id = {t(i, 'wp:post_id'): i for i in items}
    attach_by_url = {}
    for i in items:
        if t(i, 'wp:post_type') == 'attachment':
            attach_by_url[t(i, 'wp:attachment_url')] = i

    posts = [i for i in items if t(i, 'wp:post_type') == 'post' and t(i, 'wp:status') in ('publish', 'future')]
    stats = Counter()

    # --- Which copy of each duplicate or overlapping pair stays (before any clean-up). ---
    by_slug = {t(p, 'wp:post_name'): p for p in posts}
    raw_all = ' '.join(t(p, 'content:encoded') for p in posts)
    def inbound(slug):
        return len(re.findall(r'nexthorizonhomes\.com/' + re.escape(slug) + r'/?["#]', raw_all))
    def words(slug):
        return len(re.sub('<[^>]+>', ' ', t(by_slug[slug], 'content:encoded')).split())
    decisions = []  # (kind, keep, drop)
    for kind, pairs in (('duplicate', DUPLICATES), ('merged', OVERLAPS)):
        for a, b in pairs:
            if a not in by_slug or b not in by_slug:
                continue
            keep, drop = sorted((a, b), key=lambda s: (looks_truncated(s), -inbound(s), -words(s), len(s)))
            decisions.append((kind, keep, drop))
            OLD[drop] = '/' + keep + '/'
    global JOURNAL_REDIRECTS
    JOURNAL_REDIRECTS = {drop: '/' + keep + '/' for _, keep, drop in decisions}
    keep_attach = {}
    alt_for = {}
    used_by = {}
    missing_desc = []
    for p in posts:
        title = html.unescape(t(p, 'title'))
        c = p.find('content:encoded', NS)
        c.text = clean_html(c.text or '', title, stats)
        p.find('dc:creator', NS).text = 'Matt'
        # Meta: keep thumbnail and Yoast fields only.
        metas = p.findall('wp:postmeta', NS)
        keys = {}
        for m in metas:
            k = t(m, 'wp:meta_key')
            if KEEP_META.match(k):
                keys[k] = m
            else:
                p.remove(m)
        if not (keys.get('_yoast_wpseo_metadesc') is not None and t(keys['_yoast_wpseo_metadesc'], 'wp:meta_value').strip()):
            desc = first_sentences(c.text)
            if '_yoast_wpseo_metadesc' in keys:
                keys['_yoast_wpseo_metadesc'].find('wp:meta_value', NS).text = desc
            else:
                m = ET.SubElement(p, '{%s}postmeta' % NS['wp'])
                ET.SubElement(m, '{%s}meta_key' % NS['wp']).text = '_yoast_wpseo_metadesc'
                ET.SubElement(m, '{%s}meta_value' % NS['wp']).text = desc
            missing_desc.append((t(p, 'wp:post_name'), desc))
        # Comments are not carried over.
        for cm in p.findall('wp:comment', NS):
            p.remove(cm)
        # Attachments: featured image + inline images.
        slug = t(p, 'wp:post_name')
        if slug in FEATURED_OVERRIDE and '_thumbnail_id' in keys:
            new_id, alt = FEATURED_OVERRIDE[slug]
            keys['_thumbnail_id'].find('wp:meta_value', NS).text = new_id
            alt_for[new_id] = alt
            stats['featured_images_replaced'] += 1
        if '_thumbnail_id' in keys:
            aid = t(keys['_thumbnail_id'], 'wp:meta_value')
            if aid in by_id:
                keep_attach[aid] = by_id[aid]
                used_by.setdefault(aid, title)
        for u in set(UPLOAD.findall(c.text)):
            base = SIZE.sub('', u)
            a = None
            for cand in (base, u, base.replace('-scaled', '')):
                if attach_by_url.get(cand) is not None:
                    a = attach_by_url[cand]
                    break
            if a is not None:
                keep_attach[t(a, 'wp:post_id')] = a
                used_by.setdefault(t(a, 'wp:post_id'), title)
            else:
                stats['inline_image_without_attachment'] += 1

    # --- Merge overlapping pairs, drop the redirected copies. ---
    merged_notes = []
    for kind, keep, drop in decisions:
        kp, dp = by_slug[keep], by_slug[drop]
        if kind == 'merged':
            kc = kp.find('content:encoded', NS)
            kc.text, added = merge_sections(kc.text, t(dp, 'content:encoded'))
            merged_notes.append((keep, drop, added))
        else:
            merged_notes.append((keep, drop, None))
        posts.remove(dp)
    stats['duplicates_redirected'] = sum(1 for k, _, _ in decisions if k == 'duplicate')
    stats['overlaps_merged'] = sum(1 for k, _, _ in decisions if k == 'merged')

    # --- Topics replace the old categories and tags. ---
    topic_names = {slug: name for slug, name, _, _ in TOPICS}
    topic_count = Counter()
    for p in posts:
        for c in p.findall('category'):
            p.remove(c)
        slug = topic_for(html.unescape(t(p, 'title')))
        topic_count[slug] += 1
        c = ET.SubElement(p, 'category', {'domain': 'category', 'nicename': slug})
        c.text = topic_names[slug]
        for m in p.findall('wp:postmeta', NS):
            if t(m, 'wp:meta_key') == '_yoast_wpseo_primary_category':
                p.remove(m)

    # Attachments: parent them to nothing, strip meta except the file path.
    for a in keep_attach.values():
        a.find('dc:creator', NS).text = 'Matt'
        a.find('wp:post_parent', NS).text = '0'
        for m in a.findall('wp:postmeta', NS):
            if t(m, 'wp:meta_key') not in ('_wp_attached_file', '_wp_attachment_image_alt'):
                a.remove(m)
        aid = t(a, 'wp:post_id')
        # Captions or descriptions that are only a phone number, and missing or phone-number alts.
        for path in ('content:encoded', 'excerpt:encoded'):
            el = a.find(path, NS)
            if el is not None and el.text and PHONE.fullmatch(el.text.strip()):
                el.text = ''
                stats['attachment_phone_text_removed'] += 1
        alts = [m for m in a.findall('wp:postmeta', NS) if t(m, 'wp:meta_key') == '_wp_attachment_image_alt']
        good = next((t(m, 'wp:meta_value') for m in alts if t(m, 'wp:meta_value').strip() and not PHONE.search(t(m, 'wp:meta_value'))), '')
        if aid not in alt_for:
            alt_for[aid] = good or used_by.get(aid, '')
            if not good:
                stats['attachment_alt_set'] += 1
        if aid in alt_for:
            for m in a.findall('wp:postmeta', NS):
                if t(m, 'wp:meta_key') == '_wp_attachment_image_alt':
                    a.remove(m)
            m = ET.SubElement(a, '{%s}postmeta' % NS['wp'])
            ET.SubElement(m, '{%s}meta_key' % NS['wp']).text = '_wp_attachment_image_alt'
            ET.SubElement(m, '{%s}meta_value' % NS['wp']).text = alt_for[aid]

    # Rebuild the channel: header elements, Matt as the only author, terms used by posts.
    used_cats = set()
    used_tags = set()
    for el in list(ch):
        tag = el.tag
        if tag == 'item':
            ch.remove(el)
        elif tag == '{%s}author' % NS['wp'] and t(el, 'wp:author_login') != 'Matt':
            ch.remove(el)
        elif tag == '{%s}category' % NS['wp'] and t(el, 'wp:category_nicename') not in used_cats:
            ch.remove(el)
        elif tag == '{%s}tag' % NS['wp'] and t(el, 'wp:tag_slug') not in used_tags:
            ch.remove(el)
        elif tag == '{%s}term' % NS['wp']:
            ch.remove(el)
    # The six topics, with their descriptions, before the items.
    first_item_pos = 0
    for slug, name, desc, _ in TOPICS:
        cat = ET.Element('{%s}category' % NS['wp'])
        ET.SubElement(cat, '{%s}term_id' % NS['wp']).text = str(900 + len(ch))
        ET.SubElement(cat, '{%s}category_nicename' % NS['wp']).text = slug
        ET.SubElement(cat, '{%s}category_parent' % NS['wp']).text = ''
        ET.SubElement(cat, '{%s}cat_name' % NS['wp']).text = name
        ET.SubElement(cat, '{%s}category_description' % NS['wp']).text = desc
        ch.append(cat)
    # Only attachments still used by the remaining posts.
    still = set()
    for p in posts:
        for m in p.findall('wp:postmeta', NS):
            if t(m, 'wp:meta_key') == '_thumbnail_id':
                still.add(t(m, 'wp:meta_value'))
        for u in set(UPLOAD.findall(t(p, 'content:encoded'))):
            base = SIZE.sub('', u)
            for cand in (base, u, base.replace('-scaled', '')):
                if attach_by_url.get(cand) is not None:
                    still.add(t(attach_by_url[cand], 'wp:post_id'))
                    break
    keep_attach = {k: v for k, v in keep_attach.items() if k in still}
    for a in keep_attach.values():
        ch.append(a)
    for p in posts:
        ch.append(p)
    tree.write(dst, encoding='UTF-8', xml_declaration=True)

    words = sum(len(BeautifulSoup(t(p, 'content:encoded'), 'html.parser').get_text(' ').split()) for p in posts)
    with open(report, 'w') as f:
        f.write('# Journal import: clean-up report\n\n')
        f.write(f'- Posts: {len(posts)} (published and scheduled), about {words:,} words\n')
        f.write(f'- Images carried with them: {len(keep_attach)} (featured images and images inside posts)\n')
        for k, v in sorted(stats.items()):
            f.write(f'- {k.replace("_", " ")}: {v:,}\n')
        f.write(f'- Meta descriptions filled from the post\'s first sentences: {len(missing_desc)}\n')
        f.write('\n## Topics\n\n')
        for slug, name, desc, _ in TOPICS:
            f.write(f'- **{name}** (/category/{slug}/): {topic_count[slug]} articles\n')
        f.write('\n## Duplicates and merges (the second address redirects to the first)\n\n')
        for keep, drop, added in merged_notes:
            if added is None:
                f.write(f'- Duplicate: `/{keep}/` kept; `/{drop}/` redirects to it\n')
            else:
                f.write(f'- Merged: `/{keep}/` kept; `/{drop}/` redirects to it. Sections added from the other article: {", ".join(added) if added else "none (it covered the same ground)"}\n')
        f.write('\n')
        for slug, d in missing_desc:
            f.write(f'  - `{slug}`: {d}\n')
    print(len(posts), 'posts,', len(keep_attach), 'attachments', dict(stats), dict(topic_count))
    import json, os
    json.dump(JOURNAL_REDIRECTS, open(os.path.join(os.path.dirname(__file__), '../../wordpress/plugins/nhh-core/data/journal-redirects.json'), 'w'), indent=1)


if __name__ == '__main__':
    main(*sys.argv[1:4])
