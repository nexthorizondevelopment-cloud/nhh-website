"""Process, About Us, Our Team and Warranty patterns, with the current site's copy."""
import os, sys, json
sys.path.insert(0, os.path.dirname(__file__))
from blocks import *

OUT = os.path.join(os.path.dirname(__file__), '../../wordpress/themes/nhh-theme/patterns')
MATT_PHOTO = 'https://nexthorizonhomes.com/wp-content/uploads/2026/04/image12-1-1024x832.png'
BADGE = 'https://nexthorizonhomes.com/wp-content/uploads/2026/05/amtb1.webp'


def remote_split(url, alt, h2, paras, eyebrow_text=None, warm=False, ratio='4/5'):
    img = f'<!-- wp:nhh/remote-image {json.dumps({"url": url, "alt": alt, "ratio": ratio})} /-->'
    right = ([eyebrow(eyebrow_text)] if eyebrow_text else []) + [h(2, h2)] + [p(x) for x in paras]
    cols = ('<!-- wp:columns {"verticalAlignment":"center","style":{"spacing":{"blockGap":{"left":"64px","top":"32px"}}}} -->\n<div class="wp-block-columns are-vertically-aligned-center">'
            '<!-- wp:column {"verticalAlignment":"center","width":"40%"} -->\n<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:40%">' + img + '</div>\n<!-- /wp:column -->\n\n'
            '<!-- wp:column {"verticalAlignment":"center","width":"60%"} -->\n<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:60%">' + '\n\n'.join(right) + '</div>\n<!-- /wp:column --></div>\n<!-- /wp:columns -->')
    return band([cols], warm)


def team_section(h2, intro, warm=False):
    return band([h(2, h2), p(intro, '{"className":"nhh-measure"}', 'nhh-measure'), '<!-- wp:nhh/team /-->'], warm)


def step_block(title, intro, bullets, outro, warm, anchor=None):
    lis = ''.join(f'<!-- wp:list-item -->\n<li>{E(x)}</li>\n<!-- /wp:list-item -->' for x in bullets)
    lst = '<!-- wp:list -->\n<ul class="wp-block-list">' + lis + '</ul>\n<!-- /wp:list -->'
    right = ([p(E(intro))] if intro else []) + [lst] + ([p(E(outro))] if outro else [])
    left = [h(2, title)]
    cols = ('<!-- wp:columns {"style":{"spacing":{"blockGap":{"left":"64px","top":"24px"}}}} -->\n<div class="wp-block-columns">'
            '<!-- wp:column {"width":"38%"} -->\n<div class="wp-block-column" style="flex-basis:38%">' + '\n\n'.join(left) + '</div>\n<!-- /wp:column -->\n\n'
            '<!-- wp:column {"width":"62%"} -->\n<div class="wp-block-column" style="flex-basis:62%">' + '\n\n'.join(right) + '</div>\n<!-- /wp:column --></div>\n<!-- /wp:columns -->')
    return band([cols], warm, anchor=anchor)


WHO = ['As an active member of the Lake Norman community for over 22 years, Next Horizon Homes understands the unique opportunities and character of this area. Our team guides clients through a streamlined process using proven expertise, supported by our in-house drywall and painting division and long-standing relationships with trusted trade partners who share our commitment to quality.',
       'We bring a thoughtful, hands-on perspective to every project, whether it is a custom home, renovation, or development opportunity. Our no-surprises approach means you can expect regular updates, clear communication, and a team that treats your project with the same care and attention we would give our own.']
