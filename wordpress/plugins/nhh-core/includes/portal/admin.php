<?php
/**
 * Client portal: the "Client Portal" admin screen (0.6.45).
 *
 * Add a client (name, email, JobTread job), send or resend the invitation, change the state
 * (active / warranty read-only / turned off), see the last sign-in, preview a job as the
 * client sees it, set per-job options (show daily-log notes, welcome note) and refresh a
 * job's cached data.
 *
 * @package NHH_Core
 */

defined( 'ABSPATH' ) || exit;

add_action(
	'admin_menu',
	static function () {
		add_menu_page( 'Client Portal', 'Client Portal', 'manage_options', 'nhh-portal', 'nhh_portal_admin_page', 'dashicons-admin-home', 58 );
	}
);

/**
 * Open JobTread jobs for the job picker (name and id), cached for 10 minutes.
 */
function nhh_portal_open_jobs(): array {
	$cached = get_transient( 'nhh_portal_open_jobs' );
	if ( is_array( $cached ) ) {
		return $cached;
	}
	$org  = function_exists( 'nhh_jobtread_ids' ) ? nhh_jobtread_ids()['organization'] : NHH_JT_DEFAULT_ORG;
	$data = nhh_jt_api(
		array(
			'organization' => array(
				'$'    => array( 'id' => $org ),
				'jobs' => array(
					'$'     => array( 'where' => array( 'closedOn', null ), 'size' => 100, 'sortBy' => array( array( 'field' => 'name', 'order' => 'asc' ) ) ),
					'nodes' => array( 'id' => nhh_pv(), 'name' => nhh_pv() ),
				),
			),
		)
	);
	if ( is_wp_error( $data ) ) {
		return array();
	}
	$jobs = array();
	foreach ( (array) ( $data['organization']['jobs']['nodes'] ?? array() ) as $j ) {
		$jobs[ (string) $j['id'] ] = (string) $j['name'];
	}
	set_transient( 'nhh_portal_open_jobs', $jobs, NHH_PORTAL_CACHE );
	return $jobs;
}

function nhh_portal_admin_url( array $args = array() ): string {
	return add_query_arg( $args, admin_url( 'admin.php?page=nhh-portal' ) );
}

/**
 * Form posts from the screen.
 */
