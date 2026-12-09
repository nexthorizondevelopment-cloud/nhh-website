"""Community (neighborhood) pages, the Communities hub and the Service Areas hub.

Copy taken from the live pages on 2026-12-07. The nine community pages on the live
site are one template with the neighborhood name swapped in. Differences from the
live pages are logged in docs/community-pages.md.
"""
import os, sys
sys.path.insert(0, os.path.dirname(__file__))
from blocks import *
from service_map import map_section, hood_map_section

OUT = os.path.join(os.path.dirname(__file__), '../../wordpress/themes/nhh-theme/patterns')

COMMUNITIES = [
    ('sailview', 'Sailview'),
    ('sailview-east-harbor-oaks', 'Sailview East / Harbor Oaks'), ('the-peninsula', 'The Peninsula'),
    ('the-point', 'The Point'), ('verdict-ridge', 'Verdict Ridge'), ('westport', 'Westport'),
    ('pebble-bay', 'Pebble Bay'), ('the-farms', 'The Farms'),
]

VIMEO = 'https://vimeo.com/1034470138'

VALUES = [
    ('Remodel and Renovation Specialist', 'From full home updates to kitchens, baths, and additions, we help homeowners transform existing spaces with thoughtful planning and lasting craftsmanship.'),
    ('Clear and Honest Communication', 'We believe every project should be guided by realistic expectations, regular updates, and a straightforward process that keeps clients informed from start to finish.'),
    ('Precision Project Management', 'Our team brings a detail focused approach to planning, coordination, and execution so every project stays aligned with your goals, timeline, and vision.'),
    ('Trusted Lake Norman to Lake Hickory Builder', 'With deep roots in the Lake Norman to Lake Hickory area, we understand the homes, communities, and expectations that matter most to local homeowners.'),
    ('Trust', 'We build lasting trust with clients, partners, and each other through honesty, reliability, and consistent follow-through.'),
]


# Extra videos for single community pages: slug -> (heading, YouTube URL).
EXTRA_VIDEOS = {
    'the-point': ('Is Your Home Living Up to the Address?', 'https://www.youtube.com/watch?v=xpe4upyv7rA'),
    'the-peninsula': ('Living in The Peninsula but Your Home Feels Dated?', 'https://www.youtube.com/watch?v=8PeNLHT6ZLw'),
    'verdict-ridge': ('Verdict Ridge Homeowners: Your Next Chapter Starts Here', 'https://www.youtube.com/watch?v=M69KEOjVSYc'),
    'sailview': ('Your Sailview Home Has More Potential Than You Think', 'https://www.youtube.com/watch?v=46Ih7xPSoto'),
}


def youtube(h2, url):
    emb = (f'<!-- wp:embed {{"url":"{url}","type":"video","providerNameSlug":"youtube","responsive":true,"className":"wp-embed-aspect-16-9 wp-has-aspect-ratio"}} -->\n'
           f'<figure class="wp-block-embed is-type-video is-provider-youtube wp-block-embed-youtube wp-embed-aspect-16-9 wp-has-aspect-ratio"><div class="wp-block-embed__wrapper">\n{url}\n</div></figure>\n<!-- /wp:embed -->')
    inner = ('<!-- wp:group {"layout":{"type":"constrained","contentSize":"960px"}} -->\n<div class="wp-block-group">'
             + h(2, h2) + '\n\n' + emb + '</div>\n<!-- /wp:group -->')
    return band([inner])


def vimeo(h2):
    # The founder video is private on Vimeo and only allows embedding on approved domains, so
    # WordPress's oEmbed lookup fails and shows the bare link. Use the player iframe, as the live site does.
    vid = VIMEO.rsplit('/', 1)[1]
    emb = ('<!-- wp:html -->\n<div class="nhh-video"><iframe src="https://player.vimeo.com/video/' + vid + '?title=0&amp;byline=0&amp;portrait=0" '
           'title="Learn more from our founder" allow="autoplay; fullscreen; picture-in-picture" allowfullscreen loading="lazy"></iframe></div>\n<!-- /wp:html -->')
    inner = ('<!-- wp:group {"layout":{"type":"constrained","contentSize":"960px"}} -->\n<div class="wp-block-group">'
             + h(2, h2) + '\n\n' + emb + '</div>\n<!-- /wp:group -->')
    return band([inner])


def head(title, slug, desc):
    return f"""<?php
/**
 * Title: {title}
 * Slug: {slug}
 * Categories: nhh-pages
 * Description: {desc}
 *
 * @package NHH_Theme
 */
?>
"""


from neighborhoods_list import REWRITTEN, MERGED

