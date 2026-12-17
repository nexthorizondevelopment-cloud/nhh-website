<?php
/**
 * Agent pages at /agents/ (0.6.82 to 0.6.85).
 *
 * /agents/ shows "Mission control" inside the site layout: the flow view
 * (assets/agents/flow.html) in a frame that sizes itself, with its own full-screen button.
 * /agents/?view=flow serves that view on its own, and /agents/?view=map the 3D map
 * (assets/agents/index.html). Everything stays behind the page's password and is never
 * indexed or cached. To update a view, replace its file and ship a new plugin version.
 *
 * @package NHH_Core
 */

defined( 'ABSPATH' ) || exit;

const NHH_AGENTS_SLUG = 'agents';

function nhh_agents_page_id(): int {
	static $id = null;
	if ( null === $id ) {
		$page = get_page_by_path( NHH_AGENTS_SLUG );
		$id   = $page ? (int) $page->ID : 0;
	}
	return $id;
}

add_action(
	'template_redirect',
	static function () {
		$pid = nhh_agents_page_id();
		if ( ! $pid || ! is_page( $pid ) ) {
			return;
		}
		nocache_headers();
		header( 'X-Robots-Tag: noindex, nofollow, noarchive', true );
		if ( ! defined( 'DONOTCACHEPAGE' ) ) {
			define( 'DONOTCACHEPAGE', true );
		}
		$post = get_post( $pid );
		if ( 'publish' !== get_post_status( $post ) && ! current_user_can( 'read_private_pages' ) ) {
			return;
		}
		$view = isset( $_GET['view'] ) ? sanitize_key( wp_unslash( $_GET['view'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
		$files = array(
			'map'  => 'index.html',
			'flow' => 'flow.html',
		);
		if ( ! isset( $files[ $view ] ) ) {
			return; // The page itself, with the flow view framed in its content.
		}
		if ( post_password_required( $post ) ) {
			return; // The theme renders the password form.
		}
		$file = NHH_CORE_DIR . 'assets/agents/' . $files[ $view ];
		if ( ! is_readable( $file ) ) {
			return;
		}
		status_header( 200 );
		header( 'Content-Type: text/html; charset=utf-8' );
		readfile( $file ); // phpcs:ignore WordPress.WP.AlternativeFunctions
		exit;
	},
	20
);

// The page body: the flow view in a frame that grows to its content (as the page's own block did).
add_filter(
	'the_content',
	static function ( $content ) {
		$pid = nhh_agents_page_id();
		if ( ! $pid || ! is_page( $pid ) || ! in_the_loop() || ! is_main_query() || post_password_required( $pid ) ) {
			return $content;
		}
		$src = add_query_arg(
			array(
				'view' => 'flow',
				'v'    => NHH_CORE_VERSION,
			),
			get_permalink( $pid )
		);
		return '<div id="nhh-brain-wrap"><iframe id="nhh-brain" title="NHH mission control" src="' . esc_url( $src ) . '" allow="fullscreen" allowfullscreen style="width:100%;border:0;display:block;height:1800px"></iframe></div>'
			. '<script>(function(){var f=document.getElementById("nhh-brain");window.addEventListener("message",function(e){if(e.source===f.contentWindow&&e.data&&e.data.nhhBrain){f.style.height=e.data.nhhBrain+"px"}})})();</script>';
	},
	99
);

add_filter(
	'rank_math/frontend/robots',
	static function ( $robots ) {
		if ( nhh_agents_page_id() && is_page( nhh_agents_page_id() ) ) {
			$robots['index']  = 'noindex';
			$robots['follow'] = 'nofollow';
		}
		return $robots;
	}
);
add_filter(
	'rank_math/sitemap/exclude_post',
	static function ( $exclude, $post ) {
		return ( is_object( $post ) && (int) $post->ID === nhh_agents_page_id() ) ? true : $exclude;
	},
	10,
	2
);

/* ---------------------------------------------------------------------------------
 * Page password, checked on the page itself (0.6.84)
 *
 * WordPress sends page passwords to wp-login.php, which Rocket.net puts behind a Cloudflare
 * bot check that stops people at the door. As on the call intake page, this page's password
 * box posts to the page instead. The password is still the one set in the page's Visibility
 * (Password protected); the cookie holds a keyed hash of it, never the password, and changing
 * the password logs every browser out. Each visit uses a fresh ?t= address so a cached copy
 * is never served.
 * ------------------------------------------------------------------------------- */

const NHH_AGENTS_COOKIE = 'wp-postpass_nhhagents';

function nhh_agents_cookie_value( string $password ): string {
	return hash_hmac( 'sha256', $password, wp_salt( 'auth' ) . 'nhh-agents' );
}

add_filter(
	'post_password_required',
	static function ( $required, $post ) {
		$post = get_post( $post );
		if ( ! $post || (int) $post->ID !== nhh_agents_page_id() || '' === (string) $post->post_password ) {
			return $required;
		}
		if ( ! $required ) {
			return false; // Already unlocked the WordPress way.
		}
		$cookie = isset( $_COOKIE[ NHH_AGENTS_COOKIE ] ) ? (string) wp_unslash( $_COOKIE[ NHH_AGENTS_COOKIE ] ) : ''; // phpcs:ignore WordPress.Security.ValidatedSanitizedInput
		return ! ( '' !== $cookie && hash_equals( nhh_agents_cookie_value( (string) $post->post_password ), $cookie ) );
	},
	10,
	2
);

add_action(
	'template_redirect',
	static function () {
		$pid = nhh_agents_page_id();
		if ( ! $pid || ! is_page( $pid ) || 'POST' !== ( $_SERVER['REQUEST_METHOD'] ?? '' ) || ! isset( $_POST['nhh_agents_pw'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification
			return;
		}
		$given = (string) wp_unslash( $_POST['nhh_agents_pw'] ); // phpcs:ignore WordPress.Security.NonceVerification, WordPress.Security.ValidatedSanitizedInput
		$real  = (string) get_post_field( 'post_password', $pid );
		$view  = isset( $_POST['nhh_agents_view'] ) && 'map' === sanitize_key( wp_unslash( $_POST['nhh_agents_view'] ) ) ? 'map' : ''; // phpcs:ignore WordPress.Security.NonceVerification
		$url   = $view ? add_query_arg( 'view', 'map', get_permalink( $pid ) ) : get_permalink( $pid );
		if ( '' !== $real && hash_equals( $real, $given ) ) {
			setcookie( NHH_AGENTS_COOKIE, nhh_agents_cookie_value( $real ), time() + 30 * DAY_IN_SECONDS, COOKIEPATH, COOKIE_DOMAIN, is_ssl(), true );
			wp_safe_redirect( add_query_arg( 't', time(), $url ) );
		} else {
			wp_safe_redirect( add_query_arg( array( 'wrong' => 1, 't' => time() ), $url ) );
		}
		exit;
	},
	1
);

add_filter(
	'the_password_form',
	static function ( $output, $post = null ) {
		$post = get_post( $post );
		if ( ! $post || (int) $post->ID !== nhh_agents_page_id() ) {
			return $output;
		}
		$view  = isset( $_GET['view'] ) && 'map' === sanitize_key( wp_unslash( $_GET['view'] ) ) ? 'map' : ''; // phpcs:ignore WordPress.Security.NonceVerification
		$wrong = isset( $_GET['wrong'] ) ? '<p class="nhh-intake-wrong">That password did not work. Try again.</p>' : ''; // phpcs:ignore WordPress.Security.NonceVerification
		return '<form class="post-password-form nhh-intake-gate" method="post" action="' . esc_url( add_query_arg( 't', time(), get_permalink( $post ) ) ) . '">'
			. '<p>This page is private. Enter its password to open it.</p>' . $wrong
			. '<input type="hidden" name="nhh_agents_view" value="' . esc_attr( $view ) . '">'
			. '<p><label for="nhh_agents_pw">Password</label> <input name="nhh_agents_pw" id="nhh_agents_pw" type="password" autocomplete="current-password" spellcheck="false" required> '
			. '<input type="submit" class="wp-element-button" value="Open"></p></form>';
	},
	20,
	2
);
