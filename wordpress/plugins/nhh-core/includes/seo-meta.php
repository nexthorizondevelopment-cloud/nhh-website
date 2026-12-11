<?php
/**
 * Search titles, descriptions and the default share image (0.6.25).
 *
 * - Fills the Yoast SEO title and meta description of the main pages and town pages,
 *   only where they are empty, so edits made in Yoast are never overwritten.
 * - Project pages without a description use the start of their summary.
 * - Pages with no image of their own share assets/images/social/default-share.jpg
 *   (1200 x 630, an NHH home) on Facebook, LinkedIn and in text messages.
 *
 * @package NHH_Core
 */

defined( 'ABSPATH' ) || exit;

const NHH_SEO_META_REV = 2; // Raise when the list below changes (2: /preconstruction/, 0.6.62).

/**
 * Search title and description per page path.
 */
function nhh_seo_meta_pages(): array {
	$pages = array(
		'home'                          => array( 'Custom Home Builder Lake Norman, NC | Next Horizon Homes', 'Veteran-owned custom home builder in Denver, NC. Custom homes, build on your lot, renovations and ADUs from Lake Norman to Lake Hickory.' ),
		'custom-homes'                  => array( 'Custom Homes in Lake Norman, NC | Next Horizon Homes', 'Custom homes designed and built around how your family lives, from the first site visit to move-in, by a veteran-owned Lake Norman builder.' ),
		'custom-homes/build-on-your-lot' => array( 'Build on Your Lot in Lake Norman, NC | Next Horizon Homes', 'Own land, or about to? We evaluate your lot, design the home and build it, across Lake Norman and Lake Hickory. Start with a site visit.' ),
		'renovations'                   => array( 'Home Renovations in Lake Norman, NC | Next Horizon Homes', 'Kitchens, baths, additions and whole-home renovations in the Lake Norman area, planned in detail and built by our own team.' ),
		'accessory-dwelling-units'      => array( 'ADUs & Guest Houses in Lake Norman, NC | Next Horizon Homes', 'Guest houses, in-law suites and detached ADUs designed and built for your lot in the Lake Norman and Lake Hickory area.' ),
		'accessory-dwelling-units/plans' => array( 'ADU Plans | Next Horizon Homes', 'Browse ADU and guest house plans we can build on your lot in the Lake Norman area, then make them your own.' ),
		'outdoor-living'                => array( 'Outdoor Living in Lake Norman, NC | Next Horizon Homes', 'Covered porches, outdoor kitchens and lakeside living spaces built for Lake Norman weather and the way you entertain.' ),
		'projects'                      => array( 'Projects: Custom Homes & Renovations | Next Horizon Homes', 'See homes we have built and are building now across Lake Norman and Lake Hickory, with progress photos from the job site.' ),
		'custom-home-plans'             => array( 'Custom Home Plans | Next Horizon Homes', 'Browse home plans we can build on your lot in the Lake Norman area, then adjust the layout, finishes and features to fit your family.' ),
		'communities'                   => array( 'Lake Norman Neighborhoods We Build and Renovate In | Next Horizon Homes', 'Lake Norman neighborhoods where we build and renovate, with what to know about each one before you buy a lot, renovate or start a build.' ),
		'neighborhoods'                 => array( 'Lake Norman Neighborhoods: 12 We Build & Renovate In | Next Horizon Homes', 'Lake Norman neighborhoods where we build and renovate, with what to know about each one before you buy a lot, renovate or start a build.' ),
		'service-areas'                 => array( 'Lake Norman to Lake Hickory Service Areas | Next Horizon', 'We build custom homes and renovate from Lake Norman to Lake Hickory: Denver, Sherrills Ford, Mooresville, Cornelius, Hickory and more.' ),
		'about-us'                      => array( 'About Us | Veteran-Owned Builder | Next Horizon Homes', 'Meet Next Horizon Homes, a veteran-owned, locally owned builder in Denver, NC, and the values behind how we design and build.' ),
		'our-team'                      => array( 'Our Team | Next Horizon Homes', 'Meet the people who design, manage and build Next Horizon Homes projects across the Lake Norman and Lake Hickory area.' ),
		'preconstruction'               => array( 'Luxury Home Design & Preconstruction | Next Horizon Homes', 'Design & Discovery, our preconstruction phase for luxury custom homes and renovations near Lake Norman: architecture, interiors and a detailed budget first.' ),
		'process'                       => array( 'Our 7-Step Building Process | Next Horizon Homes', 'How we take your custom home or renovation from first conversation through design and discovery, construction and warranty.' ),
		'warranty'                      => array( 'Home Warranty & Service | Next Horizon Homes', 'How warranty service works after we finish your home or renovation, and how to reach our team when you need us.' ),
		'contact-us'                    => array( 'Contact Us | Next Horizon Homes', 'Tell us about your custom home, lot or renovation in the Lake Norman area, or call (704) 966-0510. We will set up a conversation.' ),
		'land-acquisition-development'  => array( 'Land Acquisition & Development | Next Horizon Homes', 'Have land in the Lake Norman area? Tell us about your property and we will look at what could be built there and your options.' ),
		'blog'                          => array( 'Journal: Custom Home & Renovation Advice | Next Horizon', 'Advice on building a custom home, building on your lot, costs, permits and renovations in the Lake Norman area.' ),
	);
	$towns = array(
		'lincolnton-nc' => 'Lincolnton', 'iron-station-nc' => 'Iron Station', 'davidsonnc' => 'Davidson', 'maiden-nc' => 'Maiden',
		'huntersville-nc' => 'Huntersville', 'cornelius-nc' => 'Cornelius', 'troutman-nc' => 'Troutman', 'statesville-nc' => 'Statesville',
		'newton-nc' => 'Newton', 'conover-nc' => 'Conover', 'hickory-nc' => 'Hickory',
	);
	foreach ( $towns as $slug => $town ) {
		$pages[ $slug ] = array(
			sprintf( 'Custom Home Builder in %s, NC | Next Horizon Homes', $town ),
			sprintf( 'Custom homes, build-on-your-lot homes and renovations in %s, NC, from a veteran-owned builder based in Denver, NC.', $town ),
		);
	}
	$pages['lake-hickory'] = array( 'Custom Home Builder on Lake Hickory, NC | Next Horizon Homes', 'Custom homes, build-on-your-lot homes and renovations on and around Lake Hickory, from a veteran-owned builder based in Denver, NC.' );
	return $pages;
}

