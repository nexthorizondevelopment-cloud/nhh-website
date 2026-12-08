"""Land Acquisition & Development page (/land-acquisition-development/), copy from the current site.

Left out on purpose: two internal notes that show on the current page ("This concept should
also be considered for paid advertising..." and "The original strategy specifically
identifies...") - they are notes to the marketing team, not copy for visitors.
"""
import os
from blocks import *

OUT = PATTERNS

land_form = """<!-- wp:group {"anchor":"land-form","align":"full","backgroundColor":"surface-warm","style":{"spacing":{"padding":{"top":"var:preset|spacing|section","bottom":"var:preset|spacing|section"}}},"layout":{"type":"constrained"}} -->
<div id="land-form" class="wp-block-group alignfull has-surface-warm-background-color has-background" style="padding-top:var(--wp--preset--spacing--section);padding-bottom:var(--wp--preset--spacing--section)"><!-- wp:columns {"style":{"spacing":{"blockGap":{"left":"64px","top":"32px"}}}} -->
<div class="wp-block-columns"><!-- wp:column -->
<div class="wp-block-column">""" + eyebrow('Tell us about your property') + """

<!-- wp:heading -->
<h2 class="wp-block-heading">Let Us Take a Look.</h2>
<!-- /wp:heading -->

""" + '\n\n'.join(lead(x) for x in [
    'You don’t need to know exactly what it’s worth.',
    'You don’t need to know whether it can be subdivided.',
    'You don’t need to have plans drawn.',
    'Tell us where the property is and we’ll start there.']) + """

<!-- wp:paragraph {"style":{"typography":{"fontSize":"15px"},"elements":{"link":{"color":{"text":"var:preset|color|horizon-blue-700"}}}}} -->
<p class="has-link-color" style="font-size:15px">Or call <a href="tel:+17049660510">(704) 966-0510</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:nhh/inquiry-form {"form":"land"} /--></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->"""

CTA = '#land-form'


def plan_img(file, alt, caption):
    url = f"<?php echo esc_url( get_theme_file_uri( 'assets/images/{file}' ) ); ?>"
    return ('<!-- wp:image {"sizeSlug":"full","linkDestination":"custom","className":"nhh-plan-sheet"} -->\n'
            f'<figure class="wp-block-image size-full nhh-plan-sheet"><a href="{url}" target="_blank" rel="noopener"><img src="{url}" alt="{E(alt)}"/></a>'
            f'<figcaption class="wp-element-caption">{E(caption)}</figcaption></figure>\n<!-- /wp:image -->')


def with_button(section, btn):
    i = section.rfind('</div>\n<!-- /wp:group -->')
    return section[:i] + '\n\n' + buttons([btn]) + section[i:]