add_action(
	'admin_post_nhh_portal',
	static function () {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( 'Not allowed.' );
		}
		check_admin_referer( 'nhh_portal_admin' );
		$do  = sanitize_key( wp_unslash( $_POST['do'] ?? '' ) );
		$msg = '';

		if ( 'add' === $do ) {
			$email = sanitize_email( wp_unslash( $_POST['email'] ?? '' ) );
			$first = sanitize_text_field( wp_unslash( $_POST['first'] ?? '' ) );
			$last  = sanitize_text_field( wp_unslash( $_POST['last'] ?? '' ) );
			$job   = preg_replace( '/[^A-Za-z0-9]/', '', (string) wp_unslash( $_POST['job'] ?? '' ) );
			if ( ! is_email( $email ) || '' === $job || '' === $first ) {
				$msg = 'missing';
			} elseif ( email_exists( $email ) ) {
				$user = get_user_by( 'email', $email );
				if ( nhh_portal_is_client( $user ) ) {
					$jobs = array_unique( array_merge( nhh_portal_user_jobs( $user->ID ), array( $job ) ) );
					update_user_meta( $user->ID, '_nhh_portal_jobs', $jobs );
					$msg = 'linked';
				} else {
					$msg = 'staff';
				}
			} else {
				$id = wp_insert_user(
					array(
						'user_login'   => $email,
						'user_email'   => $email,
						'first_name'   => $first,
						'last_name'    => $last,
						'display_name' => trim( $first . ' ' . $last ),
						'user_pass'    => wp_generate_password( 32, true, true ),
						'role'         => NHH_PORTAL_ROLE,
					)
				);
				if ( is_wp_error( $id ) ) {
					$msg = 'failed';
				} else {
					update_user_meta( $id, '_nhh_portal_jobs', array( $job ) );
					update_user_meta( $id, '_nhh_portal_state', 'active' );
					$msg = 'added';
					if ( ! empty( $_POST['invite'] ) ) {
						$sent = nhh_portal_send_invite( get_user_by( 'id', $id ) );
						$msg  = true === $sent ? 'added_invited' : 'added_nomail';
					}
				}
			}
		}

		$uid  = absint( $_POST['user'] ?? 0 );
		$user = $uid ? get_user_by( 'id', $uid ) : null;
		if ( $user && nhh_portal_is_client( $user ) ) {
			if ( 'invite' === $do ) {
				$sent = nhh_portal_send_invite( $user );
				$msg  = true === $sent ? 'invited' : 'nomail';
			}
			if ( 'state' === $do ) {
				$state = sanitize_key( wp_unslash( $_POST['state'] ?? '' ) );
				if ( in_array( $state, array( 'active', 'warranty', 'disabled' ), true ) ) {
					update_user_meta( $user->ID, '_nhh_portal_state', $state );
					if ( 'disabled' === $state ) {
						WP_Session_Tokens::get_instance( $user->ID )->destroy_all(); // Signs them out everywhere.
					}
					$msg = 'saved';
				}
			}
			if ( 'unlink' === $do ) {
				$job  = preg_replace( '/[^A-Za-z0-9]/', '', (string) wp_unslash( $_POST['job'] ?? '' ) );
				$jobs = array_values( array_diff( nhh_portal_user_jobs( $user->ID ), array( $job ) ) );
				update_user_meta( $user->ID, '_nhh_portal_jobs', $jobs );
				$msg = 'saved';
			}
		}

		if ( 'job' === $do ) {
			$job = preg_replace( '/[^A-Za-z0-9]/', '', (string) wp_unslash( $_POST['job'] ?? '' ) );
			if ( '' !== $job ) {
				nhh_portal_save_job_settings(
					$job,
					array(
						'notes'   => ! empty( $_POST['notes'] ),
						'welcome' => wp_unslash( $_POST['welcome'] ?? '' ),
					)
				);
				$msg = 'saved';
			}
		}
		if ( 'refresh' === $do ) {
			$job = preg_replace( '/[^A-Za-z0-9]/', '', (string) wp_unslash( $_POST['job'] ?? '' ) );
			nhh_portal_forget( $job );
			delete_transient( 'nhh_portal_open_jobs' );
			$msg = 'refreshed';
		}

		wp_safe_redirect( nhh_portal_admin_url( array( 'msg' => $msg ) ) );
		exit;
	}
);

/**
 * A small form with one button.
 */
function nhh_portal_admin_button( string $do, string $label, array $fields = array(), string $class = 'button' ): string {
	$h  = '<form method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '" style="display:inline">';
	$h .= wp_nonce_field( 'nhh_portal_admin', '_wpnonce', true, false );
	$h .= '<input type="hidden" name="action" value="nhh_portal"><input type="hidden" name="do" value="' . esc_attr( $do ) . '">';
	foreach ( $fields as $k => $v ) {
		$h .= '<input type="hidden" name="' . esc_attr( $k ) . '" value="' . esc_attr( $v ) . '">';
	}
	return $h . '<button class="' . esc_attr( $class ) . '">' . esc_html( $label ) . '</button></form>';
}

