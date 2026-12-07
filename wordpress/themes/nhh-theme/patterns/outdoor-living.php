<?php
/**
 * Title: Outdoor Living service page
 * Slug: nhh/outdoor-living
 * Categories: nhh-sections
 * Description: The Outdoor Living service page: intro, photos of NHH porches, sunrooms, pergolas and outdoor kitchens, what we build, process, FAQ and inquiry. Photos are NHH projects; a photo only shows once its file is in assets/images/outdoor/.
 *
 * @package NHH_Theme
 */

// Photo slots: file in assets/images/outdoor/ => alt text, caption. Missing files are skipped.
$nhh_outdoor_photos = array(
	'sunroom.webp'            => array( 'Sunroom with a stained wood ceiling, ceiling fans and walls of windows facing the lake', 'Sunroom, Wateredge Drive renovation in Sherrills Ford' ),
	'sunroom-lake.webp'       => array( 'Sunroom interior with lake views through floor-to-ceiling windows', 'Sunroom, Wateredge Drive renovation in Sherrills Ford' ),
	'lake-deck-sunroom.webp'  => array( 'Lake house with a new sunroom and a finished addition below it', 'Sunroom and the addition below it, Wateredge Drive renovation' ),
	'screened-porch.webp'     => array( 'Large screened porch with a stained wood ceiling, ceiling fans and big windows into the house', 'Screened porch, Whitewash Trail custom home in Sherrills Ford' ),
	'stanley-outdoor-room.webp'   => array( 'Outdoor room addition with sliding glass doors and white siding', 'Outdoor room addition, Caneel Lane, Stanley' ),
	'stanley-outdoor-room-2.webp' => array( 'Corner of an outdoor room addition with black-framed windows, seen from the yard', 'Outdoor room addition, Caneel Lane, Stanley' ),
	'pergola-pool-framing.webp'   => array( 'Timber pergola frame over a pool deck with outdoor furniture', 'Pool-deck pergola during construction, Mt. Holly' ),
	'solarium-in-progress.webp'   => array( 'Deck solarium with walls of windows looking out to the lake, before final finishes', 'Deck solarium before final finishes, Mooresville' ),
	'solarium.webp'           => array( 'Glass-walled solarium built over an existing deck', 'Deck solarium' ),
	'pergola.webp'            => array( 'Timber pergola over a pool deck', 'Timber pergola' ),
	'outdoor-kitchen.webp'    => array( 'Outdoor kitchen with built-in grill and stone countertops under a wood ceiling', 'Outdoor kitchen and pool pavilion' ),
	'boathouse.webp'          => array( 'Two-level boathouse on the lake', 'Boathouse' ),
);
$nhh_outdoor_found = array();
foreach ( $nhh_outdoor_photos as $nhh_file => $nhh_text ) {
	if ( file_exists( get_theme_file_path( 'assets/images/outdoor/' . $nhh_file ) ) ) {
		$nhh_outdoor_found[ $nhh_file ] = $nhh_text;
	}
}
?>
<!-- wp:group {"style":{"spacing":{"padding":{"top":"48px","bottom":"48px"}}},"layout":{"type":"constrained","contentSize":"1240px"}} -->
<div class="wp-block-group" style="padding-top:48px;padding-bottom:48px"><!-- wp:nhh/breadcrumbs /-->

<!-- wp:paragraph {"className":"is-style-eyebrow","textColor":"horizon-blue","style":{"spacing":{"margin":{"top":"40px"}}}} -->
<p class="is-style-eyebrow has-horizon-blue-color has-text-color" style="margin-top:40px">Outdoor living</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":1,"className":"nhh-measure-wide"} -->
<h1 class="wp-block-heading nhh-measure-wide">Outdoor living areas for homes around Lake Norman and Lake Hickory</h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"nhh-measure","fontSize":"body-lg","style":{"typography":{"fontWeight":"300","lineHeight":"1.65"}}} -->
<p class="nhh-measure has-body-lg-font-size" style="font-weight:300;line-height:1.65">Next Horizon Homes designs and builds large outdoor living areas for Lake Norman and Lake Hickory homeowners. We bring covered pavilions, outdoor kitchens, fireplaces, patios, and poolside gathering spaces together so there’s room to cook, eat, and relax outside, whether it’s a quiet evening or you’re hosting the whole family.</p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="#inquiry">Start a conversation</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->

