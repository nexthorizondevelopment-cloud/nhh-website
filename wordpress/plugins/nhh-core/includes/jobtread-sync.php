<?php
/**
 * JobTread sync (0.6.16): jobs marked for the website in JobTread become project pages,
 * and their daily-log photos tagged "Website" fill the page's build-updates gallery.
 *
 * JobTread side (per job): custom fields "Website" (Off / Under Construction / Completed),
 * "Website Name for Public", "Website Type", "Website Town", "Website Summary";
 * photos tagged "Website" (plus one tagged "Website Cover" for the header and thumbnail).
 * A job with no photo tagged "Website" shows its newest photos automatically, up to
 * NHH_JT_AUTO_PHOTOS (0.6.26); a photo tagged "Hide from website" never appears.
 * Nothing else from JobTread is published (no client names, addresses or notes).
 *
 * Uses the grant key saved in Settings → JobTread (shared with website inquiries)
 * and a "Sync now" button. The sync runs hourly through WP-Cron.
 *
 * @package NHH_Core
 */

defined( 'ABSPATH' ) || exit;

const NHH_JT_API          = 'https://api.jobtread.com/pave';
const NHH_JT_DEFAULT_ORG  = '22P95s88xVD9';
const NHH_JT_EVENT        = 'nhh_jobtread_sync_event';
const NHH_JT_MAX_NEW      = 15;   // New photos downloaded per run; the rest follow two minutes later.
const NHH_JT_AUTO_PHOTOS  = 30;   // Jobs with no photo tagged "Website" show their newest photos, up to this many.
const NHH_JT_HIDE_TAG     = 'Hide from website';
const NHH_JT_MIN_SIDE     = 1200; // Photos smaller than this on their long side are skipped.
const NHH_JT_PHOTO_SIZE   = 2048; // Size requested from JobTread's image service (it serves the nearest size at or above this).

/**
 * Website Type → project_type term (slug, name).
 */
function nhh_jt_type_map(): array {
	return array(
		'Custom Home'    => array( 'custom-home', 'Custom home' ),
		'Renovation'     => array( 'renovation', 'Renovation' ),
		'Outdoor Living' => array( 'outdoor-living', 'Outdoor living' ),
		'Addition'       => array( 'addition', 'Addition' ),
		'ADU'            => array( 'adu', 'ADU' ),
	);
}

/**
 * Settings, with defaults.
 */
function nhh_jt_settings(): array {
	$s        = wp_parse_args( (array) get_option( 'nhh_jobtread_sync', array() ), array( 'last' => 0, 'log' => array() ) );
	$s['key'] = (string) get_option( 'nhh_jobtread_key' ); // Shared with website inquiries (inquiry.php).
	$s['org'] = function_exists( 'nhh_jobtread_ids' ) ? nhh_jobtread_ids()['organization'] : NHH_JT_DEFAULT_ORG;
	return $s;
}

function nhh_jt_save_state( array $s ): void {
	update_option( 'nhh_jobtread_sync', array( 'last' => $s['last'], 'log' => $s['log'] ), false );
}

function nhh_jt_log( string $line ): void {
	$s          = nhh_jt_settings();
	$s['log'][] = wp_date( 'M j, g:i a' ) . ' — ' . $line;
	$s['log']   = array_slice( $s['log'], -40 );
	nhh_jt_save_state( $s );
}

/**
 * One request to the JobTread API. Returns the decoded data or WP_Error.
 */
function nhh_jt_api( array $query ) {
	$pre = apply_filters( 'nhh_jobtread_pre_api', null, $query );
	if ( null !== $pre ) {
		return $pre;
	}
	return nhh_jobtread_query( $query );
}

/**
 * Jobs marked for the website, with their tagged photos.
 */
