<?php
/**
 * Client portal: the My Project page, [nhh_portal] (0.6.45).
 *
 * Signed out: the sign-in form (password or email link). Signed in as a client: their job,
 * in tabs. Staff with manage_options can preview any job with ?nhh_preview=<job id>.
 * In the warranty (read-only) state the Selections tab and walkthrough invitations are
 * hidden, and the Warranty tab takes requests.
 *
 * @package NHH_Core
 */

defined( 'ABSPATH' ) || exit;

add_shortcode( 'nhh_portal', 'nhh_portal_render' );

add_action(
	'wp_enqueue_scripts',
	static function () {
		if ( ! nhh_portal_is_page() ) {
			return;
		}
		wp_enqueue_style( 'nhh-portal', NHH_CORE_URL . 'assets/portal.css', array(), NHH_CORE_VERSION );
		wp_enqueue_script( 'nhh-portal', NHH_CORE_URL . 'assets/portal.js', array(), NHH_CORE_VERSION, true );
	}
);

function nhh_pf_date( string $ymd, string $fmt = 'M j, Y' ): string {
	$t = strtotime( substr( $ymd, 0, 10 ) );
	return $t ? wp_date( $fmt, $t, new DateTimeZone( 'UTC' ) ) : '';
}

function nhh_pf_money( float $n ): string {
	return '$' . number_format( $n, 2 );
}

function nhh_pf_phone( string $p ): string {
	$d = preg_replace( '/\D/', '', $p );
	if ( 11 === strlen( $d ) && '1' === $d[0] ) {
		$d = substr( $d, 1 );
	}
	return 10 === strlen( $d ) ? sprintf( '(%s) %s-%s', substr( $d, 0, 3 ), substr( $d, 3, 3 ), substr( $d, 6 ) ) : $p;
}

function nhh_pf_tel( string $p ): string {
	$d = preg_replace( '/\D/', '', $p );
	return '' === $d ? '' : '<a href="tel:+' . esc_attr( 10 === strlen( $d ) ? '1' . $d : $d ) . '">' . esc_html( nhh_pf_phone( $p ) ) . '</a>';
}

/**
 * Seven-day forecast from the National Weather Service for the job's area. Cached an hour.
 */
function nhh_portal_weather( $lat, $lon ): array {
	if ( null === $lat || null === $lon ) {
		return array();
	}
	$key = 'nhh_portal_wx_' . md5( $lat . ',' . $lon );
	$c   = get_transient( $key );
	if ( is_array( $c ) ) {
		return $c;
	}
	$ua   = array( 'headers' => array( 'User-Agent' => 'NextHorizonHomes-ClientPortal (' . home_url( '/' ) . ')', 'Accept' => 'application/geo+json' ), 'timeout' => 10 );
	$pt   = wp_remote_get( 'https://api.weather.gov/points/' . rawurlencode( (string) $lat ) . ',' . rawurlencode( (string) $lon ), $ua );
	$url  = is_wp_error( $pt ) ? '' : (string) ( json_decode( wp_remote_retrieve_body( $pt ), true )['properties']['forecast'] ?? '' );
	$days = array();
	if ( '' !== $url ) {
		$fc = wp_remote_get( $url, $ua );
		if ( ! is_wp_error( $fc ) ) {
			foreach ( (array) ( json_decode( wp_remote_retrieve_body( $fc ), true )['properties']['periods'] ?? array() ) as $p ) {
				if ( empty( $p['isDaytime'] ) ) {
					continue;
				}
				$days[] = array(
					'name' => (string) $p['name'],
					'date' => substr( (string) $p['startTime'], 0, 10 ),
					'temp' => (int) $p['temperature'],
					'text' => (string) $p['shortForecast'],
					'rain' => (int) ( $p['probabilityOfPrecipitation']['value'] ?? 0 ),
					'wind' => (string) ( $p['windSpeed'] ?? '' ),
				);
				if ( count( $days ) >= 7 ) {
					break;
				}
			}
		}
	}
	set_transient( $key, $days, $days ? HOUR_IN_SECONDS : 10 * MINUTE_IN_SECONDS );
	return $days;
}

/**
 * Messages after a form or link.
 */
