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
from town_local import A, S, SHERRILLS, MOORESVILLE, figure, history, local_map, link_row_inner, sources, write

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


# ================================================================== Batch 1 (approved 2026-12-09)
CATAWBA_BUFFER = ('Catawba County erosion and sedimentation control (lake buffers)', S['catawba_buffer'][1])

# ------------------------------------------------------------------ Sherrills Ford
sherrills = [
    header('Lake homes, additions and renovations · Sherrills Ford, NC', 'Building and Adding On in Sherrills Ford, NC', [
        E('Much of our lake work is in Sherrills Ford: two custom lake homes, several additions, a finished basement and a boathouse. Most owners who call us want more from the house or the lot than it has today.'),
        E('In Sherrills Ford, how much more usually comes down to two things: what the septic system can carry, and where the lake buffers fall.')],
        [('Discuss your project', '#inquiry'), ('Call 704-966-0510', 'tel:+17049660510')]),
    text_band('Sherrills Ford history', 'A River Crossing That Became a Lake Community', [
        E('Sherrills Ford takes its name from Adam Sherrill, who crossed the Catawba River here around 1747. The ford itself now lies under Lake Norman.'),
        E('Just south, Terrell grew up where NC 150 meets Sherrills Ford Road, and its old crossroads is a National Register historic district. Away from that corner, much of the area is still wooded, with larger lots and deep coves.')]),
    checklist_band('Before you add on', 'Can the Lot or the House Carry More?', None, [
        ('Septic capacity.', E('Catawba County Environmental Health reviews the septic system whenever you add bedrooms or living space. On a septic lot, that review is often the first limit on an addition.')),
        ('Two lake buffers.', E('The state’s Catawba River buffer protects the first 50 feet of shoreline from full pond, and Catawba County requires its own 25-foot buffer for most land disturbance near lakes. Grading, patios and pools have to work around both.')),
        ('Public water and sewer along the corridors.', E('Catawba County built water and sewer for the southeast part of the county along NC 150 and Sherrills Ford Road. Where it reaches, septic stops being the limit, but connections carry system development fees.')),
        ('Duke Energy for anything at the water.', E('Docks, boathouses, piers and shoreline stabilization need a Duke Energy Lake Services permit.')),
    ], warm=True, ordered=True),
    checklist_band('Before you buy or design', 'Building a Custom Home in Sherrills Ford', None, [
        ('One package, submitted together.', E('The Catawba County Permit Center asks for zoning, water and sewer or septic approval, an erosion control affidavit and the building permit together. We assemble it.')),
        ('Soil first on a septic lot.', E('The soil evaluation decides where the house, drain field and repair area go.')),
        ('The slope and the view.', E('Many lots fall toward the water; how they fall decides where a walk-out lower level goes.')),
    ]),
    checklist_band('Before you set the scope', 'Renovating or Adding On in Sherrills Ford', None, [
        ('Up or under before out.', E('When the septic or the buffers limit the footprint, finishing a basement or enclosing space under a porch can add room without a new footprint. We have done both here.')),
        ('Additions toward the water', E('often meet the buffers. Primary-suite additions to the side or the street usually fit better.')),
        ('Exterior work with the addition.', E('New siding or windows are easier to match and plan at the same time.')),
    ], warm=True),
    SHERRILLS['map'],
    work_band('Our Work in Sherrills Ford', 'Two of our featured custom homes are here, along with additions, remodels and a boathouse. The additions and the boathouse are shown in photos our team took on site.', [
        ('Water Edge', 'A custom lake home with a finished lower level.', '/projects/water-edge/', 'See the project'),
        ('Whitewash Trail', 'A custom home built for multigenerational living.', '/projects/whitewash-trail/', 'See the project'),
        ('Lake Norman Remodel & Addition', 'A remodel and addition on a lake home.', '/projects/lake-norman-remodel-addition-sherrills-ford/', 'See the project'),
        ('Primary Suite Expansion & New Siding', 'A larger primary suite and new siding.', '/projects/primary-suite-expansion-new-siding-sherrills-ford/', 'See the project'),
        ('Under-Porch Room Addition', 'New living space enclosed under a porch.', '/projects/under-porch-room-addition-sherrills-ford/', 'See the project'),
        ('Finished Basement with Full Bath', 'A finished lower level with a full bathroom.', '/projects/finished-basement-with-full-bath-sherrills-ford/', 'See the project'),
        ('Lake Norman Boathouse', 'A boathouse on Lake Norman.', '/projects/lake-norman-boathouse-sherrills-ford/', 'See the project'),
        ('Pebble Bay', 'Lake Norman neighborhood near Sherrills Ford.', '/pebble-bay/', 'Pebble Bay page'),
    ]),
    process_band('Design & Discovery: Plans and Numbers Before Construction'),
    faq('Sherrills Ford, NC: Questions We Hear', [
        ('Is Sherrills Ford a town?', E('No. It is unincorporated Catawba County, so the county handles zoning, permits and inspections.')),
        ('Can I add a bedroom to my lake house on septic?', E('Only if the system is approved for it. Catawba County Environmental Health reviews the septic whenever bedrooms or living space are added.')),
        ('How close to the lake can I build or grade?', E('The state buffer covers the first 50 feet from full pond, and the county requires a 25-foot buffer for most land disturbance near lakes. We confirm both on your survey.')),
        ('Is there public sewer in Sherrills Ford?', E('Along parts of NC 150 and Sherrills Ford Road, yes. Elsewhere, most lots use septic.')),
        ('Can I build a boathouse or dock?', E('Usually, with a Duke Energy Lake Services permit. We built a boathouse on Lake Norman here.')),
    ]),
    sources([S['catawba_permits'], S['catawba_eh'], S['catawba_ws'], CATAWBA_BUFFER, BUFFER, DUKE, DUKE_SMP, S['gazetteer']]),
]
write('sherrills-ford-nc', 'Sherrills Ford', sherrills,
      'Tell us the address or cove if you have one, whether you’re building, adding on or renovating, and where you are in the process.')

