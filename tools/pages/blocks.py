"""Small helpers that write WordPress block markup for NHH page patterns.

Each function returns a string of block markup using the theme's existing styles
(eyebrow paragraphs, section spacing presets, surface-warm bands, details FAQs).
"""
import html
import os

E = html.escape
PDF_7_STEPS = 'https://nexthorizonhomes.com/wp-content/uploads/2026/05/7-Steps-Next-Horizon-Homes.pdf'


def p(text, attrs='', cls=''):
    a = f' {attrs}' if attrs else ''
    c = f' class="{cls}"' if cls else ''
    return f'<!-- wp:paragraph{a} -->\n<p{c}>{text}</p>\n<!-- /wp:paragraph -->'


def eyebrow(text, margin_top=None):
    if margin_top:
        return (f'<!-- wp:paragraph {{"className":"is-style-eyebrow","textColor":"horizon-blue","style":{{"spacing":{{"margin":{{"top":"{margin_top}"}}}}}}}} -->\n'
                f'<p class="is-style-eyebrow has-horizon-blue-color has-text-color" style="margin-top:{margin_top}">{E(text)}</p>\n<!-- /wp:paragraph -->')
    return ('<!-- wp:paragraph {"className":"is-style-eyebrow","textColor":"horizon-blue"} -->\n'
            f'<p class="is-style-eyebrow has-horizon-blue-color has-text-color">{E(text)}</p>\n<!-- /wp:paragraph -->')


def h(level, text, size=None):
    if size:
        return f'<!-- wp:heading {{"level":{level},"fontSize":"{size}"}} -->\n<h{level} class="wp-block-heading has-{size}-font-size">{E(text)}</h{level}>\n<!-- /wp:heading -->'
    lv = '' if level == 2 else f' {{"level":{level}}}'
    return f'<!-- wp:heading{lv} -->\n<h{level} class="wp-block-heading">{E(text)}</h{level}>\n<!-- /wp:heading -->'


def lead(text):
    return ('<!-- wp:paragraph {"className":"nhh-measure","fontSize":"body-lg","style":{"typography":{"fontWeight":"300","lineHeight":"1.65"}}} -->\n'
            f'<p class="nhh-measure has-body-lg-font-size" style="font-weight:300;line-height:1.65">{text}</p>\n<!-- /wp:paragraph -->')


def buttons(items):
    out = []
    for i, (label, href) in enumerate(items):
        if i == 0:
            out.append(f'<!-- wp:button -->\n<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="{href}">{E(label)}</a></div>\n<!-- /wp:button -->')
        else:
            out.append(f'<!-- wp:button {{"className":"is-style-outline"}} -->\n<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="{href}">{E(label)}</a></div>\n<!-- /wp:button -->')
    return '<!-- wp:buttons -->\n<div class="wp-block-buttons">' + '\n\n'.join(out) + '</div>\n<!-- /wp:buttons -->'


def header(eyebrow_text, h1, paras, btns, note=None):
    inner = ['<!-- wp:nhh/breadcrumbs /-->', eyebrow(eyebrow_text, '40px'),
             f'<!-- wp:heading {{"level":1,"className":"nhh-measure-wide"}} -->\n<h1 class="wp-block-heading nhh-measure-wide">{E(h1)}</h1>\n<!-- /wp:heading -->']
    inner += [lead(x) for x in paras]
    if note:
        inner.append(f'<!-- wp:paragraph {{"textColor":"muted","fontSize":"caption"}} -->\n<p class="has-muted-color has-text-color has-caption-font-size">{E(note)}</p>\n<!-- /wp:paragraph -->')
    inner.append(buttons(btns))
    return ('<!-- wp:group {"style":{"spacing":{"padding":{"top":"48px","bottom":"48px"}}},"layout":{"type":"constrained","contentSize":"1240px"}} -->\n'
            '<div class="wp-block-group" style="padding-top:48px;padding-bottom:48px">' + '\n\n'.join(inner) + '</div>\n<!-- /wp:group -->')


def photo(file, alt):
    """Wide photo from the theme's assets folder, skipped if the file is missing."""
    return (f"<?php if ( file_exists( get_theme_file_path( 'assets/images/{file}' ) ) ) : ?>\n"
            '<!-- wp:group {"style":{"spacing":{"padding":{"bottom":"var:preset|spacing|section"}}},"layout":{"type":"constrained","contentSize":"1240px"}} -->\n'
            '<div class="wp-block-group" style="padding-bottom:var(--wp--preset--spacing--section)"><!-- wp:image {"aspectRatio":"16/9","scale":"cover","sizeSlug":"full"} -->\n'
            f"<figure class=\"wp-block-image size-full\"><img src=\"<?php echo esc_url( get_theme_file_uri( 'assets/images/{file}' ) ); ?>\" alt=\"{E(alt)}\" style=\"aspect-ratio:16/9;object-fit:cover\"/></figure>\n"
            '<!-- /wp:image --></div>\n<!-- /wp:group -->\n<?php endif; ?>')


