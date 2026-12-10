<?php
/**
 * Client portal: warranty requests (0.6.45).
 *
 * Available once a client is set to Warranty (read-only). A request becomes a to-do on the job
 * in JobTread, assigned to the job's Project Manager, with the client's photos attached.
 *
 * Routing (Matt, Dec 9, 2026):
 * - Renovations (any Job Type other than "New Construction"): to NHH.
 * - Custom homes (Job Type "New Construction"): years 1–2 to NHH; structural issues from year 3
 *   go to PWSC, and NHH still gets the to-do as a copy. Years count from "Warranty Start Date".
 *   PWSC's own claim steps come from the warranty document (not yet supplied), so the page only
 *   says to follow the PWSC instructions in that document.
 *
 * Status shown back to the client: Received (to-do open), Scheduled (to-do has a date),
 * Resolved (to-do complete).
 *
 * @package NHH_Core
 */

defined( 'ABSPATH' ) || exit;

const NHH_WARRANTY_MAX_FILES = 5;
const NHH_WARRANTY_MAX_BYTES = 15728640; // 15 MB each.

function nhh_warranty_categories(): array {
	return array( 'Plumbing', 'Electrical', 'Heating & air', 'Roof, gutters & exterior', 'Windows & doors', 'Drywall & paint', 'Flooring & tile', 'Cabinets & countertops', 'Appliances', 'Structural (foundation, framing, roof structure)', 'Other' );
}

function nhh_warranty_is_custom_home( array $job ): bool {
	return 'new construction' === strtolower( trim( (string) ( $job['job_type'] ?? '' ) ) );
}

/**
 * Warranty year (1, 2, 3…) from the start date, or 0 when no date is set.
 */
function nhh_warranty_year( array $job ): int {
	$start = (string) ( $job['warranty'] ?? '' );
	if ( ! preg_match( '/^\d{4}-\d{2}-\d{2}/', $start ) ) {
		return 0;
	}
	$days = ( time() - strtotime( substr( $start, 0, 10 ) ) ) / DAY_IN_SECONDS;
	return $days < 0 ? 0 : (int) floor( $days / 365.25 ) + 1;
}

function nhh_warranty_goes_to_pwsc( array $job, string $category ): bool {
	return nhh_warranty_is_custom_home( $job ) && nhh_warranty_year( $job ) >= 3 && 0 === strpos( $category, 'Structural' );
}

/**
 * JobTread membership id for a staff member's name (Project Manager field value).
 */
function nhh_warranty_membership_for( string $name ): string {
	$name = trim( $name );
	if ( '' === $name ) {
		return '';
	}
	$map = get_transient( 'nhh_portal_memberships' );
	if ( ! is_array( $map ) ) {
		$org  = function_exists( 'nhh_jobtread_ids' ) ? nhh_jobtread_ids()['organization'] : NHH_JT_DEFAULT_ORG;
		$data = nhh_jt_api(
			array(
				'organization' => array(
					'$'           => array( 'id' => $org ),
					'memberships' => array(
						'$'     => array( 'size' => 100 ),
						'nodes' => array( 'id' => nhh_pv(), 'user' => array( 'name' => nhh_pv() ), 'role' => array( 'name' => nhh_pv() ) ),
					),
				),
			)
		);
		$map = array();
		if ( ! is_wp_error( $data ) ) {
			foreach ( (array) ( $data['organization']['memberships']['nodes'] ?? array() ) as $m ) {
				$role = (string) ( $m['role']['name'] ?? '' );
				if ( in_array( $role, array( 'Customer', 'Vendor' ), true ) ) {
					continue; // Staff only.
				}
				$map[ strtolower( (string) ( $m['user']['name'] ?? '' ) ) ] = (string) $m['id'];
			}
			set_transient( 'nhh_portal_memberships', $map, HOUR_IN_SECONDS );
		}
	}
	return (string) ( $map[ strtolower( $name ) ] ?? '' );
}

/**
 * Send one uploaded file to JobTread. Returns the upload request id or WP_Error.
 */
