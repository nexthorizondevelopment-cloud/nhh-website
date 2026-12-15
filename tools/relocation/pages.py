#!/usr/bin/env python3
"""Writes the theme patterns for /relocation/ and its two guide pages from data.py."""
import os, sys
sys.path.insert(0, os.path.join(os.path.dirname(__file__), '../pages'))
from blocks import *          # noqa: F401,F403
from data import *            # noqa: F401,F403

OUT = os.path.join(os.path.dirname(__file__), '../../wordpress/themes/nhh-theme/patterns')
COVER = "<?php echo esc_url( get_theme_file_uri( 'assets/images/guides/%s-relocation-cover.webp' ) ); ?>"


def html_(x):
    return '<!-- wp:html -->\n' + x + '\n<!-- /wp:html -->'


def table(head, rows, cls='', caption=''):
    th = ''.join(f'<th>{h}</th>' for h in head)
    tb = ''.join('<tr>' + ''.join(f'<td data-label="{E(hd)}">{c}</td>' for hd, c in zip(head, r)) + '</tr>' for r in rows)
    cap = f'<p class="nhh-reloc-table__note">{caption}</p>' if caption else ''
    return html_(f'<div class="nhh-reloc-table {cls}"><table><thead><tr>{th}</tr></thead><tbody>{tb}</tbody></table></div>{cap}')


def wide_photo(file, alt, caption, ratio='21/9'):
    import json as _j
    a = {'sizeSlug': 'full', 'linkDestination': 'none', 'align': 'wide', 'aspectRatio': ratio, 'scale': 'cover', 'className': 'nhh-reloc-photo'}
    url = f"<?php echo esc_url( get_theme_file_uri( 'assets/images/{file}' ) ); ?>"
    return (f'<!-- wp:image {_j.dumps(a)} -->\n<figure class="wp-block-image alignwide size-full nhh-reloc-photo"><img src="{url}" alt="{E(alt)}" '
            f'style="aspect-ratio:{ratio};object-fit:cover" loading="lazy"/><figcaption class="wp-element-caption">{E(caption)}</figcaption></figure>\n<!-- /wp:image -->')


def quote_band(file, alt, quote, facts=(), credit=''):
    url = f"<?php echo esc_url( get_theme_file_uri( 'assets/images/{file}' ) ); ?>"
    fx = ''.join(f'<div><strong>{E(a)}</strong><span>{E(b)}</span></div>' for a, b in facts)
    inner = (f'<!-- wp:paragraph {{"className":"is-style-eyebrow","textColor":"surface-page"}} -->\n<p class="is-style-eyebrow has-surface-page-color has-text-color">Life on the lake</p>\n<!-- /wp:paragraph -->\n\n'
             f'<!-- wp:paragraph {{"className":"nhh-reloc-quote"}} -->\n<p class="nhh-reloc-quote">{quote}</p>\n<!-- /wp:paragraph -->'
             + (('\n\n' + html_(f'<div class="nhh-reloc-facts">{fx}</div>')) if facts else '')
             + (f'\n\n<!-- wp:paragraph {{"className":"nhh-reloc-credit"}} -->\n<p class="nhh-reloc-credit">{E(credit)}</p>\n<!-- /wp:paragraph -->' if credit else ''))
    grad = 'linear-gradient(180deg,rgba(15,58,82,0.05) 0%,rgba(15,58,82,0.35) 45%,rgba(15,58,82,0.92) 100%)'
    return (f'<!-- wp:cover {{"url":"{url}","alt":"{E(alt)}","dimRatio":100,"customGradient":"{grad}","isUserOverlayColor":true,"minHeight":80,"minHeightUnit":"vh","contentPosition":"bottom left","isDark":true,"align":"full","className":"nhh-reloc-band","layout":{{"type":"constrained","contentSize":"1100px"}}}} -->\n'
            f'<div class="wp-block-cover alignfull is-dark nhh-reloc-band has-custom-content-position is-position-bottom-left" style="min-height:80vh">'
            f'<img class="wp-block-cover__image-background" alt="{E(alt)}" src="{url}" data-object-fit="cover"/>'
            f'<span aria-hidden="true" class="wp-block-cover__background has-background-dim-100 has-background-dim wp-block-cover__gradient-background has-background-gradient" style="background:{grad}"></span>'
            '<div class="wp-block-cover__inner-container">' + inner + '</div></div>\n<!-- /wp:cover -->')


