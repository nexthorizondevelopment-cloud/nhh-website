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


# ================================================================== Batch 2 (approved 2026-12-09)
IREDELL = ('Iredell County Building Standards', 'https://www.iredellcountync.gov/169/Building-Standards')
MOORESVILLE_PERMITS = ('Town of Mooresville Building Permitting & Inspections', 'https://mooresvillenc.gov/government/departments/building_permitting___inspections/')
CATAWBA_BLDG = ('Catawba County Building Services', 'https://catawbacountync.gov/departments/utilities-and-engineering/building-services/')
CATAWBA_PROC = ('Catawba County: procedure for residential dwellings, additions and remodels', 'https://www.catawbacountync.gov/site/assets/files/5316/procedu_for_res_dwell.pdf')

# ------------------------------------------------------------------ The Farms
write('the-farms', 'The Farms', [
    header('Renovations and outdoor living · The Farms, Mooresville', 'Renovating and Adding On in The Farms, Mooresville', [
        E('The Farms is a neighborhood of large lots and big homes from the 2000s, on the Brawley School Road peninsula a short drive from Lake Norman.'),
        E('The work owners bring us here is mostly outdoor living, pools, kitchens and primary suites, and we’ve built here before.')], BTNS),
    text_band('The Farms', 'Large Lots Near the Lake', [
        E('The Farms dates from 2003, with most homes finished by the early 2010s. Homesites are larger than in most Mooresville subdivisions, with mature trees and a full set of community amenities, including boat storage.'),
        E('The public Hager Creek access area nearby gives residents a way onto Lake Norman.')]),
    checklist_band('Start here', 'What to Check First in The Farms', None, [
        ('Lake rights.', E('A home in The Farms doesn’t come with a dock, slip or private lake rights. Check each property.')),
        ('The HOA.', E('Exterior changes, pools and additions go to the association before permits.')),
        ('Town or county.', E('Permits come from the Town of Mooresville inside town limits and from Iredell County outside them.')),
        ('Septic or sewer.', E('Check your permit records before planning a pool or addition, because a drain field limits where they can go.')),
    ], warm=True, ordered=True),
    checklist_band('Before you set the scope', 'Updating a Home in The Farms', None, [
        ('Outdoor living:', E('screened porches, covered patios, outdoor kitchens and pools on the larger lots.')),
        ('Kitchens and primary suites', E('in homes from the 2000s.')),
        ('Additions:', E('setbacks, the septic area if there is one, and HOA review.')),
    ]),
    work_band('Our Work in The Farms', 'Our Cider Mill project is in The Farms.', [
        ('Cider Mill', 'Our project in The Farms, Mooresville.', '/projects/cider-mill/', 'See the project'),
        ('Lakeview Shores', 'A Mooresville lake project.', '/projects/lakeview-shores/', 'See the project'),
        ('Mooresville, NC', 'Town or county, then the renovation.', '/mooresville-nc/', 'Our Mooresville page'),
    ]),
    process_band('Design & Discovery: Plans and Numbers Before Construction'),
    faq('The Farms: Questions We Hear', [
        ('Does my home in The Farms come with lake access?', E('Not by itself. Docks and slips belong to individual properties, and the public Hager Creek access area is nearby.')),
        ('Do I need HOA approval for a pool or porch?', E('Usually, yes, for exterior changes.')),
        ('Who issues building permits?', E('The Town of Mooresville inside town limits; Iredell County outside them.')),
        ('Have you worked in The Farms?', E('Yes. Our Cider Mill project is here.')),
    ]),
    sources([
        ('Livability: The Farms, Mooresville', 'https://livability.com/nc/mooresville/neighborhoods/the-farms/'),
        ('Palmetto Park Realty: The Farms', 'https://www.palmettopark.com/mooresville/the-farms'),
        ('Neighborhoods.com: The Farms (dates from 2003)', 'https://neighborhoods.com/the-farms-mooresville-nc'),
        ('Real Geeks: The Farms (boat storage, Hager Creek)', 'https://findahomecarolina.realgeeks.com/the-farms/'),
        MLS, MOORESVILLE_PERMITS, IREDELL,
    ]),
], 'Tell us your street, what you want to add or update, and whether you know if the house is on septic.')

