<?php
/**
 * Client portal: accounts, sign-in and page protection (0.6.45).
 *
 * - Clients are WordPress users with the "Client" role (nhh_client). They can't reach the
 *   dashboard, never see the admin bar, and land on the My Project page after signing in.
 * - Each client is linked to one or more JobTread job ids (user meta _nhh_portal_jobs) and has a
 *   state: active (full portal), warranty (read-only, after hand-off) or disabled (no sign-in).
 * - Sign-in on the My Project page: password, or a one-time email link (15 minutes, single use).
 *   The link form gives the same answer whether or not the email has an account. Five failed
 *   attempts from one address lock that address out for 15 minutes.
 * - The My Project page is noindex, kept out of the sitemap and never cached.
 * - The page is created once as a draft; Matt publishes it when the pilot starts.
 *
 * @package NHH_Core
 */

defined( 'ABSPATH' ) || exit;

const NHH_PORTAL_ROLE       = 'nhh_client';
const NHH_PORTAL_LINK_TTL   = 900;  // Email sign-in link lifetime, seconds.
const NHH_PORTAL_MAX_FAILS  = 5;
const NHH_PORTAL_LOCK_TIME  = 900;

/**
 * The Client role.
 */
add_action(
	'init',
	static function () {
		if ( ! get_role( NHH_PORTAL_ROLE ) ) {
			add_role( NHH_PORTAL_ROLE, 'Client', array( 'read' => true ) );
		}
	}
);

/**
 * Create the My Project page once, as a draft.
 */
add_action(
	'init',
	static function () {
		if ( get_option( 'nhh_portal_page_1' ) ) {
			return;
		}
		$existing = get_page_by_path( 'my-project' );
		$id       = $existing ? (int) $existing->ID : wp_insert_post(
			array(
				'post_type'    => 'page',
				'post_status'  => 'draft',
				'post_title'   => 'My Project',
				'post_name'    => 'my-project',
				'post_content' => "<!-- wp:shortcode -->\n[nhh_portal]\n<!-- /wp:shortcode -->",
				'meta_input'   => array( '_wp_page_template' => 'page-full', '_yoast_wpseo_meta-robots-noindex' => '1' ),
			)
		);
		if ( $id && ! is_wp_error( $id ) ) {
			update_option( 'nhh_portal_page_id', (int) $id );
			update_option( 'nhh_portal_page_1', 1 );
		}
	},
	20
);

function nhh_portal_page_id(): int {
	return (int) get_option( 'nhh_portal_page_id' );
}

function nhh_portal_url( array $args = array() ): string {
	$id  = nhh_portal_page_id();
	$url = $id ? get_permalink( $id ) : home_url( '/my-project/' );
	return $args ? add_query_arg( $args, $url ) : $url;
}

function nhh_portal_is_page(): bool {
	$id = nhh_portal_page_id();
	return $id && is_page( $id );
}

function nhh_portal_is_client( $user = null ): bool {
	$user = $user ? $user : wp_get_current_user();
	return $user instanceof WP_User && in_array( NHH_PORTAL_ROLE, (array) $user->roles, true );
}

/**
 * JobTread job ids linked to a client.
 */
function nhh_portal_user_jobs( int $user_id ): array {
	$jobs = get_user_meta( $user_id, '_nhh_portal_jobs', true );
	return array_values( array_filter( array_map( static fn( $j ) => preg_replace( '/[^A-Za-z0-9]/', '', (string) $j ), (array) $jobs ) ) );
}

function nhh_portal_user_state( int $user_id ): string {
	$s = (string) get_user_meta( $user_id, '_nhh_portal_state', true );
	return in_array( $s, array( 'active', 'warranty', 'disabled' ), true ) ? $s : 'active';
}

function nhh_portal_state_label( string $state ): string {
	return array( 'active' => 'Active', 'warranty' => 'Warranty (read-only)', 'disabled' => 'Turned off' )[ $state ] ?? 'Active';
}

/**
 * Per-job portal settings kept in WordPress (notes on or off, welcome note).
 */
function nhh_portal_job_settings( string $job_id ): array {
	$all = (array) get_option( 'nhh_portal_jobs', array() );
	return wp_parse_args( (array) ( $all[ $job_id ] ?? array() ), array( 'notes' => false, 'welcome' => '' ) );
}

function nhh_portal_save_job_settings( string $job_id, array $settings ): void {
	$all            = (array) get_option( 'nhh_portal_jobs', array() );
	$all[ $job_id ] = array(
		'notes'   => ! empty( $settings['notes'] ),
		'welcome' => sanitize_textarea_field( (string) ( $settings['welcome'] ?? '' ) ),
	);
	update_option( 'nhh_portal_jobs', $all, false );
}

/**
 * Keep clients out of the dashboard and hide the admin bar.
 */
