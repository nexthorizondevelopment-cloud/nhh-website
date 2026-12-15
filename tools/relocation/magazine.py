#!/usr/bin/env python3
"""Magazine-style relocation guides (Dec 15, 2026). Writes lake-norman.html and lake-hickory.html.

Photos come from PHOTOS below. Place photos licensed through Matt's Canva account get added to
PLACE (key -> file, caption) once Matt has placed real stock in the Canva design; until then the
pages that would use them fall back to layouts without them.
Covers: bake_cover.py hero-video-poster.jpg cover-lake-norman.jpg, and kids-jump-dock.jpg cover-lake-hickory.jpg 0.5.
Render in a folder holding the photo JPEGs, logo-oval-400.png, Inter-Variable.ttf and the
EB Garamond woff2 files: node ../guides/render.js <key>.html <key>.pdf
"""
import pathlib, html
from data import *

HERE = pathlib.Path(__file__).parent
E = html.escape

# key: (file in the render folder, caption, credit kind)
PHOTOS = {
    'aerial': ('hero-video-poster.jpg', 'Lake Norman from the air, from Next Horizon Homes drone footage.', 'own'),
    'dock_sunset': ('family-dock-sunset.jpg', 'Evenings on the dock.', 'stock'),
    'jump': ('kids-jump-dock.jpg', 'Summer starts at the end of the dock.', 'stock'),
    'pontoon': ('pontoon-lake.jpg', 'A slow afternoon on the water.', 'stock'),
    'dinner_out': ('family-dinner-outdoor.jpg', 'Long dinners outside, most of the year.', 'stock'),
    'grandparents': ('grandparents-kitchen.jpg', 'Room for everyone when the family visits.', 'stock'),
    'family_kitchen': ('family-kitchen.jpg', 'The kitchen is where the day starts.', 'stock'),
    'mooresville': ('mooresville-lakeview-great-room.jpg', 'Our Lakeview Shores renovation in Mooresville.', 'own'),
    'whitewash': ('custom-whitewash-exterior.jpg', 'Whitewash Trail, our custom lake home in Sherrills Ford.', 'own'),
    'water_edge': ('water-edge-lake-room.jpg', 'The lake room at Water Edge, our custom home in Sherrills Ford.', 'own'),
    'nc27': ('hero.jpg', 'Our NC-27 custom home in Iron Station.', 'own'),
    'arbor': ('denver-rock-springs-arbor-1938.jpg', 'Rock Springs Camp Meeting Ground, Denver, in 1938.', 'archive'),
    'sunroom': ('sunroom-lake.jpg', 'A lakeside sunroom by Next Horizon Homes.', 'own'),
    'waterford': ('waterford-porch.jpg', 'The porch at our Waterford renovation.', 'own'),
    'matt': ('matt-phillips.jpg', 'Matt Phillips', 'own'),
    'lkn_aerial': ('canva-lake-norman-aerial.jpg', 'Lake Norman from the air. Licensed stock photo via Canva.', 'stock'),
    'lkn_sunset': ('canva-lake-norman-sunset.jpg', 'Lake Norman at sunset. Licensed stock photo via Canva.', 'stock'),
    'uptown': ('canva-uptown-charlotte.jpg', 'Uptown Charlotte at dusk. Licensed stock photo via Canva.', 'stock'),
    'blue_ridge': ('canva-blue-ridge.jpg', 'The Blue Ridge Mountains of North Carolina. Licensed stock photo via Canva.', 'stock'),
    'governors': ('pub-lake-norman-governors-island.jpg', 'Governors Island on Lake Norman, Denver. Photo: Christopher Sheridan, CC BY-SA 4.0.', 'cc'),
    'mooresville_main': ('pub-mooresville-main-street.jpg', 'Main Street and the rail depot, Mooresville. Photo: Cdtew, CC BY-SA 3.0.', 'cc'),
    'davidson': ('pub-davidson-carnegie.jpg', 'The former Carnegie Library at Davidson College. Photo: P. Hughes, CC BY 4.0.', 'cc'),
    'clt': ('pub-clt-airport.jpg', 'Charlotte Douglas International Airport. Photo: Chris Taylor, CC BY 2.0.', 'cc'),
    'hickory': ('pub-hickory-municipal.jpg', 'Hickory Municipal Building, downtown Hickory. Photo: Tylerg, CC BY-SA 3.0.', 'cc'),
    'granite_falls': ('pub-granite-falls-main-street.jpg', 'Main Street, Granite Falls. Photo: Indy beetle, CC0.', 'cc'),
}
PLACE = {}  # filled when Canva stock arrives, e.g. 'charlotte': ('charlotte-skyline.jpg', 'Uptown Charlotte.')

