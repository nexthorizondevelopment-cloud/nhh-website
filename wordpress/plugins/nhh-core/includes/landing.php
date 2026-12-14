<?php
/**
 * Luxury landing pages (0.6.28): Luxury Custom Homes and Luxury Home Renovations.
 *
 * - Two short Gravity Forms, created once and kept up to date (like the main inquiry form).
 *   Each submission is emailed, saved as an entry and added to JobTread as a New Lead,
 *   labeled with the service and the page, plus any campaign parameters (utm_*, gclid, fbclid).
 * - [nhh_landing_form kind="custom|renovation"] places the form; without Gravity Forms it
 *   shows the phone number instead.
 * - The two pages are created once as drafts (template "Landing page", Yoast title and
 *   description). Publishing is left to Matt.
 * - assets/landing.js: fills the campaign fields, scrolls to the form, and sends GA4 events
 *   for a successful inquiry (generate_lead, once per submission) and for phone taps
 *   (phone_call_click), each tagged with the page.
 *
 * @package NHH_Core
 */

defined( 'ABSPATH' ) || exit;

const NHH_LANDING_FORM_REV = 4; // Raise when a form definition below changes.

/**
 * The two landing pages.
 */
function nhh_landing_pages(): array {
	return array(
		'custom'     => array(
			'slug'    => 'luxury-custom-homes',
			'title'   => 'Luxury Custom Homes from Lake Norman to Lake Hickory',
			'pattern' => 'nhh/landing-custom-homes',
			'service' => 'Luxury custom home',
			'type'    => 'Custom home',
			'seo'     => array( 'Luxury Custom Homes, Lake Norman to Lake Hickory | Next Horizon Homes', 'Luxury custom home builder from Lake Norman to Lake Hickory. Talk with us before you buy land or hire an architect, and work through the lot, plans and budget first.' ),
		),
		'renovation' => array(
			'slug'    => 'luxury-home-renovations',
			'title'   => 'Luxury Home Renovations from Lake Norman to Lake Hickory',
			'pattern' => 'nhh/landing-renovations',
			'service' => 'Luxury renovation',
			'type'    => 'Renovation',
			'seo'     => array( 'Luxury Home Renovations, Lake Norman to Lake Hickory | Next Horizon Homes', 'Whole-home renovations, major additions and new layouts from Lake Norman to Lake Hickory. Work through plans, selections and budget with us before construction starts.' ),
		),
	);
}

/**
 * Hidden fields shared by both forms: where the inquiry came from.
 */
function nhh_landing_hidden_fields(): array {
	$out  = array(
		array( 'type' => 'hidden', 'id' => 20, 'label' => 'Page', 'defaultValue' => '{embed_post:post_title}' ),
		array( 'type' => 'hidden', 'id' => 21, 'label' => 'Page address', 'defaultValue' => '{embed_url}' ),
	);
	$keys = array( 22 => 'utm_source', 23 => 'utm_medium', 24 => 'utm_campaign', 25 => 'utm_term', 26 => 'utm_content', 27 => 'gclid', 28 => 'fbclid' );
	foreach ( $keys as $id => $key ) {
		$out[] = array( 'type' => 'hidden', 'id' => $id, 'label' => $key, 'cssClass' => 'nhh-track-' . $key, 'allowsPrepopulate' => true, 'inputName' => $key );
	}
	return $out;
}

/**
 * Fields shared by both forms.
 */
