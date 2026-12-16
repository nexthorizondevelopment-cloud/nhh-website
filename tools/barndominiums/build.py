"""Build the Barndominiums service page pattern (theme patterns/barndominiums.php) from the copy
Matt approved Dec 16, 2026 (Claude Doc "Barndominiums page: copy for approval").
Run: python3 tools/barndominiums/build.py
"""
import html, pathlib, re
ROOT = pathlib.Path(__file__).resolve().parents[2]
OUT = ROOT / "wordpress/themes/nhh-theme/patterns/barndominiums.php"
E = lambda s: html.escape(s, quote=False)

def para(h, cls=None):
    if cls:
        return f'<!-- wp:paragraph {{"className":"{cls}"}} -->\n<p class="{cls}">{h}</p>\n<!-- /wp:paragraph -->'
    return f"<!-- wp:paragraph -->\n<p>{h}</p>\n<!-- /wp:paragraph -->"

def h2(t, eyebrow=None):
    out = ""
    if eyebrow:
        out += f'<!-- wp:paragraph {{"className":"is-style-eyebrow","textColor":"horizon-blue"}} -->\n<p class="is-style-eyebrow has-horizon-blue-color has-text-color">{E(eyebrow)}</p>\n<!-- /wp:paragraph -->\n\n'
    return out + f'<!-- wp:heading -->\n<h2 class="wp-block-heading">{t}</h2>\n<!-- /wp:heading -->'

def ul(items, cls="is-style-checklist"):
    li = "".join(f"<!-- wp:list-item -->\n<li>{i}</li>\n<!-- /wp:list-item -->" for i in items)
    return f'<!-- wp:list {{"className":"{cls}"}} -->\n<ul class="wp-block-list {cls}">{li}</ul>\n<!-- /wp:list -->'

def ol(items):
    li = "".join(f"<!-- wp:list-item -->\n<li>{i}</li>\n<!-- /wp:list-item -->" for i in items)
    return f'<!-- wp:list {{"ordered":true}} -->\n<ol class="wp-block-list">{li}</ol>\n<!-- /wp:list -->'

def band(inner, warm=False, size="1240px", anchor=None):
    a = f'"anchor":"{anchor}",' if anchor else ""
    idattr = f' id="{anchor}"' if anchor else ""
    if warm:
        return (f'<!-- wp:group {{{a}"align":"full","backgroundColor":"surface-warm","style":{{"spacing":{{"padding":{{"top":"var:preset|spacing|section","bottom":"var:preset|spacing|section"}}}}}},"layout":{{"type":"constrained","contentSize":"{size}"}}}} -->\n'
                f'<div{idattr} class="wp-block-group alignfull has-surface-warm-background-color has-background" style="padding-top:var(--wp--preset--spacing--section);padding-bottom:var(--wp--preset--spacing--section)">' + "\n\n".join(inner) + "</div>\n<!-- /wp:group -->")
    return (f'<!-- wp:group {{{a}"style":{{"spacing":{{"padding":{{"top":"var:preset|spacing|section","bottom":"var:preset|spacing|section"}}}}}},"layout":{{"type":"constrained","contentSize":"{size}"}}}} -->\n'
            f'<div{idattr} class="wp-block-group" style="padding-top:var(--wp--preset--spacing--section);padding-bottom:var(--wp--preset--spacing--section)">' + "\n\n".join(inner) + "</div>\n<!-- /wp:group -->")

def table(head, rows):
    th = "".join(f"<th>{c}</th>" for c in head)
    tr = "".join("<tr>" + "".join(f"<td>{c}</td>" for c in r) + "</tr>" for r in rows)
    return f'<!-- wp:table {{"className":"nhh-faq-table nhh-space-table"}} -->\n<figure class="wp-block-table nhh-faq-table nhh-space-table"><table><thead><tr>{th}</tr></thead><tbody>{tr}</tbody></table></figure>\n<!-- /wp:table -->'

