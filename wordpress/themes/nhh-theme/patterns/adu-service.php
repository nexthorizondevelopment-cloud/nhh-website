<?php
/**
 * Title: ADU service page
 * Slug: nhh/adu-service
 * Categories: nhh-sections
 * Description: The Accessory Dwelling Units service page: intro, what we build, process, local rules, projects, featured plans, FAQ and inquiry. Photos are NHH projects.
 *
 * @package NHH_Theme
 */
?>
<!-- wp:group {"style":{"spacing":{"padding":{"top":"48px","bottom":"48px"}}},"layout":{"type":"constrained","contentSize":"1240px"}} -->
<div class="wp-block-group" style="padding-top:48px;padding-bottom:48px"><!-- wp:nhh/breadcrumbs /-->

<!-- wp:paragraph {"className":"is-style-eyebrow","textColor":"horizon-blue","style":{"spacing":{"margin":{"top":"40px"}}}} -->
<p class="is-style-eyebrow has-horizon-blue-color has-text-color" style="margin-top:40px">Accessory dwelling units</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":1,"className":"nhh-measure-wide"} -->
<h1 class="wp-block-heading nhh-measure-wide">ADU builder for Lake Norman and the surrounding area</h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"nhh-measure","fontSize":"body-lg","style":{"typography":{"fontWeight":"300","lineHeight":"1.65"}}} -->
<p class="nhh-measure has-body-lg-font-size" style="font-weight:300;line-height:1.65">Homeowners choose Next Horizon Homes because we start with what will actually work on their property, from zoning and septic capacity to where the front door should go. Through Design &amp; Discovery, we help you shape the layout, understand the costs, and move from plans and permits through construction with one team.</p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="#inquiry">Start a conversation</a></div>
<!-- /wp:button -->

<!-- wp:button {"className":"is-style-outline"} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="/accessory-dwelling-units/plans/">Browse ADU plans</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->

<!-- wp:group {"style":{"spacing":{"padding":{"bottom":"var:preset|spacing|section"}}},"layout":{"type":"constrained","contentSize":"960px"}} -->
<div class="wp-block-group" style="padding-bottom:var(--wp--preset--spacing--section)"><!-- wp:embed {"url":"https://vimeo.com/1034007951","type":"video","providerNameSlug":"vimeo","responsive":true,"className":"wp-embed-aspect-16-9 wp-has-aspect-ratio"} -->
<figure class="wp-block-embed is-type-video is-provider-vimeo wp-block-embed-vimeo wp-embed-aspect-16-9 wp-has-aspect-ratio"><div class="wp-block-embed__wrapper">
https://vimeo.com/1034007951
</div></figure>
<!-- /wp:embed --></div>
<!-- /wp:group -->

