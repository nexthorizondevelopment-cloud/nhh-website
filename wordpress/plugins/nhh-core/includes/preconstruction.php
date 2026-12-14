<?php
/**
 * Design & Discovery (preconstruction) page support, added in 0.6.55:
 * - the page at /preconstruction/ (old /design-discovery/ redirects there),
 * - the "Ask our designers" question form and answer list,
 * - the "Ask the designer" Journal category, with six placeholder answers saved as drafts.
 *
 * Placeholder answers were written by Claude for Tara and Kathryn to rewrite. They are saved
 * as drafts so nothing appears under a designer's name until someone edits and publishes it.
 *
 * @package NHH_Core
 */

defined( 'ABSPATH' ) || exit;

const NHH_ASK_FORM_REV = 2; // Raise when the form definition below changes.

/**
 * The designers who answer questions, by name as listed in nhh_team_groups().
 */
function nhh_ask_designers(): array {
	return array(
		'tara'    => 'Tara Setzer',
		'kathryn' => 'Kathryn Arthur',
	);
}

/**
 * One team member's card (photo, name, role), using the team page's photos.
 *
 * @param string $name  Name as listed in nhh_team_groups().
 * @param bool   $bio   Include the short bio.
 */
function nhh_team_card( string $name, bool $bio = true ): string {
	foreach ( nhh_team_members() as $m ) {
		if ( $m[0] !== $name ) {
			continue;
		}
		$photo = $m[3];
		if ( '' === $photo ) {
			$initials = implode( '', array_map( static fn( $w ) => mb_substr( $w, 0, 1 ), array_slice( explode( ' ', $m[0] ), 0, 2 ) ) );
			$img      = '<span class="nhh-team__initials" aria-hidden="true">' . esc_html( $initials ) . '</span>';
		} elseif ( 0 === strpos( $photo, 'http' ) ) {
			$img   = nhh_remote_media_img( $photo, $m[0], 'medium_large', 'nhh-team__photo' );
			$style = sprintf( 'transform:scale(%s);transform-origin:%s', (float) ( $m[4] ?? 1 ), esc_attr( $m[5] ?? '50% 20%' ) );
			$img   = preg_replace( '/^<img /', '<img style="' . esc_attr( $style ) . '" ', $img );
		} else {
			$img = '<img class="nhh-team__photo" src="' . esc_url( get_theme_file_uri( 'assets/images/' . $photo ) ) . '" alt="' . esc_attr( $m[0] ) . '" width="320" height="320" loading="lazy">';
		}
		return '<li class="nhh-team__card"><span class="nhh-team__frame">' . $img . '</span>'
			. '<h4 class="nhh-team__name">' . esc_html( $m[0] ) . '</h4>'
			. ( $m[1] ? '<p class="nhh-team__role">' . esc_html( $m[1] ) . '</p>' : '' )
			. ( $bio ? '<p class="nhh-team__bio">' . esc_html( $m[2] ) . '</p>' : '' ) . '</li>';
	}
	return '';
}

/**
 * [nhh_team_cards names="Dave Huber,Kathryn Arthur,Tara Setzer"]
 */
add_shortcode(
	'nhh_team_cards',
	static function ( $atts ): string {
		$names = array_filter( array_map( 'trim', explode( ',', (string) ( $atts['names'] ?? '' ) ) ) );
		$cards = implode( '', array_map( static fn( $n ) => nhh_team_card( $n ), $names ) );
		return $cards ? '<ul class="nhh-team nhh-team--compact">' . $cards . '</ul>' : '';
	}
);

/**
 * The "Ask our designers" Gravity Form.
 */
