"""Custom Homes, Build on Your Lot and Renovations patterns, with the current site's copy."""
import os, sys
sys.path.insert(0, os.path.dirname(__file__))
from blocks import *

OUT = os.path.join(os.path.dirname(__file__), '../../wordpress/themes/nhh-theme/patterns')

STEP_TITLES = ['1. Share Your Vision With Us', '2. Design & Discovery Phase', '3. Sign Construction Agreement',
               '4. We Secure Permits & Approvals', '5. Build', '6. Certificate of Occupancy', '7. Celebrate Beginnings']
RATES = [('First year rate', '4.49%'), ('Second year rate', '5.49%'), ('Years 3–30', '6.49%')]

# ---------------------------------------------------------------- Custom Homes
CUSTOM_FAQ = [
    ('Can you build on land I already own?', 'Yes. We walk the lot with you first and look at the grade, drainage, setbacks and utilities, so the design starts from what your land can support.'),
    ('Can you work from plans I already have?', 'Yes. If you already have plans or a design you love, we adapt it to fit your lot, your goals and your budget.'),
    ('What if I love my location but need a new home?', 'A knockdown and rebuild may be the right answer. We plan the demolition, look at the site, and build new in the place you already love.'),
    ('Do you build more than the main house?', 'Yes. We also build workshops, toy barns, garages, studios, golf simulator spaces and other buildings for your property.'),
    ('Can you help with lot selection and where the house sits?', 'Yes. We look at grading, views, sunlight, drainage and layout so the home fits both the property and the way you want to live.'),
    ('How long does a custom home take?', 'Most of our custom homes are finished in about eight months from the first consultation, compared to the 10 to 12 months many builders take.'),
]

custom = pattern('Custom Homes page', 'nhh/custom-homes', 'The Custom Homes service page (0.6.2): photo header, our approach, Water Edge, details, process and FAQs.', [
    cover_hero('services/custom-homes.webp', 'The Water Edge custom home on Lake Norman in Sherrills Ford',
               'Custom Homes', 'Custom homes designed around your land and the way you live',
               'We design and build custom homes from Lake Norman to Lake Hickory, on land you own or land we help you evaluate.',
               [('Tell us about your project', '#inquiry'), ('See our custom homes', '/projects/?kind=custom-home')], focal=(0.62, 0.5)),
    split('We start with your land', [
        'Every custom home we build starts with a walk of the lot. We look at the grade, the drainage, the soil, the setbacks and the utilities, and we note where the light and the views are. That tells us where the house should sit and what it can be before anyone spends money on drawings.',
        'From there, you can bring plans you already have, start from <a href="/custom-home-plans/">one of our home plans</a>, or design from scratch. We handle permits and approvals, and most of our custom homes are finished in about eight months, compared to the 10 to 12 months many builders take.',
        'You work with one team the whole way. Our project team leads your build, Matt is involved in every project and oversees the construction, and you will always know where things stand.'],
        eyebrow_text='Our approach'),
    lifestyle_split('projects/water-edge-kitchen.webp', 'Sage green kitchen with a wood island at the Water Edge custom home',
                    'Water Edge, Sherrills Ford', [
                        'A custom home on Wateredge Drive, on a lot that falls toward Lake Norman. The main floor opens to the water, and a finished lower level adds living space below it.',
                        'Sage cabinets run to the ceiling around a wood island, and black stair railing and wood beams carry the eye through the open living space to the lake windows.'],
                    eyebrow_text='Featured custom home', btns=[('See the Water Edge project', '/projects/water-edge/')], warm=True, ratio='3/2'),
    detail_grid('Where the care shows', 'A few of the details from our custom homes.', [
        ('projects/water-edge-lake-room.webp', 'Corner of a room with windows on two walls facing the lake at Water Edge', 'Windows on two walls put the lake in view from the corner of the room at Water Edge.'),
        ('projects/whitewash-kitchen.webp', 'White kitchen with a navy island at Whitewash Trail', 'A navy island set against white cabinets at Whitewash Trail.'),
        ('projects/water-edge-bath.webp', 'Primary bath with a freestanding tub at Water Edge', 'A freestanding tub under the window, beside a wood-lined shower, at Water Edge.'),
        ('projects/whitewash-fireplace.webp', 'Family room with a navy fireplace wall at Whitewash Trail', 'A navy fireplace wall framed by built-in shelves at Whitewash Trail.'),
    ], eyebrow_text='Craftsmanship'),
    items('What we build', '', [
        ('New custom homes', 'Ground-up homes designed around your land. <a href="/custom-home-plans/">Browse home plans</a> or start from your own.'),
        ('Lot evaluation and site assessment', 'We walk your land before anything is drawn, so you know what it can support. <a href="/custom-homes/build-on-your-lot/">Build on your lot</a>.'),
        ('Knockdown and rebuild', 'Love the location but not the house? We plan the demolition and build new in the same spot.'),
        ('Accessory buildings', 'Workshops, toy barns, garages, studios and golf simulator spaces. <a href="/accessory-dwelling-units/">See ADUs</a>.')],
          eyebrow_text='Services', warm=True),
    numbered_steps('How we guide you', 'A custom home means hundreds of decisions. We take them in order, so you always know what comes next.', [
        ('Consultation', 'A complimentary conversation about your goals, your land, your budget and your timeline. If you already have a lot, we can look at it early.'),
        ('Planning', 'Design direction, budget, lot evaluation and selections, organized before construction begins so the big decisions are made on paper.'),
        ('Build', 'Our team builds with trusted craftsmanship and regular updates. Most custom homes are finished in about eight months.')],
        eyebrow_text='Our process'),
    p(f'<a href="{PDF_7_STEPS}">Read and print the 7 steps to your successful build</a>, our free guide to a no-surprises construction experience.', '{"className":"is-style-arrow-link","align":"center"}', 'is-style-arrow-link has-text-align-center'),
    projects('Custom homes we have built', '', 'custom-home', eyebrow_text='Projects'),
    faq('Custom home questions', CUSTOM_FAQ),
])