function nhh_portal_message(): string {
	$m    = sanitize_key( wp_unslash( $_GET['nhh_msg'] ?? '' ) );
	$list = array(
		'bad'      => array( 'error', 'That email and password don\'t match. Try again, or email yourself a sign-in link.' ),
		'locked'   => array( 'error', 'Too many attempts. Please wait 15 minutes, or call us at (704) 966-0510.' ),
		'off'      => array( 'error', 'This account has been turned off. Please call us at (704) 966-0510.' ),
		'sent'     => array( 'ok', 'If that email has a project account, a sign-in link is on its way. It works once and expires in 15 minutes.' ),
		'expired'  => array( 'error', 'That sign-in link has expired or was already used. Ask for a new one below.' ),
		'out'      => array( 'ok', 'You\'re signed out.' ),
		'wsent'    => array( 'ok', 'Thank you. Your warranty request was sent to your project manager. You can follow it below.' ),
		'wpwsc'    => array( 'ok', 'Thank you. We\'ve noted your request. Structural items in this part of your warranty are handled by PWSC: please also file it with them, following the instructions in your warranty document.' ),
		'wmissing' => array( 'error', 'Please tell us what\'s happening.' ),
		'wfail'    => array( 'error', 'Your request couldn\'t be sent just now. Please try again, or call us at (704) 966-0510.' ),
	);
	if ( ! isset( $list[ $m ] ) ) {
		return '';
	}
	return '<div class="nhh-p-msg nhh-p-msg--' . esc_attr( $list[ $m ][0] ) . '" role="status">' . esc_html( $list[ $m ][1] ) . '</div>';
}

function nhh_portal_render(): string {
	if ( ! nhh_portal_is_page() || is_admin() ) {
		return '';
	}
	$user = wp_get_current_user();

	// Staff preview.
	$preview = sanitize_text_field( wp_unslash( $_GET['nhh_preview'] ?? '' ) );
	if ( '' !== $preview && current_user_can( 'manage_options' ) ) {
		return nhh_portal_render_job( preg_replace( '/[^A-Za-z0-9]/', '', $preview ), 'active', 'Preview (staff only)', 0 );
	}

	if ( ! $user->exists() ) {
		return nhh_portal_render_signin();
	}
	if ( ! nhh_portal_is_client( $user ) ) {
		return '<div class="nhh-p"><p>You are signed in as staff. To see a client\'s page, use <strong>Preview as client</strong> on the <a href="' . esc_url( admin_url( 'admin.php?page=nhh-portal' ) ) . '">Client Portal</a> screen.</p></div>';
	}
	$jobs = nhh_portal_user_jobs( $user->ID );
	if ( ! $jobs ) {
		return '<div class="nhh-p">' . nhh_portal_signout_bar( $user ) . '<p>Your project page isn\'t set up yet. Please call us at (704) 966-0510.</p></div>';
	}
	$job = sanitize_text_field( wp_unslash( $_GET['job'] ?? '' ) );
	$job = in_array( $job, $jobs, true ) ? $job : $jobs[0];
	return nhh_portal_render_job( $job, nhh_portal_user_state( $user->ID ), '', $user->ID, $jobs );
}

function nhh_portal_signout_bar( WP_User $user ): string {
	return '<div class="nhh-p-bar"><span>Signed in as <strong>' . esc_html( $user->display_name ) . '</strong></span><form method="post">'
		. wp_nonce_field( 'nhh_portal_signout', '_wpnonce', true, false )
		. '<input type="hidden" name="nhh_portal_action" value="signout"><button class="nhh-p-link" type="submit">Sign out</button></form></div>';
}

function nhh_portal_render_signin(): string {
	$h  = '<div class="nhh-p nhh-p-signin">' . nhh_portal_message();
	$h .= '<p class="nhh-p-eyebrow">My Project</p><h1 class="nhh-p-h1">Sign in to your project</h1>';
	$h .= '<p class="nhh-p-sub">Your schedule, job-site photos, files and payments, in one private place.</p><div class="nhh-p-two">';
	$h .= '<form method="post" class="nhh-p-card"><h2>Sign in with your password</h2>' . wp_nonce_field( 'nhh_portal_signin', '_wpnonce', true, false )
		. '<input type="hidden" name="nhh_portal_action" value="signin">'
		. '<label class="nhh-p-field">Email<input type="email" name="email" autocomplete="username" required></label>'
		. '<label class="nhh-p-field">Password<input type="password" name="password" autocomplete="current-password" required></label>'
		. '<label class="nhh-p-check"><input type="checkbox" name="remember" value="1" checked> Keep me signed in on this device</label>'
		. '<button class="nhh-p-btn" type="submit">Sign in</button>'
		. '<p class="nhh-p-note"><a href="' . esc_url( wp_lostpassword_url( nhh_portal_url() ) ) . '">Forgot your password?</a></p></form>';
	$h .= '<form method="post" class="nhh-p-card"><h2>Or get a sign-in link by email</h2>' . wp_nonce_field( 'nhh_portal_link', '_wpnonce', true, false )
		. '<input type="hidden" name="nhh_portal_action" value="link">'
		. '<p class="nhh-p-note">No password needed. We\'ll email you a link that signs you in once and expires in 15 minutes.</p>'
		. '<label class="nhh-p-field">Email<input type="email" name="email" autocomplete="email" required></label>'
		. '<button class="nhh-p-btn nhh-p-btn--o" type="submit">Email me a sign-in link</button></form>';
	$h .= '</div><p class="nhh-p-note">Project pages are for Next Horizon Homes clients. Need access? Call us at <a href="tel:+17049660510">(704) 966-0510</a>.</p></div>';
	return $h;
}