sections = [
    header('Land Acquisition & Development', 'Have Land in the Lake Norman Area?', [
        'Next Horizon Homes is a custom home builder and residential developer based in Denver, North Carolina. We’re looking for building lots, acreage, family land, and larger properties for future homes and residential projects throughout the Lake Norman area.',
        'If you have land you’re thinking about selling, or simply want to know what could be built on it, send us the property and we’ll take a look.'],
        [('Tell us about your property', CTA)]),
    lifestyle_split('projects/whitewash-exterior.webp', 'A custom home Next Horizon Homes built on Whitewash Trail', 'We Build Homes', [
        'We’ve been building and renovating homes around Lake Norman for more than 22 years. So when we look at a piece of property, we’re not just looking at acreage.',
        'We’re looking at where a home could sit. How you would get to it. What the grade looks like. Whether there’s room for septic. Where utilities would come from. What it would take to clear, grade, and prepare the site.',
        'And on larger properties, we’re looking at whether there could be room for more than one home.',
        'Sometimes the answer is one great homesite. Sometimes it’s several.'],
        eyebrow_text='A builder’s eye on your land'),
    band([eyebrow('What you get from us'), h(2, 'Your Property, Planned on Paper'),
          lead('Before anyone commits, we put the property on paper. Landowners and buyers get a site plan that shows what the lot can actually hold, and floor plans for a home that fits it.'),
          '<!-- wp:columns {"style":{"spacing":{"blockGap":{"left":"32px","top":"32px"},"margin":{"top":"32px"}}}} -->\n<div class="wp-block-columns" style="margin-top:32px"><!-- wp:column {"width":"58%"} -->\n<div class="wp-block-column" style="flex-basis:58%">'
          + plan_img('land/sample-site-plan.webp', 'Sample site plan for a Lake Norman waterfront lot: boundary and bearings from the survey, the proposed house with setbacks, a septic drainfield concept, retaining walls, the driveway, a stormwater no-build area and a proposed dock', 'Sample site plan (SP-1) for a waterfront lot. Client details removed. Click to enlarge.')
          + '</div>\n<!-- /wp:column -->\n\n<!-- wp:column {"width":"42%"} -->\n<div class="wp-block-column" style="flex-basis:42%">'
          + p('A typical site plan shows:')
          + checklist(['Boundary lines, bearings and corner pins from the survey',
                       'Where the house fits, with distances to the property lines, the road and the shoreline',
                       'A septic drainfield concept, kept clear of the well and the shoreline',
                       'Driveway, retaining walls and stormwater no-build areas',
                       'Dock and shoreline notes for waterfront lots',
                       'The lot area, house footprint and coverage'])
          + plan_img('land/sample-floor-plans.webp', 'Sample floor plan sheet for the home planned on the lot, with main and second floor plans and plan details', 'Floor plan sheet (A-1) for the home planned on the same lot.')
          + '</div>\n<!-- /wp:column --></div>\n<!-- /wp:columns -->',
          p('Site plans are preliminary and not for construction. Final septic layout comes from the county’s soil evaluation and permit, and engineered items are designed and sealed by a licensed engineer.', '{"className":"nhh-plan-credit"}', 'nhh-plan-credit')],
         warm=True),
    band([eyebrow('What we look for'), h(2, 'What Kind of Land Are We Looking For?'),
          lead('We’re interested in land throughout Denver, Lincolnton, Sherrills Ford, Mooresville, Troutman, Iron Station, Maiden, and the surrounding Lake Norman area. That includes:'),
          '<!-- wp:group {"className":"nhh-two-col-list","layout":{"type":"default"}} -->\n<div class="wp-block-group nhh-two-col-list">' + checklist([
              'Individual building lots', 'Infill and scattered lots', 'Undeveloped acreage', 'Family-owned or inherited land',
              'Farms with residential potential', 'Oversized residential properties', 'Wooded or uncleared land',
              'Property that could potentially be divided', 'Larger tracts for multiple homesites']) + '</div>\n<!-- /wp:group -->',
          p('The property doesn’t have to be cleared, surveyed, or ready to build.'),
          buttons([('Have us look at your land', CTA)])]),
    split('You May Not Have to Sell All of It.', [
        'You may want to keep the house and most of the property, but there could be enough road frontage or usable land to create one or two additional homesites.',
        'Or maybe you have an oversized lot, inherited acreage, or a back field that has never really been used.',
        'Before selling the whole property, it’s worth understanding what you actually have.',
        'Depending on the land, there may be an opportunity to sell a portion, create additional building lots, or develop part of the property while keeping the rest.',
        'We can help you look at those options from a builder’s perspective.'], eyebrow_text='Keep what you love', warm=True),
    icon_cards('Development Capability',
               'For the right property, our involvement can go well beyond purchasing the land. Next Horizon Homes can help take a property from the early evaluation through site development and ultimately into home construction. Depending on the project, that may involve:',
               [('lot', 'Site Evaluation', 'Where a home could sit, access, grade, septic and utilities.'),
                ('plan', 'Surveying & Engineering', 'Working with surveyors and engineers to confirm what is feasible.'),
                ('flag', 'Subdivision Planning', 'Laying out additional homesites where the land allows.'),
                ('crane', 'Clearing & Grading', 'Preparing the land so it is ready to build on.'),
                ('key', 'Roads & Driveways', 'Getting safe, practical access to every homesite.'),
                ('waves', 'Utilities', 'Water, sewer or septic, power and other services to each site.'),
                ('hammer', 'Homesite Preparation', 'Pads and site work that set each home up well.'),
                ('home', 'Construction', 'Building the homes the land was prepared for.')],
               eyebrow_text='From raw land to finished homes', warm=True, per_row=4)
    .replace('<!-- /wp:columns --></div>\n<!-- /wp:group -->', '<!-- /wp:columns -->\n\n' + p('We work with the surveyors, engineers, soil professionals, municipalities, and other specialists needed to determine what is actually feasible.', '{"style":{"spacing":{"margin":{"top":"48px"}}}}').replace('<p>', '<p style="margin-top:48px">', 1) + '\n\n' + lead('And because we’re builders, the end goal stays in sight from the beginning: creating land that works for the homes that will eventually be built there.') + '</div>\n<!-- /wp:group -->'),
    with_button(numbered_steps('Thinking About Selling? Start With the Property.', None, [
        ('Send It to Us', 'Give us the address, parcel number, or whatever information you have.'),
        ('We Take a Look', 'We’ll review the property and the basic factors that could affect what can be built there.'),
        ('We Talk About It', 'If it looks like a potential fit, we’ll reach out and talk through the property and your options. That could mean purchasing the land, purchasing a portion of it, looking at a subdivision opportunity, or helping you better understand what you own.')],
        eyebrow_text='How it works'), ('Tell us about your property', CTA)),
    split('Local Land. Local Builder.', [
        'Next Horizon Homes is based in Denver, North Carolina, and builds throughout the Lake Norman area.',
        '<strong>Denver</strong> • Lincolnton • Iron Station • Vale<br>Sherrills Ford • Maiden • Terrell • Newton • Conover<br>Mooresville • Troutman • Statesville<br>Huntersville • Cornelius • Davidson<br>Stanley • Alexis • surrounding communities',
        'Have land outside these areas? Send it to us anyway. If the property makes sense for what we’re building, we’d still like to see it.',
        '<a href="/contact-us/">Contact us</a>'], eyebrow_text='Where we buy'),
]

body = pattern('Land Acquisition & Development', 'nhh/land-acquisition',
               'The Land Acquisition & Development page, with the current site copy and the land form.',
               sections + [land_form])
# The land form replaces the general inquiry section here; keep the service-area strip.
body = body.replace('\n\n<!-- wp:pattern {"slug":"nhh/inquiry"} /-->\n', '\n')
open(os.path.join(OUT, 'land-acquisition.php'), 'w').write(body)
print('wrote land-acquisition')
