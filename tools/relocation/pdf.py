#!/usr/bin/env python3
"""Builds the two relocation guide HTML files; render each with ../guides/render.js."""
import re, pathlib, html
from data import *

HERE = pathlib.Path(__file__).parent
tpl = (HERE / '../guides/template.html').read_text()
CSS = re.search(r'<style>(.*?)</style>', tpl, re.S).group(1)
CSS += """
.glance td{font-size:8.5pt}.glance td:first-child{font-weight:700;color:var(--blue);white-space:nowrap}
.town{margin:0}.town b{color:var(--blue)}
ol.steps{margin:0;padding-left:20px}ol.steps li{margin:0 0 6px}ol.steps li::marker{color:var(--blue);font-weight:700}
figure{margin:0}figure img{display:block;width:100%;height:2.6in;object-fit:cover}
.srcs{font-size:7.5pt;color:var(--muted);line-height:1.45;margin:0;padding-left:14px}.srcs li{margin:1px 0}
.nophoto-band{height:1.1in}
"""
FOOT = '<div class="rf"><span>7680 Townsend Dr. Denver, NC 28037</span><span>(704) 966-0510</span><span>NextHorizonHomes.com</span>{pn}</div>'


def page(body, short):
    return f'''<section class="page" style="counter-increment:pg">
  <div class="rh"><b>Next Horizon Homes · {short}</b><span>NC General Contractor · License # 82063</span></div>
  <div class="body">
{body}
  </div>
  {FOOT.format(pn='<span class="pn"></span>')}
</section>'''