def band(inner, warm=False, top='var:preset|spacing|section', bottom='var:preset|spacing|section', anchor=None):
    css_t = top.replace('var:preset|spacing|', 'var(--wp--preset--spacing--') + (')' if top.startswith('var:') else '')
    css_b = bottom.replace('var:preset|spacing|', 'var(--wp--preset--spacing--') + (')' if bottom.startswith('var:') else '')
    attrs = {'align': 'full'} if warm else {}
    a = []
    if anchor:
        a.append(f'"anchor":"{anchor}"')
    if warm:
        a.append('"align":"full","backgroundColor":"surface-warm"')
    a.append(f'"style":{{"spacing":{{"padding":{{"top":"{top}","bottom":"{bottom}"}}}}}}')
    a.append('"layout":{"type":"constrained"}')
    idattr = f' id="{anchor}"' if anchor else ''
    cls = 'wp-block-group alignfull has-surface-warm-background-color has-background' if warm else 'wp-block-group'
    return (f'<!-- wp:group {{{",".join(a)}}} -->\n<div{idattr} class="{cls}" style="padding-top:{css_t};padding-bottom:{css_b}">'
            + '\n\n'.join(inner) + '</div>\n<!-- /wp:group -->')


def split(h2, paras, eyebrow_text=None, warm=False, extra=''):
    left = ([eyebrow(eyebrow_text)] if eyebrow_text else []) + [h(2, h2)]
    right = [p(x) for x in paras] + ([extra] if extra else [])
    cols = ('<!-- wp:columns {"style":{"spacing":{"blockGap":{"left":"64px","top":"24px"}}}} -->\n<div class="wp-block-columns">'
            '<!-- wp:column {"width":"38%"} -->\n<div class="wp-block-column" style="flex-basis:38%">' + '\n\n'.join(left) + '</div>\n<!-- /wp:column -->\n\n'
            '<!-- wp:column {"width":"62%"} -->\n<div class="wp-block-column" style="flex-basis:62%">' + '\n\n'.join(right) + '</div>\n<!-- /wp:column --></div>\n<!-- /wp:columns -->')
    return band([cols], warm)


def items(h2, intro, entries, eyebrow_text=None, warm=False, per_row=2, sub=None):
    head = ([eyebrow(eyebrow_text)] if eyebrow_text else []) + [h(2, h2)] + ([lead(sub)] if sub else []) + ([p(intro)] if intro else [])
    rows = []
    for i in range(0, len(entries), per_row):
        cols = []
        for title, text in entries[i:i + per_row]:
            body = (h(3, title, 'title') if title else '') + (('\n\n' if title else '') + p(text) if text else '')
            cols.append('<!-- wp:column -->\n<div class="wp-block-column">' + body + '</div>\n<!-- /wp:column -->')
        while len(cols) < per_row:
            cols.append('<!-- wp:column -->\n<div class="wp-block-column"></div>\n<!-- /wp:column -->')
        rows.append('<!-- wp:columns {"style":{"spacing":{"blockGap":{"left":"48px","top":"8px"},"margin":{"top":"32px"}}}} -->\n'
                    '<div class="wp-block-columns" style="margin-top:32px">' + '\n\n'.join(cols) + '</div>\n<!-- /wp:columns -->')
    return band(head + rows, warm)


def steps(h2, sub, entries, warm=False):
    lis = []
    for title, text in entries:
        body = f'<strong>{E(title)}</strong>' + (f'<br>{text}' if text else '')
        lis.append(f'<!-- wp:list-item -->\n<li>{body}</li>\n<!-- /wp:list-item -->')
    lst = ('<!-- wp:list {"ordered":true,"className":"nhh-steps"} -->\n<ol class="wp-block-list nhh-steps">' + ''.join(lis) + '</ol>\n<!-- /wp:list -->')
    pdf = p(f'<a href="{PDF_7_STEPS}">Read &amp; print the 7 steps to your successful build</a>: your free guide to a no-surprises construction experience.', '{"className":"is-style-arrow-link"}', 'is-style-arrow-link')
    return band([h(2, h2), lead(sub), lst, pdf], warm)


def stats(h2, text, entries, eyebrow_text=None, button=None, warm=False):
    cols = []
    for label, value in entries:
        cols.append('<!-- wp:column -->\n<div class="wp-block-column">'
                    f'<!-- wp:paragraph {{"style":{{"typography":{{"fontSize":"clamp(40px, 5vw, 64px)","fontWeight":"300","lineHeight":"1"}}}},"textColor":"horizon-blue"}} -->\n<p class="has-horizon-blue-color has-text-color" style="font-size:clamp(40px, 5vw, 64px);font-weight:300;line-height:1">{E(value)}</p>\n<!-- /wp:paragraph -->\n\n'
                    f'<!-- wp:paragraph {{"textColor":"muted","fontSize":"caption"}} -->\n<p class="has-muted-color has-text-color has-caption-font-size">{E(label)}</p>\n<!-- /wp:paragraph --></div>\n<!-- /wp:column -->')
    row = ('<!-- wp:columns {"style":{"spacing":{"blockGap":{"left":"32px","top":"24px"},"margin":{"top":"32px"}}}} -->\n<div class="wp-block-columns" style="margin-top:32px">'
           + '\n\n'.join(cols) + '</div>\n<!-- /wp:columns -->')
    inner = ([eyebrow(eyebrow_text)] if eyebrow_text else []) + [h(2, h2), p(text), row]
    if button:
        inner.append(buttons([button]))
    return band(inner, warm)


