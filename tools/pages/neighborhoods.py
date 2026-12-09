"""Neighborhood pages rewritten with local research (theme 0.6.44): batch 1.

Approved by Matt on 2026-12-09 from the doc "NHH Service Area Pages: Plan and Pilot Pages",
section "Neighborhoods batch 1". Sailview South now redirects to Sailview (core 0.6.39).
Facts come from public sources and Canopy MLS listing fields (counts only, no addresses).
communities.py skips these slugs. Run: python3 neighborhoods.py
"""
import os, sys
sys.path.insert(0, os.path.dirname(__file__))
from blocks import *
from town_local import A, OUT, sources, CHECKED
from local_helpers import checklist_band, text_band, process_band, work_band, EXTRA_VIDEOS, youtube

from neighborhoods_list import REWRITTEN

BUFFER = ('15A NCAC 02B .0614: Catawba River buffer rule', 'https://www.law.cornell.edu/regulations/north-carolina/15A-N-C-Admin-Code-02B-0614')
DUKE = ('Duke Energy Lake Services: permits for shoreline activities', 'https://www.duke-energy.com/community/lakes/services/permits-shoreline-activities')
EPA = ('U.S. EPA Renovation, Repair and Painting Program', 'https://www.epa.gov/lead/renovation-repair-and-painting-program')
DAVIDSON_ARCH = ('Davidson College Archives: luxury residential developments (The Peninsula, The Point)', 'https://davidsonarchivesandspecialcollections.org/uln/category/luxury-residential-developments/')
LINCOLN_APP = ('Lincoln County residential building permit application (lake setback)', 'https://www.lincolncountync.gov/DocumentCenter/View/7022')
LINCOLN_PI = ('Lincoln County Planning & Inspections', 'https://www.lincolncountync.gov/104')
MLS = ('Canopy MLS listing data, checked December 2026 (no individual listings shown)', 'https://www.canopymls.com/')
BTNS = [('Discuss your project', '#inquiry'), ('Call 704-966-0510', 'tel:+17049660510')]


def write(slug, name, sections, cta):
    head = f"""<?php
/**
 * Title: {name} community page
 * Slug: nhh/community-{slug}
 * Categories: nhh-pages
 * Description: The {name} neighborhood page, with local research (see docs/community-pages.md).
 *
 * @package NHH_Theme
 */
?>
"""
    sections = [hero_with_guide(sections[0], slug, name)] + sections[1:]
    if slug in EXTRA_VIDEOS:  # Matt's YouTube video, kept from the earlier page (Matt 2026-12-09)
        sections.insert(1, youtube('Learn More from our Founder', EXTRA_VIDEOS[slug][1]))
    body = head + '\n\n'.join(sections) + '\n\n<!-- wp:pattern {"slug":"nhh/service-areas-strip"} /-->\n\n' + inquiry_for(name, cta)
    open(os.path.join(OUT, f'community-{slug}.php'), 'w').write(body)
    print('wrote', slug)