function nhh_jt_fetch_jobs() {
	$s     = nhh_jt_settings();
	$jobs  = array();
	$page  = null;
	$guard = 0;
	do {
		$args = array(
			'with'  => array(
				'site' => array(
					'_'     => 'customFieldValues',
					'$'     => array( 'where' => array( 'and' => array( array( array( 'customField', 'name' ), 'Website' ), array( 'value', 'in', array( 'Under Construction', 'Completed' ) ) ) ) ),
					'count' => new stdClass(),
				),
			),
			'where' => array( array( 'site', 'count' ), '>', 0 ),
			'size'  => 25,
		);
		if ( $page ) {
			$args['page'] = $page;
		}
		$data = nhh_jt_api(
			array(
				'organization' => array(
					'$'    => array( 'id' => $s['org'] ),
					'jobs' => array(
						'$'        => $args,
						'nodes'    => array(
							'id'                => new stdClass(),
							'customFieldValues' => array(
								'$'     => array( 'size' => 25 ),
								'nodes' => array( 'value' => new stdClass(), 'customField' => array( 'name' => new stdClass() ) ),
							),
							'location'          => array( 'city' => new stdClass(), 'state' => new stdClass() ),
						),
						'nextPage' => new stdClass(),
					),
				),
			)
		);
		if ( is_wp_error( $data ) ) {
			return $data;
		}
		$conn = $data['organization']['jobs'] ?? array();
		$jobs = array_merge( $jobs, (array) ( $conn['nodes'] ?? array() ) );
		$page = $conn['nextPage'] ?? null;
	} while ( $page && ++$guard < 20 );

	// Photos are fetched job by job: JobTread refuses one query that asks for everything at once.
	foreach ( $jobs as $i => $job ) {
		$files = nhh_jt_api(
			array(
				'job' => array(
					'$'     => array( 'id' => (string) $job['id'] ),
					'files' => array(
						'$'     => array(
							'with'   => array(
								'w' => array(
									'_'     => 'fileTags',
									'$'     => array( 'where' => array( 'name', 'in', array( 'Website', 'Website Cover' ) ) ),
									'count' => new stdClass(),
								),
								'h' => array(
									'_'     => 'fileTags',
									'$'     => array( 'where' => array( 'name', NHH_JT_HIDE_TAG ) ),
									'count' => new stdClass(),
								),
							),
							'where'  => array( 'and' => array( array( array( 'w', 'count' ), '>', 0 ), array( array( 'h', 'count' ), 0 ), array( 'type', 'like', 'image/%' ) ) ),
							'size'   => 100,
							'sortBy' => array( array( 'field' => 'createdAt', 'order' => 'desc' ) ),
						),
						'nodes' => array(
							'id'        => new stdClass(),
							'createdAt' => new stdClass(),
							'dailyLog'  => array( 'date' => new stdClass() ),
							'url'       => array( '$' => array( 'size' => NHH_JT_PHOTO_SIZE ) ),
						),
					),
				),
			)
		);
		if ( is_wp_error( $files ) ) {
			return $files;
		}
		$jobs[ $i ]['files'] = $files['job']['files'] ?? array( 'nodes' => array() );

		// No photo tagged "Website": use the job's newest photos, except those tagged "Hide from website".
		if ( empty( $jobs[ $i ]['files']['nodes'] ) ) {
			$auto = nhh_jt_api(
				array(
					'job' => array(
						'$'     => array( 'id' => (string) $job['id'] ),
						'files' => array(
							'$'     => array(
								'with'   => array(
									'h' => array(
										'_'     => 'fileTags',
										'$'     => array( 'where' => array( 'name', NHH_JT_HIDE_TAG ) ),
										'count' => new stdClass(),
									),
								),
								// Only photos attached to daily logs: not plans, screenshots or design boards.
								'where'  => array( 'and' => array( array( array( 'h', 'count' ), 0 ), array( 'type', 'like', 'image/%' ), array( array( 'dailyLog', 'id' ), '!=', null ) ) ),
								'size'   => 100,
								'sortBy' => array( array( 'field' => 'createdAt', 'order' => 'desc' ) ),
							),
							'nodes' => array(
								'id'        => new stdClass(),
								'name'      => new stdClass(),
								'createdAt' => new stdClass(),
								'dailyLog'  => array( 'date' => new stdClass() ),
								'url'       => array( '$' => array( 'size' => NHH_JT_PHOTO_SIZE ) ),
							),
						),
					),
				)
			);
			if ( is_wp_error( $auto ) ) {
				return $auto;
			}
			$jobs[ $i ]['files'] = array( 'nodes' => (array) ( $auto['job']['files']['nodes'] ?? array() ) );
			$jobs[ $i ]['auto']  = true; // Picked in nhh_jt_sync(), where the photos already on the page are known.
		}

		// The cover photo, asked for on its own (tag details on every photo make the query too large).
		$cover = nhh_jt_api(
			array(
				'job' => array(
					'$'     => array( 'id' => (string) $job['id'] ),
					'files' => array(
						'$'     => array(
							'with'   => array(
								'c' => array(
									'_'     => 'fileTags',
									'$'     => array( 'where' => array( 'name', 'Website Cover' ) ),
									'count' => new stdClass(),
								),
							),
							'where'  => array( array( 'c', 'count' ), '>', 0 ),
							'size'   => 5,
							'sortBy' => array( array( 'field' => 'createdAt', 'order' => 'desc' ) ),
						),
						'nodes' => array( 'id' => new stdClass() ),
					),
				),
			)
		);
		$jobs[ $i ]['cover'] = is_wp_error( $cover ) ? array() : array_column( (array) ( $cover['job']['files']['nodes'] ?? array() ), 'id' );
	}
	return $jobs;
}

/**
 * From a job's recent daily-log photos (newest first), pick up to NHH_JT_AUTO_PHOTOS:
 * the same photo uploaded twice counts once and photos already found too small are left
 * out. The three newest are always shown; photos already on the page stay (so the page
 * does not reshuffle every hour); the rest of the places go to photos spread evenly over
 * the build, so the gallery shows its progress rather than one busy day.
 *
 * @param array $files File nodes, newest first.
 * @param array $have  Photos already on the page, keyed by JobTread file ID.
 */