def bars(rows):
    rows = sorted(rows, key=lambda r: int(r[4].split('about ')[1].split()[0]))
    out = ''.join(f'<div class="nhh-reloc-bar"><span>{r[0]}</span><i style="--w:{int(r[4].split("about ")[1].split()[0]) / 90 * 100:.0f}%"></i><em>{r[4].split("about ")[1]} · {r[4].split(",")[0]}</em></div>' for r in rows)
    return html_(f'<div class="nhh-reloc-bars" role="list">{out}</div>')


GROUPS = {
    'lake-norman': [
        ('The east shore and north Mecklenburg', ('Mooresville', 'Cornelius', 'Davidson', 'Huntersville'), ('relocation/pub-mooresville-main-street.webp', 'Main Street and the historic rail depot in downtown Mooresville', 'Main Street and the rail depot, Mooresville. Photo: Cdtew, CC BY-SA 3.0, via Wikimedia Commons.')),
        ('The west shore', ('Denver', 'Sherrills Ford', 'Iron Station'), ('relocation/pub-lake-norman-governors-island.webp', 'Aerial view of Governors Island on Lake Norman', 'Governors Island on Lake Norman, Denver. Photo: Christopher Sheridan, CC BY-SA 4.0, via Wikimedia Commons.')),
        ('North of the lake and inland', ('Troutman', 'Lincolnton', 'Statesville', 'Stanley'), ('home/hero.webp', 'White farmhouse custom home on a wide lawn', 'Our NC-27 custom home in Iron Station.')),
    ],
}
FACTS = {
    'lake-norman': [('Mountain Creek Park', '606 acres in Sherrills Ford.'), ('Mazeppa Park', '163 acres in Mooresville, with trails for biking.'),
                    ('Rock Springs Nature Preserve', 'Trails and a playground in Denver.'), ('Lake Norman State Park', 'At the quiet north end of the lake, in Troutman.')],
    'lake-hickory': [('The SALT Block', 'Hickory Museum of Art, Catawba Science Center and the Western Piedmont Symphony.'),
                     ('105 miles of shoreline', 'On a lake of nearly 4,223 acres.'), ('Two full hospitals', 'Frye Regional and Catawba Valley, in Hickory.')],
}


def form_card(key, g):
    img = ('<!-- wp:image {"sizeSlug":"full","className":"nhh-hero-guide__cover"} -->\n<figure class="wp-block-image size-full nhh-hero-guide__cover">'
           f'<img src="{COVER % key}" alt="Cover of {E(g["title"])}, the free Next Horizon Homes relocation guide" width="612" height="792"/></figure>\n<!-- /wp:image -->')
    pages = 12 if key == 'lake-norman' else 8
    top = ('<!-- wp:group {"className":"nhh-hero-guide__top","layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"center"}} -->\n'
           '<div class="wp-block-group nhh-hero-guide__top">' + img
           + '<!-- wp:group {"layout":{"type":"default"}} -->\n<div class="wp-block-group">'
           + p('Free relocation guide (PDF)', cls='nhh-lp-guide-kicker')
           + p(E(f'Get the full {g["name"]} guide'), cls='nhh-guide-offer__title')
           + p(E(f'{pages} pages on the towns, schools, taxes and land, with a checklist for buying a lot. Free.'), cls='nhh-hero-guide__sub')
           + '</div>\n<!-- /wp:group --></div>\n<!-- /wp:group -->')
    return top + '\n\n' + f'<!-- wp:shortcode -->\n[nhh_relocation_form guide="{key}"]\n<!-- /wp:shortcode -->'


