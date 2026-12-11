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
 * @param int    $offset    Position of the first plan in the full list (menu order).
 * @return array{created:int,updated:int,images:int,missing:string[]}
 */
function nhh_import_plans( array $plans, string $image_dir = '', bool $publish = true, int $offset = 0 ): array {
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
			'menu_order'   => $offset + (int) $order,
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

		foreach ( array( 'gallery' => 'nhh_gallery', 'floor_plans' => 'nhh_floor_plans' ) as $list => $meta_key ) {
			$ids = array();
			foreach ( $plan[ $list ] ?? array() as $index => $image ) {
				$existing_id = nhh_import_existing_image( (string) $plan['number'], basename( $image['file'] ) );
				if ( $existing_id ) {
					$ids[] = $existing_id;
					continue;
				}
				$path = '' !== $image_dir ? trailingslashit( $image_dir ) . $image['file'] : '';
				if ( '' === $path || ! is_readable( $path ) ) {
					// No local copy: fetch it from the designer's site.
					$path = nhh_import_fetch_image( $image['url'] ?? '' );
					if ( '' === $path ) {
						$report['missing'][] = $image['file'];
						continue;
					}
					$fetched = true;
				}
				$label = 'floor_plans' === $list
					/* translators: 1: plan name, 2: drawing number */
					? sprintf( __( '%1$s floor plan %2$d', 'nhh-core' ), $plan['title'], $index + 1 )
					/* translators: 1: plan name, 2: photo number */
					: sprintf( __( '%1$s, photo %2$d', 'nhh-core' ), $plan['title'], $index + 1 );
				$id = nhh_import_plan_image( $path, (int) $post_id, (string) $plan['number'], $label, basename( $image['file'] ) );
				if ( ! empty( $fetched ) ) {
					wp_delete_file( $path );
					$fetched = false;
				}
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
	nhh_ensure_plan_hubs();
	return $report;
}

/**
 * Create the two plan hub pages if they do not exist yet (never overwrites edits).
 */
function nhh_ensure_plan_hubs(): void {
	nhh_ensure_page( 'custom-home-plans', __( 'Home Plans', 'nhh-core' ), 'nhh/plans-hub-home' );
	$adu = nhh_ensure_page( 'accessory-dwelling-units', __( 'Accessory Dwelling Units', 'nhh-core' ), 'nhh/adu-service' );
	nhh_ensure_page( 'plans', __( 'ADU Plans', 'nhh-core' ), 'nhh/plans-hub-adu', $adu );
}

/**
 * Create a full-width page holding one pattern, unless a page already exists at that path.
 * Returns the page ID.
 */
function nhh_ensure_page( string $slug, string $title, string $pattern, int $parent = 0 ): int {
	$path     = $parent ? get_page_uri( $parent ) . '/' . $slug : $slug;
	$existing = get_page_by_path( $path );
	if ( $existing ) {
		// A draft or trashed page at this address would hide the new one: publish it with the pattern.
		if ( 'publish' !== $existing->post_status ) {
			wp_update_post(
				array(
					'ID'            => $existing->ID,
					'post_status'   => 'publish',
					'post_name'     => $slug,
					'post_title'    => $title,
					'post_content'  => '<!-- wp:pattern {"slug":"' . $pattern . '"} /-->',
					'page_template' => 'page-full',
				)
			);
		}
		return (int) $existing->ID;
	}
	return (int) wp_insert_post(
		array(
			'post_type'     => 'page',
			'post_status'   => 'publish',
			'post_title'    => $title,
			'post_name'     => $slug,
			'post_parent'   => $parent,
			'post_content'  => '<!-- wp:pattern {"slug":"' . $pattern . '"} /-->',
			'page_template' => 'page-full',
		)
	);
}

/**
 * One-time move (0.4.0): /accessory-dwelling-units/ becomes the ADU service page and the
 * plan listing moves to /accessory-dwelling-units/plans/. Only touches the page if it
 * still holds the untouched plan listing, so manual edits are never overwritten.
 */
add_action(
	'wp_loaded',
	static function () {
		if ( get_option( 'nhh_adu_split_done' ) ) {
			return;
		}
		$page = get_page_by_path( 'accessory-dwelling-units' );
		if ( $page && false !== strpos( $page->post_content, 'nhh/plans-hub-adu' ) && strlen( trim( $page->post_content ) ) < 80 ) {
			wp_update_post(
				array(
					'ID'           => $page->ID,
					'post_title'   => __( 'Accessory Dwelling Units', 'nhh-core' ),
					'post_content' => '<!-- wp:pattern {"slug":"nhh/adu-service"} /-->',
				)
			);
			nhh_ensure_page( 'plans', __( 'ADU Plans', 'nhh-core' ), 'nhh/plans-hub-adu', (int) $page->ID );
			flush_rewrite_rules();
		}
		update_option( 'nhh_adu_split_done', 1, false );
	}
);

/**
 * One-time setup (0.4.1): the Outdoor Living service page and the "Outdoor living" project type.
 * Never overwrites an existing page.
 */
add_action(
	'wp_loaded',
	static function () {
		if ( get_option( 'nhh_outdoor_done' ) ) {
			return;
		}
		nhh_seed_terms();
		nhh_ensure_page( 'outdoor-living', __( 'Outdoor Living', 'nhh-core' ), 'nhh/outdoor-living' );
		update_option( 'nhh_outdoor_done', 1, false );
	}
);

/**
 * One-time setup (0.4.6): a Home page built from the home page pattern, shown as the
 * front page, and a site tagline. Only runs while the site still shows its latest posts
 * on the front page, so a front page chosen in Settings → Reading is never replaced.
 */
add_action(
	'wp_loaded',
	static function () {
		if ( get_option( 'nhh_home_done' ) ) {
			return;
		}
		if ( 'posts' === get_option( 'show_on_front' ) ) {
			$home = nhh_ensure_page( 'home', __( 'Home', 'nhh-core' ), 'nhh/page-home' );
			if ( $home ) {
				update_option( 'page_on_front', $home );
				update_option( 'show_on_front', 'page' );
			}
		}
		if ( in_array( get_option( 'blogdescription' ), array( '', 'Just another WordPress site', 'My WordPress Blog' ), true ) ) {
			update_option( 'blogdescription', 'Custom homes and renovations from Lake Norman to Lake Hickory, NC' );
		}
		update_option( 'nhh_home_done', 1, false );
	}
);

/**
 * One-time setup (0.4.9): the Contact page at its current address.
 */
add_action(
	'wp_loaded',
	static function () {
		if ( get_option( 'nhh_contact_done' ) ) {
			return;
		}
		nhh_ensure_page( 'contact-us', __( 'Contact Us', 'nhh-core' ), 'nhh/contact' );
		// WordPress starts with an unpublished Privacy Policy draft at this address: fill and publish it.
		$privacy = get_page_by_path( 'privacy-policy' );
		if ( $privacy && 'publish' !== $privacy->post_status ) {
			wp_update_post( array( 'ID' => $privacy->ID, 'post_status' => 'publish', 'post_title' => 'Privacy Policy', 'post_content' => '<!-- wp:pattern {"slug":"nhh/privacy-policy"} /-->', 'page_template' => 'page-full' ) );
		} elseif ( ! $privacy ) {
			$privacy = get_post( nhh_ensure_page( 'privacy-policy', __( 'Privacy Policy', 'nhh-core' ), 'nhh/privacy-policy' ) );
		}
		if ( $privacy ) {
			update_option( 'wp_page_for_privacy_policy', $privacy->ID );
		}
		update_option( 'nhh_contact_done', 1, false );
	}
);

/**
 * One-time setup (0.5.0): Custom Homes, Build on Your Lot and Renovations at their current addresses.
 */
add_action(
	'wp_loaded',
	static function () {
		if ( get_option( 'nhh_services_done' ) ) {
			return;
		}
		$custom = nhh_ensure_page( 'custom-homes', __( 'Custom Homes', 'nhh-core' ), 'nhh/custom-homes' );
		if ( $custom ) {
			nhh_ensure_page( 'build-on-your-lot', __( 'Build on Your Lot', 'nhh-core' ), 'nhh/build-on-your-lot', $custom );
		}
		nhh_ensure_page( 'renovations', __( 'Renovations', 'nhh-core' ), 'nhh/renovations' );
		update_option( 'nhh_services_done', 1, false );
	}
);

/**
 * One-time setup (0.5.2): Process, About Us, Our Team and Warranty at their current addresses.
 */
add_action(
	'wp_loaded',
	static function () {
		if ( get_option( 'nhh_about_done' ) ) {
			return;
		}
		nhh_ensure_page( 'process', __( 'Process', 'nhh-core' ), 'nhh/process' );
		nhh_ensure_page( 'about-us', __( 'About Us', 'nhh-core' ), 'nhh/about-us' );
		nhh_ensure_page( 'our-team', __( 'Our Team', 'nhh-core' ), 'nhh/our-team' );
		nhh_ensure_page( 'warranty', __( 'Warranty', 'nhh-core' ), 'nhh/warranty' );
		update_option( 'nhh_about_done', 1, false );
	}
);

/**
 * Add one image to the media library (or reuse it) and return its ID.
 */
function nhh_import_plan_image( string $path, int $post_id, string $number, string $label, string $name = '' ): int {
	$name  = '' !== $name ? $name : basename( $path );
	$key   = $number . '/' . $name;
	$found = nhh_import_existing_image( $number, $name );
	if ( $found ) {
		return $found;
	}
	$tmp = wp_tempnam( basename( $path ) );
	copy( $path, $tmp );
	$id = media_handle_sideload(
		array(
			'name'     => 'plan-' . $number . '-' . $name,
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

/**
 * Attachment already imported for this plan and file name, or 0.
 */
function nhh_import_existing_image( string $number, string $name ): int {
	$found = get_posts(
		array(
			'post_type'   => 'attachment',
			'post_status' => 'inherit',
			'meta_key'    => '_nhh_import_key', // phpcs:ignore WordPress.DB.SlowDBQuery
			'meta_value'  => $number . '/' . $name, // phpcs:ignore WordPress.DB.SlowDBQuery
			'fields'      => 'ids',
			'numberposts' => 1,
		)
	);
	return $found ? (int) $found[0] : 0;
}

/**
 * Download one image from the designer's site to a temp file. Returns its path or ''.
 */
function nhh_import_fetch_image( string $url ): string {
	if ( '' === $url || ! str_starts_with( $url, 'https://www.thehousedesigners.com/images/plans/' ) ) {
		return '';
	}
	$referer = static function ( array $args, string $request_url ) {
		if ( str_starts_with( $request_url, 'https://www.thehousedesigners.com/' ) ) {
			$args['headers']['Referer'] = 'https://www.thehousedesigners.com/';
		}
		return $args;
	};
	add_filter( 'http_request_args', $referer, 10, 2 );
	$tmp = download_url( $url, 60 );
	remove_filter( 'http_request_args', $referer, 10 );
	return is_wp_error( $tmp ) ? '' : (string) $tmp;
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

/**
 * One-time setup (0.5.4): the ten town (service area) pages at their current addresses.
 */
add_action(
	'wp_loaded',
	static function () {
		if ( get_option( 'nhh_towns_done' ) ) {
			return;
		}
		$towns = array(
			'denver-nc'         => 'Denver, NC',
			'lincolnton-nc'     => 'Lincolnton, NC',
			'sherrills-ford-nc' => 'Sherrills Ford, NC',
			'iron-station-nc'   => 'Iron Station, NC',
			'cornelius-nc'      => 'Cornelius, NC',
			'huntersville-nc'   => 'Huntersville, NC',
			'davidsonnc'        => 'Davidson, NC',
			'mooresville-nc'    => 'Mooresville, NC',
			'maiden-nc'         => 'Maiden, NC',
			'lake-hickory'      => 'Lake Hickory, NC',
		);
		foreach ( $towns as $slug => $title ) {
			nhh_ensure_pattern_page( $slug, $title, 'nhh/town-' . $slug );
		}
		update_option( 'nhh_towns_done', 1, false );
	}
);

/**
 * One-time setup (0.6.12): town pages for Troutman, Statesville, Hickory, Newton and Conover.
 */
add_action(
	'wp_loaded',
	static function () {
		if ( get_option( 'nhh_towns3_done' ) ) {
			return;
		}
		foreach ( array( 'troutman-nc' => 'Troutman, NC', 'statesville-nc' => 'Statesville, NC', 'hickory-nc' => 'Hickory, NC', 'newton-nc' => 'Newton, NC', 'conover-nc' => 'Conover, NC' ) as $slug => $title ) {
			nhh_ensure_pattern_page( $slug, $title, 'nhh/town-' . $slug );
		}
		update_option( 'nhh_towns3_done', 1, false );
	}
);

/**
 * Make sure a page exists at $slug showing $pattern. A page left over from the old site
 * (Elementor content) gets the new layout; one already built from a pattern is left alone.
 */
function nhh_ensure_pattern_page( string $slug, string $title, string $pattern, int $parent = 0 ): int {
	$id   = nhh_ensure_page( $slug, $title, $pattern, $parent );
	$post = $id ? get_post( $id ) : null;
	if ( $post && false === strpos( $post->post_content, 'wp:pattern' ) && false === strpos( $post->post_content, 'wp:nhh/' ) ) {
		wp_update_post(
			array(
				'ID'            => $id,
				'post_content'  => '<!-- wp:pattern {"slug":"' . $pattern . '"} /-->',
				'page_template' => 'page-full',
			)
		);
	}
	return $id;
}

/**
 * One-time setup (0.5.6): the nine neighborhood pages at their current addresses,
 * a Communities hub at /communities/ and the Service Areas hub at /service-areas/.
 */
add_action(
	'wp_loaded',
	static function () {
		if ( get_option( 'nhh_communities_done' ) ) {
			return;
		}
		$communities = array(
			'sailview'                  => 'Sailview',
			'sailview-south'            => 'Sailview South',
			'sailview-east-harbor-oaks' => 'Sailview East / Harbor Oaks',
			'the-peninsula'             => 'The Peninsula',
			'the-point'                 => 'The Point',
			'verdict-ridge'             => 'Verdict Ridge',
			'westport'                  => 'Westport',
			'pebble-bay'                => 'Pebble Bay',
			'the-farms'                 => 'The Farms',
		);
		foreach ( $communities as $slug => $title ) {
			nhh_ensure_pattern_page( $slug, $title, 'nhh/community-' . $slug );
		}
		nhh_ensure_pattern_page( 'neighborhoods', __( 'Neighborhoods', 'nhh-core' ), 'nhh/communities' );
		nhh_ensure_pattern_page( 'service-areas', __( 'Service Areas', 'nhh-core' ), 'nhh/service-areas' );
		update_option( 'nhh_communities_done', 1, false );
	}
);

/**
 * One-time update (0.5.9): the site tagline names the whole service area.
 */
add_action(
	'wp_loaded',
	static function () {
		if ( get_option( 'nhh_tagline_lh_done' ) ) {
			return;
		}
		update_option( 'blogdescription', 'Custom homes and renovations from Lake Norman to Lake Hickory, NC' );
		update_option( 'nhh_tagline_lh_done', 1, false );
	}
);

/**
 * One-time setup (0.6.13): search titles and descriptions for the three hyperlocal town pages.
 */
add_action(
	'wp_loaded',
	static function () {
		if ( get_option( 'nhh_local_towns_seo_1' ) ) {
			return;
		}
		$pages = array(
			'denver-nc'         => array( 'Custom Home Builder in Denver, NC | Next Horizon Homes', 'Building or renovating in Denver, NC? Permits, water and sewer, Lake Norman buffer and dock rules, schools and parks, from a builder based in Denver.', 'custom home builder Denver NC' ),
			'sherrills-ford-nc' => array( 'Custom Home Builder in Sherrills Ford, NC | Next Horizon Homes', 'Building on Lake Norman in Sherrills Ford, NC? Catawba County permits, septic and sewer, lake buffers, Duke Energy dock permits, schools and parks.', 'custom home builder Sherrills Ford NC' ),
			'mooresville-nc'    => array( 'Mooresville, NC Custom Homes & Renovations | Next Horizon Homes', 'In the town or in Iredell County? What Mooresville, NC buyers should know about permits, water and sewer, school districts and Lake Norman docks.', 'home builder Mooresville NC' ),
		);
		foreach ( $pages as $slug => $meta ) {
			$page = get_page_by_path( $slug );
			if ( ! $page ) {
				continue;
			}
			update_post_meta( $page->ID, '_yoast_wpseo_title', $meta[0] );
			update_post_meta( $page->ID, '_yoast_wpseo_metadesc', $meta[1] );
			update_post_meta( $page->ID, '_yoast_wpseo_focuskw', $meta[2] );
		}
		update_option( 'nhh_local_towns_seo_1', 1, false );
	}
);

/**
 * One-time setup (0.6.32): search titles and descriptions for the three pilot location pages
 * (Denver, Cornelius, Lake Hickory), approved by Matt on 2026-12-09.
 */
add_action(
	'wp_loaded',
	static function () {
		if ( get_option( 'nhh_pilot_towns_seo_1' ) ) {
			return;
		}
		$pages = array(
			'denver-nc'    => array( 'Custom Homes & Renovations in Denver, NC | Next Horizon Homes', 'Building or renovating in Denver, NC? Lake lot, HOA neighborhood or acreage: what to check first, from a Denver-based general contractor since 2003.', 'custom home builder Denver NC' ),
			'cornelius-nc' => array( 'Renovations, Additions & Custom Homes in Cornelius, NC | Next Horizon Homes', 'Renovate, add on or rebuild in Cornelius? The lake setback, the Town\'s infill rules and what to check before you design, from a general contractor since 2003.', 'home renovation Cornelius NC' ),
			'lake-hickory' => array( 'Building & Renovating on Lake Hickory, NC | Next Horizon Homes', 'Lake Hickory touches four counties. Who governs your lot and shoreline, what to check before you buy or build, and how we plan lake homes and renovations.', 'Lake Hickory home builder' ),
		);
		foreach ( $pages as $slug => $meta ) {
			$page = get_page_by_path( $slug );
			if ( ! $page ) {
				continue;
			}
			update_post_meta( $page->ID, '_yoast_wpseo_title', $meta[0] );
			update_post_meta( $page->ID, '_yoast_wpseo_metadesc', $meta[1] );
			update_post_meta( $page->ID, '_yoast_wpseo_focuskw', $meta[2] );
			if ( function_exists( 'nhh_seo_update_indexable' ) ) {
				nhh_seo_update_indexable( $page->ID, array( 'title' => $meta[0], 'description' => $meta[1] ) );
			}
		}
		update_option( 'nhh_pilot_towns_seo_1', 1, false );
	}
);

/**
 * One-time setup (0.6.35): search titles and descriptions for batch 1 of the location pages
 * (Sherrills Ford, Mooresville, Iron Station, Lincolnton), approved by Matt on 2026-12-09.
 */
add_action(
	'wp_loaded',
	static function () {
		if ( get_option( 'nhh_batch1_towns_seo_1' ) ) {
			return;
		}
		$pages = array(
			'sherrills-ford-nc' => array( 'Lake Homes, Additions & Renovations in Sherrills Ford, NC | Next Horizon Homes', 'Adding on or building on a Sherrills Ford lake lot? Septic, Catawba County buffers and what to check first, from the builder behind Water Edge and Whitewash Trail.', 'Sherrills Ford home builder' ),
			'mooresville-nc'    => array( 'Renovations & Custom Homes in Mooresville, NC | Next Horizon Homes', 'Town of Mooresville or Iredell County? Who permits your project, water and sewer, school lines and what to check before you renovate or build in Mooresville.', 'home renovation Mooresville NC' ),
			'iron-station-nc'   => array( 'Custom Homes on Acreage in Iron Station, NC | Next Horizon Homes', 'Building a custom home on land in Iron Station, NC? Septic, wells, driveways and Lincoln County permits: what to check before you buy or design.', 'custom home builder Iron Station NC' ),
			'lincolnton-nc'     => array( 'Renovations & Custom Homes in Lincolnton, NC | Next Horizon Homes', 'Renovating an older Lincolnton home or building outside the city? City zoning, the historic district, Lincoln County permits and what to check first.', 'home renovation Lincolnton NC' ),
		);
		foreach ( $pages as $slug => $meta ) {
			$page = get_page_by_path( $slug );
			if ( ! $page ) {
				continue;
			}
			update_post_meta( $page->ID, '_yoast_wpseo_title', $meta[0] );
			update_post_meta( $page->ID, '_yoast_wpseo_metadesc', $meta[1] );
			update_post_meta( $page->ID, '_yoast_wpseo_focuskw', $meta[2] );
			if ( function_exists( 'nhh_seo_update_indexable' ) ) {
				nhh_seo_update_indexable( $page->ID, array( 'title' => $meta[0], 'description' => $meta[1] ) );
			}
		}
		update_option( 'nhh_batch1_towns_seo_1', 1, false );
	}
);

/**
 * One-time setup (0.6.36): search titles and descriptions for batch 2 of the location pages
 * (Huntersville, Davidson, Troutman, Statesville), approved by Matt on 2026-12-09.
 */
add_action(
	'wp_loaded',
	static function () {
		if ( get_option( 'nhh_batch2_towns_seo_1' ) ) {
			return;
		}
		$pages = array(
			'huntersville-nc' => array( 'Custom Homes & Renovations in Huntersville, NC | Next Horizon Homes', 'Building or adding on in Huntersville? Town zoning, the Lake Norman and Mountain Island Lake watershed overlays, county permits and what to check first.', 'custom home builder Huntersville NC' ),
			'davidsonnc'      => array( 'Renovations & Custom Homes in Davidson, NC | Next Horizon Homes', 'Renovating or adding on to a Davidson home? The local historic district, design review, watershed rules and what to check before you design.', 'home renovation Davidson NC' ),
			'troutman-nc'     => array( 'Custom Homes in Troutman, NC, Near Lake Norman State Park | Next Horizon Homes', 'Building a custom home in Troutman? Town zoning clearance, Iredell County permits, well and septic, and what to check before you buy, from the builder of LKN State Park Estate.', 'custom home builder Troutman NC' ),
			'statesville-nc'  => array( 'Renovations & Custom Homes in Statesville, NC | Next Horizon Homes', 'Renovating an older Statesville home or building nearby? Local historic districts, city zoning clearance, Iredell County permits and what to check first.', 'home renovation Statesville NC' ),
		);
		foreach ( $pages as $slug => $meta ) {
			$page = get_page_by_path( $slug );
			if ( ! $page ) {
				continue;
			}
			update_post_meta( $page->ID, '_yoast_wpseo_title', $meta[0] );
			update_post_meta( $page->ID, '_yoast_wpseo_metadesc', $meta[1] );
			update_post_meta( $page->ID, '_yoast_wpseo_focuskw', $meta[2] );
			if ( function_exists( 'nhh_seo_update_indexable' ) ) {
				nhh_seo_update_indexable( $page->ID, array( 'title' => $meta[0], 'description' => $meta[1] ) );
			}
		}
		update_option( 'nhh_batch2_towns_seo_1', 1, false );
	}
);

// Batch 3 location pages: Yoast title and description, once.
add_action(
	'wp_loaded',
	static function () {
		if ( get_option( 'nhh_batch3_towns_seo_1' ) ) {
			return;
		}
		$pages = array(
			'hickory-nc' => array( 'Custom Homes & Renovations in Hickory, NC | Next Horizon Homes', 'Building or renovating in Hickory? Local historic districts, the city\'s zoning and grading permit, Catawba County building permits and what to check first.', 'custom home builder Hickory NC' ),
			'newton-nc'  => array( 'Renovations & Custom Homes in Newton, NC | Next Horizon Homes', 'Renovating or building in Newton, the Catawba County seat? City zoning, county building permits, septic checks for added bedrooms and what to plan for.', 'home renovation Newton NC' ),
			'conover-nc' => array( 'Custom Homes & Renovations in Conover, NC | Next Horizon Homes', 'Building or renovating in Conover? City zoning permits, Catawba County building permits, infill lots near downtown and newer neighborhoods.', 'custom home builder Conover NC' ),
			'maiden-nc'  => array( 'Custom Homes & Renovations in Maiden, NC | Next Horizon Homes', 'Building or renovating in Maiden? Town zoning, Catawba County building permits, the Catawba-Lincoln county line and what to check first.', 'custom home builder Maiden NC' ),
		);
		foreach ( $pages as $slug => $meta ) {
			$page = get_page_by_path( $slug );
			if ( ! $page ) {
				continue;
			}
			update_post_meta( $page->ID, '_yoast_wpseo_title', $meta[0] );
			update_post_meta( $page->ID, '_yoast_wpseo_metadesc', $meta[1] );
			update_post_meta( $page->ID, '_yoast_wpseo_focuskw', $meta[2] );
			if ( function_exists( 'nhh_seo_update_indexable' ) ) {
				nhh_seo_update_indexable( $page->ID, array( 'title' => $meta[0], 'description' => $meta[1] ) );
			}
		}
		update_option( 'nhh_batch3_towns_seo_1', 1, false );
	}
);

// The Communities hub is now called Neighborhoods (menu, footer, breadcrumbs). The /communities/ address stays.
add_action(
	'wp_loaded',
	static function () {
		if ( get_option( 'nhh_neighborhoods_rename_1' ) ) {
			return;
		}
		$page = get_page_by_path( 'communities' );
		if ( $page && 'Communities' === $page->post_title ) {
			wp_update_post( array( 'ID' => $page->ID, 'post_title' => 'Neighborhoods' ) );
		}
		update_option( 'nhh_neighborhoods_rename_1', 1, false );
	}
);

// The Neighborhoods hub moves from /communities/ to /neighborhoods/ (0.6.47, Matt Dec 10, 2026).
// The old address redirects (301) through nhh_old_redirects() in journal-seo.php.
add_action(
	'wp_loaded',
	static function () {
		if ( get_option( 'nhh_neighborhoods_slug_1' ) ) {
			return;
		}
		$page = get_page_by_path( 'communities' );
		if ( $page && ! get_page_by_path( 'neighborhoods' ) ) {
			wp_update_post( array( 'ID' => $page->ID, 'post_name' => 'neighborhoods' ) );
		}
		update_option( 'nhh_neighborhoods_slug_1', 1, false );
	}
);

// Neighborhoods hub SEO title with the number of neighborhoods (0.6.48, Dec 10, 2026).
add_action(
	'wp_loaded',
	static function () {
		if ( get_option( 'nhh_neighborhoods_title_2' ) ) {
			return;
		}
		$page = get_page_by_path( 'neighborhoods' );
		if ( $page ) {
			$t = 'Lake Norman Neighborhoods: 12 We Build & Renovate In | Next Horizon Homes';
			update_post_meta( $page->ID, '_yoast_wpseo_title', $t ); // Copied to Rank Math by rank-math.php.
			update_post_meta( $page->ID, 'rank_math_title', $t );
		}
		update_option( 'nhh_neighborhoods_title_2', 1, false );
	}
);

// Rank Math focus keywords and descriptions (0.6.49, Dec 10, 2026). Keywords now match how each page
// is written (e.g. "Conover NC", "Sailview"); descriptions name the place and stay within 160 characters.
// See docs/rank-math.md for the before/after list.
add_action(
	'wp_loaded',
	static function () {
		if ( get_option( 'nhh_rm_meta_3' ) ) {
			return;
		}
		$set = array(
		'' => array( 'Lake Norman', '' ),
		'about-us' => array( 'Next Horizon Homes', '' ),
		'accessory-dwelling-units' => array( 'ADU', '' ),
		'accessory-dwelling-units/plans' => array( 'ADU plans', 'Browse ADU plans and guest house plans we can build on your lot in the Lake Norman area, then make them your own.' ),
		'birkdale' => array( 'Birkdale', '' ),
		'build-on-your-lot-homes' => array( '', 'Build on your lot homes throughout the Lake Norman area: how to choose the right home plan for your property, and how we build it.' ),
		'build-on-your-own-land' => array( 'build on your own land', 'Want to build on your own land near Lake Norman, NC? We check if it\'s buildable (access, septic, perc, zoning, shoreline rules), then design and build.' ),
		'built-custom-homes' => array( '', 'Built custom homes across the Lake Norman area from Next Horizon Homes, with quality craftsmanship, clear communication and no surprises.' ),
		'conover-nc' => array( 'Conover NC', 'Building or renovating in Conover, NC? City zoning permits, Catawba County building permits, infill lots near downtown and newer neighborhoods.' ),
		'cornelius-nc' => array( 'Cornelius NC', 'Renovate, add on or rebuild in Cornelius, NC? The lake setback, the Town\'s infill rules and what to check first, from a general contractor since 2003.' ),
		'custom-home-plans' => array( 'home plans', '' ),
		'custom-homes' => array( 'custom homes', '' ),
		'custom-homes/build-on-your-lot' => array( 'build on your lot', 'Own land, or about to? We evaluate the site, design the home and build on your lot across Lake Norman and Lake Hickory. Start with a site visit.' ),
		'davidsonnc' => array( 'Davidson NC', 'Renovating or adding on to a home in Davidson, NC? The local historic district, design review, watershed rules and what to check before you design.' ),
		'denver-nc' => array( 'Denver NC', '' ),
		'ground-up-construction' => array( 'ground up construction', '' ),
		'hickory-nc' => array( 'Hickory NC', 'Building or renovating in Hickory, NC? Local historic districts, the city\'s zoning and grading permit, Catawba County building permits and what to check.' ),
		'huntersville-nc' => array( 'Huntersville NC', 'Building or adding on in Huntersville, NC? Town zoning, the Lake Norman and Mountain Island Lake watershed overlays, county permits and what to check.' ),
		'iron-station-nc' => array( 'Iron Station NC', '' ),
		'lake-hickory' => array( 'Lake Hickory', '' ),
		'lakeview-shores' => array( 'Lakeview Shores', 'Renovating, adding on or rebuilding in Lakeview Shores? Septic, shoreline buffer and docks, Iredell County or Mooresville permits, and our work here.' ),
		'land-acquisition-development' => array( 'land acquisition', 'Land acquisition and development in the Lake Norman area: tell us about your property and we will look at what could be built and your options.' ),
		'lincolnton-nc' => array( 'Lincolnton NC', 'Renovating an older home in Lincolnton, NC, or building outside the city? City zoning, the historic district, Lincoln County permits and what to check.' ),
		'luxury-custom-homes' => array( 'luxury custom homes', 'Luxury custom homes from Lake Norman to Lake Hickory. Talk with us before you buy land or hire an architect, and work through the lot, plans and budget.' ),
		'luxury-home-renovations' => array( 'luxury home renovations', 'Luxury home renovations from Lake Norman to Lake Hickory: whole-home updates, major additions and new layouts, with plans and budget set before work starts.' ),
		'maiden-nc' => array( 'Maiden NC', 'Building or renovating in Maiden, NC? Town zoning, Catawba County building permits, the Catawba-Lincoln county line and what to check first.' ),
		'mooresville-nc' => array( 'Mooresville NC', 'Town of Mooresville or Iredell County? Who permits your project, water and sewer, school lines and what to check before you build in Mooresville, NC.' ),
		'neighborhoods' => array( 'Lake Norman neighborhoods', '' ),
		'newton-nc' => array( 'Newton NC', 'Renovating or building in Newton, NC, the Catawba County seat? City zoning, county building permits, septic checks for added bedrooms and more.' ),
		'our-team' => array( 'team', 'Meet the team who design, manage and build Next Horizon Homes projects across the Lake Norman and Lake Hickory area.' ),
		'outdoor-living' => array( 'outdoor living', 'Outdoor living spaces in Lake Norman, NC: covered porches, outdoor kitchens and lakeside living built for the weather and the way you entertain.' ),
		'pebble-bay' => array( 'Pebble Bay', '' ),
		'process' => array( 'process', 'Our process takes your custom home or renovation from first conversation through design and discovery, construction and warranty.' ),
		'renovations' => array( 'renovations', '' ),
		'sailview' => array( 'Sailview', '' ),
		'sailview-east-harbor-oaks' => array( 'Harbor Oaks', '' ),
		'service-areas' => array( 'Lake Norman to Lake Hickory', '' ),
		'sherrills-ford-nc' => array( 'Sherrills Ford NC', 'Building on a Sherrills Ford, NC lake lot? Septic, Catawba County buffers and what to check first, from the builder behind Water Edge and Whitewash Trail.' ),
		'statesville-nc' => array( 'Statesville NC', 'Renovating an older home in Statesville, NC, or building nearby? Local historic districts, city zoning clearance, Iredell County permits and what to check.' ),
		'the-farms' => array( 'The Farms', '' ),
		'the-harbour-at-the-pointe' => array( 'The Harbour at the Pointe', '' ),
		'the-peninsula' => array( 'The Peninsula', '' ),
		'the-point' => array( 'The Point', '' ),
		'top-custom-home-builders' => array( '', 'Comparing top custom home builders near Lake Norman? Here\'s what actually separates them, and the questions worth asking before you sign.' ),
		'trilogy-lake-norman' => array( 'Trilogy Lake Norman', '' ),
		'troutman-nc' => array( 'Troutman NC', 'Building a custom home in Troutman, NC? Town zoning clearance, Iredell County permits, well and septic, from the builder of LKN State Park Estate.' ),
		'verdict-ridge' => array( 'Verdict Ridge', '' ),
		'warranty' => array( 'warranty', '' ),
		'westport' => array( 'Westport', '' ),
		);
		foreach ( $set as $path => $v ) {
			$page = '' === $path ? get_post( (int) get_option( 'page_on_front' ) ) : get_page_by_path( $path );
			if ( ! $page ) {
				continue;
			}
			if ( '' !== $v[0] ) {
				update_post_meta( $page->ID, 'rank_math_focus_keyword', $v[0] );
				update_post_meta( $page->ID, '_yoast_wpseo_focuskw', $v[0] );
			}
			if ( '' !== $v[1] ) {
				update_post_meta( $page->ID, 'rank_math_description', $v[1] );
				update_post_meta( $page->ID, '_yoast_wpseo_metadesc', $v[1] );
			}
		}
		update_option( 'nhh_rm_meta_3', 1, false );
	}
);

// Journal: shorter Rank Math descriptions (45 posts that ran past 160 characters) and focus keywords for
// 16 posts that had none (0.6.49, Dec 10, 2026). Only Rank Math's fields change: the article summaries on
// the site read Yoast's description field and stay as they are.
add_action(
	'wp_loaded',
	static function () {
		if ( get_option( 'nhh_rm_posts_1' ) ) {
			return;
		}
		$desc = array(
			18336 => 'Factors that affect custom built home cost near Lake Norman: lot conditions, sitework, design and finishes, from 22+ years of local builds.',
			16623 => 'Build on your lot homes in Lake Norman: a home designed around your property and the way you live, not a preset list of plans and finishes.',
			16477 => 'What top custom home builders in Lake Norman have in common, and how to find the right one when you\'re building in North Carolina.',
			15011 => 'Timeless bathroom design that still works 10 years from now: planning for real use, future needs and materials that age well.',
			15007 => 'The early phases of a custom home decide how smooth the build feels and how well the home works. What to get right before construction.',
			15003 => 'What sets an experienced custom builder in Lake Norman apart: local site, permit and lake knowledge, not just craftsmanship.',
			14971 => 'Winter house maintenance tips for Lake Norman homeowners: what to prioritize, what to avoid, and how to protect your home in the cold months.',
			14151 => 'Bathroom remodel waterproofing done right: why it matters most in the room you use most, and how to avoid leaks, mold and costly repairs.',
			13821 => 'What material your flooring should be: hardwood, tile and vinyl compared on cost, durability and upkeep, in a practical guide for homeowners.',
			13687 => 'Full home renovation: what to expect, how to plan the work and budget, and why updating an aging home can be worth it.',
			12722 => 'Land grading is the first step to a safer custom home or major renovation in the Lake Norman area. Why it matters and what it involves.',
			12717 => 'Realtor partnership with a custom home developer and land specialist: what to do when no listing fits your clients\' needs.',
			12665 => 'Floor plan customization can save thousands on your new home. How we help families build their vision without blowing the budget.',
			12518 => 'Riprap for waterfront property: why it\'s one of the best long-term shoreline protection options around Lake Norman and North Carolina.',
			12330 => 'Retaining walls for waterfront homes protect against erosion, keep the ground stable and improve how your outdoor space looks.',
			12238 => 'Planning your custom home with Next Horizon Homes: every step from choosing the right lot to designing a home that fits your lifestyle.',
			12170 => 'Cabinet door design suggestions for kitchen and bathroom remodels: styles, materials and finishes, so the choice isn\'t overwhelming.',
			12057 => 'Land evaluation before building a new home: the step that can make or break your project, before you design floor plans or pick finishes.',
			12046 => 'Best countertop material for your kitchen or bathroom remodel: how the options compare on daily use, upkeep, looks and resale value.',
			12040 => 'Building a new home in the Lake Norman area: water views, outdoor activities and a welcoming community, and what to know before you build.',
			11977 => 'Land development in Iron Station, NC: site analysis, permitting and site preparation for your custom home site, from Next Horizon Homes.',
			11968 => 'Custom home design in Iron Station, NC: our design process takes your home from first concept to completed plans with Next Horizon Homes.',
			11964 => 'Waterproofing your bathroom remodel: 10 materials that prevent water damage, mold and costly repairs, from contractors who\'ve seen it all.',
			11958 => 'Home rebuild in Iron Station, NC: from demolition to a new custom home, with Next Horizon Homes\' no-surprises approach to rebuilding.',
			11951 => 'Luxury custom homes in Iron Station, NC from Next Horizon Homes, with a 7-step process from first concept to completion.',
			11942 => 'A bathroom plumbing upgrade is one of the most important parts of a bathroom remodel. What to plan before you pick tile and fixtures.',
			11934 => 'Lakefront home building tips: the planning, design and contractor choices that matter when you build your home on the water.',
			11932 => 'Outdoor living spaces in Iron Station, NC: custom patios, decks and outdoor kitchens designed and built by Next Horizon Homes.',
			11927 => 'Full home renovation: what you need to know to plan it, update every room and add value to your home.',
			11923 => 'Building a custom ADU in Iron Station, NC? What to know about designing and building an accessory dwelling unit with Next Horizon Homes.',
			11919 => 'Converting to an open floor plan: how joining the kitchen, dining and living areas works, and what to plan before you remodel.',
			11913 => 'A portico remodel can transform your front entrance. How to plan one that fits your home and complements your landscaping.',
			11914 => 'Custom toy barns in Iron Station, NC: functional storage buildings designed and built by Next Horizon Homes to match your home.',
			11903 => '10 questions to ask a contractor before a home remodel, so you hire a skilled professional for your home improvement project.',
			11901 => 'Remodel your Iron Station, NC home with Next Horizon Homes, from kitchen updates to full-home renovations.',
			11849 => 'Small remodels, big impact: updates that transform your home without the price tag or timeline of a full gut renovation.',
			11824 => 'Choosing the right flooring material for your home: how flooring affects the look, feel and function of every room in a remodel.',
			11571 => 'Land development in Denver, NC: guidance on preparing your site for a custom home, from Next Horizon Homes.',
			11558 => 'Custom home design in Denver, NC: our design process takes your home from first concept to completed plans with Next Horizon Homes.',
			11508 => 'Home rebuild in Denver, NC: rebuild your home with Next Horizon Homes and our 7-step process.',
			11501 => 'Luxury custom homes in Denver, NC, from lakefront homes to modern designs, built by Next Horizon Homes with our 7-step process.',
			11487 => 'Outdoor living spaces in Denver, NC: pergolas, patios and outdoor kitchens designed and built by Next Horizon Homes.',
			11480 => 'Custom ADU builder in Denver, NC: accessory dwelling units designed and built by Next Horizon Homes for your property.',
			11473 => 'Custom toy barns in Denver, NC: storage buildings designed and built by Next Horizon Homes to match your home.',
			11465 => 'Remodel your Denver, NC home with Next Horizon Homes, from kitchen updates to full-home renovations.',
		);
		$kw   = array(
			18313 => 'layered lighting',
			18312 => 'home design trends',
			18310 => 'custom home office',
			18311 => 'luxury kitchens',
			18308 => 'kitchen and bath remodels',
			18307 => 'smart home features',
			14574 => 'renovation ROI',
			14159 => 'cozy',
			13910 => 'major home renovation',
			18306 => 'lifestyle',
			13825 => 'custom home building tips',
			18305 => 'architectural styles',
			18314 => 'natural light',
			18315 => 'location',
			11951 => 'luxury custom homes Iron Station NC',
			11824 => 'flooring material',
		);
		foreach ( $desc as $id => $v ) {
			if ( 'post' === get_post_type( $id ) ) {
				update_post_meta( $id, 'rank_math_description', $v );
			}
		}
		foreach ( $kw as $id => $v ) {
			if ( 'post' === get_post_type( $id ) && '' === (string) get_post_meta( $id, 'rank_math_focus_keyword', true ) ) {
				update_post_meta( $id, 'rank_math_focus_keyword', $v );
			}
		}
		update_option( 'nhh_rm_posts_1', 1, false );
	}
);

// Rank Math follow-up (0.6.50, Dec 10, 2026): keywords on 16 older Denver and Iron Station posts now
// match their titles and descriptions word for word; 5 of those descriptions reworded to match; invisible
// characters removed from every focus keyword; a description for the privacy policy.
add_action(
	'wp_loaded',
	static function () {
		if ( get_option( 'nhh_rm_posts_2' ) ) {
			return;
		}
		$set = array(
			'land-development-iron-station-nc' => array( 'land development in Iron Station NC', '' ),
			'custom-home-design-iron-station-nc' => array( 'custom home design in Iron Station NC', '' ),
			'home-rebuild-iron-station-nc' => array( 'home rebuilds in Iron Station NC', 'Home rebuilds in Iron Station, NC: from demolition to a new custom home, with Next Horizon Homes\' no-surprises approach to rebuilding.' ),
			'luxury-custom-homes-iron-station-nc' => array( 'luxury custom homes in Iron Station NC', '' ),
			'outdoor-living-spaces-iron-station-nc' => array( 'outdoor living space in Iron Station NC', 'Outdoor living space in Iron Station, NC: custom patios, decks and outdoor kitchens designed and built by Next Horizon Homes.' ),
			'custom-adu-iron-station-nc' => array( 'custom ADU in Iron Station NC', '' ),
			'toy-barns-iron-station-nc' => array( 'custom toy barn in Iron Station NC', 'A custom toy barn in Iron Station, NC: functional storage designed and built by Next Horizon Homes to match your home.' ),
			'remodeling-iron-station-nc' => array( 'Iron Station home', 'Remodeling your Iron Station home? Next Horizon Homes handles everything from kitchen updates to full-home renovations in Iron Station, NC.' ),
			'land-development-denver-nc' => array( 'land development in Denver NC', '' ),
			'custom-home-design-denver-nc' => array( 'custom home design in Denver NC', '' ),
			'home-rebuild-denver-nc' => array( 'home rebuild in Denver NC', '' ),
			'luxury-custom-homes-denver-nc' => array( 'luxury custom homes in Denver NC', '' ),
			'outdoor-living-spaces-denver-nc' => array( 'outdoor living space in Denver NC', 'Outdoor living space in Denver, NC: pergolas, patios and outdoor kitchens designed and built by Next Horizon Homes.' ),
			'custom-adu-builder-denver-nc' => array( 'custom ADU builder in Denver NC', '' ),
			'toy-barns-denver-nc' => array( 'custom toy barn in Denver NC', 'A custom toy barn in Denver, NC: storage buildings designed and built by Next Horizon Homes to match your home.' ),
			'remodel-denver-nc-home-renovation-experts' => array( 'Denver NC home', '' ),
		);
		foreach ( $set as $slug => $v ) {
			$post = get_page_by_path( $slug, OBJECT, 'post' );
			if ( ! $post ) {
				continue;
			}
			update_post_meta( $post->ID, 'rank_math_focus_keyword', $v[0] );
			if ( '' !== $v[1] ) {
				update_post_meta( $post->ID, 'rank_math_description', $v[1] );
			}
		}
		global $wpdb;
		// phpcs:ignore WordPress.DB.DirectDatabaseQuery
		$rows = $wpdb->get_results( "SELECT post_id, meta_value FROM {$wpdb->postmeta} WHERE meta_key = 'rank_math_focus_keyword' AND meta_value <> ''" );
		foreach ( (array) $rows as $r ) {
			$clean = trim( preg_replace( '/[\x{200B}-\x{200D}\x{FEFF}\x{00A0}]/u', '', (string) $r->meta_value ) );
			if ( $clean !== $r->meta_value ) {
				update_post_meta( (int) $r->post_id, 'rank_math_focus_keyword', $clean );
			}
		}
		$privacy = (int) get_option( 'wp_page_for_privacy_policy' );
		if ( $privacy && '' === (string) get_post_meta( $privacy, 'rank_math_description', true ) ) {
			update_post_meta( $privacy, 'rank_math_description', 'How Next Horizon Homes collects, uses and protects the information you share through this website and our forms.' );
		}
		update_option( 'nhh_rm_posts_2', 1, false );
	}
);

// Neighborhood pages batch 1 (0.6.39): Yoast titles and descriptions once, and Sailview South
// merged into Sailview (the page goes to draft, so its old address 301s to /sailview/).
add_action(
	'wp_loaded',
	static function () {
		if ( get_option( 'nhh_hoods_batch1_1' ) ) {
			return;
		}
		$pages = array(
			'the-peninsula' => array( 'Renovating in The Peninsula, Cornelius | Next Horizon Homes', 'Renovating, adding on or rebuilding in The Peninsula on Lake Norman? Architectural review, Cornelius\'s 50-foot lake setback and what to check first.', 'renovation The Peninsula Cornelius' ),
			'westport'      => array( 'Renovating & Building in Westport, Denver NC | Next Horizon Homes', 'Renovating an older Westport lake home or building new? Lincoln County lake setbacks, septic or sewer, HOA or no HOA, and what to check first.', 'Westport Denver NC renovation' ),
			'the-point'     => array( 'Renovations & Additions in The Point, Mooresville | Next Horizon Homes', 'Renovating or adding on in The Point on Lake Norman? Architectural and landscape review, septic and well, Iredell County or Mooresville permits.', 'The Point Mooresville renovation' ),
			'sailview'      => array( 'Renovating & Building in Sailview, Denver NC | Next Horizon Homes', 'Updating a Sailview home on Lake Norman? HOA approval, Lincoln County permits and lake setbacks, deeded slips and what to check first.', 'Sailview Denver NC renovation' ),
		);
		foreach ( $pages as $slug => $meta ) {
			$page = get_page_by_path( $slug );
			if ( ! $page ) {
				continue;
			}
			update_post_meta( $page->ID, '_yoast_wpseo_title', $meta[0] );
			update_post_meta( $page->ID, '_yoast_wpseo_metadesc', $meta[1] );
			update_post_meta( $page->ID, '_yoast_wpseo_focuskw', $meta[2] );
			if ( function_exists( 'nhh_seo_update_indexable' ) ) {
				nhh_seo_update_indexable( $page->ID, array( 'title' => $meta[0], 'description' => $meta[1] ) );
			}
		}
		$south = get_page_by_path( 'sailview-south' );
		if ( $south && 'publish' === $south->post_status ) {
			wp_update_post( array( 'ID' => $south->ID, 'post_status' => 'draft' ) );
		}
		update_option( 'nhh_hoods_batch1_1', 1, false );
	}
);

// Neighborhood pages batch 2 (0.6.40): Yoast titles once, and the Sailview East / Harbor Oaks page
// retitled Harbor Oaks (its /sailview-east-harbor-oaks/ address stays).
add_action(
	'wp_loaded',
	static function () {
		if ( get_option( 'nhh_hoods_batch2_1' ) ) {
			return;
		}
		$pages = array(
			'the-farms'                 => array( 'Renovations & Outdoor Living in The Farms, Mooresville | Next Horizon Homes', 'Updating a home in The Farms on the Brawley School Road peninsula? HOA review, Iredell County or Mooresville permits, septic checks and our Cider Mill project.', 'The Farms Mooresville renovation' ),
			'verdict-ridge'             => array( 'Renovating in Verdict Ridge, Denver NC | Next Horizon Homes', 'Updating a Verdict Ridge home? Owners association review, Lincoln County permits, basements and outdoor living on golf-course lots, and what to check first.', 'Verdict Ridge Denver NC renovation' ),
			'pebble-bay'                => array( 'Custom Homes & Renovations in Pebble Bay | Next Horizon Homes', 'Building or renovating in Pebble Bay on Lake Norman? A Denver address with Catawba County permits, septic and community well, HOA review and lake rules.', 'Pebble Bay Lake Norman custom home' ),
			'sailview-east-harbor-oaks' => array( 'Custom Homes & Renovations in Harbor Oaks, Denver NC | Next Horizon Homes', 'Building or renovating in Harbor Oaks on Lake Norman? Large gated homesites, HOA review, Lincoln County permits and lake setbacks.', 'Harbor Oaks Denver NC custom home' ),
		);
		foreach ( $pages as $slug => $meta ) {
			$page = get_page_by_path( $slug );
			if ( ! $page ) {
				continue;
			}
			update_post_meta( $page->ID, '_yoast_wpseo_title', $meta[0] );
			update_post_meta( $page->ID, '_yoast_wpseo_metadesc', $meta[1] );
			update_post_meta( $page->ID, '_yoast_wpseo_focuskw', $meta[2] );
			if ( function_exists( 'nhh_seo_update_indexable' ) ) {
				nhh_seo_update_indexable( $page->ID, array( 'title' => $meta[0], 'description' => $meta[1] ) );
			}
			if ( 'sailview-east-harbor-oaks' === $slug && 'Harbor Oaks' !== $page->post_title ) {
				wp_update_post( array( 'ID' => $page->ID, 'post_title' => 'Harbor Oaks' ) );
			}
		}
		update_option( 'nhh_hoods_batch2_1', 1, false );
	}
);

// Neighborhood pages batch 3 (0.6.41): four new pages created once as DRAFTS for Matt to review and
// publish. They join the Neighborhoods hub and map in a later release, after they are published.
add_action(
	'wp_loaded',
	static function () {
		if ( get_option( 'nhh_hoods_batch3_1' ) ) {
			return;
		}
		$pages = array(
			'trilogy-lake-norman'       => array( 'Trilogy Lake Norman', 'Sunrooms, Porches & Updates in Trilogy Lake Norman | Next Horizon Homes', 'Adding a sunroom, screened porch or updates to a Trilogy Lake Norman home? Architectural review, small lots, Lincoln County permits and what to check first.', 'Trilogy Lake Norman sunroom' ),
			'lakeview-shores'           => array( 'Lakeview Shores', 'Renovate or Rebuild in Lakeview Shores, Mooresville | Next Horizon Homes', 'Renovating, adding on or rebuilding on the water in Lakeview Shores? Septic, shoreline buffer and docks, Iredell County or Mooresville permits, and our work here.', 'Lakeview Shores Mooresville renovation' ),
			'the-harbour-at-the-pointe' => array( 'The Harbour at the Pointe', 'Renovating in The Harbour at the Pointe, Mooresville | Next Horizon Homes', 'Updating a 1990s home in The Harbour at the Pointe? HOA review, septic, deeded slips, Iredell County or Mooresville permits and what to check first.', 'Harbour at the Pointe renovation' ),
			'birkdale'                  => array( 'Birkdale', 'Renovating in Birkdale, Huntersville | Next Horizon Homes', 'Updating a Birkdale home in Huntersville? HOA review, Town of Huntersville zoning, Mecklenburg County permits and outdoor living on golf-course lots.', 'Birkdale Huntersville renovation' ),
		);
		foreach ( $pages as $slug => $meta ) {
			$page = get_page_by_path( $slug );
			$id   = $page ? (int) $page->ID : (int) wp_insert_post(
				array(
					'post_type'     => 'page',
					'post_status'   => 'draft',
					'post_title'    => $meta[0],
					'post_name'     => $slug,
					'post_content'  => '<!-- wp:pattern {"slug":"nhh/community-' . $slug . '"} /-->',
					'page_template' => 'page-full',
				)
			);
			if ( ! $id ) {
				continue;
			}
			update_post_meta( $id, '_yoast_wpseo_title', $meta[1] );
			update_post_meta( $id, '_yoast_wpseo_metadesc', $meta[2] );
			update_post_meta( $id, '_yoast_wpseo_focuskw', $meta[3] );
		}
		update_option( 'nhh_hoods_batch3_1', 1, false );
	}
);

// Neighborhoods hub search title (0.6.42): the stored Yoast title still said "Communities".
add_action(
	'wp_loaded',
	static function () {
		if ( get_option( 'nhh_hub_seo_1' ) ) {
			return;
		}
		$page = get_page_by_path( 'communities' );
		if ( $page ) {
			$title = 'Lake Norman Neighborhoods We Build and Renovate In | Next Horizon Homes';
			$desc  = 'Lake Norman neighborhoods where we build and renovate, with what to know about each one before you buy a lot, renovate or start a build.';
			update_post_meta( $page->ID, '_yoast_wpseo_title', $title );
			update_post_meta( $page->ID, '_yoast_wpseo_metadesc', $desc );
			if ( function_exists( 'nhh_seo_update_indexable' ) ) {
				nhh_seo_update_indexable( $page->ID, array( 'title' => $title, 'description' => $desc ) );
			}
		}
		update_option( 'nhh_hub_seo_1', 1, false );
	}
);


/**
 * One-time update (0.6.56): Kathryn Arthur's title is Designer (Matt, December 11, 2026).
 * Four Journal posts still called her VP of Operations.
 */
add_action(
	'wp_loaded',
	static function () {
		if ( get_option( 'nhh_kathryn_designer_1' ) ) {
			return;
		}
		$swap = array(
			'VP of Operations Kathryn Arthur keeps projects organized and on schedule' => 'Designer Kathryn Arthur helps homeowners with design decisions',
			'with VP of Operations Kathryn Arthur keeping the project organized and on schedule' => 'with designer Kathryn Arthur helping with design decisions',
			'Kathryn Arthur — VP of Operations, keeping projects organized and on schedule' => 'Kathryn Arthur — Designer, helping homeowners with design decisions',
			'Kathryn Arthur, VP of Operations, keeping projects organized and on schedule' => 'Kathryn Arthur, Designer, helping homeowners with design decisions',
			'VP of Operations Kathryn Arthur ensures projects stay organized and on schedule' => 'Designer Kathryn Arthur helps homeowners with design decisions',
		);
		$posts = get_posts(
			array(
				'post_type'      => 'post',
				'post_status'    => 'any',
				's'              => 'Kathryn Arthur',
				'posts_per_page' => -1,
			)
		);
		foreach ( $posts as $p ) {
			$new = strtr( $p->post_content, $swap );
			if ( $new !== $p->post_content ) {
				// Straight to the database, so the post's HTML is not filtered again on a visitor's request.
				$GLOBALS['wpdb']->update( $GLOBALS['wpdb']->posts, array( 'post_content' => $new ), array( 'ID' => $p->ID ) );
				clean_post_cache( $p->ID );
			}
		}
		update_option( 'nhh_kathryn_designer_1', 1, false );
	},
	40
);

/**
 * Former team members named in Journal posts (Matt, December 11, 2026): Jim MacDonald,
 * Chelsea Mills and Justin Bosley are removed with the sentence or list item that names them; Kharla Dayrit
 * becomes "our architect" (NHH has an architect on staff).
 *
 * @param string $html Post content.
 */
function nhh_strip_former_staff( string $html ): string {
	// List items and whole sentences that name Jim or Chelsea.
	$html = preg_replace( '/\s*<li>[^<]*(?:Jim MacDonald|Chelsea Mills|Justin Bosley)[^<]*<\/li>/u', '', $html );
	$html = preg_replace( '/\s*[^.<>\n]*(?:Jim MacDonald|Chelsea Mills|Justin Bosley)[^.<>\n]*\./u', '', $html );
	$html = preg_replace( '/<p>\s*<\/p>/u', '', $html );
	// Kharla Dayrit: keep the sentence, drop the name.
	$html = str_replace( 'How Architect Kharla Dayrit Approaches', 'How Our Architect Approaches', $html );
	$html = str_replace( 'Architect Kharla Dayrit on every design', 'An in-house architect on every design', $html );
	$html = preg_replace( '/<li>Kharla Dayrit(?: —|,) Architect, /u', '<li>Our architect, ', $html );
	$html = preg_replace( '/\b(?:[Oo]ur )?[Aa]rchitect Kharla Dayrit\'s/u', 'our architect\'s', $html );
	$html = preg_replace( '/\b(?:[Oo]ur )?[Aa]rchitect Kharla Dayrit\b/u', 'our architect', $html );
	$html = preg_replace( '/\bKharla(?: Dayrit)?\b/u', 'our architect', $html );
	// Capitalize "our architect" where it starts a sentence, a heading, a list item or a line.
	return preg_replace_callback(
		'/(^|[.!?:]\s+|>\s*|\n\s*)our architect/u',
		static fn( $m ) => $m[1] . 'Our architect',
		$html
	);
}

/**
 * One-time update (0.6.58): remove former team members from Journal posts.
 */
add_action(
	'wp_loaded',
	static function () {
		if ( get_option( 'nhh_former_staff_1' ) ) {
			return;
		}
		global $wpdb;
		$ids = $wpdb->get_col( "SELECT ID FROM {$wpdb->posts} WHERE post_type IN ( 'post', 'page' ) AND ( post_content LIKE '%Kharla%' OR post_content LIKE '%Jim MacDonald%' OR post_content LIKE '%Chelsea Mills%' )" );
		foreach ( $ids as $id ) {
			$old = (string) get_post_field( 'post_content', (int) $id, 'raw' );
			$new = nhh_strip_former_staff( $old );
			if ( $new !== $old ) {
				$wpdb->update( $wpdb->posts, array( 'post_content' => $new ), array( 'ID' => (int) $id ) );
				clean_post_cache( (int) $id );
			}
		}
		update_option( 'nhh_former_staff_1', 1, false );
	},
	41
);

/**
 * One-time update (0.6.59): Matt served as a medic, not a "flight paramedic" (Matt, December 11, 2026).
 */
add_action(
	'wp_loaded',
	static function () {
		if ( get_option( 'nhh_medic_1' ) ) {
			return;
		}
		global $wpdb;
		$ids = $wpdb->get_col( "SELECT ID FROM {$wpdb->posts} WHERE post_type IN ( 'post', 'page' ) AND ( post_content LIKE '%flight paramedic%' OR post_excerpt LIKE '%flight paramedic%' )" );
		foreach ( $ids as $id ) {
			$p = get_post( (int) $id );
			$wpdb->update(
				$wpdb->posts,
				array(
					'post_content' => str_replace( 'flight paramedic', 'medic', $p->post_content ),
					'post_excerpt' => str_replace( 'flight paramedic', 'medic', $p->post_excerpt ),
				),
				array( 'ID' => (int) $id )
			);
			clean_post_cache( (int) $id );
		}
		$wpdb->query( "UPDATE {$wpdb->postmeta} SET meta_value = REPLACE( meta_value, 'flight paramedic', 'medic' ) WHERE meta_key IN ( 'rank_math_description', '_yoast_wpseo_metadesc' ) AND meta_value LIKE '%flight paramedic%'" );
		update_option( 'nhh_medic_1', 1, false );
	},
	42
);

/**
 * One-time update (0.6.60): run the former-staff cleanup again now that it covers Justin Bosley.
 */
add_action(
	'wp_loaded',
	static function () {
		if ( get_option( 'nhh_former_staff_2' ) ) {
			return;
		}
		global $wpdb;
		$ids = $wpdb->get_col( "SELECT ID FROM {$wpdb->posts} WHERE post_type IN ( 'post', 'page' ) AND post_content LIKE '%Justin Bosley%'" );
		foreach ( $ids as $id ) {
			$old = (string) get_post_field( 'post_content', (int) $id, 'raw' );
			$new = nhh_strip_former_staff( $old );
			if ( $new !== $old ) {
				$wpdb->update( $wpdb->posts, array( 'post_content' => $new ), array( 'ID' => (int) $id ) );
				clean_post_cache( (int) $id );
			}
		}
		update_option( 'nhh_former_staff_2', 1, false );
	},
	43
);