CSS = """
@font-face{font-family:"Inter";src:url("Inter-Variable.ttf") format("truetype");font-weight:100 900}
@font-face{font-family:"Garamond";src:url("EBGaramond-Variable.woff2") format("woff2");font-weight:400 800}
@font-face{font-family:"Garamond";src:url("EBGaramond-Italic-Variable.woff2") format("woff2");font-style:italic;font-weight:400 800}
:root{--blue:#1D75A3;--blue7:#165F86;--navy:#0F3A52;--tint:#E3EEF5;--sand:#F4F1EC;--char:#3F3D41;--muted:#726F70;--line:#DEDCDC}
@page{size:letter;margin:0}
*{box-sizing:border-box}
html,body{margin:0;background:#E9E8E8;-webkit-print-color-adjust:exact;print-color-adjust:exact}
@media print{html,body{background:#fff}}
body{font-family:"Inter",Helvetica,Arial,sans-serif;color:var(--char);font-size:9.6pt;line-height:1.55}
.page{width:8.5in;height:11in;margin:24px auto;background:#fff;position:relative;overflow:hidden;page-break-after:always;break-after:page;display:flex;flex-direction:column}
@media print{.page{margin:0}}
.page:last-child{page-break-after:auto;break-after:auto}
.body{flex:1;padding:.55in .7in 0;display:flex;flex-direction:column;gap:12px;min-height:0}
.body>*{flex-shrink:0}
.folio{position:absolute;bottom:.32in;left:.7in;right:.7in;display:flex;justify-content:space-between;font-size:7pt;letter-spacing:.14em;text-transform:uppercase;color:var(--muted)}
.folio.light{color:rgba(255,255,255,.85)}
.serif{font-family:"Garamond",Georgia,serif}
.kicker{font-size:7.5pt;font-weight:700;letter-spacing:.2em;text-transform:uppercase;color:var(--blue)}
h1,h2,h3{font-family:"Garamond",Georgia,serif;font-weight:500;margin:0;color:var(--navy);letter-spacing:-.01em}
h2{font-size:34pt;line-height:1.02}
h3{font-size:15pt;line-height:1.15;color:var(--blue7)}
p{margin:0;text-wrap:pretty}
.lede{font-family:"Garamond",Georgia,serif;font-size:14.5pt;line-height:1.38;color:var(--navy)}
.cols{column-count:2;column-gap:.32in}
.cols p{margin:0 0 8px}
.cols .town{break-inside:avoid;margin:0 0 12px}
.cols .town h3{margin:0 0 3px}
.drop::first-letter{font-family:"Garamond",Georgia,serif;float:left;font-size:46pt;line-height:.82;padding:4px 6px 0 0;color:var(--blue)}
.rule{height:1px;background:var(--line)}
figure{margin:0;position:relative}
figure img{display:block;width:100%;object-fit:cover}
figcaption{font-size:7pt;color:var(--muted);margin-top:4px;line-height:1.35}
.bleed{width:8.5in;margin:0}
.pull{font-family:"Garamond",Georgia,serif;font-style:italic;font-size:21pt;line-height:1.2;color:var(--navy);border-top:2px solid var(--blue);padding-top:10px}
.stats{display:grid;grid-template-columns:repeat(4,1fr);gap:0;border-top:1px solid var(--line);border-bottom:1px solid var(--line)}
.stats div{padding:12px 10px;border-left:1px solid var(--line)}.stats div:first-child{border-left:0;padding-left:0}
.stats b{display:block;font-family:"Garamond",Georgia,serif;font-weight:500;font-size:25pt;line-height:1;color:var(--blue)}
.stats span{display:block;font-size:6.8pt;letter-spacing:.12em;text-transform:uppercase;margin-top:6px;color:var(--muted)}
table{width:100%;border-collapse:collapse;font-size:8.2pt;line-height:1.35}
th{font-size:6.6pt;letter-spacing:.12em;text-transform:uppercase;color:var(--blue7);text-align:left;padding:7px 6px;border-bottom:1.5px solid var(--navy);font-weight:700;vertical-align:bottom}
td{padding:7px 6px;border-bottom:1px solid var(--line);vertical-align:top}
td:first-child{font-family:"Garamond",Georgia,serif;font-size:11.5pt;color:var(--navy);white-space:nowrap}
.num{text-align:right;white-space:nowrap}
.note{font-size:7.2pt;color:var(--muted);line-height:1.45}
/* cover */
.cover img.bg{position:absolute;inset:0;width:100%;height:100%;object-fit:cover}
.cover .mast{position:absolute;top:.5in;left:.6in;right:.6in;display:flex;justify-content:space-between;align-items:center;color:#fff}
.cover .mast img{height:62px}
.cover .mast span{font-size:7.5pt;letter-spacing:.24em;text-transform:uppercase;text-align:right;line-height:1.6}
.cover .title{position:absolute;left:.6in;right:.6in;bottom:.75in;color:#fff}
.cover .title .k{font-size:8pt;letter-spacing:.3em;text-transform:uppercase;opacity:.92}
.cover h1{color:#fff;font-size:68pt;line-height:.92;margin:10px 0 14px;letter-spacing:-.02em}
.cover h1 i{font-weight:400}
.cover .lines{display:flex;gap:22px;border-top:1px solid rgba(255,255,255,.55);padding-top:12px;font-size:8pt;line-height:1.4}
.cover .lines div{flex:1}.cover .lines b{display:block;font-family:"Garamond",Georgia,serif;font-weight:500;font-size:13pt;margin-bottom:2px}
.cover .credit{position:absolute;right:.6in;bottom:.32in;font-size:6.5pt;color:rgba(255,255,255,.75)}
/* contents */
.toc{display:grid;grid-template-columns:auto 1fr;gap:6px 14px;align-items:baseline}
.toc b{font-family:"Garamond",Georgia,serif;font-weight:500;font-size:20pt;color:var(--blue);line-height:1}
.toc span{font-family:"Garamond",Georgia,serif;font-size:12.5pt;color:var(--navy)}
.letter{background:var(--sand);padding:18px 20px;display:grid;grid-template-columns:1.05in 1fr;gap:16px}
.letter img{width:1.05in;height:1.05in;object-fit:cover;border-radius:50%}
.sig{font-family:"Garamond",Georgia,serif;font-style:italic;font-size:14pt;color:var(--navy);margin-top:6px}
/* opener */
.opener .photo{height:5.4in;position:relative}
.opener .photo img{height:100%}
.opener .photo .num{position:absolute;left:.6in;bottom:-.42in;background:#fff;padding:12px 18px 6px;font-family:"Garamond",Georgia,serif;font-size:44pt;line-height:1;color:var(--blue)}
.band{background:var(--navy);color:#fff;padding:.42in .7in .7in;flex:1;display:flex;flex-direction:column;gap:14px}
.band .pull{color:#fff;border-color:#9CC6DD;font-size:24pt}
.band .facts{display:grid;grid-template-columns:repeat(3,1fr);gap:10px 20px;margin-top:6px}.band .facts div{border-top:1px solid rgba(156,198,221,.45);padding-top:8px;font-size:8pt;line-height:1.45;color:#DCE9F1}.band .facts b{display:block;font-family:"Garamond",Georgia,serif;font-weight:500;font-size:14pt;color:#fff;margin-bottom:2px}
.band .who{font-size:7.5pt;letter-spacing:.2em;text-transform:uppercase;color:#9CC6DD}
.check{counter-reset:c;display:flex;flex-direction:column;gap:9px;margin:0;padding:0;list-style:none}
.check li{counter-increment:c;display:grid;grid-template-columns:.42in 1fr;gap:8px;border-top:1px solid var(--line);padding-top:9px}
.check li::before{content:counter(c,decimal-leading-zero);font-family:"Garamond",Georgia,serif;font-size:19pt;color:var(--blue);line-height:1}
.check b{font-family:"Garamond",Georgia,serif;font-weight:500;font-size:12.5pt;color:var(--navy);display:block;margin-bottom:1px}
.bars{display:flex;flex-direction:column;gap:5px}
.bar{display:grid;grid-template-columns:1.05in 1fr 1.25in;align-items:center;gap:10px;font-size:8pt}
.bar span:first-child{font-family:"Garamond",Georgia,serif;font-size:11pt;color:var(--navy)}
.bar i{display:block;height:9px;background:var(--blue)}
.bar em{font-style:normal;color:var(--muted);text-align:right}
.callout{background:var(--tint);padding:14px 16px}
.contact{background:var(--navy);color:#fff;padding:16px 18px;display:flex;justify-content:space-between;align-items:center;gap:16px}
.contact b{font-family:"Garamond",Georgia,serif;font-weight:500;font-size:16pt;display:block}
.contact span{font-size:8.5pt;line-height:1.6;text-align:right}
.srcs{font-size:6.6pt;color:var(--muted);line-height:1.4;margin:0;padding-left:12px;column-count:2;column-gap:.25in}
.disclaimer{font-size:6.8pt;color:var(--muted);line-height:1.45}
.grid2{display:grid;grid-template-columns:1fr 1fr;gap:.3in}
"""


