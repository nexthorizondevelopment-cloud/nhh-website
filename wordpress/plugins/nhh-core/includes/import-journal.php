<?php
/**
 * Tools → Import Journal: brings the Journal to exactly the state in journal.json.
 *
 * - Articles are matched by their address (slug), so running it again updates them in place
 *   and never makes copies.
 * - First step: any article that is not in the file (copies left by earlier imports, such as
 *   "...-2" addresses, and the articles merged away) goes to the Trash, where it can be
 *   restored. The six topics are created; the old categories and all tags are removed.
 * - Featured images and images inside articles are downloaded from the current site once and
 *   reused: an image already in the media library (from an earlier import) is used again.
 *
 * @package NHH_Core
 */

defined( 'ABSPATH' ) || exit;

const NHH_JOURNAL_OPTION = 'nhh_journal_import_queue';
const NHH_JOURNAL_BATCH  = 6;

add_action(
	'admin_menu',
	static function () {
		add_management_page( __( 'Import Journal', 'nhh-core' ), __( 'Import Journal', 'nhh-core' ), 'manage_options', 'nhh-import-journal', 'nhh_journal_admin_page' );
	}
);

/**
 * Attachment for a file on the current site: reused when already in the media library
 * (same uploads path, or downloaded by this importer before), else downloaded now.
 */
function nhh_journal_image( string $url, int $parent, string $alt = '' ): int {
	if ( '' === $url ) {
		return 0;
	}
	$full = preg_replace( '/-\d+x\d+(?=\.\w+$)/', '', $url );
	$rel  = preg_replace( '#^https?://[^/]+/wp-content/uploads/#', '', $full );

	// Downloaded by this importer before.
	$found = get_posts(
		array(
			'post_type'      => 'attachment',
			'post_status'    => 'inherit',
			'meta_key'       => '_nhh_source_url', // phpcs:ignore WordPress.DB.SlowDBQuery
			'meta_value'     => $full, // phpcs:ignore WordPress.DB.SlowDBQuery
			'fields'         => 'ids',
			'posts_per_page' => 1,
		)
	);
	$id = $found ? (int) $found[0] : 0;
	// Same file already in this site's media library (an earlier WordPress import).
	if ( ! $id && $rel ) {
		$id = (int) attachment_url_to_postid( content_url( 'uploads/' . $rel ) );
		if ( ! $id ) {
			$id = (int) attachment_url_to_postid( content_url( 'uploads/' . preg_replace( '/-scaled(?=\.\w+$)/', '', $rel ) ) );
		}
	}
	if ( ! $id ) {
		require_once ABSPATH . 'wp-admin/includes/file.php';
		require_once ABSPATH . 'wp-admin/includes/media.php';
		require_once ABSPATH . 'wp-admin/includes/image.php';
		$tmp = download_url( $full, 60 );
		if ( is_wp_error( $tmp ) ) {
			return 0;
		}
		$file = array( 'name' => wp_basename( wp_parse_url( $full, PHP_URL_PATH ) ), 'tmp_name' => $tmp );
		$id   = media_handle_sideload( $file, $parent );
		if ( is_wp_error( $id ) ) {
			wp_delete_file( $tmp );
			return 0;
		}
		update_post_meta( $id, '_nhh_source_url', $full );
	}
	if ( '' !== $alt ) {
		update_post_meta( $id, '_wp_attachment_image_alt', $alt );
	}
	return (int) $id;
}

/**
 * First step: topics, old terms, and articles that are not in the file.
 *
 * @return array{trashed:int,terms:int}
 */
function nhh_journal_prepare( array $data ): array {
	$keep = array();
	foreach ( $data['posts'] as $p ) {
		$keep[ $p['slug'] ] = true;
	}
	foreach ( $data['topics'] as $topic ) {
		$term = get_term_by( 'slug', $topic['slug'], 'category' );
		if ( $term ) {
			wp_update_term( $term->term_id, 'category', array( 'name' => $topic['name'], 'description' => $topic['description'] ) );
		} else {
			wp_insert_term( $topic['name'], 'category', array( 'slug' => $topic['slug'], 'description' => $topic['description'] ) );
		}
	}
	$trashed = 0;
	$ids     = get_posts(
		array(
			'post_type'      => 'post',
			'post_status'    => array( 'publish', 'future', 'draft', 'pending', 'private' ),
			'posts_per_page' => -1,
			'fields'         => 'ids',
		)
	);
	foreach ( $ids as $id ) {
		if ( ! isset( $keep[ get_post_field( 'post_name', $id ) ] ) ) {
			wp_trash_post( $id );
			++$trashed;
		}
	}
	$topic_slugs = wp_list_pluck( $data['topics'], 'slug' );
	$terms       = 0;
	foreach ( get_terms( array( 'taxonomy' => 'category', 'hide_empty' => false ) ) as $term ) {
		if ( ! in_array( $term->slug, $topic_slugs, true ) && (int) get_option( 'default_category' ) !== $term->term_id ) {
			wp_delete_term( $term->term_id, 'category' );
			++$terms;
		}
	}
	foreach ( get_terms( array( 'taxonomy' => 'post_tag', 'hide_empty' => false ) ) as $term ) {
		wp_delete_term( $term->term_id, 'post_tag' );
		++$terms;
	}
	return array( 'trashed' => $trashed, 'terms' => $terms );
}

