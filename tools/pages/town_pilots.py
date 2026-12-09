"""Pilot location pages (theme 0.6.37): Denver, Cornelius and Lake Hickory.

Approved by Matt on 2026-12-09 from the doc "NHH Service Area Pages: Plan and Pilot Pages".
Each page answers one local question: what the property lets you build (Denver), renovate,
add on or rebuild under the Town's rules (Cornelius), and who governs a lot and its
shoreline across four counties (Lake Hickory). Facts and sources: docs/town-pages-pilots.md.

Run:  python3 town_pilots.py
"""
import os, sys
sys.path.insert(0, os.path.dirname(__file__))
from blocks import *
from town_local import A, figure, history, local_map, link_row_inner, sources, write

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


DUKE = ('Duke Energy Lake Services: shoreline permits', 'https://www.duke-energy.com/community/lakes/services/permits-shoreline-activities')
DUKE_SMP = ('Duke Energy: Catawba-Wateree Shoreline Management Plan', 'https://www.duke-energy.com/community/lakes/services/cw-shoreline-management-plan')
BUFFER = ('15A NCAC 02B .0614: Catawba River buffer rule', 'https://www.law.cornell.edu/regulations/north-carolina/15A-N-C-Admin-Code-02B-0614')
CORNELIUS_HISTORY = ('Town of Cornelius: town history', 'https://cornelius.org/visitors/town_history.php')