def photo(key, h, cap=True, cls=''):
    f, c, _ = PHOTOS.get(key) or (PLACE[key][0], PLACE[key][1], 'stock')
    capt = f'<figcaption>{E(c)}</figcaption>' if cap else ''
    return f'<figure class="{cls}"><img src="{f}" alt="" style="height:{h}"></figure>{capt}'


def photo2(a, b, h):
    return f'<div class="grid2" style="gap:.18in">' + ''.join(f'<div>{photo(k, h)}</div>' for k in (a, b)) + '</div>'


def folio(n, title, light=False):
    return f'<div class="folio{" light" if light else ""}"><span>Next Horizon Homes · {E(title)}</span><span>{n:02d}</span></div>'


def pg(inner, n=None, title='', light=False, cls=''):
    return f'<section class="page {cls}">{inner}{folio(n, title, light) if n else ""}</section>'


def cover(g, key, img):
    lines = ''.join(f'<div><b>{v}</b>{l}</div>' for v, l in g['stats'][:3])
    word = g['name'].split()[-1]
    return pg(f'''<img class="bg" src="cover-{key}.jpg" alt="">
<div class="mast"><img src="logo-oval-400.png" alt="Next Horizon Homes"><span>Relocation Guide<br>Winter 2026–27</span></div>
<div class="title"><div class="k">Living and building on</div><h1>Lake <i>{word}</i></h1>
<div class="lines">{lines}<div><b>Free</b>Towns, schools, taxes and land, from a local builder</div></div></div>
<div class="credit">{E(PHOTOS[img][1]) if PHOTOS[img][2] == 'own' else 'Cover: licensed stock photo'}</div>''', cls='cover')