LEAD = ['For more than two decades, Matt Phillips has helped families throughout the Lake Norman to Lake Hickory area bring their homes and ideas to life. As the founder of Next Horizon Homes, he has built the company around honesty, communication, quality craftsmanship, and treating clients like family.',
        'Before entering the construction industry, Matt served four years in the military as a flight paramedic, where he developed the discipline, attention to detail, and calm-under-pressure mindset that still guides his work today.',
        'Over the past 22 years, Matt has built strong roots in the Lake Norman community through lasting relationships with homeowners, trade partners, and local families. Clients appreciate his hands-on approach, clear communication, and ability to make the building and renovation process feel approachable and organized.',
        'Whether leading a custom home build, renovation, or development project, Matt’s focus remains the same: helping clients make confident decisions and creating spaces that feel like home for years to come.',
        'Matt is also the author of <em>Building Your Next Horizon</em>, a plain-English guide for Lake Norman families getting ready to renovate or build. <a href="#book">More about the book</a>.']
TEAM_INTRO = 'Our team brings together leadership, design, project management, operations, and support to help every project move forward with clarity and care. From early planning through final completion, each member of Next Horizon Homes plays an important role in delivering a better client experience.'

# ---------------------------------------------------------------- Process
STEPS = [
    ('Step 1: Share your vision with us', 'During your complimentary initial consultation, we’ll:',
     ['Review your project goals and explore your vision', 'Discuss your lifestyle needs and how they’ll shape your build, renovation, or remodel',
      'Review inspiration from our photo gallery, available plans, and other ideas you’ve gathered', 'Provide expert guidance on what to expect throughout the process so there are no surprises',
      'Have a clear discussion about budget considerations with ballpark price ranges', 'Outline our proven process and timeline expectations',
      'Discuss financing options and requirements, if applicable', 'Determine the best next step for your project, whether that means moving into design, planning, or a discovery phase'],
     'Our complimentary consultation helps you understand all aspects of your custom home, renovation, or remodeling project so you can make informed decisions with ease and confidence. (A simple, no-obligation phone or Zoom call.)'),
    ('Step 2: Design & discovery phase', 'You work with our project manager, architect, drafter and interior designer to:',
     ['Professional evaluation of your land or assistance finding the perfect home site', 'Thorough feasibility analysis to determine if we can build what you want for your desired budget',
      'Create preliminary sketches and space planning layouts', 'Customize floor plan and elevations', 'Set realistic allowances for major selections based on a general idea of what you want',
      'Discuss sitework, permit fees & utility connections fees', 'Comprehensive planning with thorough cost analysis to prevent surprises', 'Refine budget parameters based on design decisions'],
     'Design & discovery is billed separately, outside the construction agreement. Typical cost: $2,500 and up, depending on the number of hours involved. We will guide you through your financing options and pre-construction planning to create a clear path forward.'),
    ('Step 3: Sign construction agreement', 'During this step, we:',
     ['Complete detailed cost analysis and projections', 'Establish payment schedules and milestones', 'Develop detailed project timeline',
      'Review client task list regarding choices and selections during the build phase',
      'Sign off on the construction agreement and submit deposit for construction drawings, permitting fees and siteplan if needed (typically $5,000 to $30,000 deposit depending on project scope)'],
     'Our goal is to ensure you have complete clarity and confidence before we begin construction.'),
    ('Step 4: We secure permits & approvals', 'If applicable, we manage all aspects of:',
     ['Building permit applications and submissions', 'Zoning compliance verification', 'Environmental considerations', 'Historical district approvals',
      'HOA or covenant reviews', 'Health department approvals', 'Site development permits', 'Utility connection permits'],
     'Our team coordinates with all relevant authorities to ensure a smooth approval process.'),
    ('Step 5: Build', '',
     ['Maintain constant communication and progress updates with you', 'Coordinate all sitework including grading, drainage, and foundation preparation',
      'Handle utility company coordination for power, water, and sewer connections or well/septic', 'Bi-weekly progress, budget and timeline updates via Zoom and site visits as needed',
      'Internal quality checks at key construction milestones', 'Handle all building inspector requirements and scheduling',
      'Optional job site camera for 24/7 remote viewing – perfect for out-of-state clients (~$50/mo)', 'Manage timeline and budget throughout the build phase while addressing any questions or concerns promptly',
      'Welcome design and functional refinements during construction with upfront pricing for changes and upgrades', 'Minimize disruption to any existing spaces if applicable', 'Ensure cleanliness and site security'],
     'We actively manage every aspect of construction while keeping you informed and involved to help ensure your home is built how you want with no surprises.'),
    ('Step 6: Certificate of occupancy', 'As we near completion:',
     ['Conduct detailed walkthrough inspections', 'Complete all punch list items', 'Ensure all systems are fully operational', 'Provide systems orientation and training',
      'Review warranty information and coverage', 'Deliver owner’s manuals and documentation', 'Provide a digital record of all specifications, selections and paint colors',
      'Schedule final inspections and obtain occupancy permits', 'Professional deep cleaning', 'Regular check-ins during your first months after the build is complete'],
     'We ensure a smooth transition into your new home and provide ongoing support to give you complete peace of mind well beyond your final payment to us because your happiness is extremely important to us and our reputation is everything.'),
    ('Step 7: Celebrate beginnings', '',
     ['Host a housewarming celebration at our expense to showcase your new home', 'Welcome back the craftspeople who built your home to see their finished masterpiece',
      'Watch with pride as our subcontractors and vendors share their craftsmanship to your guests', 'Invite friends and family to experience first-hand your custom home',
      'Tell others about your experience online and through direct referrals', 'Join our community of satisfied, happy homeowners who experienced no surprises during the process and wouldn’t change a thing',
      'Stay connected for future home care guidance and support'],
     'We believe building a custom home should be enjoyable, which is why we love celebrating with our clients and giving our dedicated craftspeople the chance to see their finished work being enjoyed!'),
]
process_sections = [
    header('Our process', 'Your 7-step expert guided journey', [
        'We believe every project should feel exciting and enjoyable, whether you are starting from the ground up or improving the home you already love. Our no-surprises philosophy means we discuss everything upfront, anticipate potential challenges, and keep you informed at every stage. The result is a smoother process that helps turn your vision into reality with clarity and confidence.'],
        [('Start a conversation', '#inquiry'), ('Read & print the 7 steps', PDF_7_STEPS)]),
]
for i, (t, intro, bl, outro) in enumerate(STEPS):
    process_sections.append(step_block(t, intro, bl, outro, warm=(i % 2 == 1), anchor=f'step-{i + 1}'))
