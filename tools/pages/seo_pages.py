"""Rebuild the current site's search landing pages (ground up construction, custom built
home cost, top custom home builders and so on) as theme patterns, using their own copy.

Input: the pages' HTML from the WordPress export, saved by `extract` below into
/tmp/seo/<slug>.html with /tmp/seo/meta.json (Yoast title, description, focus keyphrase).

What changes on the way:
- the layout uses the theme's sections (hero, cards, checklists, tables, FAQ) instead of
  the old page's own CSS;
- the old pages' stock and borrowed photos are left out; the hero uses NHH's own project
  photos and the gallery becomes the live project grid;
- links to the old site's addresses point at the new pages, and the phone number is (704) 966-0510;
- "owner-led" wording follows the current message: the project team leads each build and
  Matt is involved in every project.
"""
import json
import os
import re
import sys
from html import unescape

from bs4 import BeautifulSoup, NavigableString, Tag

sys.path.insert(0, os.path.dirname(__file__))
from blocks import *  # noqa: E402,F403

sys.path.insert(0, os.path.join(os.path.dirname(__file__), '../journal'))
from build_journal_wxr import OLD  # noqa: E402

SLUGS = {
    'build-on-your-lot-homes': 'services/build-on-your-lot.webp',
    'build-on-your-own-land': 'projects/whitewash-exterior.webp',
    'built-custom-homes': 'services/custom-homes.webp',
    'buying-a-custom-built-home': 'projects/water-edge-living.webp',
    'custom-builders-near-you': 'home/hero.webp',
    'custom-built-home-cost': 'projects/whitewash-kitchen.webp',
    'ground-up-construction': 'home/process.webp',
    'quality-custom-homes': 'projects/water-edge-kitchen.webp',
    'top-custom-home-builders': 'projects/whitewash-fireplace.webp',
    'top-luxury-home-builders-in-lake-norman': 'projects/water-edge-lake-room.webp',
}
SRC = '/tmp/seo'
TOWNS = [('Denver', '/denver-nc/'), ('Sherrills Ford', '/sherrills-ford-nc/'), ('Lincolnton', '/lincolnton-nc/'),
         ('Iron Station', '/iron-station-nc/'), ('Maiden', '/maiden-nc/'), ('Mooresville', '/mooresville-nc/'),
         ('Cornelius', '/cornelius-nc/'), ('Huntersville', '/huntersville-nc/'), ('Davidson', '/davidsonnc/'),
         ('Troutman', '/troutman-nc/'), ('Statesville', '/statesville-nc/'), ('Newton', '/newton-nc/'), ('Conover', '/conover-nc/'), ('Hickory', '/hickory-nc/'), ('Lake Hickory', '/lake-hickory/')]
SITE = re.compile(r'^https?://(www\.)?nexthorizonhomes\.com', re.I)
PHONE = re.compile(r'\(?\b704\)?[-. ]?\d{3}[-. ]\d{4}\b')
WORDING = [
    (re.compile(r'Owner-led, every project', re.I), 'Founder involved in every project'),
    (re.compile(r'Matt Phillips (?:personally )?leads every project', re.I), 'Our project team leads every build, and Matt Phillips is involved in every project'),
    (re.compile(r'Matt (?:personally )?leads every project', re.I), 'Our project team leads every build, and Matt is involved in every project'),
]


def fix_text(s):
    s = PHONE.sub('(704) 966-0510', s)
    for rx, rep in WORDING:
        s = rx.sub(rep, s)
    return s


def inline_html(tag):
    """Text of a tag with its inline links (made relative and mapped), bold and italics kept."""
    out = []
    for node in tag.children:
        if isinstance(node, NavigableString):
            out.append(E(str(node)))
        elif node.name == 'a' and node.get('href'):
            href = node['href'].strip()
            if href.startswith('tel:'):
                href = 'tel:+17049660510'
            href = SITE.sub('', href) or '/'
            key = href.split('#')[0].split('?')[0].strip('/')
            if href.startswith('/') and key in OLD and key not in SLUGS:
                href = OLD[key]
            ext = '' if href.startswith(('/', '#', 'tel:', 'mailto:')) else ' target="_blank" rel="noopener"'
            out.append(f'<a href="{E(href)}"{ext}>{inline_html(node)}</a>')
        elif node.name in ('strong', 'b'):
            out.append(f'<strong>{inline_html(node)}</strong>')
        elif node.name in ('em', 'i'):
            out.append(f'<em>{inline_html(node)}</em>')
        elif node.name == 'br':
            out.append('<br>')
        elif isinstance(node, Tag):
            out.append(inline_html(node))
    return fix_text(re.sub(r'\s+', ' ', ''.join(out)).strip())