def intro_with_form(key, g, paras):
    left = [eyebrow(f'{g["name"]} relocation guide'), h(2, f'What to know before you move to {g["name"]}')] + [p(x) for x in paras]
    cols = ('<!-- wp:columns {"verticalAlignment":"top","className":"nhh-hero-guide","style":{"spacing":{"blockGap":{"left":"64px","top":"32px"}}}} -->\n'
            '<div class="wp-block-columns are-vertically-aligned-top nhh-hero-guide">'
            '<!-- wp:column {"verticalAlignment":"top","width":"56%"} -->\n<div class="wp-block-column is-vertically-aligned-top" style="flex-basis:56%">' + '\n\n'.join(left) + '</div>\n<!-- /wp:column -->\n\n'
            '<!-- wp:column {"verticalAlignment":"top","width":"44%","anchor":"guide","className":"nhh-lp-form-card nhh-hero-guide__card"} -->\n'
            '<div id="guide" class="wp-block-column is-vertically-aligned-top nhh-lp-form-card nhh-hero-guide__card" style="flex-basis:44%">' + form_card(key, g) + '</div>\n<!-- /wp:column --></div>\n<!-- /wp:columns -->')
    return band([cols])


def items_row(entries, per_row=2):
    rows = []
    for i in range(0, len(entries), per_row):
        cols = ['<!-- wp:column -->\n<div class="wp-block-column">' + h(3, t, 'title') + '\n\n' + p(x) + '</div>\n<!-- /wp:column -->' for t, x in entries[i:i + per_row]]
        while len(cols) < per_row:
            cols.append('<!-- wp:column -->\n<div class="wp-block-column"></div>\n<!-- /wp:column -->')
        rows.append('<!-- wp:columns {"style":{"spacing":{"blockGap":{"left":"48px","top":"8px"},"margin":{"top":"32px"}}}} -->\n<div class="wp-block-columns" style="margin-top:32px">' + '\n\n'.join(cols) + '</div>\n<!-- /wp:columns -->')
    return '\n\n'.join(rows)


def town_text(name, url, text):
    more = f' <a href="{url}">More about {E(name if name != "The shoreline" else "building on Lake Hickory")}</a>' if url else ''
    return text.replace("'", '&#8217;') + more


