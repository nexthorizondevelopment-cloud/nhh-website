<?php
/**
 * Title: Project spotlight: The Point primary bath
 * Slug: nhh/project-spotlight
 * Categories: nhh-sections
 * Description: Home page showcase of the primary bathroom from the kitchen and primary bath renovation in The Point, Mooresville (0.6.79). Photos: 124 Chesterwood Ct professional set; no address or owner name on the site.
 *
 * @package NHH_Theme
 */

$nhh_img = static function ( string $name, array $widths ): string {
	$parts = array();
	foreach ( $widths as $suffix => $w ) {
		$parts[] = esc_url( get_theme_file_uri( 'assets/images/projects/' . $name . $suffix . '.webp' ) ) . ' ' . $w . 'w';
	}
	return implode( ', ', $parts );
};
?>
<!-- wp:group {"className":"nhh-spotlight","style":{"spacing":{"padding":{"top":"var:preset|spacing|section","bottom":"var:preset|spacing|section"}}},"layout":{"type":"constrained","contentSize":"1240px"}} -->
<div class="wp-block-group nhh-spotlight" style="padding-top:var(--wp--preset--spacing--section);padding-bottom:var(--wp--preset--spacing--section)"><!-- wp:columns {"verticalAlignment":"bottom","style":{"spacing":{"blockGap":{"left":"48px","top":"16px"}}}} -->
<div class="wp-block-columns are-vertically-aligned-bottom"><!-- wp:column {"verticalAlignment":"bottom","width":"60%"} -->
<div class="wp-block-column is-vertically-aligned-bottom" style="flex-basis:60%"><!-- wp:paragraph {"className":"is-style-eyebrow","textColor":"horizon-blue"} -->
<p class="is-style-eyebrow has-horizon-blue-color has-text-color">Renovation spotlight</p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading">A primary bath in The Point</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>We renovated the kitchen and primary bathroom in this Mooresville home. The new bath pairs a freestanding tub with a patterned mosaic half-wall, runs marble-look tile from floor to ceiling, and adds a walk-in shower with rain and handheld shower heads under a row of high windows.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column {"verticalAlignment":"bottom","width":"40%"} -->
<div class="wp-block-column is-vertically-aligned-bottom" style="flex-basis:40%"><!-- wp:paragraph {"align":"right","className":"is-style-arrow-link nhh-spotlight__link"} -->
<p class="has-text-align-right is-style-arrow-link nhh-spotlight__link"><a href="/projects/the-point/">See the full project</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->

<!-- wp:html -->
<div class="nhh-spotlight__grid">
	<a class="nhh-spotlight__item nhh-spotlight__item--main" href="/projects/the-point/"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/projects/the-point-tub.webp' ) ); ?>" srcset="<?php echo $nhh_img( 'the-point-tub', array( '-800w' => 800, '' => 1600 ) ); // phpcs:ignore ?>" sizes="(max-width: 781px) 100vw, 800px" width="1600" height="1066" alt="Freestanding tub in front of a tiled half-wall with a patterned mosaic inset" loading="lazy"></a>
	<a class="nhh-spotlight__item" href="/projects/the-point/"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/projects/the-point-tile.webp' ) ); ?>" srcset="<?php echo $nhh_img( 'the-point-tile', array( '-600w' => 600, '' => 1000 ) ); // phpcs:ignore ?>" sizes="(max-width: 781px) 50vw, 420px" width="1000" height="667" alt="Tub filler and patterned mosaic tile behind a freestanding tub" loading="lazy"></a>
	<a class="nhh-spotlight__item" href="/projects/the-point/"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/projects/the-point-shower.webp' ) ); ?>" srcset="<?php echo $nhh_img( 'the-point-shower', array( '-600w' => 600, '' => 1000 ) ); // phpcs:ignore ?>" sizes="(max-width: 781px) 50vw, 420px" width="1000" height="667" alt="Walk-in shower with a tiled niche, a handheld shower head and high windows" loading="lazy"></a>
</div>
<!-- /wp:html --></div>
<!-- /wp:group -->