def linearize(html):
    """The page as a flat list of (kind, value) in reading order."""
    soup = BeautifulSoup(html, 'html.parser')
    for t in soup.find_all(['nav', 'iframe', 'img', 'figure', 'svg', 'form', 'button']):
        t.decompose()
    seq = []

    def walk(node):
        for ch in list(node.children):
            if isinstance(ch, NavigableString):
                for chunk in re.split(r'\n\s*\n', str(ch)):
                    txt = re.sub(r'\s+', ' ', chunk).strip()
                    if txt and not re.match(r'^(Icon-|&nbsp;)', txt):
                        seq.append(('text', fix_text(E(txt))))
                continue
            if not isinstance(ch, Tag):
                continue
            n = ch.name
            if n in ('h1', 'h2', 'h3', 'h4'):
                seq.append((n, fix_text(unescape(ch.get_text(' ', strip=True)))))
            elif n == 'p':
                h = inline_html(ch)
                if h and not re.match(r'^📍', ch.get_text(strip=True)):
                    seq.append(('p', h))
            elif n in ('ul', 'ol'):
                items = [inline_html(li) for li in ch.find_all('li', recursive=False)]
                items = [i for i in items if i]
                if items:
                    seq.append(('ul', items))
            elif n == 'table':
                rows = []
                for tr in ch.find_all('tr'):
                    rows.append([(c.name, inline_html(c)) for c in tr.find_all(['th', 'td'])])
                seq.append(('table', rows))
            elif n == 'details':
                q = ch.find('summary')
                qt = fix_text(unescape(q.get_text(' ', strip=True))) if q else ''
                if q:
                    q.decompose()
                ans = ' '.join(inline_html(p) for p in ch.find_all('p')) or inline_html(ch)
                seq.append(('faq', (qt, ans)))
            elif n == 'a':
                continue  # Buttons and social icons.
            elif n in ('header', 'section', 'div', 'span', 'article', 'main', 'aside', 'summary', 'strong', 'b', 'em'):
                walk(ch)
    walk(soup)
    return seq


def sectionize(seq):
    hero = {'h1': '', 'texts': [], 'stats': []}
    sections, cur = [], None
    for kind, val in seq:
        if kind == 'h1':
            hero['h1'] = val
            continue
        if kind == 'h2':
            cur = {'h2': val, 'intro': [], 'items': [], 'lists': [], 'tables': [], 'faqs': [], 'sub': []}
            sections.append(cur)
            continue
        if cur is None:
            if kind in ('p', 'text') and hero['h1']:
                hero['texts'].append(val)
            elif kind == 'ul':
                hero['stats'] += val
            continue
        if kind in ('h3', 'h4'):
            cur['items'].append([val, []])
        elif kind in ('p', 'text'):
            if re.fullmatch(r'0?\d{1,2}\.?', re.sub('<[^>]+>', '', val)):
                continue  # Step numbers drawn by the old CSS.
            if cur['items']:
                cur['items'][-1][1].append(val)
            else:
                cur['intro'].append(val)
        elif kind == 'ul':
            if cur['items']:
                cur['items'][-1][1].append(val)
            else:
                cur['lists'].append(val)
        elif kind == 'table':
            cur['tables'].append(val)
        elif kind == 'faq':
            cur['faqs'].append(val)
    for sec in sections:
        tidy(sec)
    return hero, sections


def is_label(t):
    if not isinstance(t, str):
        return False
    plain = re.sub('<[^>]+>', '', unescape(t)).strip()
    return len(plain) < 70 and not re.search(r'[.?!:]$', plain)


def tidy(sec):
    # Flattened table: header cells came through as empty headings, the cells as texts.
    heads = []
    for t, b in sec['items']:
        if b and not heads:
            break
        heads.append(t)
        if b:
            break
    if len(heads) >= 2 and sec['items'] and len(sec['items']) == len(heads):
        cells = [x for x in sec['items'][-1][1] if isinstance(x, str)]
        n = len(heads)
        if cells and len(cells) % n == 0:
            rows = [[('th', E(x)) for x in heads]] + [[('td', c) for c in cells[i:i + n]] for i in range(0, len(cells), n)]
            sec['tables'].append(rows)
            sec['items'] = []
            return
    # Elementor icon boxes: a short label line followed by its text.
    if not sec['items'] and len(sec['intro']) >= 3:
        intro, items, i = [], [], 0
        texts = sec['intro']
        while i < len(texts):
            if i + 1 < len(texts) and is_label(texts[i]) and not is_label(texts[i + 1]) and (items or i > 0 or len(texts) % 2 == 0):
                items.append([unescape(re.sub('<[^>]+>', '', texts[i])), [texts[i + 1]]])
                i += 2
            else:
                (items[-1][1] if items else intro).append(texts[i])
                i += 1
        if len(items) >= 2:
            sec['intro'], sec['items'] = intro, items
    # A stray label at the end of a section (an eyebrow for the next one).
    if sec['items'] and sec['items'][-1][1] and is_label(sec['items'][-1][1][-1]) and len(sec['items'][-1][1]) > 1:
        sec['items'][-1][1].pop()
    elif sec['intro'] and len(sec['intro']) > 1 and is_label(sec['intro'][-1]):
        sec['intro'].pop()