def guide_page(key, g):
    welcome = ['People move here for the water, the space and the drive to Charlotte. Then they find out how different two towns ten minutes apart can be: different counties, school districts, tax rates and lake rules.'] + g['intro']
    secs = []
    if g['hero']:
        secs.append(cover_hero(g['hero'], g['hero_alt'], 'Relocation guide', g['h1'],
                               'A local builder\'s guide to the towns, the lake, the schools and the land, from a team that has built and renovated homes here since 2003.',
                               [('Get the free guide', '#guide'), ('Talk to us about your move', '#inquiry')]))
        secs.append('<!-- wp:group {"layout":{"type":"constrained","contentSize":"1240px"},"style":{"spacing":{"padding":{"top":"24px"}}}} -->\n<div class="wp-block-group" style="padding-top:24px"><!-- wp:nhh/breadcrumbs /--></div>\n<!-- /wp:group -->')
    else:
        secs.append(cover_hero('relocation/canva-blue-ridge.webp', 'The Blue Ridge Mountains at dusk', 'Relocation guide', g['h1'],
                               'A local builder\'s guide to the towns, the lake, the schools and the land, from a team that has built and renovated homes here since 2003.',
                               [('Get the free guide', '#guide'), ('Talk to us about your move', '#inquiry')]))
        secs.append('<!-- wp:group {"layout":{"type":"constrained","contentSize":"1240px"},"style":{"spacing":{"padding":{"top":"24px"}}}} -->\n<div class="wp-block-group" style="padding-top:24px"><!-- wp:nhh/breadcrumbs /--></div>\n<!-- /wp:group -->')
    secs.append(intro_with_form(key, g, welcome))
    rows = [list(r) for r in g['glance']]
    secs.append(band([eyebrow('At a glance'), h(2, f'{g["name"]} towns, schools and hospitals'),
                      table(['Town', 'County', 'Public schools', 'Nearest hospital', 'To Charlotte airport'], rows, 'nhh-reloc-table--glance', DRIVE_NOTE)], warm=True))
    tw = {t[0]: t for t in g['towns']}
    if key in GROUPS:
        for i, (title, names, ph) in enumerate(GROUPS[key], 1):
            secs.append(band([eyebrow(f'Where to live · {i}'), h(2, title), wide_photo(*ph)]
                             + [items_row([(n, town_text(*tw[n])) for n in names])], warm=False))
    else:
        secs.append(band([eyebrow('Where to live'), h(2, 'The towns'), wide_photo('relocation/pub-hickory-municipal.webp', 'Hickory Municipal Building in downtown Hickory', 'Hickory Municipal Building, downtown Hickory. Photo: Tylerg, CC BY-SA 3.0, via Wikimedia Commons.')]
                         + [items_row([(n, town_text(n, u, t)) for n, u, t in g['towns']])]))
    secs.append(quote_band('relocation/canva-lake-norman-sunset.webp' if key == 'lake-norman' else 'life/family-dock-sunset.webp', 'Sunset over the lake from a dock',
                           ('&#8220;People move here for the water, the space and the drive to Charlotte.&#8221;' if key == 'lake-norman'
                            else '&#8220;A lake lot can answer to a county, a city or town, the state and Duke Energy all at once.&#8221;'),
                           FACTS[key], 'Lake Norman at sunset. Licensed stock photo via Canva.' if key == 'lake-norman' else 'Lifestyle photo: licensed stock image.'))
    trows = [[c, TAX[c][0], TAX[c][1], t, f'<a href="{TAX[c][2]}" rel="noopener">{TAX[c][3]}</a>'] for c, t in g['tax']]
    tax = [eyebrow('Taxes and cost of living'), h(2, 'Property, income and sales tax'), p(TAX_INTRO),
           table(['County', '2026-27 rate per $100', 'County tax on a $1,000,000 home', 'Towns in this guide', 'Source'], trows, 'nhh-reloc-table--tax',
                 TAX_TOWN if key == 'lake-norman' else ''),
           p(INCOME)] + ([p(SALES)] if g['sales'] else []) + [p(f'<em>{TAX_NOTE}</em>')]
    secs.append(band(tax, warm=True))
    secs.append(band([eyebrow('Getting around'), h(2, 'The Charlotte connection'), wide_photo('relocation/canva-uptown-charlotte.webp', 'Uptown Charlotte skyline at dusk', 'Uptown Charlotte at dusk. Licensed stock photo via Canva.'), lead(g['charlotte']), bars(g['glance']),
                      p('Drive times to the airport terminal without traffic.', cls='nhh-reloc-table__note')] + [p(x) for x in ROADS]))
    land = [eyebrow('Finding land and building'), h(2, 'Check these before you make an offer'), p(LAND_INTRO),
            '<!-- wp:list {"ordered":true,"className":"nhh-steps"} -->\n<ol class="wp-block-list nhh-steps">'
            + ''.join(f'<!-- wp:list-item -->\n<li><strong>{a}</strong> {b}</li>\n<!-- /wp:list-item -->' for a, b in LAND) + '</ol>\n<!-- /wp:list -->',
            p(LAND_MORE),
            ]
    secs.append(band(land, warm=True))
    secs.append(lifestyle_split('life/grandparents-kitchen.webp' if key == 'lake-norman' else 'life/family-kitchen.webp', 'A family cooking together in a kitchen',
                                'Building or renovating from out of state?', [OUT_OF_STATE.replace('<b>Building from out of state.</b> ', ''),
                                'We have built and renovated homes from Lake Norman to Lake Hickory since 2003, and our office is in Denver.'],
                                eyebrow_text='How we can help', btns=[('Get the free guide', '#guide'), ('About Design & Discovery', '/preconstruction/')]))
    src = ''.join(f'<li><a href="{u}" rel="noopener">{E(t)}</a></li>' if u else f'<li>{E(t)}</li>' for t, u in g['sources'] + COMMON_SOURCES)
    secs.append(band([h(3, 'Sources', 'title'),
                      p(f'Checked {CHECKED}. Tax rate sources are linked in the tax table. Town facts come from our town pages, which list their own sources. Schools, taxes and rules change: confirm them for the exact address.', cls='has-caption-font-size'),
                      html_(f'<ul class="nhh-reloc-sources">{src}</ul>'),
                      p(('Photo credits: ' + ('Mooresville Main Street by Cdtew (CC BY-SA 3.0) and Governors Island by Christopher Sheridan (CC BY-SA 4.0), via <a href="https://commons.wikimedia.org" rel="noopener">Wikimedia Commons</a>; Lake Norman sunset and Uptown Charlotte, licensed stock via Canva; other lifestyle photos are licensed stock; project photos are homes by Next Horizon Homes.' if key == 'lake-norman' else
                         'Hickory Municipal Building by Tylerg (CC BY-SA 3.0), via <a href="https://commons.wikimedia.org" rel="noopener">Wikimedia Commons</a>; Blue Ridge Mountains and Uptown Charlotte, licensed stock via Canva; other lifestyle photos are licensed stock; project photos are homes by Next Horizon Homes.')), cls='has-caption-font-size')], top='24px'))
    return pattern(f'Relocation guide: {g["name"]}', f'nhh/relocation-{key}',
                   f'/relocation/{key}/ (0.6.74): {g["name"]} relocation guide page with the PDF download form. Copy approved by Matt, December 15, 2026.', secs)