# ------------------------------------------------------------------ Mooresville
mooresville = [
    header('Renovations and custom homes · Mooresville, NC', 'Renovating and Building in Mooresville, NC', [
        E('Most of our Mooresville work is renovation: a whole-house interior, kitchens and baths, a finished basement, exterior work and a new deck, and repairs after water damage.'),
        E('Before any of that is planned, one question needs an answer that a mailing address won’t give you: is the property inside the Town of Mooresville, or in unincorporated Iredell County? It changes who issues the permit, who supplies water and sewer, and which school district serves the house.')],
        [('Discuss your project', '#inquiry'), ('Call 704-966-0510', 'tel:+17049660510')]),
    history('A Depot Town That Grew to the Lake', [
        E('Mooresville was incorporated in 1873 and named for John F. Moore, its first mayor, who gave land for the railroad depot. The town’s first limits ran a mile around that depot, which became the center of downtown.'),
        E('Racing, Lowe’s headquarters and the lake came much later, and they pulled growth west toward Lake Norman, much of it outside the town limits.')],
        figure('towns/mooresville-lakeview-great-room.webp', 'Two-story great room with arched windows in a Mooresville home renovated by Next Horizon Homes',
               'The great room in our Lakeview Shores renovation in Mooresville.'),
        'Mooresville history'),
    checklist_band('Start here', 'Who Governs Your Mooresville Property', None, [
        ('Inside the town or its extraterritorial area:', E('the Town of Mooresville has issued building permits since September 5, 2023, from One Mooresville Center.')),
        ('Outside the town:', E('Iredell County Building Standards issues the permit.')),
        ('Either way:', E('Iredell County still handles erosion control and well and septic permits.')),
        ('Schools:', E('Mooresville Graded School District’s lines don’t move when the town annexes land, so a newer Mooresville address can be served by Iredell-Statesville Schools.')),
    ], warm=True, ordered=True, outro=E('The county’s GIS map shows the town limits; we check it before anything else.')),
    checklist_band('Before you set the scope', 'Renovating in Mooresville', None, [
        ('Older in-town homes', E('around downtown: what’s behind the walls, and whether wiring, plumbing and HVAC can carry a new layout.')),
        ('Lake homes outside town:', E('septic capacity before added bedrooms, the 50-foot state buffer before additions toward the water, and Duke Energy for docks.')),
        ('Water damage:', E('we’ve repaired homes here after leaks; opening walls early tells you the real scope.')),
    ]),
    checklist_band('Before you buy or design', 'Building a Custom Home in Mooresville', None, [
        ('Confirm the jurisdiction,', E('then zoning and setbacks from that office.')),
        ('Water and sewer:', E('town service inside the limits; outside, many lake lots rely on a well and septic, and the soil evaluation drives the site plan.')),
        ('School district:', E('check the address with both districts before you buy.')),
    ], warm=True),
    MOORESVILLE['map'],
    work_band('Our Work in Mooresville', 'Most of our Mooresville projects are renovations. Lakeview Shores has professional photos; the others are shown in photos our team took on site.', [
        ('Lakeview Shores', 'A whole-house interior renovation with a new kitchen, flooring and powder room.', '/projects/lakeview-shores/', 'See the project'),
        ('Basement Renovation with Tiled Shower', 'A finished basement with a new tiled shower.', '/projects/basement-renovation-with-tiled-shower-mooresville/', 'See the project'),
        ('Exterior Renovation & New Deck', 'Exterior updates and a new deck.', '/projects/exterior-renovation-new-deck-mooresville/', 'See the project'),
        ('Water Damage Restoration', 'Repairs after water damage.', '/projects/water-damage-restoration-mooresville/', 'See the project'),
        ('Bath & Window Renovation', 'A bathroom and new windows.', '/projects/bath-window-renovation-mooresville/', 'See the project'),
        ('Cider Mill', 'An upstairs bathroom update with new tile.', '/projects/cider-mill/', 'See the project'),
        ('The Point', 'Lake and golf community on the Brawley School Road peninsula.', '/the-point/', 'The Point page'),
        ('The Farms', 'Lake Norman neighborhood in Mooresville.', '/the-farms/', 'The Farms page'),
    ]),
    process_band('Design & Discovery: Plans and Numbers Before Construction'),
    faq('Mooresville, NC: Questions We Hear', [
        ('Who issues building permits in Mooresville?', E('It depends on the parcel: the Town of Mooresville inside the town and its extraterritorial area, Iredell County outside it.')),
        ('Is my Mooresville address inside the town limits?', E('Not necessarily. Many lake properties with a Mooresville address are in unincorporated Iredell County. The county GIS map shows it.')),
        ('Which school district serves my home?', E('Mooresville Graded or Iredell-Statesville, depending on the address; annexation doesn’t change it.')),
        ('Who handles septic for a Mooresville house?', E('Iredell County, even for projects inside the town.')),
        ('Do you renovate as well as build in Mooresville?', E('Yes. Most of our Mooresville work is renovation.')),
    ]),
    sources([S['moores_permits'], S['moores_county'], S['moores_faq'], S['moores_util'], S['mgsd'], S['ag'],
             ('NCpedia gazetteer: Mooresville', 'https://ncpedia.org/gazetteer/search/Mooresville'),
             ('NC State Historic Preservation Office: Mooresville historic district report', 'https://hpo.nc.gov/media/581/open'),
             BUFFER, DUKE]),
]
write('mooresville-nc', 'Mooresville', mooresville,
      'Tell us the address or neighborhood, whether you’re renovating or building, and where you are in the process.')

# ------------------------------------------------------------------ Iron Station
iron_station = [
    header('Custom homes on acreage · Iron Station, NC', 'Building a Custom Home in Iron Station, NC', [
        E('People usually come to Iron Station for land: a few acres off NC 27 or NC 73, room for a shop, distance from neighbors. We built our NC-27 home here, with a floor plan designed around the kitchen and living room under exposed beams.'),
        E('On rural land, the house goes where the ground allows, so the septic field, the well and the driveway get planned before the floor plan.')],
        [('Discuss your project', '#inquiry'), ('Call 704-966-0510', 'tel:+17049660510')]),
    text_band('Iron Station history', 'A Town Named for Iron', [
        E('Iron Station was settled about 1789 and was once known as Sharon. It took its name from the iron mines and forges that operated within about 10 miles of it between 1790 and 1880.'),
        E('Lincoln County’s iron production peaked in 1830, centered around what is now Iron Station, and Vesuvius Furnace, between Iron Station and Denver, has been on the National Register since 1974. Today the iron is gone, and the area is mostly farms, woods and homes on larger lots.')]),
    checklist_band('Start with the ground', 'Planning a Home on Acreage', None, [
        ('The soil evaluation.', E('Most land here uses a septic system. The soil evaluation decides where the drain field and its repair area go, and Lincoln County won’t accept building plans until Environmental Health has issued the septic permit.')),
        ('The well.', E('The well has to keep its distance from the septic system and property lines, so the two are placed together.')),
        ('The driveway.', E('On a long lot, the driveway’s length, slope and drainage are real costs, and access onto a state road needs its own approval.')),
        ('Outbuildings.', E('A detached garage or shop is an accessory structure under the county’s ordinance, with its own placement rules.')),
        ('The permit.', E('Lincoln County Planning & Inspections in Lincolnton issues zoning and building permits for Iron Station.')),
    ], warm=True, ordered=True),
    checklist_band('Before you buy or design', 'Building a Custom Home in Iron Station', None, [
        ('Before you buy:', E('ask for the soil evaluation, or make the purchase depend on it.')),
        ('Before you design:', E('know the buildable area after setbacks, the septic field, the well and any easements.')),
        ('Before you budget:', E('clearing, grading, driveway, septic and well are site costs that town lots don’t have.')),
    ]),
    checklist_band('Before you set the scope', 'Renovating in Iron Station', None, [
        ('Bedrooms and septic:', E('added bedrooms mean the septic permit has to be reviewed.')),
        ('Older farmhouses:', E('structure, wiring and moisture first; then the layout.')),
    ], warm=True),
    work_band('Our Work in Iron Station', 'Our NC-27 home is in Iron Station.', [
        ('NC-27', 'A custom home built around the kitchen and living room, under exposed wood beams.', '/projects/nc-27/', 'See the project'),
        ('Build on your lot', 'How we build a custom home on land you already own.', '/custom-homes/build-on-your-lot/', 'Building on your lot'),
        ('Denver, NC', 'Lake lots, HOA neighborhoods and acreage in eastern Lincoln County.', '/denver-nc/', 'Our Denver page'),
    ]),
    process_band('Design & Discovery: Plans and Numbers Before Construction',
                 E('On acreage, Design & Discovery starts with the land: the soil, the well, the driveway and where the house can sit.')),
    faq('Iron Station, NC: Questions We Hear', [
        ('Who issues building permits in Iron Station?', E('Lincoln County Planning & Inspections, in Lincolnton.')),
        ('Do I need a septic permit before I can build?', E('Yes. Lincoln County won’t accept building plans until the septic permit is issued, or there is proof of public sewer.')),
        ('Can I build a shop or detached garage too?', E('Usually. It’s an accessory structure under the county ordinance, with its own setback and placement rules.')),
        ('How much land do I need for a house on septic?', E('It depends on the soil, not just the acreage. A smaller lot with good soil can work better than a larger one with poor soil.')),
    ]),
    sources([
        ('NCpedia gazetteer: Iron Station', 'https://www.ncpedia.org/es/gazetteer/i?page=13'),
        ('NC Department of Natural and Cultural Resources: historical marker O-9, Iron Works', 'https://www.dncr.nc.gov/blog/2024/01/18/iron-works-o-9'),
        ('National Park Service: Vesuvius Furnace, National Register (1974)', 'https://npgallery.nps.gov/AssetDetail/NRIS/74001359'),
        ('Lincoln County residential building permit application', 'https://www.lincolncountync.gov/DocumentCenter/View/7022'),
        ('Lincoln County Unified Development Ordinance', 'https://www.lincolncountync.gov/DocumentCenter/View/24389'),
        ('Lincoln County Planning & Inspections', 'https://www.lincolncountync.gov/104'),
    ]),
]
write('iron-station-nc', 'Iron Station', iron_station,
      'Tell us where the land is, how many acres, and where you are in the process. You don’t need plans to start.')