def bullets_section(h2, intro, entries, warm=False):
    lis = ''.join(f'<!-- wp:list-item -->\n<li>{E(x)}</li>\n<!-- /wp:list-item -->' for x in entries)
    lst = '<!-- wp:list -->\n<ul class="wp-block-list">' + lis + '</ul>\n<!-- /wp:list -->'
    return split(h2, [intro] if intro else [], warm=warm, extra=lst)


def projects(h2, intro, ptype, eyebrow_text=None, count=3):
    head = ('<!-- wp:group {"style":{"spacing":{"margin":{"bottom":"40px"}}},"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between","verticalAlignment":"bottom"}} -->\n'
            '<div class="wp-block-group" style="margin-bottom:40px"><!-- wp:group {"layout":{"type":"default"}} -->\n<div class="wp-block-group">'
            + ('\n\n'.join(([eyebrow(eyebrow_text)] if eyebrow_text else []) + [h(2, h2)] + ([p(intro)] if intro else [])))
            + '</div>\n<!-- /wp:group -->\n\n'
            + p('<a href="/projects/">View all projects</a>', '{"className":"is-style-arrow-link"}', 'is-style-arrow-link')
            + '</div>\n<!-- /wp:group -->')
    grid = f'<!-- wp:nhh/project-grid {{"source":"latest","count":{count},"columns":3,"type":"{ptype}"}} /-->'
    return band([head, grid])


FAQ_LINK = '\n\n<!-- wp:paragraph {"className":"is-style-arrow-link","style":{"spacing":{"margin":{"top":"28px"}}}} -->\n<p class="is-style-arrow-link" style="margin-top:28px"><a href="/faq/">More answers about cost, timelines and lake lots in our FAQ</a></p>\n<!-- /wp:paragraph -->'


def faq(h2, entries):
    det = []
    for q, a in entries:
        det.append(f'<!-- wp:details -->\n<details class="wp-block-details"><summary>{E(q)}</summary><!-- wp:paragraph -->\n<p>{a}</p>\n<!-- /wp:paragraph --></details>\n<!-- /wp:details -->')
    inner = ('<!-- wp:group {"layout":{"type":"constrained","contentSize":"840px"}} -->\n<div class="wp-block-group">' + h(2, h2) + '\n\n' + '\n\n'.join(det) + FAQ_LINK + '</div>\n<!-- /wp:group -->')
    return band([inner], top='48px')


def pattern(title, slug, description, sections):
    head = f"""<?php
/**
 * Title: {title}
 * Slug: {slug}
 * Categories: nhh-pages
 * Description: {description}
 *
 * @package NHH_Theme
 */
?>
"""
    tail = '\n\n<!-- wp:pattern {"slug":"nhh/service-areas-strip"} /-->\n\n<!-- wp:pattern {"slug":"nhh/inquiry"} /-->\n'
    return head + '\n\n'.join(sections) + tail


PATTERNS = os.path.join(os.path.dirname(__file__), '../../wordpress/themes/nhh-theme/patterns')


def inquiry_for(town, text):
    src = open(os.path.join(PATTERNS, 'inquiry.php')).read()
    body = src[src.index('?>') + 3:]
    body = body.replace('Tell Us About Your Project', E(f'Let’s Talk About Your {town}, NC Home'))
    body = body.replace('A few details about your land, your home or your plans is all we need to start. Every inquiry is reviewed by our team, and Matt is involved in every project.', E(text))
    body = body.replace('<!-- wp:heading -->\n<h2', eyebrow('Tell us about your project') + '\n\n<!-- wp:heading -->\n<h2', 1)
    return body


# ---------------------------------------------------------------- graphic sections (0.6.0)

def theme_img(file, alt, ratio=None, cls=''):
    """core/image from the theme's assets/images folder."""
    a = {'sizeSlug': 'full', 'linkDestination': 'none'}
    style = ''
    if ratio:
        a['aspectRatio'] = ratio
        a['scale'] = 'cover'
        style = f' style="aspect-ratio:{ratio};object-fit:cover"'
    if cls:
        a['className'] = cls
    import json
    c = f' {cls}' if cls else ''
    return (f'<!-- wp:image {json.dumps(a)} -->\n'
            f"<figure class=\"wp-block-image size-full{c}\"><img src=\"<?php echo esc_url( get_theme_file_uri( 'assets/images/{file}' ) ); ?>\" alt=\"{E(alt)}\"{style}/></figure>\n<!-- /wp:image -->")