function nhh_landing_contact_fields(): array {
	$call = array(
		'actionType' => 'show',
		'logicType'  => 'all',
		'rules'      => array( array( 'fieldId' => 3, 'operator' => 'is', 'value' => 'Please call me' ) ),
	);
	return array(
		'name'    => array(
			'type'       => 'name',
			'id'         => 1,
			'label'      => 'Name',
			'isRequired' => true,
			'nameFormat' => 'advanced',
			'inputs'     => array(
				array( 'id' => '1.2', 'label' => 'Prefix', 'isHidden' => true ),
				array( 'id' => '1.3', 'label' => 'First' ),
				array( 'id' => '1.4', 'label' => 'Middle', 'isHidden' => true ),
				array( 'id' => '1.6', 'label' => 'Last' ),
				array( 'id' => '1.8', 'label' => 'Suffix', 'isHidden' => true ),
			),
		),
		'email'   => array( 'type' => 'email', 'id' => 2, 'label' => 'Email', 'isRequired' => true ),
		'reach'   => array(
			'type'          => 'radio',
			'id'            => 3,
			'label'         => 'How should we reach you?',
			'isRequired'    => true,
			'defaultValue'  => 'Email is fine',
			'choices'       => array(
				array( 'text' => 'Email is fine', 'value' => 'Email is fine', 'isSelected' => true ),
				array( 'text' => 'Please call me', 'value' => 'Please call me' ),
			),
			'cssClass'      => 'gf_list_inline',
		),
		'phone'   => array( 'type' => 'phone', 'id' => 4, 'label' => 'Best number to call', 'isRequired' => true, 'phoneFormat' => 'standard', 'conditionalLogic' => $call ),
		'sms'     => array(
			'type'             => 'consent',
			'id'               => 12,
			'label'            => 'Text messages (optional)',
			'isRequired'       => false,
			'checkboxLabel'    => NHH_SMS_CONSENT_TEXT,
			'conditionalLogic' => $call,
			'inputs'           => array(
				array( 'id' => '12.1', 'label' => 'Text messages', 'name' => '' ),
				array( 'id' => '12.2', 'label' => 'Text', 'name' => '', 'isHidden' => true ),
				array( 'id' => '12.3', 'label' => 'Description', 'name' => '', 'isHidden' => true ),
			),
		),
		'privacy' => array(
			'type'          => 'consent',
			'id'            => 11,
			'label'         => 'Consent',
			'isRequired'    => true,
			'checkboxLabel' => 'I have read and accept the <a href="/privacy-policy/" target="_blank">Privacy Policy</a>',
			'inputs'        => array(
				array( 'id' => '11.1', 'label' => 'Consent', 'name' => '' ),
				array( 'id' => '11.2', 'label' => 'Text', 'name' => '', 'isHidden' => true ),
				array( 'id' => '11.3', 'label' => 'Description', 'name' => '', 'isHidden' => true ),
			),
		),
		'timeline' => array(
			'type'        => 'select',
			'id'          => 9,
			'label'       => 'When would you like to start?',
			'placeholder' => 'Choose one',
			'choices'     => array_map( static fn( $l ) => array( 'text' => $l, 'value' => $l ), array( 'As soon as possible', '3-6 Months', '6-12 Months', '12+ Months', 'Not sure yet' ) ),
		),
	);
}

/**
 * The form definition for one landing page.
 *
 * @param string $kind custom|renovation.
 */