# ------------------------------------------------------------------ Lincolnton
lincolnton = [
    header('Renovations and custom homes · Lincolnton, NC', 'Renovating and Building in Lincolnton, NC', [
        E('Lincolnton, established in 1785, is the county seat, and its housing shows that long history: older homes near the courthouse square, mid-century neighborhoods, and newer homes on county land outside the city.'),
        E('Whether you’re renovating in town or building outside it, the first step is the same: find out whether the property is inside the city or its extraterritorial area, and whether it sits in the historic district. That decides which approvals come before the building permit.')],
        [('Discuss your project', '#inquiry'), ('Call 704-966-0510', 'tel:+17049660510')]),
    text_band('Lincolnton history', 'A County Seat Named for a General', [
        E('Lincolnton was established in 1785 and named, like the county, for Gen. Benjamin Lincoln of the Revolutionary War. Its downtown grew around the courthouse square, and the Lincolnton Commercial Historic District has been on the National Register since 2005.'),
        E('Older houses near downtown are a big part of the city’s character, and they are where renovation questions get the most specific.')]),
    checklist_band('Start here', 'Inside the City or Outside It', None, [
        ('Inside the city or its extraterritorial area:', E('you need a City of Lincolnton zoning permit from the city’s planning office on W. Sycamore Street before Lincoln County will take the building permit. The county’s GIS map shows city limits in light green and the extraterritorial area in pink.')),
        ('In the historic overlay district:', E('exterior changes, additions, new construction and demolition need a certificate of appropriateness from the city’s Historic District Commission before work starts.')),
        ('Outside the city:', E('Lincoln County Planning & Inspections handles zoning and building permits, and well and septic go through Environmental Health.')),
        ('Water and sewer:', E('the city’s rules call for city water and sewer on new subdivision lots inside the city limits; outside, many properties use a well and septic.')),
    ], warm=True, ordered=True),
    checklist_band('Before you set the scope', 'Renovating an Older Lincolnton Home', None, [
        ('Historic district first.', E('If the house is in the overlay, the certificate of appropriateness sets what the exterior can become; plan the design around it.')),
        ('What’s behind the walls.', E('Older homes often need structure, wiring and plumbing work that changes the budget; we check before the scope is fixed.')),
        ('Homes built before 1978:', E('work that disturbs painted surfaces follows the EPA lead-safe rule.')),
    ]),
    checklist_band('Before you buy or design', 'Building a Custom Home Around Lincolnton', None, [
        ('County land:', E('soil evaluation and septic permit before plans; well placement with it.')),
        ('City lots:', E('city zoning first, then the county permit; city water and sewer connections.')),
        ('Infill in town:', E('how the new house fits next to older neighbors, and whether historic review applies.')),
    ], warm=True),
    work_band('Our Work Near Lincolnton', 'Our nearest projects are in Iron Station and Denver, both in Lincoln County.', [
        ('NC-27', 'A custom home in Iron Station built around the kitchen and living room.', '/projects/nc-27/', 'See the project'),
        ('Denver Spec Home (2025)', 'A new home in Denver, from rebar to finish.', '/projects/denver-spec-home-2025-denver/', 'See the project'),
        ('Renovations', 'Whole-home renovations, additions and new layouts.', '/renovations/', 'Our renovation work'),
    ]),
    process_band('Design & Discovery: Plans and Numbers Before Construction'),
    faq('Lincolnton, NC: Questions We Hear', [
        ('Is my property inside Lincolnton’s city limits?', E('Check the Lincoln County GIS map: city limits show in light green, and the city’s extraterritorial area in pink. The city and county planning offices can confirm it.')),
        ('Who issues building permits in Lincolnton?', E('Lincoln County, after the city’s zoning approval for properties in the city or its extraterritorial area.')),
        ('Do I need historic approval to renovate?', E('Only if the property is in the historic overlay district or is a designated landmark. Then exterior changes need a certificate of appropriateness first.')),
        ('Does a Lincolnton lot have city water and sewer?', E('Inside the city limits, usually yes. Outside, check whether a line reaches; otherwise plan for a well and septic.')),
    ]),
    sources([
        ('NCpedia gazetteer: Lincolnton', 'https://ncpedia.org/gazetteer/search/Lincolnton'),
        ('Lincoln County residential building permit application (city zoning permit step)', 'https://www.lincolncountync.gov/DocumentCenter/View/7022'),
        ('City of Lincolnton FAQs (city limits and extraterritorial area)', 'https://lincolntonnc.org/m/faq?cat=19'),
        ('City of Lincolnton code: Historic Overlay District', 'https://codelibrary.amlegal.com/codes/lincolnton/latest/lincolnton_nc/0-0-0-7408'),
        ('City of Lincolnton code: subdivision water and sewer', 'https://codelibrary.amlegal.com/codes/lincolnton/latest/lincolnton_nc/0-0-0-9137'),
        ('Lincoln County Historic Preservation Commission: landmark report (Lincolnton Commercial Historic District)', 'https://www.lincolncountync.gov/DocumentCenter/View/18656/Reinhardt_Building_Landmark_Report_November_2015'),
        ('U.S. EPA Renovation, Repair and Painting Program', 'https://www.epa.gov/lead/renovation-repair-and-painting-program'),
    ]),
]
write('lincolnton-nc', 'Lincolnton', lincolnton,
      'Tell us the address if you have one, whether you’re renovating in town or building outside it, and where you are in the process.')


