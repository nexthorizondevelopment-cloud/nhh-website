<?php
/**
 * Agent brain page (/agents/), 0.6.82.
 *
 * Serves the NHH agent brain (assets/agents/index.html) as a full-screen page at /agents/,
 * in place of the page's editor content, once the visitor has passed the page's password.
 * The password gate stays WordPress's own: while a password is required, the theme shows
 * its normal password form. The page is never indexed or cached.
 *
 * To update the map, replace assets/agents/index.html and ship a new plugin version.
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
		if ( post_password_required( $post ) ) {
			return; // The theme renders the password form.
		}
		$file = NHH_CORE_DIR . 'assets/agents/index.html';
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