# ------------------------------------------------------------------ Verdict Ridge
write('verdict-ridge', 'Verdict Ridge', [
    header('Renovations and custom homes · Verdict Ridge, Denver', 'Renovating and Building in Verdict Ridge, Denver', [
        E('Verdict Ridge is Denver’s golf-course neighborhood, with patio homes and custom homes set along the fairways.'),
        E('Many homes date from the first years after the course opened, and owners now come to us for kitchens, baths, finished basements and porches that face the course.')], BTNS),
    text_band('Verdict Ridge', 'A Golf Community Since 1998', [
        E('The Verdict Ridge golf course opened in 1998. Homes have been built from 1999 to today, from patio homes to custom homes on and off the course.'),
        E('Club amenities are a separate membership.')]),
    checklist_band('Start here', 'What to Check First in Verdict Ridge', None, [
        ('The owners association.', E('Exterior changes go to the Verdict Ridge Owners Association. Some sections also have their own association.')),
        ('Lincoln County.', E('Zoning and building permits for unincorporated Denver.')),
        ('Golf-course lots.', E('Easements, drainage toward the course and what’s visible from the fairway shape decks, porches and fences.')),
    ], warm=True, ordered=True),
    checklist_band('Before you set the scope', 'Updating a Verdict Ridge Home', None, [
        ('Kitchens and primary baths', E('in homes from the late 1990s and 2000s.')),
        ('Finished basements', E('on sloped lots, with egress, moisture control and permits.')),
        ('Outdoor living:', E('screened porches and covered decks facing the course, with association approval.')),
        ('Utilities:', E('many homes are on public sewer and city water, so a bedroom addition isn’t a septic question. Confirm for your lot.')),
    ]),
    work_band('Our Work Near Verdict Ridge', 'Our Denver projects are a few minutes away.', [
        ('Denver Room Renovation', 'A new sliding door, flooring, drywall and paint.', '/projects/denver-room-renovation-denver/', 'See the project'),
        ('Barndominium with Basement', 'A new barndominium with a full basement in Denver.', '/projects/barndominium-with-basement-denver/', 'See the project'),
        ('Outdoor living', 'Covered porches, decks and outdoor rooms.', '/outdoor-living/', 'Our outdoor living work'),
    ]),
    process_band('Design & Discovery: Plans and Numbers Before Construction'),
    faq('Verdict Ridge: Questions We Hear', [
        ('Do I need approval for a screened porch in Verdict Ridge?', E('Usually, yes. Exterior changes go to the owners association.')),
        ('Can I finish my basement?', E('Usually, with a permit, egress where bedrooms go and a plan for moisture.')),
        ('Who issues building permits?', E('Lincoln County Planning & Inspections.')),
    ]),
    sources([
        ('GolfLink: Verdict Ridge Golf & Country Club (opened 1998)', 'https://www.golflink.com/golf-courses/nc/denver/verdict-ridge-golf-country-club'),
        ('Homes by Marco: Verdict Ridge (built 1999 onward)', 'https://www.homesbymarco.com/golf-courses/verdict-ridge-golf--country-club-in-denver-nc'),
        ('Lake Norman Mike: Verdict Ridge (patio and custom homes)', 'https://www.lakenormanmike.com/denver-nc/verdict-ridge-homes/'),
        MLS, LINCOLN_PI,
    ]),
], 'Tell us your street, what you want to change, and whether the owners association has seen your plans.')