function nhh_ask_form_definition(): array {
	$fields = array(
		array(
			'type'                 => 'name',
			'id'                   => 1,
			'label'                => 'Name',
			'isRequired'           => true,
			'nameFormat'           => 'advanced',
			'layoutGridColumnSpan' => 6,
			'inputs'               => array(
				array( 'id' => '1.3', 'label' => 'First', 'name' => '' ),
				array( 'id' => '1.6', 'label' => 'Last', 'name' => '' ),
			),
		),
		array( 'type' => 'email', 'id' => 2, 'label' => 'Email', 'isRequired' => true, 'layoutGridColumnSpan' => 6 ),
		array( 'type' => 'textarea', 'id' => 3, 'label' => 'Your question', 'isRequired' => true, 'placeholder' => 'Color, finishes, trends, a room you are planning…' ),
	);
	if ( function_exists( 'nhh_inquiry_has_turnstile' ) && nhh_inquiry_has_turnstile() ) {
		$fields[] = array( 'type' => 'turnstile', 'id' => 30, 'label' => 'Spam check' );
	}
	return array(
		'title'          => 'Ask our designers',
		'description'    => '',
		'labelPlacement' => 'top_label',
		'button'         => array( 'type' => 'text', 'text' => 'Send my question' ),
		'enableHoneypot' => true,
		'cssClass'       => 'nhh-ask-form',
		'fields'         => $fields,
		'notifications'  => array(
			'nhhask0001' => array(
				'id'       => 'nhhask0001',
				'name'     => 'New design question to NHH',
				'isActive' => true,
				'event'    => 'form_submission',
				'toType'   => 'email',
				'from'     => 'website@nexthorizonhomes.com',
				'fromName' => 'Next Horizon Homes',
				'to'       => 'matt@nexthorizonhomes.com,mail@nexthorizonhomes.com',
				'replyTo'  => '{Email:2}',
				'subject'  => 'Design question from {Name (First):1.3} {Name (Last):1.6}',
				'message'  => '{all_fields}',
			),
		),
		'confirmations'  => array(
			'nhhask0002' => array(
				'id'        => 'nhhask0002',
				'name'      => 'Thank you',
				'isDefault' => true,
				'type'      => 'message',
				'message'   => '<div class="nhh-thanks"><p class="nhh-thanks__title">Thank you, {Name (First):1.3}. Your question is on its way to our designers.</p><p>When we answer a question on this page, we never publish your name or email.</p></div>',
			),
		),
	);
}

add_action(
	'wp_loaded',
	static function () {
		if ( ! class_exists( 'GFAPI' ) ) {
			return;
		}
		$sig  = NHH_ASK_FORM_REV . ( function_exists( 'nhh_inquiry_has_turnstile' ) && nhh_inquiry_has_turnstile() ? '+turnstile' : '' );
		$id   = (int) get_option( 'nhh_gf_ask' );
		$form = $id ? GFAPI::get_form( $id ) : false;
		$def  = nhh_ask_form_definition();
		if ( $form ) {
			if ( (string) get_option( 'nhh_gf_ask_rev' ) !== $sig ) {
				foreach ( array( 'fields', 'notifications', 'confirmations', 'button', 'cssClass' ) as $k ) {
					$form[ $k ] = $def[ $k ];
				}
				$form['enableHoneypot'] = true;
				if ( ! is_wp_error( GFAPI::update_form( $form, $id ) ) ) {
					update_option( 'nhh_gf_ask_rev', $sig );
				}
			}
			return;
		}
		$new = GFAPI::add_form( $def );
		if ( ! is_wp_error( $new ) ) {
			update_option( 'nhh_gf_ask', (int) $new );
			update_option( 'nhh_gf_ask_rev', $sig );
		}
	}
);

/**
 * [nhh_ask_designers]: the designers, their latest published answers and the question form.
 */
add_shortcode(
	'nhh_ask_designers',
	static function (): string {
		$designers = '';
		foreach ( nhh_ask_designers() as $name ) {
			$designers .= nhh_team_card( $name, false );
		}
		$answers = get_posts(
			array(
				'post_type'      => 'post',
				'post_status'    => 'publish',
				'category_name'  => 'ask-the-designer',
				'posts_per_page' => 6,
				'no_found_rows'  => true,
			)
		);
		$list = '';
		foreach ( $answers as $p ) {
			$who   = nhh_ask_designers()[ (string) get_post_meta( $p->ID, 'nhh_designer', true ) ] ?? '';
			$list .= '<li class="nhh-ask__item"><a href="' . esc_url( get_permalink( $p ) ) . '"><span class="nhh-ask__q">' . esc_html( get_the_title( $p ) ) . '</span>'
				. ( $who ? '<span class="nhh-ask__who">Answered by ' . esc_html( $who ) . '</span>' : '' ) . '</a></li>';
		}
		$form = '';
		$id   = (int) get_option( 'nhh_gf_ask' );
		if ( $id && function_exists( 'gravity_form' ) ) {
			$form = gravity_form( $id, false, false, false, null, true, 0, false );
		}
		return '<div class="nhh-ask">'
			. '<ul class="nhh-team nhh-team--compact nhh-ask__designers">' . $designers . '</ul>'
			. ( $list ? '<ul class="nhh-ask__list">' . $list . '</ul>' : '' )
			. '<div class="nhh-ask__form"><h3 class="nhh-ask__form-title">Send us a question</h3>' . ( $form ?: '<p>Call us at <a href="tel:+17049660510">(704) 966-0510</a> with your question.</p>' ) . '</div>'
			. '</div>';
	}
);

/**
 * On an "Ask the designer" post: who answered it (with photo) at the top, and a link to
 * Design & Discovery at the end.
 */