# ================================================================== Batch 2 (approved 2026-12-09)
MECK_PERMITS = ('Mecklenburg County Code Enforcement: residential permitting', 'https://code.mecknc.gov/permitting')
SHPO_LOCAL = ('NC State Historic Preservation Office: local historic designations', 'https://www.dncr.nc.gov/about/history/division-historical-resources/state-historic-preservation-office/local-historic-preservation-commissions-and-clgs/about-local-historic-preservation-commissions/local-historic-property-designations-north-carolina')
EPA = ('U.S. EPA Renovation, Repair and Painting Program', 'https://www.epa.gov/lead/renovation-repair-and-painting-program')
IREDELL = ('Iredell County Building Standards', 'https://www.co.iredell.nc.us/')

# ------------------------------------------------------------------ Huntersville
huntersville = [
    header('Custom homes and renovations · Huntersville, NC', 'Building and Renovating in Huntersville, NC', [
        E('Huntersville runs from the south end of Lake Norman to the edge of Mountain Island Lake, and both lakes supply drinking water. That is why the town zones much of its land under watershed overlays, which can limit how much of a lot is covered by roofs, drives and patios.'),
        E('Before you design a new home or an addition here, we find out which overlay the lot is in and what it allows.')],
        [('Discuss your project', '#inquiry'), ('Call 704-966-0510', 'tel:+17049660510')]),
    text_band('Huntersville history', 'From Craighead to Huntersville', [
        E('The settlement grew up along the railroad and was first called Craighead, after the Rev. Alexander Craighead. It was incorporated in 1873 and renamed for the Hunter family, local landowners.'),
        E('The old town center along Main Street is now surrounded by neighborhoods that reach both lakes.')]),
    checklist_band('Start here', 'Two Lakes, Two Watershed Overlays', None, [
        ('Lake Norman and Mountain Island Lake overlays.', E('The town’s zoning ordinance applies both, with limits on development and built-upon area for land that drains to each lake.')),
        ('Buffers.', E('Watershed buffers apply along the lakes and perennial streams in the protected areas, and the state’s Catawba River buffer covers the first 50 feet of shoreline on Lake Norman.')),
        ('Permits.', E('The Town of Huntersville reviews zoning; Mecklenburg County Code Enforcement issues building permits and inspects, with separate building, electrical, mechanical and plumbing permits.')),
        ('Duke Energy', E('permits docks and shoreline work on Lake Norman.')),
    ], warm=True, ordered=True),
    checklist_band('Before you buy or design', 'Building a Custom Home in Huntersville', None, [
        ('Find the overlay first,', E('then the built-upon limit for the lot.')),
        ('Check the plat:', E('some subdivisions recorded a built-upon allowance for each lot.')),
        ('Utilities:', E('Charlotte Water serves Huntersville; confirm the connection for your lot.')),
    ]),
    checklist_band('Before you set the scope', 'Renovating or Adding On in Huntersville', None, [
        ('Additions, patios and driveways all count', E('toward built-upon area in the overlays. Plan them together.')),
        ('HOA review', E('comes before the permit in many neighborhoods.')),
    ], warm=True),
    work_band('Our Work in Huntersville', 'In Huntersville we built a covered backyard deck; the project page shows it in photos our team took on site.', [
        ('Covered Backyard Deck', 'A covered deck for outdoor living.', '/projects/covered-backyard-deck-huntersville/', 'See the project'),
        ('Outdoor living', 'Covered porches, decks and outdoor rooms.', '/outdoor-living/', 'Our outdoor living work'),
        ('Cornelius, NC', 'Renovating, adding on or rebuilding next door in Cornelius.', '/cornelius-nc/', 'Our Cornelius page'),
    ]),
    process_band('Design & Discovery: Plans and Numbers Before Construction'),
    faq('Huntersville, NC: Questions We Hear', [
        ('Is my lot in a watershed overlay?', E('Much of Huntersville is, in either the Lake Norman or the Mountain Island Lake overlay. The town’s zoning map shows which.')),
        ('Who issues building permits in Huntersville?', E('Mecklenburg County Code Enforcement, after the town’s zoning review.')),
        ('Does a patio or driveway count against my lot?', E('In the overlays, paved and roofed areas count as built-upon area. Some materials and slatted decks are treated differently, so we check before design.')),
        ('Can I build a dock on Lake Norman in Huntersville?', E('Usually, with a Duke Energy Lake Services permit.')),
    ]),
    sources([
        ('NCpedia gazetteer: Huntersville', 'https://ncpedia.org/gazetteer/search/Huntersville/0'),
        ('Mecklenburg Historic Landmarks Commission: Bank of Huntersville', 'https://hl.mecknc.gov/Properties/Designated-Historic-Landmarks/huntersville/bank-huntersville'),
        ('Huntersville Zoning Ordinance: overlay districts', 'https://www.zoneomics.com/code/huntersville-NC/chapter_3'),
        ('Mecklenburg County watershed buffer guidelines', 'https://localdocs.charlotte.edu/StormWater_Svcs/Reports_Studies/WatershedAppendixA.pdf'),
        ('NC DEQ model watershed ordinance (built-upon area)', 'https://deq.nc.gov/energy-mineral-and-land-resources/stormwater/water-supply-watershed/2023-water-supply-watershed-protection-ordinance/open'),
        MECK_PERMITS,
        ('Charlotte Water: service area', 'https://www.charlottenc.gov/Growth-and-Development/Projects/type/Water'),
        BUFFER, DUKE,
    ]),
]
write('huntersville-nc', 'Huntersville', huntersville,
      'Tell us the address or neighborhood, whether you’re building or adding on, and where you are in the process.')

