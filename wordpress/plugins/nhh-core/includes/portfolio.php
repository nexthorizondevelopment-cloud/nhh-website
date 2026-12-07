<?php
/**
 * Portfolio content for the featured project pages: photo captions and the project story.
 *
 * Captions describe what each photo shows, using only what the photo and the project
 * record support. They are stored as the attachment caption, so they can be edited in
 * Media › Library. Matt can add the "why" behind each detail there.
 *
 * @package NHH_Core
 */

defined( 'ABSPATH' ) || exit;

/**
 * Captions by project slug and imported file name.
 */
function nhh_portfolio_captions(): array {
	return array(
		'water-edge' => array(
			'01.jpg' => 'Dark board-and-batten siding, a metal-roofed entry porch and a stone base, with Lake Norman past the drive.',
			'02.jpg' => 'The garage wing follows the slope of the lot, and the lake shows through past the side yard.',
			'03.jpg' => 'A tray ceiling and one dark accent wall give this room its own character without closing it in.',
			'04.jpg' => 'Windows on two walls put the lake and the covered porch in view from the corner of the room.',
			'05.jpg' => 'Sage cabinets run to the ceiling around a wood island, with lit glass-front uppers at the top.',
			'06.jpg' => 'The island seats the family across from the range wall and stacked wall ovens.',
			'07.jpg' => 'Black stair railing and wood ceiling beams carry the eye through the open living space to the lake windows.',
			'08.jpg' => 'A vaulted bedroom with a transom window above the main window and double closet doors.',
			'09.jpg' => 'The primary bath puts a freestanding tub under the window, beside a wood-lined shower.',
		),
		'waterford'  => array(
			'01.jpg' => 'The farmhouse after the renovation. The work was inside: the kitchen, two bathrooms, framing changes, skylights and flooring.',
			'02.jpg' => 'Framing changes opened the kitchen to the living area, and new skylights bring daylight into the middle of the house.',
			'03.jpg' => 'The range wall: a brass-trimmed hood over the cooktop, with stacked wall ovens beside it.',
			'04.jpg' => 'Two islands and a row of pendant lights run down the length of the kitchen.',
			'05.jpg' => 'A beverage bar with wine fridges and under-cabinet lighting sits just off the kitchen.',
			'06.jpg' => 'The living room under a skylight, with the fireplace between two sets of French doors.',
			'07.jpg' => 'The powder room: botanical wallpaper, a brass mirror and sconces, and a painted vanity.',
			'08.jpg' => 'A walk-in shower with a patterned tile wall and several shower heads.',
			'09.jpg' => 'The second bath: a glass shower with large gray wall tile and a patterned floor.',
		),
	);
}

/**
 * Story paragraphs for the featured projects (block markup), written from the project record.
 */
function nhh_portfolio_stories(): array {
	$p = static fn( string $t ): string => "<!-- wp:paragraph -->\n<p>" . $t . "</p>\n<!-- /wp:paragraph -->";
	return array(
		'water-edge' => implode(
			"\n\n",
			array(
				$p( 'We built this home on Wateredge Drive in Sherrills Ford, on a lot that falls toward Lake Norman. The main floor opens to the water, and a finished lower level adds living space below it.' ),
				$p( 'The kitchen is the center of the house. Sage cabinets run to the ceiling around a wood island with seating, and the living space beside it looks out at the lake through wide windows.' ),
				$p( 'Outside, dark board-and-batten siding, a metal-roofed porch and a stone base keep the house grounded on the slope.' ),
			)
		),
		'waterford'  => implode(
			"\n\n",
			array(
				$p( 'We renovated the kitchen and two bathrooms in this farmhouse on Waterford Drive in Stanley.' ),
				$p( 'Interior framing changes opened the kitchen to the living area, and new skylights bring daylight into the middle of the house. New finish flooring ties the rooms together.' ),
				$p( 'The bathrooms were rebuilt around new showers and tile, and the powder room got its own personality with botanical wallpaper and brass.' ),
			)
		),
	);
}

/**
 * One-time setup (0.6.2): captions and stories for the featured project pages.
 */
add_action(
	'wp_loaded',
	static function () {
		if ( get_option( 'nhh_portfolio_v1_done' ) || ! function_exists( 'nhh_import_existing_image' ) ) {
			return;
		}
		foreach ( nhh_portfolio_captions() as $slug => $captions ) {
			foreach ( $captions as $file => $caption ) {
				$id = nhh_import_existing_image( 'project-' . $slug, $file );
				if ( $id && '' === (string) get_post_field( 'post_excerpt', $id ) ) {
					wp_update_post( array( 'ID' => $id, 'post_excerpt' => $caption ) );
				}
			}
		}
		foreach ( nhh_portfolio_stories() as $slug => $story ) {
			$post = get_page_by_path( $slug, OBJECT, 'nhh_project' );
			// Replace only the short imported story; leave anything edited in WordPress alone.
			if ( $post && substr_count( $post->post_content, '<p' ) <= 1 ) {
				wp_update_post( array( 'ID' => $post->ID, 'post_content' => $story ) );
			}
		}
		update_option( 'nhh_portfolio_v1_done', 1, false );
	}
);
