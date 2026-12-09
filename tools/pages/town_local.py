"""Hyperlocal town pages for Denver, Sherrills Ford and Mooresville.

Each page keeps the shared town-page sections (process, plans, land evaluation, contact)
and adds local research: who issues permits, water and sewer, lake rules, schools, parks,
history, a local map, our work nearby, local FAQs and a list of sources.

Facts were checked against the official sources listed on each page in December 2026.
See docs/town-pages-local.md.
"""
import json, os, sys
sys.path.insert(0, os.path.dirname(__file__))
from blocks import *
from towns import STEPS, PLANS, CONTACT
from service_map import OFFICE

HERE = os.path.dirname(__file__)
OUT = os.path.join(HERE, '../../wordpress/themes/nhh-theme/patterns')
CHECKED = 'December 2026'


def A(href, text):
    ext = '' if href.startswith('/') else ' target="_blank" rel="noopener"'
    return f'<a href="{href}"{ext}>{E(text)}</a>'


def facts(entries):
    """'At a glance' grid: label + value (value may hold links)."""
    items = [f'<!-- wp:paragraph {{"className":"nhh-facts__item"}} -->\n<p class="nhh-facts__item"><strong>{E(k)}</strong>{v}</p>\n<!-- /wp:paragraph -->'
             for k, v in entries]
    return ('<!-- wp:group {"className":"nhh-facts","layout":{"type":"default"}} -->\n<div class="wp-block-group nhh-facts">'
            + '\n\n'.join(items) + '</div>\n<!-- /wp:group -->')


def glance(town, entries):
    return band([eyebrow(f'{town} at a glance'), h(2, f'The basics for building in {town}'), facts(entries)], warm=True, top='56px', bottom='56px')


def figure(file, alt, caption, width=475):
    a = {'sizeSlug': 'full', 'linkDestination': 'none', 'className': 'nhh-figure'}
    return (f'<!-- wp:image {json.dumps(a)} -->\n'
            f"<figure class=\"wp-block-image size-full nhh-figure\" style=\"max-width:{width}px\"><img src=\"<?php echo esc_url( get_theme_file_uri( 'assets/images/{file}' ) ); ?>\" alt=\"{E(alt)}\"/>"
            f'<figcaption class="wp-element-caption">{caption}</figcaption></figure>\n<!-- /wp:image -->')


def history(h2, paras, fig, eyebrow_text):
    text = [eyebrow(eyebrow_text), h(2, h2)] + [p(x) for x in paras]
    cols = ('<!-- wp:columns {"verticalAlignment":"center","style":{"spacing":{"blockGap":{"left":"64px","top":"32px"}}}} -->\n'
            '<div class="wp-block-columns are-vertically-aligned-center">'
            '<!-- wp:column {"verticalAlignment":"center","width":"55%"} -->\n<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:55%">' + '\n\n'.join(text) + '</div>\n<!-- /wp:column -->\n\n'
            '<!-- wp:column {"verticalAlignment":"center","width":"45%"} -->\n<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:45%">' + fig + '</div>\n<!-- /wp:column --></div>\n<!-- /wp:columns -->')
    return band([cols])


def know(town, intro, entries):
    """Numbered 'what to know before you build' list."""
    lis = ''.join(f'<!-- wp:list-item -->\n<li><strong>{E(t)}</strong> {b}</li>\n<!-- /wp:list-item -->' for t, b in entries)
    lst = '<!-- wp:list {"ordered":true,"className":"nhh-know"} -->\n<ol class="wp-block-list nhh-know">' + lis + '</ol>\n<!-- /wp:list -->'
    inner = ('<!-- wp:group {"layout":{"type":"constrained","contentSize":"880px","justifyContent":"left"}} -->\n<div class="wp-block-group">'
             + eyebrow('Before you build') + '\n\n' + h(2, f'What to Know About Building in {town}') + '\n\n' + p(intro) + '\n\n' + lst + '</div>\n<!-- /wp:group -->')
    return band([inner], warm=True)


