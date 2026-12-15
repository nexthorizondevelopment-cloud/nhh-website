"""The ten town (service area) page patterns, with the current site's copy.

Copy taken from the live pages on 2026-12-07. Edits from the live text, logged in
docs/town-pages.md: two typos fixed (Linolnton, Davison), a truncated Cornelius
sentence cut back to its last complete sentence, the Lake Hickory FAQs left out
(they were copies of the Denver FAQs), and the financing FAQs left out.
"""
import os, sys
sys.path.insert(0, os.path.dirname(__file__))
from blocks import *

HERE = os.path.dirname(__file__)
OUT = os.path.join(HERE, '../../wordpress/themes/nhh-theme/patterns')

STEPS = [
    ('Share Your Vision With Us', 'Meet with us to discuss your goals, budget, style, and ideal home features.'),
    ('Design & Discovery Phase', 'We refine your ideas into detailed plans, specifications, and material selections that suit your needs.'),
    ('Sign Construction Agreement', 'Review and approve the final scope, timeline, and budget to officially kick off your project.'),
    ('We Secure Permits & Approvals', 'We handle all local permits, engineering reviews, and HOA approvals to keep things moving smoothly.'),
    ('We Build', 'Our expert team brings your vision to life with high-quality craftsmanship and regular progress updates.'),
    ('Certificate of Occupancy', 'We pass final inspections and ensure your home meets all code and safety requirements for move-in.'),
    ('Celebrate Beginnings', 'We pass final inspections and ensure your home meets all code and safety requirements for move-in.'),
]

PLANS = [
    'Explore home plans designed for the way you want to live in the Lake Norman to Lake Hickory area. From homes under 2,000 square feet to larger plans over 3,000 square feet, each option gives you a strong foundation to start from while still allowing room for customization.',
    'Whether you are building in Sherrills Ford, Denver, Iron Station, Maiden, or elsewhere from Lake Norman to Lake Hickory, our plans are organized by square footage to make the search process easier. If you already have plans or found something online that inspires you, our team can tailor the design to better match your property, style, and vision.',
]

AREA_A = 'Next Horizon Homes proudly builds throughout the Lake Norman to Lake Hickory area, serving communities including Denver, Iron Station, Maiden, Lincolnton, and Sherrills Ford. We focus on custom home building, renovations, and land development throughout this growing region of North Carolina, with experience in both waterfront and inland properties.'
AREA_B = AREA_A.replace('near the Lake Norman to Lake Hickory area', 'near the western Lake Norman area')
CONTACT = ('7680 Townsend Dr. Denver NC. 28037<br><a href="tel:+17049660510">(704) 966-0510</a><br>'
           '<a href="/contact-us/">Send us a message</a><br>NC GC LICENSE #82063')

