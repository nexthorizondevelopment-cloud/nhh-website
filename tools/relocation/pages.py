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


def form_card(key, g):
    img = ('<!-- wp:image {"sizeSlug":"full","className":"nhh-hero-guide__cover"} -->\n<figure class="wp-block-image size-full nhh-hero-guide__cover">'
           f'<img src="{COVER % key}" alt="Cover of {E(g["title"])}, the free Next Horizon Homes relocation guide" width="612" height="792"/></figure>\n<!-- /wp:image -->')
    pages = 7 if key == 'lake-norman' else 5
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
        secs.append(header('Relocation guide', g['h1'],
                           ['A local builder\'s guide to the towns, the lake, the schools and the land, from a team that has built and renovated homes here since 2003.'],
                           [('Get the free guide', '#guide'), ('Talk to us about your move', '#inquiry')]))
    secs.append(intro_with_form(key, g, welcome))
    rows = [list(r) for r in g['glance']]
    secs.append(band([eyebrow('At a glance'), h(2, f'{g["name"]} towns, schools and hospitals'),
                      table(['Town', 'County', 'Public schools', 'Nearest hospital', 'To Charlotte airport'], rows, 'nhh-reloc-table--glance', DRIVE_NOTE)], warm=True))
    secs.append(items('The towns', None, [(n, town_text(n, u, t)) for n, u, t in g['towns']], eyebrow_text='Where to live', per_row=2))
    if key == 'lake-norman':
        secs.append(detail_grid('Homes we\'ve built on the lake', None, [(f, a, a + '.') for f, a in g['photos']], eyebrow_text='Our work'))
    trows = [[c, TAX[c][0], TAX[c][1], t, f'<a href="{TAX[c][2]}" rel="noopener">{TAX[c][3]}</a>'] for c, t in g['tax']]
    tax = [eyebrow('Taxes and cost of living'), h(2, 'Property, income and sales tax'), p(TAX_INTRO),
           table(['County', '2026-27 rate per $100', 'County tax on a $1,000,000 home', 'Towns in this guide', 'Source'], trows, 'nhh-reloc-table--tax',
                 TAX_TOWN if key == 'lake-norman' else ''),
           p(INCOME)] + ([p(SALES)] if g['sales'] else []) + [p(f'<em>{TAX_NOTE}</em>')]
    secs.append(band(tax, warm=True))
    secs.append(split('The Charlotte connection', [g['charlotte']] + ROADS, eyebrow_text='Getting around'))
    land = [eyebrow('Finding land and building'), h(2, 'Check these before you make an offer'), p(LAND_INTRO),
            '<!-- wp:list {"ordered":true,"className":"nhh-steps"} -->\n<ol class="wp-block-list nhh-steps">'
            + ''.join(f'<!-- wp:list-item -->\n<li><strong>{a}</strong> {b}</li>\n<!-- /wp:list-item -->' for a, b in LAND) + '</ol>\n<!-- /wp:list -->',
            p(LAND_MORE),
            p(OUT_OF_STATE),
            buttons([('Get the free guide', '#guide'), ('About Design & Discovery', '/preconstruction/')])]
    secs.append(band(land, warm=True))
    src = ''.join(f'<li><a href="{u}" rel="noopener">{E(t)}</a></li>' if u else f'<li>{E(t)}</li>' for t, u in g['sources'] + COMMON_SOURCES)
    secs.append(band([h(3, 'Sources', 'title'),
                      p(f'Checked {CHECKED}. Tax rate sources are linked in the tax table. Town facts come from our town pages, which list their own sources. Schools, taxes and rules change: confirm them for the exact address.', cls='has-caption-font-size'),
                      html_(f'<ul class="nhh-reloc-sources">{src}</ul>')], top='24px'))
    return pattern(f'Relocation guide: {g["name"]}', f'nhh/relocation-{key}',
                   f'/relocation/{key}/ (0.6.73): {g["name"]} relocation guide page with the PDF download form. Copy approved by Matt, December 15, 2026.', secs)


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
                   '/relocation/ (0.6.73): hub linking the Lake Norman and Lake Hickory relocation guides. Copy approved by Matt, December 15, 2026.', secs)


open(os.path.join(OUT, 'relocation.php'), 'w').write(hub())
for k, g in GUIDES.items():
    open(os.path.join(OUT, f'relocation-{k}.php'), 'w').write(guide_page(k, g))
print('ok')
