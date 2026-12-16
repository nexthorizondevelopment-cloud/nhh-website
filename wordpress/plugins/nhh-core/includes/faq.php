<?php
/**
 * FAQ page (/faq/), added in 0.6.73.
 *
 * Creates the page once from the theme pattern nhh/faq, with Rank Math title, description
 * and focus keyword. The FAQPage structured data comes from journal-seo.php, which reads
 * every question (core/details block) on a page. Copy approved by Matt, December 16, 2026.
 *
 * @package NHH_Core
 */

defined( 'ABSPATH' ) || exit;

add_action(
	'init',
	static function () {
		if ( get_option( 'nhh_faq_page_1' ) ) {
			return;
		}
		$page = get_page_by_path( 'faq' );
		if ( $page ) {
			$pid = $page->ID;
		} else {
			$pid = wp_insert_post(
				array(
					'post_type'     => 'page',
					'post_status'   => 'publish',
					'post_title'    => 'Frequently Asked Questions',
					'post_name'     => 'faq',
					'post_content'  => '<!-- wp:pattern {"slug":"nhh/faq"} /-->',
					'page_template' => 'page-full',
				)
			);
		}
		if ( ! $pid || is_wp_error( $pid ) ) {
			return;
		}
		$meta = array(
			'rank_math_title'         => 'Custom Home Builder FAQ: Lake Norman & Lake Hickory | Next Horizon Homes',
			'rank_math_description'   => 'Straight answers on custom home cost per square foot, timelines, deposits, lake lots, docks, warranties and building from out of state, from a licensed Lake Norman builder since 2003.',
			'rank_math_focus_keyword' => 'custom home builder FAQ Lake Norman',
		);
		foreach ( $meta as $k => $v ) {
			if ( '' === trim( (string) get_post_meta( $pid, $k, true ) ) ) {
				update_post_meta( $pid, $k, $v );
			}
		}
		update_option( 'nhh_faq_page_1', time() );
	},
	20
);