# ---------------------------------------------------------------- Build on Your Lot
boyl = pattern('Build on Your Lot page', 'nhh/build-on-your-lot', 'The Build on Your Lot page, with the current site copy.', [
    cover_hero('services/build-on-your-lot.webp', 'Custom lake home with board-and-batten siding built on the owner’s lot in Sherrills Ford',
               'Build on Your Lot', 'You own the land. We’ll build the home that belongs on it.',
               'Veteran-owned, based in Denver, NC, and building on lots from Lake Norman to Lake Hickory for over 22 years.',
               [('Tell us about your lot', '#inquiry'), ('Browse home plans', '/custom-home-plans/')]),
    split('Why people call us about their land', [
        'Some of our clients have lived here their whole lives. Others just bought land on the lake after spending twenty years in New Jersey or outside Chicago, and they’re still figuring out the move. Both call us for the same reason: they own a piece of land in the Lake Norman to Lake Hickory area and they want someone local, experienced, and straight with them to build on it.',
        'That’s what we do. We know the counties, the permitting offices, and the soil. You bring the land. We take it from there.'],
        eyebrow_text='Veteran-owned and local'),
    split('What is Build on Your Lot (BOYL)?', [
        'Build on Your Lot (BOYL) means you own the land and we build a fully custom home on it. No developer. No pre-selected floor plan with limited upgrades. No subdivision telling you where your driveway goes.',
        'Every decision gets made around your property: how the home sits on the lot, how it handles the grade, what the views look like from the main living spaces. We design around what you have, not around what’s easiest to build in bulk.',
        'We manage the whole thing — lot evaluation, design, permitting, construction, and final inspection — with the same team from start to finish.',
        '<a href="/custom-home-plans/">Browse our build on your lot homes and plans.</a>'], eyebrow_text='The basics'),
    items('Two kinds of people call us about their lot', 'Honestly, they have a lot in common.',
          [('Local families & longtime residents', 'Already own land somewhere in Lincoln, Iredell, Catawba, or Mecklenburg County — or inherited property that’s been in the family — and want to build on it instead of buying in a neighborhood someone else designed. A lot of our clients have lived around Lake Norman for years. They know exactly what they want and where they want it. They just need a builder who knows the area as well as they do.'),
           ('People relocating from out of state', 'Bought land here before or during their move, often coming from New Jersey, New York, Illinois, California, Ohio, Pennsylvania, or Massachusetts, and now need someone on the ground to manage the build while they’re still wrapping things up back home. The land came first. Now they need a builder they can actually trust to keep them in the loop and not disappear once the contract is signed.')],
          eyebrow_text='Is BOYL right for you?', warm=True,
          sub=None),
    items('What we build on your lot', 'If you have a plan in mind, we work from it. If you’re starting from scratch, we help you get there. Either way, the design fits your property and your life, not the other way around.',
          [('Custom home construction', 'Ground-up custom homes built on land you already own anywhere from Lake Norman to Lake Hickory.'),
           ('Knockdown and rebuild', 'You love the street, the schools, the neighbors — just not the house. We handle the demolition and build you something new on the same lot.'),
           ('Lot evaluation & site assessment', 'We walk your land before anything is drawn up — grading, drainage, soil, setbacks, and utility access — so you know upfront, not six months into the project.'),
           ('Accessory dwelling units (ADUs)', 'A place for parents, adult kids, a long-term rental, or a guest suite. Standalone or alongside the main home. <a href="/accessory-dwelling-units/">More about ADUs</a>.'),
           ('Accessory structures & specialty buildings', 'Workshops, toy barns, oversized garages, golf simulator rooms, studios. If you’re going to own the land, you might as well use all of it.')],
          eyebrow_text='What we offer'),
    steps('Your 7-step BOYL journey', 'Clear guidance from your first conversation to the day we hand you the keys.', [
        ('1. Share your vision', 'We start with a free consultation. Tell us about the land, what you’re thinking for the house, and what your timeline and budget look like. Still out of state? That’s fine — we do this by phone or video all the time.'),
        ('2. Design & discovery', 'We evaluate your lot, develop the design direction, work through your selections, and nail down the full project scope. This is the phase that eliminates surprises before construction begins.'),
        ('3. Sign construction agreement', 'Once we’ve got a plan you’re confident in, we formalize it with a construction agreement and a deposit of 15% of the contract price.'),
        ('4. We secure permits & approvals', 'We handle all permitting, zoning reviews, and regulatory approvals — requirements differ county to county around Lake Norman, and we know them.'),
        ('5. Build', 'We build your home, with consistent updates throughout — the same communication whether you’re five minutes away in Denver or still in your apartment in Hoboken.'),
        ('6. Certificate of occupancy', 'We complete all inspections, close out the punch list, and hand you a home that’s ready to move into.'),
        ('7. Celebrate', 'We host a housewarming at our expense. It’s how we’ve ended every project for 22 years.')], warm=True),
    split('Why build on your lot here?', [
        'Lake Norman is North Carolina’s largest man-made lake — 34 miles long with 520 miles of shoreline spread across Lincoln, Catawba, Iredell, and Mecklenburg counties. Towns like Denver, Mooresville, Cornelius, Davidson, Huntersville, Sherrills Ford, and Troutman give you waterfront living without the price tag of coastal New England or the Mid-Atlantic. Taxes are lower. Land goes further. And you’re 20 miles from Charlotte when you need to be.',
        'For people coming from the Northeast or Midwest, that math tends to land pretty hard. You can own a wooded acre on the west side of the lake and build the house you actually want, for what you’d pay for a townhouse in Bergen County. For locals, it’s simpler than that: this is home, the land is here, and they want to build on it.'],
        eyebrow_text='Why build here'),
    items('Local knowledge. Honest process. A home built on your land.', '',
          [('22 years in this region', 'We know the difference in permitting between Lincoln and Iredell counties, the soil on the west side of the lake versus Denver, and which trade partners actually show up.'),
           ('You deal with the owner', 'Founded by Matt Phillips, a veteran who still runs the company. When you call, you’re talking to the person accountable for your home.'),
           ('Built for out-of-state clients', 'A lot of the people we build for are managing the process from another state. You won’t be chasing us for updates.'),
           ('Real pricing, no change-order surprises', 'We don’t low-ball estimates to win the job. Pricing is laid out clearly, and when something changes, we tell you before it shows up on an invoice.')],
          eyebrow_text='Why choose us', warm=True),
    projects('Homes we’ve built', '', 'custom-home', eyebrow_text='Featured projects'),
    faq('Common questions about building on your own lot in Lake Norman', [
        ('What does BOYL mean?', 'BOYL stands for Build on Your Lot. You own the land, a builder constructs the home on it. The difference from buying in a subdivision is that every design decision gets made around your specific property instead of a developer’s standard template. At Next Horizon Homes, every BOYL project is a fully custom home.'),
        ('Can I build on my Lake Norman lot if I still live out of state?', 'Yes, and we do it regularly. Clients in New Jersey, New York, Ohio, California, Illinois, and elsewhere manage their builds with us remotely. We stay in contact throughout, and you won’t need to fly in for every decision.'),
        ('What does it cost to build a custom home on my lot near Lake Norman?', 'It depends on the size of the home, the finishes you choose, and what the site needs. Lot preparation (grading, utilities, permits) is priced separately from the home itself because it varies a lot by property. We walk through all of it in the design and discovery phase so you have a clear number before anything is committed.'),
        ('Do I have to already own land?', 'No. If you’re still looking, we can help you find and evaluate lots that fit what you’re after. We know the region well and can tell you pretty quickly whether a piece of land is going to work for what you have in mind.'),
        ('How long does a BOYL build take?', 'Construction typically takes 8 months or more, depending on the size of the house; larger and more intricate homes can take 12 months or more. Design, pricing and permits usually take one to three months before that. We give you a realistic timeline in the planning phase and update you if anything changes.'),
        ('What happens during a lot evaluation?', 'We walk the property with you and look at the topography, drainage, soil, utility connections, setbacks, and how a home could realistically sit on the lot. It’s not glamorous, but skipping it is how people end up with expensive surprises during construction. If you bought land remotely and haven’t had anyone walk it yet, this is a critical first step.'),
        ('What permits do I need to build in North Carolina?', 'Every jurisdiction requires building permits, and the details vary by county. In the Lake Norman to Lake Hickory region that means different processes for Lincoln, Catawba, Iredell, and Mecklenburg counties: zoning approvals, septic evaluations on rural lots, well permits where applicable, and inspections at multiple stages. We handle all of it.'),
        ('Is building on your own lot more expensive than buying in a subdivision?', 'Not automatically. Your land cost and site conditions are the biggest variables, and you get to decide where the money goes in ways you can’t with a production home. For people coming from markets like northern New Jersey or the Bay Area, the overall cost of building a custom home in the Lake Norman to Lake Hickory area is often a genuine shock — in a good way.'),
        ('How is building here different from building in New Jersey, New York, or California?', 'North Carolina’s permitting process moves faster and involves less bureaucracy than most of those markets. Property taxes in Lincoln, Catawba, and Iredell counties are considerably lower than comparable waterfront or suburban areas in the Northeast. Building costs per square foot are lower too. What you need is a builder who actually knows the local code, the county-by-county permitting differences, and the regional site conditions. That’s why working with someone who has been doing this in one place for 22 years matters.'),
        ('What’s the difference between a BOYL builder and a production builder?', 'A production builder puts up the same designs in their own communities, with a limited selection of upgrades. A BOYL builder works on your land with a home designed for it. We don’t develop communities or sell lots. We build on yours.')]),
])