add_action(
	'wp_loaded',
	static function () {
		if ( (int) get_option( 'nhh_seo_meta_rev' ) >= NHH_SEO_META_REV ) {
			return;
		}
		foreach ( nhh_seo_meta_pages() as $path => $meta ) {
			$page = get_page_by_path( $path );
			if ( ! $page ) {
				continue;
			}
			$set = array();
			if ( '' === trim( (string) get_post_meta( $page->ID, '_yoast_wpseo_title', true ) ) ) {
				update_post_meta( $page->ID, '_yoast_wpseo_title', $meta[0] );
				$set['title'] = $meta[0];
			}
			if ( '' === trim( (string) get_post_meta( $page->ID, '_yoast_wpseo_metadesc', true ) ) ) {
				update_post_meta( $page->ID, '_yoast_wpseo_metadesc', $meta[1] );
				$set['description'] = $meta[1];
			}
			nhh_seo_update_indexable( $page->ID, $set );
		}
		update_option( 'nhh_seo_meta_rev', NHH_SEO_META_REV, false );
	}
);

/**
 * Yoast reads titles and descriptions from its own table (indexables), filled when a page
 * is saved. Update that copy too, so the new values show without re-saving each page.
 *
 * @param int   $post_id Page ID.
 * @param array $set     Fields to set (title, description).
 */
function nhh_seo_update_indexable( int $post_id, array $set ): void {
	if ( ! $set || ! function_exists( 'YoastSEO' ) || ! class_exists( '\\Yoast\\WP\\SEO\\Repositories\\Indexable_Repository' ) ) {
		return;
	}
	try {
		$repo      = YoastSEO()->classes->get( \Yoast\WP\SEO\Repositories\Indexable_Repository::class );
		$indexable = $repo->find_by_id_and_type( $post_id, 'post', false );
		if ( $indexable ) {
			foreach ( $set as $field => $value ) {
				$indexable->{$field} = $value;
			}
			$indexable->save();
		}
	} catch ( \Throwable $e ) {
		// Yoast picks the values up from the page's meta on its next save.
		unset( $e );
	}
}

/**
 * Project pages: describe them with the start of their summary when no description is set.
 *
 * @param string $desc Description.
 */
function nhh_project_meta_description( $desc ) {
	if ( '' !== trim( (string) $desc ) || ! is_singular( 'nhh_project' ) ) {
		return $desc;
	}
	$text = wp_strip_all_tags( (string) get_post_field( 'post_content', get_queried_object_id() ) );
	$text = trim( preg_replace( '/\s+/', ' ', $text ) );
	if ( '' === $text ) {
		$text = (string) get_post_meta( get_queried_object_id(), 'nhh_summary', true );
	}
	if ( mb_strlen( $text ) > 155 ) {
		$text = rtrim( mb_substr( $text, 0, 152 ), " ,.;:" ) . '...';
	}
	return $text;
}
add_filter( 'wpseo_metadesc', 'nhh_project_meta_description' );
add_filter( 'wpseo_opengraph_desc', 'nhh_project_meta_description' );

/**
 * The default share image, for pages without one of their own.
 *
 * @param object $container Yoast's Open Graph image container.
 */
add_action(
	'wpseo_add_opengraph_additional_images',
	static function ( $container ) {
		if ( is_object( $container ) && method_exists( $container, 'has_images' ) && ! $container->has_images() ) {
			$container->add_image(
				array(
					'url'    => get_theme_file_uri( 'assets/images/social/default-share.jpg' ),
					'width'  => 1200,
					'height' => 630,
					'type'   => 'image/jpeg',
				)
			);
		}
	}
);
