<?php
/**
 * Relocation guides (nhh-core 0.6.71, theme 0.6.73): one guide for Lake Norman and one for Lake Hickory.
 *
 * - Pages: /relocation/ (hub), /relocation/lake-norman/, /relocation/lake-hickory/, from the theme
 *   patterns nhh/relocation, nhh/relocation-lake-norman and nhh/relocation-lake-hickory.
 *   Copy approved by Matt, December 15, 2026 (Claude Doc "Relocation guide: copy for approval").
 * - One Gravity Forms form ("Guide: Relocation guide"): name, email, phone, moving from, when,
 *   plans, and a hidden guide field set by [nhh_relocation_form guide="lake-norman|lake-hickory"].
 *   The thank-you message links the PDF, the visitor is emailed the link, the office is notified,
 *   and the person is added to JobTread as a New Lead (Lead Source Website, no job).
 * - PDFs: theme assets/guides/{guide}-relocation-guide.pdf (built by tools/guides/relocation.py).
 *
 * @package NHH_Core
 */

defined( 'ABSPATH' ) || exit;

const NHH_RELOC_FORM_REV = 1; // Raise when the form definition below changes.

/**
 * The guides: key => name.
 */
function nhh_reloc_guides(): array {
	return array(
		'lake-norman'  => 'Lake Norman',
		'lake-hickory' => 'Lake Hickory',
	);
}

function nhh_reloc_url( string $guide ): string {
	$guide = sanitize_key( $guide );
	if ( ! isset( nhh_reloc_guides()[ $guide ] ) ) {
		return '';
	}
	$path = 'assets/guides/' . $guide . '-relocation-guide.pdf';
	return file_exists( get_theme_file_path( $path ) ) ? get_theme_file_uri( $path ) : '';
}

