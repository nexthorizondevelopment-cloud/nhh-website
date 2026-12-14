<?php
/**
 * County building guides (0.6.29): a free PDF guide per county, offered on the landing pages.
 *
 * - One Gravity Forms form ("Guide: County building guide"): name, email, county.
 *   The thank-you message shows the download link for the chosen county, the visitor is
 *   emailed the same link, Matt is notified, and the person is added to JobTread as a
 *   New Lead labeled as a guide download (with the page and any campaign parameters).
 * - [nhh_guide_form kind="custom|renovation"] places the form; kind sets the JobTread job type.
 * - The PDFs live in the theme: assets/guides/{county}-county-building-guide.pdf
 *   (built by tools/guides/build.py).
 * - {nhh_guide_link} and {nhh_guide_county} merge tags work in this form's messages.
 *
 * @package NHH_Core
 */

defined( 'ABSPATH' ) || exit;

const NHH_GUIDE_FORM_REV = 3; // Raise when the form definition below changes.

/**
 * The counties with a guide: value => label.
 */
function nhh_guide_counties(): array {
	return array(
		'lincoln'     => 'Lincoln',
		'catawba'     => 'Catawba',
		'iredell'     => 'Iredell',
		'mecklenburg' => 'Mecklenburg',
		'lake-hickory' => 'Lake Hickory',
	);
}

/**
 * How a guide is named in text: "Lincoln County", or "Lake Hickory" (0.6.33).
 *
 * @param string $county Key from nhh_guide_counties().
 */
function nhh_guide_label( string $county ): string {
	$name = nhh_guide_counties()[ $county ] ?? '';
	if ( '' === $name ) {
		return '';
	}
	return 'lake-hickory' === $county ? $name : $name . ' County';
}

/**
 * The download address of one county's guide ('' if unknown).
 *
 * @param string $county Key from nhh_guide_counties().
 */
function nhh_guide_url( string $county ): string {
	$county = sanitize_key( $county );
	if ( ! isset( nhh_guide_counties()[ $county ] ) ) {
		return '';
	}
	$path = 'assets/guides/' . $county . ( 'lake-hickory' === $county ? '-building-guide.pdf' : '-county-building-guide.pdf' );
	return file_exists( get_theme_file_path( $path ) ) ? get_theme_file_uri( $path ) : '';
}

/**
 * The guide form definition.
 */
function nhh_guide_form_definition(): array {
	$c        = function_exists( 'nhh_landing_contact_fields' ) ? nhh_landing_contact_fields() : array();
	$counties = nhh_guide_counties();
	$fields   = array(
		$c['name'],
		$c['email'],
		array(
			'type'        => 'select',
			'id'          => 3,
			'label'       => 'Which guide?',
			'isRequired'  => true,
			'placeholder' => 'Choose a county or Lake Hickory',
			'allowsPrepopulate' => true,
			'inputName'   => 'nhh_guide_county',
			'choices'     => array_map( static fn( $v ) => array( 'text' => nhh_guide_label( $v ), 'value' => $v ), array_keys( $counties ) ),
		),
		array( 'type' => 'hidden', 'id' => 5, 'label' => 'Interest', 'allowsPrepopulate' => true, 'inputName' => 'nhh_guide_kind' ),
		$c['privacy'],
	);
	$fields = array_merge( $fields, function_exists( 'nhh_landing_hidden_fields' ) ? nhh_landing_hidden_fields() : array() );
	if ( function_exists( 'nhh_inquiry_has_turnstile' ) && nhh_inquiry_has_turnstile() ) {
		$fields[] = array( 'type' => 'turnstile', 'id' => 30, 'label' => 'Spam check' );
	}
	$visitor = '<p>Hi {Name (First):1.3},</p>'
		. '<p>Thanks for requesting our {nhh_guide_county} building guide. You can download it here:</p>'
		. '<p><a href="{nhh_guide_link}">Download the {nhh_guide_county} building guide (PDF)</a></p>'
		. '<p>It covers who issues permits, what lake lots need, and what to check before you buy, design or renovate. If you would like to talk through a property or a project, call us at (704) 966-0510.</p>'
		. '<p>Matt Phillips<br>Next Horizon Homes<br>(704) 966-0510 · NextHorizonHomes.com</p>';
	return array(
		'title'          => 'Guide: County building guide',
		'description'    => '',
		'labelPlacement' => 'top_label',
		'button'         => array( 'type' => 'text', 'text' => 'Get the free guide' ),
		'enableHoneypot' => true,
		'cssClass'       => 'nhh-landing-form nhh-guide-form',
		'fields'         => $fields,
		'notifications'  => array(
			'nhhguide0001' => array(
				'id'       => 'nhhguide0001',
				'name'     => 'Guide download to NHH',
				'isActive' => true,
				'event'    => 'form_submission',
				'toType'   => 'email',
				'from'     => 'website@nexthorizonhomes.com',
				'fromName' => 'Next Horizon Homes',
				'to'       => 'matt@nexthorizonhomes.com,mail@nexthorizonhomes.com',
				'replyTo'  => '{Email:2}',
				'subject'  => 'Guide download ({nhh_guide_county}): {Name (First):1.3} {Name (Last):1.6}',
				'message'  => '{all_fields}',
			),
			'nhhguide0002' => array(
				'id'       => 'nhhguide0002',
				'name'     => 'Guide link to the visitor',
				'isActive' => true,
				'event'    => 'form_submission',
				'toType'   => 'field',
				'from'     => 'website@nexthorizonhomes.com',
				'toField'  => '2',
				'to'       => '2',
				'fromName' => 'Next Horizon Homes',
				'subject'  => 'Your {nhh_guide_county} building guide',
				'message'  => $visitor,
			),
		),
		'confirmations'  => array(
			'nhhguide0003' => array(
				'id'        => 'nhhguide0003',
				'name'      => 'Download',
				'isDefault' => true,
				'type'      => 'message',
				'message'   => '<div class="nhh-thanks" data-nhh-guide="{nhh_guide_county}"><p class="nhh-thanks__title">Thank you, {Name (First):1.3}. Your guide is ready.</p>'
					. '<p><a class="nhh-guide-download" href="{nhh_guide_link}" target="_blank" rel="noopener">Download the {nhh_guide_county} guide (PDF)</a></p>'
					. '<p>We also emailed you the link. Questions about a property or a project? Call <a href="tel:+17049660510">(704) 966-0510</a>.</p></div>',
			),
		),
	);
}