/**
 * One job, all tabs.
 */
function nhh_portal_render_job( string $job_id, string $state, string $banner, int $user_id, array $all_jobs = array() ): string {
	$d = nhh_portal_job( $job_id );
	$h = '<div class="nhh-p">';
	if ( $user_id ) {
		$h .= nhh_portal_signout_bar( get_user_by( 'id', $user_id ) );
	}
	if ( '' !== $banner ) {
		$h .= '<div class="nhh-p-msg nhh-p-msg--warn">' . esc_html( $banner ) . ( 'warranty' === $state ? '' : ' · <a href="' . esc_url( add_query_arg( 'nhh_state', 'warranty' ) ) . '">see the warranty view</a>' ) . '</div>';
	}
	$h .= nhh_portal_message();
	if ( is_wp_error( $d ) ) {
		return $h . '<div class="nhh-p-card"><h2>We couldn\'t load your project just now</h2><p>Please try again in a few minutes, or call us at <a href="tel:+17049660510">(704) 966-0510</a>.</p>'
			. ( current_user_can( 'manage_options' ) ? '<p class="nhh-p-note">Staff only: ' . esc_html( $d->get_error_message() ) . '</p>' : '' ) . '</div></div>';
	}
	if ( current_user_can( 'manage_options' ) && 'warranty' === sanitize_key( wp_unslash( $_GET['nhh_state'] ?? '' ) ) ) {
		$state = 'warranty';
	}
	$ro       = 'warranty' === $state;
	$settings = nhh_portal_job_settings( $job_id );
	$today    = wp_date( 'Y-m-d' );

	// Header.
	if ( count( $all_jobs ) > 1 ) {
		$h .= '<nav class="nhh-p-jobs" aria-label="Your projects">';
		foreach ( $all_jobs as $j ) {
			$jd  = nhh_portal_job( $j );
			$h  .= '<a href="' . esc_url( nhh_portal_url( array( 'job' => $j ) ) ) . '"' . ( $j === $job_id ? ' aria-current="page"' : '' ) . '>' . esc_html( is_wp_error( $jd ) ? 'Project' : $jd['name'] ) . '</a>';
		}
		$h .= '</nav>';
	}
	$latest = $d['logs'][0] ?? null;
	$h .= '<p class="nhh-p-eyebrow">My Project · Private to you</p><h1 class="nhh-p-h1">' . esc_html( $d['name'] ) . '</h1>';
	$sub = array_filter( array( $d['town'], 'Updated ' . wp_date( 'F j, Y g:i a', $d['fetched'] ), ( ! $ro && $d['finish'] ) ? 'Target completion ' . nhh_pf_date( $d['finish'], 'F Y' ) : '' ) );
	$h .= '<p class="nhh-p-sub">' . esc_html( implode( ' · ', $sub ) ) . '</p>';

	$next_phase = '';
	foreach ( $d['phases'] as $p ) {
		if ( 'next' === $p['state'] ) {
			$next_phase = $p['name'] . ' · ' . nhh_pf_date( $p['start'], 'M j' );
			break;
		}
	}
	$next_walk = '';
	foreach ( $d['walks'] as $w ) {
		if ( ! $w['done'] && $w['date'] >= $today ) {
			$next_walk = $w['name'] . ' · ' . nhh_pf_date( $w['date'], 'M j' );
			break;
		}
	}
	$stats = $ro
		? array( array( 'Warranty', 'Status' ), array( $d['warranty'] ? nhh_pf_date( $d['warranty'] ) : 'Date to come', 'Warranty start' ) )
		: array_filter(
			array(
				$d['current'] ? array( $d['current'], 'Current phase' ) : null,
				$latest ? array( nhh_pf_date( $latest['date'], 'M j' ), 'Latest update' ) : null,
				$next_phase ? array( $next_phase, 'Next phase' ) : null,
				$next_walk ? array( $next_walk, 'Your next walkthrough' ) : null,
			)
		);
	if ( $stats ) {
		$h .= '<div class="nhh-p-stats">';
		$i  = 0;
		foreach ( $stats as $s ) {
			$h .= '<div class="nhh-p-stat' . ( 0 === $i++ ? ' is-hl' : '' ) . '"><div class="v">' . esc_html( $s[0] ) . '</div><div class="l">' . esc_html( $s[1] ) . '</div></div>';
		}
		$h .= '</div>';
	}

	$tabs = array(
		'overview' => 'Overview',
		'updates'  => 'Updates & photos',
		'schedule' => 'Schedule',
		'selections' => 'Selections',
		'files'    => 'Files',
		'payments' => 'Payments',
		'warranty' => 'Warranty',
		'contacts' => 'Contacts',
	);
	if ( $ro || ! $d['selections'] ) {
		unset( $tabs['selections'] );
	}
	$h .= '<nav class="nhh-p-tabs" role="tablist">';
	$first = true;
	foreach ( $tabs as $k => $label ) {
		$h    .= '<a role="tab" href="#' . esc_attr( $k ) . '" data-tab="' . esc_attr( $k ) . '" aria-selected="' . ( $first ? 'true' : 'false' ) . '">' . esc_html( $label ) . '</a>';
		$first = false;
	}
	$h .= '</nav>';

	if ( $d['phases'] ) {
		$h .= '<ol class="nhh-p-phasebar">';
		foreach ( $d['phases'] as $p ) {
			$h .= '<li class="is-' . esc_attr( $p['state'] ) . '"><span class="dot"></span><span class="lbl">' . esc_html( $p['name'] ) . '</span></li>';
		}
		$h .= '</ol>';
	}

	$h .= '<div class="nhh-p-panes">';

	// Overview.
	$o = '';
	if ( '' !== $settings['welcome'] ) {
		$o .= '<div class="nhh-p-card nhh-p-welcome"><p>' . nl2br( esc_html( $settings['welcome'] ) ) . '</p></div>';
	}
	$o  .= '<div class="nhh-p-two">' . nhh_portal_pay_summary( $d, true ) . nhh_portal_files_card( $d, 6, true ) . '</div>';
	if ( ! $ro ) {
		$o .= nhh_portal_weather_card( $d );
	}
	$o .= '<div class="nhh-p-two">';
	if ( $latest ) {
		$o .= '<div class="nhh-p-card"><h2>Latest from the job site</h2>' . nhh_portal_log_html( $latest, $settings['notes'], 4 ) . '<a class="nhh-p-btn nhh-p-btn--o" href="#updates" data-go="updates">All updates and photos</a></div>';
	}
	if ( ! $ro ) {
		$o .= '<div class="nhh-p-card"><h2>Coming up</h2>' . nhh_portal_rows( array_slice( $d['upcoming'], 0, 5 ), 'date' ) . '<p class="nhh-p-note">Dates can move with weather, inspections and deliveries.</p><a class="nhh-p-btn nhh-p-btn--o" href="#schedule" data-go="schedule">Full schedule</a></div>';
	} else {
		$o .= '<div class="nhh-p-card"><h2>Need something fixed?</h2><p>Send a warranty request with photos, and follow it here.</p><a class="nhh-p-btn" href="#warranty" data-go="warranty">Warranty requests</a></div>';
	}
	$o .= '</div>';
	$h .= nhh_portal_pane( 'overview', $o, true );

	// Updates.
	$u = '<div class="nhh-p-card"><h2>Updates &amp; photos</h2>';
	if ( ! $d['logs'] ) {
		$u .= '<p>No updates yet.</p>';
	}
	$u .= '<ol class="nhh-p-timeline">';
	foreach ( $d['logs'] as $l ) {
		if ( ! $l['photos'] && ( ! $settings['notes'] || '' === $l['notes'] ) ) {
			continue;
		}
		$u .= '<li>' . nhh_portal_log_html( $l, $settings['notes'], 12 ) . '</li>';
	}
	$u .= '</ol></div>';
	$h .= nhh_portal_pane( 'updates', $u );

	// Schedule.
	$s = '';
	if ( $d['phases'] ) {
		$s .= '<div class="nhh-p-phases">';
		foreach ( $d['phases'] as $p ) {
			$lab = array( 'done' => 'Complete', 'now' => 'In progress', 'next' => 'Upcoming' )[ $p['state'] ];
			$pct = 'done' === $p['state'] ? 100 : (int) round( $p['progress'] * 100 );
			$s  .= '<div class="nhh-p-phase is-' . esc_attr( $p['state'] ) . '"><div class="n">' . esc_html( $p['name'] ) . '</div><div class="t">' . esc_html( nhh_pf_date( $p['start'], 'M j' ) . ' – ' . nhh_pf_date( $p['end'] ) ) . '</div><div class="bar"><i style="width:' . $pct . '%"></i></div><span class="nhh-p-tag is-' . esc_attr( $p['state'] ) . '">' . esc_html( $lab ) . '</span></div>';
		}
		$s .= '</div>';
	}
	$s .= '<div class="nhh-p-two"><div class="nhh-p-card"><h2>' . ( $ro ? 'Schedule' : 'Next few weeks' ) . '</h2>' . ( $ro ? '<p>Your home was completed' . ( $d['finish'] ? ' in ' . esc_html( nhh_pf_date( $d['finish'], 'F Y' ) ) : '' ) . '.</p>' : nhh_portal_rows( $d['upcoming'], 'date' ) . '<p class="nhh-p-note">Dates can move with weather, inspections and deliveries.</p>' ) . '</div>';
	if ( $d['walks'] && ! $ro ) {
		$s .= '<div class="nhh-p-card"><h2>Your walkthroughs</h2><table class="nhh-p-table">';
		foreach ( $d['walks'] as $w ) {
			$s .= '<tr><td>' . esc_html( $w['name'] ) . '</td><td class="r"><span class="nhh-p-tag is-' . ( $w['done'] ? 'done' : 'you' ) . '">' . ( $w['done'] ? 'Done' : 'You\'re invited' ) . '</span> ' . esc_html( nhh_pf_date( $w['date'] ) ) . '</td></tr>';
		}
		$s .= '</table><p class="nhh-p-note">We\'ll confirm each walkthrough with you ahead of time.</p></div>';
	}
	$s .= '</div>';
	$h .= nhh_portal_pane( 'schedule', $s );

	// Selections.
	if ( isset( $tabs['selections'] ) ) {
		$sl = '<div class="nhh-p-card"><h2>Your selections</h2><table class="nhh-p-table">';
		foreach ( $d['selections'] as $x ) {
			$late = ! $x['done'] && $x['due'] && $x['due'] < $today;
			$tag  = $x['done'] ? '<span class="nhh-p-tag is-done">Done</span>' : ( $late ? '<span class="nhh-p-tag is-open">Past due</span>' : '<span class="nhh-p-tag is-next">Due</span>' );
			$sl  .= '<tr><td>' . esc_html( $x['name'] ) . '</td><td class="r">' . $tag . ' ' . esc_html( nhh_pf_date( $x['due'] ) ) . '</td></tr>';
		}
		$sl .= '</table><p class="nhh-p-note">Questions about a selection? Call your project manager.</p></div>';
		$h  .= nhh_portal_pane( 'selections', $sl );
	}

	// Files.
	$h .= nhh_portal_pane( 'files', nhh_portal_files_card( $d, 0, false ) );

	// Payments.
	$pm  = nhh_portal_pay_summary( $d, false );
	$pm .= '<div class="nhh-p-two"><div class="nhh-p-card"><h2>Payments received</h2>';
	if ( $d['paid'] ) {
		$pm .= '<table class="nhh-p-table">';
		foreach ( $d['paid'] as $p ) {
			$pm .= '<tr><td>' . esc_html( $p['label'] ) . ( $p['lender'] ? '<br><span class="nhh-p-note">Paid by your lender</span>' : '' ) . '</td><td class="r">' . esc_html( nhh_pf_money( $p['amount'] ) ) . '<br><span class="nhh-p-note">' . esc_html( nhh_pf_date( $p['date'] ) ) . '</span></td></tr>';
		}
		$pm .= '</table>';
	} else {
		$pm .= '<p>No payments recorded yet.</p>';
	}
	$pm .= '</div><div class="nhh-p-card"><h2>Due</h2>';
	if ( $d['due'] ) {
		$pm .= '<table class="nhh-p-table">';
		foreach ( $d['due'] as $x ) {
			$pm .= '<tr><td>' . esc_html( $x['label'] ) . '</td><td class="r">' . esc_html( nhh_pf_money( $x['amount'] ) ) . '<br><span class="nhh-p-note">' . esc_html( $x['due'] ? 'Due ' . nhh_pf_date( $x['due'] ) : 'Due date to come' ) . '</span></td></tr>';
		}
		$pm .= '</table><p class="nhh-p-note">Pay with the secure link in your invoice email, or call us with any questions.</p>';
	} else {
		$pm .= '<p>Nothing is due right now.</p>';
	}
	$pm .= '</div></div>';
	$h  .= nhh_portal_pane( 'payments', $pm );

	// Warranty.
	$h .= nhh_portal_pane( 'warranty', nhh_portal_warranty_pane( $d, $ro, $user_id ) );

	// Contacts.
	$c = '<div class="nhh-p-two"><div><div class="nhh-p-card"><h2>Your Next Horizon Homes team</h2><table class="nhh-p-table">';
	foreach ( $d['team'] as $role => $name ) {
		$c .= '<tr><td><strong>' . esc_html( $role ) . '</strong><br><span class="nhh-p-note">' . esc_html( $name ) . '</span></td><td class="r"><a href="tel:+17049660510">(704) 966-0510</a></td></tr>';
	}
	$c .= '<tr><td><strong>Office</strong><br><span class="nhh-p-note">Next Horizon Homes</span></td><td class="r"><a href="tel:+17049660510">(704) 966-0510</a></td></tr></table></div>';
	$util = array_filter( $d['utilities'] );
	if ( $util ) {
		$c .= '<div class="nhh-p-card"><h2>Utility providers</h2><table class="nhh-p-table">';
		foreach ( $util as $k => $v ) {
			$c .= '<tr><td><strong>' . esc_html( $k ) . '</strong></td><td class="r">' . esc_html( $v ) . '</td></tr>';
		}
		$c .= '</table></div>';
	}
	$c .= '</div><div class="nhh-p-card"><h2>Key trades on your home</h2>';
	if ( $d['trades'] ) {
		$c .= '<table class="nhh-p-table">';
		foreach ( $d['trades'] as $t ) {
			$c .= '<tr><td><strong>' . esc_html( $t['role'] ) . '</strong><br><span class="nhh-p-note">' . esc_html( $t['name'] ) . '</span></td><td class="r">' . nhh_pf_tel( $t['phone'] ) . '</td></tr>';
		}
		$c .= '</table>';
	} else {
		$c .= '<p>We\'ll list your plumber, electrician and HVAC company here once they\'re on your job.</p>';
	}
	$c .= '<p class="nhh-p-note">For a warranty issue, send a request on the Warranty tab first so it\'s covered. Call a trade directly for routine service or work outside the warranty.</p></div></div>';
	$h .= nhh_portal_pane( 'contacts', $c );

	$h .= '</div></div>';
	return $h;
}