def checklist(entries):
    lis = ''.join(f'<!-- wp:list-item -->\n<li>{x}</li>\n<!-- /wp:list-item -->' for x in entries)
    return '<!-- wp:list {"className":"is-style-checklist"} -->\n<ul class="wp-block-list is-style-checklist">' + lis + '</ul>\n<!-- /wp:list -->'


def icon_card(icon, title, text, link=None):
    body = h(3, title, 'title') + '\n\n' + p(text)
    if link:
        body += '\n\n' + p(f'<a href="{link[1]}">{E(link[0])}</a>', '{"className":"is-style-arrow-link"}', 'is-style-arrow-link')
    return (f'<!-- wp:group {{"className":"is-style-icon-card nhh-icon--{icon}","layout":{{"type":"default"}}}} -->\n'
            f'<div class="wp-block-group is-style-icon-card nhh-icon--{icon}">' + body + '</div>\n<!-- /wp:group -->')


def icon_cards(h2, intro, entries, eyebrow_text=None, warm=False, per_row=3):
    head = ([eyebrow(eyebrow_text)] if eyebrow_text else []) + [h(2, h2)] + ([p(intro)] if intro else [])
    rows = []
    for i in range(0, len(entries), per_row):
        cols = ['<!-- wp:column -->\n<div class="wp-block-column">' + icon_card(*e) + '</div>\n<!-- /wp:column -->' for e in entries[i:i + per_row]]
        while len(cols) < per_row:
            cols.append('<!-- wp:column -->\n<div class="wp-block-column"></div>\n<!-- /wp:column -->')
        rows.append('<!-- wp:columns {"className":"nhh-card-row","style":{"spacing":{"blockGap":{"left":"24px","top":"24px"},"margin":{"top":"24px"}}}} -->\n'
                    '<div class="wp-block-columns nhh-card-row" style="margin-top:24px">' + '\n\n'.join(cols) + '</div>\n<!-- /wp:columns -->')
    return band(head + rows, warm)


def proof_strip(entries):
    items = []
    for icon, text in entries:
        items.append(f'<!-- wp:paragraph {{"className":"nhh-proof__item nhh-icon--{icon}"}} -->\n<p class="nhh-proof__item nhh-icon--{icon}">{text}</p>\n<!-- /wp:paragraph -->')
    return ('<!-- wp:group {"align":"full","className":"nhh-proof","style":{"spacing":{"padding":{"top":"28px","bottom":"28px"}}},"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"center"}} -->\n'
            '<div class="wp-block-group alignfull nhh-proof" style="padding-top:28px;padding-bottom:28px">' + '\n\n'.join(items) + '</div>\n<!-- /wp:group -->')


def mosaic(h2, text, images, eyebrow_text=None, link=('See all of our projects', '/projects/')):
    left = ([eyebrow(eyebrow_text)] if eyebrow_text else []) + [h(2, h2, 'display-lg')]
    top = ('<!-- wp:columns {"verticalAlignment":"bottom","style":{"spacing":{"blockGap":{"left":"64px","top":"16px"}}}} -->\n<div class="wp-block-columns are-vertically-aligned-bottom">'
           '<!-- wp:column {"verticalAlignment":"bottom"} -->\n<div class="wp-block-column is-vertically-aligned-bottom">' + '\n\n'.join(left) + '</div>\n<!-- /wp:column -->\n\n'
           '<!-- wp:column {"verticalAlignment":"bottom"} -->\n<div class="wp-block-column is-vertically-aligned-bottom">' + lead(text) + '</div>\n<!-- /wp:column --></div>\n<!-- /wp:columns -->')
    grid = ('<!-- wp:group {"align":"wide","className":"nhh-mosaic","style":{"spacing":{"margin":{"top":"48px"}}},"layout":{"type":"default"}} -->\n'
            '<div class="wp-block-group alignwide nhh-mosaic" style="margin-top:48px">' + '\n\n'.join(theme_img(f, a) for f, a in images) + '</div>\n<!-- /wp:group -->')
    more = p(f'<a href="{link[1]}">{E(link[0])}</a>', '{"className":"is-style-arrow-link","style":{"spacing":{"margin":{"top":"24px"}}}}', 'is-style-arrow-link')
    return band([top, grid, more])


def lifestyle_split(img, alt, h2, paras, checks=None, eyebrow_text=None, btns=None, reverse=False, warm=False, ratio='4/3', extra=None):
    text = ([eyebrow(eyebrow_text)] if eyebrow_text else []) + [h(2, h2)] + [p(x) for x in paras]
    if checks:
        text.append(checklist(checks))
    if extra:
        text.append(extra)
    if btns:
        text.append(buttons(btns))
    img_col = '<!-- wp:column {"verticalAlignment":"center","width":"52%"} -->\n<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:52%">' + theme_img(img, alt, ratio, 'nhh-rounded') + '</div>\n<!-- /wp:column -->'
    txt_col = '<!-- wp:column {"verticalAlignment":"center","width":"48%"} -->\n<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:48%">' + '\n\n'.join(text) + '</div>\n<!-- /wp:column -->'
    cols = [txt_col, img_col] if reverse else [img_col, txt_col]
    c = ('<!-- wp:columns {"verticalAlignment":"center","className":"nhh-split' + (' nhh-split--reverse' if reverse else '') + '","style":{"spacing":{"blockGap":{"left":"72px","top":"32px"}}}} -->\n'
         '<div class="wp-block-columns are-vertically-aligned-center nhh-split' + (' nhh-split--reverse' if reverse else '') + '">' + '\n\n'.join(cols) + '</div>\n<!-- /wp:columns -->')
    return band([c], warm)


