<?php
/**
 * Plan importer: creates or updates home and ADU plans from source/plans/plans.json
 * and the images downloaded into source/assets/plans/<number>/.
 *
 *   wp nhh import-plans --file=plans.json --images=/path/to/assets/plans
 *
 * Re-running is safe: plans are matched by plan number, and images already in the
 * media library (matched by plan number and file name) are reused.
 *
 * @package NHH_Core
 */

defined( 'ABSPATH' ) || exit;

/**
 * Import plans.
 *
 * @param array  $plans     Decoded plans.json.
 * @param string $image_dir Folder holding <number>/photo-01.webp etc. May be ''.
 * @param bool   $publish   Publish (true) or leave as drafts.
 * @return array{created:int,updated:int,images:int,missing:string[]}
 */
function nhh_import_plans( array $plans, string $image_dir = '', bool $publish = true ): array {
	require_once ABSPATH . 'wp-admin/includes/media.php';
	require_once ABSPATH . 'wp-admin/includes/file.php';
	require_once ABSPATH . 'wp-admin/includes/image.php';

	nhh_seed_plan_terms();
	$report = array( 'created' => 0, 'updated' => 0, 'images' => 0, 'missing' => array() );

	foreach ( $plans as $order => $plan ) {
		$type = in_array( $plan['post_type'] ?? '', nhh_plan_types(), true ) ? $plan['post_type'] : 'property';

		$existing = get_posts(
			array(
				'post_type'   => $type,
				'post_status' => 'any',
				'meta_key'    => 'nhh_plan_number', // phpcs:ignore WordPress.DB.SlowDBQuery
				'meta_value'  => (string) $plan['number'], // phpcs:ignore WordPress.DB.SlowDBQuery
				'fields'      => 'ids',
				'numberposts' => 1,
			)
		);

		$content = '';
		if ( ! empty( $plan['description'] ) ) {
			$content = "<!-- wp:paragraph -->\n<p>" . esc_html( $plan['description'] ) . "</p>\n<!-- /wp:paragraph -->";
		}
		$postarr = array(
			'post_type'    => $type,
			'post_title'   => $plan['title'],
			'post_name'    => $plan['slug'],
			'post_excerpt' => $plan['summary'] ?? '',
			'post_content' => $content,
			'post_status'  => $publish ? 'publish' : 'draft',
			'menu_order'   => (int) $order,
		);
		if ( $existing ) {
			$postarr['ID'] = (int) $existing[0];
			$post_id       = wp_update_post( $postarr, true );
			++$report['updated'];
		} else {
			$post_id = wp_insert_post( $postarr, true );
			++$report['created'];
		}
		if ( is_wp_error( $post_id ) ) {
			$report['missing'][] = $plan['number'] . ': ' . $post_id->get_error_message();
			continue;
		}

		$meta = array(
			'nhh_plan_number' => (string) $plan['number'],
			'nhh_summary'     => $plan['summary'] ?? '',
			'nhh_sq_ft'       => (int) $plan['sq_ft'],
			'nhh_beds'        => (float) $plan['beds'],
			'nhh_baths'       => (float) $plan['baths'],
			'nhh_garage'      => (int) $plan['garage'],
			'nhh_stories'     => (float) $plan['stories'],
			'nhh_width'       => $plan['width'] ?? '',
			'nhh_depth'       => $plan['depth'] ?? '',
			'nhh_features'    => implode( "\n", $plan['features'] ?? array() ),
			'nhh_plan_video'  => $plan['video'] ?? '',
			'nhh_source_url'  => $plan['source_url'] ?? '',
			'nhh_designer'    => $plan['designer'] ?? '',
		);
		foreach ( $meta as $key => $value ) {
			update_post_meta( $post_id, $key, $value );
		}
		if ( 'property' === $type ) {
			wp_set_object_terms( $post_id, $plan['collections'] ?? array(), 'plan_collection' );
		}

		if ( '' === $image_dir ) {
			continue;
		}
		foreach ( array( 'gallery' => 'nhh_gallery', 'floor_plans' => 'nhh_floor_plans' ) as $list => $meta_key ) {
			$ids = array();
			foreach ( $plan[ $list ] ?? array() as $index => $image ) {
				$path = trailingslashit( $image_dir ) . $image['file'];
				if ( ! is_readable( $path ) ) {
					$report['missing'][] = $image['file'];
					continue;
				}
				$label = 'floor_plans' === $list
					/* translators: 1: plan name, 2: drawing number */
					? sprintf( __( '%1$s floor plan %2$d', 'nhh-core' ), $plan['title'], $index + 1 )
					/* translators: 1: plan name, 2: photo number */
					: sprintf( __( '%1$s, photo %2$d', 'nhh-core' ), $plan['title'], $index + 1 );
				$id = nhh_import_plan_image( $path, (int) $post_id, (string) $plan['number'], $label );
				if ( $id ) {
					$ids[] = $id;
					++$report['images'];
				}
			}
			update_post_meta( $post_id, $meta_key, $ids );
			if ( 'nhh_gallery' === $meta_key && $ids ) {
				set_post_thumbnail( $post_id, $ids[0] );
			}
		}
	}
	return $report;
}

/**
 * Add one image to the media library (or reuse it) and return its ID.
 */
function nhh_import_plan_image( string $path, int $post_id, string $number, string $label ): int {
	$key   = $number . '/' . basename( $path );
	$found = get_posts(
		array(
			'post_type'   => 'attachment',
			'post_status' => 'inherit',
			'meta_key'    => '_nhh_import_key', // phpcs:ignore WordPress.DB.SlowDBQuery
			'meta_value'  => $key, // phpcs:ignore WordPress.DB.SlowDBQuery
			'fields'      => 'ids',
			'numberposts' => 1,
		)
	);
	if ( $found ) {
		return (int) $found[0];
	}
	$tmp = wp_tempnam( basename( $path ) );
	copy( $path, $tmp );
	$id = media_handle_sideload(
		array(
			'name'     => 'plan-' . $number . '-' . basename( $path ),
			'tmp_name' => $tmp,
		),
		$post_id,
		$label
	);
	if ( is_wp_error( $id ) ) {
		wp_delete_file( $tmp );
		return 0;
	}
	update_post_meta( $id, '_nhh_import_key', $key );
	update_post_meta( $id, '_wp_attachment_image_alt', $label );
	wp_update_post( array( 'ID' => $id, 'post_excerpt' => '' ) );
	return (int) $id;
}

if ( defined( 'WP_CLI' ) && WP_CLI ) {
	WP_CLI::add_command(
		'nhh import-plans',
		/**
		 * Import plans from plans.json.
		 *
		 * ## OPTIONS
		 *
		 * --file=<file>
		 * : Path to plans.json.
		 *
		 * [--images=<dir>]
		 * : Folder with the downloaded plan images.
		 *
		 * [--draft]
		 * : Import as drafts.
		 */
		static function ( array $args, array $assoc ) {
			$plans = json_decode( (string) file_get_contents( $assoc['file'] ), true ); // phpcs:ignore WordPress.WP.AlternativeFunctions
			if ( ! is_array( $plans ) ) {
				WP_CLI::error( 'Could not read ' . $assoc['file'] );
			}
			$report = nhh_import_plans( $plans, $assoc['images'] ?? '', empty( $assoc['draft'] ) );
			WP_CLI::success( sprintf( '%d created, %d updated, %d images.', $report['created'], $report['updated'], $report['images'] ) );
			if ( $report['missing'] ) {
				WP_CLI::warning( 'Missing: ' . implode( ', ', array_slice( $report['missing'], 0, 30 ) ) );
			}
		}
	);
}