def table_block(rows):
    head = rows[0] if rows and all(t == 'th' for t, _ in rows[0]) else None
    body = rows[1:] if head else rows
    th = ''.join(f'<th>{c}</th>' for _, c in head) if head else ''
    trs = ''.join('<tr>' + ''.join(f'<td>{c}</td>' for _, c in r) + '</tr>' for r in body)
    return ('<!-- wp:table {"className":"nhh-table"} -->\n<figure class="wp-block-table nhh-table"><table>'
            + (f'<thead><tr>{th}</tr></thead>' if th else '') + f'<tbody>{trs}</tbody></table></figure>\n<!-- /wp:table -->')


def item_text(parts):
    out = []
    for x in parts:
        out.append(checklist(x) if isinstance(x, list) else p(x))
    return '\n\n'.join(out)


def card_row(entries, per_row, numbered=False):
    rows = []
    for i in range(0, len(entries), per_row):
        cols = []
        for j, (title, parts) in enumerate(entries[i:i + per_row], i + 1):
            num = f'<!-- wp:paragraph {{"className":"nhh-step__num"}} -->\n<p class="nhh-step__num">{j:02d}</p>\n<!-- /wp:paragraph -->\n\n' if numbered else ''
            t = re.sub(r'^\d+\.\s*', '', title)
            cols.append('<!-- wp:column {"className":"nhh-card"} -->\n<div class="wp-block-column nhh-card">' + num + h(3, t, 'title') + '\n\n' + item_text(parts) + '</div>\n<!-- /wp:column -->')
        while len(cols) < per_row:
            cols.append('<!-- wp:column -->\n<div class="wp-block-column"></div>\n<!-- /wp:column -->')
        rows.append('<!-- wp:columns {"className":"nhh-card-row","style":{"spacing":{"blockGap":{"left":"24px","top":"24px"},"margin":{"top":"24px"}}}} -->\n'
                    '<div class="wp-block-columns nhh-card-row" style="margin-top:24px">' + '\n\n'.join(cols) + '</div>\n<!-- /wp:columns -->')
    return rows


