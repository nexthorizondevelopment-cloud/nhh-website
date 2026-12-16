<?php
/**
 * Title: Home page
 * Slug: nhh/page-home
 * Categories: nhh-pages
 * Description: The full home page: video header, credentials, our work, Custom Homes and Major Renovations, details, process, projects, plans and the inquiry form.
 *
 * @package NHH_Theme
 */
?>
<!-- wp:pattern {"slug":"nhh/hero-home"} /-->

<!-- wp:group {"align":"full","className":"nhh-proof","style":{"spacing":{"padding":{"top":"28px","bottom":"28px"}}},"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"center"}} -->
<div class="wp-block-group alignfull nhh-proof" style="padding-top:28px;padding-bottom:28px"><!-- wp:paragraph {"className":"nhh-proof__item nhh-icon--star"} -->
<p class="nhh-proof__item nhh-icon--star">35+ five-star Google reviews</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"nhh-proof__item nhh-icon--flag"} -->
<p class="nhh-proof__item nhh-icon--flag">Veteran-owned</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"nhh-proof__item nhh-icon--calendar"} -->
<p class="nhh-proof__item nhh-icon--calendar">Building since 2003</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"nhh-proof__item nhh-icon--award"} -->
<p class="nhh-proof__item nhh-icon--award">NAHB &amp; LNHBA member</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"nhh-proof__item nhh-icon--shield"} -->
<p class="nhh-proof__item nhh-icon--shield">NC GC License #82063</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"style":{"spacing":{"padding":{"top":"var:preset|spacing|section","bottom":"var:preset|spacing|section"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group" style="padding-top:var(--wp--preset--spacing--section);padding-bottom:var(--wp--preset--spacing--section)"><!-- wp:columns {"verticalAlignment":"bottom","style":{"spacing":{"blockGap":{"left":"64px","top":"16px"}}}} -->
<div class="wp-block-columns are-vertically-aligned-bottom"><!-- wp:column {"verticalAlignment":"bottom"} -->
<div class="wp-block-column is-vertically-aligned-bottom"><!-- wp:paragraph {"className":"is-style-eyebrow","textColor":"horizon-blue"} -->
<p class="is-style-eyebrow has-horizon-blue-color has-text-color">Our work</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":2,"fontSize":"display-lg"} -->
<h2 class="wp-block-heading has-display-lg-font-size">Homes built around the way you live.</h2>
<!-- /wp:heading --></div>
<!-- /wp:column -->

<!-- wp:column {"verticalAlignment":"bottom"} -->
<div class="wp-block-column is-vertically-aligned-bottom"><!-- wp:paragraph {"className":"nhh-measure","fontSize":"body-lg","style":{"typography":{"fontWeight":"300","lineHeight":"1.65"}}} -->
<p class="nhh-measure has-body-lg-font-size" style="font-weight:300;line-height:1.65">We design and build custom homes and major renovations from Lake Norman to Lake Hickory. You work with one team and one point of contact, and you get straight answers about cost, schedule and what your lot or your house can support.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->

