<?php
/**
 * Site icon (0.6.30): the NHH oval logo as the browser tab icon, home-screen icon and /favicon.ico.
 *
 * Without a Site Icon chosen in Appearance → Customize → Site Identity, WordPress shows its own
 * "W" logo (it redirects /favicon.ico to wp-includes/images/w-logo-*.png). This supplies the
 * NHH logo from the theme (assets/images/icon/) in that case. A Site Icon chosen in WordPress
 * still wins.
 *
 * @package NHH_Core
 */

defined( 'ABSPATH' ) || exit;

/**
 * The theme's icon file closest to a requested size ('' if the theme has none).
 *
 * @param int $size Requested size in px.
 */
function nhh_site_icon_file( int $size ): string {
	$sizes = array( 32, 180, 192, 270, 512 );
	$pick  = 512;
	foreach ( $sizes as $s ) {
		if ( $s >= $size ) {
			$pick = $s;
			break;
		}
	}
	$path = 'assets/images/icon/site-icon-' . $pick . '.png';
	return file_exists( get_theme_file_path( $path ) ) ? get_theme_file_uri( $path ) : '';
}

/**
 * Fill in the icon address when no Site Icon is set. This also makes WordPress print the
 * icon tags in the page head and point /favicon.ico at the logo.
 */
add_filter(
	'get_site_icon_url',
	static function ( $url, $size ) {
		if ( $url && false === strpos( (string) $url, '/wp-includes/images/w-logo' ) ) {
			return $url;
		}
		if ( (int) get_option( 'site_icon' ) ) {
			return $url;
		}
		$ours = nhh_site_icon_file( (int) $size );
		return $ours ?: $url;
	},
	10,
	2
);

/**
 * Serve the logo's favicon.ico at /favicon.ico (browsers and search engines ask for it directly).
 */
add_action(
	'do_faviconico',
	static function () {
		if ( (int) get_option( 'site_icon' ) ) {
			return;
		}
		$file = get_theme_file_path( 'assets/images/icon/favicon.ico' );
		if ( ! is_readable( $file ) ) {
			return;
		}
		status_header( 200 );
		header( 'Content-Type: image/x-icon' );
		header( 'Content-Length: ' . filesize( $file ) );
		header( 'Cache-Control: public, max-age=604800' );
		readfile( $file ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_readfile
		exit;
	}
);
