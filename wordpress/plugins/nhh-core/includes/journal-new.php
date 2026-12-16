<?php
/**
 * New Journal posts written in this repo (0.6.74), and the "Reviewed by" credit.
 *
 * Each post is created once, from content/journal/<slug>.html, when this plugin version
 * first runs. A post with a 'date' is scheduled for that date; otherwise it is published
 * at the moment it is created, so its date is its real publication date. Copy approved by
 * Matt in the Claude Doc "Journal posts for November and December" (December 16, 2026).
 *
 * Posts with the nhh_reviewed_by meta show "Reviewed by Matt Phillips, founder, NC General
 * Contractor License #82063" beside the date, and their structured data names him as the
 * reviewer.
 *
 * @package NHH_Core
 */

defined( 'ABSPATH' ) || exit;

/**
 * Posts to create. slug => settings.
 */
function nhh_journal_new_posts(): array {
	return array(
		'building-on-lake-hickory' => array(
			'title'    => 'Building a Custom Home on Lake Hickory: Counties, Buffers, Docks and Septic to Know Before You Hire a Builder',
			'excerpt'  => 'A lot on Lake Hickory can answer to four authorities at once: its county, a city or town if it is inside town limits, the State of North Carolina for the shoreline buffer, and Duke Energy for docks and shoreline work. Most new work has to stay at least 50 feet from full pond, docks need a separate Duke Energy permit, and on lots without sewer the septic system decides how many bedrooms the house can have. Sort those out before you buy or design.',  // Shown as the "In short" answer box at the top of the post.
			'category' => 'build-on-your-lot-land',
			'seo'      => array(
				'Building a Custom Home on Lake Hickory: What to Know | Next Horizon Homes',
				'Planning a custom home on Lake Hickory? Who governs the lot, how close you can build to the water, how docks are permitted and when septic limits the house, from a licensed builder.',
				'custom home builder Lake Hickory',
			),
			'image'    => array( 'project', 'lake-pointe-estate-lake-hickory' ), // Featured image of that project page.
		),
		'the-point-kitchen-primary-bath-renovation' => array(
			'title'    => 'Case Study: A Kitchen and Primary Bath Renovation in The Point on Lake Norman',
			'excerpt'  => 'We renovated the kitchen and primary bathroom of a home in The Point, a Lake Norman neighborhood in Mooresville, in one planned project. Design & Discovery ran from December 2025 to March 2026; construction finished in December 2026. The kitchen got new quartz countertops, a new backsplash, lighting and paint; the primary bath was rebuilt around a freestanding tub, a large walk-in shower, a heated tile floor and new windows.',
			'category' => 'renovations',
			'date'     => '2027-01-04 09:00:00', // Scheduled: first full week of January 2027 (Matt, Dec 16).
			'seo'      => array(
				'Kitchen and Primary Bath Renovation Case Study: The Point, Lake Norman | Next Horizon Homes',
				'How we renovated the kitchen and primary bath of a home in The Point, Mooresville: the plan, the selections, the build and the final details, from a licensed Lake Norman remodeler.',
				'kitchen and bathroom remodeler Lake Norman',
			),
			'image'    => array( 'project', 'the-point' ),
		),
	);
}