for slug, name in COMMUNITIES:
    if slug in REWRITTEN or slug in MERGED:  # researched pages come from neighborhoods.py
        continue
    sections = [
        header(f'{name} neighborhood', f'{name} Neighborhood Home Renovations', [
            E(f'If you live in the {name} neighborhood and are planning a kitchen renovation, primary suite upgrade, whole home update, or structural redesign in 2026, now is the time to start. Design and planning slots fill early.')],
            [('Start your project', '#inquiry'), ('View projects', '/projects/')]),
        items('23 Years Building and Renovating the Most Valuable Homes from Lake Norman to Lake Hickory',
              'For over two decades, Next Horizon Homes has helped homeowners across the Lake Norman to Lake Hickory area build, renovate, and improve their homes with confidence. Our team is known for quality craftsmanship, clear communication, and a process designed to keep projects moving forward with precision and care.',
              [(a, E(b)) for a, b in VALUES], eyebrow_text='Why choose Next Horizon Homes', warm=True, per_row=3),
        projects('See What We Build', 'Explore a selection of custom homes and renovation projects from Next Horizon Homes. From ground up builds to thoughtfully updated interiors, each project reflects our focus on craftsmanship, functionality, and lasting quality.', 'renovation'),
    ]
    if slug in EXTRA_VIDEOS:  # founder section only where there is a YouTube video (Vimeo dropped, Matt 2026-12-08)
        sections.insert(1, youtube('Learn More from our Founder', EXTRA_VIDEOS[slug][1]))
    cta = f'If you already love living in {name} but want more from your home, Next Horizon Homes is here to help. Whether you are considering a custom renovation, interior remodel, addition, or a larger update to better fit your lifestyle, our team brings local experience, thoughtful planning, and quality craftsmanship to every project.'
    form = inquiry_for(name, cta).replace(f'Let’s Talk About Your {name}, NC Home', f'Let’s Talk About Your {name} Home').replace('Ready to start the conversation?', 'Ready to start your project?')
    body = (head(f'{name} community page', f'nhh/community-{slug}', f'The {name} neighborhood page, with the current site copy.')
            + '\n\n'.join(sections) + '\n\n' + form)
    open(os.path.join(OUT, f'community-{slug}.php'), 'w').write(body)
    print('wrote', slug)

# ---------------------------------------------------------------- Communities hub
links = ', '.join(f'<a href="/{s}/">{E(n)}</a>' for s, n in COMMUNITIES[:-1]) + f' and <a href="/{COMMUNITIES[-1][0]}/">{E(COMMUNITIES[-1][1])}</a>'
hub = [
    header('Neighborhoods', 'Neighborhoods we build and renovate in', [
        'Next Horizon Homes works with homeowners in neighborhoods across the Lake Norman to Lake Hickory area. Choose your neighborhood to see how we can help with a renovation, addition or new home.'],
        [('Start a conversation', '#inquiry'), ('View projects', '/projects/')]),
    hood_map_section(),
    items('Neighborhoods', '', [(n, f'<a href="/{s}/">{E(n)} Neighborhood Home Renovations</a>') for s, n in COMMUNITIES], warm=True, per_row=3),
]
open(os.path.join(OUT, 'communities.php'), 'w').write(
    head('Communities hub', 'nhh/communities', 'Lists the neighborhood pages.') + '\n\n'.join(hub)
    + '\n\n<!-- wp:pattern {"slug":"nhh/service-areas-strip"} /-->\n\n<!-- wp:pattern {"slug":"nhh/inquiry"} /-->\n')
print('wrote communities hub')

# ---------------------------------------------------------------- Service Areas hub
TOWNS = [('denver-nc', 'Denver, NC'), ('lincolnton-nc', 'Lincolnton, NC'), ('sherrills-ford-nc', 'Sherrills Ford, NC'),
         ('maiden-nc', 'Maiden, NC'), ('iron-station-nc', 'Iron Station, NC'), ('cornelius-nc', 'Cornelius, NC'),
         ('mooresville-nc', 'Mooresville, NC'), ('huntersville-nc', 'Huntersville, NC'), ('davidsonnc', 'Davidson, NC'),
         ('troutman-nc', 'Troutman, NC'), ('statesville-nc', 'Statesville, NC'), ('newton-nc', 'Newton, NC'), ('conover-nc', 'Conover, NC'), ('hickory-nc', 'Hickory, NC'),
         ('lake-hickory', 'Lake Hickory, NC')]
