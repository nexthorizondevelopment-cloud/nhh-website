<?php
/**
 * Tools → Import Plans: upload plans.json and import it in small batches, so a
 * large import never hits the server's time limit. Images are downloaded from
 * the designer's site as each plan is imported.
 *
 * @package NHH_Core
 */

defined( 'ABSPATH' ) || exit;

const NHH_IMPORT_OPTION = 'nhh_plan_import_queue';
const NHH_IMPORT_BATCH  = 2; // Plans per request (about 25 images).

add_action(
	'admin_menu',
	static function () {
		add_management_page( __( 'Import Plans', 'nhh-core' ), __( 'Import Plans', 'nhh-core' ), 'manage_options', 'nhh-import-plans', 'nhh_import_admin_page' );
	}
);

/**
 * Render the screen and run the next batch when one is queued.
 */
function nhh_import_admin_page(): void {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	$queue = get_option( NHH_IMPORT_OPTION );
	echo '<div class="wrap"><h1>' . esc_html__( 'Import Plans', 'nhh-core' ) . '</h1>';

	// 1. Start: a plans.json upload.
	if ( isset( $_POST['nhh_import_start'] ) && check_admin_referer( 'nhh_import_plans' ) ) {
		$plans = array();
		if ( ! empty( $_FILES['nhh_plans']['tmp_name'] ) && is_uploaded_file( $_FILES['nhh_plans']['tmp_name'] ) ) { // phpcs:ignore WordPress.Security.ValidatedSanitizedInput
			$plans = json_decode( (string) file_get_contents( $_FILES['nhh_plans']['tmp_name'] ), true ); // phpcs:ignore WordPress.WP.AlternativeFunctions, WordPress.Security.ValidatedSanitizedInput
		}
		if ( ! is_array( $plans ) || ! $plans || empty( $plans[0]['number'] ) ) {
			echo '<div class="notice notice-error"><p>' . esc_html__( 'That file is not a plans.json file. Choose source/plans/plans.json from the project folder.', 'nhh-core' ) . '</p></div>';
		} else {
			$queue = array(
				'plans'   => $plans,
				'next'    => 0,
				'publish' => ! empty( $_POST['nhh_publish'] ),
				'report'  => array( 'created' => 0, 'updated' => 0, 'images' => 0, 'missing' => array() ),
			);
			update_option( NHH_IMPORT_OPTION, $queue, false );
		}
	}

	// Cancel.
	if ( isset( $_GET['nhh_cancel'] ) && check_admin_referer( 'nhh_import_cancel' ) ) {
		delete_option( NHH_IMPORT_OPTION );
		$queue = false;
		echo '<div class="notice notice-warning"><p>' . esc_html__( 'Import stopped. Plans already imported stay in place; running the import again picks up where it left off.', 'nhh-core' ) . '</p></div>';
	}

	// 2. Run one batch, then reload to continue.
	if ( is_array( $queue ) ) {
		$total = count( $queue['plans'] );
		$batch = array_slice( $queue['plans'], (int) $queue['next'], NHH_IMPORT_BATCH, true );
		if ( $batch ) {
			if ( function_exists( 'set_time_limit' ) ) {
				set_time_limit( 300 ); // phpcs:ignore Squiz.PHP.DiscouragedFunctions
			}
			// Keep each plan's place in the full list so menu order follows plans.json.
			$offset = (int) $queue['next'];
			$result = nhh_import_plans( array_values( $batch ), '', (bool) $queue['publish'], $offset );
			foreach ( array( 'created', 'updated', 'images' ) as $k ) {
				$queue['report'][ $k ] += $result[ $k ];
			}
			$queue['report']['missing'] = array_merge( $queue['report']['missing'], $result['missing'] );
			$queue['next']              = $offset + count( $batch );
			update_option( NHH_IMPORT_OPTION, $queue, false );

			$done = min( $queue['next'], $total );
			printf(
				'<p><strong>%s</strong></p><progress max="%d" value="%d" style="width:100%%;max-width:480px"></progress><p>%s</p>',
				esc_html( sprintf( /* translators: 1: plans done, 2: total */ __( 'Imported %1$d of %2$d plans…', 'nhh-core' ), $done, $total ) ),
				(int) $total,
				(int) $done,
				esc_html__( 'Keep this page open. It continues on its own.', 'nhh-core' )
			);
			if ( $done < $total ) {
				$next = wp_nonce_url( admin_url( 'tools.php?page=nhh-import-plans' ), 'nhh_import_continue', 'nhh_continue' );
				echo '<meta http-equiv="refresh" content="1;url=' . esc_url( $next ) . '">';
				echo '<p><a href="' . esc_url( wp_nonce_url( admin_url( 'tools.php?page=nhh-import-plans&nhh_cancel=1' ), 'nhh_import_cancel' ) ) . '">' . esc_html__( 'Stop import', 'nhh-core' ) . '</a></p></div>';
				return;
			}
		}

		// 3. Finished.
		$r = $queue['report'];
		delete_option( NHH_IMPORT_OPTION );
		flush_rewrite_rules();
		echo '<div class="notice notice-success"><p>' . esc_html( sprintf( /* translators: 1: created, 2: updated, 3: images */ __( 'Done: %1$d plans created, %2$d updated, %3$d images added.', 'nhh-core' ), $r['created'], $r['updated'], $r['images'] ) ) . '</p></div>';
		if ( $r['missing'] ) {
			echo '<div class="notice notice-warning"><p>' . esc_html__( 'These images could not be downloaded. Run the import again to retry them:', 'nhh-core' ) . '</p><p><code>' . esc_html( implode( ', ', array_slice( $r['missing'], 0, 50 ) ) ) . '</code></p></div>';
		}
		echo '<p><a class="button" href="' . esc_url( admin_url( 'edit.php?post_type=property' ) ) . '">' . esc_html__( 'View home plans', 'nhh-core' ) . '</a> <a class="button" href="' . esc_url( admin_url( 'edit.php?post_type=adu-pages' ) ) . '">' . esc_html__( 'View ADU plans', 'nhh-core' ) . '</a></p></div>';
		return;
	}

	// Form.
	?>
	<p><?php esc_html_e( 'Choose plans.json from the project folder (source/plans/plans.json). Plans are matched by plan number, so running this again updates them instead of making copies. Photos and floor plans are downloaded from The House Designers during the import; it takes a few minutes.', 'nhh-core' ); ?></p>
	<form method="post" enctype="multipart/form-data">
		<?php wp_nonce_field( 'nhh_import_plans' ); ?>
		<p><input type="file" name="nhh_plans" accept=".json,application/json" required></p>
		<p><label><input type="checkbox" name="nhh_publish" value="1" checked> <?php esc_html_e( 'Publish the plans (untick to import as drafts)', 'nhh-core' ); ?></label></p>
		<p><button type="submit" name="nhh_import_start" value="1" class="button button-primary"><?php esc_html_e( 'Import plans', 'nhh-core' ); ?></button></p>
	</form>
	</div>
	<?php
}