# ------------------------------------------------------------------ Davidson
davidson = [
    header('Renovations and custom homes · Davidson, NC', 'Renovating and Building in Davidson, NC', [
        E('Davidson grew up around its college, and many of its older homes sit within walking distance of Main Street. If you’re renovating or adding on to one of them, the first question is whether it’s in the town’s local historic district, because exterior changes there need design review before work starts.'),
        E('Outside the district, the lake, the watershed and the town’s own planning rules shape the work instead.')],
        [('Discuss your project', '#inquiry'), ('Call 704-966-0510', 'tel:+17049660510')]),
    text_band('Davidson history', 'A Town That Grew Around a College', [
        E('Davidson College opened in 1837, named for Gen. William Lee Davidson, the Revolutionary War officer killed at the Battle of Cowan’s Ford. The town was incorporated in 1879 as Davidson College and took its shorter name in 1891.'),
        E('The college still anchors the north end of Main Street, and the older neighborhoods around it are why Davidson has historic districts today.')]),
    checklist_band('Start here', 'The Historic District and Your Project', None, [
        ('The local historic district.', E('First adopted in 1989 for two or three blocks of downtown, then expanded in 2020 with the North Main Street district, adding almost 40 acres. Exterior changes, additions and new construction there need a certificate of appropriateness from the Historic Preservation Commission.')),
        ('The National Register district.', E('About 300 acres of “old Davidson” were listed in 2009. National Register listing by itself doesn’t require local design review; the local district does.')),
        ('Plan the design around the review.', E('Materials, rooflines, windows and where an addition sits on the lot are what the commission looks at. Designing to the guidelines from the start saves rounds of revision.')),
    ], warm=True, ordered=True),
    checklist_band('Elsewhere in town', 'Building or Renovating Elsewhere in Davidson', None, [
        ('Watershed:', E('the town’s planning ordinance has a watershed protection overlay for land draining to Lake Norman.')),
        ('Permits:', E('town zoning review, then Mecklenburg County Code Enforcement for building permits. Part of Davidson lies in Iredell County, so confirm the county for your parcel.')),
        ('Older homes:', E('structure, wiring and plumbing; and the EPA lead-safe rule for homes built before 1978.')),
    ]),
    work_band('Our Work Near Davidson', 'Our nearest project is a second-floor renovation in Cornelius, next door.', [
        ('Second-Floor Renovation', 'A new upstairs foyer floor and railing, reworked closets and updated rooms in Cornelius.', '/projects/second-floor-renovation-cornelius/', 'See the project'),
        ('Renovations', 'Whole-home renovations, additions and new layouts.', '/renovations/', 'Our renovation work'),
        ('Cornelius, NC', 'Renovating, adding on or rebuilding in Cornelius.', '/cornelius-nc/', 'Our Cornelius page'),
    ]),
    process_band('Design & Discovery: Plans and Numbers Before Construction',
                 E('In a historic district, Design & Discovery includes the design review: we plan the exterior to the guidelines before the plans are final.')),
    faq('Davidson, NC: Questions We Hear', [
        ('Is my house in Davidson’s historic district?', E('Check the town’s historic district map. The local district covers downtown and, since 2020, the North Main Street area.')),
        ('Do I need approval to renovate a historic Davidson home?', E('Exterior changes, additions and new construction in the local district need a certificate of appropriateness first. Interior work usually doesn’t.')),
        ('Does the National Register listing limit what I can do?', E('Not by itself. The local district designation is what brings design review.')),
        ('Who issues building permits in Davidson?', E('Mecklenburg County Code Enforcement, after the town’s zoning review, for the Mecklenburg part of town.')),
    ]),
    sources([
        ('NCpedia gazetteer: Davidson', 'https://www.ncpedia.org/gazetteer/search/davidson/0'),
        ('NC Department of Natural and Cultural Resources: marker L-9, Davidson College', 'https://www.dncr.nc.gov/blog/2024/01/11/davidson-college-l-9'),
        ('News of Davidson: Davidson’s historic preservation timeline', 'https://newsofdavidson.org/?p=26181'),
        ('Charlotte-Mecklenburg stormwater regulations (Davidson Planning Ordinance, Watershed Protection Overlay)', 'https://www.charlottenc.gov/Services/Stormwater/Stormwater-Regulations'),
        SHPO_LOCAL, MECK_PERMITS, EPA,
    ]),
]
write('davidsonnc', 'Davidson', davidson,
      'Tell us the address, whether the house is in the historic district if you know, what you want to change, and where you are in the process.')

# ------------------------------------------------------------------ Troutman
troutman = [
    header('Custom homes · Troutman, NC', 'Building a Custom Home in Troutman, NC', [
        E('Troutman sits at the quiet north end of Lake Norman, next to Lake Norman State Park, with larger lots and more room than the busier south end of the lake. Our LKN State Park Estate custom home is here.'),
        E('Before you buy land or design, one step comes first in Troutman: the town grants zoning clearance, and Iredell County issues the building permit, so knowing which rules apply to your lot sets the order of everything else.')],
        [('Discuss your project', '#inquiry'), ('Call 704-966-0510', 'tel:+17049660510')]),
    text_band('Troutman history', 'A Wagon Shop at Hickory Crossing', [
        E('The area was known as Hickory Crossing before Annie Troutman and her sons, Jacob and Sidney, settled there and opened a wagon shop. The town that took their name was incorporated in 1905.'),
        E('It stayed small for most of the next century and has grown quickly since, expanding its boundaries.')]),
    checklist_band('Start here', 'Who Governs Your Troutman Lot', None, [
        ('Town zoning clearance first.', E('In the Town of Troutman, zoning clearance is a separate application granted by the town.')),
        ('Iredell County for the building permit.', E('The county reviews and issues building permits and does the inspections.')),
        ('The extraterritorial area.', E('Land just outside town limits can still be under the town’s zoning; the town’s maps show it.')),
        ('Well, septic and erosion control', E('go through Iredell County.')),
    ], warm=True, ordered=True),
    checklist_band('Before you buy or design', 'Building a Custom Home in Troutman', None, [
        ('Confirm the jurisdiction,', E('then zoning and setbacks.')),
        ('Water and sewer:', E('town service in parts of town; many larger lots outside use a well and septic, and the soil evaluation decides where the house goes.')),
        ('Lake lots:', E('the state’s 50-foot Catawba River buffer and Duke Energy for docks apply on the north end of the lake too.')),
    ]),
    checklist_band('Before you set the scope', 'Renovating in Troutman', None, [
        ('Bedrooms and septic', E('go together on a septic lot.')),
        ('Older homes near US 21:', E('structure, wiring and moisture before the layout.')),
    ], warm=True),
    work_band('Our Work in Troutman', 'Our LKN State Park Estate project page shows the build in photos our team took on site.', [
        ('LKN State Park Estate', 'A custom home in Troutman, near Lake Norman State Park.', '/projects/lkn-state-park-estate-troutman/', 'See the project'),
        ('Build on your lot', 'How we build a custom home on land you already own.', '/custom-homes/build-on-your-lot/', 'Building on your lot'),
        ('Mooresville, NC', 'Town or county, then the renovation, just south of Troutman.', '/mooresville-nc/', 'Our Mooresville page'),
    ]),
    process_band('Design & Discovery: Plans and Numbers Before Construction'),
    faq('Troutman, NC: Questions We Hear', [
        ('Who issues building permits in Troutman?', E('Iredell County, after the Town of Troutman grants zoning clearance for lots in the town or its extraterritorial area.')),
        ('Is my lot in Troutman’s jurisdiction?', E('Check the town’s zoning map or the county GIS map; the extraterritorial area extends past town limits.')),
        ('Will I need a septic system?', E('Many larger lots do. Iredell County handles septic and well permits.')),
        ('Can I build near Lake Norman State Park?', E('Yes, on private land around it; the park itself is state land.')),
    ]),
    sources([
        ('NCpedia gazetteer: Troutman', 'https://ncpedia.org/gazetteer/search/troutman/0'),
        ('NC General Assembly: 2005 resolution on Troutman’s centennial', 'https://www.ncleg.gov/Sessions/2005/Bills/House/PDF/H1019v1.pdf'),
        ('Town of Troutman: zoning permits and building permits', 'https://troutmannc.gov/wp-content/uploads/2024/09/January_2022.pdf'),
        ('Town of Troutman Unified Development Ordinance', 'https://troutmannc.gov/wp-content/uploads/2024/09/Troutman-UDO-Amended-8-08-2024.pdf'),
        ('Town of Troutman Strategic Master Plan', 'https://troutmannc.gov/wp-content/uploads/2024/09/Strategic-Plan-Dec-13-2018.pdf'),
        BUFFER, DUKE,
    ]),
]
write('troutman-nc', 'Troutman', troutman,
      'Tell us where the land is, whether you own it yet, and where you are in the process. You don’t need plans to start.')

