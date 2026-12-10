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