function nhh_portal_pane( string $id, string $html, bool $on = false ): string {
	return '<section class="nhh-p-pane' . ( $on ? ' is-on' : '' ) . '" id="' . esc_attr( $id ) . '" role="tabpanel">' . $html . '</section>';
}

function nhh_portal_rows( array $rows, string $date_key ): string {
	if ( ! $rows ) {
		return '<p>Nothing scheduled.</p>';
	}
	$h = '<table class="nhh-p-table">';
	foreach ( $rows as $r ) {
		$h .= '<tr><td>' . esc_html( $r['name'] ) . '</td><td class="r">' . esc_html( nhh_pf_date( $r[ $date_key ] ) ) . '</td></tr>';
	}
	return $h . '</table>';
}

function nhh_portal_log_html( array $l, bool $notes, int $max ): string {
	$h = '<div class="nhh-p-log"><div class="d">' . esc_html( nhh_pf_date( $l['date'], 'l, F j, Y' ) ) . '</div>';
	if ( $notes && '' !== $l['notes'] ) {
		$h .= '<p>' . nl2br( esc_html( $l['notes'] ) ) . '</p>';
	}
	if ( $l['photos'] ) {
		$h .= '<div class="nhh-p-gal">';
		foreach ( array_slice( $l['photos'], 0, $max ) as $url ) {
			$h .= '<a href="' . esc_url( $url ) . '" target="_blank" rel="noopener"><img src="' . esc_url( $url ) . '" alt="Job-site photo, ' . esc_attr( nhh_pf_date( $l['date'] ) ) . '" loading="lazy"></a>';
		}
		if ( count( $l['photos'] ) > $max ) {
			$h .= '<span class="more">+' . ( count( $l['photos'] ) - $max ) . ' more</span>';
		}
		$h .= '</div>';
	}
	return $h . '</div>';
}