def photo_strip(h2, text, images, eyebrow_text=None, warm=False):
    head = ([eyebrow(eyebrow_text)] if eyebrow_text else []) + [h(2, h2)] + ([p(text)] if text else [])
    grid = ('<!-- wp:group {"align":"wide","className":"nhh-photo-strip","style":{"spacing":{"margin":{"top":"40px"}}},"layout":{"type":"default"}} -->\n'
            '<div class="wp-block-group alignwide nhh-photo-strip" style="margin-top:40px">' + '\n\n'.join(theme_img(f, a, '4/5') for f, a in images) + '</div>\n<!-- /wp:group -->')
    return band(head + [grid], warm)


def detail_grid(h2, text, entries, eyebrow_text=None, warm=False):
    """Craftsmanship details: photo + short caption, four across (two on phones)."""
    head = ([eyebrow(eyebrow_text)] if eyebrow_text else []) + [h(2, h2)] + ([p(text)] if text else [])
    figs = []
    for f, alt, cap in entries:
        figs.append('<!-- wp:group {"className":"nhh-detail","layout":{"type":"default"}} -->\n<div class="wp-block-group nhh-detail">'
                    + theme_img(f, alt, '4/5') + '\n\n'
                    + f'<!-- wp:paragraph {{"className":"nhh-detail__caption"}} -->\n<p class="nhh-detail__caption">{cap}</p>\n<!-- /wp:paragraph --></div>\n<!-- /wp:group -->')
    grid = ('<!-- wp:group {"align":"wide","className":"nhh-details","style":{"spacing":{"margin":{"top":"40px"}}},"layout":{"type":"default"}} -->\n'
            '<div class="wp-block-group alignwide nhh-details" style="margin-top:40px">' + '\n\n'.join(figs) + '</div>\n<!-- /wp:group -->')
    return band(head + [grid], warm)


def link_row(h2, entries, eyebrow_text=None):
    """A quiet row of secondary services: title, one line, arrow link."""
    cols = []
    for title, text, href in entries:
        cols.append('<!-- wp:column -->\n<div class="wp-block-column">' + h(3, title, 'title') + '\n\n' + p(text) + '\n\n'
                    + p(f'<a href="{href}">Learn more</a>', '{"className":"is-style-arrow-link"}', 'is-style-arrow-link') + '</div>\n<!-- /wp:column -->')
    row = ('<!-- wp:columns {"className":"nhh-link-row","style":{"spacing":{"blockGap":{"left":"40px","top":"32px"},"margin":{"top":"32px"}}}} -->\n<div class="wp-block-columns nhh-link-row" style="margin-top:32px">'
           + '\n\n'.join(cols) + '</div>\n<!-- /wp:columns -->')
    return band(([eyebrow(eyebrow_text)] if eyebrow_text else []) + [h(2, h2), row])


def numbered_steps(h2, intro, entries, eyebrow_text=None, warm=False):
    """Numbered steps without icons: large serif numeral, title, text."""
    cols = []
    for i, (title, text) in enumerate(entries, 1):
        cols.append('<!-- wp:column {"className":"nhh-step"} -->\n<div class="wp-block-column nhh-step">'
                    + f'<!-- wp:paragraph {{"className":"nhh-step__num"}} -->\n<p class="nhh-step__num">0{i}</p>\n<!-- /wp:paragraph -->\n\n'
                    + h(3, title, 'title') + '\n\n' + p(text) + '</div>\n<!-- /wp:column -->')
    row = ('<!-- wp:columns {"style":{"spacing":{"blockGap":{"left":"48px","top":"40px"},"margin":{"top":"40px"}}}} -->\n<div class="wp-block-columns" style="margin-top:40px">'
           + '\n\n'.join(cols) + '</div>\n<!-- /wp:columns -->')
    head = ([eyebrow(eyebrow_text)] if eyebrow_text else []) + [h(2, h2)] + ([lead(intro)] if intro else [])
    return band(head + [row], warm)