# ------------------------------------------------------------------ Pebble Bay (Denver address, Catawba County)
write('pebble-bay', 'Pebble Bay', [
    header('Custom homes and renovations · Pebble Bay, Lake Norman', 'Building and Renovating in Pebble Bay', [
        E('Pebble Bay is a gated custom-home community on large wooded lots at the south end of Lake Norman.'),
        E('It has a Denver mailing address, but the lots are in Catawba County, so Catawba County’s permits and rules apply. Most homes use a septic system and the community well.')], BTNS),
    text_band('Pebble Bay', 'Custom Homes on Wooded Acreage', [
        E('Pebble Bay was built in phases as a custom-home community, with homesites from about 0.6 to 2.65 acres.'),
        E('Some homes are on the water; the rest share a community boat ramp, day slips and gated boat storage.')]),
    checklist_band('Start here', 'What to Check First in Pebble Bay', None, [
        ('The county.', E('Catawba County zoning (R-30) and building permits, despite the Denver address.')),
        ('Septic.', E('The system is sized by bedrooms, and pools, additions and driveways have to stay off the drain field and repair area. Adding a bedroom needs Health Department approval.')),
        ('The HOA.', E('Exterior changes go to the association.')),
        ('Waterfront lots.', E('The state’s 50-foot shoreline buffer, and Duke Energy for private docks and lifts.')),
    ], warm=True, ordered=True),
    checklist_band('Before you buy or design', 'Building or Adding On in Pebble Bay', None, [
        ('New homes on remaining lots:', E('the soil evaluation and septic layout come first. They decide where the house can sit.')),
        ('Additions and pools:', E('planned around the drain field, with HOA approval.')),
        ('Propane and well water:', E('many homes use propane, and the community well serves the neighborhood.')),
    ]),
    work_band('Our Work Near Pebble Bay', 'Our nearest work is across the county line in Sherrills Ford.', [
        ('Lake Norman Remodel and Addition', 'A remodel and addition in Sherrills Ford, Catawba County.', '/projects/lake-norman-remodel-addition-sherrills-ford/', 'See the project'),
        ('Lake Norman Boathouse', 'A boathouse on Lake Norman in Sherrills Ford.', '/projects/lake-norman-boathouse-sherrills-ford/', 'See the project'),
        ('Sherrills Ford, NC', 'Lake homes and renovations in eastern Catawba County.', '/sherrills-ford-nc/', 'Our Sherrills Ford page'),
    ]),
    process_band('Design & Discovery: Plans and Numbers Before Construction'),
    faq('Pebble Bay: Questions We Hear', [
        ('Is Pebble Bay in Lincoln or Catawba County?', E('Catawba County, despite the Denver mailing address.')),
        ('Can I add a bedroom in Pebble Bay?', E('Only if the septic system is approved for it; the Health Department reviews it.')),
        ('Do non-waterfront homes have lake access?', E('Yes. The community has a boat ramp, day slips and boat storage.')),
    ]),
    sources([
        ('ActiveRain: Pebble Bay (custom-home community, homesite sizes)', 'https://www.activerain.com/blogsview/1360152/pebble-bay---denver-nc---gated-communities---luxury-real-estate---luxury-homes---lake-norman'),
        ('Palmetto Park Realty: Pebble Bay (gated, ramp, day slips, storage)', 'https://www.palmettopark.com/denver/pebble-bay'),
        MLS, CATAWBA_BLDG, CATAWBA_PROC, BUFFER, DUKE,
    ]),
], 'Tell us your street, whether you’re building or adding on, and where the septic system sits if you know.')