function nhh_portal_files_card( array $d, int $limit, bool $link ): string {
	$h     = '<div class="nhh-p-card"><h2>Your files</h2>';
	$files = $limit ? array_slice( $d['files'], 0, $limit ) : $d['files'];
	if ( ! $files ) {
		return $h . '<p>No files have been shared yet.</p></div>';
	}
	$h    .= '<ul class="nhh-p-files">';
	$group = null;
	foreach ( $files as $f ) {
		if ( ! $limit && $f['folder'] !== $group ) {
			$group = $f['folder'];
			$h    .= '<li class="grp">' . esc_html( '' !== $group ? $group : 'General' ) . '</li>';
		}
		$ext = strtoupper( pathinfo( $f['name'], PATHINFO_EXTENSION ) );
		$h  .= '<li><span class="fi">' . esc_html( $ext ? $ext : 'FILE' ) . '</span><span class="fn">' . esc_html( $f['name'] ) . '<span class="nhh-p-note">' . esc_html( nhh_pf_date( $f['date'] ) ) . '</span></span><a href="' . esc_url( $f['url'] ) . '" target="_blank" rel="noopener">Open</a></li>';
	}
	$h .= '</ul>';
	if ( $link && count( $d['files'] ) > $limit ) {
		$h .= '<a class="nhh-p-btn nhh-p-btn--o" href="#files" data-go="files">All files</a>';
	}
	return $h . '</div>';
}

