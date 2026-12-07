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
            + ('\n\n'.join(([eyebrow(eyebrow_text)] if eyebrow_text else []) + [h(2, h2)] + ([p(intro, '{"className":"nhh-measure"}', 'nhh-measure')] if intro else [])))
            + '</div>\n<!-- /wp:group -->\n\n'
            + p('<a href="/projects/">View all projects</a>', '{"className":"is-style-arrow-link"}', 'is-style-arrow-link')
            + '</div>\n<!-- /wp:group -->')
    grid = f'<!-- wp:nhh/project-grid {{"source":"latest","count":{count},"columns":3,"type":"{ptype}"}} /-->'
    return band([head, grid])


def faq(h2, entries):
    det = []
    for q, a in entries:
        det.append(f'<!-- wp:details -->\n<details class="wp-block-details"><summary>{E(q)}</summary><!-- wp:paragraph -->\n<p>{a}</p>\n<!-- /wp:paragraph --></details>\n<!-- /wp:details -->')
    inner = ('<!-- wp:group {"layout":{"type":"constrained","contentSize":"840px"}} -->\n<div class="wp-block-group">' + h(2, h2) + '\n\n' + '\n\n'.join(det) + '</div>\n<!-- /wp:group -->')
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
    body = body.replace(body[body.index('<?php echo esc_html( is_singular'):body.index('</h2>')], E(f'Let’s Talk About Your {town}, NC Home'))
    body = body.replace('Tell us a little about your plans. Matt will get back to you personally.', E(text))
    body = body.replace('<!-- wp:heading -->\n<h2', eyebrow('Ready to start the conversation?') + '\n\n<!-- wp:heading -->\n<h2', 1)
    return body