function nhh_jt_pick_auto_photos( array $files, array $have = array() ): array {
	$unique = array();
	$names  = array();
	foreach ( $files as $file ) {
		$id  = (string) ( $file['id'] ?? '' );
		$key = strtolower( (string) ( $file['name'] ?? '' ) ) . '|' . (string) ( $file['dailyLog']['date'] ?? '' );
		if ( '' === $id || isset( $names[ $key ] ) || get_transient( 'nhh_jt_skip_' . $id ) ) {
			continue;
		}
		$names[ $key ] = true;
		$unique[]      = $file;
	}
	$n = count( $unique );
	if ( $n <= NHH_JT_AUTO_PHOTOS ) {
		return $unique;
	}
	$pick = array(); // Index => true, in $unique.
	for ( $k = 0; $k < 3; $k++ ) {
		$pick[ $k ] = true;
	}
	foreach ( $unique as $k => $file ) {
		if ( count( $pick ) >= NHH_JT_AUTO_PHOTOS ) {
			break;
		}
		if ( isset( $have[ (string) $file['id'] ] ) ) {
			$pick[ $k ] = true;
		}
	}
	$left = NHH_JT_AUTO_PHOTOS - count( $pick );
	if ( $left > 0 ) {
		$rest = array_values( array_diff( array_keys( $unique ), array_keys( $pick ) ) );
		$m    = count( $rest );
		for ( $k = 0; $k < $left && $m; $k++ ) {
			$pick[ $rest[ (int) round( ( $k + 0.5 ) * $m / $left - 0.5 ) ] ] = true;
		}
	}
	ksort( $pick );
	return array_values( array_intersect_key( $unique, $pick ) );
}

/**
 * Custom field values of a job, by field name.
 */
function nhh_jt_fields( array $job ): array {
	$out = array();
	foreach ( (array) ( $job['customFieldValues']['nodes'] ?? array() ) as $v ) {
		$name = (string) ( $v['customField']['name'] ?? '' );
		if ( '' !== $name ) {
			$out[ $name ] = is_array( $v['value'] ?? '' ) ? implode( ', ', $v['value'] ) : trim( (string) ( $v['value'] ?? '' ) );
		}
	}
	// Accept both spellings of the public-name field.
	if ( empty( $out['Website Name for Public'] ) && ! empty( $out['Website Name'] ) ) {
		$out['Website Name for Public'] = $out['Website Name'];
	}
	return $out;
}

/**
 * Town for the page: the Website Town field, else the job's city when it is in North Carolina.
 */
function nhh_jt_town( array $job, array $f ): string {
	if ( ! empty( $f['Website Town'] ) ) {
		return $f['Website Town'];
	}
	$city  = trim( (string) ( $job['location']['city'] ?? '' ) );
	$state = strtoupper( trim( (string) ( $job['location']['state'] ?? '' ) ) );
	// Census names that people do not use for their town.
	$alias = array( 'Lake Norman of Catawba' => 'Sherrills Ford', 'Mt Holly' => 'Mount Holly', 'Mt. Holly' => 'Mount Holly' );
	$city  = $alias[ $city ] ?? $city;
	return ( in_array( $state, array( 'NC', 'NORTH CAROLINA' ), true ) && '' !== $city ) ? $city : '';
}

/**
 * Project post for a JobTread job ID (any status), or 0.
 */
function nhh_jt_post_for_job( string $job_id ): int {
	$ids = get_posts(
		array(
			'post_type'      => 'nhh_project',
			'post_status'    => array( 'publish', 'draft', 'pending', 'private' ),
			'meta_key'       => '_nhh_jt_job',
			'meta_value'     => $job_id,
			'fields'         => 'ids',
			'posts_per_page' => 1,
		)
	);
	return $ids ? (int) $ids[0] : 0;
}

/**
 * Attachment IDs of a project's synced photos, keyed by JobTread file ID.
 */
function nhh_jt_attachments( int $post_id ): array {
	$out = array();
	foreach ( get_posts( array( 'post_type' => 'attachment', 'post_parent' => $post_id, 'posts_per_page' => -1, 'fields' => 'ids', 'meta_key' => '_nhh_jt_file' ) ) as $id ) {
		$out[ (string) get_post_meta( $id, '_nhh_jt_file', true ) ] = (int) $id;
	}
	return $out;
}

/**
 * Download one photo to a temp file, check its size, strip metadata. Returns path or WP_Error.
 */
