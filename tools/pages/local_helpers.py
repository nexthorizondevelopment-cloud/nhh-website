"""Section helpers shared by the town and neighborhood pages (moved from town_pilots.py)."""
import os, sys
sys.path.insert(0, os.path.dirname(__file__))
from blocks import *
from town_local import link_row_inner

PROCESS = ('Design &amp; Discovery is a separate agreement that comes before construction. We study the property and its rules, '
           'work with you and our project manager, architect, drafter and interior designer on the plan and selections, and price '
           'the work with our subcontractors and suppliers. At the end we present a Construction Agreement, and you decide whether to build.')


def checklist_band(eyebrow_text, h2_text, intro, entries, warm=False, ordered=False, outro=None):
    """Heading, a short intro and a list whose items start with a bold lead."""
    tag = 'ol' if ordered else 'ul'
    attrs = '{"ordered":true,"className":"nhh-know"}' if ordered else '{"className":"nhh-checks"}'
    cls = 'nhh-know' if ordered else 'nhh-checks'
    lis = ''.join(f'<!-- wp:list-item -->\n<li><strong>{E(t)}</strong> {b}</li>\n<!-- /wp:list-item -->' for t, b in entries)
    lst = f'<!-- wp:list {attrs} -->\n<{tag} class="wp-block-list {cls}">' + lis + f'</{tag}>\n<!-- /wp:list -->'
    body = [eyebrow(eyebrow_text), h(2, h2_text)] + ([p(intro)] if intro else []) + [lst] + ([p(outro)] if outro else [])
    inner = ('<!-- wp:group {"layout":{"type":"constrained","contentSize":"880px","justifyContent":"left"}} -->\n<div class="wp-block-group">'
             + '\n\n'.join(body) + '</div>\n<!-- /wp:group -->')
    return band([inner], warm=warm)


def text_band(eyebrow_text, h2_text, paras, warm=False, extra=None):
    body = [eyebrow(eyebrow_text), h(2, h2_text)] + [p(x) for x in paras] + ([extra] if extra else [])
    inner = ('<!-- wp:group {"layout":{"type":"constrained","contentSize":"880px","justifyContent":"left"}} -->\n<div class="wp-block-group">'
             + '\n\n'.join(body) + '</div>\n<!-- /wp:group -->')
    return band([inner], warm=warm)


def process_band(h2_text, first=None):
    paras = ([first] if first else []) + [PROCESS]
    return text_band('How we work', h2_text, paras,
                     extra=p('<a href="/process/">How our process works</a>', '{"className":"is-style-arrow-link"}', 'is-style-arrow-link'))


def work_band(h2_text, intro, cards):
    return band([eyebrow('Our work'), h(2, h2_text), p(E(intro)), link_row_inner(cards)])




# Extra videos for single community pages: slug -> (heading, YouTube URL).
EXTRA_VIDEOS = {
    'the-point': ('Is Your Home Living Up to the Address?', 'https://www.youtube.com/watch?v=xpe4upyv7rA'),
    'the-peninsula': ('Living in The Peninsula but Your Home Feels Dated?', 'https://www.youtube.com/watch?v=8PeNLHT6ZLw'),
    'verdict-ridge': ('Verdict Ridge Homeowners: Your Next Chapter Starts Here', 'https://www.youtube.com/watch?v=M69KEOjVSYc'),
    'sailview': ('Your Sailview Home Has More Potential Than You Think', 'https://www.youtube.com/watch?v=46Ih7xPSoto'),
}


def youtube(h2, url):
    emb = (f'<!-- wp:embed {{"url":"{url}","type":"video","providerNameSlug":"youtube","responsive":true,"className":"wp-embed-aspect-16-9 wp-has-aspect-ratio"}} -->\n'
           f'<figure class="wp-block-embed is-type-video is-provider-youtube wp-block-embed-youtube wp-embed-aspect-16-9 wp-has-aspect-ratio"><div class="wp-block-embed__wrapper">\n{url}\n</div></figure>\n<!-- /wp:embed -->')
    inner = ('<!-- wp:group {"layout":{"type":"constrained","contentSize":"960px"}} -->\n<div class="wp-block-group">'
             + h(2, h2) + '\n\n' + emb + '</div>\n<!-- /wp:group -->')
    return band([inner])