def hub():
    paras = ['People move here for the water, the space and the drive to Charlotte. Then they find out how different two towns ten minutes apart can be: different counties, school districts, tax rates and lake rules.',
             'These guides cover the towns we work in from Lake Norman to Lake Hickory, how far each one is from Charlotte\'s airport, and what to know before you buy land or a house to renovate. We wrote them for families planning a move, especially those building or renovating from out of state.']
    secs = [header('Relocation guides', 'Moving to Lake Norman or Lake Hickory',
                   ['A local builder\'s guide to the towns, the lakes, the schools and the land, from a team that has built and renovated homes here since 2003.'],
                   [('Lake Norman guide', '/relocation/lake-norman/'), ('Lake Hickory guide', '/relocation/lake-hickory/')])]
    cards = []
    for key, g in GUIDES.items():
        img = ('<!-- wp:image {"sizeSlug":"full","className":"nhh-reloc-card__cover"} -->\n<figure class="wp-block-image size-full nhh-reloc-card__cover">'
               f'<a href="/relocation/{key}/"><img src="{COVER % key}" alt="Cover of {E(g["title"])}" width="612" height="792" loading="lazy"/></a></figure>\n<!-- /wp:image -->')
        body = (img + h(3, g['h1'], 'title') + '\n\n' + p(E(g['subtitle'])) + '\n\n'
                + p(f'<a href="/relocation/{key}/">Read the {g["name"]} guide</a>', '{"className":"is-style-arrow-link"}', 'is-style-arrow-link'))
        cards.append('<!-- wp:column {"className":"nhh-reloc-card"} -->\n<div class="wp-block-column nhh-reloc-card">' + body + '</div>\n<!-- /wp:column -->')
    row = ('<!-- wp:columns {"style":{"spacing":{"blockGap":{"left":"48px","top":"40px"},"margin":{"top":"32px"}}}} -->\n<div class="wp-block-columns" style="margin-top:32px">'
           + '\n\n'.join(cards) + '</div>\n<!-- /wp:columns -->')
    secs.append(band([p(paras[0]), p(paras[1]), row], warm=True))
    secs.append(band([h(2, 'Building or renovating from out of state?'), p(OUT_OF_STATE.replace('<b>Building from out of state.</b> ', '')),
                      buttons([('Talk to us about your move', '#inquiry')])]))
    return pattern('Relocation guides hub', 'nhh/relocation',
                   '/relocation/ (0.6.74): hub linking the Lake Norman and Lake Hickory relocation guides. Copy approved by Matt, December 15, 2026.', secs)


open(os.path.join(OUT, 'relocation.php'), 'w').write(hub())
for k, g in GUIDES.items():
    open(os.path.join(OUT, f'relocation-{k}.php'), 'w').write(guide_page(k, g))
print('ok')