function nhh_warranty_upload( string $path, string $name, string $type ) {
	$org = function_exists( 'nhh_jobtread_ids' ) ? nhh_jobtread_ids()['organization'] : NHH_JT_DEFAULT_ORG;
	$req = nhh_jt_api(
		array(
			'createUploadRequest' => array(
				'$'                    => array( 'organizationId' => $org, 'size' => (int) filesize( $path ), 'type' => $type ),
				'createdUploadRequest' => array( 'id' => nhh_pv(), 'url' => nhh_pv(), 'method' => nhh_pv(), 'headers' => nhh_pv() ),
			),
		)
	);
	if ( is_wp_error( $req ) ) {
		return $req;
	}
	$up = (array) ( $req['createUploadRequest']['createdUploadRequest'] ?? array() );
	if ( empty( $up['id'] ) || empty( $up['url'] ) ) {
		return new WP_Error( 'nhh_warranty_upload', 'JobTread did not accept the upload.' );
	}
	$method = strtoupper( (string) ( $up['method'] ?? 'PUT' ) );
	if ( ! in_array( $method, array( 'PUT', 'POST' ), true ) ) {
		return new WP_Error( 'nhh_warranty_upload', 'Unexpected upload method from JobTread.' );
	}
	$headers = array();
	foreach ( (array) ( $up['headers'] ?? array() ) as $k => $v ) {
		if ( is_array( $v ) && isset( $v['name'], $v['value'] ) ) {
			$headers[ $v['name'] ] = $v['value'];
		} elseif ( is_string( $k ) ) {
			$headers[ $k ] = (string) $v;
		}
	}
	$put = wp_remote_request(
		(string) $up['url'],
		array(
			'method'  => $method,
			'headers' => $headers,
			'body'    => file_get_contents( $path ), // phpcs:ignore WordPress.WP.AlternativeFunctions
			'timeout' => 60,
		)
	);
	if ( is_wp_error( $put ) ) {
		return $put;
	}
	$code = (int) wp_remote_retrieve_response_code( $put );
	return ( $code >= 200 && $code < 300 ) ? (string) $up['id'] : new WP_Error( 'nhh_warranty_upload', 'Upload failed (HTTP ' . $code . ').' );
}

/**
 * Handle the warranty form.
 */
add_action(
	'template_redirect',
	static function () {
		if ( ! nhh_portal_is_page() || 'POST' !== ( $_SERVER['REQUEST_METHOD'] ?? '' ) || 'warranty' !== sanitize_key( wp_unslash( $_POST['nhh_portal_action'] ?? '' ) ) ) {
			return;
		}
		check_admin_referer( 'nhh_portal_warranty' );
		$user = wp_get_current_user();
		$job  = preg_replace( '/[^A-Za-z0-9]/', '', (string) wp_unslash( $_POST['job'] ?? '' ) );
		if ( ! nhh_portal_is_client( $user ) || 'warranty' !== nhh_portal_user_state( $user->ID ) || ! in_array( $job, nhh_portal_user_jobs( $user->ID ), true ) ) {
			wp_safe_redirect( nhh_portal_url() );
			exit;
		}
		$data = nhh_portal_job( $job );
		if ( is_wp_error( $data ) ) {
			wp_safe_redirect( nhh_portal_url( array( 'nhh_msg' => 'wfail', 'job' => $job ) ) . '#warranty' );
			exit;
		}

		$cat     = sanitize_text_field( wp_unslash( $_POST['category'] ?? '' ) );
		$cat     = in_array( $cat, nhh_warranty_categories(), true ) ? $cat : 'Other';
		$where   = sanitize_text_field( wp_unslash( $_POST['where'] ?? '' ) );
		$what    = sanitize_textarea_field( wp_unslash( $_POST['what'] ?? '' ) );
		$noticed = sanitize_text_field( wp_unslash( $_POST['noticed'] ?? '' ) );
		$times   = sanitize_text_field( wp_unslash( $_POST['times'] ?? '' ) );
		if ( '' === $what ) {
			wp_safe_redirect( nhh_portal_url( array( 'nhh_msg' => 'wmissing', 'job' => $job ) ) . '#warranty' );
			exit;
		}
		$pwsc = nhh_warranty_goes_to_pwsc( $data, $cat );

		// Photos and video.
		$files = array();
		if ( ! empty( $_FILES['photos']['name'] ) && is_array( $_FILES['photos']['name'] ) ) {
			$count = min( count( $_FILES['photos']['name'] ), NHH_WARRANTY_MAX_FILES );
			for ( $i = 0; $i < $count; $i++ ) {
				$tmp  = (string) ( $_FILES['photos']['tmp_name'][ $i ] ?? '' );
				$name = sanitize_file_name( (string) ( $_FILES['photos']['name'][ $i ] ?? '' ) );
				if ( '' === $tmp || ! is_uploaded_file( $tmp ) || (int) $_FILES['photos']['size'][ $i ] > NHH_WARRANTY_MAX_BYTES ) {
					continue;
				}
				$check = wp_check_filetype_and_ext( $tmp, $name );
				$type  = (string) ( $check['type'] ?? '' );
				if ( ! preg_match( '#^(image|video)/#', $type ) ) {
					continue;
				}
				$id = nhh_warranty_upload( $tmp, $name, $type );
				if ( ! is_wp_error( $id ) ) {
					$files[] = array( 'name' => $name, 'uploadRequestId' => $id );
				}
			}
		}

		$who  = trim( $user->first_name . ' ' . $user->last_name );
		$desc = "Warranty request from the client portal ({$who}).\n\n"
			. "Category: {$cat}\nWhere: {$where}\nFirst noticed: {$noticed}\nBest times to visit: {$times}\n\n{$what}"
			. ( $pwsc ? "\n\nThis is a structural item in warranty year " . nhh_warranty_year( $data ) . ': the client was directed to file it with PWSC. This to-do is NHH\'s copy.' : '' );
		$pm   = nhh_warranty_membership_for( (string) ( $data['team']['Project manager'] ?? '' ) );
		$args = array(
			'targetType'  => 'job',
			'targetId'    => $job,
			'isToDo'      => true,
			'name'        => mb_strimwidth( ( $pwsc ? 'Warranty (PWSC copy): ' : 'Warranty: ' ) . $cat . ( '' !== $where ? ' – ' . $where : '' ), 0, 120, '…' ),
			'description' => mb_substr( $desc, 0, 4000 ),
			'files'       => $files,
		);
		if ( '' !== $pm ) {
			$args['assignedMembershipIds'] = array( $pm );
		}
		$res = nhh_jt_api( array( 'createTask' => array( '$' => $args, 'createdTask' => array( 'id' => nhh_pv() ) ) ) );
		if ( is_wp_error( $res ) || empty( $res['createTask']['createdTask']['id'] ) ) {
			wp_safe_redirect( nhh_portal_url( array( 'nhh_msg' => 'wfail', 'job' => $job ) ) . '#warranty' );
			exit;
		}
		$reqs   = (array) get_user_meta( $user->ID, '_nhh_portal_requests', true );
		$reqs[] = array(
			'task'  => (string) $res['createTask']['createdTask']['id'],
			'job'   => $job,
			'title' => $cat . ( '' !== $where ? ' – ' . $where : '' ),
			'date'  => wp_date( 'Y-m-d' ),
			'pwsc'  => $pwsc,
		);
		update_user_meta( $user->ID, '_nhh_portal_requests', $reqs );
		delete_transient( 'nhh_portal_req_' . $user->ID );
		wp_safe_redirect( nhh_portal_url( array( 'nhh_msg' => $pwsc ? 'wpwsc' : 'wsent', 'job' => $job ) ) . '#warranty' );
		exit;
	},
	6
);