function nhh_jt_download( string $url, string $file_id ) {
	$pre = apply_filters( 'nhh_jobtread_pre_download', null, $url, $file_id );
	if ( null !== $pre ) {
		$tmp = wp_tempnam( $file_id . '.jpg' );
		copy( $pre, $tmp );
	} else {
		require_once ABSPATH . 'wp-admin/includes/file.php';
		$tmp = download_url( $url, 60 );
		if ( is_wp_error( $tmp ) ) {
			return $tmp;
		}
	}
	$info = @getimagesize( $tmp ); // phpcs:ignore WordPress.PHP.NoSilencedErrors
	if ( ! $info ) {
		$head = (string) file_get_contents( $tmp, false, null, 0, 120 ); // phpcs:ignore WordPress.WP.AlternativeFunctions
		$size = (int) filesize( $tmp );
		wp_delete_file( $tmp );
		return new WP_Error( 'nhh_jt_not_image', sprintf( 'not an image (%d bytes, starts "%s")', $size, preg_replace( '/[^\x20-\x7E]/', '?', substr( $head, 0, 60 ) ) ) );
	}
	if ( max( (int) $info[0], (int) $info[1] ) < NHH_JT_MIN_SIDE ) {
		wp_delete_file( $tmp );
		return new WP_Error( 'nhh_jt_small', sprintf( 'too small (%dx%d)', (int) $info[0], (int) $info[1] ) );
	}
	nhh_jt_strip_metadata( $tmp, (int) $info[2] );
	return $tmp;
}

/**
 * Re-encode a JPEG without its EXIF data (GPS location, camera details), keeping its
 * orientation. JobTread's resized photos normally carry none; this is a safeguard.
 */
function nhh_jt_strip_metadata( string $path, int $type ): void {
	if ( IMAGETYPE_JPEG !== $type || ! function_exists( 'exif_read_data' ) || ! function_exists( 'imagecreatefromjpeg' ) ) {
		return;
	}
	$exif = @exif_read_data( $path ); // phpcs:ignore WordPress.PHP.NoSilencedErrors
	if ( ! $exif || ( empty( $exif['GPSLatitude'] ) && empty( $exif['Make'] ) && empty( $exif['Orientation'] ) ) ) {
		return;
	}
	$img = @imagecreatefromjpeg( $path ); // phpcs:ignore WordPress.PHP.NoSilencedErrors
	if ( ! $img ) {
		return;
	}
	$turn = array( 3 => 180, 6 => -90, 8 => 90 );
	if ( isset( $turn[ (int) ( $exif['Orientation'] ?? 1 ) ] ) ) {
		$img = imagerotate( $img, $turn[ (int) $exif['Orientation'] ], 0 );
	}
	imagejpeg( $img, $path, 86 );
	imagedestroy( $img );
}

/**
 * Run the sync. Returns a short summary line.
 */