TOWNS = [
    dict(slug='denver-nc', town='Denver', discover='Discover What Makes Denver Great', area=AREA_A,
         tagline='Denver offers a mix of newer neighborhoods, larger homesites, and easy access to Charlotte',
         intro=['Denver offers the kind of balance many Lake Norman buyers are looking for — lake access, strong community appeal, outdoor recreation, and easy proximity to Charlotte. It is one of the most desirable places in the region to build a custom home, and it is also a great place to invest in renovating or improving an existing property.'],
         body='Denver, NC offers a strong mix of Lake Norman lifestyle, everyday convenience, and room to create a home that truly fits the way you want to live. With access to the lake, outdoor recreation, growing neighborhoods, and an easy drive to Charlotte, Denver has become one of the most appealing places in the region for both custom homes and thoughtful renovations.',
         features=[('Lake Norman Lifestyle', 'Enjoy the balance of scenic surroundings, lake access, and outdoor recreation that makes Denver such a sought after place to call home.'),
                   ('Space to Build', 'Denver offers opportunities for larger homesites, custom home builds, and properties with the flexibility many buyers are looking for.'),
                   ('Convenient Location', 'With close access to Charlotte, Denver gives homeowners the benefit of a more relaxed setting without feeling far from work, shopping, and dining.'),
                   ('Long Term Value', 'As one of the fastest growing areas around Lake Norman, Denver continues to attract homeowners looking for both lifestyle appeal and strong long term investment potential.')],
         faq_title='Frequently Asked Questions',
         faqs=[('How long does it take to build a custom home?', 'Most custom homes in Denver, NC take 8 to 12 months from groundbreaking to move-in. The construction process depends on site conditions, design features, and permit timelines. Our custom home builder Denver NC team keeps you informed throughout the building process, ensuring everything moves forward in a timely manner.'),
               ('Can I bring my own floor plan?', 'Absolutely. Whether you already have plans from an architect or just ideas, our custom home builders can work with you to develop a plan that fits what you have in mind. We welcome collaboration and offer open communication throughout the entire process.'),
               ('What areas do you serve outside Denver?', 'Along with Denver, we build new custom homes in Sherrills Ford, Lincolnton, Maiden, Iron Station, and across the greater Lake Norman to Lake Hickory region. If you’re in NC, contact us to discuss your location—we may serve your area.'),
               ('Is your company licensed and insured?', 'Yes. As a professional home builder, we are fully licensed, bonded, and insured in North Carolina. It’s part of our commitment to quality, attention to detail, and work that gives homeowners peace of mind.')],
         cta='Whether you are planning a custom home, renovation, remodel, or addition in Denver, NC, Next Horizon Homes is here to help you move forward with clarity and confidence. As a team that knows the Denver area well, we can help you think through your property, your goals, and what makes the most sense for your next step.'),

    dict(slug='lincolnton-nc', town='Lincolnton', discover='Discover What Makes Lincolnton a Great Place to Call Home', area=AREA_A,
         tagline='More space, small-town charm, and room to build a home that fits your lifestyle',
         intro=['Lincolnton offers the kind of balance many Lake Norman buyers are looking for small town appeal, outdoor recreation, and easy proximity to Charlotte. It is one of the most desirable places in the region to build a custom home, and it is also a great place to invest in renovating or improving an existing property.'],
         body='Lincolnton offers a unique mix of small-town charm, everyday convenience, and long-term value. With a historic downtown, strong schools, outdoor recreation, and an easy drive to Charlotte, it gives homeowners the chance to build or improve a home in a setting that feels both connected and relaxed. For buyers looking for more space, affordability, and a true sense of community, Lincolnton stands out as a smart place to invest.',
         features=[('Small-Town Charm', 'Historic downtown, local shops, community events, and a welcoming atmosphere give Lincolnton a strong sense of identity and connection.'),
                   ('Convenient Location', 'Lincolnton offers a quieter pace of life while still being about a 40 minute drive from Uptown Charlotte for work, dining, and entertainment.'),
                   ('Outdoor Recreation', 'From hiking and kayaking to parks and green space, Lincolnton gives homeowners easy access to outdoor activities close to home.'),
                   ('Affordability and Value', 'With spacious lots, lower taxes, and strong real estate value compared to nearby towns, Lincolnton offers room to build with long-term potential.')],
         faq_title='Lincolnton, NC FAQs',
         faqs=[('How long does it take to build a custom home?', 'Our custom home builders typically complete a new home in 8 to 12 months. Each custom home building timeline depends on your project scope, site conditions, and seasonal delays—but our home builder team keeps everything on track.'),
               ('Can I make changes to the floor plan during the build?', 'We allow design changes during key phases of construction. We align those updates with your vision, budget, and build schedule to keep your project on course.'),
               ('What type of warranty do you offer?', 'Every custom home comes with a builder-backed warranty that covers structural and finish details. It’s part of our long-term commitment to craftsmanship, pride, and protecting your family’s investment in their future house.'),
               ('Do you help with land selection?', 'Absolutely. We assist clients in selecting lots that suit your style, utility needs, and custom home layout. From zoning to walk-throughs, we guide you before building begins.'),
               ('Are your homes energy-efficient?', 'Yes. We use high-efficiency HVAC systems, insulation, and construction practices that support modern home improvement goals. You get comfort, performance, and savings—without sacrificing design or quality.')],
         cta='Whether you are planning a custom home, renovation, remodel, or addition in Lincolnton, NC, Next Horizon Homes is here to help you move forward with clarity and confidence. As a team that understands the area well, we can help you think through your property, your goals, and what makes the most sense for your next step.'),

    dict(slug='sherrills-ford-nc', town='Sherrills Ford', discover='Discover What Makes Sherrills Ford a Great Place to Call Home', area=AREA_A,
         tagline='Sherrills Ford offers peaceful lake living, natural beauty, and a strong sense of community, making it one of Lake Norman’s most appealing places to build a custom home.',
         intro=['Sherrills Ford combines Lake Norman access, quiet country living, and convenient proximity to Mooresville and Charlotte. For homeowners looking to build in a place with natural beauty, strong community appeal, and room to create something personal, it is one of the most attractive areas in the region.'],
         body='Sherrills Ford offers a rare balance of peaceful surroundings, Lake Norman access, and steady growth without losing its small-town feel. For homeowners looking to build in a setting with natural beauty, everyday convenience, and long-term appeal, it stands out as one of the most attractive areas in the Lake Norman region.',
         features=[('Lake Norman Access', 'Enjoy boating, fishing, waterfront views, and easy access to marinas, docks, and parks just minutes from home.'),
                   ('Quiet Country Living', 'Sherrills Ford offers the peace of a rural setting with more space to spread out while still staying connected to nearby hubs.'),
                   ('Top Schools Nearby', 'Families appreciate the strong school options and growing educational resources, including new investments in STEM and charter programs.'),
                   ('Close to Mooresville and Charlotte', 'With quick access to NC-150 and I-77, Sherrills Ford makes it easy to reach work, shopping, dining, and entertainment.')],
         faq_title='Sherrills Ford, NC FAQs',
         faqs=[('Do you handle the permitting process?', 'Yes, we manage all necessary permits and inspections for your custom home, ensuring every step complies with local Sherrills Ford regulations and avoids delays or legal issues.'),
               ('Can you build on land I already own?', 'Absolutely. Whether it’s a lakefront property near Lake Norman or a wooded retreat, our home builder team will assess your property, optimize the floor plan, and ensure the custom home design suits your land and lifestyle.'),
               ('Will I have a dedicated point of contact during the build?', 'Yes. You’ll have a dedicated project manager providing updates and answers. We treat your home like our own, from the first drawing to the final walkthrough.'),
               ('What’s included in your standard home features?', 'Our custom home builder services include floorplans with energy-efficient systems, durable materials, and elegant finishes. We’ll review all available options so your house works as well as it looks.')],
         cta='Whether you are planning a custom home in Sherrills Ford, exploring land near the lake, or starting to think through the right layout for your property, Next Horizon Homes is here to help. As a local builder with deep roots in the Lake Norman to Lake Hickory area, we bring thoughtful guidance, trusted craftsmanship, and a process designed to help you move forward with clarity from the very beginning.'),

    dict(slug='iron-station-nc', town='Iron Station', discover='Discover What Makes Iron Station a Great Place to Call Home', area=AREA_A,
         tagline='Iron Station offers a peaceful country setting, strong community roots, and easy access to both Charlotte and Lake Norman.',
         intro=['At Next Horizon Homes, we know Iron Station well because we build in this area and understand what makes it appealing. From larger homesites and peaceful surroundings to the flexibility many buyers are looking for, Iron Station gives homeowners the opportunity to build with more freedom while staying connected to the larger Lake Norman region. Whether you are starting with land, exploring plans, or thinking about improving an existing property, our team can help guide you with local insight and a clear next step.'],
         body='Iron Station offers a rare mix of peaceful surroundings, open land, and everyday convenience. For homeowners looking to build in a quieter setting without giving up access to Charlotte or Lake Norman, it creates the kind of balance that makes long term living feel both practical and personal.',
         features=[('Quiet Country Setting', 'Enjoy open land, fresh air, and privacy that make Iron Station ideal for spacious homesites, outdoor living, and a more relaxed pace.'),
                   ('Quick Drive to Charlotte', 'Iron Station offers a commuter-friendly location with convenient access to Charlotte for work, dining, shopping, and everyday needs.'),
                   ('Close to Lake Norman', 'Spend weekends near the water with boating, fishing, and lakeside recreation just a short drive from home.'),
                   ('Small-Town Community Feel', 'A welcoming local atmosphere, nearby shops, and community events give Iron Station the kind of character many homeowners are looking for.')],
         faq_title='Iron Station, NC FAQs',
         faqs=[('Can you help with land evaluation in Iron Station?', 'Yes. As an experienced custom home builder, we walk the lot with you to evaluate site access, drainage, zoning, and feasibility—so your home is built on the right foundation.'),
               ('Do you offer move-in ready options?', 'While our specialty is custom home building, we occasionally release spec homes in the Iron Station area. Contact our team for current availability or upcoming new home opportunities.'),
               ('Are your homes customizable?', 'Absolutely. Every house we build is crafted to meet your unique needs. From layout modifications to premium finishes, our home builders are committed to helping you create a home that reflects your style, budget, and life.'),
               ('Do you offer fixed pricing or cost-plus?', 'Yes, both options are available depending on the project. We prioritize transparency and walk our clients through every detail of the process to avoid surprises and ensure your expectations are met.'),
               ('What is your typical build time?', 'Most homes are completed within 8–12 months. Your builder will keep you updated throughout the construction timeline with proactive communication, milestone reviews, and a steady focus on quality craftsmanship.')],
         cta='Whether you are planning a custom home in Iron Station, exploring land, or starting to think through the right layout for your property, Next Horizon Homes is here to help. As a local builder with deep roots in the Lake Norman to Lake Hickory area, we bring hands on guidance, trusted craftsmanship, and a process designed to make your next step feel clear from the start.'),

    dict(slug='cornelius-nc', town='Cornelius', discover='Discover What Makes Cornelius a Great Place to Call Home', area=AREA_A,
         tagline='With waterfront neighborhoods, local restaurants, greenways, and strong everyday convenience, Cornelius is a standout place to build or improve a home',
         intro=['Cornelius brings together the best of Lake Norman living with a polished, amenity-rich setting. Known for its shoreline, waterfront restaurants, greenways, local businesses, and high quality of life, it appeals to homeowners who want a home that feels both elevated and connected to the water.'],
         body='Cornelius stands out for its mix of waterfront lifestyle, everyday convenience, and long-term desirability.',
         features=[('Lake Norman Shoreline', 'Cornelius has the largest amount of shoreline of any municipality on Lake Norman, making it especially attractive for buyers drawn to lake access and waterfront living.'),
                   ('Walkable Local Appeal', 'Greenways, local restaurants, and small businesses help give Cornelius a vibrant, welcoming feel that goes beyond just the lake.'),
                   ('Waterfront Lifestyle', 'From boat rentals and lakeside dining to marinas and outdoor recreation, Cornelius makes it easy to enjoy the water as part of everyday life.'),
                   ('High Quality of Life', 'Cornelius positions itself as a vibrant small town on Lake Norman focused on promoting a high quality of life for residents, which makes it one of the area’s most desirable places to live.')],
         faqs=[],
         cta='Whether you are planning a custom home in Cornelius, renovating a waterfront property, or exploring what is possible in one of Lake Norman’s most desirable communities, Next Horizon Homes is here to help. We bring local experience, thoughtful guidance, and a clear process to help you move forward with confidence.'),

    dict(slug='huntersville-nc', town='Huntersville', discover='Discover What Makes Huntersville a Great Place to Call Home', area=AREA_B,
         tagline='Huntersville offers a strong mix of Lake Norman access, everyday convenience, and one of the most connected lifestyles in the region.',
         intro=['Huntersville gives homeowners a balance of lake lifestyle, established amenities, and convenient access to Charlotte. Located along the shores of Lake Norman and Mountain Island Lake, it offers a setting that feels active, connected, and well suited for both custom homes and thoughtful renovations.',
                'At Next Horizon Homes, we help clients move forward with local insight, thoughtful planning, and craftsmanship built around the way they want to live. Whether you are planning a custom home, upgrading an existing property, or exploring what is possible in Huntersville, our team can help guide the next step with clarity and confidence.'],
         body='Huntersville stands out for its combination of Lake Norman access, established amenities, and proximity to Charlotte. With shoreline recreation, destinations like Birkdale Village, and attractions such as Latta Nature Preserve and the Carolina Raptor Center, it offers a setting that feels both livable and highly desirable for long term homeownership.',
         features=[('', 'Huntersville sits along the shores of Lake Norman, giving homeowners easy access to boating, waterfront recreation, and lakeside living.'),
                   ('Close to Charlotte', 'Located just north of Charlotte, Huntersville offers a commuter-friendly setting with quick access to the city for work, dining, and entertainment.'),
                   ('Established Amenities', 'From Birkdale Village to local restaurants, shopping, and family attractions, Huntersville offers the convenience many homeowners want close to home.'),
                   ('Outdoor Lifestyle', 'Nature preserves, trails, and recreation around the lake make Huntersville a strong fit for homeowners who want an active outdoor lifestyle.')],
         faqs=[],
         cta='Whether you are planning a custom home in Huntersville, improving an existing property, or exploring what is possible in one of Lake Norman’s most connected communities, Next Horizon Homes is here to help. We bring local experience, thoughtful guidance, and a clear process to help you move forward with confidence.'),

    dict(slug='davidsonnc', town='Davidson', discover='Discover What Makes Davidson a Great Place to Call Home', area=AREA_B,
         tagline='With a historic downtown, strong community character, and close proximity to Charlotte, it is a beautiful place to build or improve a home.',
         intro=['Davidson stands out for its blend of historic charm, thoughtful growth, and everyday livability. Known for its walkable downtown, Davidson College influence, and strong sense of community, it offers a setting that feels refined, connected, and full of long-term appeal for homeowners who want something more personal.',
                'At Next Horizon Homes, we help clients move forward with local insight, thoughtful planning, and craftsmanship built around the way they want to live. Whether you are planning a custom home, improving an existing property, or exploring what is possible in Davidson, our team can help guide the next step with clarity and confidence.'],
         body='Davidson stands out for its unique mix of small-town charm, walkability, and Lake Norman access. With a historic downtown, strong community identity, nearby waterfront recreation, and convenient access to Charlotte, it offers a setting that feels both timeless and highly livable for custom homes and thoughtful renovations.',
         features=[('Walkable Downtown', 'Davidson is known for its walkable downtown filled with local shops, restaurants, gathering spaces, and a strong sense of community.'),
                   ('Lake Norman Access', 'Davidson residents enjoy close access to Lake Norman’s boating, dining, entertainment, and outdoor recreation, all within a short drive.'),
                   ('Historic Character', 'Founded alongside Davidson College in 1837, the town offers a rich history and preserved character that make it feel distinct within the Lake Norman area.'),
                   ('Connected to Charlotte', 'Davidson offers a quieter, more polished setting while still sitting within easy reach of Charlotte for work, dining, and everyday convenience.')],
         faqs=[],
         cta='Whether you are planning a custom home in Davidson, improving an existing property, or exploring what is possible in one of Lake Norman’s most distinctive communities, Next Horizon Homes is here to help. We bring local experience, thoughtful guidance, and a clear process to help you move forward with confidence.'),

    dict(slug='mooresville-nc', town='Mooresville', discover='Discover What Makes Mooresville a Great Place to Call Home', area=AREA_B,
         tagline='Known as Race City USA, it combines waterfront appeal, strong amenities, and easy access to shopping, dining, and Charlotte.',
         intro=['Mooresville gives homeowners a strong mix of lake lifestyle, community amenities, and long-term appeal. From waterfront neighborhoods and recreation to established shopping, dining, and local attractions, it offers the kind of setting many buyers are looking for when building or improving a home.',
                'At Next Horizon Homes, we help clients move forward with thoughtful planning, trusted craftsmanship, and local insight shaped by the Lake Norman area. Whether you are planning a custom home, renovating an existing property, or exploring where you want to build, our team can help guide the next step with clarity and confidence.'],
         body='Mooresville stands out for its blend of Lake Norman access, established amenities, and strong community identity. With waterfront recreation, a vibrant downtown, and convenient access to major employers and Charlotte, it offers a setting that feels both active and livable for custom homes and thoughtful renovations.',
         features=[('Lake Norman Lifestyle', 'Boating, paddleboarding, lake cruises, and waterfront recreation make Mooresville a natural fit for homeowners drawn to the water.'),
                   ('Race City USA', 'Mooresville is widely known as Race City USA, home to many NASCAR teams, drivers, and racing technology businesses.'),
                   ('Established Amenities', 'From shopping and dining to local attractions and downtown destinations, Mooresville offers the convenience many homeowners want close to home.'),
                   ('Connected Location', 'Mooresville offers easy access to Charlotte while still giving homeowners the benefits of living in the Lake Norman region.')],
         faqs=[],
         cta='Whether you are planning a custom home in Mooresville, improving an existing property, or exploring what is possible in one of Lake Norman’s most established communities, Next Horizon Homes is here to help. We bring local experience, thoughtful guidance, and a clear process to help you move forward with confidence.'),

    dict(slug='maiden-nc', town='Maiden', discover='Discover What Makes Maiden a Great Place to Call Home', area=AREA_B,
         tagline='Maiden offers small-town warmth, spacious living, and an easy connection to both Lake Norman and the greater Charlotte area.',
         intro=['Maiden gives homeowners the chance to enjoy a quieter pace, more space, and a strong sense of community without feeling disconnected from nearby cities and everyday convenience. From open land and larger homesites to family-friendly neighborhoods and outdoor recreation nearby, it offers the kind of setting many buyers are looking for when planning a custom home.',
                'At Next Horizon Homes, we understand what makes Maiden special because we know the area, its permitting process, and the local land opportunities that shape each project. Whether you are starting fresh on open land or planning a forever home, our team helps you move forward with personal service, expert craftsmanship, and a process designed to make the next step feel clear from the start.'],
         body='Maiden offers a strong blend of small-town character, everyday convenience, and long-term value. With a welcoming community, larger lots, nearby outdoor recreation, and quick access to Hickory and Charlotte, it gives homeowners the opportunity to build in a place that feels both connected and relaxed.',
         features=[('Downtown Maiden Charm', 'Historic storefronts, local businesses, and community events give Maiden a strong hometown feel and a sense of connection.'),
                   ('Close to Hickory and Charlotte', 'Enjoy a more peaceful home setting while staying within reach of nearby employment, shopping, and entertainment hubs.'),
                   ('Great Schools and Family Resources', 'Families appreciate Maiden’s schools, youth programs, sports, and community resources that support everyday life.'),
                   ('Affordable, Spacious Living', 'With larger lots, more square footage, and a lower cost of living than many surrounding areas, Maiden offers strong long-term value.')],
         faq_title='Maiden, NC FAQs',
         faqs=[('Do you help secure building permits in Maiden?', 'Yes, we handle all permitting and coordinate with local authorities to ensure your custom home meets North Carolina building codes—avoiding delays and protecting your project.'),
               ('Can I use my own floor plan?', 'Absolutely. Whether you bring existing blueprints or sketches, we’ll help tailor the custom home building process to suit your property, style, and lifestyle—so your home is built your way.'),
               ('Do you offer energy-efficient home options?', 'Yes. We build modern, energy-smart homes using high-quality insulation, HVAC systems, and construction practices that add long-term value and reduce utility costs—without compromising comfort or design.'),
               ('What kind of support do you offer during design?', 'Our team provides expert guidance throughout every phase. From choosing finishes to adjusting layouts, we help you create a home that reflects your vision, needs, and life—with clarity and confidence.'),
               ('What makes Next Horizon different from other builders?', 'We’re a local, veteran-led builder who brings integrity, expertise, and pride to every job. Unlike large firms, we stay personally involved in every home we build.')],
         cta='Whether you are planning a custom home in Maiden, exploring land, or starting to think through the right layout for your property, Next Horizon Homes is here to help. We bring local insight, trusted craftsmanship, and a clear process to help you move forward with confidence from the very beginning.'),

    dict(slug='lake-hickory', town='Lake Hickory', discover='Discover What Makes Lake Hickory Great', area=AREA_A,
         tagline='Lake Hickory offers wide open water, a slower pace, and room to build a custom home designed around the lake lifestyle',
         intro=['Lake Hickory offers a different kind of pace for buyers who want space, water access, and room to breathe without leaving the region behind. It is a strong option for a custom home designed around lake views and outdoor living, and it is also a great setting for renovating or expanding a property you already love.'],
         body='Lake Hickory, NC offers wide open water, scenic surroundings, and a more relaxed pace than the busier parts of the region, while still giving homeowners room to build a home that fits their lifestyle. With larger homesites, lake access, and a strong sense of getaway living, Lake Hickory has become an appealing choice for both custom homes and thoughtful renovations.',
         features=[('Lake Lifestyle', 'Enjoy wide open water, scenic views, and the kind of outdoor living that makes Lake Hickory a favorite for buyers seeking a true lake retreat.'),
                   ('Space to Build', 'Lake Hickory offers larger homesites and the flexibility to design a custom home built around water views and outdoor living.'),
                   ('Relaxed Setting', 'With a slower pace and more distance from the busier parts of the region, Lake Hickory appeals to homeowners looking for privacy and a getaway feel.'),
                   ('Long Term Value', 'As more buyers discover Lake Hickory’s appeal, homeowners benefit from strong lifestyle value along with solid long term investment potential.')],
         faqs=[],
         cta='Whether you are planning a custom home, renovation, remodel, or addition around Lake Hickory, Next Horizon Homes is here to help you move forward with clarity and confidence. As a team that knows the Lake Hickory area well, we can help you think through your property, your goals, and what makes the most sense for your next step.'),
    dict(slug='hickory-nc', town='Hickory', discover='Discover What Makes Hickory a Great Place to Build', area=AREA_A,
         tagline='Hickory gives homeowners city convenience, established neighborhoods, and Lake Hickory close by.',
         intro=['Hickory is the largest city in Catawba County, with established neighborhoods, a busy downtown, and Lake Hickory just to the north. It suits buyers who want a custom home with everyday convenience close at hand, and homeowners ready to renovate or expand a house in a neighborhood they already love.',
                'Next Horizon Homes builds and renovates across Catawba County, and we know the permitting and site questions that come with land in and around Hickory. Whether you are starting on a new lot, rebuilding, or updating the home you have, our team guides you through each step with a clear process and steady communication.'],
         body='Hickory offers a strong mix of city services, established neighborhoods, and access to the water on Lake Hickory. From in-town lots to larger homesites on the edges of the city, it gives homeowners room to build or renovate a home that fits the way they live.',
         features=[('City Convenience', 'Shopping, dining, healthcare and everyday services are close by, with a downtown that keeps the city lively.'),
                   ('Lake Hickory Nearby', 'Lake Hickory sits just north of the city for boating, waterfront living and weekends on the water.'),
                   ('Established Neighborhoods', 'Mature trees and settled streets make Hickory a good fit for renovations, additions and infill custom homes.'),
                   ('Connected by I-40', 'Interstate 40 links Hickory with Conover, Newton and the rest of the region.')],
         faqs=[],
         cta='Whether you are planning a custom home in Hickory, renovating a house you already own, or looking at land near Lake Hickory, Next Horizon Homes is here to help. We bring local experience, trusted craftsmanship and a clear process to help you move forward with confidence.'),

    dict(slug='newton-nc', town='Newton', discover='Discover What Makes Newton a Great Place to Call Home', area=AREA_A,
         tagline='Newton, the Catawba County seat, offers a historic downtown, a slower pace and room to build.',
         intro=['Newton is the county seat of Catawba County, known for its historic courthouse square and small-town feel. Homeowners find a mix of established neighborhoods and open land, which makes it a strong setting for a custom home or a renovation that gives an older house new life.',
                'Next Horizon Homes builds and renovates throughout Catawba County. We help you look at your land or your home early, so the plan fits the property, the budget and the permits before anything is drawn.'],
         body='Newton combines small-town character with easy access to Hickory, Conover and Lake Norman. With established neighborhoods, larger lots outside town and a strong sense of community, it gives homeowners a place to build for the long term.',
         features=[('Historic Downtown', 'The courthouse square, local shops and community events give Newton its hometown character.'),
                   ('Room to Build', 'Larger lots and open land around Newton give homeowners space for the home, shop or outbuildings they want.'),
                   ('Central Location', 'Newton sits between Hickory, Conover and Maiden, with I-40 and US 321 close by.'),
                   ('Long-Term Value', 'A steady, settled community makes Newton a sound place to build or improve a forever home.')],
         faqs=[],
         cta='Whether you are planning a custom home in Newton, exploring land, or renovating the home you have, Next Horizon Homes is here to help. We bring local insight, trusted craftsmanship and a clear process from the very first conversation.'),

    dict(slug='conover-nc', town='Conover', discover='Discover What Makes Conover a Great Place to Call Home', area=AREA_A,
         tagline='Conover offers a friendly community, convenient I-40 access and room to build between Hickory and Newton.',
         intro=['Conover sits along Interstate 40 between Hickory and Newton, giving homeowners a convenient base with a close-knit, small-city feel. Its neighborhoods and nearby land make it a practical place for a new custom home or for renovating and expanding an existing one.',
                'Next Horizon Homes works across Catawba County. We help you understand your property, your options and the permitting path, then guide the build with clear communication from start to finish.'],
         body='Conover gives homeowners a central location, a welcoming community and quick access to everything Hickory and Newton offer. It is a practical choice for families who want a custom home without a long commute.',
         features=[('Central and Convenient', 'Conover sits on I-40 between Hickory and Newton, with shopping and services nearby.'),
                   ('Welcoming Community', 'Parks, local events and a small-city feel make Conover easy to settle into.'),
                   ('Room to Grow', 'Neighborhood lots and land on the edges of town give homeowners options for a custom home or an addition.'),
                   ('Close to the Lakes', 'Lake Hickory and Lake Norman are both within an easy drive for weekends on the water.')],
         faqs=[],
         cta='Whether you are planning a custom home in Conover, renovating a home you love, or looking at a lot, Next Horizon Homes is here to help. We bring local experience and a clear process to help you move forward with confidence.'),
    dict(slug='troutman-nc', town='Troutman', discover='Discover What Makes Troutman a Great Place to Call Home', area=AREA_A,
         tagline='Troutman offers a small-town feel north of Lake Norman, with Lake Norman State Park close by.',
         intro=['Troutman sits in Iredell County just north of Mooresville and the top of Lake Norman. Homeowners find a quieter, small-town setting with room to build, and Lake Norman State Park nearby for trails and time on the water.',
                'Next Horizon Homes builds and renovates around Lake Norman, including the Iredell County side. We help you understand your land or your home early, so the plan, the budget and the permits line up before anything is drawn.'],
         body='Troutman combines a relaxed, small-town pace with quick access to Mooresville, Statesville and I-77. With open land, growing neighborhoods and the state park nearby, it gives homeowners space to build for the long term.',
         features=[('Small-Town Pace', 'A friendly downtown and a quieter setting make Troutman easy to settle into.'),
                   ('Lake Norman State Park', 'Trails, fishing and lake access at the state park are right next door.'),
                   ('Room to Build', 'Open land and larger lots give homeowners space for the home, garage or shop they want.'),
                   ('Easy Connections', 'I-77 puts Mooresville, Statesville and Charlotte within easy reach.')],
         faqs=[],
         cta='Whether you are planning a custom home in Troutman, looking at land, or renovating the home you have, Next Horizon Homes is here to help. We bring local experience and a clear process to help you move forward with confidence.'),
    dict(slug='statesville-nc', town='Statesville', discover='Discover What Makes Statesville a Great Place to Call Home', area=AREA_A,
         tagline='Statesville offers a historic downtown, room to build and quick access to I-40 and I-77.',
         intro=['Statesville is the Iredell County seat, just north of Troutman and Lake Norman where I-40 and I-77 meet. Homeowners find a historic downtown, established neighborhoods and open land with space to build.',
                'Next Horizon Homes builds and renovates around Lake Norman, including the Iredell County side. We help you understand your land or your home early, so the plan, the budget and the permits line up before anything is drawn.'],
         body='Statesville combines a historic downtown with larger lots and countryside close by. With I-40 and I-77 meeting here, Mooresville, Hickory and Charlotte are all within easy reach.',
         features=[('Historic Downtown', 'Tree-lined streets, local shops and restaurants give Statesville a strong sense of place.'),
                   ('Room to Build', 'Open land and larger lots give homeowners space for the home, garage or shop they want.'),
                   ('Established Neighborhoods', 'Older homes on generous lots make Statesville a good fit for renovations and additions.'),
                   ('Easy Connections', 'I-40 and I-77 put Lake Norman, Hickory and Charlotte within easy reach.')],
         faqs=[],
         cta='Whether you are planning a custom home in Statesville, looking at land, or renovating the home you have, Next Horizon Homes is here to help. We bring local experience and a clear process to help you move forward with confidence.'),
]