function nhh_landing_form_definition( string $kind ): array {
	$c   = nhh_landing_contact_fields();
	$opt = static fn( array $pairs ) => array_map( static fn( $t, $v ) => array( 'text' => $t, 'value' => $v ), array_keys( $pairs ), $pairs );
	if ( 'custom' === $kind ) {
		$title  = 'Discuss your custom home';
		$button = 'Send to Next Horizon Homes';
		$fields = array(
			$c['name'],
			$c['email'],
			$c['reach'],
			$c['phone'],
			array(
				'type'       => 'radio',
				'id'         => 5,
				'label'      => 'Where are you with the land?',
				'isRequired' => true,
				// Values match the lot field in JobTread.
				'choices'    => $opt(
					array(
						'I own a lot'                      => 'Yes',
						'I am under contract on a property' => 'No - but under contract',
						'I am still looking for land'      => 'Currently searching',
					)
				),
			),
			array(
				'type'             => 'text',
				'id'               => 6,
				'label'            => 'Property address or town (optional)',
				'conditionalLogic' => array(
					'actionType' => 'show',
					'logicType'  => 'any',
					'rules'      => array(
						array( 'fieldId' => 5, 'operator' => 'is', 'value' => 'Yes' ),
						array( 'fieldId' => 5, 'operator' => 'is', 'value' => 'No - but under contract' ),
					),
				),
			),
			array(
				'type'       => 'radio',
				'id'         => 7,
				'label'      => 'Do you have plans yet?',
				'isRequired' => true,
				'choices'    => $opt(
					array(
						'Not yet'                                => 'Not yet',
						'I am working with an architect or designer' => 'Working with an architect or designer',
						'I have plans'                           => 'Has plans',
					)
				),
			),
			array(
				'type'        => 'select',
				'id'          => 13,
				'label'       => 'Planned construction budget, not counting land',
				'isRequired'  => true,
				'placeholder' => 'Choose one',
				'description' => NHH_BUDGET_HELP,
				'choices'     => array_map( static fn( $l ) => array( 'text' => $l, 'value' => $l ), nhh_inquiry_budgets( 'custom' ) ),
			),
			$c['timeline'],
			array( 'type' => 'textarea', 'id' => 8, 'label' => 'Tell us about the home you have in mind (optional)', 'description' => 'Views, size, how you live, what matters most. A few sentences is plenty.' ),
		);
	} else {
		$title  = 'Discuss your renovation';
		$button = 'Send to Next Horizon Homes';
		$fields = array(
			$c['name'],
			$c['email'],
			$c['reach'],
			$c['phone'],
			array( 'type' => 'text', 'id' => 5, 'label' => 'Where is the home?', 'isRequired' => true, 'description' => 'Street address or town.' ),
			array(
				'type'       => 'checkbox',
				'id'         => 6,
				'label'      => 'What do you want to change?',
				'isRequired' => true,
				'description' => 'Choose all that apply.',
				'choices'    => array_map(
					static fn( $l ) => array( 'text' => $l, 'value' => $l ),
					$labels = array( 'The whole house', 'A major addition', 'The layout of several rooms', 'Kitchen', 'Primary suite', 'Connecting the house to outdoor living', 'Basement', 'Something else' )
				),
				'inputs'     => array_map( static fn( $i, $l ) => array( 'id' => '6.' . ( $i + 1 ), 'label' => $l, 'name' => '' ), array_keys( $labels ), $labels ),
			),
			array(
				'type'        => 'select',
				'id'          => 13,
				'label'       => 'Planned renovation budget',
				'isRequired'  => true,
				'placeholder' => 'Choose one',
				'description' => NHH_BUDGET_HELP,
				'choices'     => array_map( static fn( $l ) => array( 'text' => $l, 'value' => $l ), nhh_inquiry_budgets( 'renovation' ) ),
			),
			array( 'type' => 'textarea', 'id' => 7, 'label' => 'Tell us more (optional)', 'description' => 'Which rooms, what is not working today, and how you want the house to work.' ),
			$c['timeline'],
		);
	}
	$fields[] = $c['sms'];
	$fields[] = $c['privacy'];
	$fields   = array_merge( $fields, nhh_landing_hidden_fields() );
	if ( function_exists( 'nhh_inquiry_has_turnstile' ) && nhh_inquiry_has_turnstile() ) {
		$fields[] = array( 'type' => 'turnstile', 'id' => 30, 'label' => 'Spam check' );
	}
	$page = nhh_landing_pages()[ $kind ];
	return array(
		'title'          => 'Landing: ' . $page['service'],
		'description'    => '',
		'labelPlacement' => 'top_label',
		'button'         => array( 'type' => 'text', 'text' => $button ),
		'enableHoneypot' => true,
		'cssClass'       => 'nhh-landing-form',
		'fields'         => $fields,
		'notifications'  => array(
			'nhhlanding0001' => array(
				'id'       => 'nhhlanding0001',
				'name'     => 'New landing page inquiry to NHH',
				'isActive' => true,
				'event'    => 'form_submission',
				'toType'   => 'email',
				'from'     => 'website@nexthorizonhomes.com',
				'fromName' => 'Next Horizon Homes',
				'to'       => 'matt@nexthorizonhomes.com,mail@nexthorizonhomes.com',
				'replyTo'  => '{Email:2}',
				'subject'  => $page['service'] . ' inquiry: {Name (First):1.3} {Name (Last):1.6}',
				'message'  => '{all_fields}',
			),
		),
		'confirmations'  => array(
			'nhhlanding0002' => array(
				'id'        => 'nhhlanding0002',
				'name'      => 'Thank you',
				'isDefault' => true,
				'type'      => 'message',
				'message'   => '<div class="nhh-thanks" data-nhh-lead="' . esc_attr( $kind ) . '"><p class="nhh-thanks__title">Thank you, {Name (First):1.3}. We received your inquiry.</p><p>We will reach out to talk through your project. If you would rather talk now, call <a href="tel:+17049660510">(704) 966-0510</a>.</p></div>',
			),
		),
	);
}