def contents(g, items):
    toc = ''.join(f'<b>{i:02d}</b><span>{E(t)}</span>' for i, t in items)
    letter = ('People move here for the water, the space and the drive to Charlotte. Then they find out how different two towns ten minutes apart can be: '
              'different counties, school districts, tax rates and lake rules. We wrote this guide for families planning a move, especially those building '
              'or renovating from out of state.')
    return f'''<div class="body" style="padding-top:.7in;gap:20px">
<div class="kicker">Inside this issue</div>
<h2>Welcome to<br>{E(g['name'])}</h2>
<div class="grid2"><div class="toc">{toc}</div>
<div>{photo('water_edge' if g['name'] == 'Lake Norman' else 'grandparents', '2.6in')}</div></div>
<div class="letter"><img src="{PHOTOS['matt'][0]}" alt="Matt Phillips"><div><div class="kicker" style="margin-bottom:6px">A note from Matt</div>
<p>{letter}</p><p style="margin-top:8px">This guide covers the towns we work in, how far each one is from Charlotte's airport, and what to know before you buy land or a house to renovate. If you would like a second set of eyes on a town, a lot or a house, call me.</p>
<div class="sig">Matt Phillips</div><p class="note">Founder, Next Horizon Homes · building and renovating homes here since 2003</p></div></div>
<p class="note">Photos: project photos show homes built or renovated by Next Horizon Homes. Lifestyle photos are licensed stock and do not show our clients or a specific place. Place photos are licensed stock via Canva or used under Creative Commons licenses; credits are on the last page. Facts checked {CHECKED}; sources on the last page.</p>
</div>'''