# Built by town_local.py (Sherrills Ford, Mooresville) and town_pilots.py (Denver, Cornelius, Lake Hickory).
LOCAL = {'denver-nc', 'sherrills-ford-nc', 'mooresville-nc', 'cornelius-nc', 'lake-hickory', 'iron-station-nc', 'lincolnton-nc', 'huntersville-nc', 'davidsonnc', 'troutman-nc', 'statesville-nc', 'hickory-nc', 'newton-nc', 'conover-nc', 'maiden-nc'}

for t in (TOWNS if __name__ == '__main__' else []):
    town, slug = t['town'], t['slug']
    if slug in LOCAL:
        continue
    plans = band([
        '<!-- wp:columns {"style":{"spacing":{"blockGap":{"left":"64px","top":"24px"}}}} -->\n<div class="wp-block-columns">'
        '<!-- wp:column {"width":"38%"} -->\n<div class="wp-block-column" style="flex-basis:38%">' + h(2, 'Find the Right Starting Point for Your Custom Home') + '</div>\n<!-- /wp:column -->\n\n'
        '<!-- wp:column {"width":"62%"} -->\n<div class="wp-block-column" style="flex-basis:62%">' + '\n\n'.join(p(x) for x in PLANS) + '\n\n'
        + buttons([('Browse home plans', '/custom-home-plans/')]) + '</div>\n<!-- /wp:column --></div>\n<!-- /wp:columns -->'], warm=True)
    land = band([
        '<!-- wp:group {"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between","verticalAlignment":"center"}} -->\n<div class="wp-block-group">'
        + h(2, 'Free Land Evaluation') + '\n\n' + buttons([('Claim Your Free Land Evaluation', '#inquiry')]) + '</div>\n<!-- /wp:group -->'], top='48px', bottom='48px')
    sections = [
        header(f'Custom homes & renovations in {town}', f'Build in {town}, NC', [E(x) for x in [t['tagline']] + t['intro']], [('Start a conversation', '#inquiry'), ('Browse home plans', '/custom-home-plans/')]),
        items(t['discover'], E(t['body']), [(a, E(b)) for a, b in t['features']], warm=True),
        steps('How We Guide You From First Call to Move-In', 'Clear guidance and support from your first meeting to our collaborative celebration.', [(a, E(b)) for a, b in STEPS]),
        plans,
        land,
        split('Distinctive Design and Development from Lake Norman to Lake Hickory', [E(t['area']), CONTACT], warm=True),
    ]
    if t['faqs']:
        sections.append(faq(t.get('faq_title', 'Frequently Asked Questions'), [(q, E(a)) for q, a in t['faqs']]))
    sections[0] = hero_with_guide(sections[0], slug, town)
    head = f"""<?php
/**
 * Title: {town} town page
 * Slug: nhh/town-{slug}
 * Categories: nhh-pages
 * Description: The {town}, NC service area page, with the current site copy.
 *
 * @package NHH_Theme
 */
?>
"""
    teaser = 'nhh/relocation-teaser' + ('-lake-hickory' if slug in ('hickory-nc', 'lake-hickory') else '' if slug in ('conover-nc', 'newton-nc', 'maiden-nc') else '-lake-norman')
    body = head + '\n\n'.join(sections) + f'\n\n<!-- wp:pattern {{"slug":"{teaser}"}} /-->' + '\n\n<!-- wp:pattern {"slug":"nhh/service-areas-strip"} /-->\n\n' + inquiry_for(town, t['cta'])
    open(os.path.join(OUT, f'town-{slug}.php'), 'w').write(body)
    print('wrote', slug)
