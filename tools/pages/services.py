"""Custom Homes, Build on Your Lot and Renovations patterns, with the current site's copy."""
import os, sys
sys.path.insert(0, os.path.dirname(__file__))
from blocks import *

OUT = os.path.join(os.path.dirname(__file__), '../../wordpress/themes/nhh-theme/patterns')

STEP_TITLES = ['1. Share Your Vision With Us', '2. Design & Discovery Phase', '3. Sign Construction Agreement',
               '4. We Secure Permits & Approvals', '5. Build', '6. Certificate of Occupancy', '7. Celebrate Beginnings']
RATES = [('First year rate', '4.49%'), ('Second year rate', '5.49%'), ('Years 3–30', '6.49%')]

# ---------------------------------------------------------------- Custom Homes
custom = pattern('Custom Homes page', 'nhh/custom-homes', 'The Custom Homes service page, with the current site copy.', [
    header('Build with confidence', 'Custom homes built around your life and property', [
        'At Next Horizon Homes, we believe building your dream home should feel clear, exciting, and personal. Our team works closely with you to create a home that fits the way you want to live, with thoughtful planning, quality craftsmanship, and a process designed to keep surprises to a minimum.',
        'Whether you already own land, are still searching for the right lot, or are considering replacing an aging home, we help you move forward with practical guidance and local insight from the very beginning.'],
        [('Start a conversation', '#inquiry'), ('View custom homes', '/projects/?kind=custom-home')], note='Led by Matt Phillips'),
    photo('services/custom-homes.webp', 'Custom lake home on Wateredge Drive in Sherrills Ford, built by Next Horizon Homes'),
    interior_gallery('Inside our custom homes', '', [
        ('projects/water-edge-kitchen.webp', 'Sage green kitchen with a wood island at Water Edge', 'Water Edge · Kitchen'),
        ('projects/whitewash-kitchen.webp', 'White kitchen with a navy island at Whitewash Trail', 'Whitewash Trail · Kitchen'),
        ('projects/water-edge-lake-room.webp', 'Room with windows on two walls facing the lake at Water Edge', 'Water Edge · Lake view'),
        ('projects/whitewash-fireplace.webp', 'Family room with a navy fireplace wall at Whitewash Trail', 'Whitewash Trail · Family room')],
        eyebrow_text='Our work', link=('See our custom homes', '/projects/?kind=custom-home')),
    items('Custom home services designed for the way you want to build',
          'From evaluating land to building from the ground up, rebuilding in the neighborhood you love, or adding a purpose built structure to your property, Next Horizon Homes offers a range of services to support your vision from start to finish.',
          [('New custom home construction', 'Ground-up custom homes designed around your land and the way you live. <a href="/custom-home-plans/">Browse home plans</a> or start from your own.'),
           ('Land evaluation & site assessment', 'We walk your land before anything is drawn up, so you know what it can support from the start. <a href="/custom-homes/build-on-your-lot/">Build on your lot</a>.'),
           ('Knockdown & rebuilds', 'Love your location but need a new home? We help you plan the demolition and build new in the place you already love.'),
           ('Accessory buildings', 'Workshops, toy barns, garages, studios, golf simulator spaces and other buildings. <a href="/accessory-dwelling-units/">See ADUs</a>.')],
          eyebrow_text='What we offer', warm=True),
    steps('Your 7-step expert guided journey', 'Clear guidance and support from your first meeting to our collaborative celebration.', [(t, '') for t in STEP_TITLES]),
    split('Why build a custom home between Lake Norman and Lake Hickory?', [
        'Lake Norman offers a rare mix of peaceful surroundings, open space, and everyday convenience. Whether you are drawn to waterfront views, spacious lots, historic charm, or a quieter pace of life, this area gives homeowners the opportunity to build something more personal.',
        'Next Horizon Homes builds throughout the Lake Norman to Lake Hickory area, including communities like Denver, Maiden, Iron Station, Sherrills Ford, and nearby destinations that offer the lifestyle, land, and flexibility many homeowners are looking for.'],
        eyebrow_text='Why build here', warm=True),
    items('Why choose us', 'We are not just builders. We are locals who understand the land, the codes, and the expectations of homeowners in the Lake Norman to Lake Hickory area. Founder Matt Phillips leads each project with discipline, integrity, and a hands on approach shaped by years of experience and service.',
          [('Local know how', 'We live and work in the Lake Norman to Lake Hickory area and understand the details that matter when building here.'),
           ('Veteran led leadership', 'Every project is guided with accountability, discipline, and a strong commitment to doing things the right way.'),
           ('No surprises approach', 'We believe in clear expectations, honest communication, and keeping clients informed throughout the process.'),
           ('Timeless craftsmanship', 'Our homes are built with care, precision, and lasting quality from the ground up.')]),
    items('Move into your new home in about 8 months', 'Where most builders take 10 to 12 months, we move your project from the first consultation to final completion in about 8 months, with clear plans and no surprises along the way.',
          [('01 Consultation', 'We begin with a conversation about your goals, your property, and what you want your future home to look like. If you already have land or are considering a lot, we can help assess its potential early.'),
           ('02 Planning', 'From design direction and budgeting to land evaluation, rebuild planning, and project details, we help organize the big decisions before construction begins.'),
           ('03 Build', 'Once the plan is in place, our team brings your home to life with trusted craftsmanship, responsive communication, and a process built to keep things moving. Most of our custom homes are completed in about 8 months, compared to the 10-12 months many builders take.')],
          per_row=3, warm=True),
    bullets_section('More than a standard custom home', 'Every property and every homeowner comes with different goals. That is why we help clients think beyond the typical build and explore solutions that make the most of their land, location, and lifestyle.',
                    ['Build on land you already own', 'Evaluate a lot before you commit', 'Replace an aging home with a rebuild',
                     'Add a workshop, toy barn, or specialty structure', 'Create a property that works better for the way you live']),
    items('Custom homes designed for the Lake Norman lifestyle', 'Explore a selection of homes and locations that reflect the style, space, and surroundings that make building in Lake Norman so appealing.',
          [('Waterfront and lake access homes', 'Built for scenic views, outdoor living, and effortless lake access.'),
           ('In town and historic area builds', 'Homes that blend character, convenience, and the charm of established communities.'),
           ('Spacious lots and forever homes', 'Thoughtfully designed homes built for comfort, flexibility, and long term living.')], per_row=3, warm=True),
    projects('Featured custom homes', '', 'custom-home', eyebrow_text='Featured projects'),
    faq('Custom home FAQs', [
        ('Can you build on land I already own?', 'Yes. If you already own land, we can help evaluate the site and guide you through the next steps so the design and build process starts on the right foundation.'),
        ('Can you work from plans I already have?', 'Yes. If you already have plans or inspiration you love, we can adapt the design to better fit your goals, your property, and your vision.'),
        ('What if I love my location but need a new home?', 'A knockdown and rebuild may be the right solution. We can help you explore the process, including demolition planning, site considerations, and the path to building a new home in the place you already love.'),
        ('Do you help with more than just the main house?', 'Yes. We also build custom accessory structures such as workshops, toy barns, garages, studios, golf simulator spaces, and other buildings that add functionality to your property.'),
        ('Can Next Horizon Homes help with lot selection and home placement?', 'Yes. We help homeowners evaluate lot characteristics such as grading, views, sunlight, drainage, and layout opportunities to ensure the home design fits both the property and the client’s lifestyle goals.')]),
])