function nhh_jt_sync(): string {
	if ( get_transient( 'nhh_jt_lock' ) ) {
		return __( 'A sync is already running.', 'nhh-core' );
	}
	set_transient( 'nhh_jt_lock', 1, 10 * MINUTE_IN_SECONDS );

	$jobs = nhh_jt_fetch_jobs();
	if ( is_wp_error( $jobs ) ) {
		delete_transient( 'nhh_jt_lock' );
		nhh_jt_log( 'Could not reach JobTread: ' . $jobs->get_error_message() );
		return $jobs->get_error_message();
	}

	require_once ABSPATH . 'wp-admin/includes/media.php';
	require_once ABSPATH . 'wp-admin/includes/file.php';
	require_once ABSPATH . 'wp-admin/includes/image.php';
	if ( function_exists( 'set_time_limit' ) ) {
		@set_time_limit( 300 ); // phpcs:ignore WordPress.PHP.NoSilencedErrors
	}
	wp_raise_memory_limit( 'image' );

	$types    = nhh_jt_type_map();
	$seen     = array();
	$budget   = NHH_JT_MAX_NEW;
	$added    = 0;
	$removed  = 0;
	$pending  = 0;
	$failed   = 0;
	$pages    = 0;

	foreach ( $jobs as $job ) {
		$job_id = (string) ( $job['id'] ?? '' );
		$f      = nhh_jt_fields( $job );
		$name   = $f['Website Name for Public'] ?? '';
		if ( '' === $job_id || '' === $name ) {
			nhh_jt_log( 'Skipped a job with no "Website Name for Public".' );
			continue;
		}
		$seen[]   = $job_id;
		$status   = 'Completed' === ( $f['Website'] ?? '' ) ? 'completed' : 'under-construction';
		$type     = $types[ $f['Website Type'] ?? '' ] ?? $types['Custom Home'];
		$town     = nhh_jt_town( $job, $f );
		$summary  = $f['Website Summary'] ?? '';
		$post_id  = nhh_jt_post_for_job( $job_id );
		$content  = ( '' !== $summary ? '<!-- wp:paragraph -->' . "\n" . '<p>' . esc_html( $summary ) . '</p>' . "\n" . '<!-- /wp:paragraph -->' . "\n\n" : '' )
			. '<!-- wp:paragraph -->' . "\n" . '<p>' . esc_html(
				'completed' === $status
					? __( 'The photos below were taken by our team on site during the build.', 'nhh-core' )
					: __( 'The photos below come straight from our job site, newest first, and new ones are added as the work moves forward.', 'nhh-core' )
			) . '</p>' . "\n" . '<!-- /wp:paragraph -->';
		$headline = sprintf(
			/* translators: 1: project type, 2: town */
			'' !== $town ? __( 'A %1$s in %2$s, NC', 'nhh-core' ) : __( 'A %1$s on Lake Norman', 'nhh-core' ),
			strtolower( $type[1] ),
			$town
		);
		$postarr  = array(
			'post_type'    => 'nhh_project',
			'post_title'   => $name,
			'post_content' => $content,
			'post_excerpt' => $summary,
			'post_status'  => 'publish',
			'menu_order'   => 'completed' === $status ? 20 : 0,
		);
		$merged = $post_id && get_post_meta( $post_id, '_nhh_jt_merged', true );
		if ( $merged ) {
			// A curated project page (professional photos, own copy) that also shows this job's
			// site photos: JobTread adds photos only and never changes the page itself.
			++$pages;
		} elseif ( $post_id ) {
			$postarr['ID'] = $post_id;
			wp_update_post( wp_slash( $postarr ) );
		} else {
			$postarr['post_name'] = sanitize_title( $name . ( $town ? ' ' . $town : '' ) );
			$post_id              = (int) wp_insert_post( wp_slash( $postarr ) );
			if ( ! $post_id ) {
				continue;
			}
			update_post_meta( $post_id, '_nhh_jt_job', $job_id );
			nhh_jt_log( 'New project page: ' . $name );
		}
		if ( $merged ) {
			$name = get_the_title( $post_id ); // Photo descriptions use the page's own name.
		} else {
			++$pages;
			update_post_meta( $post_id, 'nhh_summary', $headline );
			foreach ( array( $type[0] => $type[1] ) as $slug => $label ) {
				if ( ! term_exists( $slug, 'project_type' ) ) {
					wp_insert_term( $label, 'project_type', array( 'slug' => $slug ) );
				}
			}
			wp_set_object_terms( $post_id, array( $type[0] ), 'project_type' );
			wp_set_object_terms( $post_id, array( $status ), 'project_status' );
			wp_set_object_terms( $post_id, $town ? array( $town ) : array(), 'project_location' );
		}

		// Photos.
		$have  = nhh_jt_attachments( $post_id );
		$want  = array();
		if ( ! empty( $job['auto'] ) ) {
			$job['files']['nodes'] = nhh_jt_pick_auto_photos( (array) ( $job['files']['nodes'] ?? array() ), $have );
		}
		foreach ( (array) ( $job['files']['nodes'] ?? array() ) as $file ) {
			$fid  = (string) ( $file['id'] ?? '' );
			$date = (string) ( $file['dailyLog']['date'] ?? substr( (string) ( $file['createdAt'] ?? '' ), 0, 10 ) );
			if ( '' === $fid ) {
				continue;
			}
			$want[ $fid ] = true;
			$cover        = in_array( $fid, (array) ( $job['cover'] ?? array() ), true );
			if ( isset( $have[ $fid ] ) ) {
				update_post_meta( $have[ $fid ], '_nhh_jt_date', $date );
				update_post_meta( $have[ $fid ], '_nhh_jt_cover', $cover ? 1 : 0 );
				continue;
			}
			if ( get_transient( 'nhh_jt_skip_' . $fid ) ) {
				continue; // Too small last time; checked again in a week.
			}
			if ( $budget <= 0 ) {
				++$pending;
				continue;
			}
			--$budget;
			if ( NHH_JT_MAX_NEW - 1 === $budget ) {
				nhh_jt_log( 'Adding photos for ' . $name . '…' );
			}
			$tmp = nhh_jt_download( (string) ( $file['url'] ?? '' ), $fid );
			if ( is_wp_error( $tmp ) ) {
				if ( 'nhh_jt_small' === $tmp->get_error_code() ) {
					set_transient( 'nhh_jt_skip_' . $fid, 1, WEEK_IN_SECONDS );
				}
				if ( ++$failed <= 3 ) {
					nhh_jt_log( 'Photo skipped for ' . $name . ': ' . $tmp->get_error_message() );
				}
				continue;
			}
			$when = $date ? strtotime( $date ) : time();
			$alt  = sprintf( '%1$s in %2$s: %3$s, %4$s', $type[1], $town ? $town . ', NC' : 'the Lake Norman area', $name, wp_date( 'F j, Y', $when ) );
			$att  = media_handle_sideload(
				array(
					'name'     => sanitize_title( $name . '-' . $date . '-' . strtolower( $fid ) ) . '.jpg',
					'tmp_name' => $tmp,
				),
				$post_id,
				$alt
			);
			if ( is_wp_error( $att ) ) {
				wp_delete_file( $tmp );
				nhh_jt_log( 'Could not save a photo for ' . $name . ': ' . $att->get_error_message() );
				continue;
			}
			update_post_meta( $att, '_nhh_jt_file', $fid );
			update_post_meta( $att, '_nhh_jt_date', $date );
			update_post_meta( $att, '_nhh_jt_cover', $cover ? 1 : 0 );
			update_post_meta( $att, '_wp_attachment_image_alt', $alt );
			$have[ $fid ] = (int) $att;
			++$added;
		}
		// Photos untagged in JobTread come off the page.
		foreach ( $have as $fid => $att ) {
			if ( empty( $want[ $fid ] ) ) {
				wp_delete_attachment( $att, true );
				unset( $have[ $fid ] );
				++$removed;
			}
		}
		nhh_jt_order_gallery( $post_id );
	}

	// Jobs switched to Off (or no longer found) are unpublished, not deleted.
	$synced = get_posts( array( 'post_type' => 'nhh_project', 'post_status' => 'publish', 'meta_key' => '_nhh_jt_job', 'posts_per_page' => -1, 'fields' => 'ids' ) );
	foreach ( $synced as $pid ) {
		if ( ! in_array( (string) get_post_meta( $pid, '_nhh_jt_job', true ), $seen, true ) && ! get_post_meta( $pid, '_nhh_jt_merged', true ) ) {
			wp_update_post( array( 'ID' => $pid, 'post_status' => 'draft' ) );
			nhh_jt_log( 'Unpublished (Website set to Off in JobTread): ' . get_the_title( $pid ) );
		}
	}

	delete_transient( 'nhh_jt_lock' );
	$line = sprintf( '%d project pages, %d new photos, %d removed', $pages, $added, $removed ) . ( $failed ? sprintf( ', %d photos could not be added', $failed ) : '' ) . ( $pending ? sprintf( ', %d more on the next run', $pending ) : '' ) . '.';
	$s         = nhh_jt_settings();
	$s['last'] = time();
	nhh_jt_save_state( $s );
	nhh_jt_log( 'Sync: ' . $line );
	if ( $pending && ! wp_next_scheduled( 'nhh_jobtread_sync_soon' ) ) {
		wp_schedule_single_event( time() + 2 * MINUTE_IN_SECONDS, 'nhh_jobtread_sync_soon' );
	}
	return $line;
}