# ---------------------------------------------------------------- teaser (0.6.75)
def teaser(which=None):
    """Navy band with the guide cover(s) fanned beside a short pitch. which: None (both), 'lake-norman', 'lake-hickory'."""
    keys = [which] if which else ['lake-norman', 'lake-hickory']
    covers = ''.join(
        f'<a class="nhh-reloc-teaser__cover nhh-reloc-teaser__cover--{i}" href="/relocation/{k}/">'
        f'<img src="{COVER % k}" alt="Cover of {E(GUIDES[k]["title"])}" width="612" height="792" loading="lazy"/></a>'
        for i, k in enumerate(keys))
    if which:
        g = GUIDES[which]
        head = f'Moving to {g["name"]}?'
        sub = (f'Our free {g["name"]} relocation guide covers the towns, schools, hospitals, taxes and the drive to Charlotte, '
               'with a checklist for buying a lot. Written by a builder who has worked here since 2003.')
        btns = [('Get the free guide', f'/relocation/{which}/#guide')]
    else:
        head = 'Moving to Lake Norman or Lake Hickory?'
        sub = ('Two free relocation guides from a local builder: the towns, schools, hospitals, taxes and the drive to Charlotte, '
               'with a checklist for buying a lot.')
        btns = [('Lake Norman guide', '/relocation/lake-norman/'), ('Lake Hickory guide', '/relocation/lake-hickory/')]
    b = ''.join(f'<a class="wp-element-button nhh-reloc-teaser__btn{" is-ghost" if i else ""}" href="{u}">{E(t)}</a>' for i, (t, u) in enumerate(btns))
    inner = (f'<div class="nhh-reloc-teaser{" is-single" if which else ""}"><div class="nhh-reloc-teaser__text">'
             f'<p class="nhh-reloc-teaser__kicker">Free relocation guide{"" if which else "s"} · PDF</p>'
             f'<h2 class="nhh-reloc-teaser__title">{E(head)}</h2><p class="nhh-reloc-teaser__sub">{E(sub)}</p>'
             f'<div class="nhh-reloc-teaser__btns">{b}</div></div><div class="nhh-reloc-teaser__covers">{covers}</div></div>')
    return ('<!-- wp:group {"align":"full","className":"nhh-reloc-teaser-band","layout":{"type":"constrained","contentSize":"1240px"}} -->\n'
            '<div class="wp-block-group alignfull nhh-reloc-teaser-band">' + html_(inner) + '</div>\n<!-- /wp:group -->')


for _k in (None, 'lake-norman', 'lake-hickory'):
    _slug = 'relocation-teaser' + (f'-{_k}' if _k else '')
    _title = 'Relocation guide teaser' + (f': {GUIDES[_k]["name"]}' if _k else ': both guides')
    open(os.path.join(OUT, f'{_slug}.php'), 'w').write(
        f"<?php\n/**\n * Title: {_title}\n * Slug: nhh/{_slug}\n * Categories: nhh-sections\n"
        f" * Description: Promo band linking to the relocation guide{'s' if not _k else ''} (0.6.75).\n *\n * @package NHH_Theme\n */\n?>\n" + teaser(_k) + '\n')
print('teasers ok')


# ---------------------------------------------------------------- small teaser card (0.6.76)
def mini():
    covers = ''.join(f'<img class="nhh-reloc-mini__cover nhh-reloc-mini__cover--{i}" src="{COVER.replace("-relocation-cover.webp", "-relocation-cover-480w.webp") % k}" alt="" width="480" height="621" loading="lazy"/>'
                     for i, k in enumerate(['lake-norman', 'lake-hickory']))
    inner = ('<div class="nhh-reloc-mini"><a class="nhh-reloc-mini__covers" href="/relocation/" aria-hidden="true" tabindex="-1">' + covers + '</a>'
             '<div class="nhh-reloc-mini__text"><p class="nhh-reloc-mini__kicker">Free relocation guides</p>'
             '<p class="nhh-reloc-mini__title">Moving to Lake Norman or Lake Hickory?</p>'
             '<p class="nhh-reloc-mini__sub">Towns, schools, taxes and land, from a local builder.</p></div>'
             '<div class="nhh-reloc-mini__links"><a href="/relocation/lake-norman/">Lake Norman guide</a><a href="/relocation/lake-hickory/">Lake Hickory guide</a></div></div>')
    return ('<!-- wp:group {"className":"nhh-reloc-mini-wrap","layout":{"type":"constrained","contentSize":"880px"}} -->\n'
            '<div class="wp-block-group nhh-reloc-mini-wrap">' + html_(inner) + '</div>\n<!-- /wp:group -->')


open(os.path.join(OUT, 'relocation-mini.php'), 'w').write(
    "<?php\n/**\n * Title: Relocation guides: small card\n * Slug: nhh/relocation-mini\n * Categories: nhh-sections\n"
    " * Description: Compact card linking to both relocation guides, for pages, projects and Journal posts (0.6.76).\n *\n * @package NHH_Theme\n */\n?>\n" + mini() + '\n')
print('mini ok')