/**
 * Create the forms once Gravity Forms is active, and keep them in step with the definitions.
 */
add_action(
	'wp_loaded',
	static function () {
		if ( ! class_exists( 'GFAPI' ) ) {
			return;
		}
		foreach ( array_keys( nhh_landing_pages() ) as $kind ) {
			$sig  = NHH_LANDING_FORM_REV . ( function_exists( 'nhh_inquiry_has_turnstile' ) && nhh_inquiry_has_turnstile() ? '+turnstile' : '' );
			$id   = (int) get_option( 'nhh_gf_landing_' . $kind );
			$form = $id ? GFAPI::get_form( $id ) : false;
			$def  = nhh_landing_form_definition( $kind );
			if ( $form ) {
				if ( (string) get_option( 'nhh_gf_landing_' . $kind . '_rev' ) !== $sig ) {
					foreach ( array( 'fields', 'notifications', 'confirmations', 'button', 'cssClass' ) as $k ) {
						$form[ $k ] = $def[ $k ];
					}
					$form['enableHoneypot'] = true;
					if ( ! is_wp_error( GFAPI::update_form( $form, $id ) ) ) {
						update_option( 'nhh_gf_landing_' . $kind . '_rev', $sig );
					}
				}
				continue;
			}
			$new = GFAPI::add_form( $def );
			if ( ! is_wp_error( $new ) ) {
				update_option( 'nhh_gf_landing_' . $kind, (int) $new );
				update_option( 'nhh_gf_landing_' . $kind . '_rev', $sig );
			}
		}
	}
);

/**
 * [nhh_landing_form kind="custom"]
 */
add_shortcode(
	'nhh_landing_form',
	static function ( $atts ) {
		$kind = sanitize_key( $atts['kind'] ?? 'custom' );
		$id   = (int) get_option( 'nhh_gf_landing_' . $kind );
		if ( $id && function_exists( 'gravity_form' ) ) {
			return gravity_form( $id, false, false, false, null, true, 0, false );
		}
		/**
		 * What to show where the form goes when Gravity Forms is not active.
		 *
		 * @param string $html Default: the phone number.
		 * @param string $kind custom|renovation.
		 */
		return (string) apply_filters( 'nhh_landing_form_fallback', '<p class="nhh-lp-form-fallback">Call us at <a href="tel:+17049660510">(704) 966-0510</a> to talk about your project.</p>', $kind );
	}
);

/**
 * Which landing form an entry belongs to ('' if none).
 *
 * @param int $form_id Gravity Forms form ID.
 */
function nhh_landing_kind_for_form( int $form_id ): string {
	foreach ( array_keys( nhh_landing_pages() ) as $kind ) {
		if ( $form_id && (int) get_option( 'nhh_gf_landing_' . $kind ) === $form_id ) {
			return $kind;
		}
	}
	return '';
}

