#!/usr/bin/env python3
"""Builds the four county guide HTML files (Lincoln, Catawba, Iredell, Mecklenburg)."""
import re, pathlib

HERE = pathlib.Path(__file__).parent
tpl = (HERE / 'template.html').read_text()
CSS = re.search(r'<style>(.*?)</style>', tpl, re.S).group(1)
CSS += """
ol.steps{margin:0;padding-left:20px}ol.steps li{margin:0 0 6px}ol.steps li::marker{color:var(--blue);font-weight:700}
.tbl td:first-child{font-weight:700;color:var(--blue);width:30%}
.hero-cap{position:absolute;top:calc(1.12in + 3.3in - 22px);right:.75in;font-size:7pt;color:#fff;text-shadow:0 0 3px rgba(0,0,0,.6)}
"""

FOOT = '<div class="rf"><span>7680 Townsend Dr. Denver, NC 28037</span><span>(704) 966-0510</span><span>NextHorizonHomes.com</span>{pn}</div>'

STATE_SOURCES = [
    'NC Catawba River buffer rule, 15A NCAC 02B .0614 (NC DEQ, “Understanding Buffer Rules”)',
    'N.C. General Statute 77-89.1 (Lake Norman shoreline area)',
    'N.C. General Statute 87-1 (general contractor license threshold)',
    'N.C. General Statute 130A-336 (septic Improvement Permit and Construction Authorization)',
    'Duke Energy Lake Services, shoreline permits and Catawba-Wateree Shoreline Management Plan',
    'U.S. EPA Renovation, Repair and Painting (RRP) Program',
]