from journey import journey_section
process_sections.insert(1, journey_section())
process = pattern('Process page', 'nhh/process', 'The 7-step process page, with the current site copy.', process_sections)

# ---------------------------------------------------------------- About Us
about = pattern('About Us page', 'nhh/about-us', 'The About Us page, with the current site copy and the team.', [
    header('About us', 'About Next Horizon Homes', [
        'For over 22 years, Next Horizon Homes has helped clients in the Lake Norman to Lake Hickory area create custom homes, transformative renovations, and development opportunities with a process built on craftsmanship, communication, and care.'],
        [('Start a conversation', '#inquiry'), ('Meet the team', '/our-team/')]),
    split('Who we are', WHO, warm=True),
    lifestyle_split('truck/truck-front-trees.webp', 'The Next Horizon Homes truck with the company logo on the door', 'Locally owned, on site all week', [
        'Our office is in Denver, NC, and our team is out on job sites across the area throughout the week. If you see one of our Carolina Blue trucks, come say hello.'],
        checks=['Office at 7680 Townsend Dr. in Denver, NC', 'One point of contact from the first call to the final walkthrough', 'Veteran-owned and locally run'],
        eyebrow_text='Look for the Carolina Blue trucks', ratio='4/5', reverse=True, extra=veteran_badge()),
    remote_split(MATT_PHOTO, 'Matt Phillips, founder of Next Horizon Homes', 'Leadership built on trust, experience, and relationships', LEAD, eyebrow_text='Led by Matt Phillips'),
    book_section(),
    items('Our 7-step process', '', [
        ('1. Share your vision with us', 'Every great project starts with a conversation. We take the time to understand your goals, lifestyle, design preferences, and long-term vision for your home. Whether you’re building a custom home or transforming your existing space, this initial consultation helps us align your ideas with a realistic plan and budget.'),
        ('2. Design & discovery phase', 'This is where your vision begins to take shape. During our structured Design & Discovery phase, we collaborate on layouts, selections, functionality, and overall project planning. We evaluate the details that matter most — from architectural concepts and finishes to timelines and investment expectations — ensuring the project is thoughtfully planned before construction begins.'),
        ('3. Sign construction agreement', 'Once the design, scope, and project details are finalized, we prepare a clear construction agreement outlining the work, timeline, and project expectations. Our goal is to provide transparency and confidence before construction officially begins, so you know exactly what to expect moving forward.'),
        ('4. We secure permits & approvals', 'Our team handles the coordination of permits, approvals, and required documentation to help keep your project moving smoothly. We work closely with local municipalities, inspectors, and trade partners to ensure all work is properly approved and compliant before construction starts.'),
        ('5. Build', 'With planning complete, construction begins. Throughout the build process, we maintain consistent communication, provide progress updates, and oversee every phase with attention to craftsmanship and detail. From site preparation to final finishes, our team is committed to delivering a smooth experience and exceptional results.'),
        ('6. Certificate of occupancy & final walkthrough', 'Before project completion, we conduct detailed inspections and walkthroughs to ensure every element meets our quality standards. We review the finished space with you, answer questions, provide warranty information, and make sure you feel confident and excited about your new home or renovation.'),
        ('7. Celebrate new beginnings', 'The final step is our favorite — welcoming you home. Whether it’s a custom home, renovation, or transformed living space, we believe every project marks the beginning of a new chapter. We’re proud to celebrate this milestone with our clients and remain a trusted resource long after the project is complete.')],
        warm=True),
    team_section('Meet the people behind the process', TEAM_INTRO),
    items('C.R.A.F.T.', 'The principles behind every project.', [
        ('Craftsmanship that lasts', 'Every detail matters. We take pride in building homes and spaces that endure.'),
        ('Rooted in community', 'As a local builder, we invest in the neighborhoods we build in and care about our long-term impact.'),
        ('Accountability at every level', 'We own the process from design to delivery and hold ourselves and our partners to the highest standard.'),
        ('Forward momentum', 'We constantly seek better ways to serve, grow, and improve, from adopting better technology to refining our systems.'),
        ('Trust', 'We build lasting trust with clients, partners, and each other through honesty, reliability, and consistent follow-through.')],
        eyebrow_text='Our values', warm=True),
    items('Built around relationships, craftsmanship, and long-term value', '', [
        ('Our vision', 'At Next Horizon Homes, our vision is to redefine what it means to build and live well in the Lake Norman to Lake Hickory area by delivering custom homes, transformative renovations, and purpose-driven communities that reflect our commitment to craftsmanship, client experience, and long-term value.'),
        ('Our mission', 'We build more than homes— we build lasting relationships by listening deeply, delivering with precision, and creating spaces our clients are proud to live in, invest in, and share with others.')]),
    split('Distinctive design and development from Lake Norman to Lake Hickory', [
        'Next Horizon Homes proudly builds throughout the Lake Norman to Lake Hickory area, serving communities including Denver, Iron Station, Maiden, Lincolnton, and Sherrills Ford. We focus on custom home building, renovations, and land development throughout this growing region of North Carolina, with experience in both waterfront and inland properties.',
        '7680 Townsend Dr., Denver, NC 28037 · <a href="tel:+17049660510">(704) 966-0510</a> · NC GC License #82063'],
        warm=True, extra=f'<!-- wp:nhh/remote-image {json.dumps({"url": BADGE, "alt": "America’s Trusted Builders", "width": "180px"})} /-->'),
])