add_filter(
	'the_content',
	static function ( string $content ): string {
		if ( ! is_singular( 'post' ) || ! in_the_loop() || ! has_category( 'ask-the-designer' ) ) {
			return $content;
		}
		$key  = (string) get_post_meta( get_the_ID(), 'nhh_designer', true );
		$name = nhh_ask_designers()[ $key ] ?? '';
		$head = $name ? '<ul class="nhh-team nhh-team--compact nhh-ask__byline">' . nhh_team_card( $name, false ) . '</ul>' : '';
		$foot = '<p class="nhh-ask__more">Every home and renovation we take on starts with <a href="/preconstruction/">Design &amp; Discovery</a>, where our designers work through color, finishes and layout with you. <a href="/preconstruction/#ask">Ask our designers a question</a>.</p>';
		return $head . $content . $foot;
	},
	20
);

/**
 * Placeholder answers (written by Claude, for Tara and Kathryn to rewrite). Saved as drafts.
 */
function nhh_ask_placeholders(): array {
	return array(
		array(
			'tara',
			'How do you build a whole-house color palette that flows from room to room?',
			"I start with the colors you can't change: the view, the flooring, the stone or brick, the cabinetry if it's staying. Then I pick one main neutral for the walls that carry through the open spaces, so the eye moves from room to room without a jolt.\n\nFrom there each room gets its own accent, but the accents come from the same family, so a sage in the kitchen and a deeper green in the study feel related. A simple rule: keep the hallways and the rooms you see from them calm, and let the closed-off rooms, like a powder room or an office, take the bolder moves.",
		),
		array(
			'tara',
			'How do you use the color wheel to choose colors that work together?',
			"The color wheel gives you three dependable ways to combine colors. Colors next to each other, like blue, blue-green and green, are calm and easy to live with. Colors opposite each other, like navy and a warm caramel wood, create contrast and energy, so I use one as the main color and the other as an accent. And a single color in several depths, from a pale gray-blue to a deep navy, looks tailored and quiet.\n\nIn a luxury home I usually pair one of these with plenty of warm neutrals and natural materials, so the color never feels like it's shouting.",
		),
		array(
			'tara',
			'Warm or cool whites: how do you choose, and how do you test them?',
			"Look at the light first. Rooms facing north get cooler, bluer light all day, so a warmer white keeps them from feeling gray. Rooms facing south or west, or catching light off the water, can take a cleaner, cooler white.\n\nAlways test before you commit: paint large swatches, about two feet square, on more than one wall, and look at them in the morning, late afternoon and at night under your own lights. And check your white against the fixed things in the room, like the countertop, the tile and the trim, because they will change how it reads.",
		),
		array(
			'kathryn',
			'Which design trends are worth it in a luxury home, and which will date quickly?',
			"The trends that last are the ones built on good materials and good proportions: natural wood tones, honed stone, plaster and textured finishes, and lighting that's layered rather than one fixture per room. Warmer palettes and color on cabinetry have staying power when the color is muted and earthy.\n\nWhat dates fastest is anything very specific and everywhere at once, like one tile pattern you see in every feed, or a single high-contrast finish used throughout the house. My advice: put the trend in things that are easy to change, like paint, lighting and hardware, and keep the expensive, permanent pieces timeless.",
		),
		array(
			'kathryn',
			'Painted or stained cabinets: how do you choose?',
			"Painted cabinets give you color and a crisp, tailored look, and they're the easiest way to bring in a sage, a navy or a soft white. Stained wood brings warmth and hides everyday wear better, and it pairs naturally with lake and wooded settings.\n\nMany of the kitchens I like best use both: a painted perimeter with a stained wood island, or wood uppers and painted lowers. Think about the light, the flooring and how hard the kitchen works. A family kitchen with kids and dogs often does better with wood or a darker paint than with a bright white.",
		),
		array(
			'kathryn',
			'Where is it worth spending on finishes, and where can you save?',
			"Spend on what you touch and see every day: the kitchen countertops, the cabinetry, the main floor flooring, and the faucets and hardware you use all the time. Spend on lighting too, because it changes how every other finish looks.\n\nYou can save in secondary bedrooms and closets, on tile in low-traffic areas, and on anything easy to upgrade later, like light fixtures in guest rooms. During Design & Discovery we set allowances for each of these, so you can see where the money goes and move it where it matters to you.",
		),
	);
}

/**
 * One-time setup (0.6.55): the /preconstruction/ page, its search title and keyword, the
 * "Ask the designer" category and the six placeholder answers as drafts.
 */