def opener(num, kicker, title, img, lede, body, n, gtitle, stats=None, h='5.4in'):
    st = ''
    if stats:
        st = '<div class="stats">' + ''.join(f'<div><b>{v}</b><span>{l}</span></div>' for v, l in stats) + '</div>'
    f, c, _ = PHOTOS[img]
    return pg(f'''<div class="opener"><div class="photo" style="height:{h}"><img src="{f}" alt=""><div class="num">{num}</div></div></div>
<div class="body" style="padding-top:.62in;gap:12px"><div class="kicker">{E(kicker)}</div><h2>{title}</h2>
<p class="lede">{lede}</p>{''.join(f'<p>{b}</p>' for b in body)}{st}<p class="note">{E(c)}</p></div>''', n, gtitle)


def interlude(img, quote, who, n, gtitle, facts=()):
    f, c, _ = PHOTOS[img]
    return pg(f'''<figure class="bleed"><img src="{f}" alt="" style="height:5.6in"></figure>
<div class="band"><div class="who">{E(who)}</div><div class="pull">{quote}</div>{('<div class="facts">' + ''.join(f'<div><b>{a}</b>{b}</div>' for a, b in facts) + '</div>') if facts else ''}<p style="font-size:7pt;color:#9CC6DD;margin-top:auto">{E(c)}</p></div>''', n, gtitle, light=True)


def towns_page(kicker, title, towns, n, gtitle, img=None, img_h='2.5in', intro=None):
    t = ''.join(f'<div class="town"><h3>{E(nm)}</h3><p>{tx}</p></div>' for nm, _, tx in towns)
    top = (photo2(img[0], img[1], img_h) if isinstance(img, tuple) else photo(img, img_h)) if img else ''
    return pg(f'''<div class="body"><div class="kicker">{E(kicker)}</div><h2>{title}</h2>{f'<p class="lede">{intro}</p>' if intro else ''}{top}<div class="rule"></div><div class="cols">{t}</div></div>''', n, gtitle)


def glance(g, n, gtitle, img):
    rows = ''.join(f'<tr><td>{a}</td><td>{b}</td><td>{c}</td><td>{d}</td><td>{e}</td></tr>' for a, b, c, d, e in g['glance'])
    return pg(f'''<div class="body"><div class="kicker">At a glance</div><h2>Town by town</h2>
<p class="lede">The county decides your tax rate, your school district and who issues your building permit.</p>
<table><thead><tr><th>Town</th><th>County</th><th>Public schools</th><th>Nearest hospital</th><th>To CLT airport</th></tr></thead><tbody>{rows}</tbody></table>
<p class="note">{DRIVE_NOTE}</p>{photo(img, '2.4in') if img else ''}</div>''', n, gtitle)


