<?php
/**
 * Project fields.
 *
 * Editors fill these in through the ACF Pro field group in acf-json/ (versioned
 * with the code). Templates read plain post meta, so pages still render if ACF
 * is ever switched off.
 *
 * @package NHH_Core
 */

defined( 'ABSPATH' ) || exit;

/**
 * Project meta keys and their types.
 *
 * @return array<string,string>
 */
function nhh_project_meta_keys(): array {
	return array(
		'nhh_summary'     => 'string',  // One-line summary shown under the title.
		'nhh_sq_ft'       => 'integer',
		'nhh_beds'        => 'number',
		'nhh_baths'       => 'number',
		'nhh_garage'      => 'integer',
		'nhh_stories'     => 'number',
		'nhh_year'        => 'integer', // Year completed.
		'nhh_video'       => 'string',  // Bunny Stream embed URL.
		'nhh_rendering'   => 'boolean', // Shows a "Rendering" label.
		'nhh_staged'      => 'boolean', // Shows a "Virtually staged" note.
		'nhh_featured'    => 'boolean', // Home page showcase.
	);
}

add_action(
	'init',
	static function () {
		foreach ( nhh_project_meta_keys() as $key => $type ) {
			register_post_meta(
				'nhh_project',
				$key,
				array(
					'type'          => $type,
					'single'        => true,
					'show_in_rest'  => true,
					'auth_callback' => static fn() => current_user_can( 'edit_posts' ),
				)
			);
		}
		// Gallery and floor plans: ordered lists of attachment IDs (ACF gallery fields).
		foreach ( array( 'nhh_gallery', 'nhh_floor_plans' ) as $key ) {
			register_post_meta(
				'nhh_project',
				$key,
				array(
					'type'          => 'array',
					'single'        => true,
					'show_in_rest'  => array( 'schema' => array( 'type' => 'array', 'items' => array( 'type' => 'integer' ) ) ),
					'auth_callback' => static fn() => current_user_can( 'edit_posts' ),
				)
			);
		}
	}
);

// Keep ACF field groups in the plugin, under version control.
add_filter(
	'acf/settings/save_json',
	static fn() => NHH_CORE_DIR . 'acf-json'
);
add_filter(
	'acf/settings/load_json',
	static function ( array $paths ): array {
		$paths[] = NHH_CORE_DIR . 'acf-json';
		return $paths;
	}
);
