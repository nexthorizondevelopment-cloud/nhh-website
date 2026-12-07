<?php
/**
 * Structured data for search engines: the business on the home page.
 *
 * Business details come from the brand's canonical contact block and can be
 * changed with the nhh_business_details filter. Yoast adds the WebSite and
 * page graph; this adds the local business it does not.
 *
 * @package NHH_Core
 */

defined( 'ABSPATH' ) || exit;

/**
 * Canonical business details.
 *
 * @return array<string,mixed>
 */
function nhh_business_details(): array {
	return apply_filters(
		'nhh_business_details',
		array(
			'name'      => 'Next Horizon Homes',
			'telephone' => '+1-704-966-0510',
			'email'     => 'mail@nexthorizonhomes.com',
			'street'    => '7680 Townsend Dr.',
			'city'      => 'Denver',
			'region'    => 'NC',
			'postcode'  => '28037',
			'areas'     => array( 'Denver', 'Lincolnton', 'Sherrills Ford', 'Iron Station', 'Cornelius', 'Huntersville', 'Davidson', 'Mooresville', 'Maiden', 'Lake Hickory' ),
		)
	);
}

add_action(
	'wp_head',
	static function () {
		if ( ! is_front_page() ) {
			return;
		}
		$b    = nhh_business_details();
		$data = array(
			'@context'   => 'https://schema.org',
			'@type'      => 'HomeAndConstructionBusiness',
			'@id'        => home_url( '/#business' ),
			'name'       => $b['name'],
			'url'        => home_url( '/' ),
			'telephone'  => $b['telephone'],
			'email'      => $b['email'],
			'address'    => array(
				'@type'           => 'PostalAddress',
				'streetAddress'   => $b['street'],
				'addressLocality' => $b['city'],
				'addressRegion'   => $b['region'],
				'postalCode'      => $b['postcode'],
				'addressCountry'  => 'US',
			),
			'areaServed' => array_map(
				static fn( $area ) => array( '@type' => 'Place', 'name' => $area . ', NC' ),
				$b['areas']
			),
		);
		$logo = get_theme_mod( 'custom_logo' );
		if ( $logo ) {
			$data['logo'] = wp_get_attachment_image_url( (int) $logo, 'full' );
		}
		echo '<script type="application/ld+json">' . wp_json_encode( $data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . "</script>\n";
	}
);

/**
 * Service schema on service pages: names the service, links it to the business and lists
 * every area served, so the page can match searches from each town.
 */
add_action(
	'wp_head',
	static function () {
		$services = apply_filters(
			'nhh_service_pages',
			array(
				'outdoor-living'           => 'Outdoor living areas',
				'accessory-dwelling-units' => 'Accessory dwelling units',
			)
		);
		if ( ! is_page() ) {
			return;
		}
		$slug = get_post_field( 'post_name', get_queried_object_id() );
		if ( ! isset( $services[ $slug ] ) || wp_get_post_parent_id( get_queried_object_id() ) ) {
			return;
		}
		$b    = nhh_business_details();
		$data = array(
			'@context'   => 'https://schema.org',
			'@type'      => 'Service',
			'name'       => $services[ $slug ],
			'url'        => get_permalink( get_queried_object_id() ),
			'provider'   => array(
				'@type' => 'HomeAndConstructionBusiness',
				'@id'   => home_url( '/#business' ),
				'name'  => $b['name'],
			),
			'areaServed' => array_map(
				static fn( $area ) => array( '@type' => 'Place', 'name' => $area . ', NC' ),
				$b['areas']
			),
		);
		echo '<script type="application/ld+json">' . wp_json_encode( $data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . "</script>\n";
	}
);