<!-- wp:group {"align":"wide","className":"nhh-mosaic","style":{"spacing":{"margin":{"top":"48px"}}},"layout":{"type":"default"}} -->
<div class="wp-block-group alignwide nhh-mosaic" style="margin-top:48px"><!-- wp:image {"sizeSlug": "full", "linkDestination": "none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/projects/water-edge-lake-room.webp' ) ); ?>" alt="Windows on two walls put Lake Norman in view at the Water Edge custom home"/></figure>
<!-- /wp:image -->

<!-- wp:image {"sizeSlug": "full", "linkDestination": "none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/projects/whitewash-kitchen.webp' ) ); ?>" alt="White kitchen with a navy island in the Whitewash Trail custom home"/></figure>
<!-- /wp:image -->

<!-- wp:image {"sizeSlug": "full", "linkDestination": "none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/projects/waterford-powder.webp' ) ); ?>" alt="Powder room with botanical wallpaper and a brass mirror in the Waterford renovation"/></figure>
<!-- /wp:image -->

<!-- wp:image {"sizeSlug": "full", "linkDestination": "none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/projects/water-edge-kitchen.webp' ) ); ?>" alt="Sage green kitchen with a wood island at the Water Edge custom home"/></figure>
<!-- /wp:image -->

<!-- wp:image {"sizeSlug": "full", "linkDestination": "none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/projects/waterford-living.webp' ) ); ?>" alt="Living room with a fireplace between French doors in the Waterford renovation"/></figure>
<!-- /wp:image --></div>
<!-- /wp:group -->

<!-- wp:paragraph {"className":"is-style-arrow-link","style":{"spacing":{"margin":{"top":"24px"}}}} -->
<p class="is-style-arrow-link"><a href="/projects/">See all of our projects</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"style":{"spacing":{"padding":{"top":"var:preset|spacing|section","bottom":"var:preset|spacing|section"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group" style="padding-top:var(--wp--preset--spacing--section);padding-bottom:var(--wp--preset--spacing--section)"><!-- wp:columns {"verticalAlignment":"center","className":"nhh-split","style":{"spacing":{"blockGap":{"left":"72px","top":"32px"}}}} -->
<div class="wp-block-columns are-vertically-aligned-center nhh-split"><!-- wp:column {"verticalAlignment":"center","width":"52%"} -->
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:52%"><!-- wp:image {"sizeSlug": "full", "linkDestination": "none", "aspectRatio": "3/2", "scale": "cover", "className": "nhh-rounded"} -->
<figure class="wp-block-image size-full nhh-rounded"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/services/custom-homes.webp' ) ); ?>" alt="The Water Edge custom home on Lake Norman in Sherrills Ford" style="aspect-ratio:3/2;object-fit:cover"/></figure>
<!-- /wp:image --></div>
<!-- /wp:column -->

<!-- wp:column {"verticalAlignment":"center","width":"48%"} -->
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:48%"><!-- wp:paragraph {"className":"is-style-eyebrow","textColor":"horizon-blue"} -->
<p class="is-style-eyebrow has-horizon-blue-color has-text-color">Build new</p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading">Custom Homes</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>We start with your land. Before anything is drawn, we walk the lot with you and look at the grade, the drainage, the setbacks and where the views are. Then we design the house around what the site gives you.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p>Most of our custom homes are finished in about eight months.</p>
<!-- /wp:paragraph -->

<!-- wp:list {"className":"is-style-checklist"} -->
<ul class="wp-block-list is-style-checklist"><!-- wp:list-item -->
<li>Lot evaluation before design</li>
<!-- /wp:list-item --><!-- wp:list-item -->
<li>Your plans, one of ours, or a design from scratch</li>
<!-- /wp:list-item --><!-- wp:list-item -->
<li>One point of contact from first meeting to move-in</li>
<!-- /wp:list-item --></ul>
<!-- /wp:list -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="/custom-homes/">Custom Homes</a></div>
<!-- /wp:button -->

<!-- wp:button {"className":"is-style-outline"} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="/projects/water-edge/">See Water Edge</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->

<!-- wp:group {"align":"full","backgroundColor":"surface-warm","style":{"spacing":{"padding":{"top":"var:preset|spacing|section","bottom":"var:preset|spacing|section"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull has-surface-warm-background-color has-background" style="padding-top:var(--wp--preset--spacing--section);padding-bottom:var(--wp--preset--spacing--section)"><!-- wp:columns {"verticalAlignment":"center","className":"nhh-split nhh-split--reverse","style":{"spacing":{"blockGap":{"left":"72px","top":"32px"}}}} -->
<div class="wp-block-columns are-vertically-aligned-center nhh-split nhh-split--reverse"><!-- wp:column {"verticalAlignment":"center","width":"48%"} -->
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:48%"><!-- wp:paragraph {"className":"is-style-eyebrow","textColor":"horizon-blue"} -->
<p class="is-style-eyebrow has-horizon-blue-color has-text-color">Renovate</p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading">Major Renovations</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Sometimes the right house is the one you already have. We take on whole-home remodels, kitchens, bathrooms and additions, including the framing changes that open a floor plan up.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p>At Waterford, that meant opening the kitchen to the living area and adding skylights to bring daylight into the middle of the house.</p>
<!-- /wp:paragraph -->

<!-- wp:list {"className":"is-style-checklist"} -->
<ul class="wp-block-list is-style-checklist"><!-- wp:list-item -->
<li>Whole-home remodels and additions</li>
<!-- /wp:list-item --><!-- wp:list-item -->
<li>Kitchens and bathrooms</li>
<!-- /wp:list-item --><!-- wp:list-item -->
<li>Structural and layout changes</li>
<!-- /wp:list-item --></ul>
<!-- /wp:list -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="/renovations/">Major Renovations</a></div>
<!-- /wp:button -->

<!-- wp:button {"className":"is-style-outline"} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="/projects/waterford/">See Waterford</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:column -->

<!-- wp:column {"verticalAlignment":"center","width":"52%"} -->
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:52%"><!-- wp:image {"sizeSlug": "full", "linkDestination": "none", "aspectRatio": "3/2", "scale": "cover", "className": "nhh-rounded"} -->
<figure class="wp-block-image size-full nhh-rounded"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/projects/waterford-open-kitchen.webp' ) ); ?>" alt="Open kitchen and living area with a skylight in the Waterford renovation" style="aspect-ratio:3/2;object-fit:cover"/></figure>
<!-- /wp:image --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->

<!-- wp:group {"style":{"spacing":{"padding":{"top":"var:preset|spacing|section","bottom":"var:preset|spacing|section"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group" style="padding-top:var(--wp--preset--spacing--section);padding-bottom:var(--wp--preset--spacing--section)"><!-- wp:paragraph {"className":"is-style-eyebrow","textColor":"horizon-blue"} -->
<p class="is-style-eyebrow has-horizon-blue-color has-text-color">Also</p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading">More ways we can help</h2>
<!-- /wp:heading -->

<!-- wp:columns {"className":"nhh-link-row","style":{"spacing":{"blockGap":{"left":"40px","top":"32px"},"margin":{"top":"32px"}}}} -->
<div class="wp-block-columns nhh-link-row" style="margin-top:32px"><!-- wp:column -->
<div class="wp-block-column"><!-- wp:heading {"level":3,"fontSize":"title"} -->
<h3 class="wp-block-heading has-title-font-size">Build on Your Lot</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>A new home on land you already own.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"is-style-arrow-link"} -->
<p class="is-style-arrow-link"><a href="/custom-homes/build-on-your-lot/">Build on your lot</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:heading {"level":3,"fontSize":"title"} -->
<h3 class="wp-block-heading has-title-font-size">Home Plans</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Luxury and lake plans to start from.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"is-style-arrow-link"} -->
<p class="is-style-arrow-link"><a href="/custom-home-plans/">Browse home plans</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:heading {"level":3,"fontSize":"title"} -->
<h3 class="wp-block-heading has-title-font-size">ADUs</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Guest houses, in-law suites and garages.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"is-style-arrow-link"} -->
<p class="is-style-arrow-link"><a href="/accessory-dwelling-units/">See ADUs and guest houses</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:heading {"level":3,"fontSize":"title"} -->
<h3 class="wp-block-heading has-title-font-size">Outdoor Living</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Porches, sunrooms, decks and boathouses.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"is-style-arrow-link"} -->
<p class="is-style-arrow-link"><a href="/outdoor-living/">See outdoor living</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->

<!-- wp:group {"align":"full","backgroundColor":"surface-warm","style":{"spacing":{"padding":{"top":"var:preset|spacing|section","bottom":"var:preset|spacing|section"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull has-surface-warm-background-color has-background" style="padding-top:var(--wp--preset--spacing--section);padding-bottom:var(--wp--preset--spacing--section)"><!-- wp:paragraph {"className":"is-style-eyebrow","textColor":"horizon-blue"} -->
<p class="is-style-eyebrow has-horizon-blue-color has-text-color">Craftsmanship</p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading">The details we sweat</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>The difference shows up in the places you touch and look at every day.</p>
<!-- /wp:paragraph -->

<!-- wp:group {"align":"wide","className":"nhh-details","style":{"spacing":{"margin":{"top":"40px"}}},"layout":{"type":"default"}} -->
<div class="wp-block-group alignwide nhh-details" style="margin-top:40px"><!-- wp:group {"className":"nhh-detail","layout":{"type":"default"}} -->
<div class="wp-block-group nhh-detail"><!-- wp:image {"sizeSlug": "full", "linkDestination": "none", "aspectRatio": "4/5", "scale": "cover"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/projects/waterford-range.webp' ) ); ?>" alt="Range wall with a brass-trimmed hood in the Waterford renovation" style="aspect-ratio:4/5;object-fit:cover"/></figure>
<!-- /wp:image -->

<!-- wp:paragraph {"className":"nhh-detail__caption"} -->
<p class="nhh-detail__caption">A brass-trimmed hood over the range at Waterford.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"nhh-detail","layout":{"type":"default"}} -->
<div class="wp-block-group nhh-detail"><!-- wp:image {"sizeSlug": "full", "linkDestination": "none", "aspectRatio": "4/5", "scale": "cover"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/projects/water-edge-kitchen.webp' ) ); ?>" alt="Sage cabinets running to the ceiling with lit glass-front uppers at Water Edge" style="aspect-ratio:4/5;object-fit:cover"/></figure>
<!-- /wp:image -->

<!-- wp:paragraph {"className":"nhh-detail__caption"} -->
<p class="nhh-detail__caption">Cabinets to the ceiling, with lit glass-front uppers, at Water Edge.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"nhh-detail","layout":{"type":"default"}} -->
<div class="wp-block-group nhh-detail"><!-- wp:image {"sizeSlug": "full", "linkDestination": "none", "aspectRatio": "4/5", "scale": "cover"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/projects/waterford-shower.webp' ) ); ?>" alt="Walk-in shower with a patterned tile wall in the Waterford renovation" style="aspect-ratio:4/5;object-fit:cover"/></figure>
<!-- /wp:image -->

<!-- wp:paragraph {"className":"nhh-detail__caption"} -->
<p class="nhh-detail__caption">A patterned tile wall in the Waterford shower.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"nhh-detail","layout":{"type":"default"}} -->
<div class="wp-block-group nhh-detail"><!-- wp:image {"sizeSlug": "full", "linkDestination": "none", "aspectRatio": "4/5", "scale": "cover"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/projects/water-edge-bath.webp' ) ); ?>" alt="Primary bath with a freestanding tub under a window at Water Edge" style="aspect-ratio:4/5;object-fit:cover"/></figure>
<!-- /wp:image -->

<!-- wp:paragraph {"className":"nhh-detail__caption"} -->
<p class="nhh-detail__caption">A freestanding tub under the window at Water Edge.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"style":{"spacing":{"padding":{"top":"var:preset|spacing|section","bottom":"var:preset|spacing|section"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group" style="padding-top:var(--wp--preset--spacing--section);padding-bottom:var(--wp--preset--spacing--section)"><!-- wp:paragraph {"className":"is-style-eyebrow","textColor":"horizon-blue"} -->
<p class="is-style-eyebrow has-horizon-blue-color has-text-color">Our process</p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading">How we guide you</h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"nhh-measure","fontSize":"body-lg","style":{"typography":{"fontWeight":"300","lineHeight":"1.65"}}} -->
<p class="nhh-measure has-body-lg-font-size" style="font-weight:300;line-height:1.65">Building or renovating means hundreds of decisions. We walk you through them in order, so you are never guessing about what comes next.</p>
<!-- /wp:paragraph -->

<!-- wp:columns {"style":{"spacing":{"blockGap":{"left":"48px","top":"40px"},"margin":{"top":"40px"}}}} -->
<div class="wp-block-columns" style="margin-top:40px"><!-- wp:column {"className":"nhh-step"} -->
<div class="wp-block-column nhh-step"><!-- wp:paragraph {"className":"nhh-step__num"} -->
<p class="nhh-step__num">01</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3,"fontSize":"title"} -->
<h3 class="wp-block-heading has-title-font-size">Consultation</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>A complimentary conversation about your goals, property, budget and timeline. This sets the right expectations from day one.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column {"className":"nhh-step"} -->
<div class="wp-block-column nhh-step"><!-- wp:paragraph {"className":"nhh-step__num"} -->
<p class="nhh-step__num">02</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3,"fontSize":"title"} -->
<h3 class="wp-block-heading has-title-font-size">Planning</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Lot evaluation, design, scope and selections, organized so your project moves forward with fewer unknowns.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column {"className":"nhh-step"} -->
<div class="wp-block-column nhh-step"><!-- wp:paragraph {"className":"nhh-step__num"} -->
<p class="nhh-step__num">03</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3,"fontSize":"title"} -->
<h3 class="wp-block-heading has-title-font-size">Build</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Quality craftsmanship, trusted coordination and regular updates from groundbreaking to the final walkthrough.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->

<!-- wp:group {"align":"full","backgroundColor":"surface-warm","style":{"spacing":{"padding":{"top":"var:preset|spacing|section","bottom":"var:preset|spacing|section"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull has-surface-warm-background-color has-background" style="padding-top:var(--wp--preset--spacing--section);padding-bottom:var(--wp--preset--spacing--section)"><!-- wp:heading -->
<h2 class="wp-block-heading">By the numbers</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p></p>
<!-- /wp:paragraph -->

<!-- wp:columns {"style":{"spacing":{"blockGap":{"left":"32px","top":"24px"},"margin":{"top":"32px"}}}} -->
<div class="wp-block-columns" style="margin-top:32px"><!-- wp:column -->
<div class="wp-block-column"><!-- wp:paragraph {"style":{"typography":{"fontSize":"clamp(40px, 5vw, 64px)","fontWeight":"300","lineHeight":"1"}},"textColor":"horizon-blue"} -->
<p class="has-horizon-blue-color has-text-color" style="font-size:clamp(40px, 5vw, 64px);font-weight:300;line-height:1">2003</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"textColor":"muted","fontSize":"caption"} -->
<p class="has-muted-color has-text-color has-caption-font-size">Building here since</p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:paragraph {"style":{"typography":{"fontSize":"clamp(40px, 5vw, 64px)","fontWeight":"300","lineHeight":"1"}},"textColor":"horizon-blue"} -->
<p class="has-horizon-blue-color has-text-color" style="font-size:clamp(40px, 5vw, 64px);font-weight:300;line-height:1">35+</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"textColor":"muted","fontSize":"caption"} -->
<p class="has-muted-color has-text-color has-caption-font-size">Five-star Google reviews</p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:paragraph {"style":{"typography":{"fontSize":"clamp(40px, 5vw, 64px)","fontWeight":"300","lineHeight":"1"}},"textColor":"horizon-blue"} -->
<p class="has-horizon-blue-color has-text-color" style="font-size:clamp(40px, 5vw, 64px);font-weight:300;line-height:1">14</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"textColor":"muted","fontSize":"caption"} -->
<p class="has-muted-color has-text-color has-caption-font-size">Towns we build in</p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:paragraph {"style":{"typography":{"fontSize":"clamp(40px, 5vw, 64px)","fontWeight":"300","lineHeight":"1"}},"textColor":"horizon-blue"} -->
<p class="has-horizon-blue-color has-text-color" style="font-size:clamp(40px, 5vw, 64px);font-weight:300;line-height:1">~8 mo</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"textColor":"muted","fontSize":"caption"} -->
<p class="has-muted-color has-text-color has-caption-font-size">Typical custom build</p>
<!-- /wp:paragraph --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->

<!-- wp:pattern {"slug":"nhh/featured-projects"} /-->

<!-- wp:pattern {"slug":"nhh/project-spotlight"} /-->

<!-- wp:group {"align":"full","backgroundColor":"surface-warm","style":{"spacing":{"padding":{"top":"var:preset|spacing|section","bottom":"var:preset|spacing|section"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull has-surface-warm-background-color has-background" style="padding-top:var(--wp--preset--spacing--section);padding-bottom:var(--wp--preset--spacing--section)"><!-- wp:columns {"verticalAlignment":"center","className":"nhh-split","style":{"spacing":{"blockGap":{"left":"72px","top":"32px"}}}} -->
<div class="wp-block-columns are-vertically-aligned-center nhh-split"><!-- wp:column {"verticalAlignment":"center","width":"52%"} -->
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:52%"><!-- wp:image {"sizeSlug": "full", "linkDestination": "none", "aspectRatio": "4/3", "scale": "cover", "className": "nhh-rounded"} -->
<figure class="wp-block-image size-full nhh-rounded"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/life/family-dock-sunset.webp' ) ); ?>" alt="Children sitting on a lake dock at sunset" style="aspect-ratio:4/3;object-fit:cover"/></figure>
<!-- /wp:image --></div>
<!-- /wp:column -->

<!-- wp:column {"verticalAlignment":"center","width":"48%"} -->
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:48%"><!-- wp:paragraph {"className":"is-style-eyebrow","textColor":"horizon-blue"} -->
<p class="is-style-eyebrow has-horizon-blue-color has-text-color">Lake living</p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading">Built for life on the lake</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Whether your lot is on the water or a short drive from it, we place the house, the porches and the windows around the views, the light and the way your family spends its weekends.</p>
<!-- /wp:paragraph -->

<!-- wp:list {"className":"is-style-checklist"} -->
<ul class="wp-block-list is-style-checklist"><!-- wp:list-item -->
<li>Screened porches, sunrooms and decks</li>
<!-- /wp:list-item --><!-- wp:list-item -->
<li>Outdoor kitchens, pavilions and boathouses</li>
<!-- /wp:list-item --><!-- wp:list-item -->
<li>Waterfront and inland lots from Lake Norman to Lake Hickory</li>
<!-- /wp:list-item --></ul>
<!-- /wp:list -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="/outdoor-living/">Outdoor Living</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->

<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|section","bottom":"var:preset|spacing|section"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull" style="padding-top:var(--wp--preset--spacing--section);padding-bottom:var(--wp--preset--spacing--section)"><!-- wp:paragraph {"className":"is-style-eyebrow","textColor":"horizon-blue"} -->
<p class="is-style-eyebrow has-horizon-blue-color has-text-color">How we work</p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading">Design &amp; Discovery: plans and numbers before construction</h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"nhh-measure","fontSize":"body-lg","style":{"typography":{"fontWeight":"300","lineHeight":"1.65"}}} -->
<p class="nhh-measure has-body-lg-font-size" style="font-weight:300;line-height:1.65">Design &amp; Discovery is a separate agreement that comes before construction. It gives us time to understand what you want, study the property and price the work accurately, so you decide about construction with real plans and real numbers in front of you.</p>
<!-- /wp:paragraph -->

<!-- wp:columns {"style":{"spacing":{"blockGap":{"left":"48px","top":"40px"},"margin":{"top":"40px"}}}} -->
<div class="wp-block-columns" style="margin-top:40px"><!-- wp:column {"className":"nhh-step"} -->
<div class="wp-block-column nhh-step"><!-- wp:paragraph {"className":"nhh-step__num"} -->
<p class="nhh-step__num">01</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3,"fontSize":"title"} -->
<h3 class="wp-block-heading has-title-font-size">The property</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>We check zoning, setbacks, easements and any HOA or architectural review rules, line up utilities and tap fees, and arrange the soil evaluation and site work needed to study the lot.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column {"className":"nhh-step"} -->
<div class="wp-block-column nhh-step"><!-- wp:paragraph {"className":"nhh-step__num"} -->
<p class="nhh-step__num">02</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3,"fontSize":"title"} -->
<h3 class="wp-block-heading has-title-font-size">The design</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>You work with our project manager, architect, drafter and interior designer to finalize the floor plan, exterior and selections. Engineers handle any structural changes.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column {"className":"nhh-step"} -->
<div class="wp-block-column nhh-step"><!-- wp:paragraph {"className":"nhh-step__num"} -->
<p class="nhh-step__num">03</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3,"fontSize":"title"} -->
<h3 class="wp-block-heading has-title-font-size">The budget</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>We price your plans with our subcontractors and suppliers, review allowances and finish selections with you, and build a detailed construction budget.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column {"className":"nhh-step"} -->
<div class="wp-block-column nhh-step"><!-- wp:paragraph {"className":"nhh-step__num"} -->
<p class="nhh-step__num">04</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3,"fontSize":"title"} -->
<h3 class="wp-block-heading has-title-font-size">Your decision</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>We present a detailed Construction Agreement, and you decide whether to move forward. If you do, we schedule construction and prepare for permits.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->

<!-- wp:paragraph {"className":"is-style-arrow-link","style":{"spacing":{"margin":{"top":"32px"}}}} -->
<p class="is-style-arrow-link" style="margin-top:32px"><a href="/preconstruction/">How Design &amp; Discovery works</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"align":"full","backgroundColor":"surface-warm","style":{"spacing":{"padding":{"top":"var:preset|spacing|section","bottom":"var:preset|spacing|section"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull has-surface-warm-background-color has-background" style="padding-top:var(--wp--preset--spacing--section);padding-bottom:var(--wp--preset--spacing--section)"><!-- wp:columns {"verticalAlignment":"center","className":"nhh-split nhh-split--reverse","style":{"spacing":{"blockGap":{"left":"72px","top":"32px"}}}} -->
<div class="wp-block-columns are-vertically-aligned-center nhh-split nhh-split--reverse"><!-- wp:column {"verticalAlignment":"center","width":"48%"} -->
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:48%"><!-- wp:paragraph {"className":"is-style-eyebrow","textColor":"horizon-blue"} -->
<p class="is-style-eyebrow has-horizon-blue-color has-text-color">Local and on site</p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading">Look for the Carolina Blue trucks</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>We are based in Denver, NC, and our team is out on our job sites throughout the week. When you see the Carolina Blue trucks around the lake, that is our team on the way to a build or a renovation.</p>
<!-- /wp:paragraph -->

<!-- wp:list {"className":"is-style-checklist"} -->
<ul class="wp-block-list is-style-checklist"><!-- wp:list-item -->
<li>Office at 7680 Townsend Dr. in Denver, NC</li>
<!-- /wp:list-item --><!-- wp:list-item -->
<li>Veteran-owned and locally run</li>
<!-- /wp:list-item --></ul>
<!-- /wp:list -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="tel:+17049660510">Call (704) 966-0510</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:column -->

<!-- wp:column {"verticalAlignment":"center","width":"52%"} -->
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:52%"><!-- wp:image {"sizeSlug": "full", "linkDestination": "none", "aspectRatio": "1263/616", "scale": "cover", "className": "nhh-rounded"} -->
<figure class="wp-block-image size-full nhh-rounded"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/truck/truck-carolina-blue.webp' ) ); ?>" alt="Next Horizon Homes pickup truck with the company logo and Custom Homes | Renovations lettering" style="aspect-ratio:1263/616;object-fit:cover"/></figure>
<!-- /wp:image --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->

<!-- wp:pattern {"slug":"nhh/relocation-teaser"} /-->

<!-- wp:pattern {"slug":"nhh/service-areas-strip"} /-->

<!-- wp:pattern {"slug":"nhh/inquiry"} /-->