function nhh_portal_pay_summary( array $d, bool $compact ): string {
	$last  = $d['paid'][0] ?? null;
	$next  = $d['due'][0] ?? null;
	$boxes = array( array( nhh_pf_money( $d['paid_sum'] ), 'Paid to date', count( $d['paid'] ) . ' payment' . ( 1 === count( $d['paid'] ) ? '' : 's' ) ) );
	if ( $last ) {
		$boxes[] = array( nhh_pf_money( $last['amount'] ), 'Last payment', nhh_pf_date( $last['date'] ) . ' · ' . $last['label'] );
	}
	$boxes[] = $next
		? array( nhh_pf_money( $next['amount'] ), 'Next payment due', ( $next['due'] ? nhh_pf_date( $next['due'] ) : 'Date to come' ) . ' · ' . $next['label'] )
		: array( 'Nothing due', 'Next payment', 'No payment is due right now' );
	if ( ! $compact && $d['contract'] > 0 ) {
		$boxes[] = array( nhh_pf_money( $d['contract'] ), 'Contract total', 'Including approved change orders' );
		$boxes[] = array( nhh_pf_money( max( 0, $d['contract'] - $d['paid_sum'] ) ), 'Remaining balance', 'Contract total less payments received' );
	}
	$h = $compact ? '<div class="nhh-p-card"><h2>Payments</h2>' : '';
	$h .= '<div class="nhh-p-paybig">';
	foreach ( $boxes as $i => $b ) {
		$h .= '<div class="pb' . ( ( $compact && 2 === $i ) || ( ! $compact && 'Next payment due' === $b[1] ) ? ' is-next' : '' ) . '"><div class="v">' . esc_html( $b[0] ) . '</div><div class="l">' . esc_html( $b[1] ) . '</div><div class="s">' . esc_html( $b[2] ) . '</div></div>';
	}
	$h .= '</div>';
	if ( $compact ) {
		$h .= '<a class="nhh-p-btn nhh-p-btn--o" href="#payments" data-go="payments">All payments</a></div>';
	}
	return $h;
}

