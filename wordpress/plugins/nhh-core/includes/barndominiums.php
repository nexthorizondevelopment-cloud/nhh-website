<?php
/**
 * Barndominiums page (/custom-homes/barndominiums/), added in 0.6.77.
 *
 * Creates the page once under Custom Homes from the theme pattern nhh/barndominiums, with
 * Rank Math meta, and makes sure the "barndominium" plan collection term exists so the
 * page's plan grid and the plans filter work once plans-barndominium.json is imported.
 * Copy approved by Matt, December 16, 2026. FAQPage data comes from journal-seo.php.
 *
 * @package NHH_Core
 */

defined( 'ABSPATH' ) || exit;

add_action(
	'init',
	static function () {
		if ( get_option( 'nhh_barndominiums_page_1' ) ) {
			return;
		}
		if ( function_exists( 'nhh_seed_plan_terms' ) && taxonomy_exists( 'plan_collection' ) ) {
			nhh_seed_plan_terms();
		}
		$parent = get_page_by_path( 'custom-homes' );
		if ( ! $parent ) {
			return; // Try again on a later load; the page must sit under Custom Homes.
		}
		$page = get_page_by_path( 'custom-homes/barndominiums' );
		if ( $page ) {
			$pid = $page->ID;
		} else {
			$pid = wp_insert_post(
				array(
					'post_type'     => 'page',
					'post_status'   => 'publish',
					'post_title'    => 'Custom Barndominiums',
					'post_name'     => 'barndominiums',
					'post_parent'   => $parent->ID,
					'post_content'  => '<!-- wp:pattern {"slug":"nhh/barndominiums"} /-->',
					'page_template' => 'page-full',
				)
			);
		}
		if ( ! $pid || is_wp_error( $pid ) ) {
			return;
		}
		$meta = array(
			'rank_math_title'         => 'Custom Barndominiums for Car Collections, Courts and Golf Simulators | Next Horizon Homes',
			'rank_math_description'   => 'Custom barndominiums from Lake Norman to Lake Hickory, planned around a car collection, an indoor pickleball or basketball court, a home gym or a golf simulator.',
			'rank_math_focus_keyword' => 'custom barndominium builder',
		);
		foreach ( $meta as $k => $v ) {
			if ( '' === trim( (string) get_post_meta( $pid, $k, true ) ) ) {
				update_post_meta( $pid, $k, $v );
			}
		}
		update_option( 'nhh_barndominiums_page_1', time() );
	},
	20
);