# ------------------------------------------------------------------ Denver
denver = [
    header('Custom homes and renovations · Denver, NC', 'Building and Renovating in Denver, NC', [
        E('Our office is on Townsend Drive, so Denver is the place we know best. Here, the property usually sets the plan before anyone draws a floor plan. '
          'A lake lot on the west shore of Lake Norman, a lot in an HOA neighborhood, a few acres off NC 16 or NC 73, and an older home near the old town center each start with different questions.'),
        E('This page covers what we check for each one, so the design and the budget start from what the land and the rules will allow.')],
        [('Discuss your project', '#inquiry'), ('Call 704-966-0510', 'tel:+17049660510')]),
    history('From Dry Pond to the Lake', [
        E('Denver was known as Dry Pond until 1873, when D. Matt Thompson, a school principal, renamed it for the capital of Colorado, then being considered for statehood. '
          'Its oldest landmark, the Rock Spring Camp Ground on Campground Road, has hosted a camp meeting since its land was bought in 1830 and has been on the National Register of Historic Places since 1972.'),
        E('For most of its history, Denver was a farm community along NC 16. Duke Power’s Cowans Ford Dam created Lake Norman in 1963, and the lake turned eastern Lincoln County into lake neighborhoods.'),
        E('That history is why Denver today mixes older homes and farm lots near the old town center, lake homes from several decades, and newer subdivisions. A renovation in one of those settings is a different job from a renovation in another.')],
        figure('towns/denver-rock-springs-arbor-1938.webp', 'Open-air wooden arbor at Rock Spring Camp Ground in Denver, NC, 1938',
               'The arbor at Rock Spring Camp Ground, photographed in 1938 by Frances Benjamin Johnston. ' + A('https://www.loc.gov/pictures/item/2017888530/', 'Library of Congress') + ', Carnegie Survey of the Architecture of the South.'),
        'Denver history'),
    items('Four Kinds of Property, Four Starting Points', None, [
        ('Lake Norman waterfront', E('Lincoln County’s residential permit application calls for a 50-foot setback from Lake Norman’s 760-foot full-pond line on lots created after June 30, 2001, and the state’s Catawba River buffer protects the first 50 feet of shoreline. Docks, piers and shoreline work need a separate Duke Energy permit. On lots next to Lake Norman, the county lets a detached garage sit in front of the house if it is at least 30 feet from the road right-of-way, instead of the usual 100 feet.')),
        ('HOA lake and golf neighborhoods', E('In neighborhoods such as Westport, Sailview and Verdict Ridge, recorded covenants and an architectural review committee can set materials, height, fences, pools and the review schedule. We read the covenants with you before design, because the committee’s approval often comes before the county permit.')),
        ('Acreage on a well and septic', E('Lincoln County Public Works serves parts of eastern Lincoln County. Where its lines don’t reach, a soil evaluation decides where the septic system and repair area can go, and the county won’t accept building plans until Environmental Health has issued the septic permit. On acreage, that test often decides where the house sits.')),
        ('Older homes near the old town center', E('Older homes around NC 16 Business and Campground Road bring the usual questions for an older house: what’s behind the walls, whether the wiring, plumbing and HVAC can carry the new plan, and whether the septic system can serve added bedrooms.')),
    ], eyebrow_text='Start with the property', warm=True, per_row=2),
    checklist_band('Before you buy or design', 'Building a Custom Home in Denver', E('Before you buy land, commit to plans or set a budget, find out:'), [
        ('Which setting you’re in.', E('Lake, HOA, acreage or in-town changes the order of everything below.')),
        ('Water and sewer.', E('Public lines, or a well and septic system? Ask for the soil evaluation early on a septic lot.')),
        ('The buildable area.', E('Setbacks, the lake setback and buffer, easements and slope. On a sloped lake lot, how the land falls decides where a walk-out lower level can go.')),
        ('Watershed limits.', E('Eastern Lincoln County drains to Lake Norman. Lots in the county’s water-supply watershed areas can have a cap on roofs, drives and patios.')),
        ('HOA rules.', E('Read the covenants and the architectural review process before design.')),
    ], outro=E('Lincoln County Planning & Inspections in Lincolnton handles zoning and building permits for Denver, because Denver is not an incorporated town. We prepare and submit the applications.')),
    checklist_band('Before you set the scope', 'Renovating or Adding On in Denver', E('Before you settle on a scope, check:'), [
        ('Septic capacity.', E('A septic permit is sized by bedrooms. Adding a bedroom may mean the system has to be reviewed or expanded.')),
        ('Where an addition can go.', E('On a lake lot, the lake setback and buffer often block an addition toward the water, which is usually where people want it.')),
        ('Existing conditions.', E('Structure, wiring, plumbing and HVAC, especially in older homes and in lake homes that have been added onto before.')),
        ('HOA approval.', E('Exterior changes in many neighborhoods need committee approval first.')),
    ], warm=True, outro=E('When a house can’t carry the plan, we will tell you whether renovating, adding on or rebuilding makes more sense for the lot.')),
    local_map('Denver', [
        ('Rock Spring Camp Ground', 'https://www.ncpedia.org/node/13579', 35.5417, -81.0237, 'Campground Rd · on the National Register'),
        ('Rock Springs Nature Preserve', 'https://www.carolinathreadtrailmap.org/trails/trail/rock-springs-park', 35.5335, -81.0101, 'Pine Ridge Dr · trails and playground'),
        ('East Lincoln Park', 'https://lincolncountync.gov/2549/Lincoln-County-Parks-and-Facilities', 35.4739, -81.0018, 'Optimist Club Rd · ball fields'),
        ('East Lincoln High School', 'https://www.lcsnc.org/ELHS', 35.4543, -81.0257, 'NC 73 · Lincoln County Schools'),
    ], [
        ('Sailview', '/sailview/', 35.5248, -80.9713, 'Lake Norman neighborhood'),
        ('Harbor Oaks', '/sailview-east-harbor-oaks/', 35.5369, -80.9992, 'Sailview East'),
        ('Westport', '/westport/', 35.5040, -80.9875, 'Lake Norman neighborhood'),
        ('Verdict Ridge', '/verdict-ridge/', 35.4814, -81.0320, 'Golf neighborhood'),
    ], left={'East Lincoln High School', 'Rock Spring Camp Ground'}),
    work_band('Our Work In and Around Denver', 'We build and renovate across Denver, from new homes to room renovations. These project pages show the work as it happened, in photos our team took on site.', [
        ('Denver Spec Home (2025)', 'A new home on a slab, from rebar and inspections to the finished house.', '/projects/denver-spec-home-2025-denver/', 'See the project'),
        ('Barndominium with Basement', 'A custom barndominium with a full basement, under construction.', '/projects/barndominium-with-basement-denver/', 'See the project'),
        ('Denver Room Renovation', 'A new sliding door, flooring, drywall and paint.', '/projects/denver-room-renovation-denver/', 'See the project'),
        ('Lake neighborhoods', 'Sailview, Harbor Oaks, Westport and Verdict Ridge each have their own page.', '/westport/', 'Westport page'),
    ]),
    process_band('Design & Discovery: Plans and Numbers Before Construction'),
    faq('Denver, NC: Questions We Hear', [
        ('Who issues building permits in Denver, NC?', E('Lincoln County. Denver is unincorporated, so Lincoln County Planning & Inspections in Lincolnton reviews zoning and issues building permits and inspections. Inside an HOA, the neighborhood’s own approval may also be required.')),
        ('How close to Lake Norman can I build?', E('For lots created after June 30, 2001, the county calls for a 50-foot setback from the 760-foot full-pond line, and the state buffer covers the first 50 feet of shoreline. Older lots and HOA rules can differ, so we confirm the lines on your survey.')),
        ('Will my Denver lot need a septic system?', E('It depends on the street. Lincoln County Public Works serves parts of eastern Lincoln County. Elsewhere, a soil evaluation decides whether and where a septic system can go, and that permit comes before the building permit.')),
        ('Can I add a bedroom to a house on septic?', E('Often, but not always. The septic permit is tied to the number of bedrooms, so the system has to be checked against the new count before the plan is final.')),
        ('Can I build a dock on my lake lot?', E('Usually, with a permit from Duke Energy Lake Services, which reviews the lot against its Shoreline Management Plan. We plan the house and the dock together.')),
    ]),
    sources([
        ('NCpedia gazetteer: Denver (Dry Pond renamed in 1873)', 'https://ncpedia.org/gazetteer/search/Denver'),
        ('NCpedia: Rock Spring camp meeting', 'https://www.ncpedia.org/node/13579'),
        ('National Park Service: Rock Springs Camp Meeting Ground, National Register (1972)', 'https://npgallery.nps.gov/AssetDetail/NRIS/72000970'),
        CORNELIUS_HISTORY,
        ('Lincoln County Planning & Inspections', 'https://www.lincolncountync.gov/104'),
        ('Lincoln County residential building permit application', 'https://www.lincolncountync.gov/DocumentCenter/View/7022'),
        ('Lincoln County Unified Development Ordinance (§4.6.2, accessory structures)', 'https://www.lincolncountync.gov/DocumentCenter/View/24389'),
        ('Lincoln County Utility Services', 'https://lincolncountync.gov/236'),
        BUFFER, DUKE, DUKE_SMP,
    ]),
]
write('denver-nc', 'Denver', denver,
      'Tell us the address or neighborhood if you have one, whether you’re building or renovating, and where you are in the process. We’ll tell you what we’d check first.')