def local_map(town, places, hoods, left=()):
    def li(kind, name, href, lat, lng, note):
        side = ' data-label="left"' if name in left else ''
        a = A(href, name) if href else f'<strong>{E(name)}</strong>'
        return (f'<li class="nhh-map__item" data-kind="{kind}" data-name="{E(name)}" data-lat="{lat}" data-lng="{lng}"{side}>'
                f'<button type="button" class="nhh-map__locate" aria-label="Show {E(name)} on the map"></button>'
                f'<span class="nhh-map__text">{a}<span class="nhh-map__note">{E(note)}</span></span></li>')
    pl = '\n'.join(li('town', *x) for x in places)
    hd = '\n'.join(li('hood', *x) for x in hoods)
    office = (f'<li class="nhh-map__item nhh-map__item--office" data-kind="office" data-name="Our office" data-lat="{OFFICE[0]}" data-lng="{OFFICE[1]}">'
              '<span class="nhh-map__text"><strong>Our office</strong><span class="nhh-map__note">7680 Townsend Dr., Denver, NC 28037</span></span></li>')
    hood_block = f'<div data-group="hood"><h3 class="nhh-map__heading">Neighborhoods we work in</h3>\n<ul class="nhh-map__list">\n{hd}\n</ul></div>\n' if hoods else ''
    html = ('<!-- wp:html -->\n'
            f'<div class="nhh-map nhh-map--local" data-labels="town">\n'
            f'<div class="nhh-map__canvas" role="region" aria-label="Map of places around {E(town)}, NC"></div>\n'
            '<div class="nhh-map__panel">\n'
            '<div class="nhh-map__filters" hidden><button type="button" class="nhh-map__reset" hidden>Reset map</button></div>\n'
            f'<div data-group="town"><h3 class="nhh-map__heading">Around {E(town)}</h3>\n<ul class="nhh-map__list">\n{pl}\n</ul></div>\n'
            + hood_block +
            f'<ul class="nhh-map__list nhh-map__list--office">{office}</ul>\n'
            '</div>\n</div>\n<!-- /wp:html -->')
    return band([eyebrow(f'{town} on the map'), h(2, f'Places to Know Around {town}'),
                 lead('Click a place to see where it sits. Our office in Denver is on the map too.'), html], anchor='local-map')


def our_work(town, intro, entries):
    return link_row(f'Our Work In and Around {town}', entries, eyebrow_text='Projects and neighborhoods') if not intro else \
        band([eyebrow('Projects and neighborhoods'), h(2, f'Our Work In and Around {town}'), p(intro),
              link_row_inner(entries)])


def link_row_inner(entries):
    cols = []
    for title, text, href, label in entries:
        cols.append('<!-- wp:column -->\n<div class="wp-block-column">' + h(3, title, 'title') + '\n\n' + p(text) + '\n\n'
                    + p(f'<a href="{href}">{E(label)}</a>', '{"className":"is-style-arrow-link"}', 'is-style-arrow-link') + '</div>\n<!-- /wp:column -->')
    rows = []
    for i in range(0, len(cols), 4):
        rows.append('<!-- wp:columns {"className":"nhh-link-row","style":{"spacing":{"blockGap":{"left":"40px","top":"32px"},"margin":{"top":"32px"}}}} -->\n<div class="wp-block-columns nhh-link-row" style="margin-top:32px">'
                    + '\n\n'.join(cols[i:i + 4]) + '</div>\n<!-- /wp:columns -->')
    return '\n\n'.join(rows)


def sources(entries):
    lis = ''.join(f'<!-- wp:list-item -->\n<li>{A(u, t)}</li>\n<!-- /wp:list-item -->' for t, u in entries)
    inner = ('<!-- wp:group {"className":"nhh-sources","layout":{"type":"constrained","contentSize":"880px","justifyContent":"left"}} -->\n<div class="wp-block-group nhh-sources">'
             + h(2, 'Sources', 'title') + '\n\n'
             + p(E(f'We checked the local facts on this page against these sources in {CHECKED}. Rules and fees change, so we confirm them for your lot before design starts.')) + '\n\n'
             + '<!-- wp:list -->\n<ul class="wp-block-list">' + lis + '</ul>\n<!-- /wp:list --></div>\n<!-- /wp:group -->')
    return band([inner], top='32px', bottom='48px')


def shared(town):
    plans = band([
        '<!-- wp:columns {"style":{"spacing":{"blockGap":{"left":"64px","top":"24px"}}}} -->\n<div class="wp-block-columns">'
        '<!-- wp:column {"width":"38%"} -->\n<div class="wp-block-column" style="flex-basis:38%">' + h(2, 'Find the Right Starting Point for Your Custom Home') + '</div>\n<!-- /wp:column -->\n\n'
        '<!-- wp:column {"width":"62%"} -->\n<div class="wp-block-column" style="flex-basis:62%">' + '\n\n'.join(p(x) for x in PLANS) + '\n\n'
        + buttons([('Browse home plans', '/custom-home-plans/')]) + '</div>\n<!-- /wp:column --></div>\n<!-- /wp:columns -->'], warm=True)
    land = band([
        '<!-- wp:group {"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between","verticalAlignment":"center"}} -->\n<div class="wp-block-group">'
        + h(2, 'Free Land Evaluation') + '\n\n' + buttons([('Claim Your Free Land Evaluation', '#inquiry')]) + '</div>\n<!-- /wp:group -->'], top='48px', bottom='48px')
    return [steps('How We Guide You From First Call to Move-In', 'Clear guidance and support from your first meeting to our collaborative celebration.', [(a, E(b)) for a, b in STEPS]),
            plans, land]