function nhh_reloc_form_definition(): array {
	$c      = function_exists( 'nhh_landing_contact_fields' ) ? nhh_landing_contact_fields() : array();
	$choice = static fn( array $l ) => array_map( static fn( $x ) => array( 'text' => $x, 'value' => $x ), $l );
	$fields = array(
		$c['name'],
		$c['email'],
		array( 'type' => 'phone', 'id' => 6, 'label' => 'Phone (optional)', 'phoneFormat' => 'standard' ),
		array( 'type' => 'text', 'id' => 7, 'label' => 'Where are you moving from?' ),
		array(
			'type'        => 'select',
			'id'          => 8,
			'label'       => 'When are you hoping to move?',
			'placeholder' => 'Choose one',
			'choices'     => $choice( array( 'Within 6 months', '6–12 months', '1–2 years', 'Just exploring' ) ),
		),
		array(
			'type'        => 'select',
			'id'          => 9,
			'label'       => 'Are you planning to build, renovate or buy?',
			'placeholder' => 'Choose one',
			'choices'     => $choice( array( 'Build a custom home', 'Renovate a home I buy', 'Not sure yet' ) ),
		),
		array( 'type' => 'hidden', 'id' => 3, 'label' => 'Guide', 'allowsPrepopulate' => true, 'inputName' => 'nhh_reloc_guide' ),
		$c['privacy'],
	);
	$fields = array_merge( $fields, function_exists( 'nhh_landing_hidden_fields' ) ? nhh_landing_hidden_fields() : array() );
	if ( function_exists( 'nhh_inquiry_has_turnstile' ) && nhh_inquiry_has_turnstile() ) {
		$fields[] = array( 'type' => 'turnstile', 'id' => 30, 'label' => 'Spam check' );
	}
	$visitor = '<p>Hi {Name (First):1.3},</p>'
		. '<p>Thanks for requesting our {nhh_reloc_name} relocation guide. You can download it here:</p>'
		. '<p><a href="{nhh_reloc_link}">Download Living and Building on {nhh_reloc_name} (PDF)</a></p>'
		. '<p>It covers the towns, schools, hospitals, taxes and land, with a checklist for buying a lot. If you would like to talk through a town, a lot or a house you are considering, call us at (704) 966-0510.</p>'
		. '<p>Matt Phillips<br>Next Horizon Homes<br>(704) 966-0510 · NextHorizonHomes.com</p>';
	return array(
		'title'          => 'Guide: Relocation guide',
		'description'    => '',
		'labelPlacement' => 'top_label',
		'button'         => array( 'type' => 'text', 'text' => 'Send me the guide' ),
		'enableHoneypot' => true,
		'cssClass'       => 'nhh-landing-form nhh-guide-form nhh-reloc-form',
		'fields'         => $fields,
		'notifications'  => array(
			'nhhreloc0001' => array(
				'id'       => 'nhhreloc0001',
				'name'     => 'Relocation guide download to NHH',
				'isActive' => true,
				'event'    => 'form_submission',
				'toType'   => 'email',
				'from'     => 'website@nexthorizonhomes.com',
				'fromName' => 'Next Horizon Homes',
				'to'       => 'matt@nexthorizonhomes.com,mail@nexthorizonhomes.com',
				'replyTo'  => '{Email:2}',
				'subject'  => 'Relocation guide ({nhh_reloc_name}): {Name (First):1.3} {Name (Last):1.6}',
				'message'  => '{all_fields}',
			),
			'nhhreloc0002' => array(
				'id'       => 'nhhreloc0002',
				'name'     => 'Guide link to the visitor',
				'isActive' => true,
				'event'    => 'form_submission',
				'toType'   => 'field',
				'toField'  => '2',
				'to'       => '2',
				'from'     => 'website@nexthorizonhomes.com',
				'fromName' => 'Next Horizon Homes',
				'subject'  => 'Your {nhh_reloc_name} relocation guide',
				'message'  => $visitor,
			),
		),
		'confirmations'  => array(
			'nhhreloc0003' => array(
				'id'        => 'nhhreloc0003',
				'name'      => 'Download',
				'isDefault' => true,
				'type'      => 'message',
				'message'   => '<div class="nhh-thanks"><p class="nhh-thanks__title">Your guide is ready, {Name (First):1.3}.</p>'
					. '<p><a class="wp-element-button nhh-guide-download" href="{nhh_reloc_link}" target="_blank" rel="noopener">Open the {nhh_reloc_name} guide (PDF)</a></p>'
					. '<p>We also emailed you the link. If you would like to talk through a town, a lot or a house you are considering, we are glad to help.</p>'
					. '<p><a class="is-style-arrow-link" href="/contact-us/">Talk to us about your move</a></p></div>',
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
		$sig  = NHH_RELOC_FORM_REV . ( function_exists( 'nhh_inquiry_has_turnstile' ) && nhh_inquiry_has_turnstile() ? '+turnstile' : '' );
		$id   = (int) get_option( 'nhh_gf_reloc' );
		$form = $id ? GFAPI::get_form( $id ) : false;
		$def  = nhh_reloc_form_definition();
		if ( $form ) {
			if ( (string) get_option( 'nhh_gf_reloc_rev' ) !== $sig ) {
				foreach ( array( 'fields', 'notifications', 'confirmations', 'button', 'cssClass' ) as $k ) {
					$form[ $k ] = $def[ $k ];
				}
				$form['enableHoneypot'] = true;
				if ( ! is_wp_error( GFAPI::update_form( $form, $id ) ) ) {
					update_option( 'nhh_gf_reloc_rev', $sig );
				}
			}
			return;
		}
		$new = GFAPI::add_form( $def );
		if ( ! is_wp_error( $new ) ) {
			update_option( 'nhh_gf_reloc', (int) $new );
			update_option( 'nhh_gf_reloc_rev', $sig );
		}
	},
	11
);

function nhh_is_reloc_form( $form ): bool {
	$id = (int) get_option( 'nhh_gf_reloc' );
	return $id && is_array( $form ) && (int) ( $form['id'] ?? 0 ) === $id;
}

add_filter(
	'gform_replace_merge_tags',
	static function ( $text, $form, $entry ) {
		if ( ! is_string( $text ) || false === strpos( $text, '{nhh_reloc_' ) || ! nhh_is_reloc_form( $form ) || ! is_array( $entry ) ) {
			return $text;
		}
		$guide = sanitize_key( (string) rgar( $entry, '3' ) );
		$name  = nhh_reloc_guides()[ $guide ] ?? 'Lake Norman';
		return str_replace( array( '{nhh_reloc_link}', '{nhh_reloc_name}' ), array( esc_url( nhh_reloc_url( $guide ) ?: home_url( '/relocation/' ) ), esc_html( $name ) ), $text );
	},
	10,
	3
);

/**
 * [nhh_relocation_form guide="lake-norman"]
 */
add_shortcode(
	'nhh_relocation_form',
	static function ( $atts ) {
		$guide = sanitize_key( $atts['guide'] ?? 'lake-norman' );
		$id    = (int) get_option( 'nhh_gf_reloc' );
		if ( ! wp_script_is( 'nhh-landing', 'enqueued' ) && defined( 'NHH_CORE_URL' ) ) {
			wp_enqueue_script( 'nhh-landing', NHH_CORE_URL . 'assets/landing.js', array(), NHH_CORE_VERSION, true );
			wp_add_inline_script( 'nhh-landing', 'window.nhhLanding=' . wp_json_encode( array( 'page' => (string) get_post_field( 'post_name', get_queried_object_id() ) ) ) . ';', 'before' );
		}
		if ( $id && function_exists( 'gravity_form' ) ) {
			return gravity_form( $id, false, false, false, array( 'nhh_reloc_guide' => $guide ), true, 0, false );
		}
		return '<p class="nhh-lp-form-fallback">Call us at <a href="tel:+17049660510">(704) 966-0510</a> and we will send you the guide.</p>';
	}
);

add_action(
	'gform_after_submission',
	static function ( $entry, $form ) {
		if ( ! nhh_is_reloc_form( $form ) || ! function_exists( 'nhh_jobtread_send_lead' ) ) {
			return;
		}
		if ( ! get_option( 'nhh_jobtread_key' ) || ! get_option( 'nhh_jobtread_enabled', true ) ) {
			return;
		}
		if ( ! empty( $entry['status'] ) && 'spam' === $entry['status'] ) {
			return;
		}
		$v     = static fn( $k ) => trim( (string) rgar( $entry, (string) $k ) );
		$name  = nhh_reloc_guides()[ sanitize_key( $v( 3 ) ) ] ?? $v( 3 );
		$extra = array( 'Downloaded the ' . $name . ' relocation guide. No project details given yet.' );
		foreach ( array( 7 => 'Moving from', 8 => 'Hoping to move', 9 => 'Plans' ) as $id => $label ) {
			if ( '' !== $v( $id ) ) {
				$extra[] = $label . ': ' . $v( $id );
			}
		}
		$track = array();
		foreach ( array( 22 => 'utm_source', 23 => 'utm_medium', 24 => 'utm_campaign', 25 => 'utm_term', 26 => 'utm_content', 27 => 'gclid', 28 => 'fbclid' ) as $id => $key ) {
			if ( '' !== $v( $id ) ) {
				$track[] = $key . '=' . $v( $id );
			}
		}
		if ( $track ) {
			$extra[] = 'Campaign: ' . implode( ', ', $track );
		}
		$types  = array(
			'Build a custom home'   => 'Custom home',
			'Renovate a home I buy' => 'Renovation',
		);
		$result = nhh_jobtread_send_lead(
			array(
				'label'    => 'Website guide download: ' . $name . ' relocation guide',
				'extra'    => $extra,
				'first'    => $v( '1.3' ),
				'last'     => $v( '1.6' ),
				'email'    => $v( 2 ),
				'phone'    => $v( 6 ),
				'type'     => $types[ $v( 9 ) ] ?? '',
				'location' => '',
				'lot'      => '',
				'timeline' => '',
				'message'  => '',
				'page'     => $v( 20 ),
				'url'      => $v( 21 ),
				'sms'      => false,
			)
		);
		$ok   = ! is_wp_error( $result );
		$note = $ok ? $result : 'JobTread error: ' . $result->get_error_message();
		GFAPI::add_note( (int) $entry['id'], 0, 'NHH', $note, 'nhh-jobtread', $ok ? 'success' : 'error' );
		if ( ! $ok ) {
			wp_mail(
				get_option( 'admin_email' ),
				'Relocation guide download was not added to JobTread',
				"A relocation guide download was emailed as usual, but adding it to JobTread failed.\n\n" . $note . "\n\nOpen the entry: " . admin_url( 'admin.php?page=gf_entries&view=entry&id=' . (int) $form['id'] . '&lid=' . (int) $entry['id'] )
			);
		}
	},
	10,
	2
);

/**
 * Create the three pages once (published, from the theme patterns).
 */
add_action(
	'init',
	static function () {
		if ( get_option( 'nhh_reloc_pages_1' ) ) {
			return;
		}
		$hub = get_page_by_path( 'relocation' );
		if ( ! $hub ) {
			$hub_id = wp_insert_post(
				array(
					'post_type'    => 'page',
					'post_status'  => 'publish',
					'post_title'   => 'Relocation Guides',
					'post_name'    => 'relocation',
					'post_content'  => '<!-- wp:pattern {"slug":"nhh/relocation"} /-->',
					'page_template' => 'page-full',
				)
			);
		} else {
			$hub_id = $hub->ID;
		}
		if ( ! $hub_id || is_wp_error( $hub_id ) ) {
			return;
		}
		$meta     = array(
			$hub_id => array( 'Relocation Guides: Lake Norman and Lake Hickory | Next Horizon Homes', 'Moving to Lake Norman or Lake Hickory? Free guides from a local builder to the towns, schools, hospitals, taxes and land, with a PDF to share.', 'relocating to Lake Norman' ),
		);
		$children = array(
			'lake-norman'  => array( 'Moving to Lake Norman', 'nhh/relocation-lake-norman', 'moving to Lake Norman', 'Moving to Lake Norman, NC: Relocation Guide | Next Horizon Homes', 'A local builder\'s guide to moving to Lake Norman: towns, schools, hospitals, taxes, drive times to Charlotte and what to check before you buy land. Free PDF.' ),
			'lake-hickory' => array( 'Moving to Lake Hickory', 'nhh/relocation-lake-hickory', 'moving to Hickory NC', 'Moving to Hickory NC and Lake Hickory: Relocation Guide | Next Horizon Homes', 'A local builder\'s guide to moving to Lake Hickory and Hickory, NC: schools, hospitals, taxes, drive times and what to check before you buy a lake lot. Free PDF.' ),
		);
		foreach ( $children as $slug => $c ) {
			$found = get_page_by_path( 'relocation/' . $slug );
			if ( $found ) {
				continue;
			}
			$pid = wp_insert_post(
				array(
					'post_type'    => 'page',
					'post_status'  => 'publish',
					'post_title'   => $c[0],
					'post_name'    => $slug,
					'post_parent'  => $hub_id,
					'post_content'  => '<!-- wp:pattern {"slug":"' . $c[1] . '"} /-->',
					'page_template' => 'page-full',
				)
			);
			if ( $pid && ! is_wp_error( $pid ) ) {
				$meta[ $pid ] = array( $c[3], $c[4], $c[2] );
			}
		}
		foreach ( $meta as $pid => $m ) {
			foreach ( array( 'rank_math_title' => $m[0], 'rank_math_description' => $m[1], 'rank_math_focus_keyword' => $m[2] ) as $k => $v ) {
				if ( '' === trim( (string) get_post_meta( $pid, $k, true ) ) ) {
					update_post_meta( $pid, $k, $v );
				}
			}
		}
		update_option( 'nhh_reloc_pages_1', time() );
	},
	20
);