/**
 * Gallery order (newest log date first), featured image and update dates.
 */
function nhh_jt_order_gallery( int $post_id ): void {
	$rows = array();
	foreach ( nhh_jt_attachments( $post_id ) as $att ) {
		$rows[] = array( $att, (string) get_post_meta( $att, '_nhh_jt_date', true ) );
	}
	usort( $rows, static fn( $a, $b ) => strcmp( $b[1] . sprintf( '%010d', $b[0] ), $a[1] . sprintf( '%010d', $a[0] ) ) );
	$ids = array_map( static fn( $r ) => (int) $r[0], $rows );
	if ( get_post_meta( $post_id, '_nhh_jt_merged', true ) ) {
		// Merged page: its own gallery and photo stay; site photos go in their own list.
		update_post_meta( $post_id, '_nhh_jt_gallery', $ids );
		if ( $rows ) {
			update_post_meta( $post_id, '_nhh_jt_updated', $rows[0][1] );
			update_post_meta( $post_id, '_nhh_jt_started', end( $rows )[1] );
		}
		return;
	}
	update_post_meta( $post_id, 'nhh_gallery', $ids );
	if ( $ids ) {
		// The photo tagged "Website Cover" in JobTread is the header and thumbnail; otherwise the newest photo.
		$cover = $ids[0];
		foreach ( $ids as $id ) {
			if ( get_post_meta( $id, '_nhh_jt_cover', true ) ) {
				$cover = $id;
				break;
			}
		}
		set_post_thumbnail( $post_id, $cover );
		update_post_meta( $post_id, '_nhh_jt_updated', $rows[0][1] );
		update_post_meta( $post_id, '_nhh_jt_started', end( $rows )[1] );
	} else {
		delete_post_thumbnail( $post_id );
	}
}

// ---------------------------------------------------------------- schedule

add_action( NHH_JT_EVENT, 'nhh_jt_sync' );
add_action( 'nhh_jobtread_sync_soon', 'nhh_jt_sync' );
add_action(
	'init',
	static function () {
		$has_key = '' !== nhh_jt_settings()['key'];
		$next    = wp_next_scheduled( NHH_JT_EVENT );
		if ( $has_key && ! $next ) {
			wp_schedule_event( time() + 60, 'hourly', NHH_JT_EVENT );
		} elseif ( ! $has_key && $next ) {
			wp_clear_scheduled_hook( NHH_JT_EVENT );
		}
	}
);

// ---------------------------------------------------------------- settings section (Settings → JobTread)

