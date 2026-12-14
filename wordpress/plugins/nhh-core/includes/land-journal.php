<?php
/**
 * Land Acquisition & Development page, its "Tell us about your property" form, and the
 * Journal (blog) page (0.6.6).
 *
 * - Creates the land form once Gravity Forms is active. It matches the current site's form:
 *   name, phone, email, property address or parcel number, approximate acreage, notes and
 *   the privacy consent, plus optional texting consent (0.6.24). Entries are emailed to Matt
 *   and sent to JobTread as a New Lead job (0.6.24).
 * - Creates /land-acquisition-development/ from the theme pattern and /blog/ ("Journal")
 *   as the posts page, unless those pages already exist, and trashes the untouched
 *   "Hello world!" sample post.
 *
 * @package NHH_Core
 */

defined( 'ABSPATH' ) || exit;

const NHH_LAND_FORM_REV = 3; // Raise when the form definition changes.

/**
 * The land form definition.
 */
function nhh_land_form_definition(): array {
	return array(
		'title'          => 'Land: tell us about your property',
		'description'    => '',
		'labelPlacement' => 'top_label',
		'button'         => array( 'type' => 'text', 'text' => 'Send us your property' ),
		'enableHoneypot' => true,
		'fields'         => array(
			array(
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
			array( 'type' => 'phone', 'id' => 3, 'label' => 'Phone', 'isRequired' => true, 'phoneFormat' => 'standard', 'layoutGridColumnSpan' => 6 ),
			array( 'type' => 'email', 'id' => 2, 'label' => 'Email', 'isRequired' => true, 'layoutGridColumnSpan' => 6 ),
			array( 'type' => 'text', 'id' => 4, 'label' => 'Property address or parcel number', 'isRequired' => true ),
			array( 'type' => 'text', 'id' => 5, 'label' => 'Approximate acreage', 'isRequired' => true ),
			array( 'type' => 'textarea', 'id' => 6, 'label' => 'Anything we should know?' ),
			array(
				'type'          => 'consent',
				'id'            => 10,
				'label'         => 'Text messages (optional)',
				'isRequired'    => false,
				'checkboxLabel' => NHH_SMS_CONSENT_TEXT,
				'inputs'        => array(
					array( 'id' => '10.1', 'label' => 'Text messages', 'name' => '' ),
					array( 'id' => '10.2', 'label' => 'Text', 'name' => '', 'isHidden' => true ),
					array( 'id' => '10.3', 'label' => 'Description', 'name' => '', 'isHidden' => true ),
				),
			),
			array(
				'type'          => 'consent',
				'id'            => 7,
				'label'         => 'Consent',
				'isRequired'    => true,
				'checkboxLabel' => 'I have read and accept the <a href="/privacy-policy/" target="_blank">Privacy Policy</a>',
				'inputs'        => array(
					array( 'id' => '7.1', 'label' => 'Consent', 'name' => '' ),
					array( 'id' => '7.2', 'label' => 'Text', 'name' => '', 'isHidden' => true ),
					array( 'id' => '7.3', 'label' => 'Description', 'name' => '', 'isHidden' => true ),
				),
			),
			array( 'type' => 'hidden', 'id' => 8, 'label' => 'Page', 'defaultValue' => '{embed_post:post_title}' ),
			array( 'type' => 'hidden', 'id' => 9, 'label' => 'Page address', 'defaultValue' => '{embed_url}' ),
		),
		'notifications'  => array(
			'nhhland0001' => array(
				'id'       => 'nhhland0001',
				'name'     => 'New land submission to NHH',
				'isActive' => true,
				'event'    => 'form_submission',
				'toType'   => 'email',
				'from'     => 'website@nexthorizonhomes.com',
				'fromName' => 'Next Horizon Homes',
				'to'       => 'matt@nexthorizonhomes.com,mail@nexthorizonhomes.com',
				'replyTo'  => '{Email:2}',
				'subject'  => 'Land submission: {Property address or parcel number:4} ({Approximate acreage:5} acres)',
				'message'  => '{all_fields}',
			),
		),
		'confirmations'  => array(
			'nhhland0002' => array(
				'id'        => 'nhhland0002',
				'name'      => 'Thank you',
				'isDefault' => true,
				'type'      => 'message',
				'message'   => '<div class="nhh-thanks"><p class="nhh-thanks__title">Thank you, {Name (First):1.3}.</p><p>We have your property details. We will review the land and the basic factors that affect what could be built there, and if it looks like a potential fit we will reach out to talk through your options.</p><p>If you would rather talk sooner, call <a href="tel:+17049660510">(704) 966-0510</a>.</p></div>',
			),
		),
	);
}

add_action(
	'wp_loaded',
	static function () {
		// Pages (once).
		if ( ! get_option( 'nhh_land_journal_done' ) && function_exists( 'nhh_ensure_page' ) ) {
			nhh_ensure_page( 'land-acquisition-development', __( 'Land Acquisition & Development', 'nhh-core' ), 'nhh/land-acquisition' );
			$blog = get_page_by_path( 'blog' );
			if ( ! $blog ) {
				$blog_id = wp_insert_post(
					array(
						'post_type'   => 'page',
						'post_status' => 'publish',
						'post_title'  => __( 'Journal', 'nhh-core' ),
						'post_name'   => 'blog',
					)
				);
			} else {
				$blog_id = $blog->ID;
				if ( 'publish' !== $blog->post_status ) {
					wp_update_post( array( 'ID' => $blog_id, 'post_status' => 'publish' ) );
				}
			}
			if ( $blog_id && ! is_wp_error( $blog_id ) && ! get_option( 'page_for_posts' ) ) {
				update_option( 'page_for_posts', (int) $blog_id );
			}
			// WordPress's sample post would sit among the imported articles: move it to the trash
			// if it is still untouched.
			$hello = get_page_by_path( 'hello-world', OBJECT, 'post' );
			if ( $hello && false !== strpos( $hello->post_content, 'This is your first post' ) ) {
				wp_trash_post( $hello->ID );
			}
			flush_rewrite_rules();
			update_option( 'nhh_land_journal_done', 1, false );
		}

		// Land form.
		if ( ! class_exists( 'GFAPI' ) ) {
			return;
		}
		$id   = (int) get_option( 'nhh_gf_land_form_id' );
		$form = $id ? GFAPI::get_form( $id ) : false;
		if ( $form ) {
			if ( (int) get_option( 'nhh_gf_land_form_rev' ) < NHH_LAND_FORM_REV ) {
				$def                    = nhh_land_form_definition();
				$form['fields']         = $def['fields'];
				$form['notifications']  = $def['notifications'];
				$form['confirmations']  = $def['confirmations'];
				$form['button']         = $def['button'];
				$form['enableHoneypot'] = true;
				if ( ! is_wp_error( GFAPI::update_form( $form, $id ) ) ) {
					update_option( 'nhh_gf_land_form_rev', NHH_LAND_FORM_REV );
				}
			}
			return;
		}
		$new = GFAPI::add_form( nhh_land_form_definition() );
		if ( ! is_wp_error( $new ) ) {
			update_option( 'nhh_gf_land_form_id', (int) $new );
			update_option( 'nhh_gf_land_form_rev', NHH_LAND_FORM_REV );
		}
	},
	20
);

/**
 * Send each land submission to JobTread as a New Lead (customer, contact, location, job).
 */
add_action(
	'gform_after_submission',
	static function ( $entry, $form ) {
		if ( (int) ( $form['id'] ?? 0 ) !== (int) get_option( 'nhh_gf_land_form_id' ) ) {
			return;
		}
		if ( ! function_exists( 'nhh_jobtread_send_lead' ) || ! get_option( 'nhh_jobtread_key' ) || ! get_option( 'nhh_jobtread_enabled', true ) ) {
			return;
		}
		if ( ! empty( $entry['status'] ) && 'spam' === $entry['status'] ) {
			return;
		}
		$v      = static fn( $k ) => trim( (string) rgar( $entry, (string) $k ) );
		$in     = array(
			'kind'     => 'land',
			'first'    => $v( '1.3' ),
			'last'     => $v( '1.6' ),
			'email'    => $v( 2 ),
			'phone'    => $v( 3 ),
			'type'     => 'Land',
			'location' => $v( 4 ),
			'acreage'  => $v( 5 ),
			'lot'      => '',
			'timeline' => '',
			'message'  => $v( 6 ),
			'page'     => $v( 8 ),
			'url'      => $v( 9 ),
			'sms'      => '' !== $v( '10.1' ),
		);
		$result = nhh_jobtread_send_lead( $in );
		$ok     = ! is_wp_error( $result );
		$note   = $ok ? $result : 'JobTread error: ' . $result->get_error_message();
		GFAPI::add_note( (int) $entry['id'], 0, 'NHH', $note, 'nhh-jobtread', $ok ? 'success' : 'error' );
		if ( ! $ok ) {
			wp_mail(
				get_option( 'admin_email' ),
				'Land submission was not added to JobTread',
				"A land submission was emailed as usual, but adding it to JobTread failed.\n\n" . $note . "\n\nOpen the entry: " . admin_url( 'admin.php?page=gf_entries&view=entry&id=' . (int) $form['id'] . '&lid=' . (int) $entry['id'] )
			);
		}
	},
	10,
	2
);