# ------------------------------------------------------------------ Statesville
statesville = [
    header('Renovations and custom homes · Statesville, NC', 'Renovating and Building in Statesville, NC', [
        E('Statesville has some of the oldest neighborhoods in the region, and the city protects many of them. If you’re renovating, adding on or building on an infill lot near downtown, the first question is whether the property is in one of the city’s local historic districts, because exterior work there needs approval before the building permit.'),
        E('Outside the districts and the city, the county process takes over.')],
        [('Discuss your project', '#inquiry'), ('Call 704-966-0510', 'tel:+17049660510')]),
    text_band('Statesville history', 'Laid Out in 1789', [
        E('Statesville was authorized as the county seat of the new Iredell County in 1789 and incorporated in 1847. Its name probably honors North Carolina’s approval of the federal Constitution a few weeks earlier.'),
        E('The older neighborhoods around downtown, such as Academy Hill, are why the city has both National Register and local historic districts today.')]),
    checklist_band('Start here', 'Historic Districts and Your Project', None, [
        ('Four local historic districts.', E('Properties in them follow guidelines adopted by City Council, and exterior changes, additions and new homes need a certificate of appropriateness from the Historic Preservation Commission. The city’s map shows whether a property is in one.')),
        ('Six National Register districts,', E('including Academy Hill and the downtown commercial district. National Register listing alone doesn’t require local review, but it can open state and federal rehabilitation tax credits.')),
        ('Windows and materials', E('come up often in the commission’s recent agendas; ask before replacing original windows.')),
    ], warm=True, ordered=True),
    checklist_band('Permits', 'Permits In and Around Statesville', None, [
        ('Inside the city:', E('zoning clearance from the City of Statesville first.')),
        ('Then Iredell County:', E('the Building Standards Center on N. Center Street issues the building permit and inspects.')),
        ('Outside the city:', E('Iredell County zoning and permits; well and septic where public service doesn’t reach.')),
    ]),
    checklist_band('Before you buy or design', 'Building a Custom Home Around Statesville', None, [
        ('Infill lots in town:', E('historic review if the lot is in a local district; how the new house fits its older neighbors.')),
        ('County land:', E('soil evaluation, well and septic before plans.')),
        ('Homes built before 1978:', E('renovation work that disturbs painted surfaces follows the EPA lead-safe rule.')),
    ], warm=True),
    work_band('Our Work Near Statesville', 'Our nearest project is LKN State Park Estate in Troutman, just south of Statesville.', [
        ('LKN State Park Estate', 'A custom home in Troutman.', '/projects/lkn-state-park-estate-troutman/', 'See the project'),
        ('Renovations', 'Whole-home renovations, additions and new layouts.', '/renovations/', 'Our renovation work'),
        ('Troutman, NC', 'Town zoning clearance and county permits, just south.', '/troutman-nc/', 'Our Troutman page'),
    ]),
    process_band('Design & Discovery: Plans and Numbers Before Construction',
                 E('In a historic district, Design & Discovery includes the design review: we plan the exterior to the city’s guidelines before the plans are final.')),
    faq('Statesville, NC: Questions We Hear', [
        ('Is my house in a Statesville historic district?', E('Check the city’s historic district map. The local districts are the ones with design review.')),
        ('Do I need approval to replace windows on a historic home?', E('In a local historic district, usually yes; exterior changes need a certificate of appropriateness.')),
        ('Who issues building permits in Statesville?', E('Iredell County, after the city’s zoning clearance for properties inside the city.')),
        ('Can tax credits help with a historic renovation?', E('Possibly, for properties in National Register districts. The State Historic Preservation Office explains the programs.')),
    ]),
    sources([
        ('NCpedia gazetteer: Statesville', 'https://ncpedia.org/gazetteer/search/Statesville'),
        ('City of Statesville: National and Local Historic Districts', 'https://www.statesvillenc.net/historic-districts/?page=5'),
        ('NC State Historic Preservation Office: Garfield and Green Streets Historic District nomination', 'https://www.hpo.nc.gov/nr-nominations//ID1870/open'),
        SHPO_LOCAL, EPA,
    ]),
]
write('statesville-nc', 'Statesville', statesville,
      'Tell us the address, whether the house is in a historic district if you know, and where you are in the process.')

# ================================================================== Batch 3 (approved 2026-12-09)
CATAWBA_PROC = ('Catawba County: procedure for residential dwellings, additions and remodels', 'https://www.catawbacountync.gov/site/assets/files/5316/procedu_for_res_dwell.pdf')
CATAWBA_BLDG = ('Catawba County Building Services', 'https://catawbacountync.gov/departments/utilities-and-engineering/building-services/')
SF_CARDS = [
    ('Lake Norman Remodel and Addition', 'A remodel and addition in Sherrills Ford, eastern Catawba County.', '/projects/lake-norman-remodel-addition-sherrills-ford/', 'See the project'),
    ('Sherrills Ford, NC', 'Lake homes and renovations in eastern Catawba County.', '/sherrills-ford-nc/', 'Our Sherrills Ford page'),
]
BEDROOM = ('Adding a bedroom', E('needs Catawba County Health Department approval where the house is on septic, along with zoning approval and the building permit.'))

