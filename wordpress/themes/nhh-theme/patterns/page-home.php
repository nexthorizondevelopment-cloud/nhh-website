<?php
/**
 * Title: Home page
 * Slug: nhh/page-home
 * Categories: nhh-pages
 * Description: The full home page: video header, credentials, project mosaic, services, lifestyle sections, process, projects and contact.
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
<p class="nhh-proof__item nhh-icon--calendar">22+ years building</p>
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
<p class="is-style-eyebrow has-horizon-blue-color has-text-color">Custom homes &amp; renovations</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":2,"fontSize":"display-lg"} -->
<h2 class="wp-block-heading has-display-lg-font-size">This is Next Horizon Homes.</h2>
<!-- /wp:heading --></div>
<!-- /wp:column -->

<!-- wp:column {"verticalAlignment":"bottom"} -->
<div class="wp-block-column is-vertically-aligned-bottom"><!-- wp:paragraph {"className":"nhh-measure","fontSize":"body-lg","style":{"typography":{"fontWeight":"300","lineHeight":"1.65"}}} -->
<p class="nhh-measure has-body-lg-font-size" style="font-weight:300;line-height:1.65">Veteran-owned and led by Matt Phillips, we design and build custom homes and renovations from Lake Norman to Lake Hickory. One point of contact, straight answers and no surprises, from the first conversation to the final walkthrough.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->

<!-- wp:group {"align":"wide","className":"nhh-mosaic","style":{"spacing":{"margin":{"top":"48px"}}},"layout":{"type":"default"}} -->
<div class="wp-block-group alignwide nhh-mosaic" style="margin-top:48px"><!-- wp:image {"sizeSlug": "full", "linkDestination": "none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/services/renovations.webp' ) ); ?>" alt="Two-story great room with arched windows after an interior renovation in Mooresville"/></figure>
<!-- /wp:image -->

<!-- wp:image {"sizeSlug": "full", "linkDestination": "none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/projects/whitewash-kitchen.webp' ) ); ?>" alt="White kitchen with a navy island in the Whitewash Trail custom home"/></figure>
<!-- /wp:image -->

<!-- wp:image {"sizeSlug": "full", "linkDestination": "none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/services/custom-homes.webp' ) ); ?>" alt="Custom lake home on Wateredge Drive in Sherrills Ford"/></figure>
<!-- /wp:image -->

<!-- wp:image {"sizeSlug": "full", "linkDestination": "none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/projects/waterford-living.webp' ) ); ?>" alt="Living room with a stone fireplace in the Waterford Drive renovation"/></figure>
<!-- /wp:image -->

<!-- wp:image {"sizeSlug": "full", "linkDestination": "none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/projects/whitewash-fireplace.webp' ) ); ?>" alt="Family room with a navy fireplace wall in the Whitewash Trail custom home"/></figure>
<!-- /wp:image --></div>
<!-- /wp:group -->

<!-- wp:paragraph {"className":"is-style-arrow-link","style":{"spacing":{"margin":{"top":"24px"}}}} -->
<p class="is-style-arrow-link"><a href="/projects/">See all of our projects</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"align":"full","backgroundColor":"surface-warm","style":{"spacing":{"padding":{"top":"var:preset|spacing|section","bottom":"var:preset|spacing|section"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull has-surface-warm-background-color has-background" style="padding-top:var(--wp--preset--spacing--section);padding-bottom:var(--wp--preset--spacing--section)"><!-- wp:paragraph {"className":"is-style-eyebrow","textColor":"horizon-blue"} -->
<p class="is-style-eyebrow has-horizon-blue-color has-text-color">Ways to build</p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading">Start from your land, a plan or the home you have</h2>
<!-- /wp:heading -->

<!-- wp:columns {"className":"nhh-card-row","style":{"spacing":{"blockGap":{"left":"24px","top":"24px"},"margin":{"top":"24px"}}}} -->
<div class="wp-block-columns nhh-card-row" style="margin-top:24px"><!-- wp:column -->
<div class="wp-block-column"><!-- wp:group {"className":"is-style-icon-card nhh-icon--home","layout":{"type":"default"}} -->
<div class="wp-block-group is-style-icon-card nhh-icon--home"><!-- wp:heading {"level":3,"fontSize":"title"} -->
<h3 class="wp-block-heading has-title-font-size">Custom Homes</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Designed and built from the ground up, around your land and the way you live.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"is-style-arrow-link"} -->
<p class="is-style-arrow-link"><a href="/custom-homes/">Custom homes</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:group {"className":"is-style-icon-card nhh-icon--lot","layout":{"type":"default"}} -->
<div class="wp-block-group is-style-icon-card nhh-icon--lot"><!-- wp:heading {"level":3,"fontSize":"title"} -->
<h3 class="wp-block-heading has-title-font-size">Build on Your Lot</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>A new home on land you already own, with the lot evaluated before anything is drawn.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"is-style-arrow-link"} -->
<p class="is-style-arrow-link"><a href="/custom-homes/build-on-your-lot/">Build on your lot</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:group {"className":"is-style-icon-card nhh-icon--plan","layout":{"type":"default"}} -->
<div class="wp-block-group is-style-icon-card nhh-icon--plan"><!-- wp:heading {"level":3,"fontSize":"title"} -->
<h3 class="wp-block-heading has-title-font-size">Home Plans</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Luxury and lake plans to start from and make your own.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"is-style-arrow-link"} -->
<p class="is-style-arrow-link"><a href="/custom-home-plans/">Browse home plans</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->

<!-- wp:columns {"className":"nhh-card-row","style":{"spacing":{"blockGap":{"left":"24px","top":"24px"},"margin":{"top":"24px"}}}} -->
<div class="wp-block-columns nhh-card-row" style="margin-top:24px"><!-- wp:column -->
<div class="wp-block-column"><!-- wp:group {"className":"is-style-icon-card nhh-icon--key","layout":{"type":"default"}} -->
<div class="wp-block-group is-style-icon-card nhh-icon--key"><!-- wp:heading {"level":3,"fontSize":"title"} -->
<h3 class="wp-block-heading has-title-font-size">ADUs</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Guest houses, in-law suites, pool houses and garages.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"is-style-arrow-link"} -->
<p class="is-style-arrow-link"><a href="/accessory-dwelling-units/">Accessory dwelling units</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:group {"className":"is-style-icon-card nhh-icon--hammer","layout":{"type":"default"}} -->
<div class="wp-block-group is-style-icon-card nhh-icon--hammer"><!-- wp:heading {"level":3,"fontSize":"title"} -->
<h3 class="wp-block-heading has-title-font-size">Renovations</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Kitchens, baths, additions and whole-home updates.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"is-style-arrow-link"} -->
<p class="is-style-arrow-link"><a href="/renovations/">Renovations</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:group {"className":"is-style-icon-card nhh-icon--sun","layout":{"type":"default"}} -->
<div class="wp-block-group is-style-icon-card nhh-icon--sun"><!-- wp:heading {"level":3,"fontSize":"title"} -->
<h3 class="wp-block-heading has-title-font-size">Outdoor Living</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Screened porches, sunrooms, decks, outdoor kitchens and boathouses.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"is-style-arrow-link"} -->
<p class="is-style-arrow-link"><a href="/outdoor-living/">Outdoor living</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->

<!-- wp:group {"style":{"spacing":{"padding":{"top":"var:preset|spacing|section","bottom":"var:preset|spacing|section"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group" style="padding-top:var(--wp--preset--spacing--section);padding-bottom:var(--wp--preset--spacing--section)"><!-- wp:columns {"verticalAlignment":"center","className":"nhh-split","style":{"spacing":{"blockGap":{"left":"72px","top":"32px"}}}} -->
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
<p>Whether your lot is on the water or a short drive from it, we design around the views, the light and the way your family wants to spend its weekends.</p>
<!-- /wp:paragraph -->

<!-- wp:list {"className":"is-style-checklist"} -->
<ul class="wp-block-list is-style-checklist"><!-- wp:list-item -->
<li>Homes placed to make the most of lake views</li>
<!-- /wp:list-item --><!-- wp:list-item -->
<li>Screened porches, sunrooms and decks</li>
<!-- /wp:list-item --><!-- wp:list-item -->
<li>Outdoor kitchens, pavilions and boathouses</li>
<!-- /wp:list-item --><!-- wp:list-item -->
<li>Waterfront and inland lots from Lake Norman to Lake Hickory</li>
<!-- /wp:list-item --></ul>
<!-- /wp:list -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="/outdoor-living/">Outdoor living</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->

<!-- wp:group {"align":"full","backgroundColor":"surface-warm","style":{"spacing":{"padding":{"top":"var:preset|spacing|section","bottom":"var:preset|spacing|section"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull has-surface-warm-background-color has-background" style="padding-top:var(--wp--preset--spacing--section);padding-bottom:var(--wp--preset--spacing--section)"><!-- wp:columns {"verticalAlignment":"center","className":"nhh-split nhh-split--reverse","style":{"spacing":{"blockGap":{"left":"72px","top":"32px"}}}} -->
<div class="wp-block-columns are-vertically-aligned-center nhh-split nhh-split--reverse"><!-- wp:column {"verticalAlignment":"center","width":"48%"} -->
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:48%"><!-- wp:paragraph {"className":"is-style-eyebrow","textColor":"horizon-blue"} -->
<p class="is-style-eyebrow has-horizon-blue-color has-text-color">Made for family</p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading">Room for the people you love</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Kitchens that hold the whole family, guest suites for visiting parents, and space that grows with you.</p>
<!-- /wp:paragraph -->

<!-- wp:list {"className":"is-style-checklist"} -->
<ul class="wp-block-list is-style-checklist"><!-- wp:list-item -->
<li>Open kitchens and gathering spaces</li>
<!-- /wp:list-item --><!-- wp:list-item -->
<li>Guest houses and in-law suites</li>
<!-- /wp:list-item --><!-- wp:list-item -->
<li>Kitchen, bath and whole-home renovations</li>
<!-- /wp:list-item --><!-- wp:list-item -->
<li>Additions that feel like they were always there</li>
<!-- /wp:list-item --></ul>
<!-- /wp:list -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="/projects/">See our projects</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:column -->

<!-- wp:column {"verticalAlignment":"center","width":"52%"} -->
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:52%"><!-- wp:image {"sizeSlug": "full", "linkDestination": "none", "aspectRatio": "4/3", "scale": "cover", "className": "nhh-rounded"} -->
<figure class="wp-block-image size-full nhh-rounded"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/life/family-kitchen.webp' ) ); ?>" alt="Mother and two children decorating a cake together at a kitchen island" style="aspect-ratio:4/3;object-fit:cover"/></figure>
<!-- /wp:image --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->

<!-- wp:group {"style":{"spacing":{"padding":{"top":"var:preset|spacing|section","bottom":"var:preset|spacing|section"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group" style="padding-top:var(--wp--preset--spacing--section);padding-bottom:var(--wp--preset--spacing--section)"><!-- wp:paragraph {"className":"is-style-eyebrow","textColor":"horizon-blue"} -->
<p class="is-style-eyebrow has-horizon-blue-color has-text-color">Our interiors</p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading">Inside our homes</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>A look inside a few of the homes we have built and renovated.</p>
<!-- /wp:paragraph -->

<!-- wp:group {"align":"wide","className":"nhh-interiors","style":{"spacing":{"margin":{"top":"40px"}}},"layout":{"type":"default"}} -->
<div class="wp-block-group alignwide nhh-interiors" style="margin-top:40px"><!-- wp:group {"className":"nhh-interior","layout":{"type":"default"}} -->
<div class="wp-block-group nhh-interior"><!-- wp:image {"sizeSlug": "full", "linkDestination": "none", "aspectRatio": "4/3", "scale": "cover"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/projects/water-edge-kitchen.webp' ) ); ?>" alt="Sage green kitchen with a wood island at the Water Edge custom home" style="aspect-ratio:4/3;object-fit:cover"/></figure>
<!-- /wp:image -->

<!-- wp:paragraph {"className":"nhh-interior__label"} -->
<p class="nhh-interior__label">Water Edge · Kitchen</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"nhh-interior","layout":{"type":"default"}} -->
<div class="wp-block-group nhh-interior"><!-- wp:image {"sizeSlug": "full", "linkDestination": "none", "aspectRatio": "4/3", "scale": "cover"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/projects/waterford-open-kitchen.webp' ) ); ?>" alt="Open kitchen and living area with a skylight in the Waterford renovation" style="aspect-ratio:4/3;object-fit:cover"/></figure>
<!-- /wp:image -->

<!-- wp:paragraph {"className":"nhh-interior__label"} -->
<p class="nhh-interior__label">Waterford · Kitchen and living</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"nhh-interior","layout":{"type":"default"}} -->
<div class="wp-block-group nhh-interior"><!-- wp:image {"sizeSlug": "full", "linkDestination": "none", "aspectRatio": "4/3", "scale": "cover"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/projects/whitewash-kitchen.webp' ) ); ?>" alt="White kitchen with a navy island in the Whitewash Trail custom home" style="aspect-ratio:4/3;object-fit:cover"/></figure>
<!-- /wp:image -->

<!-- wp:paragraph {"className":"nhh-interior__label"} -->
<p class="nhh-interior__label">Whitewash Trail · Kitchen</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"nhh-interior","layout":{"type":"default"}} -->
<div class="wp-block-group nhh-interior"><!-- wp:image {"sizeSlug": "full", "linkDestination": "none", "aspectRatio": "4/3", "scale": "cover"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/projects/waterford-powder.webp' ) ); ?>" alt="Powder room with botanical wallpaper and a brass mirror in the Waterford renovation" style="aspect-ratio:4/3;object-fit:cover"/></figure>
<!-- /wp:image -->

<!-- wp:paragraph {"className":"nhh-interior__label"} -->
<p class="nhh-interior__label">Waterford · Powder room</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"nhh-interior","layout":{"type":"default"}} -->
<div class="wp-block-group nhh-interior"><!-- wp:image {"sizeSlug": "full", "linkDestination": "none", "aspectRatio": "4/3", "scale": "cover"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/projects/water-edge-lake-room.webp' ) ); ?>" alt="Room with windows on two walls facing the lake at Water Edge" style="aspect-ratio:4/3;object-fit:cover"/></figure>
<!-- /wp:image -->

<!-- wp:paragraph {"className":"nhh-interior__label"} -->
<p class="nhh-interior__label">Water Edge · Lake view</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"nhh-interior","layout":{"type":"default"}} -->
<div class="wp-block-group nhh-interior"><!-- wp:image {"sizeSlug": "full", "linkDestination": "none", "aspectRatio": "4/3", "scale": "cover"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/projects/waterford-range.webp' ) ); ?>" alt="Range wall with a brass-trimmed hood in the Waterford renovation" style="aspect-ratio:4/3;object-fit:cover"/></figure>
<!-- /wp:image -->

<!-- wp:paragraph {"className":"nhh-interior__label"} -->
<p class="nhh-interior__label">Waterford · Range wall</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"nhh-interior","layout":{"type":"default"}} -->
<div class="wp-block-group nhh-interior"><!-- wp:image {"sizeSlug": "full", "linkDestination": "none", "aspectRatio": "4/3", "scale": "cover"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/projects/whitewash-fireplace.webp' ) ); ?>" alt="Family room with a navy fireplace wall in the Whitewash Trail custom home" style="aspect-ratio:4/3;object-fit:cover"/></figure>
<!-- /wp:image -->

<!-- wp:paragraph {"className":"nhh-interior__label"} -->
<p class="nhh-interior__label">Whitewash Trail · Family room</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"nhh-interior","layout":{"type":"default"}} -->
<div class="wp-block-group nhh-interior"><!-- wp:image {"sizeSlug": "full", "linkDestination": "none", "aspectRatio": "4/3", "scale": "cover"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/projects/water-edge-bath.webp' ) ); ?>" alt="Primary bath with a freestanding tub at Water Edge" style="aspect-ratio:4/3;object-fit:cover"/></figure>
<!-- /wp:image -->

<!-- wp:paragraph {"className":"nhh-interior__label"} -->
<p class="nhh-interior__label">Water Edge · Primary bath</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:paragraph {"className":"is-style-arrow-link","style":{"spacing":{"margin":{"top":"28px"}}}} -->
<p class="is-style-arrow-link"><a href="/projects/">See all of our projects</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"align":"full","backgroundColor":"surface-warm","style":{"spacing":{"padding":{"top":"var:preset|spacing|section","bottom":"var:preset|spacing|section"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull has-surface-warm-background-color has-background" style="padding-top:var(--wp--preset--spacing--section);padding-bottom:var(--wp--preset--spacing--section)"><!-- wp:paragraph {"className":"is-style-eyebrow","textColor":"horizon-blue"} -->
<p class="is-style-eyebrow has-horizon-blue-color has-text-color">Why choose us</p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading">Why homeowners choose Next Horizon Homes</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>We are not just builders. We are locals who understand the land, the codes, and the expectations of homeowners from Lake Norman to Lake Hickory.</p>
<!-- /wp:paragraph -->

<!-- wp:columns {"className":"nhh-card-row","style":{"spacing":{"blockGap":{"left":"24px","top":"24px"},"margin":{"top":"24px"}}}} -->
<div class="wp-block-columns nhh-card-row" style="margin-top:24px"><!-- wp:column -->
<div class="wp-block-column"><!-- wp:group {"className":"is-style-icon-card nhh-icon--flag","layout":{"type":"default"}} -->
<div class="wp-block-group is-style-icon-card nhh-icon--flag"><!-- wp:heading {"level":3,"fontSize":"title"} -->
<h3 class="wp-block-heading has-title-font-size">Veteran-led leadership</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Every project is guided with accountability, discipline, and a strong commitment to doing things the right way.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:group {"className":"is-style-icon-card nhh-icon--chat","layout":{"type":"default"}} -->
<div class="wp-block-group is-style-icon-card nhh-icon--chat"><!-- wp:heading {"level":3,"fontSize":"title"} -->
<h3 class="wp-block-heading has-title-font-size">No surprises approach</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Clear expectations, honest communication, and regular updates throughout the process.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:group {"className":"is-style-icon-card nhh-icon--lot","layout":{"type":"default"}} -->
<div class="wp-block-group is-style-icon-card nhh-icon--lot"><!-- wp:heading {"level":3,"fontSize":"title"} -->
<h3 class="wp-block-heading has-title-font-size">Local know-how</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>We live and work here and understand the details that matter when building around the lakes.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:group {"className":"is-style-icon-card nhh-icon--award","layout":{"type":"default"}} -->
<div class="wp-block-group is-style-icon-card nhh-icon--award"><!-- wp:heading {"level":3,"fontSize":"title"} -->
<h3 class="wp-block-heading has-title-font-size">Timeless craftsmanship</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Homes built with care, precision, and lasting quality from the ground up.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->

<!-- wp:group {"style":{"spacing":{"padding":{"top":"var:preset|spacing|section","bottom":"var:preset|spacing|section"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group" style="padding-top:var(--wp--preset--spacing--section);padding-bottom:var(--wp--preset--spacing--section)"><!-- wp:heading -->
<h2 class="wp-block-heading">A builder you can count on</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Most of our custom homes are completed in about 8 months, compared to the 10 to 12 months many builders take.</p>
<!-- /wp:paragraph -->

<!-- wp:columns {"style":{"spacing":{"blockGap":{"left":"32px","top":"24px"},"margin":{"top":"32px"}}}} -->
<div class="wp-block-columns" style="margin-top:32px"><!-- wp:column -->
<div class="wp-block-column"><!-- wp:paragraph {"style":{"typography":{"fontSize":"clamp(40px, 5vw, 64px)","fontWeight":"300","lineHeight":"1"}},"textColor":"horizon-blue"} -->
<p class="has-horizon-blue-color has-text-color" style="font-size:clamp(40px, 5vw, 64px);font-weight:300;line-height:1">22+</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"textColor":"muted","fontSize":"caption"} -->
<p class="has-muted-color has-text-color has-caption-font-size">Years building</p>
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
<p class="has-horizon-blue-color has-text-color" style="font-size:clamp(40px, 5vw, 64px);font-weight:300;line-height:1">10</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"textColor":"muted","fontSize":"caption"} -->
<p class="has-muted-color has-text-color has-caption-font-size">Towns we serve</p>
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

<!-- wp:group {"align":"full","backgroundColor":"surface-warm","style":{"spacing":{"padding":{"top":"var:preset|spacing|section","bottom":"var:preset|spacing|section"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull has-surface-warm-background-color has-background" style="padding-top:var(--wp--preset--spacing--section);padding-bottom:var(--wp--preset--spacing--section)"><!-- wp:paragraph {"className":"is-style-eyebrow","textColor":"horizon-blue"} -->
<p class="is-style-eyebrow has-horizon-blue-color has-text-color">Lake life</p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading">Life at the lake</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Dock mornings, boat days and dinners on the deck. We build homes for the way families here actually live.</p>
<!-- /wp:paragraph -->

<!-- wp:group {"align":"wide","className":"nhh-photo-strip","style":{"spacing":{"margin":{"top":"40px"}}},"layout":{"type":"default"}} -->
<div class="wp-block-group alignwide nhh-photo-strip" style="margin-top:40px"><!-- wp:image {"sizeSlug": "full", "linkDestination": "none", "aspectRatio": "4/5", "scale": "cover"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/life/dog-dock.webp' ) ); ?>" alt="Dog walking down a wooden dock on a wooded lake" style="aspect-ratio:4/5;object-fit:cover"/></figure>
<!-- /wp:image -->

<!-- wp:image {"sizeSlug": "full", "linkDestination": "none", "aspectRatio": "4/5", "scale": "cover"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/life/kids-boat.webp' ) ); ?>" alt="Father and two children in life jackets on a boat" style="aspect-ratio:4/5;object-fit:cover"/></figure>
<!-- /wp:image -->

<!-- wp:image {"sizeSlug": "full", "linkDestination": "none", "aspectRatio": "4/5", "scale": "cover"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/life/friends-deck.webp' ) ); ?>" alt="Couple relaxing on a deck by the water at sunset" style="aspect-ratio:4/5;object-fit:cover"/></figure>
<!-- /wp:image -->

<!-- wp:image {"sizeSlug": "full", "linkDestination": "none", "aspectRatio": "4/5", "scale": "cover"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/life/wine-dock.webp' ) ); ?>" alt="Two glasses of white wine on a wooden dock" style="aspect-ratio:4/5;object-fit:cover"/></figure>
<!-- /wp:image --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"style":{"spacing":{"padding":{"top":"var:preset|spacing|section","bottom":"var:preset|spacing|section"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group" style="padding-top:var(--wp--preset--spacing--section);padding-bottom:var(--wp--preset--spacing--section)"><!-- wp:paragraph {"className":"is-style-eyebrow","textColor":"horizon-blue"} -->
<p class="is-style-eyebrow has-horizon-blue-color has-text-color">Our process</p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading">Three steps to get started</h2>
<!-- /wp:heading -->

<!-- wp:columns {"className":"nhh-card-row","style":{"spacing":{"blockGap":{"left":"24px","top":"24px"},"margin":{"top":"24px"}}}} -->
<div class="wp-block-columns nhh-card-row" style="margin-top:24px"><!-- wp:column -->
<div class="wp-block-column"><!-- wp:group {"className":"is-style-icon-card nhh-icon--chat","layout":{"type":"default"}} -->
<div class="wp-block-group is-style-icon-card nhh-icon--chat"><!-- wp:heading {"level":3,"fontSize":"title"} -->
<h3 class="wp-block-heading has-title-font-size">Consultation</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>A complimentary conversation about your goals, property, budget, and timeline. This sets the right expectations from day one.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:group {"className":"is-style-icon-card nhh-icon--plan","layout":{"type":"default"}} -->
<div class="wp-block-group is-style-icon-card nhh-icon--plan"><!-- wp:heading {"level":3,"fontSize":"title"} -->
<h3 class="wp-block-heading has-title-font-size">Planning</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Lot evaluation, design ideas, scope, and selections, organized so your vision moves forward with fewer unknowns.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:group {"className":"is-style-icon-card nhh-icon--crane","layout":{"type":"default"}} -->
<div class="wp-block-group is-style-icon-card nhh-icon--crane"><!-- wp:heading {"level":3,"fontSize":"title"} -->
<h3 class="wp-block-heading has-title-font-size">Build</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Quality craftsmanship, trusted coordination, and communication that stays clear from groundbreaking to walkthrough.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"is-style-arrow-link"} -->
<p class="is-style-arrow-link"><a href="/process/">See all 7 steps</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->

<!-- wp:group {"style":{"spacing":{"padding":{"top":"var:preset|spacing|section","bottom":"var:preset|spacing|section"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group" style="padding-top:var(--wp--preset--spacing--section);padding-bottom:var(--wp--preset--spacing--section)"><!-- wp:columns {"verticalAlignment":"center","className":"nhh-split","style":{"spacing":{"blockGap":{"left":"72px","top":"32px"}}}} -->
<div class="wp-block-columns are-vertically-aligned-center nhh-split"><!-- wp:column {"verticalAlignment":"center","width":"52%"} -->
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:52%"><!-- wp:image {"sizeSlug": "full", "linkDestination": "none", "aspectRatio": "4/3", "scale": "cover", "className": "nhh-rounded"} -->
<figure class="wp-block-image size-full nhh-rounded"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/life/couple-porch.webp' ) ); ?>" alt="Couple with their dogs on a covered front porch" style="aspect-ratio:4/3;object-fit:cover"/></figure>
<!-- /wp:image --></div>
<!-- /wp:column -->

<!-- wp:column {"verticalAlignment":"center","width":"48%"} -->
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:48%"><!-- wp:paragraph {"className":"is-style-eyebrow","textColor":"horizon-blue"} -->
<p class="is-style-eyebrow has-horizon-blue-color has-text-color">Outdoor living</p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading">Porches made for slow mornings</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Covered porches, screened porches and sunrooms are some of our favorite things to build, because they are where people actually spend their time.</p>
<!-- /wp:paragraph -->

<!-- wp:list {"className":"is-style-checklist"} -->
<ul class="wp-block-list is-style-checklist"><!-- wp:list-item -->
<li>Screened and covered porches</li>
<!-- /wp:list-item --><!-- wp:list-item -->
<li>Sunrooms and porch enclosures</li>
<!-- /wp:list-item --><!-- wp:list-item -->
<li>Decks, pergolas and outdoor kitchens</li>
<!-- /wp:list-item --></ul>
<!-- /wp:list -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="/outdoor-living/">Outdoor living</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->

<!-- wp:group {"align":"full","backgroundColor":"surface-warm","style":{"spacing":{"padding":{"top":"var:preset|spacing|section","bottom":"var:preset|spacing|section"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull has-surface-warm-background-color has-background" style="padding-top:var(--wp--preset--spacing--section);padding-bottom:var(--wp--preset--spacing--section)"><!-- wp:columns {"verticalAlignment":"center","className":"nhh-split nhh-split--reverse","style":{"spacing":{"blockGap":{"left":"72px","top":"32px"}}}} -->
<div class="wp-block-columns are-vertically-aligned-center nhh-split nhh-split--reverse"><!-- wp:column {"verticalAlignment":"center","width":"48%"} -->
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:48%"><!-- wp:paragraph {"className":"is-style-eyebrow","textColor":"horizon-blue"} -->
<p class="is-style-eyebrow has-horizon-blue-color has-text-color">Local and on site</p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading">Look for the blue truck</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>We are based in Denver, NC, and we are on our job sites every week. When you see the blue truck around the lake, that is our team on the way to a build or a renovation.</p>
<!-- /wp:paragraph -->

<!-- wp:list {"className":"is-style-checklist"} -->
<ul class="wp-block-list is-style-checklist"><!-- wp:list-item -->
<li>Office at 7680 Townsend Dr. in Denver, NC</li>
<!-- /wp:list-item --><!-- wp:list-item -->
<li>One point of contact from the first call to the final walkthrough</li>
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
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:52%"><!-- wp:image {"sizeSlug": "full", "linkDestination": "none", "aspectRatio": "1141/520", "scale": "cover", "className": "nhh-rounded"} -->
<figure class="wp-block-image size-full nhh-rounded"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/truck/truck-studio.webp' ) ); ?>" alt="Next Horizon Homes pickup truck with the company logo and Custom Homes | Renovations lettering" style="aspect-ratio:1141/520;object-fit:cover"/></figure>
<!-- /wp:image --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->

<!-- wp:pattern {"slug":"nhh/featured-projects"} /-->

<!-- wp:group {"style":{"spacing":{"padding":{"top":"var:preset|spacing|section","bottom":"var:preset|spacing|section"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group" style="padding-top:var(--wp--preset--spacing--section);padding-bottom:var(--wp--preset--spacing--section)"><!-- wp:group {"style":{"spacing":{"margin":{"bottom":"40px"}}},"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between","verticalAlignment":"bottom"}} -->
<div class="wp-block-group" style="margin-bottom:40px"><!-- wp:group {"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"className":"is-style-eyebrow","textColor":"horizon-blue"} -->
<p class="is-style-eyebrow has-horizon-blue-color has-text-color">Available house designs</p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading">Luxury home plans to start from</h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"nhh-measure"} -->
<p class="nhh-measure">Proven luxury designs we can build on your lot and adapt to your views and wish list.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:paragraph {"className":"is-style-arrow-link"} -->
<p class="is-style-arrow-link"><a href="/custom-home-plans/">Browse all home plans</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:nhh/plan-grid {"postType":"property","collection":"luxury","count":3,"useFilters":false} /-->

<!-- wp:paragraph {"className":"nhh-plan-credit"} -->
<p class="nhh-plan-credit">Plans are designed by The House Designers and shown with their permission.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"align":"full","backgroundColor":"surface-warm","style":{"spacing":{"padding":{"top":"var:preset|spacing|section","bottom":"var:preset|spacing|section"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull has-surface-warm-background-color has-background" style="padding-top:var(--wp--preset--spacing--section);padding-bottom:var(--wp--preset--spacing--section)"><!-- wp:paragraph {"className":"is-style-eyebrow","textColor":"horizon-blue"} -->
<p class="is-style-eyebrow has-horizon-blue-color has-text-color">Life at home</p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading">Home is where life happens</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>We build the places where your best days happen: Saturday mornings on the dock, dinners that run late, and room for everyone, including the dog.</p>
<!-- /wp:paragraph -->

<!-- wp:group {"align":"wide","className":"nhh-photo-strip","style":{"spacing":{"margin":{"top":"40px"}}},"layout":{"type":"default"}} -->
<div class="wp-block-group alignwide nhh-photo-strip" style="margin-top:40px"><!-- wp:image {"sizeSlug": "full", "linkDestination": "none", "aspectRatio": "4/5", "scale": "cover"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/life/kids-jump-dock.webp' ) ); ?>" alt="Two children stretching on a lake dock on a summer day" style="aspect-ratio:4/5;object-fit:cover"/></figure>
<!-- /wp:image -->

<!-- wp:image {"sizeSlug": "full", "linkDestination": "none", "aspectRatio": "4/5", "scale": "cover"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/life/family-dinner-outdoor.webp' ) ); ?>" alt="Family sharing an outdoor dinner" style="aspect-ratio:4/5;object-fit:cover"/></figure>
<!-- /wp:image -->

<!-- wp:image {"sizeSlug": "full", "linkDestination": "none", "aspectRatio": "4/5", "scale": "cover"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/life/family-dog.webp' ) ); ?>" alt="Couple sitting on the floor with their dog at home" style="aspect-ratio:4/5;object-fit:cover"/></figure>
<!-- /wp:image -->

<!-- wp:image {"sizeSlug": "full", "linkDestination": "none", "aspectRatio": "4/5", "scale": "cover"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/life/dinner-lights.webp' ) ); ?>" alt="Family dinner outdoors under string lights" style="aspect-ratio:4/5;object-fit:cover"/></figure>
<!-- /wp:image --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:pattern {"slug":"nhh/service-areas-strip"} /-->

<!-- wp:pattern {"slug":"nhh/cta-band"} /-->
