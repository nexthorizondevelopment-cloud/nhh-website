"""Content for the two relocation guides (Lake Norman, Lake Hickory).
Copy approved by Matt Phillips, December 15, 2026 (Claude Doc "Relocation guide: copy for approval").
Facts checked December 15, 2026; sources at the bottom of each guide.
"""

PHONE = '(704) 966-0510'
CHECKED = 'December 15, 2026'
DRIVE_NOTE = ('Drive times are without traffic, from each town center to the terminal, calculated with OpenStreetMap '
              'routing on Dec 15, 2026; rush hour on I-77 and NC 16 adds more. School assignment always depends on the '
              'exact address, so confirm it with the district.')

TAX = {  # county: (rate, $1M, towns, source label, url)
    'Catawba': ('$0.3985', '$3,985', 'https://catawbacountync.gov/news/boc-adopts-fy2026-27-budget/', 'Catawba County'),
    'Caldwell': ('$0.4666', '$4,666', 'https://mcdowellnews.com/article_ea9d2b39-3bcb-5e50-bdd8-ebfc7355da25.html', 'McDowell News'),
    'Mecklenburg': ('$0.4927', '$4,927', 'https://www.wfae.org/charlotte-area/2026-06-03/mecklenburg-county-commissioners-pass-budget', 'WFAE'),
    'Lincoln': ('$0.4990', '$4,990', 'https://lincolncountync.gov/81/Tax-Rates', 'Lincoln County'),
    'Iredell': ('$0.5000', '$5,000', 'https://mooresvilletribune.com/news/community/article_84da7d5f-bee0-5187-8e7c-847833e8e018.html', 'Mooresville Tribune'),
    'Gaston': ('$0.5990', '$5,990', 'https://www.wccbcharlotte.com/?p=4691434', 'WCCB'),
    'Alexander': ('$0.6000', '$6,000', 'https://alexandercountync.gov/commissioners-adopt-2026-2027-budget/', 'Alexander County'),
}

TAX_INTRO = ('County property tax rates for fiscal year 2026-27 range from about 40 to 60 cents per $100 of assessed value. '
             'A home inside a town\'s limits also pays that town\'s rate on top.')
TAX_TOWN = 'Example of a town rate on top: the City of Lincolnton adds $0.50, for a combined $0.999 per $100 inside city limits.'
INCOME = ('<b>State income tax.</b> North Carolina has a flat individual income tax: 3.99% for 2026. A law signed in July 2026 '
          'lowers it to 3.49% for 2027 through 2029, with further cuts after that.')
SALES = '<b>Sales tax.</b> Mecklenburg County added a 1% local sales tax for transit on July 1, 2026.'
TAX_NOTE = ('These are 2026-27 rates. Values are reassessed on each county\'s schedule, so check a parcel\'s actual bill with the '
            'county tax office. We recheck these rates each July.')

ROADS = [
    'I-77 runs along the east side of Lake Norman into Charlotte. NC 16 and NC 73 serve the west side through Denver, and NC 150 crosses the lake between Mooresville and Sherrills Ford. From Lake Hickory, I-40 and US 321 connect to I-77 and I-85.',
    'Charlotte brings professional football, basketball and soccer (the Panthers, the Hornets and Charlotte FC), Uptown dining and arts, and major employers, while the lake towns keep a quieter pace.',
]

LAND_INTRO = 'The right lot depends less on the view than on the rules that come with it. Check these before you make an offer.'
LAND = [
    ('Who issues the permit.', 'It can be a county, a town, or both. In Mooresville, the town has issued permits inside its limits and planning area since September 2023, and Iredell County handles the rest. In Hickory, the city\'s zoning and grading permit comes before Catawba County\'s building permit.'),
    ('Lake setbacks and buffers.', 'Each county sets its own. Lincoln County requires a 50-foot setback from the 760-foot full-pond line for lots created after June 30, 2001. Catawba County applies a 25-foot buffer for land disturbance near the lake.'),
    ('Docks and the shoreline.', 'Duke Energy manages the shoreline of both lakes, and new piers, docks and shoreline work need its approval.'),
    ('Water, sewer or septic.', 'Where there\'s no public sewer, the septic system decides how many bedrooms a lot can carry. On rural land, we plan the septic field, the well and the driveway before the floor plan.'),
    ('Watershed, historic and HOA rules.', 'Huntersville\'s watershed overlays limit how much of a lot can be covered. Davidson, Hickory, Lincolnton and Statesville have local historic districts with design review. Many lake neighborhoods have architectural review boards.'),
]
LAND_MORE = 'Our free county building guides cover permits, septic and lake rules for each county, and each town page goes deeper.'
OUT_OF_STATE = ('<b>Building from out of state.</b> We walk the lot or the house for you, then meet by video call. In Design &amp; Discovery, '
                'our preconstruction phase, we visit you or meet by video call, write a scope of work and a budget range, work out which '
                'services the project needs, and then give you an estimate. You make the big decisions before you move.')