/**
 * Create or update one article.
 *
 * @return array{created:bool,images:int,missing:array}
 */
function nhh_journal_import_post( array $p ): array {
	$existing = get_posts(
		array(
			'name'           => $p['slug'],
			'post_type'      => 'post',
			'post_status'    => array( 'publish', 'future', 'draft', 'pending', 'private', 'trash' ),
			'posts_per_page' => 1,
			'fields'         => 'ids',
		)
	);
	$id      = $existing ? (int) $existing[0] : 0;
	$topic   = get_term_by( 'slug', $p['topic'], 'category' );
	$author  = get_user_by( 'login', 'Matt' );
	$args    = array(
		'ID'            => $id,
		'post_type'     => 'post',
		'post_status'   => 'future' === $p['status'] && strtotime( $p['date'] ) > time() ? 'future' : 'publish',
		'post_title'    => $p['title'],
		'post_name'     => $p['slug'],
		'post_date'     => $p['date'],
		'post_excerpt'  => $p['excerpt'],
		'post_category' => $topic ? array( (int) $topic->term_id ) : array(),
		'tags_input'    => array(),
	);
	if ( $author ) {
		$args['post_author'] = $author->ID;
	} elseif ( ! $id ) {
		$args['post_author'] = get_current_user_id();
	}
	if ( $id && 'trash' === get_post_status( $id ) ) {
		wp_untrash_post( $id );
	}
	$args['post_content'] = $p['content'];
	$new_id               = wp_insert_post( wp_slash( $args ), true );
	if ( is_wp_error( $new_id ) ) {
		return array( 'created' => false, 'images' => 0, 'missing' => array( $p['slug'] ) );
	}
	$images  = 0;
	$missing = array();

	// Images inside the article: point them at this site's copies.
	$content = $p['content'];
	foreach ( (array) $p['inline_images'] as $url ) {
		$att = nhh_journal_image( $url, (int) $new_id );
		if ( $att ) {
			$content = str_replace( $url, (string) wp_get_attachment_url( $att ), $content );
			++$images;
		} else {
			$missing[] = $url;
		}
	}
	if ( $content !== $p['content'] ) {
		wp_update_post( wp_slash( array( 'ID' => $new_id, 'post_content' => $content ) ) );
	}

	// Featured image.
	if ( ! empty( $p['image']['url'] ) ) {
		$att = nhh_journal_image( $p['image']['url'], (int) $new_id, (string) ( $p['image']['alt'] ?? '' ) );
		if ( $att ) {
			set_post_thumbnail( $new_id, $att );
			++$images;
		} else {
			$missing[] = $p['image']['url'];
		}
	}

	foreach ( (array) $p['meta'] as $key => $value ) {
		update_post_meta( $new_id, $key, $value );
	}
	delete_post_meta( $new_id, '_yoast_wpseo_primary_category' );
	return array( 'created' => ! $id, 'images' => $images, 'missing' => $missing );
}

/**
 * The screen: upload, then batches until done.
 */