def write(slug, town, sections, cta):
    head = f"""<?php
/**
 * Title: {town} town page
 * Slug: nhh/town-{slug}
 * Categories: nhh-pages
 * Description: The {town}, NC service area page, with local research (see docs/town-pages-local.md).
 *
 * @package NHH_Theme
 */
?>
"""
    # The free county guide goes before the source list (or at the end).
    offer = guide_offer(slug, town)
    if offer:
        at = next((i for i, x in enumerate(sections) if 'nhh-sources' in x), len(sections))
        sections = sections[:at] + [offer] + sections[at:]
    body = head + '\n\n'.join(sections) + '\n\n<!-- wp:pattern {"slug":"nhh/service-areas-strip"} /-->\n\n' + inquiry_for(town, cta)
    open(os.path.join(OUT, f'town-{slug}.php'), 'w').write(body)
    print('wrote', slug)


# Official and primary sources used on the pages.
S = dict(
    lincoln_permits=('Lincoln County Planning & Inspections', 'https://www.lincolncountync.gov/104'),
    lincoln_app=('Lincoln County residential building permit application', 'https://www.lincolncountync.gov/DocumentCenter/View/7022'),
    lincoln_utilities=('Lincoln County Utility Services (water and sewer)', 'https://lincolncountync.gov/236'),
    lincoln_parks=('Lincoln County Parks and Facilities', 'https://lincolncountync.gov/2549/Lincoln-County-Parks-and-Facilities'),
    thread=('Carolina Thread Trail: Rock Springs Nature Preserve', 'https://www.carolinathreadtrailmap.org/trails/trail/rock-springs-park'),
    ncpedia_rock=('NCpedia: Rock Springs Camp Meeting', 'https://www.ncpedia.org/node/13579'),
    loc_rock=('Library of Congress: Old Camp Meeting, Denver (1938)', 'https://www.loc.gov/pictures/item/2017888530/'),
    elhs=('Lincoln County Schools: East Lincoln High School', 'https://www.lcsnc.org/ELHS'),
    duke=('Duke Energy Lake Services: permits for shoreline activities', 'https://www.duke-energy.com/community/lakes/services/permits-shoreline-activities'),
    duke_smp=('Duke Energy: Catawba-Wateree Shoreline Management Plan', 'https://www.duke-energy.com/community/lakes/services/cw-shoreline-management-plan'),
    catawba_permits=('Catawba County Permit Center: residential permit process', 'https://catawbacountync.gov/county-services/utilities-and-engineering/building-services/permit-services/permit-information/'),
    catawba_eh=('Catawba County Environmental Health: septic systems', 'https://catawbacountync.gov/county-services/environmental-health/septic-wells/'),
    catawba_ws=('Catawba County Utilities & Engineering: water and sewer', 'https://catawbacountync.gov/departments/utilities-and-engineering/water-sewer/'),
    catawba_buffer=('Catawba County erosion and sedimentation control', 'https://catawbacountync.gov/departments/utilities-and-engineering/erosion-control-sedimentation-control/'),
    mcp=('Catawba County: Mountain Creek Park opening', 'https://catawbacountync.gov/news/catawba-county-celebrates-opening-of-mountain-creek-park/'),
    ccs=('Catawba County Schools: schools by feeder', 'https://catawbaschools.net/district-map'),
    gazetteer=('NCpedia gazetteer: Sherrills Ford', 'https://dev.ncpedia.org/gazetteer/browse/All?page=1715'),
    moores_permits=('Town of Mooresville Building Permitting & Inspections', 'https://mooresvillenc.gov/government/departments/building_permitting___inspections/'),
    moores_faq=('Town of Mooresville FAQs (town limits, water and sewer)', 'https://MooresvilleNC.gov/how_do_i/town_faqs.php'),
    moores_util=('Town of Mooresville Public Utilities', 'https://mooresvillenc.gov/government/departments/public_utilities/'),
    moores_county=('Iredell Free News: Mooresville takes over permits (2023)', 'https://iredellfreenews.com/?p=58195'),
    liberty=('Town of Mooresville: Liberty Park', 'https://mooresvillenc.gov/government/departments/parks___recreation/parks/liberty_park.php'),
    mazeppa=('Town of Mooresville: Mazeppa Park', 'https://www.mooresvillenc.gov/government/departments/parks___recreation/parks/mazeppa_park.php'),
    mgsd=('Mooresville Graded School District: school zoning', 'https://www.mgsd.k12.nc.us/about-us/mgsd-re-districting-information'),
    ag=('NC Attorney General opinion on Mooresville Graded School District boundaries', 'https://ncdoj.gov/?p=9071'),
)


