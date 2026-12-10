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
		$query->set( 'nhh_rank', true );
	}
);

/**
 * Project order used by the archive and the project grids: the flagship projects
 * at the front in the order listed (two estates still being built sit right after the
 * professionally photographed custom homes), then finished work, then custom homes, additions, renovations
 * and outdoor work, with spec homes after custom homes. The ID at the end makes
 * the order stable, so paging never repeats or skips a project.
 */
function nhh_project_flagships(): array {
	return array( 'water-edge', 'whitewash-trail', 'lkn-state-park-estate-troutman', 'lake-pointe-estate-lake-hickory', 'waterford', 'nc-27', 'lakeview-shores', 'cider-mill' );
}

add_filter(
	'posts_clauses',
	static function ( array $clauses, WP_Query $query ): array {
		if ( ! $query->get( 'nhh_rank' ) ) {
			return $clauses;
		}
		global $wpdb;
		$p     = $wpdb->posts;
		$terms = "FROM {$wpdb->term_relationships} tr JOIN {$wpdb->term_taxonomy} tt ON tt.term_taxonomy_id = tr.term_taxonomy_id JOIN {$wpdb->terms} t ON t.term_id = tt.term_id WHERE tr.object_id = {$p}.ID";
		$flags = implode( ',', array_map( static fn( $slug ) => $wpdb->prepare( '%s', $slug ), nhh_project_flagships() ) );
		$order = array(
			"(FIELD({$p}.post_name, {$flags}) = 0) ASC",
			"FIELD({$p}.post_name, {$flags}) ASC",
			"(SELECT COUNT(*) {$terms} AND tt.taxonomy = 'project_status' AND t.slug = 'completed') DESC",
			"(SELECT MIN(CASE t.slug WHEN 'custom-home' THEN 0 WHEN 'addition' THEN 2 WHEN 'renovation' THEN 3 ELSE 4 END) {$terms} AND tt.taxonomy = 'project_type') + ({$p}.post_name LIKE '%spec-home%' OR {$p}.post_name LIKE 'barndominium%') ASC",
			"{$p}.menu_order ASC",
			"{$p}.post_date DESC",
			"{$p}.ID DESC",
		);
		$clauses['orderby'] = implode( ', ', $order );
		return $clauses;
	},
	10,
	2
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
