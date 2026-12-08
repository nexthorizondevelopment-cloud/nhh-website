<?php
/**
 * Security hardening for the public site.
 *
 * - Usernames are not listed to visitors (REST users routes, ?author=N).
 * - Browser security headers on every page.
 * - The WordPress version is not printed (generator tag, core asset ?ver=, readme.html).
 *
 * @package NHH_Core
 */

defined( 'ABSPATH' ) || exit;

/*
 * 1. Usernames.
 */

// The REST users routes answer only people who can edit posts (the block editor needs them).
add_filter(
	'rest_pre_dispatch',
	static function ( $result, $server, WP_REST_Request $request ) {
		if ( null !== $result ) {
			return $result;
		}
		if ( preg_match( '#^/wp/v2/users(/|$)#', $request->get_route() ) && ! current_user_can( 'edit_posts' ) ) {
			return new WP_Error( 'rest_user_cannot_view', __( 'Sorry, you are not allowed to list users.', 'nhh-core' ), array( 'status' => rest_authorization_required_code() ) );
		}
		return $result;
	},
	10,
	3
);

// Keep users out of the WordPress core sitemap too (Yoast has its own setting).
add_filter(
	'wp_sitemaps_add_provider',
	static fn( $provider, string $name ) => 'users' === $name ? false : $provider,
	10,
	2
);

// /?author=2 would redirect to /author/<username>/: answer 404 instead.
add_action(
	'parse_request',
	static function ( WP $wp ) {
		if ( is_admin() || ! isset( $wp->query_vars['author'] ) || is_user_logged_in() ) {
			return;
		}
		// Only the numeric query-string form; /author/<name>/ pretty links are author_name.
		if ( isset( $_GET['author'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification
			$wp->query_vars = array( 'error' => '404' );
		}
	}
);

// Login errors should not say whether a username exists.
add_filter( 'login_errors', static fn() => __( 'The username or password is incorrect.', 'nhh-core' ) );

/*
 * 2. Security headers.
 */

/**
 * The headers every response carries.
 */
function nhh_security_headers(): array {
	$headers = array(
		'X-Content-Type-Options' => 'nosniff',
		'X-Frame-Options'        => 'SAMEORIGIN',
		// The OpenStreetMap tiles on the service map need the referrer's origin.
		'Referrer-Policy'        => 'strict-origin-when-cross-origin',
		'Permissions-Policy'     => 'camera=(), microphone=(), geolocation=(), payment=(), usb=()',
	);
	// HSTS only on the live domain over HTTPS, and not for subdomains (email and other services live there).
	if ( is_ssl() && function_exists( 'nhh_is_indexable' ) && nhh_is_indexable() ) {
		$headers['Strict-Transport-Security'] = 'max-age=31536000';
	}
	return $headers;
}

/**
 * Send the headers, unless something earlier already sent output.
 */
function nhh_send_security_headers(): void {
	if ( headers_sent() ) {
		return;
	}
	foreach ( nhh_security_headers() as $name => $value ) {
		header( $name . ': ' . $value, true );
	}
}
add_action( 'send_headers', 'nhh_send_security_headers' );
add_action( 'admin_init', 'nhh_send_security_headers' );
add_action( 'login_init', 'nhh_send_security_headers' );

/*
 * 3. WordPress version.
 */

remove_action( 'wp_head', 'wp_generator' );
add_filter( 'the_generator', '__return_empty_string' );

/**
 * Replace ?ver=<WordPress version> on core scripts and styles with a hash that changes on each update.
 *
 * @param string $src Asset URL.
 */
function nhh_hide_core_ver( $src ) {
	$wp = get_bloginfo( 'version' );
	if ( is_string( $src ) && str_contains( $src, 'ver=' . $wp ) ) {
		$src = str_replace( 'ver=' . $wp, 'ver=' . substr( md5( $wp . wp_salt( 'nonce' ) ), 0, 8 ), $src );
	}
	return $src;
}
add_filter( 'style_loader_src', 'nhh_hide_core_ver', 99 );
add_filter( 'script_loader_src', 'nhh_hide_core_ver', 99 );

/**
 * readme.html is a static file the web server sends as is, and it names the version.
 * Remove it after installs and core updates (each update puts it back).
 */
function nhh_remove_core_readme(): void {
	$file = ABSPATH . 'readme.html';
	if ( file_exists( $file ) && wp_is_writable( $file ) ) {
		wp_delete_file( $file );
	}
}
add_action( '_core_updated_successfully', 'nhh_remove_core_readme' );
add_action(
	'admin_init',
	static function () {
		if ( ! get_transient( 'nhh_readme_check' ) ) {
			set_transient( 'nhh_readme_check', 1, DAY_IN_SECONDS );
			nhh_remove_core_readme();
		}
	}
);