def figure(src, media_id, alt, caption):
    """A Media Library image with a caption. Renderings must say so in the caption."""
    return (f'<!-- wp:image {{"id":{media_id},"sizeSlug":"full","linkDestination":"none","aspectRatio":"3/2","scale":"cover","className":"nhh-rounded","style":{{"spacing":{{"margin":{{"top":"40px"}}}}}}}} -->\n'
            f'<figure class="wp-block-image size-full nhh-rounded" style="margin-top:40px"><img src="{src}" alt="{E(alt)}" class="wp-image-{media_id}" style="aspect-ratio:3/2;object-fit:cover"/>'
            f'<figcaption class="wp-element-caption">{E(caption)}</figcaption></figure>\n<!-- /wp:image -->')

def details(q, a):
    return f'<!-- wp:details {{"className":"nhh-faq-item"}} -->\n<details class="wp-block-details nhh-faq-item"><summary>{E(q)}</summary>' + "\n\n".join(para(x) for x in a) + "</details>\n<!-- /wp:details -->"

head = '''<?php
/**
 * Title: Barndominiums page
 * Slug: nhh/barndominiums
 * Categories: nhh-pages
 * Description: /custom-homes/barndominiums/ (theme 0.6.80): custom barndominiums for car collections, courts, gyms and golf simulators. Copy approved by Matt, Dec 16, 2026. Built by tools/barndominiums/build.py.
 *
 * @package NHH_Theme
 */
?>
<!-- wp:group {"style":{"spacing":{"padding":{"top":"48px","bottom":"56px"}}},"layout":{"type":"constrained","contentSize":"1240px"}} -->
<div class="wp-block-group" style="padding-top:48px;padding-bottom:56px"><!-- wp:nhh/breadcrumbs /-->

<!-- wp:paragraph {"className":"is-style-eyebrow","textColor":"horizon-blue","style":{"spacing":{"margin":{"top":"40px"}}}} -->
<p class="is-style-eyebrow has-horizon-blue-color has-text-color" style="margin-top:40px">Custom barndominiums</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":1,"className":"nhh-measure-wide"} -->
<h1 class="wp-block-heading nhh-measure-wide">A Barndominium Built Around the Space You Want</h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"nhh-measure","fontSize":"body-lg","style":{"typography":{"fontWeight":"300","lineHeight":"1.65"}}} -->
<p class="nhh-measure has-body-lg-font-size" style="font-weight:300;line-height:1.65">Some clients want a home with a garage. Others want a garage, a court and a golf bay with a home attached. These are not shells or kits: every barndominium we build is a custom, finished space, starting at $300,000. We design and build custom barndominiums from Lake Norman to Lake Hickory for people who need big, open, finished space: room for a car collection, an indoor pickleball or basketball court, a home gym or a golf simulator, with living space that feels like a custom home.</p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="#inquiry">Start a conversation</a></div>
<!-- /wp:button -->

<!-- wp:button {"className":"is-style-outline"} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="/projects/barndominium-with-basement-denver/">See the barndominium we're building</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->

'''

sections = []
sections.append(band([h2("What we build into a barndominium", "Built for how you live and play"), ul([
    "<strong>Car collection garages.</strong> Climate-controlled bays with room to walk around every car, car lifts to double the parking, lighting for display, and a lounge or office looking onto the collection.",
    "<strong>Indoor pickleball and basketball courts.</strong> Clear, open floor with the ceiling height and lighting to play year-round.",
    "<strong>Home gyms.</strong> A finished training room with space for equipment, mirrors and a place to stretch.",
    "<strong>Golf simulators.</strong> A bay sized for a full swing, with the screen and launch monitor planned from the start.",
    "<strong>Living space.</strong> Bedrooms, a kitchen, a great room and porches finished to the same standard as our custom homes.",
]), figure(
    "/wp-content/uploads/2026/12/barndominium-golf-simulator-conceptual-rendering.webp", 19935,
    "Conceptual rendering of a barndominium golf simulator room under a vaulted ceiling with dark stained beams and a loft overlook",
    "Conceptual rendering: a golf simulator bay under a vaulted, beamed ceiling like the one in the barndominium we're building near Denver. Not a photo of a finished project.",
)], size="880px"))