# ------------------------------------------------------------------ The Peninsula
write('the-peninsula', 'The Peninsula', [
    header('Renovations and custom homes · The Peninsula, Cornelius', 'Renovating and Rebuilding in The Peninsula, Cornelius', [
        E('Most homes in The Peninsula were built as custom homes in the 1990s, and many are reaching the point where kitchens, baths, windows and outdoor spaces need more than a refresh.'),
        E('Before you plan the work, two sets of rules apply: the community’s architectural review and the Town of Cornelius’s lake and setback rules.')], BTNS),
    text_band('The Peninsula', 'A Custom-Home Community From 1989', [
        E('Crescent Communities began The Peninsula in 1989 as a planned community on Lake Norman, built around a private golf club.'),
        E('Lots were sold for custom homes, so the neighborhood has far more variety in style and layout than a production subdivision.')]),
    checklist_band('Start here', 'Two Approvals Before the Permit', None, [
        ('The Peninsula’s architectural review.', E('Listings in the community show architectural review as a deed restriction. Exterior changes, additions and pools go to the Architectural Review Committee before the county permit; ask the property owners association for its current guidelines.')),
        ('The Town of Cornelius.', E('A 50-foot setback from Lake Norman’s 760-foot contour for all structures, and nonconformity rules for houses that already sit closer than today’s rules allow.')),
        ('Then the permit.', E('Mecklenburg County issues building permits for the Town, including the Town’s zoning approval.')),
    ], warm=True, ordered=True),
    checklist_band('Before you set the scope', 'Renovating a 1990s Peninsula Home', None, [
        ('Systems and windows:', E('25 to 35 years in, original windows, HVAC, roofs and plumbing are often due together. Plan them with the remodel, not after it.')),
        ('Layouts:', E('closed kitchens, formal rooms and dated primary baths are the usual targets.')),
        ('Additions:', E('on a lake lot, the 50-foot setback usually rules out building toward the water.')),
        ('Utilities:', E('homes here are on public water and sewer, so adding a bedroom doesn’t raise a septic question.')),
    ]),
    text_band('Renovate or rebuild', 'Renovate or Rebuild?', [
        E('If a house already sits closer to the lake or the street than today’s rules allow, keeping part of it can preserve a position a new house couldn’t have.'),
        E('If the structure and systems need replacing anyway, rebuilding can make more sense. We price both when the decision is close.')], warm=True),
    work_band('Our Work Near The Peninsula', 'Our nearest project is a second-floor renovation elsewhere in Cornelius.', [
        ('Second-Floor Renovation', 'A new upstairs foyer floor and railing, reworked closets and updated rooms in Cornelius.', '/projects/second-floor-renovation-cornelius/', 'See the project'),
        ('Cornelius, NC', 'Renovate, add on or rebuild under the Town’s rules.', '/cornelius-nc/', 'Our Cornelius page'),
        ('Renovations', 'Whole-home renovations, additions and new layouts.', '/renovations/', 'Our renovation work'),
    ]),
    process_band('Design & Discovery: Decide With Real Plans and Real Numbers',
                 E('For a renovate-or-rebuild decision, Design & Discovery is where it gets settled. We study the house and the lot against the Town’s and the community’s rules, and when it’s close, we price both paths.')),
    faq('The Peninsula: Questions We Hear', [
        ('Do I need HOA approval to renovate in The Peninsula?', E('For exterior changes, additions, pools and similar work, yes. Interior-only work usually doesn’t need it, but check the current guidelines.')),
        ('How close to Lake Norman can I build?', E('Fifty feet from the 760-foot contour, under the Town of Cornelius’s code.')),
        ('Who issues building permits?', E('Mecklenburg County, acting for the Town of Cornelius.')),
        ('Is it better to renovate or rebuild?', E('It depends on the house’s position on the lot and the condition of its structure and systems. We price both when it’s close.')),
    ]),
    sources([
        DAVIDSON_ARCH,
        ('Livability: The Peninsula, Cornelius', 'https://livability.com/nc/cornelius/neighborhoods/the-peninsula/'),
        MLS,
        ('Town of Cornelius Land Development Code, amended through February 16, 2026', 'https://cms2.revize.com/revize/cornelius/Land%20Development%20Code%202-16-2026.pdf'),
        ('Mecklenburg County Code Enforcement: residential permitting', 'https://code.mecknc.gov/permitting'),
        BUFFER, DUKE,
    ]),
], 'Tell us your street or section, what you want to change, and whether you’re weighing a renovation against a rebuild.')