add_action(
	'admin_init',
	static function () {
		if ( wp_doing_ajax() || ( defined( 'DOING_CRON' ) && DOING_CRON ) ) {
			return;
		}
		if ( nhh_portal_is_client() && ! current_user_can( 'edit_posts' ) ) {
			wp_safe_redirect( nhh_portal_url() );
			exit;
		}
	}
);

add_filter(
	'show_admin_bar',
	static function ( $show ) {
		return nhh_portal_is_client() ? false : $show;
	}
);

/**
 * Clients land on My Project after any sign-in, including after setting a password.
 */
add_filter(
	'login_redirect',
	static function ( $to, $requested, $user ) {
		return ( $user instanceof WP_User && nhh_portal_is_client( $user ) ) ? nhh_portal_url() : $to;
	},
	20,
	3
);

/**
 * Turned-off clients can't sign in.
 */
add_filter(
	'authenticate',
	static function ( $user ) {
		if ( $user instanceof WP_User && nhh_portal_is_client( $user ) && 'disabled' === nhh_portal_user_state( $user->ID ) ) {
			return new WP_Error( 'nhh_portal_disabled', 'This account has been turned off. Please call us at (704) 966-0510.' );
		}
		return $user;
	},
	99
);

/**
 * Record each client sign-in.
 */
add_action(
	'wp_login',
	static function ( $login, $user ) {
		if ( nhh_portal_is_client( $user ) ) {
			update_user_meta( $user->ID, '_nhh_portal_last_login', time() );
		}
	},
	10,
	2
);

/**
 * The portal page: no caching, no indexing.
 */
add_action(
	'template_redirect',
	static function () {
		if ( ! nhh_portal_is_page() ) {
			return;
		}
		if ( ! defined( 'DONOTCACHEPAGE' ) ) {
			define( 'DONOTCACHEPAGE', true );
		}
		nocache_headers();
		header( 'X-Robots-Tag: noindex, nofollow', true );
	},
	1
);

add_filter(
	'wp_robots',
	static function ( $robots ) {
		if ( nhh_portal_is_page() ) {
			$robots['noindex']  = true;
			$robots['nofollow'] = true;
		}
		return $robots;
	}
);

add_filter(
	'wpseo_robots',
	static function ( $robots ) {
		return nhh_portal_is_page() ? 'noindex, nofollow' : $robots;
	}
);

add_filter(
	'wpseo_exclude_from_sitemap_by_post_ids',
	static function ( $ids ) {
		$id = nhh_portal_page_id();
		return $id ? array_merge( (array) $ids, array( $id ) ) : $ids;
	}
);

/**
 * Lockout by IP address after repeated failures on the portal forms.
 */
function nhh_portal_ip_key(): string {
	$ip = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '';
	return 'nhh_portal_fail_' . md5( $ip . wp_salt( 'nonce' ) );
}

function nhh_portal_locked(): bool {
	return (int) get_transient( nhh_portal_ip_key() ) >= NHH_PORTAL_MAX_FAILS;
}

function nhh_portal_note_failure(): void {
	$k = nhh_portal_ip_key();
	set_transient( $k, (int) get_transient( $k ) + 1, NHH_PORTAL_LOCK_TIME );
}

/**
 * A one-time sign-in link for a client.
 */
function nhh_portal_make_link( WP_User $user ): string {
	$token = wp_generate_password( 40, false, false );
	update_user_meta(
		$user->ID,
		'_nhh_portal_link',
		array(
			'hash'    => wp_hash_password( $token ),
			'expires' => time() + NHH_PORTAL_LINK_TTL,
		)
	);
	return nhh_portal_url( array( 'nhh_link' => $user->ID . '.' . $token ) );
}

/**
 * Emails from the portal: short, plain, signed by the company.
 */
function nhh_portal_mail( string $to, string $subject, string $body ): bool {
	$body .= "\n\nNext Horizon Homes\n(704) 966-0510\n" . home_url( '/' );
	return (bool) wp_mail( $to, $subject, $body );
}

/**
 * Handle the sign-in forms and email links on the portal page.
 */