function nhh_portal_admin_page(): void {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	$messages = array(
		'added'         => array( 'success', 'Client added. Send the invitation when you are ready.' ),
		'added_invited' => array( 'success', 'Client added and invitation sent.' ),
		'added_nomail'  => array( 'warning', 'Client added, but the invitation email could not be sent. Check the email (SMTP) settings, then use Send invitation.' ),
		'linked'        => array( 'success', 'That client already had an account; the job has been added to it.' ),
		'staff'         => array( 'error', 'That email belongs to a staff account. Use a different email for the client.' ),
		'missing'       => array( 'error', 'First name, a valid email and a job are needed.' ),
		'failed'        => array( 'error', 'The account could not be created.' ),
		'invited'       => array( 'success', 'Invitation sent.' ),
		'nomail'        => array( 'error', 'The invitation email could not be sent. Check the email (SMTP) settings.' ),
		'saved'         => array( 'success', 'Saved.' ),
		'refreshed'     => array( 'success', 'The job will be read fresh from JobTread on the next visit.' ),
	);
	$msg      = sanitize_key( wp_unslash( $_GET['msg'] ?? '' ) );
	$jobs     = nhh_portal_open_jobs();
	$clients  = get_users( array( 'role' => NHH_PORTAL_ROLE, 'orderby' => 'display_name' ) );
	$page_id  = nhh_portal_page_id();
	$has_key  = (bool) get_option( 'nhh_jobtread_key' );

	echo '<div class="wrap"><h1>Client Portal</h1>';
	if ( isset( $messages[ $msg ] ) ) {
		printf( '<div class="notice notice-%s"><p>%s</p></div>', esc_attr( $messages[ $msg ][0] ), esc_html( $messages[ $msg ][1] ) );
	}
	if ( ! $has_key ) {
		echo '<div class="notice notice-warning"><p>No JobTread key is saved (Settings → JobTread), so the portal can\'t read any job yet.</p></div>';
	}
	if ( $page_id && 'publish' !== get_post_status( $page_id ) ) {
		printf( '<div class="notice notice-info"><p>The <a href="%s">My Project page</a> is a draft. Publish it when you are ready for clients to sign in.</p></div>', esc_url( get_edit_post_link( $page_id ) ) );
	}

	// Clients.
	echo '<h2>Clients</h2><table class="widefat striped"><thead><tr><th>Client</th><th>Job</th><th>State</th><th>Invited</th><th>Last sign-in</th><th></th></tr></thead><tbody>';
	if ( ! $clients ) {
		echo '<tr><td colspan="6">No clients yet.</td></tr>';
	}
	$linked_jobs = array();
	foreach ( $clients as $c ) {
		$state = nhh_portal_user_state( $c->ID );
		$jl    = array();
		foreach ( nhh_portal_user_jobs( $c->ID ) as $j ) {
			$linked_jobs[ $j ] = true;
			$jl[]              = esc_html( $jobs[ $j ] ?? $j ) . ' ' . nhh_portal_admin_button( 'unlink', 'Remove', array( 'user' => $c->ID, 'job' => $j ), 'button-link' );
		}
		$inv  = (int) get_user_meta( $c->ID, '_nhh_portal_invited', true );
		$last = (int) get_user_meta( $c->ID, '_nhh_portal_last_login', true );
		$sel  = '<form method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '" style="display:inline-flex;gap:6px">' . wp_nonce_field( 'nhh_portal_admin', '_wpnonce', true, false )
			. '<input type="hidden" name="action" value="nhh_portal"><input type="hidden" name="do" value="state"><input type="hidden" name="user" value="' . (int) $c->ID . '"><select name="state">';
		foreach ( array( 'active', 'warranty', 'disabled' ) as $s ) {
			$sel .= '<option value="' . esc_attr( $s ) . '"' . selected( $state, $s, false ) . '>' . esc_html( nhh_portal_state_label( $s ) ) . '</option>';
		}
		$sel .= '</select><button class="button">Save</button></form>';
		printf(
			'<tr><td><strong>%s</strong><br>%s</td><td>%s</td><td>%s</td><td>%s</td><td>%s</td><td>%s</td></tr>',
			esc_html( $c->display_name ),
			esc_html( $c->user_email ),
			implode( '<br>', $jl ) ?: '—', // phpcs:ignore WordPress.Security.EscapeOutput
			$sel, // phpcs:ignore WordPress.Security.EscapeOutput
			$inv ? esc_html( wp_date( 'M j, Y', $inv ) ) : 'Not yet',
			$last ? esc_html( wp_date( 'M j, Y g:i a', $last ) ) : 'Never',
			nhh_portal_admin_button( 'invite', $inv ? 'Resend invitation' : 'Send invitation', array( 'user' => $c->ID ) ) // phpcs:ignore WordPress.Security.EscapeOutput
		);
	}
	echo '</tbody></table>';

	// Add a client.
	echo '<h2 style="margin-top:28px">Add a client</h2><form method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '">';
	wp_nonce_field( 'nhh_portal_admin' );
	echo '<input type="hidden" name="action" value="nhh_portal"><input type="hidden" name="do" value="add"><table class="form-table"><tbody>';
	echo '<tr><th><label for="nhh-first">First name</label></th><td><input id="nhh-first" name="first" class="regular-text" required></td></tr>';
	echo '<tr><th><label for="nhh-last">Last name</label></th><td><input id="nhh-last" name="last" class="regular-text"></td></tr>';
	echo '<tr><th><label for="nhh-email">Email</label></th><td><input id="nhh-email" name="email" type="email" class="regular-text" required><p class="description">Each person gets their own login, even on the same job.</p></td></tr>';
	echo '<tr><th><label for="nhh-job">JobTread job</label></th><td>';
	if ( $jobs ) {
		echo '<select id="nhh-job" name="job" required><option value="">Choose a job…</option>';
		foreach ( $jobs as $id => $name ) {
			echo '<option value="' . esc_attr( $id ) . '">' . esc_html( $name ) . '</option>';
		}
		echo '</select>';
	} else {
		echo '<input id="nhh-job" name="job" class="regular-text" placeholder="JobTread job id" required><p class="description">The job list could not be read from JobTread; paste the job id from its JobTread address.</p>';
	}
	echo '</td></tr><tr><th>Invitation</th><td><label><input type="checkbox" name="invite" value="1"> Send the invitation email now</label></td></tr></tbody></table>';
	submit_button( 'Add client' );
	echo '</form>';

	// Jobs with clients.
	if ( $linked_jobs ) {
		echo '<h2 style="margin-top:28px">Jobs in the portal</h2><table class="widefat striped"><thead><tr><th>Job</th><th>Options</th><th></th></tr></thead><tbody>';
		foreach ( array_keys( $linked_jobs ) as $j ) {
			$s = nhh_portal_job_settings( $j );
			echo '<tr><td><strong>' . esc_html( $jobs[ $j ] ?? $j ) . '</strong></td><td><form method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '">';
			wp_nonce_field( 'nhh_portal_admin' );
			echo '<input type="hidden" name="action" value="nhh_portal"><input type="hidden" name="do" value="job"><input type="hidden" name="job" value="' . esc_attr( $j ) . '">';
			echo '<p><label><input type="checkbox" name="notes" value="1"' . checked( $s['notes'], true, false ) . '> Show daily-log notes to the client (photos always show)</label></p>';
			echo '<p><label>Welcome note on the Overview (optional)<br><textarea name="welcome" rows="2" cols="60">' . esc_textarea( $s['welcome'] ) . '</textarea></label></p><button class="button">Save</button></form></td><td>';
			echo '<a class="button" href="' . esc_url( nhh_portal_url( array( 'nhh_preview' => $j ) ) ) . '" target="_blank">Preview as client</a> ';
			echo nhh_portal_admin_button( 'refresh', 'Refresh from JobTread', array( 'job' => $j ) ); // phpcs:ignore WordPress.Security.EscapeOutput
			echo '</td></tr>';
		}
		echo '</tbody></table>';
	}

	echo '<h2 style="margin-top:28px">How it works</h2><ul style="list-style:disc;padding-left:20px">'
		. '<li>Everything clients see is read from the job in JobTread. Shared files are the ones tagged <strong>Client</strong>. Every daily-log photo shows.</li>'
		. '<li>Team, utilities and warranty start date come from the job\'s custom fields in JobTread. Custom home vs. renovation comes from Job Type.</li>'
		. '<li>Lender draws: record each funded draw as a payment on the job in JobTread; put "Lender" or "Draw" in its description.</li>'
		. '<li>Warranty: when the home is handed off, set the client to Warranty (read-only). Requests go to the job\'s project manager as a to-do in JobTread.</li></ul></div>';
}