def taxes(g, n, gtitle, key):
    rows = ''.join(f'<tr><td>{c}</td><td class="num">{TAX[c][0]}</td><td class="num">{TAX[c][1]}</td><td>{t}</td></tr>' for c, t in g['tax'])
    lo = min(float(TAX[c][0][1:]) for c, _ in g['tax']); hi = max(float(TAX[c][0][1:]) for c, _ in g['tax'])
    stats = [(TAX[min(g['tax'], key=lambda x: TAX[x[0]][0])[0]][1], 'Lowest county tax on a $1M home'),
             (TAX[max(g['tax'], key=lambda x: TAX[x[0]][0])[0]][1], 'Highest county tax on a $1M home'),
             ('3.99%', 'NC flat income tax, 2026'), ('3.49%', 'NC income tax, 2027–2029')]
    st = '<div class="stats">' + ''.join(f'<div><b>{v}</b><span>{l}</span></div>' for v, l in stats) + '</div>'
    return f'''<div class="kicker">Taxes and cost of living</div><h2>What it costs to own here</h2>
<p class="lede">{TAX_INTRO}</p>{st}
<table><thead><tr><th>County</th><th class="num">2026-27 rate per $100</th><th class="num">County tax, $1,000,000 home</th><th>Towns in this guide</th></tr></thead><tbody>{rows}</tbody></table>
{f'<p class="note">{TAX_TOWN}</p>' if key == 'lake-norman' else ''}<p>{INCOME}</p>{f'<p>{SALES}</p>' if g['sales'] else ''}<p class="note">{TAX_NOTE}</p>'''


def charlotte(g, img=None):
    rows = sorted(g['glance'], key=lambda r: int(r[4].split('about ')[1].split()[0]))
    mx = 90
    bars = ''.join(f'<div class="bar"><span>{r[0]}</span><i style="width:{int(r[4].split("about ")[1].split()[0]) / mx * 100:.0f}%"></i><em>{r[4].split("about ")[1]} · {r[4].split(",")[0]}</em></div>' for r in rows)
    img = photo(img, '2.6in') if img else ''
    return f'''<div class="kicker">Getting around</div><h2>The Charlotte connection</h2>{img}
<p class="lede">{g['charlotte']}</p><div class="bars">{bars}</div><p class="note">Drive times to the airport terminal without traffic.</p>{''.join(f'<p>{x}</p>' for x in ROADS)}'''


def land(n, gtitle, img):
    items = ''.join(f'<li><div><b>{a[:-1]}</b>{b}</div></li>' for a, b in LAND)
    return pg(f'''<div class="body"><div class="kicker">Finding land and building</div><h2>Five things to check<br>before you make an offer</h2>
<p class="lede">{LAND_INTRO}</p><ol class="check">{items}</ol><p class="note">{LAND_MORE}</p>{photo(img, '2.15in')}</div>''', n, gtitle)


CREDIT_LINES = {
    'governors': '“Governors Island, Lake Norman” by Christopher Sheridan, CC BY-SA 4.0',
    'mooresville_main': '“Mooresville Historic District (Main Street)” by Cdtew, CC BY-SA 3.0',
    'davidson': '“Davidson College – Former Carnegie Library” by P. Hughes, CC BY 4.0',
    'clt': '“Charlotte ramp” by Chris Taylor, CC BY 2.0',
    'hickory': '“Hickory Municipal Building” by Tylerg, CC BY-SA 3.0',
    'granite_falls': '“Granite Falls, North Carolina 04” by Indy beetle, CC0',
}


