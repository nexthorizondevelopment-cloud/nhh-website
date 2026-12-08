"""Home page (0.6.2): lake video header, then NHH's own work first.

Direction: lead with our best work, brand used with restraint, copy in Matt's direct voice.
Stock lifestyle photography is limited to one lake section and never captioned as clients.
"""
import os, sys
sys.path.insert(0, os.path.dirname(__file__))
from blocks import *

OUT = os.path.join(os.path.dirname(__file__), '../../wordpress/themes/nhh-theme/patterns')

plans = band([
    '<!-- wp:group {"style":{"spacing":{"margin":{"bottom":"40px"}}},"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between","verticalAlignment":"bottom"}} -->\n<div class="wp-block-group" style="margin-bottom:40px"><!-- wp:group {"layout":{"type":"default"}} -->\n<div class="wp-block-group">'
    + eyebrow('Available house designs') + '\n\n' + h(2, 'Luxury plans to start from')
    + '\n\n' + p('Proven designs we can build on your lot and adapt to your views, your site and your list of must-haves.')
    + '</div>\n<!-- /wp:group -->\n\n'
    + p('<a href="/custom-home-plans/">Browse all home plans</a>', '{"className":"is-style-arrow-link"}', 'is-style-arrow-link')
    + '</div>\n<!-- /wp:group -->',
    '<!-- wp:nhh/plan-grid {"postType":"property","collection":"luxury","count":3,"useFilters":false} /-->',
    '<!-- wp:paragraph {"className":"nhh-plan-credit"} -->\n<p class="nhh-plan-credit">Plan designs and images are by The House Designers and shown with their permission. They are not homes we have built.</p>\n<!-- /wp:paragraph -->',
])

