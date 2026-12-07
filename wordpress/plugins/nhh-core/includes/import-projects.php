<?php
/**
 * Tools → Import Projects: upload projects.zip (projects.json plus an images/ folder)
 * and import it in small batches. Projects are matched by slug and photos by file
 * name, so running it again updates projects instead of making copies.
 *
 * projects.json: [ { "slug", "title", "type", "location", "summary", "story": [paragraphs],
 *                    "staged", "featured", "images": [ { "file", "alt" } ] } ]
 *
 * @package NHH_Core
 */

defined( 'ABSPATH' ) || exit;

const NHH_PROJECT_IMPORT_OPTION = 'nhh_project_import_queue';
const NHH_PROJECT_IMPORT_BATCH  = 5; // Photos per request.

add_action(
	'admin_menu',
	static function () {
		add_management_page( __( 'Import Projects', 'nhh-core' ), __( 'Import Projects', 'nhh-core' ), 'manage_options', 'nhh-import-projects', 'nhh_project_import_page' );
	}
);

/**
 * Folder the uploaded zip is unpacked into.
 */
function nhh_project_import_dir(): string {
	$uploads = wp_upload_dir();
	return trailingslashit( $uploads['basedir'] ) . 'nhh-project-import';
}

/**
 * Create or update one project post (without photos). Returns the post ID or 0.
 *
 * @param array $p One entry of projects.json.
 */
function nhh_import_project_post( array $p ): int {
	nhh_seed_terms();
	$existing = get_page_by_path( $p['slug'], OBJECT, 'nhh_project' );
	$content  = '';
	foreach ( (array) ( $p['story'] ?? array() ) as $paragraph ) {
		$content .= "<!-- wp:paragraph -->\n<p>" . esc_html( $paragraph ) . "</p>\n<!-- /wp:paragraph -->\n\n";
	}
	$postarr = array(
		'post_type'    => 'nhh_project',
		'post_title'   => $p['title'],
		'post_name'    => $p['slug'],
		'post_content' => trim( $content ),
		'post_excerpt' => $p['summary'] ?? '',
		'post_status'  => 'publish',
		'menu_order'   => (int) ( $p['order'] ?? 0 ),
	);
	if ( $existing ) {
		$postarr['ID'] = $existing->ID;
		$post_id       = wp_update_post( $postarr, true );
	} else {
		$post_id = wp_insert_post( $postarr, true );
	}
	if ( is_wp_error( $post_id ) ) {
		return 0;
	}
	update_post_meta( $post_id, 'nhh_summary', $p['summary'] ?? '' );
	update_post_meta( $post_id, 'nhh_staged', ! empty( $p['staged'] ) );
	update_post_meta( $post_id, 'nhh_rendering', ! empty( $p['rendering'] ) );
	update_post_meta( $post_id, 'nhh_featured', ! empty( $p['featured'] ) );
	wp_set_object_terms( $post_id, array( $p['type'] ), 'project_type' );
	wp_set_object_terms( $post_id, array( 'completed' ), 'project_status' );
	if ( ! empty( $p['location'] ) ) {
		wp_set_object_terms( $post_id, array( $p['location'] ), 'project_location' );
	}
	return (int) $post_id;
}

/**
 * Add one project photo to the media library (or reuse it). Returns the attachment ID or 0.
 */
function nhh_import_project_image( string $path, int $post_id, string $slug, string $alt, string $caption = '' ): int {
	require_once ABSPATH . 'wp-admin/includes/media.php';
	require_once ABSPATH . 'wp-admin/includes/file.php';
	require_once ABSPATH . 'wp-admin/includes/image.php';
	$name  = basename( $path );
	$found = nhh_import_existing_image( 'project-' . $slug, $name );
	if ( $found ) {
		update_post_meta( $found, '_wp_attachment_image_alt', $alt );
		return $found;
	}
	if ( ! is_readable( $path ) ) {
		return 0;
	}
	$tmp = wp_tempnam( $name );
	copy( $path, $tmp );
	$id = media_handle_sideload( array( 'name' => $slug . '-' . $name, 'tmp_name' => $tmp ), $post_id, $alt );
	if ( is_wp_error( $id ) ) {
		wp_delete_file( $tmp );
		return 0;
	}
	update_post_meta( $id, '_nhh_import_key', 'project-' . $slug . '/' . $name );
	update_post_meta( $id, '_wp_attachment_image_alt', $alt );
	wp_update_post( array( 'ID' => $id, 'post_excerpt' => $caption ) );
	return (int) $id;
}