function nhh_portal_weather_card( array $d ): string {
	$days = nhh_portal_weather( $d['lat'], $d['lon'] );
	if ( ! $days ) {
		return '';
	}
	$h = '<div class="nhh-p-card"><h2>Weather at the job site</h2><p class="nhh-p-note">National Weather Service forecast for ' . esc_html( $d['town'] ) . '. Rain or high wind can move outdoor work.</p><div class="nhh-p-wx">';
	foreach ( $days as $x ) {
		$wind = (int) preg_replace( '/\D.*$/', '', preg_replace( '/^.*?to\s*/', '', $x['wind'] ) );
		$flag = $x['rain'] >= 50 || $wind > 25;
		$h   .= '<div class="wx' . ( $flag ? ' is-wet' : '' ) . '"><div class="wd">' . esc_html( nhh_pf_date( $x['date'], 'D' ) ) . '</div><div class="wt">' . (int) $x['temp'] . '°</div><div class="ws">' . esc_html( $x['text'] ) . '</div><div class="wr">' . (int) $x['rain'] . '% rain</div></div>';
	}
	return $h . '</div></div>';
}

function nhh_portal_warranty_pane( array $d, bool $ro, int $user_id ): string {
	$custom = nhh_warranty_is_custom_home( $d );
	$year   = nhh_warranty_year( $d );
	if ( ! $ro ) {
		return '<div class="nhh-p-card"><h2>Your warranty</h2><p>Your warranty begins when we hand your ' . ( $custom ? 'home' : 'project' ) . ' over to you. From then on, this tab is where you send warranty requests with photos and follow them until they\'re resolved.</p><p>Until then, please bring anything you notice to your project manager.</p></div>';
	}
	$h  = '<div class="nhh-p-two"><form class="nhh-p-card" method="post" enctype="multipart/form-data"><h2>Send a warranty request</h2>';
	$h .= '<p class="nhh-p-note">For an emergency, such as an active water leak, no heat or a burning smell, call us at <a href="tel:+17049660510">(704) 966-0510</a> instead.</p>';
	if ( $custom && $year >= 3 ) {
		$h .= '<p class="nhh-p-note">Structural items (foundation, framing, roof structure) in years 3 to 10 are covered through PWSC. Choose "Structural" and we\'ll note it; you\'ll also file it with PWSC following the instructions in your warranty document.</p>';
	}
	$h .= wp_nonce_field( 'nhh_portal_warranty', '_wpnonce', true, false ) . '<input type="hidden" name="nhh_portal_action" value="warranty"><input type="hidden" name="job" value="' . esc_attr( $d['id'] ) . '">';
	$h .= '<label class="nhh-p-field">What is it about?<select name="category">';
	foreach ( nhh_warranty_categories() as $cat ) {
		$h .= '<option>' . esc_html( $cat ) . '</option>';
	}
	$h .= '</select></label>';
	$h .= '<label class="nhh-p-field">Where in the home?<input name="where" maxlength="120" placeholder="e.g. Primary bathroom"></label>';
	$h .= '<label class="nhh-p-field">What\'s happening?<textarea name="what" rows="5" required placeholder="Describe what you\'re seeing and when it started."></textarea></label>';
	$h .= '<label class="nhh-p-field">When did you first notice it?<input type="date" name="noticed"></label>';
	$h .= '<label class="nhh-p-field">Photos or a short video (up to 5, 15 MB each)<input type="file" name="photos[]" accept="image/*,video/*" multiple></label>';
	$h .= '<label class="nhh-p-field">Best days and times for us to come by<input name="times" maxlength="120" placeholder="e.g. Weekday mornings"></label>';
	$h .= '<button class="nhh-p-btn" type="submit"' . ( $user_id ? '' : ' disabled title="Preview only"' ) . '>Send request</button></form>';
	$h .= '<div class="nhh-p-card"><h2>Your requests</h2>';
	$reqs = $user_id ? nhh_warranty_requests( $user_id, $d['id'] ) : array();
	if ( $reqs ) {
		$h .= '<table class="nhh-p-table">';
		foreach ( $reqs as $r ) {
			$h .= '<tr><td>' . esc_html( $r['title'] ) . '<br><span class="nhh-p-note">Sent ' . esc_html( nhh_pf_date( $r['date'] ) ) . ( ! empty( $r['pwsc'] ) ? ' · also file with PWSC' : '' ) . '</span></td><td class="r"><span class="nhh-p-tag is-' . ( 'Resolved' === $r['status'] ? 'done' : 'now' ) . '">' . esc_html( $r['status'] ) . '</span></td></tr>';
		}
		$h .= '</table>';
	} else {
		$h .= '<p>No requests yet.</p>';
	}
	return $h . '</div></div>';
}