COMMON_SOURCES = [
    ('NCDOR: 2026 income tax estimator', 'https://ncdor.gov/taxes-forms/individual-income-tax/estimated-income-tax/2026-individual-income-tax-estimator-worksheet'),
    ('EY Tax News: S.B. 257 rate schedule', 'https://taxnews.ey.com/news/2026-1630-north-carolina-law-progressively-lowers-personal-income-tax-rate-over-several-years'),
    ('NCDOR: county and municipal tax rates', 'https://www.ncdor.gov/taxes-forms/property-tax/property-tax-rates/county-and-municipal-property-tax-rates-and-year-most-recent-reappraisal'),
    ('Duke Energy: permits for shoreline activities', 'https://www.duke-energy.com/community/lakes/services/permits-shoreline-activities'),
    ('Drive times: OpenStreetMap routing (OSRM), town centers to the CLT terminal, without traffic', ''),
]

GUIDES = {
 'lake-norman': dict(
    name='Lake Norman', title='Living and Building on Lake Norman', h1='Moving to Lake Norman',
    seo_title='Moving to Lake Norman, NC: Relocation Guide | Next Horizon Homes',
    seo_desc='A local builder\'s guide to moving to Lake Norman: towns, schools, hospitals, taxes, drive times to Charlotte and what to check before you buy land. Free PDF.',
    keyword='moving to Lake Norman',
    subtitle='Denver · Mooresville · Cornelius · Huntersville · Davidson · Sherrills Ford · Troutman and nearby towns',
    hero='home/hero-video-poster.webp', hero_alt='Lake Norman from the air, from Next Horizon Homes drone footage',
    pdf_cover='hero-video-poster.jpg', pdf_cap='Cover: Lake Norman from the air, from our drone footage.',
    stats=[('32,000+', 'Acres of water'), ('520 mi', 'Of shoreline'), ('4', 'Counties on the shoreline'), ('32–64 min', 'To Charlotte airport, no traffic')],
    intro=['Lake Norman is North Carolina\'s largest man-made lake: more than 32,000 acres of water and 520 miles of shoreline, about 20 minutes north of Charlotte. Its shoreline touches four counties, Mecklenburg, Iredell, Lincoln and Catawba, and that matters more than most buyers expect. The county decides your tax rate, your school district and who issues your building permit.'],
    glance=[
      ('Huntersville', 'Mecklenburg', 'Charlotte-Mecklenburg Schools', 'Novant Health Huntersville Medical Center', '21 mi, about 32 min'),
      ('Cornelius', 'Mecklenburg', 'Charlotte-Mecklenburg Schools', 'Atrium Health Lake Norman', '26 mi, about 40 min'),
      ('Davidson', 'Mecklenburg', 'Charlotte-Mecklenburg Schools', 'Atrium Health Lake Norman (Cornelius)', '28 mi, about 42 min'),
      ('Denver', 'Lincoln', 'Lincoln County Schools', 'Atrium Health Lincoln (Lincolnton)', '29 mi, about 42 min'),
      ('Mooresville', 'Iredell', 'Mooresville Graded or Iredell-Statesville, by address', 'Duke Health Lake Norman Hospital', '33 mi, about 50 min'),
      ('Sherrills Ford', 'Catawba', 'Catawba County Schools', 'Duke Health Lake Norman Hospital (Mooresville)', '37 mi, about 55 min'),
      ('Troutman', 'Iredell', 'Iredell-Statesville Schools', 'Iredell Memorial Hospital (Statesville)', '41 mi, about 57 min'),
      ('Iron Station', 'Lincoln', 'Lincoln County Schools', 'Atrium Health Lincoln (Lincolnton)', '28 mi, about 46 min'),
      ('Stanley', 'Gaston', 'Gaston County Schools', 'CaroMont Regional Medical Center–Belmont', '20 mi, about 34 min'),
      ('Lincolnton', 'Lincoln', 'Lincoln County Schools', 'Atrium Health Lincoln', '37 mi, about 53 min'),
      ('Statesville', 'Iredell', 'Iredell-Statesville Schools', 'Iredell Memorial Hospital', '47 mi, about 64 min'),
    ],
    towns=[
      ('Denver', '/denver-nc/', 'Our office is here, on the west shore of Lake Norman. Choices run from lake lots and HOA neighborhoods to a few acres off NC 16 or NC 73. Rock Springs Nature Preserve has trails and a playground, and Rock Springs Camp Meeting Ground is on the National Register. Lincoln County Schools serves Denver, including East Lincoln High School, and Lincoln Charter has a Denver campus.'),
      ('Mooresville', '/mooresville-nc/', 'On the east side of the lake, with a downtown around Main Street and Liberty Park, and 163-acre Mazeppa Park for biking. A Mooresville address can be inside the town or in unincorporated Iredell County, which changes who issues permits, who supplies water and sewer, and which school district serves the house. Duke Health took over the hospital in April 2025 and renamed it Duke Health Lake Norman Hospital.'),
      ('Cornelius', '/cornelius-nc/', 'A lake town in north Mecklenburg with established neighborhoods and older lake homes, many ready for a renovation or a rebuild. Atrium Health Lake Norman opened here on July 1, 2025.'),
      ('Davidson', '/davidsonnc/', 'Grew up around Davidson College, with older homes in walking distance of Main Street. Part of town is a local historic district, where exterior changes need design review.'),
      ('Huntersville', '/huntersville-nc/', 'Runs from the south end of Lake Norman to Mountain Island Lake. Both lakes supply drinking water, so much of the town is under watershed rules that limit how much of a lot can be covered. Novant Health Huntersville Medical Center has served north Mecklenburg since 2004.'),
      ('Sherrills Ford', '/sherrills-ford-nc/', 'The Catawba County side of the lake, home to two of our custom lake homes, Water Edge and Whitewash Trail. Lots are often larger, and septic capacity and lake buffers decide how much house a lot can carry. Mountain Creek Park covers 606 acres. Catawba County Schools: Sherrills Ford Elementary, Mill Creek Middle and Bandys High.'),
      ('Troutman', '/troutman-nc/', 'The quiet north end of the lake, next to Lake Norman State Park, with larger lots and more room. Our LKN State Park Estate custom home is under construction here.'),
      ('Iron Station', '/iron-station-nc/', 'For land: a few acres off NC 27 or NC 73, room for a shop and distance from neighbors. We built our NC-27 home here. On rural land, the septic field, the well and the driveway are planned before the floor plan.'),
      ('Lincolnton', '/lincolnton-nc/', 'The Lincoln County seat, founded in 1785, with older homes near the courthouse square and newer homes on county land. Atrium Health Lincoln, a 101-bed hospital, is the only acute-care hospital in the county.'),
      ('Statesville', '/statesville-nc/', 'Some of the oldest neighborhoods in the region, many protected as local historic districts. Iredell Memorial Hospital is the largest nonprofit hospital in Iredell County.'),
      ('Stanley', '', 'In Gaston County, and the closest of these towns to the airport, at about 34 minutes. Gaston County Schools serves Stanley. The nearest hospital is CaroMont Regional Medical Center–Belmont, a 54-bed hospital that opened in January 2025.'),
    ],
    tax=[('Catawba', 'Sherrills Ford'), ('Mecklenburg', 'Cornelius, Davidson, Huntersville'), ('Lincoln', 'Denver, Iron Station, Lincolnton'), ('Iredell', 'Mooresville, Troutman, Statesville'), ('Gaston', 'Stanley')],
    sales=True,
    charlotte='Charlotte Douglas International Airport is about 30 to 65 minutes from the Lake Norman towns in this guide, without traffic. That is close enough for frequent fliers and for family visits.',
    photos=[('projects/water-edge-lake-room.webp', 'The lake room at Water Edge, a Next Horizon Homes custom home in Sherrills Ford'),
            ('projects/whitewash-kitchen.webp', 'The kitchen at Whitewash Trail, a Next Horizon Homes custom lake home in Sherrills Ford')],
    sources=[
      ('Visit Lake Norman: About Lake Norman (acreage, shoreline)', 'https://www.visitlakenorman.org/about/'),
      ('Duke Health: acquisition of Lake Norman Regional Medical Center', 'https://corporate.dukehealth.org/news/duke-health-completes-acquisition-lake-norman-regional-medical-center'),
      ('Atrium Health Lake Norman', 'https://atriumhealth.org/locations/atrium-health-lake-norman'),
      ('Becker\'s: Atrium Health Lake Norman opening July 1', 'https://www.beckershospitalreview.com/capital/atrium-to-open-new-hospital-july-1/'),
      ('Novant Health Huntersville Medical Center: about', 'https://www.novanthealth.org/Huntersville-Medical-Center/About-us.aspx'),
      ('Atrium Health Lincoln: medical services', 'https://atriumhealth.org/locations/detail/atrium-health-lincoln/medical-services'),
      ('Iredell Health System', 'https://www.statesvillenc.net/connections/43474-iredell-health-system/'),
      ('CaroMont Health: CaroMont Regional Medical Center–Belmont now open', 'https://caromonthealth.org/news/caromont-regional-medical-center-belmont-now-open/'),
      ('McMillan Pazdan Smith: CaroMont Belmont opens (54 beds)', 'https://www.mcmillanpazdansmith.com/caromont-regional-medical-center-belmont-opens-designed-by-mcmillan-pazdan-smith/'),
    ],
 ),
 'lake-hickory': dict(
    name='Lake Hickory', title='Living and Building on Lake Hickory', h1='Moving to Lake Hickory',
    seo_title='Moving to Hickory NC and Lake Hickory: Relocation Guide | Next Horizon Homes',
    seo_desc='A local builder\'s guide to moving to Lake Hickory and Hickory, NC: schools, hospitals, taxes, drive times and what to check before you buy a lake lot. Free PDF.',
    keyword='moving to Hickory NC',
    subtitle='Hickory · Granite Falls · the Lake Hickory shoreline',
    hero=None, hero_alt='', pdf_cover=None, pdf_cap='',
    stats=[('4,223', 'Acres of water'), ('105 mi', 'Of shoreline'), ('4', 'Counties on the shoreline'), ('77–85 min', 'To Charlotte airport, no traffic')],
    intro=['Lake Hickory covers nearly 4,223 acres with 105 miles of shoreline, part of the Catawba River chain of lakes. It is smaller and quieter than Lake Norman, with the city of Hickory along its southern edge and the foothills in view. Its shoreline sits in more than one county, so a lake lot can answer to a county, a city or town, the state and Duke Energy all at once.'],
    glance=[
      ('Hickory', 'Catawba', 'Hickory Public Schools or Catawba County Schools, by address', 'Frye Regional Medical Center; Catawba Valley Medical Center', '57 mi, about 77 min'),
      ('Granite Falls', 'Caldwell', 'Caldwell County Schools', 'Frye Regional and Catawba Valley (Hickory)', '63 mi, about 85 min'),
    ],
    towns=[
      ('Hickory', '/hickory-nc/', 'The city along the lake\'s southern edge, with older neighborhoods near downtown and newer ones on its edges. Some older streets are local historic districts. Anywhere in the city, a new home needs the city\'s zoning and grading permit before Catawba County issues the building permit. The SALT Block downtown brings together the Hickory Museum of Art, the Catawba Science Center and the Western Piedmont Symphony. Hickory has two full hospitals: Frye Regional Medical Center, a 355-bed hospital serving the area since 1911, and Catawba Valley Medical Center, a 258-bed not-for-profit hospital.'),
      ('Granite Falls', '', 'On the Caldwell County side of the lake, where our Lake Pointe Estate, a five-bedroom ranch-style custom home, is under construction.'),
      ('The shoreline', '/lake-hickory/', 'Lake Hickory isn\'t a town, and lots on it can sit in different counties and in or out of city limits. Before you buy a lake lot, the first job is to sort out who governs the property and the shoreline. Our Lake Hickory page walks through how we do that.'),
    ],
    tax=[('Catawba', 'Hickory'), ('Caldwell', 'Granite Falls'), ('Alexander', 'North shore of Lake Hickory')],
    sales=False,
    charlotte='Charlotte Douglas International Airport is about 75 to 85 minutes from Lake Hickory without traffic. That is close enough for family visits and regular trips.',
    photos=[('projects/whitewash-fireplace.webp', 'The fireplace wall at Whitewash Trail, a Next Horizon Homes custom home on Lake Norman')],
    sources=[
      ('City of Hickory: Lake Hickory (acreage, shoreline)', 'https://hickorync.gov/lake-hickory'),
      ('Lifepoint Health: Frye Regional Medical Center', 'https://www.lifepointhealth.net/news/2026/02/26/frye-regional-medical-center-names-lindy-white-chief-executive-officer'),
      ('PracticeLink: Frye Regional (beds, SALT Block)', 'https://jobs.practicelink.com/facility/frye-regional-medical-center/lifepoint-health'),
      ('Catawba Valley Health: medical center services', 'https://WWW.CATAWBAVALLEYHEALTH.ORG/Medical-Center/Services.aspx'),
    ],
 ),
}
