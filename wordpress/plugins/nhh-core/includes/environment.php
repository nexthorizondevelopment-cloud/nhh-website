<?php
/**
 * Environment guard: only production may be indexed by search engines.
 *
 * Rocket.net's temporary *.onrocket.site address, staging and local copies all
 * send noindex, whatever the Reading setting says. Production is the
 * environment type "production" on the final domain.
 *
 * @package NHH_Core
 */

defined( 'ABSPATH' ) || exit;

/**
 * Whether this copy of the site may be indexed.
 */
function nhh_is_indexable(): bool {
	if ( 'production' !== wp_get_environment_type() ) {
		return false;
	}
	$host = (string) wp_parse_url( home_url(), PHP_URL_HOST );
	return ! str_ends_with( $host, '.onrocket.site' ) && ! str_ends_with( $host, '.wpdns.site' );
}

add_filter(
	'wp_robots',
	static function ( array $robots ): array {
		if ( ! nhh_is_indexable() ) {
			$robots['noindex']  = true;
			$robots['nofollow'] = true;
			unset( $robots['max-image-preview'] );
		}
		return $robots;
	},
	99
);

add_action(
	'send_headers',
	static function () {
		if ( ! nhh_is_indexable() ) {
			header( 'X-Robots-Tag: noindex, nofollow', true );
		}
	}
);

add_filter(
	'robots_txt',
	static function ( string $output ): string {
		return nhh_is_indexable() ? $output : "User-agent: *\nDisallow: /\n";
	},
	99
);

// A visible reminder in the admin bar on every non-production copy.
add_action(
	'admin_bar_menu',
	static function ( WP_Admin_Bar $bar ) {
		if ( nhh_is_indexable() ) {
			return;
		}
		$bar->add_node(
			array(
				'id'    => 'nhh-env',
				'title' => esc_html( sprintf( /* translators: %s: environment type */ __( 'NOT LIVE · %s · hidden from search', 'nhh-core' ), strtoupper( wp_get_environment_type() ) ) ),
				'meta'  => array( 'class' => 'nhh-env-flag' ),
			)
		);
	},
	1
);