sections = [
    '<!-- wp:pattern {"slug":"nhh/hero-home"} /-->',
    proof_strip([
        ('star', '35+ five-star Google reviews'),
        ('flag', 'Veteran-owned'),
        ('calendar', '22+ years building'),
        ('award', 'NAHB &amp; LNHBA member'),
        ('shield', 'NC GC License #82063'),
    ]),
    mosaic('Homes built around the way you live.',
           'We design and build custom homes and major renovations from Lake Norman to Lake Hickory. You work with one team and one point of contact, and you get straight answers about cost, schedule and what your lot or your house can support.',
           [('services/renovations.webp', 'Two-story great room with arched windows after a renovation in Mooresville'),
            ('projects/whitewash-kitchen.webp', 'White kitchen with a navy island in the Whitewash Trail custom home'),
            ('projects/waterford-powder.webp', 'Powder room with botanical wallpaper and a brass mirror in the Waterford renovation'),
            ('projects/water-edge-kitchen.webp', 'Sage green kitchen with a wood island at the Water Edge custom home'),
            ('projects/waterford-living.webp', 'Living room with a fireplace between French doors in the Waterford renovation')],
           eyebrow_text='Our work', link=('See all of our projects', '/projects/')),
    lifestyle_split('services/custom-homes.webp', 'The Water Edge custom home on Lake Norman in Sherrills Ford',
                    'Custom Homes', [
                        'We start with your land. Before anything is drawn, we walk the lot with you and look at the grade, the drainage, the setbacks and where the views are. Then we design the house around what the site gives you.',
                        'Most of our custom homes are finished in about eight months.'],
                    checks=['Lot evaluation before design', 'Your plans, one of ours, or a design from scratch', 'One point of contact from first meeting to move-in'],
                    eyebrow_text='Build new', btns=[('Custom Homes', '/custom-homes/'), ('See Water Edge', '/projects/water-edge/')], ratio='3/2'),
    lifestyle_split('projects/waterford-open-kitchen.webp', 'Open kitchen and living area with a skylight in the Waterford renovation',
                    'Major Renovations', [
                        'Sometimes the right house is the one you already have. We take on whole-home remodels, kitchens, bathrooms and additions, including the framing changes that open a floor plan up.',
                        'At Waterford, that meant opening the kitchen to the living area and adding skylights to bring daylight into the middle of the house.'],
                    checks=['Whole-home remodels and additions', 'Kitchens and bathrooms', 'Structural and layout changes'],
                    eyebrow_text='Renovate', btns=[('Major Renovations', '/renovations/'), ('See Waterford', '/projects/waterford/')], reverse=True, warm=True, ratio='3/2'),
    link_row('More ways we can help', [
        ('Build on Your Lot', 'A new home on land you already own.', '/custom-homes/build-on-your-lot/'),
        ('Home Plans', 'Luxury and lake plans to start from.', '/custom-home-plans/'),
        ('ADUs', 'Guest houses, in-law suites and garages.', '/accessory-dwelling-units/'),
        ('Outdoor Living', 'Porches, sunrooms, decks and boathouses.', '/outdoor-living/'),
    ], eyebrow_text='Also'),
    detail_grid('The details we sweat', 'The difference shows up in the places you touch and look at every day.', [
        ('projects/waterford-range.webp', 'Range wall with a brass-trimmed hood in the Waterford renovation', 'A brass-trimmed hood over the range at Waterford.'),
        ('projects/water-edge-kitchen.webp', 'Sage cabinets running to the ceiling with lit glass-front uppers at Water Edge', 'Cabinets to the ceiling, with lit glass-front uppers, at Water Edge.'),
        ('projects/waterford-shower.webp', 'Walk-in shower with a patterned tile wall in the Waterford renovation', 'A patterned tile wall in the Waterford shower.'),
        ('projects/water-edge-bath.webp', 'Primary bath with a freestanding tub under a window at Water Edge', 'A freestanding tub under the window at Water Edge.'),
    ], eyebrow_text='Craftsmanship', warm=True),
    numbered_steps('How we guide you', 'Building or renovating means hundreds of decisions. We walk you through them in order, so you are never guessing about what comes next.', [
        ('Consultation', 'A complimentary conversation about your goals, property, budget and timeline. This sets the right expectations from day one.'),
        ('Planning', 'Lot evaluation, design, scope and selections, organized so your project moves forward with fewer unknowns.'),
        ('Build', 'Quality craftsmanship, trusted coordination and regular updates from groundbreaking to the final walkthrough.'),
    ], eyebrow_text='Our process'),
    stats('By the numbers', '', [
        ('Years building', '22+'), ('Five-star Google reviews', '35+'), ('Towns we serve', '10'), ('Typical custom build', '~8 mo')], warm=True),
    '<!-- wp:pattern {"slug":"nhh/featured-projects"} /-->',
    lifestyle_split('life/family-dock-sunset.webp', 'Children sitting on a lake dock at sunset',
                    'Built for life on the lake', [
                        'Whether your lot is on the water or a short drive from it, we place the house, the porches and the windows around the views, the light and the way your family spends its weekends.'],
                    checks=['Screened porches, sunrooms and decks', 'Outdoor kitchens, pavilions and boathouses', 'Waterfront and inland lots from Lake Norman to Lake Hickory'],
                    eyebrow_text='Lake living', btns=[('Outdoor Living', '/outdoor-living/')], warm=True),
    plans,
    lifestyle_split('truck/truck-carolina-blue.webp', 'Next Horizon Homes pickup truck with the company logo and Custom Homes | Renovations lettering',
                    'Look for the Carolina Blue trucks', [
                        'We are based in Denver, NC, and our team is out on our job sites throughout the week. When you see the Carolina Blue trucks around the lake, that is our team on the way to a build or a renovation.'],
                    checks=['Office at 7680 Townsend Dr. in Denver, NC', 'Veteran-owned and locally run'],
                    eyebrow_text='Local and on site', btns=[('Call (704) 966-0510', 'tel:+17049660510')], reverse=True, warm=True, ratio='1263/616'),
    '<!-- wp:pattern {"slug":"nhh/service-areas-strip"} /-->',
    '<!-- wp:pattern {"slug":"nhh/inquiry"} /-->',
]

head = """<?php
/**
 * Title: Home page
 * Slug: nhh/page-home
 * Categories: nhh-pages
 * Description: The full home page: video header, credentials, our work, Custom Homes and Major Renovations, details, process, projects, plans and the inquiry form.
 *
 * @package NHH_Theme
 */
?>
"""
open(os.path.join(OUT, 'page-home.php'), 'w').write(head + '\n\n'.join(sections) + '\n')
print('wrote page-home')