/**
 * Create the form once Gravity Forms is active, and keep it in step with the definition.
 */
add_action(
	'wp_loaded',
	static function () {
		if ( ! class_exists( 'GFAPI' ) ) {
			return;
		}
		$sig  = NHH_GUIDE_FORM_REV . ( function_exists( 'nhh_inquiry_has_turnstile' ) && nhh_inquiry_has_turnstile() ? '+turnstile' : '' );
		$id   = (int) get_option( 'nhh_gf_guide' );
		$form = $id ? GFAPI::get_form( $id ) : false;
		$def  = nhh_guide_form_definition();
		if ( $form ) {
			if ( (string) get_option( 'nhh_gf_guide_rev' ) !== $sig ) {
				foreach ( array( 'fields', 'notifications', 'confirmations', 'button', 'cssClass' ) as $k ) {
					$form[ $k ] = $def[ $k ];
				}
				$form['enableHoneypot'] = true;
				if ( ! is_wp_error( GFAPI::update_form( $form, $id ) ) ) {
					update_option( 'nhh_gf_guide_rev', $sig );
				}
			}
			return;
		}
		$new = GFAPI::add_form( $def );
		if ( ! is_wp_error( $new ) ) {
			update_option( 'nhh_gf_guide', (int) $new );
			update_option( 'nhh_gf_guide_rev', $sig );
		}
	},
	11
);

/**
 * Is this the guide form?
 *
 * @param mixed $form Gravity Forms form array.
 */
function nhh_is_guide_form( $form ): bool {
	$id = (int) get_option( 'nhh_gf_guide' );
	return $id && is_array( $form ) && (int) ( $form['id'] ?? 0 ) === $id;
}

/**
 * {nhh_guide_link} and {nhh_guide_county} in the guide form's messages.
 */
add_filter(
	'gform_replace_merge_tags',
	static function ( $text, $form, $entry ) {
		if ( ! is_string( $text ) || false === strpos( $text, '{nhh_guide_' ) || ! nhh_is_guide_form( $form ) || ! is_array( $entry ) ) {
			return $text;
		}
		$county = sanitize_key( (string) rgar( $entry, '3' ) );
		$label  = nhh_guide_label( $county );
		return str_replace( array( '{nhh_guide_link}', '{nhh_guide_county}' ), array( esc_url( nhh_guide_url( $county ) ?: home_url( '/contact-us/' ) ), esc_html( $label ) ), $text );
	},
	10,
	3
);

/**
 * [nhh_guide_form kind="custom"]
 */