def back(g, n, gtitle, img):
    srcs = ''.join(f'<li>{E(t)}{" (" + u.split("//")[1].split("/")[0] + ")" if u else ""}</li>' for t, u in g['sources'] + COMMON_SOURCES[:4]
                   + [(TAX[c][3] + ': 2026-27 tax rate', TAX[c][2]) for c, _ in g['tax']] + COMMON_SOURCES[4:])
    keys = BACK_CREDITS[g['name']]
    CREDITS = '; '.join(CREDIT_LINES[k] for k in keys) + '. All via Wikimedia Commons (commons.wikimedia.org); Creative Commons licenses at creativecommons.org/licenses. Other place photos: licensed stock via Canva.'
    return pg(f'''<div class="body"><div class="kicker">How we can help</div><h2>Building or renovating<br>from out of state</h2>
<div class="grid2"><div><p class="lede" style="font-size:13pt">We walk the lot or the house for you, then meet by video call.</p>
<p style="margin-top:8px">In Design &amp; Discovery, our preconstruction phase, we visit you or meet by video call, write a scope of work and a budget range, work out which services the project needs, and then give you an estimate. You make the big decisions before you move.</p>
<p style="margin-top:8px">We have built and renovated homes from Lake Norman to Lake Hickory since 2003, and our office is in Denver.</p></div>
<div>{photo(img, '2.35in')}</div></div>
<div class="contact"><div><b>Talk to us about your move</b>Matt Phillips · NC General Contractor License #82063</div><span>(704) 966-0510<br>NextHorizonHomes.com<br>7680 Townsend Dr., Denver, NC 28037</span></div>
<div><div class="kicker" style="margin-bottom:6px">Sources, checked {CHECKED}</div><ul class="srcs">{srcs}</ul>
<p class="note" style="margin-top:6px"><b>Photo credits.</b> {CREDITS}</p><p class="note" style="margin-top:4px">Town facts (permits, schools, parks, lake rules) come from the town pages on NextHorizonHomes.com, which list their own sources.</p></div>
<p class="disclaimer">This guide is general information for people considering a move to the {g["name"]} area. It is not legal, tax, real estate or engineering advice. Schools, tax rates, hospitals, rules and drive times change; confirm what applies to a specific address with the school district, county and other offices before you buy, design or build.</p></div>''', n, gtitle)


BACK_CREDITS = {'Lake Norman': ['governors', 'mooresville_main', 'davidson', 'clt'], 'Lake Hickory': ['hickory', 'granite_falls']}


def lake_norman():
    g = GUIDES['lake-norman']; T = g['title']; tw = {t[0]: t for t in g['towns']}
    pages = [cover(g, 'lake-norman', 'aerial')]
    pages.append(pg(contents(g, [(3, 'The lake'), (4, 'Town by town'), (5, 'The east shore'), (6, 'The west shore'), (7, 'North and inland'),
                                  (9, 'What it costs to own here'), (10, 'The Charlotte connection'), (11, 'Before you make an offer'), (12, 'Building from out of state')]), 2, T))
    pages.append(opener('01', 'The lake', 'North Carolina’s<br>inland sea', 'lkn_aerial', g['intro'][0].split('. Its shoreline')[0] + '.',
                        ['Its shoreline touches four counties, Mecklenburg, Iredell, Lincoln and Catawba, and that matters more than most buyers expect. The county decides your tax rate, your school district and who issues your building permit.'],
                        3, T, stats=g['stats']))
    pages.append(glance(g, 4, T, 'governors'))
    pages.append(towns_page('Where to live · 1', 'The east shore and<br>north Mecklenburg', [tw[x] for x in ('Mooresville', 'Cornelius', 'Davidson', 'Huntersville')], 5, T,
                            img=('mooresville_main', 'davidson'), img_h='2.3in'))
    pages.append(towns_page('Where to live · 2', 'The west shore', [tw[x] for x in ('Denver', 'Sherrills Ford', 'Iron Station')], 6, T, img='whitewash', img_h='3.0in'))
    pages.append(towns_page('Where to live · 3', 'North of the lake<br>and inland', [tw[x] for x in ('Troutman', 'Lincolnton', 'Statesville', 'Stanley')], 7, T,
                            img='nc27', img_h='2.7in'))
    pages.append(interlude('lkn_sunset', '“People move here for the water, the space and the drive to Charlotte.”', 'Life on the lake', 8, T, facts=[
        ('Mountain Creek Park', '606 acres in Sherrills Ford.'), ('Mazeppa Park', '163 acres in Mooresville, with trails for biking.'),
        ('Rock Springs Nature Preserve', 'Trails and a playground in Denver.'), ('Lake Norman State Park', 'At the quiet north end of the lake, in Troutman.'),
        ('Liberty Park', 'In downtown Mooresville, off Main Street.'), ('Davidson', 'Older homes in walking distance of Main Street and Davidson College.')]))
    pages.append(pg(f'<div class="body">{taxes(g, 9, T, "lake-norman")}{photo("clt", "2.3in")}</div>', 9, T))
    pages.append(pg(f'<div class="body">{charlotte(g, "uptown")}</div>', 10, T))
    pages.append(land(11, T, 'sunroom'))
    pages.append(back(g, 12, T, 'grandparents'))
    return pages