/**
 * A client's requests for one job with their current status from JobTread.
 */
function nhh_warranty_requests( int $user_id, string $job ): array {
	$reqs = array_values( array_filter( (array) get_user_meta( $user_id, '_nhh_portal_requests', true ), static fn( $r ) => ( $r['job'] ?? '' ) === $job ) );
	if ( ! $reqs ) {
		return array();
	}
	$status = get_transient( 'nhh_portal_req_' . $user_id );
	if ( ! is_array( $status ) ) {
		$status = array();
		$ids    = array_column( $reqs, 'task' );
		$data   = nhh_jt_api(
			array(
				'job' => array(
					'$'     => array( 'id' => $job ),
					'tasks' => array(
						'$'     => array( 'where' => array( 'and' => array( array( 'isToDo', true ), array( 'id', 'in', $ids ) ) ), 'size' => 100 ),
						'nodes' => array( 'id' => nhh_pv(), 'progress' => nhh_pv(), 'startDate' => nhh_pv() ),
					),
				),
			)
		);
		if ( ! is_wp_error( $data ) ) {
			foreach ( (array) ( $data['job']['tasks']['nodes'] ?? array() ) as $t ) {
				$status[ (string) $t['id'] ] = ( (float) ( $t['progress'] ?? 0 ) >= 1 ) ? 'Resolved' : ( ! empty( $t['startDate'] ) ? 'Scheduled for ' . wp_date( 'M j', strtotime( $t['startDate'] ) ) : 'Received' );
			}
			set_transient( 'nhh_portal_req_' . $user_id, $status, NHH_PORTAL_CACHE );
		}
	}
	foreach ( $reqs as &$r ) {
		$r['status'] = $status[ $r['task'] ] ?? 'Received';
	}
	return array_reverse( $reqs );
}