def render(slug, hero, sections, meta):
    out = []
    lead_text = hero['texts'][0] if hero['texts'] else ''
    eyebrow_text = {
        'build-on-your-lot-homes': 'Build on your lot', 'build-on-your-own-land': 'Build on your own land',
        'built-custom-homes': 'Custom homes', 'buying-a-custom-built-home': 'Buying a custom home',
        'custom-builders-near-you': 'Custom builders near you', 'custom-built-home-cost': 'Custom home cost',
        'ground-up-construction': 'Ground up construction', 'quality-custom-homes': 'Quality custom homes',
        'top-custom-home-builders': 'Choosing a builder', 'top-luxury-home-builders-in-lake-norman': 'Luxury home builders',
    }[slug]
    out.append(cover_hero(SLUGS[slug], hero['h1'], eyebrow_text, hero['h1'],
                          unescape(re.sub('<[^>]+>', '', lead_text)),
                          [('Tell us about your project', '#inquiry'), ('Call (704) 966-0510', 'tel:+17049660510')]))
    out.append(proof_strip([('award', '22+ years building around Lake Norman'), ('shield', 'Veteran-owned'),
                            ('users', 'Founder involved in every project'), ('lot', 'Lincoln, Catawba, Iredell &amp; Mecklenburg counties')]))
    for extra in [t for t in hero['texts'][1:] if 'Yrs' not in t][:1]:
        out.append(band([p(extra, '{"className":"nhh-measure"}', 'nhh-measure')], top='48px', bottom='0px'))
    warm = False
    for s in sections:
        h2t = s['h2']
        if re.search(r'related blog', h2t, re.I):
            out.append('<!-- wp:pattern {"slug":"nhh/journal-latest"} /-->')
            continue
        if re.match(r'(ready to|let.s talk|start your|get started)', h2t, re.I) and not s['items'] and not s['faqs']:
            continue  # The inquiry section at the end does this job.
        if s['faqs']:
            out.append(faq(h2t, s['faqs']))
            continue
        if re.search(r'read .*7 steps|free guide', h2t, re.I):
            continue  # Download of the 7-step PDF: added back once the PDF moves to the new site.
        if not (s['intro'] or s['items'] or s['lists'] or s['tables']):
            continue
        if s['items'] and not any(b for _, b in s['items']) and re.search(r'for you if|is this you|right for you', h2t, re.I):
            body = [h(2, h2t)] + [p(x) for x in s['intro']] + ['<!-- wp:group {"className":"nhh-two-col-list","layout":{"type":"default"}} -->\n<div class="wp-block-group nhh-two-col-list">' + checklist([E(t) for t, _ in s['items']]) + '</div>\n<!-- /wp:group -->']
            warm = not warm
            out.append(band(body, warm))
            continue
        if s['items'] and not any(b for _, b in s['items']):
            steps = ''.join(f'<!-- wp:list-item -->\n<li>{E(re.sub(r"^\d+\.\s*", "", t))}</li>\n<!-- /wp:list-item -->' for t, _ in s['items'])
            body = [h(2, h2t)] + [p(x) for x in s['intro']] + [
                '<!-- wp:list {"ordered":true,"className":"nhh-next-steps"} -->\n<ol class="wp-block-list nhh-next-steps">' + steps + '</ol>\n<!-- /wp:list -->',
                p('<a href="/process/">See how each step works</a>', '{"className":"is-style-arrow-link"}', 'is-style-arrow-link')]
            warm = not warm
            out.append(band(body, warm))
            continue
        if re.search(r'gallery|recent .*(construction|homes|builds|work)|our work|homes we.ve built|see what we build|craftsmanship behind|built with care|built for recent|see custom homes|see what your local', h2t, re.I):
            out.append(projects(h2t, 'Completed homes and renovations by Next Horizon Homes.', 'custom-home'))
            continue
        if re.search(r'where we build|locations|how close|areas we serve|service area', h2t, re.I):
            links = ', '.join(f'<a href="{u}">{n}</a>' for n, u in TOWNS[:-1]) + f' and <a href="{TOWNS[-1][1]}">{TOWNS[-1][0]}</a>'
            body = [h(2, h2t)] + [p(x) for x in s['intro'][:2]] + [p(f'We build in {links}. <a href="/service-areas/">See the service area map</a>.')]
            warm = not warm
            out.append(band(body, warm))
            continue
        body = [h(2, h2t)] + [p(x) for x in s['intro']]
        for lst in s['lists']:
            body.append('<!-- wp:group {"className":"nhh-two-col-list","layout":{"type":"default"}} -->\n<div class="wp-block-group nhh-two-col-list">' + checklist(lst) + '</div>\n<!-- /wp:group -->')
        for t in s['tables']:
            body.append(table_block(t))
        if s['items']:
            numbered = bool(re.search(r'process|journey|step|path|how .* works|what to expect', h2t, re.I)) or any(re.match(r'^\d+\.', t) for t, _ in s['items'])
            per = 3 if len(s['items']) % 3 == 0 or len(s['items']) > 4 else 2
            body += card_row(s['items'], per, numbered)
        warm = not warm
        out.append(band(body, warm))
    return pattern(meta['title'], f'nhh/seo-{slug}', f'Search landing page: {meta["title"]}, with the current site copy.', out)


if __name__ == '__main__':
    metas = json.load(open(os.path.join(SRC, 'meta.json')))
    for slug in SLUGS:
        hero, sections = sectionize(linearize(open(os.path.join(SRC, slug + '.html')).read()))
        body = render(slug, hero, sections, metas[slug])
        open(os.path.join(PATTERNS, f'seo-{slug}.php'), 'w').write(body)
        print(slug, '| h1:', hero['h1'][:50], '| sections:', [s['h2'][:28] for s in sections])
    # Page list for the plugin: slug, title, pattern, Yoast title, description, focus keyphrase.
    rows = [{'slug': s, 'title': unescape(metas[s]['title']).split(' | ')[0], 'pattern': f'nhh/seo-{s}',
             'ytitle': metas[s]['ytitle'], 'ydesc': metas[s]['ydesc'], 'focus': metas[s]['focus']} for s in SLUGS]
    json.dump(rows, open(os.path.join(os.path.dirname(__file__), '../../wordpress/plugins/nhh-core/data/seo-pages.json'), 'w'), indent=1)