# ---------------------------------------------------------------- Build on Your Lot
boyl = pattern('Build on Your Lot page', 'nhh/build-on-your-lot', 'The Build on Your Lot page, with the current site copy.', [
    header('Build on your lot', 'You own the land. We’ll build the home that belongs on it.', [
        'Some of our clients have lived here their whole lives. Others just bought land on the lake after spending twenty years in New Jersey or outside Chicago, and they’re still figuring out the move. Both call us for the same reason: they own a piece of land in the Lake Norman to Lake Hickory area and they want someone local, experienced, and straight with them to build on it.',
        'That’s what we do. Next Horizon Homes is a veteran-owned custom builder based in Denver, NC. We’ve been building on lots across the Lake Norman to Lake Hickory region for over 22 years. We know the counties, the permitting offices, and the soil. You bring the land. We take it from there.'],
        [('Let’s talk about your lot', '#inquiry'), ('Browse home plans', '/custom-home-plans/')], note='Led by Matt Phillips · Veteran-Owned · 22+ Years Building from Lake Norman to Lake Hickory'),
    photo('services/build-on-your-lot.webp', 'Custom lake home with board-and-batten siding built on the owner’s lot in Sherrills Ford'),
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
        ('3. Sign construction agreement', 'Once we’ve got a plan you’re confident in, we formalize it with a construction agreement and an initial deposit (typically $5,000–$30,000 depending on the project).'),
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
        ('How long does a BOYL build take?', 'It depends on the project. A home built from an existing plan typically runs 4 to 8 months from permit approval to move-in. Fully custom designs take longer. We give you a realistic timeline in the planning phase and update you if anything changes.'),
        ('What happens during a lot evaluation?', 'We walk the property with you and look at the topography, drainage, soil, utility connections, setbacks, and how a home could realistically sit on the lot. It’s not glamorous, but skipping it is how people end up with expensive surprises during construction. If you bought land remotely and haven’t had anyone walk it yet, this is a critical first step.'),
        ('What permits do I need to build in North Carolina?', 'Every jurisdiction requires building permits, and the details vary by county. In the Lake Norman to Lake Hickory region that means different processes for Lincoln, Catawba, Iredell, and Mecklenburg counties: zoning approvals, septic evaluations on rural lots, well permits where applicable, and inspections at multiple stages. We handle all of it.'),
        ('Is building on your own lot more expensive than buying in a subdivision?', 'Not automatically. Your land cost and site conditions are the biggest variables, and you get to decide where the money goes in ways you can’t with a production home. For people coming from markets like northern New Jersey or the Bay Area, the overall cost of building a custom home in the Lake Norman to Lake Hickory area is often a genuine shock — in a good way.'),
        ('How is building here different from building in New Jersey, New York, or California?', 'North Carolina’s permitting process moves faster and involves less bureaucracy than most of those markets. Property taxes in Lincoln, Catawba, and Iredell counties are considerably lower than comparable waterfront or suburban areas in the Northeast. Building costs per square foot are lower too. What you need is a builder who actually knows the local code, the county-by-county permitting differences, and the regional site conditions. That’s why working with someone who has been doing this in one place for 22 years matters.'),
        ('What’s the difference between a BOYL builder and a production builder?', 'A production builder puts up the same designs in their own communities, with a limited selection of upgrades. A BOYL builder works on your land with a home designed for it. We don’t develop communities or sell lots. We build on yours.')]),
])

