"""Home page: photo-rich, with icon cards, checkmark lists, a credentials strip and stats (0.6.0).

Stock lifestyle photos (Pexels) are never captioned as clients; project photos are NHH's own.
"""
import os, sys
sys.path.insert(0, os.path.dirname(__file__))
from blocks import *

OUT = os.path.join(os.path.dirname(__file__), '../../wordpress/themes/nhh-theme/patterns')

sections = [
    '<!-- wp:pattern {"slug":"nhh/hero-home"} /-->',
    proof_strip([
        ('star', '35+ five-star Google reviews'),
        ('flag', 'Veteran-owned'),
        ('calendar', '22+ years building'),
        ('award', 'NAHB &amp; LNHBA member'),
        ('shield', 'NC GC License #82063'),
    ]),
    mosaic('This is Next Horizon Homes.',
           'Veteran-owned and led by Matt Phillips, we design and build custom homes and renovations from Lake Norman to Lake Hickory. One point of contact, straight answers and no surprises, from the first conversation to the final walkthrough.',
           [('services/renovations.webp', 'Two-story great room with arched windows after an interior renovation in Mooresville'),
            ('projects/whitewash-kitchen.webp', 'White kitchen with a navy island in the Whitewash Trail custom home'),
            ('services/custom-homes.webp', 'Custom lake home on Wateredge Drive in Sherrills Ford'),
            ('projects/waterford-living.webp', 'Living room with a stone fireplace in the Waterford Drive renovation'),
            ('projects/whitewash-fireplace.webp', 'Family room with a navy fireplace wall in the Whitewash Trail custom home')],
           eyebrow_text='Custom homes & renovations'),
    icon_cards('Start from your land, a plan or the home you have', '', [
        ('home', 'Custom Homes', 'Designed and built from the ground up, around your land and the way you live.', ('Custom homes', '/custom-homes/')),
        ('lot', 'Build on Your Lot', 'A new home on land you already own, with the lot evaluated before anything is drawn.', ('Build on your lot', '/custom-homes/build-on-your-lot/')),
        ('plan', 'Home Plans', 'Luxury and lake plans to start from and make your own.', ('Browse home plans', '/custom-home-plans/')),
        ('key', 'ADUs', 'Guest houses, in-law suites, pool houses and garages.', ('Accessory dwelling units', '/accessory-dwelling-units/')),
        ('hammer', 'Renovations', 'Kitchens, baths, additions and whole-home updates.', ('Renovations', '/renovations/')),
        ('sun', 'Outdoor Living', 'Screened porches, sunrooms, decks, outdoor kitchens and boathouses.', ('Outdoor living', '/outdoor-living/')),
    ], eyebrow_text='Ways to build', warm=True),
    lifestyle_split('life/family-dock-sunset.webp', 'Children sitting on a lake dock at sunset',
                    'Built for life on the lake', [
                        'Whether your lot is on the water or a short drive from it, we design around the views, the light and the way your family wants to spend its weekends.'],
                    checks=['Homes placed to make the most of lake views', 'Screened porches, sunrooms and decks', 'Outdoor kitchens, pavilions and boathouses', 'Waterfront and inland lots from Lake Norman to Lake Hickory'],
                    eyebrow_text='Lake living', btns=[('Outdoor living', '/outdoor-living/')]),
    lifestyle_split('life/family-kitchen.webp', 'Mother and two children decorating a cake together at a kitchen island',
                    'Room for the people you love', [
                        'Kitchens that hold the whole family, guest suites for visiting parents, and space that grows with you.'],
                    checks=['Open kitchens and gathering spaces', 'Guest houses and in-law suites', 'Kitchen, bath and whole-home renovations', 'Additions that feel like they were always there'],
                    eyebrow_text='Made for family', btns=[('See our projects', '/projects/')], reverse=True, warm=True),
    interior_gallery('Inside our homes', 'A look inside a few of the homes we have built and renovated.', INTERIORS, eyebrow_text='Our interiors', link=('See all of our projects', '/projects/')),
    icon_cards('Why homeowners choose Next Horizon Homes', 'We are not just builders. We are locals who understand the land, the codes, and the expectations of homeowners from Lake Norman to Lake Hickory.', [
        ('flag', 'Veteran-led leadership', 'Every project is guided with accountability, discipline, and a strong commitment to doing things the right way.'),
        ('chat', 'No surprises approach', 'Clear expectations, honest communication, and regular updates throughout the process.'),
        ('lot', 'Local know-how', 'We live and work here and understand the details that matter when building around the lakes.'),
        ('award', 'Timeless craftsmanship', 'Homes built with care, precision, and lasting quality from the ground up.'),
    ], eyebrow_text='Why choose us', per_row=4, warm=True),
    stats('A builder you can count on', 'Most of our custom homes are completed in about 8 months, compared to the 10 to 12 months many builders take.', [
        ('Years building', '22+'), ('Five-star Google reviews', '35+'), ('Towns we serve', '10'), ('Typical custom build', '~8 mo')],
        warm=False),
    photo_strip('Life at the lake', 'Dock mornings, boat days and dinners on the deck. We build homes for the way families here actually live.', [
        ('life/dog-dock.webp', 'Dog walking down a wooden dock on a wooded lake'),
        ('life/kids-boat.webp', 'Father and two children in life jackets on a boat'),
        ('life/friends-deck.webp', 'Couple relaxing on a deck by the water at sunset'),
        ('life/wine-dock.webp', 'Two glasses of white wine on a wooden dock')],
        eyebrow_text='Lake life', warm=True),
    icon_cards('Three steps to get started', '', [
        ('chat', 'Consultation', 'A complimentary conversation about your goals, property, budget, and timeline. This sets the right expectations from day one.'),
        ('plan', 'Planning', 'Lot evaluation, design ideas, scope, and selections, organized so your vision moves forward with fewer unknowns.'),
        ('crane', 'Build', 'Quality craftsmanship, trusted coordination, and communication that stays clear from groundbreaking to walkthrough.', ('See all 7 steps', '/process/')),
    ], eyebrow_text='Our process'),
    lifestyle_split('life/couple-porch.webp', 'Couple with their dogs on a covered front porch',
                    'Porches made for slow mornings', [
                        'Covered porches, screened porches and sunrooms are some of our favorite things to build, because they are where people actually spend their time.'],
                    checks=['Screened and covered porches', 'Sunrooms and porch enclosures', 'Decks, pergolas and outdoor kitchens'],
                    eyebrow_text='Outdoor living', btns=[('Outdoor living', '/outdoor-living/')]),
    lifestyle_split('truck/truck-studio.webp', 'Next Horizon Homes pickup truck with the company logo and Custom Homes | Renovations lettering',
                    'Look for the blue truck', [
                        'We are based in Denver, NC, and we are on our job sites every week. When you see the blue truck around the lake, that is our team on the way to a build or a renovation.'],
                    checks=['Office at 7680 Townsend Dr. in Denver, NC', 'One point of contact from the first call to the final walkthrough', 'Veteran-owned and locally run'],
                    eyebrow_text='Local and on site', btns=[('Call (704) 966-0510', 'tel:+17049660510')], reverse=True, warm=True, ratio='1141/520'),
    '<!-- wp:pattern {"slug":"nhh/featured-projects"} /-->',
    band([
        '<!-- wp:group {"style":{"spacing":{"margin":{"bottom":"40px"}}},"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between","verticalAlignment":"bottom"}} -->\n<div class="wp-block-group" style="margin-bottom:40px"><!-- wp:group {"layout":{"type":"default"}} -->\n<div class="wp-block-group">'
        + eyebrow('Available house designs') + '\n\n' + h(2, 'Luxury home plans to start from')
        + '\n\n' + p('Proven luxury designs we can build on your lot and adapt to your views and wish list.', '{"className":"nhh-measure"}', 'nhh-measure')
        + '</div>\n<!-- /wp:group -->\n\n'
        + p('<a href="/custom-home-plans/">Browse all home plans</a>', '{"className":"is-style-arrow-link"}', 'is-style-arrow-link')
        + '</div>\n<!-- /wp:group -->',
        '<!-- wp:nhh/plan-grid {"postType":"property","collection":"luxury","count":3,"useFilters":false} /-->',
        '<!-- wp:paragraph {"className":"nhh-plan-credit"} -->\n<p class="nhh-plan-credit">Plans are designed by The House Designers and shown with their permission.</p>\n<!-- /wp:paragraph -->',
    ]),
    photo_strip('Home is where life happens', 'We build the places where your best days happen: Saturday mornings on the dock, dinners that run late, and room for everyone, including the dog.', [
        ('life/kids-jump-dock.webp', 'Two children stretching on a lake dock on a summer day'),
        ('life/family-dinner-outdoor.webp', 'Family sharing an outdoor dinner'),
        ('life/family-dog.webp', 'Couple sitting on the floor with their dog at home'),
        ('life/dinner-lights.webp', 'Family dinner outdoors under string lights')],
        eyebrow_text='Life at home', warm=True),
    '<!-- wp:pattern {"slug":"nhh/service-areas-strip"} /-->',
    '<!-- wp:pattern {"slug":"nhh/cta-band"} /-->',
]

head = """<?php
/**
 * Title: Home page
 * Slug: nhh/page-home
 * Categories: nhh-pages
 * Description: The full home page: video header, credentials, project mosaic, services, lifestyle sections, process, projects and contact.
 *
 * @package NHH_Theme
 */
?>
"""
open(os.path.join(OUT, 'page-home.php'), 'w').write(head + '\n\n'.join(sections) + '\n')
print('wrote page-home')