/**
 * The lead details from a landing page entry, in the shape nhh_jobtread_send_lead() takes.
 *
 * @param array  $entry Gravity Forms entry.
 * @param string $kind  custom|renovation.
 */
function nhh_landing_lead_from_entry( array $entry, string $kind ): array {
	$v     = static fn( $k ) => trim( (string) rgar( $entry, (string) $k ) );
	$page  = nhh_landing_pages()[ $kind ];
	$track = array();
	foreach ( array( 22 => 'utm_source', 23 => 'utm_medium', 24 => 'utm_campaign', 25 => 'utm_term', 26 => 'utm_content', 27 => 'gclid', 28 => 'fbclid' ) as $id => $key ) {
		if ( '' !== $v( $id ) ) {
			$track[] = $key . '=' . $v( $id );
		}
	}
	$extra = array( 'Callback requested: ' . ( 'Please call me' === $v( 3 ) ? 'yes' : 'no, email is fine' ) );
	if ( '' !== $v( 13 ) ) {
		$extra[] = 'Budget: ' . $v( 13 );
	}
	if ( 'custom' === $kind ) {
		$extra[]  = 'Plans: ' . ( $v( 7 ) ?: 'not given' );
		$location = $v( 6 );
		$lot      = $v( 5 );
		$message  = $v( 8 );
	} else {
		$changes = array();
		foreach ( $entry as $key => $value ) {
			if ( preg_match( '/^6\.\d+$/', (string) $key ) && '' !== trim( (string) $value ) ) {
				$changes[] = trim( (string) $value );
			}
		}
		$extra[]  = 'Wants to change: ' . ( $changes ? implode( ', ', $changes ) : 'not given' );
		$location = $v( 5 );
		$lot      = '';
		$message  = $v( 7 );
	}
	if ( $track ) {
		$extra[] = 'Campaign: ' . implode( ', ', $track );
	}
	return array(
		'label'    => 'Website inquiry: ' . $page['service'] . ' (landing page)',
		'extra'    => $extra,
		'first'    => $v( '1.3' ),
		'last'     => $v( '1.6' ),
		'email'    => $v( 2 ),
		'phone'    => 'Please call me' === $v( 3 ) ? $v( 4 ) : '',
		'type'     => $page['type'],
		'location' => $location,
		'lot'      => $lot,
		'timeline' => 'Not sure yet' === $v( 9 ) ? '' : $v( 9 ),
		'message'  => $message,
		'page'     => $v( 20 ) ?: $page['title'],
		'url'      => $v( 21 ),
		'sms'      => '' !== $v( '12.1' ),
	);
}

add_action(
	'gform_after_submission',
	static function ( $entry, $form ) {
		$kind = nhh_landing_kind_for_form( (int) ( $form['id'] ?? 0 ) );
		if ( '' === $kind || ! function_exists( 'nhh_jobtread_send_lead' ) ) {
			return;
		}
		if ( ! get_option( 'nhh_jobtread_key' ) || ! get_option( 'nhh_jobtread_enabled', true ) ) {
			return;
		}
		if ( ! empty( $entry['status'] ) && 'spam' === $entry['status'] ) {
			return;
		}
		$result = nhh_jobtread_send_lead( nhh_landing_lead_from_entry( $entry, $kind ) );
		$ok     = ! is_wp_error( $result );
		$note   = $ok ? $result : 'JobTread error: ' . $result->get_error_message();
		GFAPI::add_note( (int) $entry['id'], 0, 'NHH', $note, 'nhh-jobtread', $ok ? 'success' : 'error' );
		if ( ! $ok ) {
			wp_mail(
				get_option( 'admin_email' ),
				'Landing page inquiry was not added to JobTread',
				"A landing page inquiry was emailed as usual, but adding it to JobTread failed.\n\n" . $note . "\n\nOpen the entry: " . admin_url( 'admin.php?page=gf_entries&view=entry&id=' . (int) $form['id'] . '&lid=' . (int) $entry['id'] )
			);
		}
	},
	10,
	2
);