# ------------------------------------------------------------------ Westport
write('westport', 'Westport', [
    header('Renovations and custom homes · Westport, Denver', 'Renovating and Building in Westport, Denver', [
        E('Westport has some of the oldest lake homes on the west side of Lake Norman, alongside golf-course streets and newer custom homes.'),
        E('That range is what makes planning here different: an older lake cottage, a 1980s golf-course house and a new build on an empty lot each start with different questions.')], BTNS),
    text_band('Westport', 'Lake Cottages to Custom Homes', [
        E('Westport sits along several coves on the west shore of Lake Norman, in the northeast corner of Lincoln County. It is unincorporated, so Lincoln County handles zoning and permits.'),
        E('Its homes run from 1960s lake cottages and ranches to new custom homes, around the public Westport Golf Club.')]),
    checklist_band('Start here', 'What to Check First in Westport', None, [
        ('Sewer or septic.', E('Both exist in Westport. A septic system is sized by bedrooms, so it decides whether a bedroom addition can happen.')),
        ('HOA or no HOA.', E('Some sections have covenants and architectural review, and some have none. Read the recorded covenants for your street.')),
        ('The lake.', E('On lots created after June 30, 2001, Lincoln County calls for a 50-foot setback from the 760-foot full-pond line. The state buffer protects the first 50 feet of shoreline, and Duke Energy permits docks.')),
    ], warm=True, ordered=True),
    checklist_band('Before you set the scope', 'Renovating an Older Westport Home', None, [
        ('What’s behind the walls:', E('older lake homes have often been added onto more than once. We check structure, wiring, plumbing and moisture before the scope is set.')),
        ('Lead-safe work:', E('renovation in homes built before 1978 follows the EPA’s lead-safe rule.')),
        ('Renovate or rebuild:', E('on a good lake lot, a small older house is sometimes worth more as a site. We price both paths when it’s close.')),
    ]),
    checklist_band('Before you buy or design', 'Building New in Westport', None, [
        ('The survey first:', E('the lake setback, buffer, slope and septic area decide where the house can go.')),
        ('Covenants:', E('where they exist, they can set materials, size and the review schedule.')),
    ], warm=True),
    work_band('Our Work Near Westport', 'Our Denver projects are a few minutes from Westport.', [
        ('Denver Spec Home (2025)', 'A new home on a slab, from rebar and inspections to the finished house.', '/projects/denver-spec-home-2025-denver/', 'See the project'),
        ('Denver Room Renovation', 'A new sliding door, flooring, drywall and paint.', '/projects/denver-room-renovation-denver/', 'See the project'),
        ('Denver, NC', 'What the property lets you build, from our home base.', '/denver-nc/', 'Our Denver page'),
    ]),
    process_band('Design & Discovery: Plans and Numbers Before Construction'),
    faq('Westport: Questions We Hear', [
        ('Who issues building permits in Westport?', E('Lincoln County Planning & Inspections. Westport is unincorporated.')),
        ('Is my Westport home on sewer or septic?', E('Either is possible. Your permit records or the county will show which.')),
        ('Does Westport have an HOA?', E('Some sections do and some don’t. Check the covenants recorded for your lot.')),
        ('Can I add a bedroom on septic?', E('Often, but the system has to be checked against the new bedroom count first.')),
    ]),
    sources([
        ('Wikipedia: Westport, North Carolina (census-designated place, Lincoln County)', 'https://en.wikipedia.org/wiki/Westport,_North_Carolina'),
        ('Palmetto Park Realty: Westport (housing range)', 'https://www.palmettopark.com/denver/westport'),
        ('Howard Hanna: Denver, NC (Westport Golf Club, public course)', 'https://www.howardhanna.com/communities/denver-nc'),
        MLS, LINCOLN_APP, LINCOLN_PI, EPA, BUFFER, DUKE,
    ]),
], 'Tell us your street, whether the house is on sewer or septic if you know, and whether you’re renovating or building.')

# ------------------------------------------------------------------ The Point
write('the-point', 'The Point', [
    header('Renovations and additions · The Point, Mooresville', 'Renovating and Adding On in The Point, Mooresville', [
        E('The Point is a large estate community on the Brawley School Road peninsula, and most of its homes are now 15 to 25 years old. The work owners bring us here is usually an update to a large home: kitchens and baths, outdoor living, a pool or an addition.'),
        E('Two things shape that work before design: the owners association’s review and the septic system.')], BTNS),
    text_band('The Point', 'A Planned Community on 18 Miles of Shoreline', [
        E('The Point was planned in the 1990s on a peninsula with about 18 miles of Lake Norman shoreline.'),
        E('It has more than 860 lots, green space and walking trails, around a private 18-hole golf club designed by Greg Norman.')]),
    checklist_band('Start here', 'What to Check First in The Point', None, [
        ('The owners association.', E('The Point Owners Association keeps architectural and landscape guidelines and reviews many exterior changes.')),
        ('Septic and well.', E('Many listings here show a septic system and a community well. A septic permit is sized by bedrooms, and a pool or addition can’t sit on the drain field or repair area.')),
        ('Town or county.', E('Permits come from the Town of Mooresville inside town limits, and from Iredell County outside them. The county parcel map shows which applies.')),
        ('The lake.', E('The state’s 50-foot Catawba River buffer applies, and Duke Energy permits docks.')),
    ], warm=True, ordered=True),
    checklist_band('Before you set the scope', 'Updating a Home in The Point', None, [
        ('Kitchens, baths and primary suites', E('in homes from the late 1990s and 2000s.')),
        ('Outdoor living:', E('covered porches, outdoor kitchens and pools, planned around the septic area.')),
        ('Additions:', E('setbacks, the drain field and the association’s review decide where they fit.')),
    ]),
    work_band('Our Work Near The Point', 'We work across the Mooresville side of the lake.', [
        ('Lakeview Shores', 'A Mooresville lake project.', '/projects/lakeview-shores/', 'See the project'),
        ('Exterior Renovation & New Deck', 'An exterior renovation and a new deck in Mooresville.', '/projects/exterior-renovation-new-deck-mooresville/', 'See the project'),
        ('Mooresville, NC', 'Town or county, then the renovation.', '/mooresville-nc/', 'Our Mooresville page'),
    ]),
    process_band('Design & Discovery: Plans and Numbers Before Construction'),
    faq('The Point: Questions We Hear', [
        ('Do I need approval for a pool or addition in The Point?', E('Usually, yes. The owners association reviews many exterior changes against its guidelines.')),
        ('Is my home on septic?', E('Many in The Point are. Your permit records will show it, and we check before design.')),
        ('Who issues building permits?', E('The Town of Mooresville inside town limits; Iredell County outside them.')),
    ]),
    sources([
        DAVIDSON_ARCH,
        ('Allen Tate: The Point in Mooresville', 'https://blog.allentate.com/the-point-in-mooresville/'),
        ('Livability: The Point, Mooresville', 'https://livability.com/nc/mooresville/neighborhoods/the-point/'),
        MLS,
        ('Town of Mooresville Building Permitting & Inspections', 'https://mooresvillenc.gov/government/departments/building_permitting___inspections/'),
        BUFFER, DUKE,
    ]),
], 'Tell us your street, what you want to add or update, and whether you know where the septic system is.')