add_action(
	'admin_post_nhh_jobtread_sync',
	static function () {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'Not allowed.', 'nhh-core' ) );
		}
		check_admin_referer( 'nhh_jobtread_sync' );
		global $wpdb;
		$wpdb->query( "DELETE FROM {$wpdb->options} WHERE option_name LIKE '\\_transient\\_nhh\\_jt\\_skip\\_%' OR option_name LIKE '\\_transient\\_timeout\\_nhh\\_jt\\_skip\\_%'" ); // phpcs:ignore WordPress.DB
		$msg = rawurlencode( nhh_jt_sync() );
		wp_safe_redirect( admin_url( 'options-general.php?page=nhh-jobtread&nhh_sync_msg=' . $msg ) );
		exit;
	}
);

add_action( 'nhh_jobtread_settings_after', 'nhh_jt_settings_section' );

function nhh_jt_settings_section(): void {
	$s      = nhh_jt_settings();
	$msg    = isset( $_GET['nhh_sync_msg'] ) ? sanitize_text_field( wp_unslash( $_GET['nhh_sync_msg'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
	$synced = get_posts( array( 'post_type' => 'nhh_project', 'post_status' => array( 'publish', 'draft' ), 'meta_key' => '_nhh_jt_job', 'posts_per_page' => -1 ) );
	$next   = wp_next_scheduled( NHH_JT_EVENT );
	echo '<hr style="margin:32px 0"><h2>' . esc_html__( 'Project pages from JobTread', 'nhh-core' ) . '</h2>';
	if ( $msg ) {
		echo '<div class="notice notice-success inline"><p>' . esc_html( $msg ) . '</p></div>';
	}
	echo '<p>' . esc_html__( 'Jobs with "Website" set to Under Construction or Completed in JobTread become project pages, with the photos tagged "Website". This uses the grant key above and runs every hour.', 'nhh-core' ) . '</p>';
	echo '<p>' . esc_html( $s['last'] ? sprintf( /* translators: %s: time */ __( 'Last sync: %s.', 'nhh-core' ), wp_date( 'M j, Y g:i a', (int) $s['last'] ) ) : __( 'Not synced yet.', 'nhh-core' ) );
	echo ' ' . esc_html( $next ? sprintf( /* translators: %s: time */ __( 'Next: %s.', 'nhh-core' ), wp_date( 'g:i a', (int) $next ) ) : __( 'The hourly sync starts once a key is saved.', 'nhh-core' ) ) . '</p>';
	if ( '' !== $s['key'] ) {
		echo '<form method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '">';
		wp_nonce_field( 'nhh_jobtread_sync' );
		echo '<input type="hidden" name="action" value="nhh_jobtread_sync">';
		submit_button( __( 'Sync now', 'nhh-core' ), 'primary', 'submit', false );
		echo '</form>';
	}
	echo '<h3>' . esc_html__( 'Synced projects', 'nhh-core' ) . '</h3>';
	if ( $synced ) {
		echo '<table class="widefat striped" style="max-width:900px"><thead><tr><th>' . esc_html__( 'Project', 'nhh-core' ) . '</th><th>' . esc_html__( 'Status', 'nhh-core' ) . '</th><th>' . esc_html__( 'Photos', 'nhh-core' ) . '</th><th>' . esc_html__( 'Last photo', 'nhh-core' ) . '</th></tr></thead><tbody>';
		foreach ( $synced as $p ) {
			echo '<tr><td><a href="' . esc_url( get_permalink( $p ) ) . '">' . esc_html( get_the_title( $p ) ) . '</a>' . ( 'draft' === $p->post_status ? ' <em>(' . esc_html__( 'off', 'nhh-core' ) . ')</em>' : '' ) . '</td><td>' . esc_html( nhh_first_term( $p->ID, 'project_status' ) ) . '</td><td>' . count( nhh_project_gallery_ids( $p->ID ) ) . '</td><td>' . esc_html( (string) get_post_meta( $p->ID, '_nhh_jt_updated', true ) ) . '</td></tr>';
		}
		echo '</tbody></table>';
	} else {
		echo '<p>' . esc_html__( 'None yet.', 'nhh-core' ) . '</p>';
	}
	echo '<h3>' . esc_html__( 'Recent activity', 'nhh-core' ) . '</h3><pre style="background:#fff;padding:12px;max-width:900px;max-height:320px;overflow:auto">' . esc_html( $s['log'] ? implode( "\n", array_reverse( $s['log'] ) ) : __( 'Nothing yet.', 'nhh-core' ) ) . '</pre>';
}

// A note on synced project edit screens: these fields come from JobTread.
add_action(
	'admin_notices',
	static function () {
		$screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;
		if ( ! $screen || 'nhh_project' !== $screen->post_type || 'post' !== $screen->base ) {
			return;
		}
		$post_id = isset( $_GET['post'] ) ? (int) $_GET['post'] : 0; // phpcs:ignore WordPress.Security.NonceVerification
		if ( $post_id && get_post_meta( $post_id, '_nhh_jt_job', true ) ) {
			echo '<div class="notice notice-info"><p>' . esc_html__( 'This project is synced from JobTread. Its name, summary, type, town and photos are updated from JobTread every hour, so make those changes in JobTread.', 'nhh-core' ) . '</p></div>';
		}
	}
);

// ---------------------------------------------------------------- front end

/**
 * Build updates: synced photos grouped by daily-log date, newest first.
 */
function nhh_jt_render_updates( int $post_id, ?array $ids = null ): string {
	$ids = null === $ids ? nhh_project_gallery_ids( $post_id ) : array_values( array_filter( array_map( 'intval', $ids ) ) );
	if ( ! $ids ) {
		return '';
	}
	$groups = array();
	foreach ( $ids as $id ) {
		$groups[ (string) get_post_meta( $id, '_nhh_jt_date', true ) ][] = $id;
	}
	$out   = '';
	$shown = 0;
	$i     = 0;
	foreach ( $groups as $date => $group ) {
		$hidden = $i >= 6;
		$figs   = '';
		foreach ( $group as $id ) {
			$alt   = (string) get_post_meta( $id, '_wp_attachment_image_alt', true );
			$figs .= sprintf(
				'<figure class="nhh-gallery__item"><button type="button" class="nhh-gallery__open" data-nhh-full="%1$s" data-nhh-alt="%2$s" data-nhh-caption="%3$s" aria-label="%4$s">%5$s</button></figure>',
				esc_url( (string) wp_get_attachment_image_url( $id, 'nhh-hero' ) ),
				esc_attr( $alt ),
				esc_attr( $date ? wp_date( 'F j, Y', strtotime( $date ) ) : '' ),
				esc_attr( sprintf( /* translators: %s: photo description */ __( 'Open photo: %s', 'nhh-core' ), $alt ) ),
				$hidden ? '' : wp_get_attachment_image( $id, 'nhh-card', false, array( 'loading' => 'lazy', 'sizes' => '(max-width: 767px) 50vw, 400px' ) )
			);
			++$shown;
		}
		$out .= sprintf(
			'<section class="nhh-updates__day"%1$s><h3 class="nhh-updates__date"><time datetime="%2$s">%3$s</time> <span>%4$s</span></h3><div class="nhh-updates__grid">%5$s</div></section>',
			$hidden ? ' hidden' : '',
			esc_attr( $date ),
			esc_html( $date ? wp_date( 'F j, Y', strtotime( $date ) ) : __( 'Undated', 'nhh-core' ) ),
			esc_html( sprintf( /* translators: %d: number of photos */ _n( '%d photo', '%d photos', count( $group ), 'nhh-core' ), count( $group ) ) ),
			$figs
		);
		++$i;
	}
	$more = $i > 6 ? '<p class="nhh-gallery__more"><button type="button" class="nhh-button-outline" data-nhh-more-updates>' . esc_html__( 'Show earlier updates', 'nhh-core' ) . '</button></p>' : '';
	$head = '<h2 class="nhh-updates__title">' . esc_html( has_term( 'completed', 'project_status', $post_id ) ? __( 'From the job site', 'nhh-core' ) : __( 'Build updates', 'nhh-core' ) ) . '</h2>';
	$js   = $more ? '<script>document.addEventListener("click",function(e){var b=e.target.closest("[data-nhh-more-updates]");if(!b)return;var w=b.closest(".nhh-updates");w.querySelectorAll(".nhh-updates__day[hidden]").forEach(function(s){s.hidden=false;s.querySelectorAll("button[data-nhh-full]").forEach(function(o){if(!o.querySelector("img")){var i=new Image();i.src=o.getAttribute("data-nhh-full");i.alt=o.getAttribute("data-nhh-alt");i.loading="lazy";o.appendChild(i);}});});b.parentNode.remove();});</script>' : '';
	return '<div class="wp-block-nhh-project-gallery nhh-gallery nhh-updates" data-nhh-gallery>' . $head . $out . $more . '</div>' . $js;
}

/**
 * "Updated 3 days ago" for synced projects under construction.
 */
function nhh_jt_updated_label( int $post_id ): string {
	$date = (string) get_post_meta( $post_id, '_nhh_jt_updated', true );
	if ( '' === $date || ! has_term( 'under-construction', 'project_status', $post_id ) ) {
		return '';
	}
	$days = (int) floor( ( strtotime( wp_date( 'Y-m-d' ) ) - strtotime( $date ) ) / DAY_IN_SECONDS );
	if ( $days <= 0 ) {
		return __( 'Updated today', 'nhh-core' );
	}
	if ( 1 === $days ) {
		return __( 'Updated yesterday', 'nhh-core' );
	}
	if ( $days < 14 ) {
		/* translators: %d: days */
		return sprintf( __( 'Updated %d days ago', 'nhh-core' ), $days );
	}
	/* translators: %s: date */
	return sprintf( __( 'Updated %s', 'nhh-core' ), wp_date( 'M j', strtotime( $date ) ) );
}