/**
 * Create the two pages once, as drafts. Never touches them again (Matt edits and publishes).
 */
add_action(
	'wp_loaded',
	static function () {
		$rev = (int) get_option( 'nhh_landing_pages_rev' );
		if ( $rev >= 3 ) {
			return;
		}
		foreach ( nhh_landing_pages() as $page ) {
			$existing = get_posts( array( 'post_type' => 'page', 'name' => $page['slug'], 'post_status' => array( 'draft', 'pending', 'publish', 'private' ), 'numberposts' => 1 ) );
			if ( $existing ) {
				// 0.6.29: new title and Yoast meta (Lake Norman to Lake Hickory), only while still a draft.
				if ( 'draft' === $existing[0]->post_status ) {
					wp_update_post( array( 'ID' => $existing[0]->ID, 'post_title' => $page['title'] ) );
					update_post_meta( $existing[0]->ID, '_yoast_wpseo_title', $page['seo'][0] );
					update_post_meta( $existing[0]->ID, '_yoast_wpseo_metadesc', $page['seo'][1] );
				}
				// 0.6.31: make sure the page uses the landing template (logo and phone only, no page title),
				// in case it was created before the theme offered that template.
				if ( 'page-landing' !== get_page_template_slug( $existing[0]->ID ) ) {
					update_post_meta( $existing[0]->ID, '_wp_page_template', 'page-landing' );
				}
				continue;
			}
			if ( $rev >= 1 ) {
				continue; // Created before and since deleted: leave it gone.
			}
			$id = wp_insert_post(
				array(
					'post_type'     => 'page',
					'post_status'   => 'draft',
					'post_title'    => $page['title'],
					'post_name'     => $page['slug'],
					'post_content'  => '<!-- wp:pattern {"slug":"' . $page['pattern'] . '"} /-->',
					'page_template' => 'page-landing',
				)
			);
			if ( $id && ! is_wp_error( $id ) ) {
				update_post_meta( $id, '_wp_page_template', 'page-landing' );
				update_post_meta( $id, '_yoast_wpseo_title', $page['seo'][0] );
				update_post_meta( $id, '_yoast_wpseo_metadesc', $page['seo'][1] );
			}
		}
		update_option( 'nhh_landing_pages_rev', 3, false );
	}
);

/**
 * The landing page script, on pages that use the landing template.
 */
add_action(
	'wp_enqueue_scripts',
	static function () {
		if ( ! is_page() || 'page-landing' !== get_page_template_slug() ) {
			return;
		}
		$kind = '';
		foreach ( nhh_landing_pages() as $k => $page ) {
			if ( get_post_field( 'post_name', get_queried_object_id() ) === $page['slug'] ) {
				$kind = $k;
			}
		}
		wp_enqueue_script( 'nhh-landing', NHH_CORE_URL . 'assets/landing.js', array(), NHH_CORE_VERSION, true );
		wp_add_inline_script( 'nhh-landing', 'window.nhhLanding=' . wp_json_encode( array( 'page' => $kind ?: get_post_field( 'post_name', get_queried_object_id() ) ) ) . ';', 'before' );
	}
);


/**
 * The landing pages keep saved copies of their content, so the sticky call button
 * still says "Call Now" there. Show the number itself, so call tracking can find it.
 */
add_filter(
	'render_block',
	static function ( string $html, array $block ): string {
		if ( 'core/paragraph' !== ( $block['blockName'] ?? '' ) || false === strpos( $html, 'nhh-lp-sticky__call' ) ) {
			return $html;
		}
		return str_replace( '>Call Now</a>', '>(704) 966-0510</a>', $html );
	},
	10,
	2
);