# ------------------------------------------------------------------ Harbor Oaks (address /sailview-east-harbor-oaks/ kept)
write('sailview-east-harbor-oaks', 'Harbor Oaks', [
    header('Custom homes and renovations · Harbor Oaks, Denver', 'Building and Renovating in Harbor Oaks, Denver', [
        E('Harbor Oaks is a gated neighborhood on the west side of Lake Norman, with custom homes on one- to five-acre homesites and a good share of lots on the water.'),
        E('Some lots are still being built on, and the earliest homes are now more than 15 years old.')], BTNS),
    text_band('Harbor Oaks', 'Gated, Large Lots, Newer Homes', [
        E('Homes in Harbor Oaks have been built from 2008 to today, many on more than an acre.'),
        E('Waterfront lots range from coves to main-channel views.')]),
    checklist_band('Start here', 'What to Check First in Harbor Oaks', None, [
        ('The HOA.', E('New homes and exterior changes go to the Harbor Oaks Homeowners Association.')),
        ('Lincoln County.', E('Zoning and building permits for unincorporated Denver.')),
        ('Waterfront lots.', E('On lots created after June 30, 2001, a 50-foot setback from the 760-foot full-pond line, the state buffer, and Duke Energy for docks.')),
        ('Septic or sewer.', E('Check before planning a pool, addition or guest suite.')),
    ], warm=True, ordered=True),
    checklist_band('Before you buy or design', 'Building or Adding On in Harbor Oaks', None, [
        ('New homes on remaining lots:', E('the survey, setbacks and HOA guidelines first.')),
        ('Outdoor living and pools', E('on large lots.')),
        ('Updates', E('to homes from the late 2000s and 2010s.')),
    ]),
    work_band('Our Work Near Harbor Oaks', 'Our Denver custom homes are a few minutes away.', [
        ('Denver Custom Home', 'A custom home in Denver, from plans to finish.', '/projects/denver-custom-home-denver/', 'See the project'),
        ('Denver Spec Home (2026)', 'A new home in Denver.', '/projects/denver-spec-home-2026-denver/', 'See the project'),
        ('Denver, NC', 'What the property lets you build, from our home base.', '/denver-nc/', 'Our Denver page'),
    ]),
    process_band('Design & Discovery: Plans and Numbers Before Construction'),
    faq('Harbor Oaks: Questions We Hear', [
        ('Can I build on a remaining lot in Harbor Oaks?', E('Yes, with HOA approval of the plans and Lincoln County permits.')),
        ('How close to the lake can I build?', E('On lots created after June 30, 2001, 50 feet from the 760-foot full-pond line.')),
        ('Who issues building permits?', E('Lincoln County Planning & Inspections.')),
    ]),
    sources([
        ('Palmetto Park Realty: Harbor Oaks (gated, one- to five-acre homesites)', 'https://www.palmettopark.com/denver/harbor-oaks'),
        ('Homes by Marco: Harbor Oaks (built 2008 onward, Lincoln County)', 'https://www.homesbymarco.com/subdivisions/harbor-oaks-in-denver-nc'),
        MLS, LINCOLN_APP, LINCOLN_PI, BUFFER, DUKE,
    ]),
], 'Tell us your street, whether you’re building on a lot or updating a home, and where you are in the process.')


# ================================================================== Batch 3: new pages (approved 2026-12-09)
MECK = ('Mecklenburg County Code Enforcement: residential permitting', 'https://code.mecknc.gov/permitting')