sections.append(band([h2("How much space does each one need?", "Space planning"),
    para("Plan the building around the activity, not the other way around. These are the published guidelines we start from; your plan is sized during Design &amp; Discovery."),
    table(["Space", "Playing or use area", "Total floor area to plan for", "Ceiling"], [
        ["Pickleball court", "20 x 44 ft court lines", '30 x 60 ft minimum; 34 x 64 ft preferred (<a href="https://usapickleball.org/what-is-pickleball/court-diagram/outdoor-court-construction">USA Pickleball</a>)', "20 ft or more"],
        ["Basketball court, high school size", '84 x 50 ft (<a href="https://coversports.com/resources/gym-guides/high-school-basketball-court-dimensions-markings">NFHS dimensions</a>)', "Plus room around the lines", "20 ft or more"],
        ["Basketball half court", "42 x 50 ft (high school scale)", "Plus room around the lines", "20 ft or more"],
        ["Golf simulator", "Depends on the system", 'About 15 ft wide or more, with an 18 ft or longer run from screen to launch monitor for one common system (<a href="https://www.trackman.com/blog/how-much-room-for-a-golf-simulator">Trackman</a>)', "10 ft or more"],
        ["Car collection", "Depends on the cars", 'At least 13 to 15 ft of width per car so you can walk and work around each one (<a href="https://thedrive.com/cars-101/39408/creating-the-ultimate-garage-workshop">The Drive</a>), with depth for the longest car plus a work aisle', "Sized to the lift you choose, by the lift maker's spec; our court-height buildings leave room for lifts"],
    ])], warm=True, size="1040px"))

sections.append(band([h2("Why build it with Next Horizon Homes?", "Not a kit"), ul([
    "<strong>It's a custom build, not a shell or a kit.</strong> Every barndominium starts with <a href=\"/preconstruction/\">Design &amp; Discovery</a>: we check the lot, zoning, setbacks, septic and any HOA rules, design the building and the finishes with you, and price it in detail before you sign a construction agreement.",
    "<strong>Built the way the design calls for.</strong> We build with wood framing, wood post-frame or steel, depending on the design and the engineering, with ceilings of 20 feet and more where a court or a collection needs them. One team handles everything from site work to finish: the land, the permits, the structure, the living space and the special rooms.",
    "<strong>A written warranty.</strong> New homes carry a 1-2-10 warranty purchased through PWSC and backed by Zurich, and it stays with the house.",
    "<strong>Licensed and local.</strong> North Carolina General Contractor License #82063, building from Lake Norman to Lake Hickory since 2003.",
])], size="880px"))

sections.append(band([h2("The barndominium we're building now", "Our work"),
    para("Near Denver, NC, we're building a custom barndominium with a full basement. Follow the build, with photos from the job site."),
    '<!-- wp:nhh/project-grid {"source":"featured","slugs":"barndominium-with-basement-denver","count":1,"columns":2} /-->'], warm=True))

sections.append(band([h2("Barndominium plans", "Plans to start from"),
    para("Ten of the most popular barndominium plans from The House Designers, each with an attached garage. Any plan can be adapted to your lot, and courts, gyms and simulator bays are designed into a plan, or added as a connected building, during Design &amp; Discovery."),
    '<!-- wp:nhh/plan-grid {"postType":"property","collection":"barndominium","count":9,"useFilters":false} /-->',
    para('<a href="/custom-home-plans/?collection=barndominium">See all 10 barndominium plans</a>', "is-style-arrow-link"),
    para("Plan designs and images are by The House Designers and shown with their permission. They are not homes we have built.", "nhh-plan-credit")]))