# ------------------------------------------------------------------ Hickory
hickory = [
    header('Custom homes and renovations · Hickory, NC', 'Building and Renovating in Hickory, NC', [
        E('Hickory’s older neighborhoods and its newer edges ask different questions. On an infill lot or an older house near downtown, the first thing to check is whether the property is in one of the city’s local historic districts.'),
        E('Anywhere in the city, a new home needs the city’s own zoning and grading permit before Catawba County issues the building permit.')],
        [('Discuss your project', '#inquiry'), ('Call 704-966-0510', 'tel:+17049660510')]),
    text_band('Hickory history', 'Named for a Tavern', [
        E('Hickory takes its name from a log tavern built at the site in the 1850s. The town was renamed Hickory in 1873 and became a city in 1889.'),
        E('Its older grid of streets around downtown is where the historic districts are today.')]),
    checklist_band('Start here', 'Historic Districts and Your Project', None, [
        ('Three local historic districts:', E('Oakwood, Kenworth and Claremont, about 160 locally designated properties in all. Exterior changes and additions, except ordinary maintenance and repair, need a Certificate of Appropriateness from the Historic Preservation Commission.')),
        ('Four National Register districts:', E('Claremont High School, Kenworth, Oakwood and Southwest Downtown. The commission reviews only locally designated districts and landmarks, so National Register listing alone doesn’t bring design review.')),
        ('Check first:', E('the city publishes a map of each local district and landmark.')),
    ], warm=True, ordered=True),
    checklist_band('Permits', 'Permits for a New Home in Hickory', None, [
        ('City of Hickory Planning:', E('residential zoning and grading permit.')),
        ('Catawba County Building Services:', E('building permits and inspections (the county took over inspections in Hickory in 2003).')),
        ('Erosion control:', E('an affidavit to the city, or a plan to the county, depending on the site.')),
        ('Utilities:', E('city water and sewer taps, or a county well and septic permit where public service doesn’t reach.')),
    ]),
    checklist_band('Before you set the scope', 'Renovating in Hickory', None, [
        ('In a local district,', E('plan time for the commission’s review before the building permit.')),
        BEDROOM,
    ], warm=True),
    work_band('Our Work Near Hickory', 'Our nearest project is Lake Pointe Estate, a custom home on Lake Hickory.', [
        ('Lake Pointe Estate', 'A ranch-style custom home near Lake Hickory, under construction.', '/projects/lake-pointe-estate-lake-hickory/', 'Follow the build'),
        ('Lake Hickory', 'Who governs a lake lot and its shoreline across four counties.', '/lake-hickory/', 'Our Lake Hickory page'),
        ('Renovations', 'Whole-home renovations, additions and new layouts.', '/renovations/', 'Our renovation work'),
    ]),
    process_band('Design & Discovery: Plans and Numbers Before Construction',
                 E('In a local historic district, Design & Discovery includes the design review: we plan the exterior to the guidelines before the plans are final.')),
    faq('Hickory, NC: Questions We Hear', [
        ('Is my house in a Hickory historic district?', E('Check the city’s local historic district maps. Only the local districts (Oakwood, Kenworth, Claremont) have design review.')),
        ('Who issues building permits in Hickory?', E('Catawba County Building Services, after the city’s zoning and grading permit.')),
        ('Do I need approval for an addition on a historic home?', E('In a local district, yes: exterior changes and additions need a Certificate of Appropriateness.')),
        ('Is this the same as building on Lake Hickory?', E('No. Lakefront lots follow shoreline rules and can fall in other counties; see our Lake Hickory page.')),
    ]),
    sources([
        ('NCpedia gazetteer: Hickory', 'https://ncpedia.org/gazetteer/browse/h?page=55'),
        ('City of Hickory: about the city', 'https://www.hickorync.gov/about-city'),
        ('City of Hickory: local historic districts', 'https://hickorync.gov/local-historic-districts'),
        ('City of Hickory: National Register historic districts', 'https://hickorync.gov/national-register-historic-places'),
        ('City of Hickory: single-family and duplex construction', 'https://www.hickorync.gov/single-family-and-duplex-construction'),
        ('City of Hickory: occupancy of existing buildings (county inspections since 2003)', 'https://www.hickorync.gov/occupancy-existing-buildings'),
        CATAWBA_PROC,
    ]),
]
write('hickory-nc', 'Hickory', hickory,
      'Tell us the address or neighborhood, whether it may be in a historic district, and where you are in the process.')

# ------------------------------------------------------------------ Newton
newton = [
    header('Renovations and custom homes · Newton, NC', 'Renovating and Building in Newton, NC', [
        E('Newton is the seat of Catawba County, and the county’s permit center is right here in town.'),
        E('Whether you’re renovating an older home near downtown or building on land outside the city, the order is the same: zoning approval first, from the city or the county depending on where the property sits, then the county building permit.')],
        [('Discuss your project', '#inquiry'), ('Call 704-966-0510', 'tel:+17049660510')]),
    text_band('Newton history', 'The Heart of the County Since 1845', [
        E('Newton was laid out in 1845 as the seat of the new Catawba County and incorporated in 1855. It was named for Isaac Newton Wilson, son of Nathaniel Wilson, a member of the General Assembly.'),
        E('Downtown is listed on the National Register as the Newton Downtown Historic District.')]),
    checklist_band('Start here', 'Who Handles What in Newton', None, [
        ('Inside the city:', E('zoning approval from the City of Newton.')),
        ('Outside the city:', E('Catawba County Planning handles zoning.')),
        ('Then the building permit:', E('the Catawba County Permit Center, at the Government Center on Government Drive, issues it after zoning approval, and Building Services inspects.')),
    ], warm=True, ordered=True),
    checklist_band('Before you set the scope', 'Renovating in Newton', None, [
        ('Additions and remodels', E('need zoning approval and a building permit application before the county issues a permit.')),
        BEDROOM,
        ('Homes built before 1978:', E('renovation work that disturbs painted surfaces follows the EPA lead-safe rule.')),
    ]),
    checklist_band('Before you buy or design', 'Building a Custom Home Around Newton', None, [
        ('In town:', E('city water and sewer, and how the house fits its neighbors.')),
        ('County land:', E('soil evaluation, well and septic before plans.')),
    ], warm=True),
    work_band('Our Work Near Newton', 'We don’t have a Newton project yet. Our nearest work is in Sherrills Ford, in eastern Catawba County.', SF_CARDS + [
        ('Renovations', 'Whole-home renovations, additions and new layouts.', '/renovations/', 'Our renovation work'),
    ]),
    process_band('Design & Discovery: Plans and Numbers Before Construction'),
    faq('Newton, NC: Questions We Hear', [
        ('Who issues building permits in Newton?', E('Catawba County, through its permit center in Newton, after zoning approval.')),
        ('Is downtown Newton a historic district?', E('It’s on the National Register. We didn’t find a local district with design review; confirm with the City of Newton Planning Department before exterior work.')),
        ('Do I need a permit to add a bedroom?', E('Yes, and on septic the Health Department has to approve it too.')),
    ]),
    sources([
        ('NCpedia gazetteer: Newton', 'https://www.ncpedia.org/gazetteer/n?page=20'),
        ('NC General Assembly: Newton 150th anniversary resolution', 'https://www.ncleg.net/Sessions/2005/Bills/House/PDF/H852v3.pdf'),
        ('National Park Service: Newton Downtown Historic District', 'https://npgallery.nps.gov/AssetDetail/c4d1edf8-8392-436b-bed4-07201eee98bc'),
        ('Catawba County: checklist for new construction permits', 'https://www.catawbacountync.gov/site/assets/files/5316/checklist_-_new_construction.pdf'),
        CATAWBA_PROC, CATAWBA_BLDG, EPA,
    ]),
]
write('newton-nc', 'Newton', newton,
      'Tell us the address, what you want to change or build, and where you are in the process.')

