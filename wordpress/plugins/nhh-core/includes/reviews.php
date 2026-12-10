<?php
/**
 * Google reviews band (0.6.43).
 *
 * Shows NHH's Google reviews through the free Trustindex plugin "Widgets for Google Reviews"
 * (wp-reviews-plugin-for-google). Trustindex connects to the Google Business Profile and does
 * the 5-star filtering (set in its own admin screen). This file only places the widget and
 * frames it.
 *
 * - [nhh_google_reviews] prints the band anywhere.
 * - The band also appears automatically just before the "Where we build" strip
 *   (nhh/service-areas-strip): home, town, neighborhood and Neighborhoods hub pages.
 * - The two luxury landing pages show it just above their inquiry form (the group with anchor
 *   "inquiry"). This works even when a page's content is a saved copy and not the theme pattern.
 * - Without Trustindex installed and connected, the band prints nothing at all.
 *
 * FTC rule on consumer reviews (16 CFR 465.7): showing only 5-star reviews is allowed as long as the
 * page doesn't present them as all or most of the reviews. So the band says it is a selection
 * and always links to the full Google profile. Pick a Trustindex layout whose header shows the
 * overall Google rating and review count.
 *
 * @package NHH_Core
 */

defined( 'ABSPATH' ) || exit;

/**
 * Link to every review on the Google Business Profile.
 * Option nhh_google_reviews_url overrides the default.
 */
function nhh_google_reviews_url(): string {
	$url = (string) get_option( 'nhh_google_reviews_url', '' );
	if ( '' === $url ) {
		$url = 'https://maps.app.goo.gl/HfJdT8SHhKPRJnP77'; // Google Maps link used in NHH's own journal posts.
	}
	return (string) apply_filters( 'nhh_google_reviews_url', $url );
}

/**
 * The Trustindex widget markup, or '' when the plugin isn't installed or connected yet.
 */
function nhh_google_reviews_widget(): string {
	if ( ! shortcode_exists( 'trustindex' ) ) {
		return '';
	}
	$html = trim( (string) do_shortcode( '[trustindex no-registration=google]' ) );
	// Not connected yet: Trustindex prints nothing or only an admin notice.
	if ( '' === $html || false === stripos( $html, 'ti-widget' ) ) {
		return '';
	}
	return $html;
}

/**
 * The whole band: heading, widget, link to all reviews. '' without a working widget.
 */
function nhh_google_reviews_band(): string {
	static $printed = false;
	if ( $printed || is_admin() ) {
		return '';
	}
	$widget = nhh_google_reviews_widget();
	if ( '' === $widget ) {
		return '';
	}
	$printed = true; // Once per page.
	$url     = esc_url( nhh_google_reviews_url() );

	return '<section class="nhh-reviews alignfull" aria-labelledby="nhh-reviews-h">'
		. '<div class="nhh-reviews__inner">'
		. '<p class="is-style-eyebrow has-horizon-blue-color has-text-color">Google reviews</p>'
		. '<h2 id="nhh-reviews-h" class="wp-block-heading">What our clients say</h2>'
		. '<p class="nhh-reviews__note">A selection of our 5-star reviews on Google.</p>'
		. '<div class="nhh-reviews__widget">' . $widget . '</div>'
		. '<p class="nhh-reviews__all"><a class="nhh-reviews__link" href="' . $url . '" target="_blank" rel="noopener">See all our reviews on Google</a></p>'
		. '</div></section>';
}

add_shortcode( 'nhh_google_reviews', 'nhh_google_reviews_band' );

/**
 * Put the band just before the "Where we build" strip.
 */
add_filter(
	'render_block',
	static function ( $html, $block ) {
		if ( 'core/pattern' === ( $block['blockName'] ?? '' )
			&& 'nhh/service-areas-strip' === ( $block['attrs']['slug'] ?? '' ) ) {
			return nhh_google_reviews_band() . $html;
		}
		// Luxury landing pages: just above the inquiry form, whether the page uses the theme
		// pattern or a saved copy of it.
		if ( 'core/group' === ( $block['blockName'] ?? '' )
			&& 'inquiry' === ( $block['attrs']['anchor'] ?? '' )
			&& 'page-landing' === get_page_template_slug() ) {
			return nhh_google_reviews_band() . $html;
		}
		return $html;
	},
	10,
	2
);