sections.append(band([h2("Where can you build a barndominium?", "Before you buy or design"),
    para("On the right lot, almost anywhere we build, but check three things first: the zoning and setbacks from the county or town, the septic capacity if there's no public sewer, and any HOA or architectural rules, since many neighborhoods restrict barn-style or metal buildings. Acreage outside town limits usually gives the most room. We check all of this before you buy land or commit to a design."),
    '<!-- wp:heading {"level":3,"style":{"spacing":{"margin":{"top":"48px"}}}} -->\n<h3 class="wp-block-heading" style="margin-top:48px">What can you fit on your lot?</h3>\n<!-- /wp:heading -->',
    para("A big barndominium with a court or a collection garage reaches a lot's limits faster than a typical house. These are the rules that decide how big a building can be, in the order we check them:"),
    ol([
        "<strong>Who governs the lot:</strong> the county, or a town if it's inside town limits or its planning area.",
        "<strong>Zoning district and setbacks:</strong> front, side and rear setbacks and the maximum height depend on the lot's zoning district, not just the county.",
        "<strong>Lake buffers:</strong> on Lake Norman and Lake Hickory, North Carolina's Catawba River buffer protects the first 50 feet from full pond (<a href=\"https://www.law.cornell.edu/regulations/north-carolina/15A-N-C-Admin-Code-02B-0614\">15A NCAC 02B .0614</a>). Lincoln County adds a 50-foot setback from the 760-foot full-pond line on lots created after June 30, 2001, and Catawba County applies a 25-foot buffer for most land disturbance near lakes.",
        "<strong>Septic:</strong> where there's no public sewer, the septic field and its repair area take a large share of the lot, and the system's size sets the bedroom count.",
        "<strong>Watershed limits:</strong> water-supply watersheds (Lake Hickory, parts of Huntersville and other areas) can cap how much of a lot is covered by roofs, driveways and courts.",
        "<strong>Accessory building rules:</strong> where a detached garage, shop or court building can sit, how big it can be and how tall. For example, Lincoln County lets a detached garage sit in front of the house on lots next to Lake Norman if it is at least 30 feet from the road.",
        "<strong>HOA rules:</strong> many neighborhoods limit building size, materials, metal siding and outbuildings.",
    ]),
    para("Send us the parcel address. As with our renovation and addition clients, we start with a consultation and a walk of the property, then confirm in Design &amp; Discovery exactly what fits before you buy or design. Our county building guides and town pages cover the local rules in more detail."),
    para('<a href="/custom-homes/build-on-your-lot/">Building on land you already own</a>', "is-style-arrow-link")], warm=True, size="880px"))

faq = [
    ("What is a barndominium?", ["A barndominium is a home built with the open, wide-span form of a barn, usually combining living space with a large garage, shop or recreation space under one roof."]),
    ("Do you build barndominium kits or shells?", ["No. Every barndominium we build is a custom, finished space, designed and priced in Design &amp; Discovery and built by our team from site work to finish."]),
    ("How much does a custom barndominium cost with Next Horizon Homes?", ["Our custom barndominiums start at $300,000, and the final cost depends on the features and selections: the size of the living space, the garage, shop or court space, and the finishes. We price every barndominium in detail during Design &amp; Discovery, before you sign a construction agreement."]),
    ("How do you build barndominiums?", ["With wood framing, wood post-frame or steel, depending on the design and the engineering. Where a court or a collection needs it, we plan ceilings of 20 feet and more."]),
    ("Can a barndominium include an indoor pickleball or basketball court?", ["Yes. We size the building and the ceiling around the court. A pickleball court needs at least 30 x 60 feet of floor, and a high school basketball court measures 84 x 50 feet."]),
    ("How much room does a golf simulator need?", ["It depends on the system, but plan on a ceiling of 10 feet or more and a bay about 15 feet wide. We plan the bay with the system you choose."]),
    ("Can you install car lifts in a barndominium garage?", ["Yes. We size the garage and the ceiling to the lift you choose, following the lift maker's requirements."]),
    ("Do you build barndominiums on land I already own?", ["Yes. We build on your lot and check zoning, setbacks, septic and HOA rules before design starts."]),
    ("Can I build a barndominium in an HOA neighborhood?", ["Sometimes. Many associations restrict barn-style or metal exteriors, so we review the rules before you commit to a design."]),
]
sections.append(band([h2("Barndominiums: Questions We Hear")] + [details(q, a) for q, a in faq], size="840px"))

tail = '\n\n<!-- wp:pattern {"slug":"nhh/service-areas-strip"} /-->\n\n<!-- wp:pattern {"slug":"nhh/inquiry"} /-->\n'
out = head + "\n\n".join(sections) + tail
bad = re.findall(r"&(?![a-z]+;|#\d+;)", re.sub(r"<!--.*?-->", "", out, flags=re.S))
assert not bad, bad[:5]
OUT.write_text(out)
print(OUT)