def cover_hero(img, alt, eyebrow_text, h1, lead_text, btns, focal=None):
    """Full-width photo header with the title over a soft dark gradient."""
    url = f"<?php echo esc_url( get_theme_file_uri( 'assets/images/{img}' ) ); ?>"
    grad = 'linear-gradient(90deg, rgba(35,31,32,0.62) 0%, rgba(35,31,32,0.28) 55%, rgba(35,31,32,0) 100%), linear-gradient(180deg, rgba(35,31,32,0.35) 0%, rgba(35,31,32,0) 24%, rgba(35,31,32,0.10) 48%, rgba(35,31,32,0.60) 100%)'
    fp = f',"focalPoint":{{"x":{focal[0]},"y":{focal[1]}}}' if focal else ''
    pos = f' style="object-position:{int(focal[0]*100)}% {int(focal[1]*100)}%"' if focal else ''
    btn_html = []
    for i, (label, href) in enumerate(btns):
        if i == 0:
            btn_html.append(f'<!-- wp:button -->\n<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="{href}">{E(label)}</a></div>\n<!-- /wp:button -->')
        else:
            btn_html.append(f'<!-- wp:button {{"className":"is-style-outline-light"}} -->\n<div class="wp-block-button is-style-outline-light"><a class="wp-block-button__link wp-element-button" href="{href}">{E(label)}</a></div>\n<!-- /wp:button -->')
    inner = ('<!-- wp:paragraph {"className":"is-style-eyebrow","textColor":"surface-page"} -->\n'
             f'<p class="is-style-eyebrow has-surface-page-color has-text-color">{E(eyebrow_text)}</p>\n<!-- /wp:paragraph -->\n\n'
             f'<!-- wp:heading {{"level":1,"className":"nhh-measure-wide","textColor":"surface-page"}} -->\n<h1 class="wp-block-heading nhh-measure-wide has-surface-page-color has-text-color">{E(h1)}</h1>\n<!-- /wp:heading -->\n\n'
             '<!-- wp:paragraph {"className":"nhh-measure","textColor":"surface-page","fontSize":"body-lg"} -->\n'
             f'<p class="nhh-measure has-surface-page-color has-text-color has-body-lg-font-size">{E(lead_text)}</p>\n<!-- /wp:paragraph -->\n\n'
             '<!-- wp:buttons {"style":{"spacing":{"margin":{"top":"32px"}}}} -->\n<div class="wp-block-buttons" style="margin-top:32px">' + '\n\n'.join(btn_html) + '</div>\n<!-- /wp:buttons -->')
    return (f'<!-- wp:cover {{"url":"{url}","alt":"{E(alt)}","dimRatio":100,"customGradient":"{grad}","isUserOverlayColor":true,"minHeight":78,"minHeightUnit":"vh","contentPosition":"bottom left","isDark":true,"align":"full","className":"nhh-page-hero"{fp},"style":{{"spacing":{{"padding":{{"bottom":"80px","top":"160px"}}}}}},"layout":{{"type":"constrained","contentSize":"1240px"}}}} -->\n'
            f'<div class="wp-block-cover alignfull is-dark nhh-page-hero has-custom-content-position is-position-bottom-left" style="padding-top:160px;padding-bottom:80px;min-height:78vh">'
            f'<img class="wp-block-cover__image-background" alt="{E(alt)}" src="{url}" data-object-fit="cover"{pos}/>'
            f'<span aria-hidden="true" class="wp-block-cover__background has-background-dim-100 has-background-dim wp-block-cover__gradient-background has-background-gradient" style="background:{grad}"></span>'
            '<div class="wp-block-cover__inner-container">' + inner + '</div></div>\n<!-- /wp:cover -->')


# ---------------------------------------------------------------- the book (0.6.25)
BOOK_URL = 'https://www.amazon.com/dp/B0FN6L1XVQ'
BOOK_TITLE = 'Building Your Next Horizon'
BOOK_SUB = 'Clear Answers for Lake Norman Families Ready to Renovate or Build Their Dream Home'


def book_cover(width=235):
    return ('<!-- wp:image {"width":"' + str(width) + 'px","sizeSlug":"full","linkDestination":"custom","className":"nhh-book-cover"} -->\n'
            f'<figure class="wp-block-image size-full is-resized nhh-book-cover"><a href="{BOOK_URL}" target="_blank" rel="noopener">'
            f"<img src=\"<?php echo esc_url( get_theme_file_uri( 'assets/images/book/building-your-next-horizon.webp' ) ); ?>\" "
            f'alt="Cover of {BOOK_TITLE} by Matt Phillips" style="width:{width}px"/></a></figure>\n<!-- /wp:image -->')


def book_section(warm=False):
    text = [eyebrow('The book'), h(2, BOOK_TITLE),
            lead(E(BOOK_SUB) + '.'),
            p(E('Matt wrote this book to answer the questions families ask us before they ever sign a contract: whether to renovate or build new, what makes Lake Norman land tricky (shoreline buffers, septic, soil and rock), how open-book budgeting works, what to expect from permits and HOAs, and what happens at each of our seven steps.')),
            p('<strong>' + E('Every family we meet for a site visit gets a free copy.') + '</strong> ' + E('It is also available on Amazon in paperback and Kindle.')),
            buttons([('Schedule a site visit', '/contact-us/#inquiry'), ('See it on Amazon', BOOK_URL)])]
    cols = ('<!-- wp:columns {"verticalAlignment":"center","className":"nhh-book","style":{"spacing":{"blockGap":{"left":"64px","top":"32px"}}}} -->\n'
            '<div class="wp-block-columns are-vertically-aligned-center nhh-book">'
            '<!-- wp:column {"verticalAlignment":"center","width":"32%"} -->\n<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:32%">' + book_cover() + '</div>\n<!-- /wp:column -->\n\n'
            '<!-- wp:column {"verticalAlignment":"center","width":"68%"} -->\n<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:68%">' + '\n\n'.join(text) + '</div>\n<!-- /wp:column --></div>\n<!-- /wp:columns -->')
    return band([cols], warm, anchor='book')