add_shortcode(
	'nhh_guide_form',
	static function ( $atts ) {
		$kind   = sanitize_key( $atts['kind'] ?? '' );
		$county = sanitize_key( $atts['county'] ?? '' );
		$id     = (int) get_option( 'nhh_gf_guide' );
		// Campaign fields and the guide_download event also on pages outside the landing template (0.6.33).
		if ( ! wp_script_is( 'nhh-landing', 'enqueued' ) && defined( 'NHH_CORE_URL' ) ) {
			wp_enqueue_script( 'nhh-landing', NHH_CORE_URL . 'assets/landing.js', array(), NHH_CORE_VERSION, true );
			wp_add_inline_script( 'nhh-landing', 'window.nhhLanding=' . wp_json_encode( array( 'page' => (string) get_post_field( 'post_name', get_queried_object_id() ) ) ) . ';', 'before' );
		}
		if ( $id && function_exists( 'gravity_form' ) ) {
			$values = array( 'nhh_guide_kind' => $kind );
			if ( isset( nhh_guide_counties()[ $county ] ) ) {
				$values['nhh_guide_county'] = $county;
				$GLOBALS['nhh_guide_preset'] = true; // Hide "Which guide?" when the page has already chosen it.
			}
			$html = gravity_form( $id, false, false, false, $values, true, 0, false );
			unset( $GLOBALS['nhh_guide_preset'] );
			return $html;
		}
		/**
		 * What to show where the guide form goes when Gravity Forms is not active.
		 *
		 * @param string $html Default: the phone number.
		 * @param string $kind custom|renovation.
		 */
		return (string) apply_filters( 'nhh_guide_form_fallback', '<p class="nhh-lp-form-fallback">Call us at <a href="tel:+17049660510">(704) 966-0510</a> and we will send you the guide for your county.</p>', $kind, $county );
	}
);

/**
 * When a location page has preset the guide, keep "Which guide?" in the form but hidden (0.6.34).
 */
add_filter(
	'gform_pre_render',
	static function ( $form ) {
		if ( empty( $GLOBALS['nhh_guide_preset'] ) || ! nhh_is_guide_form( $form ) ) {
			return $form;
		}
		foreach ( $form['fields'] as $field ) {
			if ( 3 === (int) $field->id ) {
				$field->visibility = 'hidden';
			}
		}
		return $form;
	}
);

/**
 * Add the download to JobTread as a New Lead, labeled as a guide download.
 */
add_action(
	'gform_after_submission',
	static function ( $entry, $form ) {
		if ( ! nhh_is_guide_form( $form ) || ! function_exists( 'nhh_jobtread_send_lead' ) ) {
			return;
		}
		if ( ! get_option( 'nhh_jobtread_key' ) || ! get_option( 'nhh_jobtread_enabled', true ) ) {
			return;
		}
		if ( ! empty( $entry['status'] ) && 'spam' === $entry['status'] ) {
			return;
		}
		$v      = static fn( $k ) => trim( (string) rgar( $entry, (string) $k ) );
		$county = nhh_guide_label( sanitize_key( $v( 3 ) ) ) ?: $v( 3 );
		$kind   = $v( 5 );
		$types  = array(
			'custom'     => 'Custom home',
			'renovation' => 'Renovation',
		);
		$track  = array();
		foreach ( array( 22 => 'utm_source', 23 => 'utm_medium', 24 => 'utm_campaign', 25 => 'utm_term', 26 => 'utm_content', 27 => 'gclid', 28 => 'fbclid' ) as $id => $key ) {
			if ( '' !== $v( $id ) ) {
				$track[] = $key . '=' . $v( $id );
			}
		}
		$extra = array( 'Downloaded the ' . $county . ' building guide. No project details given yet.' );
		if ( $track ) {
			$extra[] = 'Campaign: ' . implode( ', ', $track );
		}
		$result = nhh_jobtread_send_lead(
			array(
				'label'    => 'Website guide download: ' . $county . ' building guide',
				'extra'    => $extra,
				'first'    => $v( '1.3' ),
				'last'     => $v( '1.6' ),
				'email'    => $v( 2 ),
				'phone'    => '',
				'type'     => $types[ $kind ] ?? '',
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
				'Guide download was not added to JobTread',
				"A guide download was emailed as usual, but adding it to JobTread failed.\n\n" . $note . "\n\nOpen the entry: " . admin_url( 'admin.php?page=gf_entries&view=entry&id=' . (int) $form['id'] . '&lid=' . (int) $entry['id'] )
			);
		}
	},
	10,
	2
);