COUNTIES = {
 'lincoln': dict(
    name='Lincoln', cover='cover-lincoln.jpg', pos='',
    cap='Cover: a Next Horizon Homes custom home in Iron Station.',
    towns='Denver · Iron Station · Lincolnton · Lake Norman’s west shore',
    stat4=('760 ft', 'Lake Norman full pond, the line buffers are measured from'),
    intro='Lincoln County covers the west shore of Lake Norman, including Denver, where our office is. Most lake lots here are in the unincorporated county, so the county is the main office you will deal with, while the City of Lincolnton handles zoning inside its limits.',
    offices=[
      ('Lincoln County Planning & Inspections', 'Zoning review and building permits and inspections for the unincorporated county. 115 W. Main St., Lincolnton.'),
      ('Lincoln County Environmental Health', 'Well and septic permits. First floor of the same building. (704) 736-8426.'),
      ('City of Lincolnton Planning & Zoning', 'Zoning for property inside the city or its extraterritorial area. 114 W. Sycamore St.'),
      ('Lincoln County Public Works', 'County water and sewer service and connection (system development) fees where lines are available.'),
      ('Duke Energy Lake Services', 'Any dock, pier, seawall, riprap or excavation along the Lake Norman shoreline.'),
    ],
    custom=[
      'Confirm zoning and setbacks with Planning & Inspections (or Lincolnton if the lot is in the city or its extraterritorial area).',
      'Get the pre-permit (zoning) letter and site map, and take it to Environmental Health on the first floor for a well and septic permit, or to Public Works for a water and sewer receipt. The county will not accept building plans without one of these.',
      'Submit the residential permit packet with your plans. The county’s packet covers new homes, renovations, additions and structural changes.',
      'Inspections follow the build: footings, foundation, framing, rough-ins, insulation and final, ending with a certificate of occupancy.',
    ],
    lake='Lake Norman lots in Lincoln County fall under the state’s 50-ft Catawba buffer. The county also enforces a 50-ft setback from the 760-ft full pond line on lots created after June 30, 2001, and watershed rules can cap how much of the lot can be covered by roofs, drives and patios.',
    reno='Additions, structural changes and most renovations need a permit through Planning & Inspections using the same residential packet. If the home is on septic and you are adding a bedroom, Environmental Health has to approve the system first.',
    county_sources=['Lincoln County Planning & Inspections (lincolncountync.gov) and residential permit packet',
                    'City of Lincolnton Planning & Zoning', 'Lincoln County Environmental Health', 'Lincoln County Public Works'],
 ),
 'catawba': dict(
    name='Catawba', cover='cover-catawba.jpg',
    cap='Cover: a Next Horizon Homes custom home in Sherrills Ford.',
    towns='Sherrills Ford · Terrell · Hickory · Lake Hickory · Maiden · Newton · Conover',
    stat4=('25 ft', 'Catawba County lake buffer, on top of the state rule'),
    intro='Catawba County runs from the west shore of Lake Norman in Sherrills Ford and Terrell to Lake Hickory. The county permit center handles building permits for the unincorporated county and for most of the towns in it, so one office covers much of the county.',
    offices=[
      ('Catawba County Permit Center', 'Building permits and inspections for the unincorporated county and eight municipalities, with online ePermits. 25 Government Dr., Newton. (828) 465-8399.'),
      ('Catawba County Planning', 'Zoning approval, setbacks and the county’s lake overlay rules. (828) 465-8380.'),
      ('Catawba County Environmental Health', 'Well and septic permits. (828) 465-8270.'),
      ('Your town’s planning office', 'Zoning inside city limits, such as Hickory, Newton, Conover or Maiden.'),
      ('Duke Energy Lake Services', 'Any dock, pier, seawall, riprap or excavation on Lake Norman or Lake Hickory.'),
    ],
    custom=[
      'Confirm zoning, setbacks and any lake overlay rules with County Planning (or your town if inside city limits).',
      'Get a septic and well permit from Environmental Health, or confirm water and sewer. Along NC 150 and Sherrills Ford Road, public water and sewer may be available.',
      'Apply for the building permit at the Permit Center or through ePermits with your plans.',
      'Inspections follow the build, ending with a certificate of occupancy.',
    ],
    lake='Lake lots on Lake Norman and Lake Hickory fall under the state’s 50-ft Catawba buffer. Catawba County adds its own 25-ft buffer near the lakes, so check both before placing the house, the patio or the walk to the dock.',
    reno='The county’s procedure says additions and remodels need zoning approval before the building permit. If the house is on septic and you add a bedroom, the Health Department has to approve it too.',
    county_sources=['Catawba County Permit Center and permit procedure', 'Catawba County Planning', 'Catawba County Environmental Health'],
 ),
 'iredell': dict(
    name='Iredell', cover='cover-iredell.jpg',
    cap='Cover: a Next Horizon Homes renovation in Mooresville.',
    towns='Mooresville · Troutman · Statesville · Lake Norman’s east shore',
    stat4=('2023', 'Year Mooresville began issuing its own building permits'),
    intro='Iredell County covers the east shore of Lake Norman. Who issues your permit depends on where the lot is: Mooresville has run its own permit office since 2023, while the county handles the unincorporated areas.',
    offices=[
      ('Iredell County Building Standards', 'Building permits and inspections for the unincorporated county. 349 N. Center St., Statesville.'),
      ('Town of Mooresville Building Permitting & Inspections', 'Building permits inside Mooresville. One Mooresville Center.'),
      ('Iredell County Environmental Health and erosion control', 'Well and septic permits and erosion control, including for lots inside Mooresville.'),
      ('City of Statesville Planning', 'A zoning clearance comes first for lots inside Statesville.'),
      ('Duke Energy Lake Services', 'Any dock, pier, seawall, riprap or excavation along the Lake Norman shoreline.'),
    ],
    custom=[
      'Find out who has jurisdiction: Mooresville, Statesville, Troutman or the county. Town limits and school district lines do not always match, so check the parcel.',
      'Confirm zoning and setbacks, and get the zoning clearance first if the lot is in Statesville.',
      'Get well and septic permits from the county, or confirm water and sewer service.',
      'Apply for the building permit with the right office, then follow the inspections through to a certificate of occupancy.',
    ],
    lake='Lake Norman lots in Iredell fall under the state’s 50-ft Catawba buffer, and the county still handles erosion control for land disturbance near the water.',
    reno='Renovations, additions and structural changes need a permit from the office that has jurisdiction. Adding a bedroom on septic needs the county’s approval of the system first.',
    county_sources=['Iredell County Building Standards (via City of Statesville)', 'Town of Mooresville Building Permitting & Inspections (mooresvillenc.gov)'],
 ),
 'mecklenburg': dict(
    name='Mecklenburg', cover='cover-mecklenburg.jpg',
    cap='Cover: a Next Horizon Homes renovation in Stanley.',
    towns='Cornelius · Davidson · Huntersville · Lake Norman’s south shore',
    stat4=('4', 'Separate trade permits: building, electrical, mechanical, plumbing'),
    intro='Mecklenburg County covers the south end of Lake Norman in Cornelius, Davidson and Huntersville. The county’s Code Enforcement office issues permits and inspects for these towns, but each town reviews zoning first.',
    offices=[
      ('Mecklenburg County Code Enforcement', 'Permits, plan review and inspections for Cornelius, Davidson and Huntersville (code.mecknc.gov). Residential help line 980-314-CODE.'),
      ('Your town’s planning and zoning', 'Zoning review in Cornelius, Davidson or Huntersville. In Cornelius, the town’s zoning review is built into the county’s online submission.'),
      ('Mecklenburg Groundwater & Wastewater Services', 'Well and septic permits where public water and sewer are not available.'),
      ('Duke Energy Lake Services', 'Any dock, pier, seawall, riprap or excavation along the Lake Norman shoreline.'),
    ],
    custom=[
      'Check town zoning and setbacks first.',
      'Submit plans online through the county. New homes and additions need plan review.',
      'Building, electrical, mechanical and plumbing are separate permits.',
      'Confirm septic and well with Groundwater & Wastewater Services if the lot is not on public utilities.',
      'Inspections follow the build, ending with a certificate of occupancy.',
    ],
    lake='Lake Norman lots fall under the state’s 50-ft Catawba buffer. Cornelius, Davidson and Huntersville also have watershed buffers that can be wider than 50 ft, depending on the area and how densely it is built.',
    reno='Renovations and additions follow the same county process, with town zoning review first. Additions and new square footage need plan review.',
    county_sources=['Mecklenburg County Code Enforcement (code.mecknc.gov) and residential permit guidance', 'Town of Cornelius permits', 'Mecklenburg County Groundwater & Wastewater Services'],
 ),
 'lake-hickory': dict(
    name='Lake Hickory', area='Lake Hickory', h1='Building or Renovating on Lake Hickory, NC', who='Around Lake Hickory', where='around Lake Hickory, NC',
    cover='cover-lake-hickory.jpg',
    cap='Cover: a Next Horizon Homes custom home in Sherrills Ford.',
    towns='Alexander · Burke · Caldwell · Catawba counties · City of Hickory · Granite Falls · Long View',
    stat4=('4', 'Counties with Lake Hickory shoreline'),
    intro='Lake Hickory has shoreline in four counties: Alexander and Caldwell on the north side, Burke and Catawba on the south. A lot on the lake answers to its county, or to a city or town if it is inside one, plus the state buffer and Duke Energy. Start by finding which county and which jurisdiction your parcel is in; a mailing address won’t tell you.',
    offices=[
      ('Catawba County Permit Center', 'South shore in unincorporated Catawba County. 25 Government Dr., Newton. (828) 465-8399.'),
      ('Alexander County Planning & Development', 'North shore in Alexander County. Zoning permit first, then Environmental Health and building permits. 151 W. Main Ave., Taylorsville. (828) 632-1000.'),
      ('Caldwell County Building Inspections', 'North shore in Caldwell County, including the Granite Falls area. 2345 Morganton Blvd. SW, Lenoir. (828) 426-8585.'),
      ('Burke County Building Inspections', 'The Burke County shoreline on the south side.'),
      ('City of Hickory and the lakeside towns', 'Zoning, and often water and sewer, inside city or town limits and their extraterritorial areas.'),
      ('Duke Energy Lake Services', 'Any dock, pier, boat lift, seawall, riprap or excavation along the Lake Hickory shoreline.'),
    ],
    custom=[
      'Find the parcel on the county map: which county, and whether it is inside a city, a town or its extraterritorial area.',
      'Get the zoning, setbacks and any lake or watershed rules from that office. Because Lake Hickory is a water-supply lake, local watershed rules can limit roofs, drives and patios.',
      'Confirm water and sewer, or get a septic and well permit from the county’s Environmental Health office.',
      'Apply for the building permit with the office that has jurisdiction, then follow the inspections through to a certificate of occupancy.',
    ],
    lake='Lake Hickory is one of the Catawba River’s mainstem lakes, so the state’s 50-ft buffer applies along its shoreline. The state also classifies the lake as a water-supply water below its 935-ft level, which is why counties and towns around it apply watershed rules on top of zoning.',
    reno='Renovations, additions and structural changes need a permit from the office that has jurisdiction over the parcel. If the house is on septic and you add a bedroom, the county’s Environmental Health office has to approve the system first.',
    county_sources=['NCpedia gazetteer: Lake Hickory', 'NC DEQ Catawba River Basin classifications (Lake Hickory below elevation 935)', 'Alexander County Planning & Development (alexandercountync.gov)', 'Caldwell County Building Inspections (caldwellcountync.org)', 'Catawba County Permit Center', 'Burke County Building Inspections (burkenc.org)'],
 ),
}