# ------------------------------------------------------------------ Denver
DENVER = dict(
    slug='denver-nc', town='Denver',
    header=header('Custom homes & renovations in Denver, NC', 'Building and Renovating in Denver, NC', [
        'Denver is home base for us. Our office is on Townsend Drive, and we build and renovate across eastern Lincoln County, from lakefront lots on the west shore of Lake Norman to acreage off NC 16 and NC 73.',
        'This page covers what we tell people who are building here or moving here: who issues permits, how water and sewer work, the lake rules that shape a waterfront lot, and what Denver is like to live in.'],
        [('Start a conversation', '#inquiry'), ('See the local map', '#local-map')]),
    glance=[
        ('County', 'Lincoln County. Denver is unincorporated, so county offices handle permits and services.'),
        ('Building permits', A('https://www.lincolncountync.gov/104', 'Lincoln County Planning & Inspections') + ', 115 W. Main St., Lincolnton'),
        ('Water and sewer', 'Lincoln County Public Works where its lines reach; a private well and septic system elsewhere'),
        ('Public schools', 'Lincoln County Schools, including East Lincoln Middle and East Lincoln High'),
        ('The lake', 'Lake Norman’s west shore. Docks and shoreline work need a Duke Energy permit'),
        ('ZIP code', '28037'),
    ],
    history=history('A Farming Community With a Long Memory', [
        E('Denver grew up as a small farming community along old NC 16. Its best-known landmark is the Rock Springs Camp Meeting Ground on Campground Road. A camp meeting has been held there nearly every summer since the land was bought in 1830, which makes it the oldest camp meeting in North Carolina.'),
        E('The grounds are listed on the National Register of Historic Places. Families still return each August to the rows of simple wooden “tents” around the open-air arbor.'),
        E('Today the lake and new neighborhoods have changed Denver a lot, but that sense of place is a big part of why people choose it.')],
        figure('towns/denver-rock-springs-arbor-1938.webp', 'Open-air wooden arbor with a hipped roof and benches under oak trees at Rock Springs Camp Meeting Ground',
               'The arbor at Rock Springs Camp Meeting Ground, photographed in 1938 by Frances Benjamin Johnston. ' + A('https://www.loc.gov/pictures/item/2017888530/', 'Library of Congress') + ', Carnegie Survey of the Architecture of the South.'),
        'Denver history'),
    living=items('Everyday Life in Denver', None, [
        ('Rock Springs Nature Preserve', E('A Lincoln County park on Pine Ridge Drive with walking trails, a large playground, a picnic shelter and an amphitheater. Part of its trail network is on the Carolina Thread Trail.')),
        ('East Lincoln Park', E('Baseball and softball fields, a multipurpose field and a picnic shelter on Optimist Club Road, next to the East Lincoln Community Center.')),
        ('Schools', E('Lincoln County Schools serves Denver. East Lincoln High School on NC 73 opened in 1967, and Lincoln Charter has a Denver campus. School assignment depends on your address, so check it with the district before you buy.')),
        ('Getting around', E('NC 16 runs south toward Charlotte, and NC 73 heads east across the Catawba River toward Huntersville. Most errands happen along NC 16 Business and NC 73.')),
    ], eyebrow_text='Living here', per_row=2),
    know=know('Denver', E('Most of these come up before a house is ever drawn. We check them for your lot first, so the plan and the budget fit the rules.'), [
        ('Permits come from the county.', E('Denver has no town hall. Lincoln County Planning & Inspections in Lincolnton reviews zoning and issues building and trade permits for Denver addresses, and its inspectors handle the inspections. We prepare and submit the applications.')),
        ('Find out if the lot has public water and sewer.', E('Lincoln County Public Works runs water and sewer lines in parts of eastern Lincoln County and charges system development fees for new connections. Where the lines don’t reach, the home needs a private well and a septic permit, and the soil test decides where the house and drain field can go.')),
        ('Waterfront lots keep a 50-foot buffer.', E('Lincoln County’s residential permit application notes that lots created after June 30, 2001 must keep a 50-foot setback from the 760-foot full-pond elevation of Lake Norman, under the state’s Catawba River buffer rules. That line shapes where the house, patio and pool can sit.')),
        ('Docks and shoreline work need Duke Energy.', E('Duke Energy owns or controls the lakebed and manages the shoreline. A new dock or pier, or work to stabilize the shoreline, needs a permit from Duke Energy Lake Services, which reviews your lot against its Shoreline Management Plan.')),
        ('Watershed limits can cap hard surfaces.', E('Much of eastern Lincoln County drains to Lake Norman, which is the county’s drinking water source. Lots in the water supply watershed can have a limit on how much of the lot is covered by roofs, driveways and patios, and the permit application asks for it.')),
    ]),
    map=local_map('Denver', [
        ('Rock Springs Camp Meeting Ground', 'https://www.ncpedia.org/node/13579', 35.5417, -81.0237, 'Campground Rd · on the National Register'),
        ('Rock Springs Nature Preserve', 'https://www.carolinathreadtrailmap.org/trails/trail/rock-springs-park', 35.5335, -81.0101, 'Pine Ridge Dr · trails and playground'),
        ('East Lincoln Park', 'https://lincolncountync.gov/2549/Lincoln-County-Parks-and-Facilities', 35.4739, -81.0018, 'Optimist Club Rd · ball fields'),
        ('East Lincoln High School', 'https://www.lcsnc.org/ELHS', 35.4543, -81.0257, 'NC 73 · Lincoln County Schools'),
    ], [
        ('Sailview', '/sailview/', 35.5248, -80.9713, 'Lake Norman neighborhood'),
        ('Harbor Oaks', '/sailview-east-harbor-oaks/', 35.5369, -80.9992, 'Sailview East'),
        ('Westport', '/westport/', 35.5040, -80.9875, 'Lake Norman neighborhood'),
        ('Verdict Ridge', '/verdict-ridge/', 35.4814, -81.0320, 'Golf neighborhood'),
    ], left={'East Lincoln High School', 'Rock Springs Camp Meeting Ground'}),
    work=band([eyebrow('Neighborhoods'), h(2, 'Neighborhoods We Work In Around Denver'),
               p(E('We build and renovate in several of Denver’s lake neighborhoods. Each has its own page with what homeowners there tend to ask us about.')),
               link_row_inner([
                   ('Sailview', 'Lake Norman neighborhood in Denver.', '/sailview/', 'Sailview page'),
                   ('Sailview East / Harbor Oaks', 'Lake neighborhood off Harbor Oaks Drive.', '/sailview-east-harbor-oaks/', 'Harbor Oaks page'),
                   ('Westport', 'Lake and golf neighborhood in Denver.', '/westport/', 'Westport page'),
                   ('Verdict Ridge', 'Golf neighborhood in Denver.', '/verdict-ridge/', 'Verdict Ridge page'),
               ])]),
    faqs=[
        ('Who issues building permits in Denver, NC?', E('Denver is unincorporated, so Lincoln County Planning & Inspections in Lincolnton reviews zoning and issues building permits and inspections for Denver addresses. As your builder, we prepare and submit the applications and schedule the inspections.')),
        ('Can I build a dock on my Denver lake lot?', E('Often, yes, but it needs a permit from Duke Energy Lake Services. A Lake Services representative reviews your lot’s shoreline classification and the Shoreline Management Plan before approving a dock or pier. We plan the house and the dock together so both fit the rules.')),
        ('Will my lot have public sewer or need a septic system?', E('It depends on the street. Lincoln County Public Works serves parts of eastern Lincoln County. Where its lines don’t reach, you need a septic permit based on a soil evaluation, which can limit where the house goes. We check this before you buy or design.')),
        ('How far from the lake does a new house have to be?', E('For lots created after June 30, 2001, Lincoln County’s permit application calls for a 50-foot setback from the 760-foot full-pond elevation, under the Catawba River buffer rules. Older lots and HOA rules can differ, so we confirm the line on your survey.')),
        ('What schools serve Denver, NC?', E('Lincoln County Schools serves Denver, including East Lincoln Middle and East Lincoln High School on NC 73. Lincoln Charter also has a Denver campus. Assignment depends on your address, so confirm it with Lincoln County Schools.')),
        ('How long does it take to build a custom home in Denver?', E('Most custom homes take 8 to 12 months from groundbreaking to move-in. Permits, site work on sloped lake lots, and design choices all affect the schedule, and we keep you updated throughout.')),
    ],
    sources=[S['lincoln_permits'], S['lincoln_app'], S['lincoln_utilities'], S['duke'], S['duke_smp'], S['lincoln_parks'], S['thread'], S['elhs'], S['ncpedia_rock'], S['loc_rock']],
    cta='Whether you are planning a custom home, a renovation or an addition in Denver, our team is right here on Townsend Drive. We can look at your lot or your home, walk you through the county and lake rules, and help you plan the next step.',
)