# ------------------------------------------------------------------ Trilogy Lake Norman
write('trilogy-lake-norman', 'Trilogy Lake Norman', [
    header('Renovations and outdoor living · Trilogy Lake Norman, Denver', 'Sunrooms, Porches and Updates in Trilogy Lake Norman', [
        E('Trilogy Lake Norman’s homes are newer and built for easy living. What owners ask us for is usually more space to enjoy it: a sunroom or screened porch, a covered patio, a kitchen or bath update, or changes that keep a home comfortable for years.'),
        E('In Trilogy, the community’s architectural review comes before Lincoln County’s permit.')], BTNS),
    text_band('Trilogy Lake Norman', 'A 55+ Community Since 2016', [
        E('Shea Homes began Trilogy Lake Norman in 2015 as a gated 55+ community in eastern Lincoln County, and the first home sale closed in October 2016.'),
        E('It now has more than 1,100 single-family homes, with county water and sewer.')]),
    checklist_band('Start here', 'What to Check First in Trilogy', None, [
        ('Architectural review.', E('Exterior changes, such as porches, sunrooms, patios and fences, need the association’s approval. Ask for the current design guidelines and submission schedule.')),
        ('Lot size and setbacks.', E('Many lots are small, so the setbacks and easements decide how far a porch or sunroom can extend.')),
        ('Matching the house.', E('Roofline, materials and colors usually need to match the original home.')),
        ('Lincoln County.', E('Building permits for the work.')),
    ], warm=True, ordered=True),
    checklist_band('What owners ask for', 'What Owners Ask Us for in Trilogy', None, [
        ('Sunrooms and screened porches', E('that extend the main living space.')),
        ('Covered patios and outdoor kitchens:', E('more room outside without a full addition.')),
        ('Kitchen and bath updates,', E('including walk-in showers and blocking for grab bars.')),
        ('Easier living:', E('wider doorways, lever hardware, better lighting and step-free entries.')),
    ]),
    work_band('Our Work in Trilogy', 'Our Patio & Four-Season Room project is in Trilogy Lake Norman.', [
        ('Patio & Four-Season Room', 'A new patio and four-season room in Trilogy Lake Norman.', '/projects/patio-four-season-room-stanley/', 'See the project'),
        ('Walk-In Shower Bathroom Remodel', 'A bath rebuilt around a walk-in shower.', '/projects/walk-in-shower-bathroom-remodel/', 'See the project'),
        ('Outdoor living', 'Covered porches, decks and outdoor rooms.', '/outdoor-living/', 'Our outdoor living work'),
    ]),
    process_band('Design & Discovery: Plans and Numbers Before Construction',
                 E('In Trilogy, Design & Discovery includes the drawings and details the architectural review asks for, so the submission goes in complete.')),
    faq('Trilogy Lake Norman: Questions We Hear', [
        ('Do I need approval for a sunroom or screened porch in Trilogy?', E('Yes. Exterior changes go through the community’s architectural review before the county permit.')),
        ('Who issues building permits?', E('Lincoln County Planning & Inspections.')),
        ('Can you match my home’s exterior?', E('That’s the goal, and usually a review requirement: roofline, siding and colors that look original.')),
        ('Have you worked in Trilogy?', E('Yes. Our Patio & Four-Season Room project is in Trilogy Lake Norman.')),
    ]),
    sources([
        ('55places: Trilogy Lake Norman', 'https://www.55places.com/north-carolina/communities/trilogy-lake-norman/floorplans/balsam'),
        ('Business North Carolina: Shea Homes’ 55-plus property near Lake Norman', 'https://businessnc.com/shea-homes-55-plus-property-near-lake-norman-is-aging-gracefully/'),
        ('Shea Homes: Trilogy Lake Norman', 'https://sheahomes.com/new-homes/north-carolina/charlotte-area/denver/trilogy-lake-norman/'),
        MLS, LINCOLN_PI,
    ]),
], 'Tell us what you’d like to add or update, and whether the architectural review has seen any plans yet.')

# ------------------------------------------------------------------ Lakeview Shores
write('lakeview-shores', 'Lakeview Shores', [
    header('Renovations and custom homes · Lakeview Shores, Mooresville', 'Renovating and Rebuilding in Lakeview Shores, Mooresville', [
        E('Lakeview Shores is one of the older waterfront neighborhoods on the Mooresville side of Lake Norman, with homes from the 1980s alongside newer houses.'),
        E('On lots like these, the question is often whether to renovate, add on or rebuild, and the answer starts with the septic system and the shoreline. We’ve built here, so we know the ground.')], BTNS),
    text_band('Lakeview Shores', 'An Older Lake Neighborhood in Mooresville', [
        E('Lakeview Shores dates to about 1980, on the Mooresville side of Lake Norman. Lots run from under half an acre to more than an acre, many on the water.'),
        E('Some listings note no HOA, and others a small annual fee.')]),
    checklist_band('Start here', 'What to Check First in Lakeview Shores', None, [
        ('Septic.', E('Many lots have septic systems. The permit sets the bedroom count, and the drain field and repair area limit where additions can go.')),
        ('The shoreline.', E('The state’s 50-foot Catawba River buffer, and Duke Energy permits for docks, boathouses and shoreline work.')),
        ('Town or county.', E('Permits come from the Town of Mooresville inside town limits and from Iredell County outside them.')),
        ('Covenants.', E('Some sections have recorded restrictions and some have none. Check for your lot.')),
    ], warm=True, ordered=True),
    checklist_band('Before you set the scope', 'Renovate, Add On or Rebuild?', None, [
        ('Older homes:', E('original systems, windows and layouts in 1980s and 1990s houses often need work together.')),
        ('Additions:', E('usually go away from the water, around the septic area.')),
        ('Rebuilding:', E('on a good waterfront lot, a new house can sometimes keep the position of the old one. We price both paths when it’s close.')),
    ]),
    work_band('Our Work in Lakeview Shores', 'We’ve built in Lakeview Shores.', [
        ('Lakeview Shores', 'Our project in Lakeview Shores.', '/projects/lakeview-shores/', 'See the project'),
        ('Exterior Renovation & New Deck', 'An exterior renovation and a new deck in Mooresville.', '/projects/exterior-renovation-new-deck-mooresville/', 'See the project'),
        ('Mooresville, NC', 'Town or county, then the renovation.', '/mooresville-nc/', 'Our Mooresville page'),
    ]),
    process_band('Design & Discovery: Decide With Real Plans and Real Numbers',
                 E('For a renovate-or-rebuild decision, Design & Discovery is where it gets settled: we check the septic permit, the shoreline and the house, and price both paths when it’s close.')),
    faq('Lakeview Shores: Questions We Hear', [
        ('Is there an HOA in Lakeview Shores?', E('It depends on the section; some lots have none. Check the recorded covenants for yours.')),
        ('Can I add a bedroom on septic?', E('Only if the system is approved for it; the county Environmental Health office reviews it.')),
        ('Can I replace my dock or build a boathouse?', E('With a Duke Energy permit, and within the shoreline buffer rules.')),
        ('Have you worked in Lakeview Shores?', E('Yes. See our Lakeview Shores project.')),
    ]),
    sources([
        ('Neighborhoods.com: Lakeview Shores (dates to 1980)', 'https://www.neighborhoods.com/lakeview-shores-mooresville-nc'),
        MLS, MOORESVILLE_PERMITS, IREDELL, BUFFER, DUKE,
    ]),
], 'Tell us your street, whether you’re renovating, adding on or thinking about rebuilding, and what you know about the septic system.')