# ------------------------------------------------------------------ Cornelius
cornelius = [
    header('Renovations, additions and custom homes · Cornelius, NC', 'Renovating, Adding On or Rebuilding in Cornelius, NC', [
        E('Most people who call us about Cornelius already own the house. It might be a lake home that no longer fits the family, a house in an established neighborhood with a dated layout, or a lot where rebuilding could make more sense than renovating.'),
        E('In Cornelius, the Town’s rules on lake setbacks and infill lots settle a lot of that decision before any design starts. We check them first, then help you choose the path that fits the lot and the budget.')],
        [('Discuss your project', '#inquiry'), ('Call 704-966-0510', 'tel:+17049660510')]),
    text_band('Cornelius history', 'A Mill Town That Became a Lake Town', [
        E('Cornelius grew out of a dispute over cotton. In the late 1800s, two cotton firms in Davidson disagreed over appointing an official town cotton weigher, and one of them moved its business just south of Davidson’s town limits. '
          'The settlement, founded in 1893 as Liverpool, was incorporated on March 4, 1905 and named for Joseph B. Cornelius, the principal stockholder in its cotton mill, who never lived there.'),
        E('The second change came in 1963, when Duke Power dammed the Catawba River and created Lake Norman. The Town credits the lake with as much influence on its growth as cotton, and it gave Cornelius about 70 miles of lakeside property. '
          'That’s why so much of the town’s housing faces the water, and why so many of our Cornelius conversations are about lake homes.')]),
    checklist_band('Renovate, add on or rebuild', 'Three Town Rules That Shape the Decision', E('Three rules in the Town’s Land Development Code shape that choice on many Cornelius lots:'), [
        ('The lake setback.', E('The Town’s code sets a 50-foot setback from Lake Norman’s 760-foot contour for all structures, in every zoning district. An addition toward the water is often the first idea, and it is often the one that doesn’t fit.')),
        ('Houses built closer than today’s rules allow.', E('If an existing house already sits inside a current setback, the Town’s nonconformity rules decide what can be expanded or rebuilt in place. That can make keeping part of the house more valuable than starting over, or the reverse.')),
        ('Infill front setbacks.', E('Since January 2026, a new home or expansion on an infill lot in the Neighborhood Residential district takes its front setback from the average of similar homes on the same side of the street within 300 feet. That rule decides how far forward a rebuild can come.')),
    ], warm=True, ordered=True, outro=E('We look at these on your survey before you commit to a direction, along with the house itself: its structure, its systems, and how much of it you would keep.')),
    checklist_band('Before you set the scope', 'Renovating or Adding On in Cornelius', E('Before you settle on a scope, check:'), [
        ('The survey.', E('Where the 760-foot contour, the 50-foot setback and the property lines fall today.')),
        ('The plat and the overlay.', E('Lakeside land in Cornelius can fall in the Town’s Lake Norman Overlay, which limits density and built-upon area for development. Some lots carry their own limit from when they were approved.')),
        ('HOA approval.', E('Many Cornelius neighborhoods have covenants and architectural review that come before the permit.')),
        ('Existing conditions.', E('Older lake homes have often been added onto before. We check structure, wiring, plumbing and HVAC before the scope is fixed.')),
    ]),
    checklist_band('Buying a lot or rebuilding', 'Building a Custom Home in Cornelius', E('If you are buying a lot, or planning to tear down and rebuild:'), [
        ('Utilities.', E('Charlotte Water provides water and sewer service in Cornelius. Confirm the connection for your lot, and the cost if a new tap is needed.')),
        ('Permits.', E('Mecklenburg County issues building permits as the Town’s agent, and the permit includes the Town’s zoning approval. Building, electrical, mechanical and plumbing permits are separate.')),
        ('Stormwater.', E('Cornelius is part of Charlotte-Mecklenburg Storm Water Services, so drainage and erosion control follow county standards.')),
        ('The lake.', E('Docks, piers and shoreline stabilization need a Duke Energy Lake Services permit, and the state’s Catawba River buffer protects the first 50 feet of shoreline.')),
    ], warm=True),
    work_band('Our Work in Cornelius', 'In Cornelius, we renovated the second floor of a home. The project page shows the work in photos our team took on site.', [
        ('Second-Floor Renovation', 'A new upstairs foyer floor and railing, reworked closets and updated rooms across the upper level.', '/projects/second-floor-renovation-cornelius/', 'See the project'),
        ('The Peninsula', 'Lake Norman neighborhood in Cornelius.', '/the-peninsula/', 'The Peninsula page'),
        ('Renovations', 'Whole-home renovations, additions and new layouts.', '/renovations/', 'Our renovation work'),
    ]),
    process_band('Design & Discovery: Decide With Real Plans and Real Numbers',
                 E('For a renovate-or-rebuild decision, Design & Discovery is where it gets settled. We study the house and the lot against the Town’s rules, and when the decision is close, we price both paths.')),
    faq('Cornelius, NC: Questions We Hear', [
        ('How close to Lake Norman can I build in Cornelius?', E('Fifty feet from the 760-foot contour, for all structures. The Town’s code sets that setback in every zoning district. The state buffer also protects the first 50 feet of shoreline, so docks and shoreline work need their own approvals.')),
        ('Who issues building permits in Cornelius?', E('Mecklenburg County, acting for the Town. The county permit includes the Town’s zoning approval, and plan review is required for new homes and additions.')),
        ('Can I add on to my lake house?', E('Often, but usually not toward the water. The lake setback, side setbacks and any limit on built-upon area decide where an addition fits, and an HOA may need to approve it first.')),
        ('Is it better to renovate or rebuild?', E('It depends on the house and the lot. If the existing house sits closer to the lake or the street than today’s rules allow, keeping it can preserve a position a new house couldn’t have. If the structure and systems need replacing anyway, rebuilding may cost less for what you get. We price both when the decision is close.')),
        ('Does Cornelius have historic design review for houses?', E('We found no local historic district with design review for houses in the Town’s code. The Cornelius Historic Preservation Committee works on preserving the town’s history. Confirm with the Planning Department for your address.')),
    ]),
    sources([
        CORNELIUS_HISTORY,
        ('NCpedia gazetteer: Cornelius (established 1893 as Liverpool)', 'https://ncpedia.org/gazetteer/search/Cornelius/0'),
        ('Town of Cornelius Land Development Code, amended through February 16, 2026 (§4.2.1, §4.4.2.B, §4.4.4, Chapter 15)', 'https://cms2.revize.com/revize/cornelius/Land%20Development%20Code%202-16-2026.pdf'),
        ('Mecklenburg County Code Enforcement: residential permitting', 'https://code.mecknc.gov/permitting'),
        ('Charlotte Water: service area', 'https://www.charlottenc.gov/Growth-and-Development/Projects/type/Water'),
        ('Charlotte-Mecklenburg Storm Water Services', 'https://www.charlottenc.gov/Services/Stormwater'),
        BUFFER, DUKE,
    ]),
]
write('cornelius-nc', 'Cornelius', cornelius,
      'Tell us the address or neighborhood, whether you’re thinking about renovating, adding on or rebuilding, and where you are in the decision.')