add_action(
	'template_redirect',
	static function () {
		if ( ! nhh_portal_is_page() ) {
			return;
		}

		// Email link.
		if ( isset( $_GET['nhh_link'] ) ) {
			$raw = sanitize_text_field( wp_unslash( $_GET['nhh_link'] ) );
			$ok  = false;
			if ( ! nhh_portal_locked() && preg_match( '/^(\d+)\.([A-Za-z0-9]{40})$/', $raw, $m ) ) {
				$user = get_user_by( 'id', (int) $m[1] );
				$data = $user ? (array) get_user_meta( $user->ID, '_nhh_portal_link', true ) : array();
				if ( $user && nhh_portal_is_client( $user ) && 'disabled' !== nhh_portal_user_state( $user->ID )
					&& ! empty( $data['hash'] ) && (int) ( $data['expires'] ?? 0 ) > time()
					&& wp_check_password( $m[2], $data['hash'] ) ) {
					delete_user_meta( $user->ID, '_nhh_portal_link' ); // Single use.
					wp_set_current_user( $user->ID );
					wp_set_auth_cookie( $user->ID, true );
					do_action( 'wp_login', $user->user_login, $user );
					$ok = true;
				}
			}
			if ( ! $ok ) {
				nhh_portal_note_failure();
			}
			wp_safe_redirect( nhh_portal_url( $ok ? array() : array( 'nhh_msg' => 'expired' ) ) );
			exit;
		}

		if ( 'POST' !== ( $_SERVER['REQUEST_METHOD'] ?? '' ) || empty( $_POST['nhh_portal_action'] ) ) {
			return;
		}
		$action = sanitize_key( wp_unslash( $_POST['nhh_portal_action'] ) );

		if ( 'signin' === $action ) {
			check_admin_referer( 'nhh_portal_signin' );
			if ( nhh_portal_locked() ) {
				wp_safe_redirect( nhh_portal_url( array( 'nhh_msg' => 'locked' ) ) );
				exit;
			}
			$user = wp_signon(
				array(
					'user_login'    => sanitize_text_field( wp_unslash( $_POST['email'] ?? '' ) ),
					'user_password' => (string) wp_unslash( $_POST['password'] ?? '' ), // phpcs:ignore WordPress.Security.ValidatedSanitizedInput
					'remember'      => ! empty( $_POST['remember'] ),
				),
				is_ssl()
			);
			if ( is_wp_error( $user ) ) {
				nhh_portal_note_failure();
				wp_safe_redirect( nhh_portal_url( array( 'nhh_msg' => 'nhh_portal_disabled' === $user->get_error_code() ? 'off' : 'bad' ) ) );
				exit;
			}
			wp_safe_redirect( nhh_portal_url() );
			exit;
		}

		if ( 'link' === $action ) {
			check_admin_referer( 'nhh_portal_link' );
			$email = sanitize_email( wp_unslash( $_POST['email'] ?? '' ) );
			$rk    = 'nhh_portal_linkreq_' . md5( strtolower( $email ) );
			$count = (int) get_transient( $rk );
			if ( ! nhh_portal_locked() && $count < 3 && is_email( $email ) ) {
				set_transient( $rk, $count + 1, NHH_PORTAL_LOCK_TIME );
				$user = get_user_by( 'email', $email );
				if ( $user && nhh_portal_is_client( $user ) && 'disabled' !== nhh_portal_user_state( $user->ID ) ) {
					nhh_portal_mail(
						$user->user_email,
						'Your sign-in link for My Project',
						"Hi {$user->first_name},\n\nUse this link to sign in to your project page. It works once and expires in 15 minutes:\n\n" . nhh_portal_make_link( $user ) . "\n\nIf you didn't ask for this, you can ignore this email."
					);
				}
			}
			// Same answer either way.
			wp_safe_redirect( nhh_portal_url( array( 'nhh_msg' => 'sent' ) ) );
			exit;
		}

		if ( 'signout' === $action ) {
			check_admin_referer( 'nhh_portal_signout' );
			wp_logout();
			wp_safe_redirect( nhh_portal_url( array( 'nhh_msg' => 'out' ) ) );
			exit;
		}
	},
	5
);

/**
 * The invitation: a set-your-password link, plus the email-link option.
 */
function nhh_portal_send_invite( WP_User $user ) {
	$key = get_password_reset_key( $user );
	if ( is_wp_error( $key ) ) {
		return $key;
	}
	$set = network_site_url( 'wp-login.php?action=rp&key=' . rawurlencode( $key ) . '&login=' . rawurlencode( $user->user_login ), 'login' );
	$ok  = nhh_portal_mail(
		$user->user_email,
		'Your project page with Next Horizon Homes',
		"Hi {$user->first_name},\n\nYour private project page is ready. It shows your schedule, photos from the job site, your files and your payments.\n\n"
		. "1. Set your password here:\n{$set}\n\n"
		. "2. Then sign in any time at:\n" . nhh_portal_url() . "\n\n"
		. "You can also sign in without a password: on the sign-in page, choose \"Email me a sign-in link\".\n\n"
		. 'Questions? Call us at (704) 966-0510.'
	);
	if ( $ok ) {
		update_user_meta( $user->ID, '_nhh_portal_invited', time() );
	}
	return $ok ? true : new WP_Error( 'nhh_portal_mail', 'The invitation email could not be sent. Check the site\'s email (SMTP) settings.' );
}