# ------------------------------------------------------------------ Conover
conover = [
    header('Custom homes and renovations · Conover, NC', 'Building and Renovating in Conover, NC', [
        E('Conover mixes older streets near downtown with newer neighborhoods on its edges.'),
        E('Whichever you’re working in, the City of Conover’s Planning Department approves the zoning first, for a new home, an addition or a garage, and then Catawba County issues the building permit and inspects.')],
        [('Discuss your project', '#inquiry'), ('Call 704-966-0510', 'tel:+17049660510')]),
    text_band('Conover history', 'A Railroad Junction Town', [
        E('Conover began in the mid-1800s at a “Y” where two rail lines met. It was settled in 1871 and incorporated in 1877, and its name comes from Canova, the Italian sculptor whose statue of George Washington was lost when the State Capitol burned in 1831.'),
        E('Furniture shaped the town for a century; the Broyhill plant downtown closed in 2004, and the city bought the site.')]),
    checklist_band('Start here', 'Permits in Conover', None, [
        ('City zoning permit:', E('all building construction in the City of Conover needs zoning approval through the Planning Department. The application asks whether the property is in the city or its extraterritorial area, and whether it is in a floodplain.')),
        ('Driveway:', E('a city or NCDOT driveway permit, depending on the road.')),
        ('Building permit:', E('Catawba County Building Services issues it and inspects.')),
    ], warm=True, ordered=True),
    checklist_band('Before you buy or design', 'Building a Custom Home in Conover', None, [
        ('Infill lots near downtown:', E('setbacks and the fit with older houses on the street.')),
        ('Newer neighborhoods:', E('the zoning district and any conditions set when the land was rezoned.')),
    ]),
    checklist_band('Before you set the scope', 'Renovating in Conover', None, [
        ('Additions and accessory buildings', E('need a city zoning permit too.')),
        BEDROOM,
    ], warm=True),
    work_band('Our Work Near Conover', 'We don’t have a Conover project yet. Our nearest work is in Sherrills Ford, in eastern Catawba County.', SF_CARDS + [
        ('Build on your lot', 'How we build a custom home on land you already own.', '/custom-homes/build-on-your-lot/', 'Building on your lot'),
    ]),
    process_band('Design & Discovery: Plans and Numbers Before Construction'),
    faq('Conover, NC: Questions We Hear', [
        ('Do I need a city permit for an addition in Conover?', E('Yes. All building construction in the city needs zoning approval from the Planning Department, then a county building permit.')),
        ('Who inspects in Conover?', E('Catawba County Building Services.')),
        ('My property is just outside the city. Does Conover still zone it?', E('It may, if it’s in the city’s extraterritorial area; the city’s zoning map shows it.')),
    ]),
    sources([
        ('City of Conover: history', 'https://conovernc.gov/286/History'),
        ('NCpedia gazetteer: Conover', 'https://www.ncpedia.org/es/gazetteer/c?page=141'),
        ('NC Gazetteer: Conover', 'https://ncgazetteer.org/r6gjb2k9r7828nrhf8xck.html'),
        ('NC Periodicals Index (ECU): Broyhill site in Conover', 'https://digital.lib.ecu.edu/ncpi/view/30967'),
        ('City of Conover: zoning, permitting and development review', 'https://conovernc.gov/327/Zoning-Permitting-Development-Review'),
        ('City of Conover: zoning permit form', 'https://conovernc.gov/DocumentCenter/View/190/Zoning-Permit-PDF'),
        CATAWBA_BLDG, CATAWBA_PROC,
    ]),
]
write('conover-nc', 'Conover', conover,
      'Tell us the address or neighborhood, whether you’re building or adding on, and where you are in the process.')

# ------------------------------------------------------------------ Maiden
maiden = [
    header('Custom homes and renovations · Maiden, NC', 'Building and Renovating in Maiden, NC', [
        E('Maiden is mostly in Catawba County, with a small part in Lincoln County.'),
        E('Before planning a new home or an addition, confirm which county the parcel is in and whether it’s inside town limits. That decides who approves the zoning and which county’s rules apply.')],
        [('Discuss your project', '#inquiry'), ('Call 704-966-0510', 'tel:+17049660510')]),
    text_band('Maiden history', 'Built Around a Cotton Mill', [
        E('Maiden grew up around the Maiden Cotton Mills, founded about 1880, and was incorporated on March 7, 1883 as a mill site and trading center.'),
        E('Before that, only a few farm families lived on the land that became the town.')]),
    checklist_band('Start here', 'Two Counties, One Town', None, [
        ('Check the county:', E('the Catawba–Lincoln line was re-established on February 2, 2025 after a state survey. Some parcels moved between counties; town limits didn’t change.')),
        ('Inside town limits:', E('zoning approval from the Town of Maiden.')),
        ('Building permit:', E('Catawba County Building Services inspects for the Town of Maiden. For a parcel on the Lincoln County side, confirm with both counties before applying.')),
    ], warm=True, ordered=True),
    checklist_band('Before you buy or design', 'Building a Custom Home Around Maiden', None, [
        ('In town:', E('town zoning and utilities.')),
        ('County land:', E('soil evaluation, well and septic before plans.')),
    ]),
    checklist_band('Before you set the scope', 'Renovating in Maiden', None, [
        ('Additions and remodels', E('need zoning approval and a county building permit.')),
        BEDROOM,
    ], warm=True),
    work_band('Our Work Near Maiden', 'We don’t have a Maiden project yet. Our nearest work is in Denver and Sherrills Ford.', [
        ('Denver Room Renovation', 'A room renovation in Denver, Lincoln County.', '/projects/denver-room-renovation-denver/', 'See the project'),
        ('Denver, NC', 'What the property lets you build, from our home base.', '/denver-nc/', 'Our Denver page'),
        ('Sherrills Ford, NC', 'Lake homes and renovations in eastern Catawba County.', '/sherrills-ford-nc/', 'Our Sherrills Ford page'),
    ]),
    process_band('Design & Discovery: Plans and Numbers Before Construction'),
    faq('Maiden, NC: Questions We Hear', [
        ('Is my property in Catawba or Lincoln County?', E('Check the county’s boundary map; the line was re-established in 2025.')),
        ('Who issues building permits in Maiden?', E('Catawba County Building Services, after zoning approval from the Town of Maiden.')),
        ('Did the county line change move town limits?', E('No. Municipal boundaries stayed the same.')),
    ]),
    sources([
        ('NCGenWeb: History of the Town of Maiden (citing Preslar, A History of Catawba County, 1954)', 'https://www.ncgenweb.us/maiden/history.htm'),
        ('NCGenWeb: early history of Maiden', 'https://www.ncgenweb.us/maiden/stories-earlyhistory.htm'),
        ('Catawba County: Catawba–Lincoln boundary line re-established', 'https://catawbacountync.gov/news/catawba-lincoln-boundary-line-re-established-february-2-2025/'),
        ('Catawba County: county boundary FAQ', 'https://catawbacountync.gov/county-government/county-boundary'),
        CATAWBA_BLDG, CATAWBA_PROC,
    ]),
]
write('maiden-nc', 'Maiden', maiden,
      'Tell us the address, which county it’s in if you know, and where you are in the process.')