# ------------------------------------------------------------------ Sherrills Ford
SHERRILLS = dict(
    slug='sherrills-ford-nc', town='Sherrills Ford',
    header=header('Custom homes & renovations in Sherrills Ford, NC', 'Building and Renovating in Sherrills Ford, NC', [
        'Sherrills Ford sits on the northwest side of Lake Norman in southeastern Catawba County. We have built custom lake homes here, including our Whitewash Trail and Water Edge projects, so we know the county process, the soils and the lake rules firsthand.',
        'Here is what we tell people who are building in Sherrills Ford or moving here: who issues permits, how water, sewer and septic work, the lake rules, and what the area is like to live in.'],
        [('Start a conversation', '#inquiry'), ('See the local map', '#local-map')]),
    glance=[
        ('County', 'Catawba County. Sherrills Ford is unincorporated, and the Census now counts it as part of Lake Norman of Catawba'),
        ('Building permits', A('https://catawbacountync.gov/county-services/utilities-and-engineering/building-services/permit-services/permit-information/', 'Catawba County Permit Center') + ', 25 Government Dr., Newton'),
        ('Water and sewer', 'Southeast Catawba County Water and Sewer District along the main corridors; well and septic elsewhere'),
        ('Public schools', 'Catawba County Schools: Sherrills Ford Elementary, Mill Creek Middle, Bandys High'),
        ('The lake', 'Lake Norman’s northwest shore. Docks and shoreline work need a Duke Energy permit'),
        ('ZIP codes', '28673, and 28682 for Terrell'),
    ],
    history=lifestyle_split('projects/whitewash-exterior.webp', 'Craftsman-style custom home with a stone and shingle exterior built by Next Horizon Homes in Sherrills Ford',
        'A River Crossing That Became a Lake Community', [
        E('Sherrills Ford takes its name from Adam Sherrill, a settler who crossed the Catawba River here around 1747. The ford itself is now under the waters of Lake Norman, and a post office opened in the community in 1842.'),
        E('Just to the south, Terrell grew up where NC 150 meets Sherrills Ford Road. Its old crossroads is a National Register historic district, and the area around it is now where most of the shopping and dining is.'),
        E('Pictured: our Whitewash Trail custom home in Sherrills Ford.')],
        eyebrow_text='Sherrills Ford history', btns=[('See the Whitewash Trail project', '/projects/whitewash-trail/')]),
    living=items('Everyday Life in Sherrills Ford', None, [
        ('Mountain Creek Park', E('Catawba County’s 606-acre park on Little Mountain Road opened in 2022 at the northwestern tip of Lake Norman. It has about 19.5 miles of hiking and biking trails, an adventure playground and a dog park.')),
        ('Schools', E('Catawba County Schools serves the area. Sherrills Ford Elementary feeds Mill Creek Middle and Bandys High. Assignment depends on your address, so check it with the district.')),
        ('Getting around', E('NC 150 runs east across the lake to Mooresville and I-77. Sherrills Ford Road runs north toward Catawba and south to Terrell.')),
        ('Quiet, but close', E('Much of Sherrills Ford is still wooded and rural, with larger lots and lake coves. Shopping and dining cluster along NC 150 in Terrell, a short drive from most homes.')),
    ], eyebrow_text='Living here', per_row=2),
    know=know('Sherrills Ford', E('These shape almost every Sherrills Ford build. We check them for your lot before design starts, so there are no surprises later.'), [
        ('Permits run through the Catawba County Permit Center.', E('Most projects need zoning approval first, then water and sewer or septic and well approval, an erosion control affidavit and the building permit. The Permit Center in Newton asks for everything at once to avoid delays, and we put that package together.')),
        ('Many lots use septic and a well.', E('Catawba County Environmental Health evaluates the soil and issues the septic permits. Their review is required whenever you add bedrooms or living space, which matters for additions and renovations too.')),
        ('Public water and sewer follow the main roads.', E('Catawba County built a water and sewer system for the southeast part of the county along NC 150 and Sherrills Ford Road. A connected property becomes a customer of the city that provides the service, and new connections carry system development fees.')),
        ('Lake lots have buffers.', E('Catawba County requires a standard 25-foot buffer for most land disturbance near lakes and streams, and the state’s Catawba River buffer rules also apply along Lake Norman. We plan the house, grading and landscaping around those lines.')),
        ('Docks and shoreline work need Duke Energy.', E('Duke Energy owns or controls the lakebed. A new dock, pier or shoreline stabilization needs a permit from Duke Energy Lake Services, which reviews your lot against its Shoreline Management Plan.')),
    ]),
    map=local_map('Sherrills Ford', [
        ('Mountain Creek Park', 'https://catawbacountync.gov/departments/parks/mountain-creek-park/', 35.5989, -81.0308, 'Little Mountain Rd · 606 acres'),
        ('Sherrills Ford Elementary', 'https://catawbaschools.net/district-map', 35.6215, -80.9891, 'Sherrills Ford Rd'),
        ('Terrell', None, 35.5893, -80.9781, 'NC 150 and Sherrills Ford Rd'),
    ], [
        ('Pebble Bay', '/pebble-bay/', 35.5630, -81.0205, 'Lake Norman neighborhood'),
    ], left={'Mountain Creek Park', 'Pebble Bay'}),
    work=band([eyebrow('Projects and neighborhoods'), h(2, 'Our Work In and Around Sherrills Ford'),
               p(E('Two of our featured custom homes are in Sherrills Ford, and we work in the lake neighborhoods nearby.')),
               link_row_inner([
                   ('Whitewash Trail', 'A custom home with a stone and shingle exterior.', '/projects/whitewash-trail/', 'See the project'),
                   ('Water Edge', 'A lakefront custom home with an outdoor living area.', '/projects/water-edge/', 'See the project'),
                   ('Pebble Bay', 'Lake Norman neighborhood near Sherrills Ford.', '/pebble-bay/', 'Pebble Bay page'),
               ])]),
    faqs=[
        ('Is Sherrills Ford a town?', E('No. Sherrills Ford is an unincorporated community in Catawba County, so the county handles zoning, permits and inspections. The Census now counts the area as part of Lake Norman of Catawba.')),
        ('Who issues building permits in Sherrills Ford?', E('The Catawba County Permit Center in Newton. Most projects need zoning approval, water and sewer or septic and well approval, and an erosion control affidavit before the building permit. We prepare and submit all of it.')),
        ('Will I need a septic system in Sherrills Ford?', E('Many lots do. Public water and sewer follow the main corridors such as NC 150 and Sherrills Ford Road. Away from those lines, Catawba County Environmental Health evaluates the soil and issues the septic permit, which sets where the house can go.')),
        ('Can I build a dock in Sherrills Ford?', E('Often, yes, with a permit from Duke Energy Lake Services, which reviews the shoreline classification for your lot and its Shoreline Management Plan. We plan the house and dock together.')),
        ('What schools serve Sherrills Ford?', E('Catawba County Schools. Sherrills Ford Elementary feeds Mill Creek Middle and Bandys High School. Confirm the assignment for your address with the district.')),
        ('How long does a custom home take in Sherrills Ford?', E('Most custom homes take 8 to 12 months from groundbreaking to move-in. Septic approval, site work on lake lots and design choices affect the schedule, and we keep you updated throughout.')),
    ],
    sources=[S['catawba_permits'], S['catawba_eh'], S['catawba_ws'], S['catawba_buffer'], S['duke'], S['duke_smp'], S['mcp'], S['ccs'], S['gazetteer']],
    cta='Whether you are planning a custom home in Sherrills Ford, looking at a lake lot, or renovating the home you have, our team can walk the property with you, check the septic, sewer and lake rules, and help you plan the next step.',
)

