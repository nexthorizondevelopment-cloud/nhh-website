<?php
/**
 * Server-side project filters.
 *
 * /projects/?status=completed&kind=renovation&area=mooresville is a real,
 * shareable address that works without JavaScript. Each filter maps a short
 * query var to a project taxonomy.
 *
 * @package NHH_Core
 */

defined( 'ABSPATH' ) || exit;

/**
 * Filter query var => taxonomy, in display order.
 *
 * @return array<string,array{0:string,1:string}> var => [taxonomy, label]
 */
function nhh_project_filters(): array {
	return array(
		'status' => array( 'project_status', __( 'Status', 'nhh-core' ) ),
		'kind'   => array( 'project_type', __( 'Type', 'nhh-core' ) ),
		'area'   => array( 'project_location', __( 'Location', 'nhh-core' ) ),
	);
}

add_filter(
	'query_vars',
	static function ( array $vars ): array {
		return array_merge( $vars, array_keys( nhh_project_filters() ) );
	}
);

/**
 * Currently selected term slug for a filter var, or ''.
 */
function nhh_active_filter( string $var ): string {
	return sanitize_title( (string) get_query_var( $var, '' ) );
}

add_action(
	'pre_get_posts',
	static function ( WP_Query $query ) {
		if ( is_admin() || ! $query->is_main_query() || ! $query->is_post_type_archive( 'nhh_project' ) ) {
			return;
		}
		$tax_query = array();
		foreach ( nhh_project_filters() as $var => $filter ) {
			$slug = nhh_active_filter( $var );
			if ( '' !== $slug ) {
				$tax_query[] = array(
					'taxonomy' => $filter[0],
					'field'    => 'slug',
					'terms'    => $slug,
				);
			}
		}
		if ( $tax_query ) {
			$query->set( 'tax_query', $tax_query );
		}
		$query->set( 'posts_per_page', 12 );
		$query->set( 'orderby', array( 'menu_order' => 'ASC', 'date' => 'DESC' ) );
	}
);

// Filtered views are useful to people but are near-duplicates for search engines.
add_filter(
	'wp_robots',
	static function ( array $robots ): array {
		if ( is_post_type_archive( 'nhh_project' ) ) {
			foreach ( array_keys( nhh_project_filters() ) as $var ) {
				if ( '' !== nhh_active_filter( $var ) ) {
					$robots['noindex'] = true;
					$robots['follow']  = true;
					break;
				}
			}
		}
		return $robots;
	}
);