function nhh_journal_admin_page(): void {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	$queue = get_option( NHH_JOURNAL_OPTION );
	echo '<div class="wrap"><h1>' . esc_html__( 'Import Journal', 'nhh-core' ) . '</h1>';

	if ( isset( $_POST['nhh_journal_start'] ) && check_admin_referer( 'nhh_import_journal' ) ) {
		$data = null;
		if ( ! empty( $_FILES['nhh_journal']['tmp_name'] ) && is_uploaded_file( $_FILES['nhh_journal']['tmp_name'] ) ) { // phpcs:ignore WordPress.Security.ValidatedSanitizedInput
			$data = json_decode( (string) file_get_contents( $_FILES['nhh_journal']['tmp_name'] ), true ); // phpcs:ignore WordPress.WP.AlternativeFunctions, WordPress.Security.ValidatedSanitizedInput
		}
		if ( ! is_array( $data ) || 'nhh-journal' !== ( $data['format'] ?? '' ) ) {
			echo '<div class="notice notice-error"><p>' . esc_html__( 'That file is not journal.json. Choose source/xml/journal.json from the project folder.', 'nhh-core' ) . '</p></div>';
		} else {
			$prep  = nhh_journal_prepare( $data );
			$queue = array(
				'data'   => $data,
				'next'   => 0,
				'report' => array( 'created' => 0, 'updated' => 0, 'images' => 0, 'missing' => array(), 'trashed' => $prep['trashed'], 'terms' => $prep['terms'] ),
			);
			update_option( NHH_JOURNAL_OPTION, $queue, false );
		}
	}

	if ( isset( $_GET['nhh_cancel'] ) && check_admin_referer( 'nhh_journal_cancel' ) ) {
		delete_option( NHH_JOURNAL_OPTION );
		$queue = false;
		echo '<div class="notice notice-warning"><p>' . esc_html__( 'Import stopped. Run it again with the same file to finish; nothing is duplicated.', 'nhh-core' ) . '</p></div>';
	}

	if ( is_array( $queue ) ) {
		$posts = $queue['data']['posts'];
		$total = count( $posts );
		$batch = array_slice( $posts, (int) $queue['next'], NHH_JOURNAL_BATCH );
		if ( $batch ) {
			if ( function_exists( 'set_time_limit' ) ) {
				set_time_limit( 300 ); // phpcs:ignore Squiz.PHP.DiscouragedFunctions
			}
			foreach ( $batch as $p ) {
				$r = nhh_journal_import_post( $p );
				$queue['report'][ $r['created'] ? 'created' : 'updated' ]++;
				$queue['report']['images'] += $r['images'];
				$queue['report']['missing'] = array_merge( $queue['report']['missing'], $r['missing'] );
			}
			$queue['next'] += count( $batch );
			update_option( NHH_JOURNAL_OPTION, $queue, false );
			$done = min( $queue['next'], $total );
			printf(
				'<p><strong>%s</strong></p><progress max="%d" value="%d" style="width:100%%;max-width:480px"></progress><p>%s</p>',
				esc_html( sprintf( /* translators: 1: done, 2: total */ __( 'Imported %1$d of %2$d articles…', 'nhh-core' ), $done, $total ) ),
				(int) $total,
				(int) $done,
				esc_html__( 'Keep this page open. It continues on its own.', 'nhh-core' )
			);
			if ( $done < $total ) {
				echo '<meta http-equiv="refresh" content="1;url=' . esc_url( admin_url( 'tools.php?page=nhh-import-journal' ) ) . '">';
				echo '<p><a href="' . esc_url( wp_nonce_url( admin_url( 'tools.php?page=nhh-import-journal&nhh_cancel=1' ), 'nhh_journal_cancel' ) ) . '">' . esc_html__( 'Stop import', 'nhh-core' ) . '</a></p></div>';
				return;
			}
		}
		$r = $queue['report'];
		delete_option( NHH_JOURNAL_OPTION );
		flush_rewrite_rules();
		echo '<div class="notice notice-success"><p>' . esc_html(
			sprintf(
				/* translators: 1: created, 2: updated, 3: images, 4: trashed, 5: terms */
				__( 'Done: %1$d articles created, %2$d updated, %3$d images in place. %4$d extra articles moved to the Trash; %5$d old categories and tags removed.', 'nhh-core' ),
				$r['created'],
				$r['updated'],
				$r['images'],
				$r['trashed'],
				$r['terms']
			)
		) . '</p></div>';
		if ( $r['missing'] ) {
			echo '<div class="notice notice-warning"><p>' . esc_html__( 'These images could not be downloaded from the current site. If they open on the live site, run the import again to retry them; if they do not, they no longer exist and should be removed from the import file:', 'nhh-core' ) . '</p><p><code>' . esc_html( implode( ' ', array_slice( array_unique( $r['missing'] ), 0, 40 ) ) ) . '</code></p></div>';
		}
		echo '<p><a class="button" href="' . esc_url( home_url( '/blog/' ) ) . '">' . esc_html__( 'View the Journal', 'nhh-core' ) . '</a></p></div>';
		return;
	}
	?>
	<p><?php esc_html_e( 'Choose journal.json from the project folder (source/xml/journal.json). The Journal is brought to exactly what the file holds: articles are matched by address, so nothing is duplicated, and articles that are not in the file (copies from earlier imports) go to the Trash. Images download from the current site the first time; it takes a few minutes.', 'nhh-core' ); ?></p>
	<form method="post" enctype="multipart/form-data">
		<?php wp_nonce_field( 'nhh_import_journal' ); ?>
		<p><input type="file" name="nhh_journal" accept=".json,application/json" required></p>
		<p><button type="submit" name="nhh_journal_start" value="1" class="button button-primary"><?php esc_html_e( 'Import Journal', 'nhh-core' ); ?></button></p>
	</form>
	</div>
	<?php
}