# ------------------------------------------------------------------ Mooresville
MOORESVILLE = dict(
    slug='mooresville-nc', town='Mooresville',
    header=header('Custom homes & renovations in Mooresville, NC', 'Building and Renovating in Mooresville, NC', [
        'Mooresville sits on the east side of Lake Norman in southern Iredell County. It is home to Lowe’s headquarters, a busy downtown and many of NASCAR’s race shops, which is why it is known as Race City USA. We have renovated homes here, including our Lakeview Shores project.',
        'One thing surprises many buyers: a Mooresville mailing address does not always mean the Town of Mooresville. Much of the lakefront is unincorporated Iredell County, and that changes who issues your permits, who provides water and sewer, and even which school district serves you.'],
        [('Start a conversation', '#inquiry'), ('See the local map', '#local-map')]),
    glance=[
        ('County', 'Iredell County. Check whether your parcel is inside the town limits on Iredell County’s GIS map'),
        ('Building permits', 'Inside town: ' + A('https://mooresvillenc.gov/government/departments/building_permitting___inspections/', 'Town of Mooresville') + ', One Mooresville Center. Outside: Iredell County'),
        ('Water and sewer', 'Town of Mooresville inside the town limits; a private well and septic system is common outside'),
        ('Public schools', 'Mooresville Graded School District or Iredell-Statesville Schools, depending on your address'),
        ('The lake', 'Lake Norman’s east shore. Docks and shoreline work need a Duke Energy permit'),
        ('ZIP codes', '28115 and 28117'),
    ],
    history=lifestyle_split('towns/mooresville-lakeview-great-room.webp', 'Two-story great room with arched windows and a horizontal-rail staircase in a Mooresville home renovated by Next Horizon Homes',
        'Mill Town, Race City, Lake Town', [
        E('Mooresville grew around the railroad and its textile mills. Racing came later, and today the town is home to many race teams and racing businesses, plus Lowe’s 275-acre headquarters campus off I-77.'),
        E('Downtown keeps its traditional Main Street, with shops, restaurants and events. Liberty Park, a 5.5-acre park in the center of town, connects straight to downtown.'),
        E('Pictured: the great room in our Lakeview Shores renovation in Mooresville.')],
        eyebrow_text='Mooresville today', btns=[('See the Lakeview Shores project', '/projects/lakeview-shores/')]),
    living=items('Everyday Life in Mooresville', None, [
        ('Parks', E('Mazeppa Park is the town’s largest at 163 acres, with ball fields and about six miles of mountain bike trails. Lake Norman State Park is just north in Troutman.')),
        ('Schools', E('Mooresville Graded School District serves the older core of town. Its boundaries were set long ago and do not grow when the town annexes land, so many newer Mooresville addresses are served by Iredell-Statesville Schools. Check your address with both districts.')),
        ('Getting around', E('I-77 runs north and south through town toward Charlotte and Statesville. NC 150 is the main east-west road and crosses the lake toward Sherrills Ford.')),
        ('Work close to home', E('Lowe’s headquarters, the race shops and a growing list of employers mean many residents work in town rather than commuting to Charlotte.')),
    ], eyebrow_text='Living here', per_row=2),
    know=know('Mooresville', E('Most of these depend on one question: is your parcel inside the Town of Mooresville or in unincorporated Iredell County? We check that first.'), [
        ('Inside the town, permits come from the town.', E('Since September 2023, the Town of Mooresville has issued building permits and done inspections for the town and its extraterritorial area, at One Mooresville Center on West Iredell Avenue. Zoning approval comes first.')),
        ('Outside the town, permits come from Iredell County.', E('Lake lots with a Mooresville address that sit outside the town limits are permitted by Iredell County Building Standards. Iredell County also still handles erosion control and well and septic permits, even for projects inside the town.')),
        ('Water and sewer depend on the town limits.', E('The town’s utilities department serves nearly 17,000 homes and businesses. Inside the town limits, the town’s engineering staff can tell you whether water and sewer reach your lot. Outside, many lake lots rely on a well and septic, so the soil evaluation drives the site plan.')),
        ('Check the school district before you buy.', E('Mooresville Graded School District’s boundaries don’t follow the town limits. A home in a recently annexed part of town can still be assigned to Iredell-Statesville Schools.')),
        ('Docks and shoreline work need Duke Energy.', E('Duke Energy owns or controls the lakebed. New docks, piers and shoreline stabilization need a permit from Duke Energy Lake Services, which reviews your lot against its Shoreline Management Plan.')),
    ]),
    map=local_map('Mooresville', [
        ('Downtown and Liberty Park', 'https://mooresvillenc.gov/government/departments/parks___recreation/parks/liberty_park.php', 35.5836, -80.8084, 'E. Iredell Ave · Main Street'),
        ('One Mooresville Center', 'https://mooresvillenc.gov/government/departments/building_permitting___inspections/', 35.5937, -80.8167, 'Town permits and planning'),
        ('Mazeppa Park', 'https://www.mooresvillenc.gov/government/departments/parks___recreation/parks/mazeppa_park.php', 35.6369, -80.7947, '163 acres · bike trails'),
        ('Lowe’s headquarters', None, 35.5422, -80.8527, 'Lowes Blvd · off I-77'),
        ('Lake Norman State Park', None, 35.6615, -80.9465, 'Troutman · trails and lake'),
    ], [
        ('The Point', '/the-point/', 35.5332, -80.9201, 'Lake Norman neighborhood'),
        ('The Farms', '/the-farms/', 35.5650, -80.9300, 'Lake Norman neighborhood'),
    ], left={'One Mooresville Center', 'Lake Norman State Park'}),
    work=band([eyebrow('Projects and neighborhoods'), h(2, 'Our Work In and Around Mooresville'),
               p(E('We renovate and build on the Mooresville side of the lake, in town and in the waterfront neighborhoods outside it.')),
               link_row_inner([
                   ('Lakeview Shores', 'An interior renovation with a new kitchen, flooring and powder room.', '/projects/lakeview-shores/', 'See the project'),
                   ('Cider Mill', 'An upstairs bathroom update with new tile.', '/projects/cider-mill/', 'See the project'),
                   ('The Point', 'Lake and golf community on the Brawley School Road peninsula.', '/the-point/', 'The Point page'),
                   ('The Farms', 'Lake Norman neighborhood in Mooresville.', '/the-farms/', 'The Farms page'),
               ])]),
    faqs=[
        ('Who issues building permits in Mooresville, NC?', E('It depends on where the property is. Inside the Town of Mooresville and its extraterritorial area, the town’s Building Permitting & Inspections department at One Mooresville Center issues permits. Outside the town, Iredell County Building Standards does. We confirm the jurisdiction for your parcel first.')),
        ('Is my Mooresville address inside the town limits?', E('Not necessarily. Many lake properties with a Mooresville mailing address are in unincorporated Iredell County. The town points residents to Iredell County’s GIS map to check, and we can look it up for you.')),
        ('Which school district serves my Mooresville home?', E('Either Mooresville Graded School District or Iredell-Statesville Schools. Mooresville Graded’s boundaries do not expand when the town annexes land, so check your address with both districts before you buy.')),
        ('Does my lot have town water and sewer?', E('Inside the town limits, the town’s engineering department can confirm availability for your lot. Outside the town, many lake lots use a private well and a septic system permitted by Iredell County.')),
        ('Can I build a dock on Lake Norman in Mooresville?', E('Often, yes, with a permit from Duke Energy Lake Services, which reviews the shoreline classification for your lot and its Shoreline Management Plan. We plan the house and dock together.')),
        ('Do you renovate as well as build in Mooresville?', E('Yes. Our Mooresville work includes whole-house interior renovations, kitchens and bathrooms, as well as custom homes and additions.')),
    ],
    sources=[S['moores_permits'], S['moores_county'], S['moores_faq'], S['moores_util'], S['mgsd'], S['ag'], S['duke'], S['duke_smp'], S['liberty'], S['mazeppa']],
    cta='Whether you are planning a custom home in Mooresville, renovating the home you have, or weighing a lake lot inside or outside the town limits, our team can check the rules for your property and help you plan the next step.',
)


# Denver moved to town_pilots.py (0.6.37).
for t in ((SHERRILLS, MOORESVILLE) if __name__ == '__main__' else ()):
    town = t['town']
    sections = [t['header'], glance(town, t['glance']), t['history'], t['living'], t['know'], t['map'], t['work']] + shared(town) + [
        split('Distinctive Design and Development from Lake Norman to Lake Hickory', [E('Next Horizon Homes builds custom homes, renovations and additions from Lake Norman to Lake Hickory, with experience on both waterfront and inland lots. Our office is in Denver.'), CONTACT], warm=True),
        faq(f'{town}, NC Questions We Hear Most', t['faqs']),
        sources(t['sources']),
    ]
    write(t['slug'], town, sections, t['cta'])