# ---------------------------------------------------------------- county guide offer (0.6.38)
# Which free building guide each location page offers (theme assets/guides/{key}-county-building-guide.pdf).
GUIDE_FOR = {
    'denver-nc': 'lincoln', 'lincolnton-nc': 'lincoln', 'iron-station-nc': 'lincoln',
    'sherrills-ford-nc': 'catawba', 'maiden-nc': 'catawba', 'newton-nc': 'catawba', 'conover-nc': 'catawba', 'hickory-nc': 'catawba',
    'cornelius-nc': 'mecklenburg', 'huntersville-nc': 'mecklenburg', 'davidsonnc': 'mecklenburg',
    'mooresville-nc': 'iredell', 'troutman-nc': 'iredell', 'statesville-nc': 'iredell',
    'lake-hickory': 'lake-hickory',
    # Neighborhood pages (0.6.44)
    'the-peninsula': 'mecklenburg', 'westport': 'lincoln', 'sailview': 'lincoln', 'the-point': 'iredell',
    'the-farms': 'iredell', 'verdict-ridge': 'lincoln', 'pebble-bay': 'catawba', 'sailview-east-harbor-oaks': 'lincoln',
    'trilogy-lake-norman': 'lincoln', 'lakeview-shores': 'iredell', 'the-harbour-at-the-pointe': 'iredell', 'birkdale': 'mecklenburg',
}
GUIDE_AREA = {'lincoln': 'Lincoln County', 'catawba': 'Catawba County', 'iredell': 'Iredell County',
              'mecklenburg': 'Mecklenburg County', 'lake-hickory': 'Lake Hickory'}


def guide_place(slug, town, key):
    """Where the guide cover's alt text says the homes are: "in Conover, NC", "in Sailview", "on Lake Hickory".
    Names the page's place so Rank Math finds the focus keyword in an image alt (0.6.54)."""
    if key == 'lake-hickory' and slug == 'lake-hickory':
        return 'on Lake Hickory'
    if slug.endswith('-nc') or slug == 'davidsonnc':
        return f'in {town}, NC'
    return f'in {town}'


def guide_offer(slug, town):
    """The free building guide for the page's county (or Lake Hickory), with a short form."""
    key = GUIDE_FOR.get(slug)
    if not key:
        return ''
    area = GUIDE_AREA[key]
    where = 'on Lake Hickory' if key == 'lake-hickory' else f'in {area}'
    scope = ('the four counties around the lake' if key == 'lake-hickory' else f'{town} and the rest of {area}')
    img = ('<!-- wp:image {"sizeSlug":"full","className":"nhh-guide-offer__cover"} -->\n<figure class="wp-block-image size-full nhh-guide-offer__cover">'
           f"<img src=\"<?php echo esc_url( get_theme_file_uri( 'assets/images/guides/{key}-cover.webp' ) ); ?>\" "
           f'alt="Cover of the free {E(area)} building guide for homes {E(guide_place(slug, town, key))}" width="612" height="792"/></figure>\n<!-- /wp:image -->')
    lis = ''.join(f'<!-- wp:list-item -->\n<li>{E(x)}</li>\n<!-- /wp:list-item -->' for x in (
        'Who issues permits and handles well and septic',
        'Lake buffers and Duke Energy shoreline permits',
        'What to check before you buy, design or renovate'))
    text = [eyebrow(f'Free {area} building guide'),
            h(2, f'Building or renovating {where}?'),
            p(E(f'Get our free four-page guide. It covers the offices, rules and early questions for {scope}, written by a builder who has worked here since 2003.')),
            '<!-- wp:list {"className":"nhh-checks"} -->\n<ul class="wp-block-list nhh-checks">' + lis + '</ul>\n<!-- /wp:list -->']
    left = ('<!-- wp:columns {"verticalAlignment":"center","className":"nhh-guide-offer__intro","style":{"spacing":{"blockGap":{"left":"32px","top":"20px"}}}} -->\n<div class="wp-block-columns are-vertically-aligned-center nhh-guide-offer__intro">'
            '<!-- wp:column {"verticalAlignment":"center","width":"34%"} -->\n<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:34%">' + img + '</div>\n<!-- /wp:column -->\n\n'
            '<!-- wp:column {"verticalAlignment":"center","width":"66%"} -->\n<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:66%">' + '\n\n'.join(text) + '</div>\n<!-- /wp:column --></div>\n<!-- /wp:columns -->')
    card = (p('Get the free guide', cls='nhh-guide-offer__title') + '\n\n'
            + f'<!-- wp:shortcode -->\n[nhh_guide_form county="{key}"]\n<!-- /wp:shortcode -->')
    cols = ('<!-- wp:columns {"verticalAlignment":"center","className":"nhh-guide-offer","style":{"spacing":{"blockGap":{"left":"64px","top":"32px"}}}} -->\n<div class="wp-block-columns are-vertically-aligned-center nhh-guide-offer">'
            '<!-- wp:column {"verticalAlignment":"center","width":"58%"} -->\n<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:58%">' + left + '</div>\n<!-- /wp:column -->\n\n'
            '<!-- wp:column {"verticalAlignment":"center","width":"42%","className":"nhh-lp-form-card"} -->\n<div class="wp-block-column is-vertically-aligned-center nhh-lp-form-card" style="flex-basis:42%">' + card + '</div>\n<!-- /wp:column --></div>\n<!-- /wp:columns -->')
    return band([cols], warm=True, anchor='guide')