/**
 * Render the screen and run the next batch when one is queued.
 */
function nhh_project_import_page(): void {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	$queue = get_option( NHH_PROJECT_IMPORT_OPTION );
	$dir   = nhh_project_import_dir();
	echo '<div class="wrap"><h1>' . esc_html__( 'Import Projects', 'nhh-core' ) . '</h1>';

	// A zip larger than the server's post limit arrives with an empty form: say so.
	if ( 'POST' === ( $_SERVER['REQUEST_METHOD'] ?? '' ) && empty( $_POST ) && ! empty( $_SERVER['CONTENT_LENGTH'] ) ) { // phpcs:ignore WordPress.Security
		echo '<div class="notice notice-error"><p>' . esc_html( sprintf( /* translators: %s: size limit */ __( 'The zip is larger than this server accepts (%s). Ask the host to raise the upload limit, or split the zip.', 'nhh-core' ), size_format( wp_max_upload_size() ) ) ) . '</p></div>';
	}

	// 1. Start: unpack the uploaded zip and queue its projects.
	if ( isset( $_POST['nhh_project_import_start'] ) && check_admin_referer( 'nhh_import_projects' ) ) {
		$error = '';
		$tmp   = $_FILES['nhh_projects']['tmp_name'] ?? ''; // phpcs:ignore WordPress.Security.ValidatedSanitizedInput
		if ( ! $tmp || ! is_uploaded_file( $tmp ) ) {
			$error = __( 'The file did not upload. It may be larger than the server allows; check Media → Add New for the limit.', 'nhh-core' );
		} else {
			require_once ABSPATH . 'wp-admin/includes/file.php';
			WP_Filesystem();
			global $wp_filesystem;
			$wp_filesystem->delete( $dir, true );
			wp_mkdir_p( $dir );
			$unzipped = unzip_file( $tmp, $dir );
			if ( is_wp_error( $unzipped ) ) {
				$error = $unzipped->get_error_message();
			}
		}
		$projects = $error ? null : json_decode( (string) @file_get_contents( $dir . '/projects.json' ), true ); // phpcs:ignore
		if ( ! $error && ( ! is_array( $projects ) || empty( $projects[0]['slug'] ) ) ) {
			$error = __( 'That zip has no projects.json. Choose source/projects/projects.zip from the project folder.', 'nhh-core' );
		}
		if ( $error ) {
			echo '<div class="notice notice-error"><p>' . esc_html( $error ) . '</p></div>';
		} else {
			$queue = array( 'projects' => $projects, 'p' => 0, 'i' => 0, 'ids' => array(), 'post' => 0, 'report' => array( 'projects' => 0, 'images' => 0, 'missing' => array() ) );
			update_option( NHH_PROJECT_IMPORT_OPTION, $queue, false );
		}
	}

	// 2. Run one batch, then reload to continue.
	if ( is_array( $queue ) ) {
		if ( function_exists( 'set_time_limit' ) ) {
			set_time_limit( 300 ); // phpcs:ignore Squiz.PHP.DiscouragedFunctions
		}
		$total  = count( $queue['projects'] );
		$budget = NHH_PROJECT_IMPORT_BATCH;
		while ( $budget > 0 && $queue['p'] < $total ) {
			$p = $queue['projects'][ $queue['p'] ];
			if ( 0 === (int) $queue['i'] ) {
				$queue['post'] = nhh_import_project_post( $p );
				$queue['ids']  = array();
				++$queue['report']['projects'];
			}
			$images = $p['images'] ?? array();
			if ( $queue['post'] && $queue['i'] < count( $images ) ) {
				$img = $images[ $queue['i'] ];
				$id  = nhh_import_project_image( $dir . '/images/' . $p['slug'] . '/' . $img['file'], (int) $queue['post'], $p['slug'], $img['alt'] ?? $p['title'], $img['caption'] ?? '' );
				if ( $id ) {
					$queue['ids'][] = $id;
					++$queue['report']['images'];
				} else {
					$queue['report']['missing'][] = $p['slug'] . '/' . $img['file'];
				}
				++$queue['i'];
				--$budget;
			}
			if ( ! $queue['post'] || $queue['i'] >= count( $images ) ) {
				if ( $queue['post'] ) {
					update_post_meta( $queue['post'], 'nhh_gallery', $queue['ids'] );
					if ( $queue['ids'] ) {
						set_post_thumbnail( $queue['post'], $queue['ids'][0] );
					}
				}
				++$queue['p'];
				$queue['i'] = 0;
			}
		}
		update_option( NHH_PROJECT_IMPORT_OPTION, $queue, false );

		if ( $queue['p'] < $total ) {
			printf(
				'<p><strong>%s</strong></p><progress max="%d" value="%d" style="width:100%%;max-width:480px"></progress><p>%s</p>',
				esc_html( sprintf( /* translators: 1: project number, 2: total, 3: title */ __( 'Importing project %1$d of %2$d: %3$s…', 'nhh-core' ), $queue['p'] + 1, $total, $queue['projects'][ $queue['p'] ]['title'] ) ),
				(int) $total,
				(int) $queue['p'],
				esc_html__( 'Keep this page open. It continues on its own.', 'nhh-core' )
			);
			echo '<meta http-equiv="refresh" content="1;url=' . esc_url( admin_url( 'tools.php?page=nhh-import-projects' ) ) . '"></div>';
			return;
		}

		$r = $queue['report'];
		delete_option( NHH_PROJECT_IMPORT_OPTION );
		require_once ABSPATH . 'wp-admin/includes/file.php';
		WP_Filesystem();
		global $wp_filesystem;
		$wp_filesystem->delete( $dir, true );
		flush_rewrite_rules();
		echo '<div class="notice notice-success"><p>' . esc_html( sprintf( /* translators: 1: projects, 2: photos */ __( 'Done: %1$d projects and %2$d photos imported.', 'nhh-core' ), $r['projects'], $r['images'] ) ) . '</p></div>';
		if ( $r['missing'] ) {
			echo '<div class="notice notice-warning"><p>' . esc_html__( 'These photos were not imported:', 'nhh-core' ) . '</p><p><code>' . esc_html( implode( ', ', $r['missing'] ) ) . '</code></p></div>';
		}
		echo '<p><a class="button" href="' . esc_url( admin_url( 'edit.php?post_type=nhh_project' ) ) . '">' . esc_html__( 'View projects', 'nhh-core' ) . '</a> <a class="button" href="' . esc_url( home_url( '/projects/' ) ) . '">' . esc_html__( 'Open /projects/', 'nhh-core' ) . '</a></p></div>';
		return;
	}
	?>
	<p><?php esc_html_e( 'Choose projects.zip from the project folder (source/projects/projects.zip). Projects are matched by their web address, so running this again updates them instead of making copies.', 'nhh-core' ); ?></p>
	<form method="post" enctype="multipart/form-data">
		<?php wp_nonce_field( 'nhh_import_projects' ); ?>
		<p><input type="file" name="nhh_projects" accept=".zip,application/zip" required></p>
		<p><button type="submit" name="nhh_project_import_start" value="1" class="button button-primary"><?php esc_html_e( 'Import projects', 'nhh-core' ); ?></button></p>
	</form>
	</div>
	<?php
}
