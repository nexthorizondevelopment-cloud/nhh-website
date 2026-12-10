<?php
/**
 * Rank Math SEO (0.6.46). Matt chose Rank Math over Yoast on Dec 10, 2026.
 *
 * - Every SEO title, description and focus keyword the site code writes (towns, neighborhoods,
 *   landing pages, journal, service pages) is still written to Yoast's fields; each write is
 *   copied to Rank Math's fields here, so nothing else had to change. Yoast's fields stay as a
 *   harmless backup once Yoast is deactivated.
 * - A one-time backfill copies existing Yoast titles, descriptions and focus keywords to Rank
 *   Math where Rank Math's own field is empty (Rank Math's importer may already have done it).
 * - Project pages get a description from their summary, as they did under Yoast.
 * - The home page's business details (type, address, phone, areas served) go into Rank Math's
 *   own Organization entity instead of a second, separate block.
 * - The My Project page stays noindex and out of the sitemap.
 *
 * @package NHH_Core
 */

defined( 'ABSPATH' ) || exit;

function nhh_rm_active(): bool {
	return defined( 'RANK_MATH_VERSION' ) || class_exists( 'RankMath' );
}

/**
 * Yoast field → Rank Math field.
 */
function nhh_rm_key_map(): array {
	return array(
		'_yoast_wpseo_title'     => 'rank_math_title',
		'_yoast_wpseo_metadesc'  => 'rank_math_description',
		'_yoast_wpseo_focuskw'   => 'rank_math_focus_keyword',
	);
}

/**
 * Yoast's %%variables%% → Rank Math's %variables%. Unknown ones are dropped with their separator.
 */
function nhh_rm_convert( string $value ): string {
	$map = array(
		'%%title%%'            => '%title%',
		'%%sitename%%'         => '%sitename%',
		'%%sep%%'              => '%sep%',
		'%%page%%'             => '%page%',
		'%%excerpt%%'          => '%excerpt%',
		'%%primary_category%%' => '%primary_taxonomy_terms%',
		'%%category%%'         => '%category%',
		'%%term_title%%'       => '%term%',
		'%%currentyear%%'      => '%currentyear%',
	);
	$value = strtr( $value, $map );
	$value = preg_replace( '/\s*%%[a-z0-9_]+%%\s*/i', ' ', $value );
	return trim( preg_replace( '/\s{2,}/', ' ', $value ) );
}

/**
 * Copy each Yoast field write to Rank Math.
 */
function nhh_rm_mirror( $meta_id, $post_id, $key, $value ): void {
	$map = nhh_rm_key_map();
	if ( ! isset( $map[ $key ] ) || ! is_scalar( $value ) ) {
		return;
	}
	$value = nhh_rm_convert( (string) $value );
	if ( '' !== $value && (string) get_post_meta( (int) $post_id, $map[ $key ], true ) !== $value ) {
		update_post_meta( (int) $post_id, $map[ $key ], $value );
	}
}
add_action( 'added_post_meta', 'nhh_rm_mirror', 10, 4 );
add_action( 'updated_post_meta', 'nhh_rm_mirror', 10, 4 );

/**
 * One-time backfill (runs in the admin, in batches of 300, until done).
 */
add_action(
	'admin_init',
	static function () {
		if ( get_option( 'nhh_rankmath_sync_1' ) || ! current_user_can( 'manage_options' ) ) {
			return;
		}
		global $wpdb;
		$done = 0;
		foreach ( nhh_rm_key_map() as $from => $to ) {
			// phpcs:ignore WordPress.DB.DirectDatabaseQuery
			$rows = $wpdb->get_results(
				$wpdb->prepare(
					"SELECT y.post_id, y.meta_value FROM {$wpdb->postmeta} y
					 LEFT JOIN {$wpdb->postmeta} r ON r.post_id = y.post_id AND r.meta_key = %s
					 WHERE y.meta_key = %s AND y.meta_value <> '' AND ( r.meta_id IS NULL OR r.meta_value = '' )
					 LIMIT 300",
					$to,
					$from
				)
			);
			foreach ( (array) $rows as $row ) {
				$v = nhh_rm_convert( (string) $row->meta_value );
				if ( '' !== $v ) {
					update_post_meta( (int) $row->post_id, $to, $v );
					++$done;
				}
			}
		}
		if ( 0 === $done ) {
			update_option( 'nhh_rankmath_sync_1', time() );
		}
	}
);

/**
 * Project pages without a description: the start of their summary (as under Yoast).
 */
add_filter( 'rank_math/frontend/description', 'nhh_project_meta_description' );

/**
 * Journal summaries can read Rank Math's description too.
 */
add_filter(
	'nhh_journal_summary_meta',
	static function ( string $desc, int $post_id ): string {
		return '' !== $desc ? $desc : trim( (string) get_post_meta( $post_id, 'rank_math_description', true ) );
	},
	10,
	2
);

/**
 * My Project: noindex, nofollow; Rank Math leaves noindex pages out of its sitemap.
 */
add_filter(
	'rank_math/frontend/robots',
	static function ( $robots ) {
		if ( function_exists( 'nhh_portal_is_page' ) && nhh_portal_is_page() ) {
			$robots['index']  = 'noindex';
			$robots['follow'] = 'nofollow';
		}
		return $robots;
	}
);

add_action(
	'init',
	static function () {
		if ( get_option( 'nhh_rankmath_portal_1' ) || ! function_exists( 'nhh_portal_page_id' ) || ! nhh_portal_page_id() ) {
			return;
		}
		update_post_meta( nhh_portal_page_id(), 'rank_math_robots', array( 'noindex', 'nofollow' ) );
		update_option( 'nhh_rankmath_portal_1', 1 );
	},
	30
);

/**
 * Home page: put the business details into Rank Math's Organization entity.
 */
add_filter(
	'rank_math/json_ld',
	static function ( $data ) {
		if ( ! is_front_page() || ! function_exists( 'nhh_business_details' ) ) {
			return $data;
		}
		foreach ( (array) $data as $k => $entity ) {
			$type = (array) ( $entity['@type'] ?? array() );
			if ( 'publisher' === $k || array_intersect( $type, array( 'Organization', 'LocalBusiness', 'HomeAndConstructionBusiness' ) ) ) {
				$extra = nhh_business_schema( false );
				unset( $extra['@type'], $extra['@id'] ); // Rank Math's business type (set to match Google) wins.
				$data[ $k ] = array_merge( (array) $entity, $extra );
				if ( ! empty( $entity['@id'] ) ) {
					$data[ $k ]['@id'] = $entity['@id'];
				}
				$GLOBALS['nhh_rm_business_done'] = true;
				break;
			}
		}
		return $data;
	},
	99
);

/**
 * Any description still over 160 characters (several project pages carry long imported ones):
 * cut at a word boundary so Google shows a whole thought, not a mid-word cut (0.6.50).
 */
add_filter(
	'rank_math/frontend/description',
	static function ( $desc ) {
		$desc = trim( (string) $desc );
		if ( mb_strlen( $desc ) <= 160 ) {
			return $desc;
		}
		$cut = mb_substr( $desc, 0, 156 );
		$cut = preg_replace( '/\s+\S*$/u', '', $cut );
		return rtrim( $cut, " ,.;:–-" ) . '…';
	},
	99
);
