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
	'covered-porch.webp'      => array( 'Long covered front porch with cedar posts, white board-and-batten siding and black railings', 'Covered porch, Waterford Drive renovation in Stanley' ),
	'covered-porch-rear.webp' => array( 'Covered back porch with cedar posts and a ceiling fan overlooking a landscaped yard', 'Covered back porch, Waterford Drive renovation in Stanley' ),
	'covered-porch-lake.webp' => array( 'Covered porch with a stained tongue-and-groove ceiling and a view of Lake Norman', 'Covered porch, Lakeview Shores Loop exterior renovation' ),
	'screened-porch.webp'     => array( 'Large screened porch with black framing on a new custom home in the woods', 'Screened porch on a custom home' ),
	'sunroom.webp'            => array( 'Covered patio enclosed as a sunroom with floor-to-ceiling windows', 'Covered patio converted to a sunroom' ),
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
<h1 class="wp-block-heading nhh-measure-wide">Screened porches, sunrooms and outdoor living spaces on Lake Norman</h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"nhh-measure","fontSize":"body-lg","style":{"typography":{"fontWeight":"300","lineHeight":"1.65"}}} -->
<p class="nhh-measure has-body-lg-font-size" style="font-weight:300;line-height:1.65">[TBD: Matt’s intro, two or three sentences on why homeowners hire Next Horizon Homes for porches and outdoor spaces.]</p>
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
<p>[TBD: Matt’s copy on how long a porch or sunroom project takes, what permits and HOA or lake approvals are involved, and how NHH handles them.]</p>
<!-- /wp:paragraph --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->

<!-- wp:group {"style":{"spacing":{"padding":{"top":"48px","bottom":"var:preset|spacing|section"}}},"layout":{"type":"constrained","contentSize":"840px"}} -->
<div class="wp-block-group" style="padding-top:48px;padding-bottom:var(--wp--preset--spacing--section)"><!-- wp:heading -->
<h2 class="wp-block-heading">Questions homeowners ask</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>[TBD: Matt’s FAQs, for example screened porch vs. sunroom, adding a porch to an existing home, and building near the lake.]</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:pattern {"slug":"nhh/inquiry"} /-->