# ------------------------------------------------------------------ Lake Hickory
lake_hickory = [
    header('Lake homes and renovations · Lake Hickory, NC', 'Building and Renovating on Lake Hickory', [
        E('Lake Hickory isn’t a town. It is a lake with shoreline in four counties, and a lot on it can answer to a county, a city or town, the state and Duke Energy all at once.'),
        E('Before you buy a lot, design a home or plan a lake-house renovation, the first job is to sort out who governs the property and the shoreline. Here is how we do that, and what to check next.')],
        [('Discuss your lake project', '#inquiry'), ('Call 704-966-0510', 'tel:+17049660510')]),
    text_band('Lake Hickory history', 'A Lake Built for Power, Named for a City', [
        E('Duke Power built Oxford Dam on the Catawba River in 1928 and formed Lake Hickory, named for the City of Hickory along its southern side. The lake covers about 4,100 acres, with Alexander and Caldwell counties on its north shore and Burke and Catawba counties on the south.'),
        E('The lake was built for hydroelectric power and later became a home for lake neighborhoods. It is also classified by the state as a water-supply water below its 935-foot level. Those two facts, power and drinking water, are why the shoreline carries more rules than an ordinary lot.')]),
    checklist_band('Start here', 'Who Governs Your Lot and Shoreline', E('Work through these in order:'), [
        ('The county.', E('Your county decides building permits, septic and well permits, and zoning outside town limits. The four lakeside counties are Catawba, Alexander, Caldwell and Burke, and each runs its own permit office.')),
        ('City or town limits.', E('If the lot is inside the City of Hickory or another municipality, or in its extraterritorial area, the city’s zoning applies, and city water and sewer may reach it. A mailing address doesn’t tell you this; the county’s parcel map does.')),
        ('The watershed.', E('Because the lake is a water supply, the local government’s watershed rules can limit how much of the lot is covered by roofs, drives and patios. Each county and town administers its own.')),
        ('The state shoreline buffer.', E('North Carolina’s Catawba River buffer rule protects the first 50 feet of shoreline on Lake Hickory, measured from full pond: 30 feet largely undisturbed, then 20 more feet with limited uses.')),
        ('Duke Energy.', E('Duke Energy Lake Services permits docks, piers, boat lifts and shoreline stabilization under its Shoreline Management Plan, separately from the building permit.')),
    ], warm=True, ordered=True),
    checklist_band('Before you buy or design', 'Building a Lake Home on Lake Hickory', E('Before you buy a lot or commit to plans:'), [
        ('Confirm the jurisdiction', E('with the county parcel map, then get the zoning and setbacks from that office.')),
        ('Find the buildable area', E('after the 50-foot buffer, the local setbacks and any watershed limit. On a steep lot, how the land falls decides where a basement or walk-out level can go.')),
        ('Check water and sewer.', E('Many lake lots outside city service rely on a well and septic system, and the soil evaluation can decide where the house sits.')),
        ('Plan the dock and shoreline early.', E('Duke Energy’s review runs on its own schedule.')),
        ('Think about the view and the trees together.', E('The buffer limits clearing near the water, so the house placement and the view corridor are decided at the same time.')),
    ]),
    checklist_band('Before you set the scope', 'Renovating a Lake Hickory Home', E('Before you fix a scope:'), [
        ('An addition toward the water', E('usually runs into the buffer and the local lake setback. Up, back or to the side is often what works.')),
        ('Bedrooms and septic.', E('If the house is on septic, added bedrooms mean the system has to be reviewed.')),
        ('Existing conditions.', E('Lake homes that have been enlarged over the years often hide surprises in structure, wiring and moisture. We check before the budget is fixed.')),
        ('Renovate or rebuild.', E('If an older house sits closer to the water than today’s rules allow, keeping part of it may preserve a position a new house couldn’t have. We check the local nonconformity rules before you decide.')),
    ], warm=True),
    work_band('Our Work Near Lake Hickory', 'Near Lake Hickory in Granite Falls, in Caldwell County, we are building a five-bedroom, ranch-style home on a homesite that joins two lots. The house is placed so its basement sits into the natural slope, with trees cleared to open the view. Site work and grading are underway.', [
        ('Lake Pointe Estate', 'A ranch-style custom home near Lake Hickory, under construction.', '/projects/lake-pointe-estate-lake-hickory/', 'Follow the build'),
        ('Build on your lot', 'How we build a custom home on land you already own.', '/custom-homes/build-on-your-lot/', 'Building on your lot'),
        ('Hickory, NC', 'Building and renovating inside the city.', '/hickory-nc/', 'Our Hickory page'),
    ]),
    process_band('Design & Discovery: Sort Out the Rules Before the Design',
                 E('On a lake lot, Design & Discovery starts with the property: jurisdiction, buffers, setbacks, septic and shoreline.')),
    faq('Lake Hickory: Questions We Hear', [
        ('What county is my Lake Hickory lot in?', E('Alexander or Caldwell if it is on the north shore, Burke or Catawba if it is on the south. Check the county parcel map, which also shows whether the lot is inside a city or town.')),
        ('How close to Lake Hickory can I build?', E('At least 50 feet from full pond for most work, under the state’s Catawba River buffer rule. The county or town may add its own setback, so the final line depends on where the lot is.')),
        ('Can I build a dock on Lake Hickory?', E('Usually, with a permit from Duke Energy Lake Services. Duke reviews the lot against its Shoreline Management Plan before approving a dock, pier or shoreline work.')),
        ('Is Lake Hickory a drinking-water source?', E('Yes. The state classifies the lake as a water-supply water, so local watershed rules can limit built-upon area on lots that drain to it.')),
        ('Is building on Lake Hickory different from building in Hickory?', E('Yes. Inside the City of Hickory, city zoning and services apply. Around much of the lake, a county governs instead, and the shoreline adds the buffer and Duke Energy’s rules. See our ') + '<a href="/hickory-nc/">Hickory page</a>' + E(' for in-town projects.')),
    ]),
    sources([
        ('NCpedia gazetteer: Lake Hickory', 'https://ncpedia.org/gazetteer/browse/All?page=1035'),
        ('NC DEQ: Catawba River Basin classifications (Lake Hickory below elevation 935)', 'https://www.deq.nc.gov/catawba-river-basin-alphabetical-order-updated-11132026/open'),
        BUFFER,
        ('NC DEQ: Understanding the Catawba buffer rules', 'https://deq.nc.gov/media/19154/download?attachment'),
        ('NC DEQ: Catawba River Basin Plan, chain of lakes', 'https://deq.nc.gov/media/3914/download'),
        DUKE, DUKE_SMP,
        ('Town of Granite Falls: watershed ordinance', 'https://granitefallsnc.gov/vertical/Sites/%7B4576E5AF-4719-425A-8B42-427EECA78B10%7D/uploads/Watershed_Ordinance.pdf'),
        ('Catawba County Permit Center', 'https://catawbacountync.gov/county-services/utilities-and-engineering/building-services/permit-services/permit-information/'),
    ]),
]
write('lake-hickory', 'Lake Hickory', lake_hickory,
      'Tell us the address or which shore you’re on, whether you’re building or renovating, and where you are in the process. We’ll help you sort out who governs the lot first.')