# ---------------------------------------------------------------- Our Team
team = pattern('Our Team page', 'nhh/our-team', 'The Our Team page, with the current site copy.', [
    header('Our team', 'A team built to guide you, start to finish', [
        'Our leadership, design, project management, and support team work together to bring clarity, craftsmanship, and care to every custom home and renovation we build.'],
        [('Start a conversation', '#inquiry'), ('About Next Horizon Homes', '/about-us/')]),
    team_section('Meet the people behind the process', TEAM_INTRO),
    remote_split(MATT_PHOTO, 'Matt Phillips, founder of Next Horizon Homes', 'Leadership built on trust, experience, and relationships', LEAD, eyebrow_text='Led by Matt Phillips', warm=True),
    book_section(),
    split('Who we are', WHO),
])

# ---------------------------------------------------------------- Warranty
warranty = pattern('Warranty page', 'nhh/warranty', 'The 10-year insured warranty page, with the current site copy.', [
    header('Warranty', '10-year insured warranty for added confidence', [
        'Our warranty program includes three distinct coverage periods designed to protect different parts of your home over time. Year 1 covers workmanship and materials. Years 1 through 2 cover major systems, often referred to as inside-the-wall coverage. Years 1 through 10 cover structural elements. Rather than speaking in general terms, this warranty is intended to be clear, specific, and easy to understand.'],
        [('Request a copy', '#inquiry'), ('Our process', '/process/')]),
    items('What our warranty covers', 'Next Horizon Homes remains responsible for structural coverage during years 1 and 2. Beginning in year 3 and continuing through year 10, structural coverage is backed by Zurich through PWSC.', [
        ('Year 1 coverage', 'Workmanship and materials coverage for the first year of homeownership.'),
        ('Years 1–2 coverage', 'Major systems coverage for the first two years, including inside-the-wall protection.'),
        ('Years 3–10 insurance-backed structural coverage', 'Long term structural protection for major structural elements during years 3 through 10, backed by Zurich through PWSC. Structural coverage during years 1 and 2 remains the responsibility of Next Horizon Homes.'),
        ('Insurance-backed', 'Administered by PWSC and backed by Steadfast Insurance, a member of Zurich North America Group.')],
        eyebrow_text='Clear coverage, backed by insurance', warm=True),
    split('Built-in protection that goes beyond closing', [
        'Next Horizon Homes serves the Lake Norman to Lake Hickory area with custom home building, renovations, and land development backed by local experience, quality craftsmanship, and a no surprises approach. Whether you are building from the ground up or improving the home you already own, the team focuses on clear communication, smart planning, and lasting results.']),
    bullets_section('Why this matters', '', ['Insured warranty', 'Clear written standards', 'No claims filing fees', 'Transferrable coverage', '10-year structural protection'], warm=True),
    faq('Warranty FAQs', [
        ('How long is the warranty?', 'Our warranty follows a 1, 2, and 10-year structure: 1 year for workmanship and materials, 2 years for major systems, and 10 years for structural elements.'),
        ('Is the warranty insured?', 'Yes. The program is administered by PWSC and backed by Steadfast Insurance, a member of Zurich North America Group.'),
        ('Are there any deductible or claims filing fees?', 'No. The program states there is never any deductible or fee to submit a claim.'),
        ('Is the warranty transferrable?', 'Yes. The warranty is fully transferable to subsequent homeowners, with no fee to complete the transfer.'),
        ('What happens if there is a dispute?', 'The warranty program includes a detailed dispute resolution process. However, there is an arbitration filing fee of $80.')]),
    split('Request a copy of our 10-year insured warranty', [
        'If you’d like to learn more about what is covered, how the warranty works, or how this protection compares to other builders, our team would be happy to walk you through it. We can also provide a copy of the warranty document upon request.']),
])

for name, body in [('process.php', process), ('about-us.php', about), ('our-team.php', team), ('warranty.php', warranty)]:
    open(os.path.join(OUT, name), 'w').write(body)
    print(name, len(body))