def build(key, g, pages_spec):
    short = g['title']
    hero = f'<img class="hero-img" src="{g["pdf_cover"]}" alt="">' if g['pdf_cover'] else ''
    stats = ''.join(f'<div class="stat"><div class="v">{v}</div><div class="l">{l}</div></div>' for v, l in g['stats'])
    cover = f'''<section class="page" style="counter-increment:pg">
  <div class="band"><img src="logo-oval-400.png" alt="Next Horizon Homes"><div><b>Next Horizon Homes</b>NC General Contractor<br>License # 82063</div></div>
  {hero}
  <div class="body cover{'' if hero else ' nophoto'}" style="gap:12px">
    <div class="eyebrow">Relocation guide · Lake Norman to Lake Hickory</div>
    <h1>{g['title']}</h1>
    <p class="subtitle">{g['subtitle']}</p>
    <dl class="meta">
      <dt>Prepared by:</dt><dd>Matt Phillips, Next Horizon Homes, building and renovating homes here since 2003</dd>
      <dt>Updated:</dt><dd>December 2026</dd>
      <dt>Covers:</dt><dd>Towns, schools, hospitals, taxes, the drive to Charlotte, and finding land to build on</dd>
      <dt>Document status:</dt><dd>General guide. Facts checked {CHECKED}; confirm schools, taxes and rules for the exact address.</dd>
    </dl>
    <div class="stats">{stats}</div>
    <p class="sources">{g['pdf_cap'] + ' ' if g['pdf_cap'] else ''}Sources are listed on the last page.</p>
  </div>
  {FOOT.format(pn='<span></span>')}
</section>'''

    rows = ''.join(f'<tr><td>{a}</td><td>{b}</td><td>{c}</td><td>{d}</td><td>{e}</td></tr>' for a, b, c, d, e in g['glance'])
    S = {}
    S['welcome'] = (f'<h2>1. Welcome</h2>\n<p>People move here for the water, the space and the drive to Charlotte. Then they find out how different two towns ten minutes apart can be: different counties, school districts, tax rates and lake rules.</p>\n'
                    f'<p>This guide covers the towns we work in, how far each one is from Charlotte\'s airport, and what to know before you buy land or a house to renovate. We wrote it for families planning a move, especially those building or renovating from out of state.</p>\n'
                    + ''.join(f'<p>{x}</p>' for x in g['intro']))
    S['glance'] = (f'<h2>2. At a Glance</h2>\n<table class="glance"><thead><tr><th>Town</th><th>County</th><th>Public schools</th><th>Nearest hospital</th><th>To CLT airport</th></tr></thead><tbody>{rows}</tbody></table>\n'
                   f'<p class="note">{DRIVE_NOTE}</p>')
    towns = [f'<p class="town"><b>{n}.</b> {t}</p>' for n, _, t in g['towns']]
    S['towns1'] = '<h2>3. The Towns</h2>\n' + '\n'.join(towns[:pages_spec['split']])
    S['towns2'] = '<h3 class="cont">3. The Towns (continued)</h3>\n' + '\n'.join(towns[pages_spec['split']:]) if pages_spec['split'] < len(towns) else ''
    S['photo0'] = f'<figure><img src="{g["photos"][0][0].split("/")[-1].replace(".webp", ".jpg")}" alt=""><figcaption>{g["photos"][0][1]}.</figcaption></figure>'
    S['photo1'] = (f'<figure><img src="{g["photos"][1][0].split("/")[-1].replace(".webp", ".jpg")}" alt=""><figcaption>{g["photos"][1][1]}.</figcaption></figure>' if len(g['photos']) > 1 else '')
    trows = ''.join(f'<tr><td>{c}</td><td class="num">{TAX[c][0]}</td><td class="num">{TAX[c][1]}</td><td>{t}</td></tr>' for c, t in g['tax'])
    S['tax'] = (f'<h2>4. Taxes and Cost of Living</h2>\n<p>{TAX_INTRO}</p>\n<table><thead><tr><th>County</th><th class="num">2026-27 rate per $100</th><th class="num">County tax on a $1,000,000 home</th><th>Towns in this guide</th></tr></thead><tbody>{trows}</tbody></table>\n'
                + (f'<p class="note">{TAX_TOWN}</p>' if key == 'lake-norman' else '') + f'<p>{INCOME}</p>' + (f'<p>{SALES}</p>' if g['sales'] else '') + f'<p class="note">{TAX_NOTE}</p>')
    S['charlotte'] = f'<h2>5. The Charlotte Connection</h2>\n<p>{g["charlotte"]}</p>' + ''.join(f'<p>{x}</p>' for x in ROADS)
    S['land'] = (f'<h2>6. Finding Land and Building</h2>\n<p>{LAND_INTRO}</p>\n<ol class="steps">' + ''.join(f'<li><b>{a}</b> {b}</li>' for a, b in LAND) + f'</ol>\n<p>{LAND_MORE}</p>\n<div class="callout"><p>{OUT_OF_STATE}</p></div>')
    srcs = ''.join(f'<li>{t}{" (" + u.split("//")[1].split("/")[0] + ")" if u else ""}</li>' for t, u in g['sources'] + COMMON_SOURCES[:4]
                   + [(TAX[c][3] + ': 2026-27 tax rate', TAX[c][2]) for c, _ in g['tax']] + COMMON_SOURCES[4:])
    S['help'] = (f'<h2>7. How Next Horizon Homes Can Help</h2>\n<p>We have built and renovated homes from Lake Norman to Lake Hickory since 2003, and our office is in Denver. If you are weighing a town, a lot or a house to renovate, we can walk it for you and tell you what it will take to build or renovate there, before you buy.</p>\n'
                 f'<div class="contact"><b>Contact Matt Phillips</b> | (704) 966-0510 | NextHorizonHomes.com | 7680 Townsend Dr., Denver, NC 28037 | NC GC License #82063</div>\n'
                 f'<p class="sources"><b>Sources (checked {CHECKED}).</b> Town facts (permits, schools, parks, lake rules) come from the town pages on NextHorizonHomes.com, which list their own sources.</p><ul class="srcs">{srcs}</ul>\n'
                 f'<p class="disclaimer">This guide is general information for people considering a move to the {g["name"]} area. It is not legal, tax, real estate or engineering advice. Schools, tax rates, hospitals, rules and drive times change; confirm what applies to a specific address with the school district, county and other offices before you buy, design or build.</p>')
    pages = [cover] + [page('\n'.join(S[k] for k in keys if S[k]), short) for keys in pages_spec['pages']]
    head = tpl.split('<body', 1)[0]
    head = re.sub(r'<title>.*?</title>', f'<title>{html.escape(g["title"])}</title>', head)
    head = re.sub(r'<style>.*?</style>', '<style>' + CSS + '</style>', head, flags=re.S)
    (HERE / f'{key}.html').write_text(head + '<body style="counter-reset:pg">\n' + '\n'.join(pages) + '\n</body></html>\n')


SPEC = {
  'lake-norman': dict(split=5, pages=[['welcome', 'glance'], ['towns1', 'photo0'], ['towns2', 'photo1'], ['tax', 'charlotte'], ['land'], ['help']]),
  'lake-hickory': dict(split=3, pages=[['welcome', 'glance', 'towns1'], ['tax', 'charlotte', 'photo0'], ['land'], ['help']]),
}
for k, g in GUIDES.items():
    build(k, g, SPEC[k])
print('ok')