<?php if ( $nhh_outdoor_found ) : ?>
<!-- wp:group {"style":{"spacing":{"padding":{"bottom":"var:preset|spacing|section"}}},"layout":{"type":"constrained","contentSize":"1240px"}} -->
<div class="wp-block-group" style="padding-bottom:var(--wp--preset--spacing--section)"><!-- wp:group {"style":{"spacing":{"blockGap":"32px"}},"layout":{"type":"grid","columnCount":3,"minimumColumnWidth":"300px"}} -->
<div class="wp-block-group">
	<?php foreach ( $nhh_outdoor_found as $nhh_file => $nhh_text ) : ?>
<!-- wp:image {"aspectRatio":"3/2","scale":"cover","sizeSlug":"full"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/outdoor/' . $nhh_file ) ); ?>" alt="<?php echo esc_attr( $nhh_text[0] ); ?>" style="aspect-ratio:3/2;object-fit:cover"/><figcaption class="wp-element-caption"><?php echo esc_html( $nhh_text[1] ); ?></figcaption></figure>
<!-- /wp:image -->
	<?php endforeach; ?>
</div>
<!-- /wp:group --></div>
<!-- /wp:group -->
<?php endif; ?>

<?php
// Renderings: clearly labeled so they are never mistaken for completed work.
$nhh_renderings = array(
	'barriger-pergola.webp'         => array( 'Design rendering of a timber pergola beside a pool and a white house', 'Design rendering · Pool-deck pergola we are building in Mt. Holly' ),
	'screened-porch-fireplace.webp' => array( 'Rendering of a lakeside screened porch with a stone fireplace and outdoor sofas', 'Conceptual rendering · Screened porch with a stone fireplace' ),
	'outdoor-kitchen-pavilion.webp' => array( 'Rendering of an outdoor kitchen pavilion with a dining table and string lights by a lake', 'Conceptual rendering · Outdoor kitchen pavilion' ),
	'boathouse.webp'                => array( 'Rendering of a two-level boathouse with a rooftop deck on a wooded lake', 'Conceptual rendering · Boathouse with a rooftop deck' ),
	'pergola-deck.webp'             => array( 'Rendering of a large deck with a cedar pergola overlooking a lake at sunset', 'Conceptual rendering · Deck and pergola on the lake' ),
);
?>
<!-- wp:group {"align":"full","className":"nhh-renderings","style":{"spacing":{"padding":{"top":"var:preset|spacing|section","bottom":"var:preset|spacing|section"}},"border":{"top":{"color":"var:preset|color|hairline","width":"1px"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull nhh-renderings" style="border-top-color:var(--wp--preset--color--hairline);border-top-width:1px;padding-top:var(--wp--preset--spacing--section);padding-bottom:var(--wp--preset--spacing--section)"><!-- wp:paragraph {"className":"is-style-eyebrow","textColor":"horizon-blue"} -->
<p class="is-style-eyebrow has-horizon-blue-color has-text-color">What’s possible</p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading">Ideas for your outdoor space</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>These renderings show the kinds of outdoor spaces we can design and build. They are design concepts, not photos of finished projects.</p>
<!-- /wp:paragraph -->

<!-- wp:group {"style":{"spacing":{"blockGap":"32px","margin":{"top":"32px"}}},"layout":{"type":"grid","columnCount":2,"minimumColumnWidth":"320px"}} -->
<div class="wp-block-group" style="margin-top:32px">
	<?php foreach ( $nhh_renderings as $nhh_file => $nhh_text ) : ?>
<!-- wp:image {"aspectRatio":"3/2","scale":"cover","sizeSlug":"full","className":"nhh-rendering"} -->
<figure class="wp-block-image size-full nhh-rendering"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/outdoor/renderings/' . $nhh_file ) ); ?>" alt="<?php echo esc_attr( $nhh_text[0] ); ?>" style="aspect-ratio:3/2;object-fit:cover"/><figcaption class="wp-element-caption"><?php echo esc_html( $nhh_text[1] ); ?></figcaption></figure>
<!-- /wp:image -->
	<?php endforeach; ?>
</div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"align":"full","backgroundColor":"surface-warm","style":{"spacing":{"padding":{"top":"var:preset|spacing|section","bottom":"var:preset|spacing|section"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull has-surface-warm-background-color has-background" style="padding-top:var(--wp--preset--spacing--section);padding-bottom:var(--wp--preset--spacing--section)"><!-- wp:heading -->
<h2 class="wp-block-heading">What we build</h2>
<!-- /wp:heading -->

<!-- wp:columns {"style":{"spacing":{"blockGap":{"left":"32px","top":"8px"},"margin":{"top":"32px"}}}} -->
<div class="wp-block-columns" style="margin-top:32px"><!-- wp:column -->
<div class="wp-block-column"><!-- wp:heading {"level":3,"fontSize":"title"} -->
<h3 class="wp-block-heading has-title-font-size">Screened and covered porches</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>New porches on custom homes and added to existing ones, open or screened.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:heading {"level":3,"fontSize":"title"} -->
<h3 class="wp-block-heading has-title-font-size">Sunrooms and porch enclosures</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Covered patios and decks closed in with windows so the space works in every season.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:heading {"level":3,"fontSize":"title"} -->
<h3 class="wp-block-heading has-title-font-size">Decks and pergolas</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Decks, stairs and timber pergolas that give a yard or pool deck some shade and structure.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->

<!-- wp:columns {"style":{"spacing":{"blockGap":{"left":"32px","top":"8px"}}}} -->
<div class="wp-block-columns"><!-- wp:column -->
<div class="wp-block-column"><!-- wp:heading {"level":3,"fontSize":"title"} -->
<h3 class="wp-block-heading has-title-font-size">Outdoor kitchens and pavilions</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Covered cooking and dining areas next to the pool, with built-in grills and counters.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:heading {"level":3,"fontSize":"title"} -->
<h3 class="wp-block-heading has-title-font-size">Boathouses</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Boathouses and waterfront structures for lake properties.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:heading {"level":3,"fontSize":"title"} -->
<h3 class="wp-block-heading has-title-font-size">Pool houses and cabanas</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>For a cabana with a bath or guest space, see <a href="/accessory-dwelling-units/">accessory dwelling units</a>.</p>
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
<p>A large outdoor living project is typically a multi-month build. We start with a site visit to look at grades, drainage, utilities, and how the new space will connect to your home. Once we’ve agreed on the layout and scope, we’ll give you a schedule for design, approvals, and construction. We coordinate drawings and engineering as needed, submit permit applications for our scope, and schedule the required inspections.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->

<!-- wp:group {"style":{"spacing":{"padding":{"top":"48px","bottom":"var:preset|spacing|section"}}},"layout":{"type":"constrained","contentSize":"840px"}} -->
<div class="wp-block-group" style="padding-top:48px;padding-bottom:var(--wp--preset--spacing--section)"><!-- wp:heading -->
<h2 class="wp-block-heading">Questions homeowners ask</h2>
<!-- /wp:heading -->

<!-- wp:details -->
<details class="wp-block-details"><summary>Can you design the entire backyard as one project?</summary><!-- wp:paragraph -->
<p>Yes. We look at the whole space, including how you get from the house to the kitchen, where guests will gather, and how people will move between the patio and pool. Planning it together helps us get the layout, grading, and utilities right from the start.</p>
<!-- /wp:paragraph --></details>
<!-- /wp:details -->

<!-- wp:details -->
<details class="wp-block-details"><summary>Can you work around an existing pool or coordinate with my pool builder?</summary><!-- wp:paragraph -->
<p>Yes. If you already have a pool, we can design around it. If you’re adding one, we can coordinate with your pool builder on elevations, drainage, utility routes, and construction access so the pool and outdoor living area fit together.</p>
<!-- /wp:paragraph --></details>
<!-- /wp:details -->

<!-- wp:details -->
<details class="wp-block-details"><summary>Can we build it in phases?</summary><!-- wp:paragraph -->
<p>Yes. We can design the full project now and build it in stages. For example, we can build the pavilion and patio first and run the utility lines for a future outdoor kitchen before the finished surfaces go in.</p>
<!-- /wp:paragraph --></details>
<!-- /wp:details -->

<!-- wp:details -->
<details class="wp-block-details"><summary>What drives the cost of a large outdoor living project?</summary><!-- wp:paragraph -->
<p>Grading, retaining walls, foundations, and how the roof connects to the house can have as much impact on the budget as the features you see. We talk through those costs alongside choices like appliances, fireplaces, and motorized screens so you can decide where to spend.</p>
<!-- /wp:paragraph --></details>
<!-- /wp:details --></div>
<!-- /wp:group -->

<!-- wp:pattern {"slug":"nhh/service-areas-strip"} /-->

<!-- wp:pattern {"slug":"nhh/inquiry"} /-->