SA_FAQ = [
    ('What areas does Next Horizon Homes serve in the Lake Norman to Lake Hickory region?', 'Next Horizon Homes proudly serves the Lake Norman to Lake Hickory area, including Denver, Lincolnton, Sherrills Ford, Maiden, and Iron Station, while also working in nearby communities such as Cornelius, Mooresville, Troutman, Statesville, Huntersville, Davidson, Newton, Conover and Hickory.'),
    ('How do I know which area between Lake Norman and Lake Hickory is the best fit for my custom home?', 'The best area depends on what matters most to you. Some buyers want waterfront living or lake access, while others prefer larger homesites, more privacy, a small-town feel, or easier access to Charlotte. We help clients think through lifestyle, location, and property goals before building.'),
    ('Are waterfront and inland properties both available in the Lake Norman to Lake Hickory area?', 'Yes. The Lake Norman region offers a mix of waterfront homesites, lake-access communities, and inland properties with more land and flexibility. Each option offers a different type of lifestyle and building opportunity.'),
    ('Which areas are best for more privacy and larger homesites?', 'Areas like Maiden, Iron Station, and parts of Lincolnton are often attractive to buyers looking for more space, a quieter setting, and room to build a home with greater privacy.'),
    ('Which areas are best for lake lifestyle and water access?', 'Sherrills Ford, Cornelius, and parts of Mooresville are especially popular for buyers who want to be closer to the water, enjoy outdoor living, and take advantage of the Lake Norman lifestyle.'),
    ('Can Next Horizon Homes help if I am still deciding where to build?', 'Yes. If you are still comparing areas or looking at different properties, our team can help you think through the options and identify locations that best fit your vision, lifestyle, and long-term goals.'),
    ('Do you work with both full-time residents and people building a second home?', 'Yes. The Lake Norman to Lake Hickory area appeals to a wide range of buyers, including full-time homeowners, families relocating to the area, and those looking to build a second home or retreat near the lake.'),
    ('What makes the Lake Norman to Lake Hickory area appealing for custom home building?', 'The Lake Norman to Lake Hickory area offers a strong mix of scenic surroundings, growing communities, more land opportunities, and a lifestyle that balances convenience with a more relaxed pace. It gives homeowners the chance to build something personal in a setting that fits the way they want to live.'),
]
land = band([
    '<!-- wp:group {"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between","verticalAlignment":"center"}} -->\n<div class="wp-block-group">'
    + h(2, 'Free Land Evaluation') + '\n\n' + buttons([('Claim Your Free Land Evaluation', '#inquiry')]) + '</div>\n<!-- /wp:group -->'], top='48px', bottom='48px')

sa = [
    header('Service areas', 'Service Areas', [
        'Next Horizon Homes proudly serves homeowners and property owners throughout the Lake Norman to Lake Hickory area, including Denver, Iron Station, Maiden, Lincolnton, and Sherrills Ford. With deep local experience and an understanding of both waterfront and inland properties, our team brings thoughtful guidance, quality craftsmanship, and a personalized approach to every project.',
        'Whether you are planning a custom home, renovation, or exploring the potential of your property, we are committed to helping clients across the Lake Norman to Lake Hickory region move forward with clarity and confidence.'],
        [('Start a conversation', '#inquiry'), ('Browse home plans', '/custom-home-plans/')]),
    map_section(),
    land,
    items('Explore the Spaces We Help Transform', 'Take a closer look at the types of projects we complete for homeowners across the Lake Norman to Lake Hickory area, from full home updates to kitchens, bathrooms, and additions designed for the way people live now.',
          [(n, f'<a href="/{s}/">Building and renovating in {E(n)}</a>') for s, n in TOWNS], eyebrow_text='Proudly serving the Lake Norman to Lake Hickory area', warm=True, per_row=3),
    items('Stay Where You Are and Build Around the Life You Want', 'If you are happy with your home and location but need more space, better flow, or a fresh new look, Next Horizon Homes can help. From full renovations and interior remodeling to thoughtfully designed additions, our team helps Lake Norman and Lake Hickory homeowners transform the homes they already love.',
          [('Full Renovation', 'Rework your existing home with a renovation that improves function, style, and everyday living. <a href="#inquiry">Start your project</a>'),
           ('Remodeling', 'Update kitchens, bathrooms, living spaces, and more with remodeling designed around your goals and lifestyle. <a href="#inquiry">Explore options</a>'),
           ('Additions', 'Create the extra space you need with an addition that looks like it was always part of the house. <a href="#inquiry">Talk with our team</a>')], per_row=3),
    faq('Service Area FAQs', [(q, E(a)) for q, a in SA_FAQ]),
]
sa_form = inquiry_for('x', 'Whether you are planning a full home remodel, a kitchen or bathroom renovation, or an addition to create more space, Next Horizon Homes is here to help. Our team will guide you through the process with local expertise, thoughtful planning, and craftsmanship built around your goals.').replace('Let’s Talk About Your x, NC Home', 'Let’s Talk About Your Renovation')
open(os.path.join(OUT, 'service-areas.php'), 'w').write(
    head('Service Areas page', 'nhh/service-areas', 'The Service Areas hub, with the current site copy.') + '\n\n'.join(sa) + '\n\n' + sa_form)
print('wrote service areas')
