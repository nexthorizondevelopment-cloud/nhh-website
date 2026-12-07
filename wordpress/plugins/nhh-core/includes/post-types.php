<?php
/**
 * Content types and taxonomies.
 *
 * Projects are new. Home plans (`property`) and ADU plans (`adu-pages`) keep the
 * post type keys and URL bases of the current site so every /property/... and
 * /adu-pages/... address carries over unchanged.
 *
 * @package NHH_Core
 */

defined( 'ABSPATH' ) || exit;

add_action( 'init', 'nhh_register_content_types' );

/**
 * Register post types and taxonomies.
 */
function nhh_register_content_types(): void {
	register_post_type(
		'nhh_project',
		array(
			'labels'        => array(
				'name'          => __( 'Projects', 'nhh-core' ),
				'singular_name' => __( 'Project', 'nhh-core' ),
				'add_new_item'  => __( 'Add New Project', 'nhh-core' ),
				'edit_item'     => __( 'Edit Project', 'nhh-core' ),
				'all_items'     => __( 'All Projects', 'nhh-core' ),
			),
			'public'        => true,
			'has_archive'   => 'projects',
			'rewrite'       => array( 'slug' => 'projects', 'with_front' => false ),
			'menu_icon'     => 'dashicons-building',
			'menu_position' => 5,
			'show_in_rest'  => true,
			'supports'      => array( 'title', 'editor', 'excerpt', 'thumbnail', 'custom-fields', 'revisions' ),
		)
	);

	$plan_supports = array( 'title', 'editor', 'excerpt', 'thumbnail', 'custom-fields', 'revisions' );

	register_post_type(
		'property',
		array(
			'labels'       => array(
				'name'          => __( 'Home Plans', 'nhh-core' ),
				'singular_name' => __( 'Home Plan', 'nhh-core' ),
				'add_new_item'  => __( 'Add New Home Plan', 'nhh-core' ),
				'edit_item'     => __( 'Edit Home Plan', 'nhh-core' ),
			),
			'public'       => true,
			'has_archive'  => false, // The plans hub is the page /custom-home-plans/.
			'rewrite'      => array( 'slug' => 'property', 'with_front' => false ),
			'menu_icon'    => 'dashicons-admin-home',
			'show_in_rest' => true,
			'supports'     => $plan_supports,
		)
	);

	register_post_type(
		'adu-pages',
		array(
			'labels'       => array(
				'name'          => __( 'ADU Plans', 'nhh-core' ),
				'singular_name' => __( 'ADU Plan', 'nhh-core' ),
				'add_new_item'  => __( 'Add New ADU Plan', 'nhh-core' ),
				'edit_item'     => __( 'Edit ADU Plan', 'nhh-core' ),
			),
			'public'       => true,
			'has_archive'  => false, // The ADU plan listing is the page /accessory-dwelling-units/plans/.
			'rewrite'      => array( 'slug' => 'adu-pages', 'with_front' => false ),
			'menu_icon'    => 'dashicons-admin-multisite',
			'show_in_rest' => true,
			'supports'     => $plan_supports,
		)
	);

	// Project taxonomies: each drives a filter row on /projects/.
	$project_taxonomies = array(
		'project_status'   => array( __( 'Statuses', 'nhh-core' ), __( 'Status', 'nhh-core' ), 'status' ),
		'project_type'     => array( __( 'Project Types', 'nhh-core' ), __( 'Project Type', 'nhh-core' ), 'type' ),
		'project_location' => array( __( 'Locations', 'nhh-core' ), __( 'Location', 'nhh-core' ), 'location' ),
		'project_style'    => array( __( 'Styles', 'nhh-core' ), __( 'Style', 'nhh-core' ), 'style' ),
	);
	foreach ( $project_taxonomies as $taxonomy => $labels ) {
		register_taxonomy(
			$taxonomy,
			'nhh_project',
			array(
				'labels'            => array(
					'name'          => $labels[0],
					'singular_name' => $labels[1],
				),
				'hierarchical'      => true, // Checkbox UI keeps editors to the agreed terms.
				'public'            => false,
				'show_ui'           => true,
				'show_admin_column' => true,
				'show_in_rest'      => true,
				'rewrite'           => false,
				'query_var'         => false, // Filters use our own short query vars (see filters.php).
			)
		);
	}

	// Plan taxonomies, carried over from the current site (same keys).
	$plan_taxonomies = array(
		'bedrooms'  => __( 'Bedrooms', 'nhh-core' ),
		'bathrooms' => __( 'Bathrooms', 'nhh-core' ),
		'garages'   => __( 'Garages', 'nhh-core' ),
		'sizes'     => __( 'Sizes', 'nhh-core' ),
		'stories'   => __( 'Stories', 'nhh-core' ),
	);
	foreach ( $plan_taxonomies as $taxonomy => $label ) {
		register_taxonomy(
			$taxonomy,
			array( 'property', 'adu-pages' ),
			array(
				'label'             => $label,
				'hierarchical'      => true,
				'public'            => false,
				'show_ui'           => true,
				'show_admin_column' => true,
				'show_in_rest'      => true,
				'rewrite'           => false,
				'query_var'         => false,
			)
		);
	}
}

/**
 * Create the fixed status and type terms (labels and order are part of the design).
 */
function nhh_seed_terms(): void {
	$terms = array(
		'project_status' => array( 'completed' => 'Completed', 'under-construction' => 'Under construction', 'proposed' => 'Proposed' ),
		'project_type'   => array( 'custom-home' => 'Custom home', 'renovation' => 'Renovation', 'outdoor-living' => 'Outdoor living' ),
	);
	foreach ( $terms as $taxonomy => $list ) {
		foreach ( $list as $slug => $name ) {
			if ( ! term_exists( $slug, $taxonomy ) ) {
				wp_insert_term( $name, $taxonomy, array( 'slug' => $slug ) );
			}
		}
	}
}