# ---------------------------------------------------------------- Renovations
reno = pattern('Renovations page', 'nhh/renovations', 'The Major Renovations service page (0.6.2): photo header, our approach, Waterford, details, process and FAQs.', [
    cover_hero('services/renovations.webp', 'Two-story great room with arched windows after an interior renovation in Mooresville',
               'Major Renovations', 'Renovations for the house you already love',
               'Whole-home remodels, kitchens, bathrooms and additions, from Lake Norman to Lake Hickory.',
               [('Tell us about your project', '#inquiry'), ('See our renovations', '/projects/?kind=renovation')]),
    split('Start with the house you have', [
        'A lot of homes around the lake have good bones and the wrong layout. We take on whole-home remodels, kitchens, bathrooms and additions, including second-story additions and the framing changes that open a floor plan up.',
        'Our in-house designer and architect help you work out the layout, cabinetry, finishes and fixtures before construction starts, so the decisions get made on paper instead of in the middle of demolition.',
        'Most kitchen renovations take about 6 to 10 weeks. In many cases you can stay in the house while we work in planned phases.'],
        eyebrow_text='Our approach'),
    lifestyle_split('projects/waterford-open-kitchen.webp', 'Open kitchen and living area with a skylight in the Waterford renovation',
                    'Waterford, Stanley', [
                        'We renovated the kitchen and two bathrooms in this farmhouse on Waterford Drive. Interior framing changes opened the kitchen to the living area, and new skylights bring daylight into the middle of the house.',
                        'New finish flooring ties the rooms together, and the powder room got its own personality with botanical wallpaper and brass.'],
                    eyebrow_text='Featured renovation', btns=[('See the Waterford project', '/projects/waterford/')], warm=True, ratio='3/2'),
    detail_grid('Where the care shows', 'A few of the details from the Waterford renovation.', [
        ('projects/waterford-range.webp', 'Range wall with a brass-trimmed hood in the Waterford renovation', 'A brass-trimmed hood over the range, with stacked wall ovens beside it.'),
        ('projects/waterford-kitchen.webp', 'Kitchen with two islands and pendant lights in the Waterford renovation', 'Two islands and a row of pendants down the length of the kitchen.'),
        ('projects/waterford-powder.webp', 'Powder room with botanical wallpaper and a brass mirror', 'Botanical wallpaper, a brass mirror and a painted vanity in the powder room.'),
        ('projects/waterford-shower.webp', 'Walk-in shower with a patterned tile wall', 'A patterned tile wall in the walk-in shower.'),
    ], eyebrow_text='Craftsmanship'),
    items('What we renovate', '', [
        ('Whole-home remodeling', 'Better flow and updated finishes throughout, while keeping the character that made you buy the house.'),
        ('Kitchens', 'Layouts that work for how your family cooks and gathers, with cabinetry and finishes chosen alongside our designer.'),
        ('Bathrooms', 'Showers, tile, vanities and lighting, from a powder room to a full primary bath.'),
        ('Additions', 'Primary suites, in-law suites, sunrooms, finished basements, and second- and third-story additions.')],
          eyebrow_text='Services', warm=True),
    numbered_steps('How we guide you', 'Renovating a house you live in takes planning. We take the decisions in order, so you always know what comes next.', [
        ('Consultation', 'We learn about your goals, your house and what you want to change, and give you initial pricing guidance.'),
        ('Design and planning', 'We refine the layout, check feasibility, find ways to make the most of your budget, and prepare what is needed for permits.'),
        ('Build and completion', 'We manage the work with regular updates, quality checks and final inspections, and hand back a finished space.')],
        eyebrow_text='Our process'),
    projects('Renovations we have completed', '', 'renovation', eyebrow_text='Projects'),
    faq('Renovation questions', [
        ('Do you remodel older homes?', 'Yes. We remodel older homes from Lake Norman to Lake Hickory and help homeowners keep their character while updating for how they live now.'),
        ('Can you help me design the space too?', 'Yes. Our in-house designer and architect guide you through layout, cabinetry, finishes, fixtures and overall function. We can also design and plan second- and third-story additions.'),
        ('How long does a kitchen renovation take?', 'Most kitchen renovations take about 6 to 10 weeks, depending on the scope, materials and layout.'),
        ('Can I stay in my house during the remodel?', 'In many cases, yes. We work in planned phases to reduce disruption while work is underway.'),
        ('What types of additions add the most value?', 'Primary suites, in-law suites, sunrooms, finished basements, and second- and third-story additions add square footage and improve daily living.'),
        ('Should I renovate or rebuild?', 'It depends on the structure, the layout and your goals. During the consultation, we look at the condition of the home, what you want to change, your budget and long-term value, and help you decide.')]),
])

for name, body in [('custom-homes.php', custom), ('build-on-your-lot.php', boyl), ('renovations.php', reno)]:
    open(os.path.join(OUT, name), 'w').write(body)
    print(name, len(body))
