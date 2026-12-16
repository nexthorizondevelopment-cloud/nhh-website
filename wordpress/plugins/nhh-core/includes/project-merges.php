<?php
/**
 * One-time project merges (0.6.74).
 *
 * The Point: the JobTread job "Flie124Reno26-P1" (kitchen and primary bathroom renovation)
 * synced its site photos to its own page, "Bath & Window Renovation" in Mooresville. That job
 * is the same project as The Point, which carries the professional photos. This moves the site
 * photos onto The Point, links the job to it in merged mode (JobTread adds site photos under the
 * professional gallery and never changes the page's name, copy, type or photos), and moves the
 * old page to the trash; its address redirects to The Point (journal-seo.php).
 *
 * @package NHH_Core
 */

defined( 'ABSPATH' ) || exit;

/**
 * Merges: JobTread job ID => slug of the project page that keeps its content.
 */
function nhh_project_merges(): array {
	return array(
		'22PSgMxTyMZU' => 'the-point',
	);
}

/**
 * Link a JobTread job to a curated project page and move any synced photos onto it.
 * Returns a short report.
 */
function nhh_project_merge( string $job_id, string $slug ): string {
	$target = get_page_by_path( $slug, OBJECT, 'nhh_project' );
	if ( ! $target ) {
		return 'waiting for ' . $slug;
	}
	$others = get_posts(
		array(
			'post_type'      => 'nhh_project',
			'post_status'    => array( 'publish', 'draft', 'pending', 'private' ),
			'meta_key'       => '_nhh_jt_job', // phpcs:ignore WordPress.DB.SlowDBQuery
			'meta_value'     => $job_id, // phpcs:ignore WordPress.DB.SlowDBQuery
			'posts_per_page' => -1,
			'fields'         => 'ids',
			'post__not_in'   => array( $target->ID ),
		)
	);
	$moved = 0;
	foreach ( $others as $old ) {
		foreach ( get_posts( array( 'post_type' => 'attachment', 'post_parent' => $old, 'posts_per_page' => -1, 'fields' => 'ids', 'meta_key' => '_nhh_jt_file' ) ) as $att ) { // phpcs:ignore WordPress.DB.SlowDBQuery
			wp_update_post( array( 'ID' => $att, 'post_parent' => $target->ID ) );
			update_post_meta( $att, '_wp_attachment_image_alt', 'Renovation in Mooresville, NC: ' . get_the_title( $target ) . ', ' . wp_date( 'F j, Y', strtotime( (string) get_post_meta( $att, '_nhh_jt_date', true ) ) ) );
			++$moved;
		}
		delete_post_meta( $old, '_nhh_jt_job' ); // So the sync doesn't treat it as the job's page again.
		wp_trash_post( $old );
	}
	update_post_meta( $target->ID, '_nhh_jt_job', $job_id );
	update_post_meta( $target->ID, '_nhh_jt_merged', 1 );
	if ( function_exists( 'nhh_jt_order_gallery' ) ) {
		nhh_jt_order_gallery( $target->ID );
	}
	return sprintf( '%d site photos moved, %d page(s) retired', $moved, count( $others ) );
}

add_action(
	'init',
	static function () {
		$done = (array) get_option( 'nhh_project_merges', array() );
		foreach ( nhh_project_merges() as $job_id => $slug ) {
			if ( isset( $done[ $job_id ] ) ) {
				continue;
			}
			$report = nhh_project_merge( $job_id, $slug );
			if ( str_starts_with( $report, 'waiting' ) ) {
				continue; // Try again once the page exists (Tools > Import Projects).
			}
			$done[ $job_id ] = $report;
			update_option( 'nhh_project_merges', $done, false );
		}
	},
	30
);