<!-- wp:group {"align":"full","backgroundColor":"surface-warm","style":{"spacing":{"padding":{"top":"var:preset|spacing|section","bottom":"var:preset|spacing|section"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull has-surface-warm-background-color has-background" style="padding-top:var(--wp--preset--spacing--section);padding-bottom:var(--wp--preset--spacing--section)"><!-- wp:heading -->
<h2 class="wp-block-heading">What we build</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Guest houses, in-law suites and garage apartments, and the spaces that make a property your own.</p>
<!-- /wp:paragraph -->

<!-- wp:columns {"style":{"spacing":{"blockGap":{"left":"32px","top":"32px"},"margin":{"top":"40px"}}}} -->
<div class="wp-block-columns" style="margin-top:40px"><!-- wp:column -->
<div class="wp-block-column"><?php if ( file_exists( get_theme_file_path( 'assets/images/adu/pool-cabana.webp' ) ) ) : ?>
<!-- wp:image {"aspectRatio":"3/2","scale":"cover","sizeSlug":"full"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/adu/pool-cabana.webp' ) ); ?>" alt="Covered pool cabana with a stained wood ceiling beside an in-ground pool" style="aspect-ratio:3/2;object-fit:cover"/><figcaption class="wp-element-caption">Pool cabana built by Next Horizon Homes</figcaption></figure>
<!-- /wp:image -->
<?php endif; ?></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><?php if ( file_exists( get_theme_file_path( 'assets/images/adu/detached-garage.webp' ) ) ) : ?>
<!-- wp:image {"aspectRatio":"3/2","scale":"cover","sizeSlug":"full"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/adu/detached-garage.webp' ) ); ?>" alt="Detached garage with white board-and-batten siding and black garage doors" style="aspect-ratio:3/2;object-fit:cover"/><figcaption class="wp-element-caption">Detached garage built by Next Horizon Homes (photo virtually staged)</figcaption></figure>
<!-- /wp:image -->
<?php endif; ?></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->

<!-- wp:columns {"style":{"spacing":{"blockGap":{"left":"32px","top":"8px"},"margin":{"top":"32px"}}}} -->
<div class="wp-block-columns" style="margin-top:32px"><!-- wp:column -->
<div class="wp-block-column"><!-- wp:heading {"level":3,"fontSize":"title"} -->
<h3 class="wp-block-heading has-title-font-size">Pool houses and cabanas</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>A place to change, cook and gather by the water, with room for guests to stay over.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:heading {"level":3,"fontSize":"title"} -->
<h3 class="wp-block-heading has-title-font-size">Garages and barndominium garages</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Shop and garage space for cars, boats and toys, with a finished lounge or apartment above.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->

<!-- wp:columns {"style":{"spacing":{"blockGap":{"left":"32px","top":"8px"}}}} -->
<div class="wp-block-columns"><!-- wp:column -->
<div class="wp-block-column"><!-- wp:heading {"level":3,"fontSize":"title"} -->
<h3 class="wp-block-heading has-title-font-size">Golf simulator and entertainment suites</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>A detached space for a simulator, a bar and a place to watch the game.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:heading {"level":3,"fontSize":"title"} -->
<h3 class="wp-block-heading has-title-font-size">Guest houses and in-law suites</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Private living space for family or guests, attached to the main home or set apart from it.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->

<!-- wp:group {"style":{"spacing":{"padding":{"top":"var:preset|spacing|section","bottom":"48px"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group" style="padding-top:var(--wp--preset--spacing--section);padding-bottom:48px"><!-- wp:columns {"style":{"spacing":{"blockGap":{"left":"64px","top":"32px"}}}} -->
<div class="wp-block-columns"><!-- wp:column {"width":"33.33%"} -->
<div class="wp-block-column" style="flex-basis:33.33%"><!-- wp:heading -->
<h2 class="wp-block-heading">Timeline and permits</h2>
<!-- /wp:heading --></div>
<!-- /wp:column -->

<!-- wp:column {"width":"66.66%"} -->
<div class="wp-block-column" style="flex-basis:66.66%"><!-- wp:paragraph -->
<p>Plan on several months from design through final inspection. We start with a site visit and Design &amp; Discovery. Once we understand the layout, utility connections, and any survey, engineering, or septic work the property needs, we can give you a schedule for your project.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p>We coordinate the drawings and supporting documents, submit the required zoning and building permit applications, and follow up on review comments. If the property needs well or septic approval, we help coordinate that review. During construction, we schedule the required inspections through final approval.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->

<!-- wp:group {"style":{"spacing":{"padding":{"top":"48px","bottom":"var:preset|spacing|section"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group" style="padding-top:48px;padding-bottom:var(--wp--preset--spacing--section)"><!-- wp:columns {"style":{"spacing":{"blockGap":{"left":"64px","top":"32px"}}}} -->
<div class="wp-block-columns"><!-- wp:column {"width":"33.33%"} -->
<div class="wp-block-column" style="flex-basis:33.33%"><!-- wp:heading -->
<h2 class="wp-block-heading">Can you build an ADU on your Lake Norman property?</h2>
<!-- /wp:heading --></div>
<!-- /wp:column -->

<!-- wp:column {"width":"66.66%"} -->
<div class="wp-block-column" style="flex-basis:66.66%"><!-- wp:paragraph -->
<p>We start with your address because the rules come from the county or town that regulates your lot. We check what you can build, where it can sit, how it will connect to utilities, and whether your intended use is allowed.</p>
<!-- /wp:paragraph -->

<!-- wp:table {"className":"nhh-rules"} -->
<figure class="wp-block-table nhh-rules"><table><thead><tr><th>Area</th><th>What we check</th></tr></thead><tbody><tr><td>Lincoln County</td><td>The county calls these private residential quarters. They can be attached or detached and are limited to 1,000 square feet or half the size of the main home, whichever is smaller. The owner must live in one of the two units, and the county prohibits renting the quarters.</td></tr><tr><td>Catawba County</td><td>The county allows one detached ADU per deeded lot with a detached single-family home. For a site-built or modular main home, the size limit is 1,000 square feet or half the main home’s gross heated floor area, whichever is greater. Both homes must have the same owner, who must live in one of the units or on an adjacent parcel. Setbacks, driveway access, and well and septic requirements also apply.</td></tr><tr><td>Gaston County</td><td>The county allows one attached or detached private residential quarters per lot. The ground-floor area is limited to 1,000 square feet or half the main home’s ground-floor area, whichever is smaller. A detached unit shares the main driveway and generally goes in the side or rear yard with 15-foot side and rear setbacks.</td></tr><tr><td>Iredell County</td><td>An ADU can be inside the main home, attached to it, or detached. The county caps it at 1,000 heated square feet. Detached units also have to meet the county’s accessory-building rules for size, setbacks, and height.</td></tr><tr><td>Mecklenburg County communities</td><td>We start with the town’s zoning rules for properties in Cornelius, Huntersville, and Davidson. In Cornelius, for example, the town allows one ADU on a qualifying single-family lot, and a detached unit must go in the rear yard.</td></tr></tbody></table></figure>
<!-- /wp:table --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->

<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|section","bottom":"var:preset|spacing|section"}},"border":{"top":{"color":"var:preset|color|hairline","width":"1px"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull" style="border-top-color:var(--wp--preset--color--hairline);border-top-width:1px;padding-top:var(--wp--preset--spacing--section);padding-bottom:var(--wp--preset--spacing--section)"><!-- wp:heading -->
<h2 class="wp-block-heading">ADU plans to start from</h2>
<!-- /wp:heading -->

<!-- wp:nhh/plan-grid {"postType":"adu-pages","count":3,"useFilters":false} /-->

<!-- wp:paragraph {"className":"is-style-arrow-link"} -->
<p class="is-style-arrow-link"><a href="/accessory-dwelling-units/plans/">See all ADU plans</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"style":{"spacing":{"padding":{"top":"var:preset|spacing|section","bottom":"var:preset|spacing|section"}}},"layout":{"type":"constrained","contentSize":"840px"}} -->
<div class="wp-block-group" style="padding-top:var(--wp--preset--spacing--section);padding-bottom:var(--wp--preset--spacing--section)"><!-- wp:heading -->
<h2 class="wp-block-heading">Questions homeowners ask</h2>
<!-- /wp:heading -->

<!-- wp:details -->
<details class="wp-block-details"><summary>Do I have to subdivide my property to build a second living space?</summary><!-- wp:paragraph -->
<p>An ADU can often share a lot with the main home. If you want a larger second house or a home you can sell separately, we’ll check whether the property can support a subdivision or another approval.</p>
<!-- /wp:paragraph --></details>
<!-- /wp:details -->

<!-- wp:details -->
<details class="wp-block-details"><summary>Can I build a two-bedroom ADU if I’m on septic?</summary><!-- wp:paragraph -->
<p>It depends on the approved capacity of your septic system and the space available on the lot. We start with the existing permit and site layout so we can find out early whether the system can serve the extra bedrooms or whether additional approval or work is needed.</p>
<!-- /wp:paragraph --></details>
<!-- /wp:details -->

<!-- wp:details -->
<details class="wp-block-details"><summary>Should we put the in-law suite in the basement or build it on the main level?</summary><!-- wp:paragraph -->
<p>If a parent will live there, we usually start with a main-level option with its own entrance, especially if avoiding stairs matters. We compare that with a walkout basement or a detached cottage based on the grade, privacy, and what each option would cost to build.</p>
<!-- /wp:paragraph --></details>
<!-- /wp:details -->

<!-- wp:details -->
<details class="wp-block-details"><summary>How much does an ADU cost?</summary><!-- wp:paragraph -->
<p>The biggest variables are the size and layout, how much site work is needed, the distance to utilities, and whether the septic system needs work. During Design &amp; Discovery, we price those items alongside the building so you can make decisions with the full project cost in view.</p>
<!-- /wp:paragraph --></details>
<!-- /wp:details -->

<!-- wp:details -->
<details class="wp-block-details"><summary>Can I rent it out?</summary><!-- wp:paragraph -->
<p>Rental rules depend on the address, and short-term rentals can have separate requirements. Lincoln County’s private residential quarters rules prohibit rentals. If rental income is part of your plan, tell us early so we can check the local rules and any HOA or deed restrictions before design starts.</p>
<!-- /wp:paragraph --></details>
<!-- /wp:details --></div>
<!-- /wp:group -->

<!-- wp:pattern {"slug":"nhh/service-areas-strip"} /-->

<!-- wp:pattern {"slug":"nhh/inquiry"} /-->