add_action(
	'init',
	static function () {
		$done = (array) get_option( 'nhh_journal_new_posts', array() );
		foreach ( nhh_journal_new_posts() as $slug => $p ) {
			if ( isset( $done[ $slug ] ) ) {
				continue;
			}
			$file = NHH_CORE_DIR . 'content/journal/' . $slug . '.html';
			if ( ! is_readable( $file ) ) {
				continue;
			}
			$existing = get_page_by_path( $slug, OBJECT, 'post' );
			if ( $existing ) {
				$done[ $slug ] = $existing->ID;
				continue;
			}
			$author = get_users( array( 'role' => 'administrator', 'number' => 1, 'fields' => 'ID', 'orderby' => 'ID' ) );
			$post   = array(
				'post_type'    => 'post',
				'post_status'  => 'publish',
				'post_title'   => $p['title'],
				'post_name'    => $slug,
				'post_excerpt' => $p['excerpt'],
				'post_content' => str_replace( '{{IMG}}', get_theme_file_uri( 'assets/images/projects/' ), (string) file_get_contents( $file ) ), // phpcs:ignore WordPress.WP.AlternativeFunctions
				'post_author'  => $author ? (int) $author[0] : 0,
			);
			if ( ! empty( $p['date'] ) ) {
				$post['post_status']   = 'future';
				$post['post_date']     = $p['date'];
				$post['post_date_gmt'] = get_gmt_from_date( $p['date'] );
			}
			$pid = wp_insert_post( $post, true );
			if ( is_wp_error( $pid ) ) {
				continue;
			}
			$cat = get_category_by_slug( $p['category'] );
			if ( $cat ) {
				wp_set_post_categories( $pid, array( $cat->term_id ) );
			}
			update_post_meta( $pid, 'nhh_reviewed_by', 'matt-phillips' );
			update_post_meta( $pid, 'nhh_short_answer', $p['excerpt'] );
			list( $t, $d, $k ) = $p['seo'];
			update_post_meta( $pid, 'rank_math_title', $t );
			update_post_meta( $pid, 'rank_math_description', $d );
			update_post_meta( $pid, 'rank_math_focus_keyword', $k );
			if ( ! empty( $p['image'] ) && 'project' === $p['image'][0] ) {
				$project = get_page_by_path( $p['image'][1], OBJECT, 'nhh_project' );
				$thumb   = $project ? get_post_thumbnail_id( $project ) : 0;
				if ( $thumb ) {
					set_post_thumbnail( $pid, $thumb );
				}
			}
			$done[ $slug ] = $pid;
		}
		update_option( 'nhh_journal_new_posts', $done, false );
	},
	25
);

/**
 * The "In short" box shows the post's short answer, not its meta description.
 */
add_filter(
	'nhh_journal_summary_meta',
	static function ( string $desc, int $post_id ): string {
		$short = trim( (string) get_post_meta( $post_id, 'nhh_short_answer', true ) );
		return '' !== $short ? $short : $desc;
	},
	20,
	2
);

/**
 * The reviewer line, printed after the post date on reviewed posts.
 */
add_filter(
	'render_block_core/post-date',
	static function ( string $html ): string {
		if ( ! is_singular( 'post' ) || 'matt-phillips' !== get_post_meta( get_queried_object_id(), 'nhh_reviewed_by', true ) ) {
			return $html;
		}
		return $html . '<p class="nhh-reviewed-by">Reviewed by <a href="' . esc_url( home_url( '/our-team/' ) ) . '">Matt Phillips</a>, founder, NC General Contractor License #82063</p>';
	}
);

/**
 * Structured data: the reviewer on the page (Rank Math graph when present, else a small block).
 */
function nhh_journal_reviewer(): array {
	return nhh_founder_schema( true );
}

add_filter(
	'rank_math/json_ld',
	static function ( $data ) {
		if ( ! is_singular( 'post' ) || 'matt-phillips' !== get_post_meta( get_queried_object_id(), 'nhh_reviewed_by', true ) || ! is_array( $data ) ) {
			return $data;
		}
		foreach ( $data as $key => $entity ) {
			$type = (array) ( $entity['@type'] ?? array() );
			if ( in_array( 'WebPage', $type, true ) ) {
				$data[ $key ]['reviewedBy'] = nhh_journal_reviewer();
			}
		}
		return $data;
	},
	130
);

add_action(
	'wp_head',
	static function () {
		if ( defined( 'RANK_MATH_VERSION' ) || ! is_singular( 'post' ) || 'matt-phillips' !== get_post_meta( get_queried_object_id(), 'nhh_reviewed_by', true ) ) {
			return;
		}
		$data = array(
			'@context'   => 'https://schema.org',
			'@type'      => 'WebPage',
			'@id'        => get_permalink() . '#webpage',
			'url'        => get_permalink(),
			'reviewedBy' => nhh_journal_reviewer(),
		);
		echo '<script type="application/ld+json">' . wp_json_encode( $data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . "</script>\n";
	},
	31
);