# ---------------------------------------------------------------- Renovations
reno = pattern('Renovations page', 'nhh/renovations', 'The Renovation and Remodeling service page, with the current site copy.', [
    header('Reimagine your home', 'Transform the home you already love', [
        'At Next Horizon Homes, we help Lake Norman homeowners reimagine their spaces with expert precision and local insight. From improving flow and functionality to adding square footage and updating outdated finishes, our renovation work is designed to make your home feel better suited to the way you live today.',
        'Whether you are enhancing one room or making larger changes throughout the house, our team guides you through the process with clear communication, thoughtful planning, and craftsmanship built to last.'],
        [('Start a conversation', '#inquiry'), ('View renovations', '/projects/?kind=renovation')]),
    photo('services/renovations.webp', 'Two-story great room with arched windows after an interior renovation in Mooresville'),
    interior_gallery('Inside our renovations', '', [
        ('projects/waterford-open-kitchen.webp', 'Open kitchen and living area with a skylight at Waterford', 'Waterford · Kitchen and living'),
        ('projects/waterford-range.webp', 'Range wall with a brass-trimmed hood at Waterford', 'Waterford · Range wall'),
        ('projects/waterford-powder.webp', 'Powder room with botanical wallpaper at Waterford', 'Waterford · Powder room'),
        ('projects/waterford-shower.webp', 'Walk-in shower with a patterned tile wall at Waterford', 'Waterford · Shower')],
        eyebrow_text='Our work', link=('See our renovations', '/projects/?kind=renovation')),
    items('Renovation services designed around your home and lifestyle', 'From full home remodeling to kitchens, bathrooms, and additions, Next Horizon Homes offers renovation services that help homeowners create spaces that feel more functional, more beautiful, and more personal.',
          [('Full home remodeling', 'Update your entire home for better flow, modern living, and a more cohesive feel. We help homeowners bring new life to older spaces while preserving the character that makes them feel like home.'),
           ('Kitchen renovation', 'From gourmet layouts to family friendly spaces, we create kitchens that combine style, function, and craftsmanship. Our team helps transform everyday kitchens into inspired spaces built to last.'),
           ('Bathroom remodeling', 'Create a bathroom that feels peaceful, practical, and beautifully designed. Whether you want a spa-like retreat or a smart update, we design custom bathroom spaces that balance beauty, comfort, and function.'),
           ('Additions', 'Expand your living space with an addition that feels like a natural extension of your home. From primary suites and in-law suites to sunrooms, expanded living areas, and second-story or third-floor additions, we help create space that improves everyday life and long term value.')],
          eyebrow_text='What we offer', warm=True),
    items('Local expertise. Clear communication. Lasting craftsmanship.', 'Next Horizon Homes delivers expert remodeling with precision, integrity, and local insight. Homeowners across the Lake Norman to Lake Hickory area trust our team to transform their spaces with quality work, thoughtful design, and a process that stays clear from the first conversation through the final walkthrough.',
          [('Local expertise', 'Backed by 22+ years in business, we proudly serve homeowners across Denver, Sherrills Ford, Iron Station, and nearby Lake Norman and Lake Hickory communities with renovation experience shaped by the region we know best.'),
           ('Design build guidance', 'From layout ideas to finishes and functionality, our in-house designer and architect help guide your project with design insight and practical planning from the beginning.'),
           ('Clear communication', 'We believe a better experience starts with realistic expectations, a clear schedule, and regular updates throughout the renovation process.'),
           ('Craftsmanship that lasts', 'Our team focuses on every detail to deliver spaces that feel polished, functional, and built for the way you live.')],
          eyebrow_text='Why choose Next Horizon Homes'),
    steps('Your 7-step expert guided journey', 'Clear guidance and support from your first meeting to our collaborative celebration.', [(t, '') for t in STEP_TITLES], warm=True),
    items('A guided renovation process from start to finish', 'Our renovation process is built to make creating or customizing your ideal home feel efficient, rewarding, and clear. From your first consultation through construction completion, we are with you every step of the way.',
          [('01 Consultation', 'We start by learning about your goals, your space, and what you want to change. During your free consultation, we discuss your vision and provide initial pricing guidance.'),
           ('02 Design and planning', 'Next comes design, discovery, and planning. We refine the layout, determine feasibility, find smart ways to maximize your budget, and prepare the details needed for permits and approvals.'),
           ('03 Build and completion', 'Once everything is in place, construction begins. We manage the work with regular updates, quality checks, final inspections, and a focus on delivering a finished space that feels ready to enjoy from day one.')],
          eyebrow_text='How we work', per_row=3),
    projects('Explore the spaces we help transform', 'Take a closer look at the types of projects we complete for homeowners across the Lake Norman to Lake Hickory area, from full home updates to kitchens, bathrooms, and additions designed for the way people live now.', 'renovation', eyebrow_text='Featured renovations'),
    faq('Renovation FAQs', [
        ('Do you remodel older homes?', 'Yes. We specialize in remodeling older homes from Lake Norman to Lake Hickory, helping homeowners preserve character while upgrading for today’s lifestyle.'),
        ('Can you help me design the space too?', 'Yes. Backed by 22+ years in business, our in-house designer and architect provide guidance throughout the renovation process, from layout ideas to cabinetry, finishes, fixtures, and overall function. We can also help design and plan second-story and third-floor additions.'),
        ('How long does a kitchen renovation take?', 'Most kitchen renovations in the Lake Norman to Lake Hickory area take about 6 to 10 weeks, depending on the scope, materials, and layout.'),
        ('Can I stay in my house during the remodel?', 'In many cases, yes. Our team works in planned phases to reduce disruption and make the process more manageable while work is underway.'),
        ('What types of additions add the most value?', 'Primary suites, in-law suites, sunrooms, finished basements, and second-story and third-floor additions are some of the most valuable additions because they add square footage and improve daily living.'),
        ('How do I know if my home is a good candidate for renovation instead of rebuilding?', 'Many homes are excellent candidates for renovation, especially when the existing structure has good bones and the layout can be improved to better fit your lifestyle. During the consultation process, Next Horizon Homes evaluates the home’s condition, renovation goals, budget, and long-term value to help homeowners determine the best path forward.')]),
])

for name, body in [('custom-homes.php', custom), ('build-on-your-lot.php', boyl), ('renovations.php', reno)]:
    open(os.path.join(OUT, name), 'w').write(body)
    print(name, len(body))