def page(body, short, n_class=''):
    return f'''<section class="page" style="counter-increment:pg">
  <div class="rh"><b>Next Horizon Homes · {short}</b><span>NC General Contractor · License # 82063</span></div>
  <div class="body"{n_class}>
{body}
  </div>
  {FOOT.format(pn='<span class="pn"></span>')}
</section>'''


def build(key, c):
    n = c['name']
    area = c.get('area', f'{n} County')
    short = f'{area} Building Guide'
    cover = f'''<section class="page" style="counter-increment:pg">
  <div class="band"><img src="logo-oval-400.png" alt="Next Horizon Homes"><div><b>Next Horizon Homes</b>NC General Contractor<br>License # 82063</div></div>
  <img class="hero-img" src="{c['cover']}" alt="">
  <div class="body cover" style="gap:12px">
    <div class="eyebrow">Lake Norman to Lake Hickory Building Guide</div>
    <h1>{c.get('h1', f'Building or Renovating in {n} County, NC')}</h1>
    <p class="subtitle">{c['towns']}</p>
    <dl class="meta">
      <dt>Prepared by:</dt><dd>Matt Phillips, Next Horizon Homes</dd>
      <dt>Updated:</dt><dd>December 2026</dd>
      <dt>Covers:</dt><dd>Custom homes, additions and renovations</dd>
      <dt>Document status:</dt><dd>General guide. Rules and offices change; confirm the requirements for your parcel with the offices listed inside.</dd>
    </dl>
    <div class="stats">
      <div class="stat"><div class="v">50 ft</div><div class="l">State Catawba River buffer from full pond</div></div>
      <div class="stat"><div class="v">Duke Energy</div><div class="l">Permits for docks and shoreline work</div></div>
      <div class="stat"><div class="v">&#36;40,000</div><div class="l">Projects that need a licensed NC general contractor</div></div>
      <div class="stat"><div class="v">{c['stat4'][0]}</div><div class="l">{c['stat4'][1]}</div></div>
    </div>
    <p class="sources">{c['cap']} Sources are listed on the last page.</p>
  </div>
  {FOOT.format(pn='<span></span>')}
</section>'''

    rows = '\n'.join(f'<tr><td>{a}</td><td>{b}</td></tr>' for a, b in c['offices'])
    p2 = f'''    <h2>1. Who Does What {c.get('who', 'in ' + area)}</h2>
    <p>{c['intro']}</p>
    <table class="tbl"><thead><tr><th>Office</th><th>What they handle</th></tr></thead><tbody>
{rows}
    </tbody></table>
    <div class="callout"><p><b class="lead">Before you buy:</b> a lot can look perfect and still be limited by its buffer, its septic soils or its zoning. Ask these offices, or ask us to, before you close.</p></div>
    <h2>2. Building a Custom Home</h2>
    <ol class="steps">{''.join(f'<li>{s}</li>' for s in c['custom'])}</ol>'''

    p3 = f'''    <h2>3. Lake and View Lots</h2>
    <p>{c['lake']}</p>
    <div class="cols">
      <div><h4>State buffer (Catawba River rule)</h4><ul>
        <li>Applies to the mainstem Catawba lakes, including Lake Norman and Lake Hickory.</li>
        <li>50 ft from the full pond line: Zone 1, the first 30 ft, stays largely undisturbed; Zone 2, the next 20 ft, allows limited uses.</li>
        <li>On Lake Norman, full pond is the 760-ft elevation line.</li>
      </ul></div>
      <div><h4>Duke Energy Lake Services</h4><ul>
        <li>Docks, piers, boat lifts, seawalls, riprap and excavation on project land need a Duke Energy permit.</li>
        <li>Their Shoreline Management Plan sets what can be built where.</li>
        <li>Plan for this early: it runs on its own timeline, separate from the building permit.</li>
      </ul></div>
    </div>
    <h2>4. Renovations and Additions</h2>
    <p>{c['reno']}</p>
    <ul>
      <li><b>Septic:</b> adding a bedroom usually means the septic system has to be checked against the new bedroom count. A new or expanded system needs an Improvement Permit and a Construction Authorization from Environmental Health.</li>
      <li><b>Homes built before 1978:</b> work that disturbs painted surfaces must follow the EPA lead-safe rule, done by a certified firm.</li>
      <li><b>Structural changes:</b> removing walls, adding a level or opening up a roofline need engineering and a permit.</li>
      <li><b>Contractor license:</b> in North Carolina, projects of &#36;40,000 or more need a licensed general contractor. Homeowners building their own home have a limited exemption, and the permit office will ask for proof.</li>
    </ul>'''

    srcs = '; '.join(c['county_sources'] + STATE_SOURCES)
    p4 = f'''    <h2>5. Questions to Answer Early</h2>
    <div class="cols">
      <div><h4>Custom home</h4><ul>
        <li>Which office has jurisdiction over the lot, and how is it zoned?</li>
        <li>Is there public water and sewer, or will it need a well and septic? Where can the septic field go?</li>
        <li>Where do the buffer and setback lines fall, and how much of the lot can be built on?</li>
        <li>Are there HOA or architectural review rules?</li>
        <li>Will a dock or shoreline work need a Duke Energy permit?</li>
      </ul></div>
      <div><h4>Renovation or addition</h4><ul>
        <li>Will the project add bedrooms, and can the septic system handle them?</li>
        <li>Was the home built before 1978?</li>
        <li>Will any walls or rooflines change, needing an engineer?</li>
        <li>Does the addition stay outside the lake buffer and setbacks?</li>
        <li>Do you need to stay in the home during the work?</li>
      </ul></div>
    </div>
    <h2>6. How Next Horizon Homes Can Help</h2>
    <p>We have built and renovated homes around Lake Norman and Lake Hickory since 2003. Through our Design &amp; Discovery process, we look into the lot or the home, line up the design team and pricing, and walk you through the permits before you commit to construction. If you are looking at a property, we can tell you what it will take to build there.</p>
    <div class="contact"><b>Contact Matt Phillips</b> | (704) 966-0510 | NextHorizonHomes.com | 7680 Townsend Dr., Denver, NC 28037 | NC GC License #82063</div>
    <p class="sources"><b>Sources (reviewed December 2026):</b> {srcs}.</p>
    <p class="disclaimer">This guide is general information about permitting and building {c.get('where', 'in ' + area + ', NC')}. It is not legal, engineering or surveying advice, and it is not a substitute for confirming requirements with the offices listed. Rules, fees, contacts and office locations change; confirm what applies to your parcel before you buy, design or build.</p>'''

    pages = [cover, page(p2, short), page(p3, short), page(p4, short)]
    head = tpl.split('<body', 1)[0]
    head = re.sub(r'<title>.*?</title>', f'<title>{area} Building Guide</title>', head)
    head = re.sub(r'<style>.*?</style>', '<style>' + CSS + '</style>', head, flags=re.S)
    html = head + '<body style="counter-reset:pg">\n' + '\n'.join(pages) + '\n</body></html>\n'
    (HERE / f'guide-{key}.html').write_text(html)


for k, c in COUNTIES.items():
    build(k, c)
print('ok')