def lake_hickory():
    g = GUIDES['lake-hickory']; T = g['title']
    pages = [cover(g, 'lake-hickory', 'jump')]
    pages.append(pg(contents(g, [(3, 'The lake'), (4, 'Town by town'), (6, 'What it costs to own here'), (6, 'The Charlotte connection'), (7, 'Before you make an offer'), (8, 'Building from out of state')]), 2, T))
    pages.append(opener('01', 'The lake', 'Smaller, quieter,<br>foothills in view', 'blue_ridge', g['intro'][0].split('. It is smaller')[0] + '.',
                        ['It is smaller and quieter than Lake Norman, with the city of Hickory along its southern edge and the foothills in view. Its shoreline sits in more than one county, so a lake lot can answer to a county, a city or town, the state and Duke Energy all at once.'],
                        3, T, stats=g['stats'], h='4.95in'))
    rows = ''.join(f'<tr><td>{a}</td><td>{b}</td><td>{c}</td><td>{d}</td><td>{e}</td></tr>' for a, b, c, d, e in g['glance'])
    t = ''.join(f'<div class="town"><h3>{E(nm)}</h3><p>{tx}</p></div>' for nm, _, tx in g['towns'])
    pages.append(pg(f'''<div class="body"><div class="kicker">Where to live</div><h2>Town by town</h2>
<table><thead><tr><th>Town</th><th>County</th><th>Public schools</th><th>Nearest hospitals</th><th>To CLT airport</th></tr></thead><tbody>{rows}</tbody></table>
<p class="note">{DRIVE_NOTE}</p>{photo2('hickory', 'granite_falls', '2.1in')}<div class="rule"></div><div class="cols">{t}</div></div>''', 4, T))
    pages.append(interlude('dock_sunset', '“A lake lot can answer to a county, a city or town, the state and Duke Energy all at once.”', 'Life on the lake', 5, T, facts=[
        ('The SALT Block', 'Hickory Museum of Art, Catawba Science Center and the Western Piedmont Symphony, downtown.'),
        ('105 miles of shoreline', 'On a lake of nearly 4,223 acres, part of the Catawba River chain.'),
        ('Two full hospitals', 'Frye Regional Medical Center and Catawba Valley Medical Center, in Hickory.')]))
    pages.append(pg(f'<div class="body">{taxes(g, 6, T, "lake-hickory")}<div class="rule"></div>{charlotte(g)}</div>', 6, T))
    pages.append(land(7, T, 'nc27'))
    pages.append(back(g, 8, T, 'family_kitchen'))
    return pages


def write(key, pages, title):
    doc = f'<!doctype html><html><head><meta charset="utf-8"><title>{E(title)}</title><style>{CSS}</style></head><body>\n' + '\n'.join(pages) + '\n</body></html>\n'
    (HERE / f'{key}.html').write_text(doc)


write('lake-norman', lake_norman(), GUIDES['lake-norman']['title'])
write('lake-hickory', lake_hickory(), GUIDES['lake-hickory']['title'])
print('ok')