def hero_with_guide(header_html, slug, town):
    """Page header with the free guide card beside it, above the fold (0.6.39).

    Takes the header() group and puts its content in a left column; the right column is a compact
    card with the guide cover and the guide form, preset to the page's guide."""
    key = GUIDE_FOR.get(slug)
    if not key:
        return header_html
    area = GUIDE_AREA[key]
    start = header_html.index('<div class="wp-block-group"')
    start = header_html.index('>', start) + 1
    end = header_html.rindex('</div>\n<!-- /wp:group -->')
    inner = header_html[start:end]
    img = ('<!-- wp:image {"sizeSlug":"full","className":"nhh-hero-guide__cover"} -->\n<figure class="wp-block-image size-full nhh-hero-guide__cover">'
           f"<img src=\"<?php echo esc_url( get_theme_file_uri( 'assets/images/guides/{key}-cover.webp' ) ); ?>\" "
           f'alt="Cover of the free {E(area)} building guide for homes {E(guide_place(slug, town, key))}" width="612" height="792"/></figure>\n<!-- /wp:image -->')
    top = ('<!-- wp:group {"className":"nhh-hero-guide__top","layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"center"}} -->\n'
           '<div class="wp-block-group nhh-hero-guide__top">' + img
           + '<!-- wp:group {"layout":{"type":"default"}} -->\n<div class="wp-block-group">'
           + p(E(f'Free {area} building guide'), cls='nhh-lp-guide-kicker')
           + p('Get the free guide', cls='nhh-guide-offer__title')
           + p(E('Permits, septic, lake rules and what to check first. Four pages, free.'), cls='nhh-hero-guide__sub')
           + '</div>\n<!-- /wp:group --></div>\n<!-- /wp:group -->')
    card = top + '\n\n' + f'<!-- wp:shortcode -->\n[nhh_guide_form county="{key}"]\n<!-- /wp:shortcode -->'
    cols = ('<!-- wp:columns {"verticalAlignment":"center","className":"nhh-hero-guide","style":{"spacing":{"blockGap":{"left":"64px","top":"32px"}}}} -->\n'
            '<div class="wp-block-columns are-vertically-aligned-center nhh-hero-guide">'
            '<!-- wp:column {"verticalAlignment":"center","width":"56%"} -->\n<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:56%">' + inner + '</div>\n<!-- /wp:column -->\n\n'
            '<!-- wp:column {"verticalAlignment":"center","width":"44%","anchor":"guide","className":"nhh-lp-form-card nhh-hero-guide__card"} -->\n'
            '<div id="guide" class="wp-block-column is-vertically-aligned-center nhh-lp-form-card nhh-hero-guide__card" style="flex-basis:44%">' + card + '</div>\n<!-- /wp:column --></div>\n<!-- /wp:columns -->')
    return ('<!-- wp:group {"className":"nhh-hero-guide-wrap","style":{"spacing":{"padding":{"top":"40px","bottom":"48px"}}},"layout":{"type":"constrained","contentSize":"1240px"}} -->\n'
            '<div class="wp-block-group nhh-hero-guide-wrap" style="padding-top:40px;padding-bottom:48px">' + cols + '</div>\n<!-- /wp:group -->')


def veteran_badge(width=240):
    """The veteran-owned small business mark (Matt Phillips is a veteran; confirmed 2026-12-09)."""
    return ('<!-- wp:image {"width":"' + str(width) + 'px","sizeSlug":"full","className":"nhh-veteran-badge"} -->\n'
            '<figure class="wp-block-image size-full is-resized nhh-veteran-badge"><img src="<?php echo esc_url( get_theme_file_uri( \'assets/images/badges/veteran-owned.webp\' ) ); ?>" '
            f'alt="Veteran-owned small business" width="480" height="68" style="width:{width}px"/></figure>\n<!-- /wp:image -->')