add_action(
	'wp_loaded',
	static function () {
		if ( get_option( 'nhh_precon_setup_1' ) || ! function_exists( 'nhh_ensure_pattern_page' ) ) {
			return;
		}
		$page = nhh_ensure_pattern_page( 'preconstruction', 'Design & Discovery', 'nhh/preconstruction' );
		if ( ! $page ) {
			return;
		}
		update_post_meta( $page, 'rank_math_focus_keyword', 'preconstruction' );

		$cat = term_exists( 'ask-the-designer', 'category' );
		if ( ! $cat ) {
			$cat = wp_insert_term( 'Ask the designer', 'category', array( 'slug' => 'ask-the-designer', 'description' => 'Our designers answer questions about color, finishes and luxury design.' ) );
		}
		$cat_id = is_array( $cat ) ? (int) $cat['term_id'] : 0;
		if ( $cat_id ) {
			foreach ( nhh_ask_placeholders() as $a ) {
				if ( get_page_by_title( $a[1], OBJECT, 'post' ) ) {
					continue;
				}
				$blocks = implode( "\n\n", array_map( static fn( $p ) => "<!-- wp:paragraph -->\n<p>" . esc_html( $p ) . "</p>\n<!-- /wp:paragraph -->", explode( "\n\n", $a[2] ) ) );
				$id     = wp_insert_post(
					array(
						'post_type'     => 'post',
						'post_status'   => 'draft',
						'post_title'    => $a[1],
						'post_content'  => "<!-- wp:paragraph {\"className\":\"nhh-placeholder-note\"} -->\n<p class=\"nhh-placeholder-note\"><strong>Placeholder:</strong> written by Claude for " . esc_html( nhh_ask_designers()[ $a[0] ] ) . " to rewrite in her own words. Delete this line before publishing.</p>\n<!-- /wp:paragraph -->\n\n" . $blocks,
						'post_category' => array( $cat_id ),
					),
					true
				);
				if ( ! is_wp_error( $id ) ) {
					update_post_meta( $id, 'nhh_designer', $a[0] );
				}
			}
		}
		update_option( 'nhh_precon_setup_1', 1, false );
	},
	30
);

/**
 * JobTread memberships of the designers who answer questions (looked up December 11, 2026).
 */
function nhh_ask_jobtread_memberships(): array {
	return (array) apply_filters(
		'nhh_ask_jobtread_memberships',
		array(
			'22PCrp6E4FDZ', // Tara Setzer.
			'22PLxUhGNrEC', // Kathryn Arthur.
		)
	);
}

/**
 * Each "Ask our designers" question becomes a JobTread to-do for Tara and Kathryn.
 * The question is still emailed as before; the result is noted on the entry.
 */
add_action(
	'gform_after_submission',
	static function ( $entry, $form ) {
		if ( (int) ( $form['id'] ?? 0 ) !== (int) get_option( 'nhh_gf_ask' ) || ! function_exists( 'nhh_jt_api' ) ) {
			return;
		}
		if ( ! get_option( 'nhh_jobtread_key' ) || ! empty( $entry['status'] ) && 'spam' === $entry['status'] ) {
			return;
		}
		$name     = trim( rgar( $entry, '1.3' ) . ' ' . rgar( $entry, '1.6' ) );
		$email    = (string) rgar( $entry, '2' );
		$question = trim( (string) rgar( $entry, '3' ) );
		$org      = function_exists( 'nhh_jobtread_ids' ) ? nhh_jobtread_ids()['organization'] : NHH_JT_DEFAULT_ORG;
		$desc     = "A design question from the website's Ask our designers form.\n\n"
			. "From: {$name}\nEmail: {$email}\n\nQuestion:\n{$question}\n\n"
			. "Reply to them directly. If it's a question other homeowners ask too, it can become an Ask the designer post in the Journal (we never publish their name or email).";
		$res = nhh_jt_api(
			array(
				'createTask' => array(
					'$'           => array(
						'targetType'            => 'organization',
						'targetId'              => $org,
						'isToDo'                => true,
						'name'                  => mb_strimwidth( 'Design question: ' . ( '' !== $name ? $name : $email ), 0, 120, '…' ),
						'description'           => mb_substr( $desc, 0, 4000 ),
						'assignedMembershipIds' => nhh_ask_jobtread_memberships(),
					),
					'createdTask' => array( 'id' => new stdClass() ),
				),
			)
		);
		$ok = ! is_wp_error( $res ) && ! empty( $res['createTask']['createdTask']['id'] );
		if ( class_exists( 'GFAPI' ) ) {
			GFAPI::add_note( (int) $entry['id'], 0, 'NHH', $ok ? 'JobTread to-do created for Tara and Kathryn.' : 'JobTread to-do failed: ' . ( is_wp_error( $res ) ? $res->get_error_message() : 'no task id' ), 'nhh-jobtread', $ok ? 'success' : 'error' );
		}
	},
	10,
	2
);