# ------------------------------------------------------------------ The Harbour at the Pointe
write('the-harbour-at-the-pointe', 'The Harbour at the Pointe', [
    header('Renovations · The Harbour at the Pointe, Mooresville', 'Renovating in The Harbour at the Pointe, Mooresville', [
        E('The Harbour at the Pointe is a lake community on the Brawley School Road peninsula, next to The Point, and most of its homes were built in the late 1990s.'),
        E('Many are now ready for the second round of updates: kitchens, baths, windows, porches and sometimes an addition.')], BTNS),
    text_band('The Harbour at the Pointe', 'A Boating Community From the 1990s', [
        E('Homes here were built from 1995 to the early 2010s. Some are on the water; many others have deeded slips, and the community has a boat ramp, clubhouse, pool and courts.'),
        E('Unlike The Point next door, there’s no country club membership tied to the neighborhood.')]),
    checklist_band('Start here', 'What to Check First in The Harbour', None, [
        ('The HOA.', E('Exterior changes, additions and pools go to the association. Homes with deeded slips may also belong to a separate slip association.')),
        ('Septic.', E('Many homes are on septic, which sets the bedroom count and limits where additions and pools can go.')),
        ('Town or county.', E('The Town of Mooresville inside town limits and Iredell County outside them.')),
        ('Waterfront lots.', E('The state’s 50-foot buffer, and Duke Energy for private docks.')),
    ], warm=True, ordered=True),
    checklist_band('Before you set the scope', 'Updating a Harbour Home', None, [
        ('Kitchens and primary baths', E('in late-1990s layouts.')),
        ('Windows, roofs and HVAC:', E('often due together at this age. Plan them with the remodel.')),
        ('Porches and additions,', E('planned around the septic area and approved by the HOA.')),
    ]),
    work_band('Our Work Near The Harbour', 'We work across the Mooresville side of the lake.', [
        ('Lakeview Shores', 'Our project in Lakeview Shores.', '/projects/lakeview-shores/', 'See the project'),
        ('Exterior Renovation & New Deck', 'An exterior renovation and a new deck in Mooresville.', '/projects/exterior-renovation-new-deck-mooresville/', 'See the project'),
        ('The Point', 'Renovating and adding on next door.', '/the-point/', 'Our page on The Point'),
    ]),
    process_band('Design & Discovery: Plans and Numbers Before Construction'),
    faq('The Harbour at the Pointe: Questions We Hear', [
        ('Is The Harbour part of The Point?', E('No. It’s a separate neighborhood next to it, with its own HOA and no country club requirement.')),
        ('Is my home on septic?', E('Many are. Your permit records will show it, and we check before design.')),
        ('Who issues building permits?', E('The Town of Mooresville inside town limits; Iredell County outside them.')),
    ]),
    sources([
        ('Livability: The Harbour at The Pointe', 'https://livability.com/nc/mooresville/neighborhoods/the-harbour-at-the-pointe/'),
        ('Homes by Marco: The Harbour at the Pointe (built 1995 to 2013)', 'https://www.homesbymarco.com/subdivisions/the-harbour-at-the-pointe-in-mooresville-nc'),
        ('Real Geeks: Harbour at The Pointe (deeded slips, amenities)', 'https://findahomecarolina.realgeeks.com/harbour-pointe/'),
        MLS, MOORESVILLE_PERMITS, IREDELL, BUFFER, DUKE,
    ]),
], 'Tell us your street, what you want to update, and whether you know if the house is on septic.')