# ------------------------------------------------------------------ Sailview (Sailview South merged in)
write('sailview', 'Sailview', [
    header('Renovations and custom homes · Sailview, Denver', 'Renovating and Building in Sailview, Denver', [
        E('Sailview is one of the largest lake neighborhoods on the west side of Lake Norman. Many of its homes were built in the 2000s, and owners now come to us for kitchens, baths, outdoor living and the occasional addition.'),
        E('In Sailview, the HOA’s approval comes before Lincoln County’s permit.')], BTNS),
    text_band('Sailview', 'A Lake Community With Its Own Waterfront', [
        E('Sailview is a Crescent community on the west shore, with a lakeside clubhouse, pool, courts and trails.'),
        E('Many interior homes come with deeded boat slips at the community docks.')]),
    checklist_band('Start here', 'What to Check First in Sailview', None, [
        ('The HOA.', E('Exterior changes, fences, pools and additions need the association’s approval. Ask for the current guidelines and the review schedule.')),
        ('Lincoln County.', E('Zoning and building permits for unincorporated Denver.')),
        ('Waterfront lots.', E('A 50-foot setback from the 760-foot full-pond line on lots created after June 30, 2001, the state buffer, and Duke Energy for private docks.')),
    ], warm=True, ordered=True),
    checklist_band('Before you set the scope', 'Updating a Sailview Home', None, [
        ('Kitchens and primary baths', E('in homes from the 2000s.')),
        ('Outdoor living:', E('screened porches, covered patios and outdoor kitchens, with HOA approval.')),
        ('Utilities:', E('many homes are on county sewer, so a bedroom addition isn’t a septic question. Confirm for your lot.')),
    ]),
    work_band('Our Work Near Sailview', 'Our Denver projects are a few minutes from Sailview.', [
        ('Denver Room Renovation', 'A new sliding door, flooring, drywall and paint.', '/projects/denver-room-renovation-denver/', 'See the project'),
        ('Outdoor living', 'Covered porches, decks and outdoor rooms.', '/outdoor-living/', 'Our outdoor living work'),
        ('Denver, NC', 'What the property lets you build, from our home base.', '/denver-nc/', 'Our Denver page'),
    ]),
    process_band('Design & Discovery: Plans and Numbers Before Construction'),
    faq('Sailview: Questions We Hear', [
        ('Do I need HOA approval for a screened porch in Sailview?', E('Usually, yes, for any exterior change.')),
        ('Who issues building permits in Sailview?', E('Lincoln County Planning & Inspections.')),
        ('Can I build a private dock?', E('On a waterfront lot, with a Duke Energy permit and HOA approval. Interior homes use deeded slips at the community docks.')),
    ]),
    sources([
        ('Palmetto Park Realty: Sailview (amenities, deeded slips)', 'https://www.palmettopark.com/denver/sailview'),
        ('Lake Norman Mike: Sailview (Crescent, clubhouse)', 'https://lakenormanmike.com/denver-nc/sailview'),
        MLS, LINCOLN_APP, LINCOLN_PI, BUFFER, DUKE,
    ]),
], 'Tell us your street, what you want to change, and whether the HOA has already seen your plans.')