# ------------------------------------------------------------------ Birkdale
write('birkdale', 'Birkdale', [
    header('Renovations and outdoor living · Birkdale, Huntersville', 'Renovating in Birkdale, Huntersville', [
        E('Birkdale’s homes were built around its golf course in the late 1990s and early 2000s, and many are due for a second round of updates. Owners come to us for kitchens, baths, finished spaces and porches that face the course.'),
        E('In Birkdale, the HOA’s review comes first, then the Town of Huntersville’s zoning and Mecklenburg County’s permit.')], BTNS),
    text_band('Birkdale', 'A Golf Neighborhood Beside Birkdale Village', [
        E('Birkdale has about 860 homes built around the Arnold Palmer-designed Birkdale Golf Club, across Sam Furr Road from Birkdale Village.'),
        E('Homes range from compact patio homes to larger golf-course houses, many with brick.')]),
    checklist_band('Start here', 'What to Check First in Birkdale', None, [
        ('The HOA.', E('Exterior changes, fences and additions go to the association.')),
        ('Town of Huntersville.', E('Zoning and setbacks. Check whether your lot is in a watershed overlay, which limits added impervious area; our Huntersville page explains the overlays.')),
        ('Mecklenburg County.', E('Building permits and inspections.')),
        ('Golf-course lots.', E('Easements and drainage toward the course shape decks, porches and fences.')),
    ], warm=True, ordered=True),
    checklist_band('Before you set the scope', 'Updating a Birkdale Home', None, [
        ('Kitchens and primary baths', E('in homes from around 2000.')),
        ('Windows, roofs and HVAC', E('that are reaching the end of their life.')),
        ('Screened porches and covered decks', E('facing the course.')),
    ]),
    work_band('Our Work Near Birkdale', 'Our Huntersville deck project is nearby.', [
        ('Covered Backyard Deck', 'A covered deck in Huntersville.', '/projects/covered-backyard-deck-huntersville/', 'See the project'),
        ('Huntersville, NC', 'Two lakes, two watershed overlays.', '/huntersville-nc/', 'Our Huntersville page'),
        ('Renovations', 'Whole-home renovations, additions and new layouts.', '/renovations/', 'Our renovation work'),
    ]),
    process_band('Design & Discovery: Plans and Numbers Before Construction'),
    faq('Birkdale: Questions We Hear', [
        ('Do I need HOA approval for a screened porch in Birkdale?', E('Usually, yes. Exterior changes go to the association.')),
        ('Who issues building permits in Birkdale?', E('Mecklenburg County, after the Town of Huntersville’s zoning approval.')),
        ('Does the watershed overlay affect my project?', E('It can, if you’re adding roof or paved area. Check your lot’s overlay first.')),
    ]),
    sources([
        ('Livability: Birkdale, Huntersville', 'https://livability.com/nc/huntersville/neighborhoods/birkdale/'),
        ('ActiveRain: Birkdale real estate report (about 860 homes, Arnold Palmer course)', 'https://activerain.com/blogsview/5877915/huntersville-s-birkdale-golf-neighborhood-real-estate-report--2024'),
        ('Palmetto Park Realty: Birkdale', 'https://www.palmettopark.com/huntersville/birkdale'),
        MLS, MECK,
    ]),
], 'Tell us your street, what you want to update, and whether the HOA has seen any plans.')
