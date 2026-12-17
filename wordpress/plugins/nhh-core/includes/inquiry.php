<?php
/**
 * Inquiry form and JobTread hand-off.
 *
 * - Creates the "Start a conversation" Gravity Forms form once, when Gravity Forms is active.
 * - Settings → JobTread: the JobTread grant key (entered by NHH, never stored in code).
 * - Each inquiry becomes a JobTread customer (Status: New Lead, Lead Source: Website) with a
 *   contact, and, when a property location is given, a location and a job (Status: New Lead).
 *   An existing customer with the same email is reused instead of duplicated.
 * - The result is written to the entry's notes; if JobTread fails, the site emails the admin.
 *
 * @package NHH_Core
 */

defined( 'ABSPATH' ) || exit;

const NHH_JOBTREAD_ENDPOINT = 'https://api.jobtread.com/pave';
const NHH_INQUIRY_FORM_REV  = 7; // Raise when the form definition changes.

/**
 * The texting consent wording (shown on the form and kept with each entry).
 */
const NHH_SMS_CONSENT_TEXT = 'I agree to receive text messages from Next Horizon Homes at the number I provided about my project inquiry, appointment scheduling, and project updates. Message frequency varies. Message and data rates may apply. Reply STOP to opt out or HELP for help. Text consent is optional and is not required to submit this form or purchase services.';

/**
 * Whether the form should carry a Turnstile spam check: only when the official
 * Gravity Forms Cloudflare Turnstile Add-On is active AND its keys are saved.
 * A Turnstile field without a site key blocks every submission, so anything
 * less leaves the field off (the honeypot still runs).
 */
function nhh_inquiry_has_turnstile(): bool {
	$ready = false;
	if ( class_exists( 'GF_Fields' ) && GF_Fields::get( 'turnstile' ) ) {
		$settings = get_option( 'gravityformsaddon_gravityformsturnstile_settings' );
		$ready    = is_array( $settings ) && '' !== trim( implode( '', array_map( 'strval', array_filter( $settings, 'is_scalar' ) ) ) );
	}
	return (bool) apply_filters( 'nhh_inquiry_turnstile', $ready );
}

/**
 * What the saved form must match: the definition revision, plus whether Turnstile is on.
 */
function nhh_inquiry_form_signature(): string {
	return NHH_INQUIRY_FORM_REV . ( nhh_inquiry_has_turnstile() ? '+turnstile' : '' );
}

/**
 * JobTread IDs for NHH's organization and custom fields (not secrets).
 */
function nhh_jobtread_ids(): array {
	return apply_filters(
		'nhh_jobtread_ids',
		array(
			'organization'      => '22P95s88xVD9',
			'contact_email'     => '22P95s8yTspw',
			'contact_phone'     => '22P95s9BtVvt',
			'customer_source'   => '22P99dNhYsgq', // Lead Source.
			'customer_status'   => '22PHeijz7wdY', // Status.
			'customer_notes'    => '22P99dQZWwyT', // Notes.
			'customer_timeline' => '22PEPUsDe2uH', // How soon would you like the build to start?
			'customer_lot'      => '22PEPVQk92cB', // Do you own the lot (land) yet?
			'job_status'        => '22P95s8yZUJH', // Status.
			'job_type'          => '22PPMjU4bFcy', // Job Type.
		)
	);
}

/**
 * Project type choices: label => array( job name suffix, JobTread Job Type or '' ).
 */
function nhh_inquiry_project_types(): array {
	return array(
		'Custom home'     => array( 'Custom', 'New Construction' ),
		'Build on my lot' => array( 'Custom', 'New Construction' ),
		'One of your home plans' => array( 'Custom', 'New Construction' ),
		'ADU or guest house' => array( 'ADU', 'New Construction' ),
		'Outdoor living'  => array( 'Outdoor', 'Reno' ),
		'Renovation'      => array( 'Reno', 'Reno' ),
		'Not sure yet'    => array( 'Lead', '' ),
	);
}

/**
 * Budget choices shown on the inquiry forms, by project kind. The lowest band is the
 * minimum project size Matt approved on Dec 10, 2026: $1 million for a custom home
 * (construction, not counting land) and $100,000 for a renovation.
 */
function nhh_inquiry_budgets( string $kind ): array {
	return 'renovation' === $kind
		? array( '$100,000 to $200,000', '$200,000 to $400,000', '$400,000 to $750,000', '$750,000 or more', 'Not sure yet' )
		: array( '$1 million to $1.5 million', '$1.5 million to $2.5 million', '$2.5 million or more', 'Not sure yet' );
}

const NHH_BUDGET_HELP = 'A range helps us have the right first conversation. It is not a commitment, and "Not sure yet" is a fine answer.';

/**
 * The form definition (field IDs are fixed; the JobTread hand-off relies on them).
 */
function nhh_inquiry_form_definition(): array {
	$choices = static fn( array $labels ) => array_map( static fn( $l ) => array( 'text' => $l, 'value' => $l ), $labels );
	$build   = array( 'Custom home', 'Build on my lot', 'One of your home plans', 'ADU or guest house' );
	// Spam check from the official Turnstile add-on, once it is installed and has its keys.
	$turnstile = nhh_inquiry_has_turnstile() ? array( array( 'type' => 'turnstile', 'id' => 13, 'label' => 'Spam check' ) ) : array();
	return array(
		'title'          => 'Start a conversation',
		'description'    => '',
		'labelPlacement' => 'top_label',
		'button'         => array( 'type' => 'text', 'text' => 'Send my project' ),
		'enableHoneypot' => true,
		'fields'         => array_merge( array(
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
			array( 'type' => 'email', 'id' => 2, 'label' => 'Email', 'isRequired' => true, 'layoutGridColumnSpan' => 6 ),
			array( 'type' => 'phone', 'id' => 3, 'label' => 'Phone', 'isRequired' => true, 'phoneFormat' => 'standard', 'layoutGridColumnSpan' => 6 ),
			array(
				'type'        => 'select',
				'id'          => 4,
				'label'       => 'What are you planning?',
				'isRequired'  => true,
				'placeholder' => 'Choose one',
				'choices'     => $choices( array_keys( nhh_inquiry_project_types() ) ),
			),
			array( 'type' => 'text', 'id' => 5, 'label' => 'Property address or town', 'description' => 'Where the home or project is, if you know.' ),
			array(
				'type'             => 'select',
				'id'               => 6,
				'label'            => 'Do you own the lot yet?',
				'placeholder'      => 'Choose one',
				'choices'          => $choices( array( 'Yes', 'No', 'No - but under contract', 'Currently searching', 'Would like help finding land' ) ),
				'conditionalLogic' => array(
					'actionType' => 'show',
					'logicType'  => 'any',
					'rules'      => array_map( static fn( $v ) => array( 'fieldId' => 4, 'operator' => 'is', 'value' => $v ), $build ),
				),
			),
			array(
				'type'             => 'select',
				'id'               => 16,
				'label'            => 'Do you own the home?',
				'placeholder'      => 'Choose one',
				'choices'          => $choices( array( 'Yes', 'Under contract', 'Thinking about buying it' ) ),
				'conditionalLogic' => array(
					'actionType' => 'show',
					'logicType'  => 'any',
					'rules'      => array( array( 'fieldId' => 4, 'operator' => 'is', 'value' => 'Renovation' ) ),
				),
			),
			array(
				'type'             => 'select',
				'id'               => 14,
				'label'            => 'Planned construction budget, not counting land',
				'isRequired'       => true,
				'placeholder'      => 'Choose one',
				'description'      => NHH_BUDGET_HELP,
				'choices'          => $choices( nhh_inquiry_budgets( 'custom' ) ),
				'conditionalLogic' => array(
					'actionType' => 'show',
					'logicType'  => 'any',
					'rules'      => array_map( static fn( $v ) => array( 'fieldId' => 4, 'operator' => 'is', 'value' => $v ), array( 'Custom home', 'Build on my lot', 'One of your home plans' ) ),
				),
			),
			array(
				'type'             => 'select',
				'id'               => 15,
				'label'            => 'Planned renovation budget',
				'isRequired'       => true,
				'placeholder'      => 'Choose one',
				'description'      => NHH_BUDGET_HELP,
				'choices'          => $choices( nhh_inquiry_budgets( 'renovation' ) ),
				'conditionalLogic' => array(
					'actionType' => 'show',
					'logicType'  => 'any',
					'rules'      => array( array( 'fieldId' => 4, 'operator' => 'is', 'value' => 'Renovation' ) ),
				),
			),
			array(
				'type'        => 'select',
				'id'          => 7,
				'label'       => 'When would you like to start?',
				'placeholder' => 'Choose one',
				'choices'     => $choices( array( 'As soon as possible', '3-6 Months', '6-12 Months', '12+ Months', 'Just exploring' ) ),
			),
			array( 'type' => 'textarea', 'id' => 8, 'label' => 'Tell us about your project' ),
			array(
				'type'          => 'consent',
				'id'            => 12,
				'label'         => 'Text messages (optional)',
				'isRequired'    => false,
				'checkboxLabel' => NHH_SMS_CONSENT_TEXT,
				'inputs'        => array(
					array( 'id' => '12.1', 'label' => 'Text messages', 'name' => '' ),
					array( 'id' => '12.2', 'label' => 'Text', 'name' => '', 'isHidden' => true ),
					array( 'id' => '12.3', 'label' => 'Description', 'name' => '', 'isHidden' => true ),
				),
			),
			array(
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
			array( 'type' => 'hidden', 'id' => 9, 'label' => 'Page', 'defaultValue' => '{embed_post:post_title}' ),
			array( 'type' => 'hidden', 'id' => 10, 'label' => 'Page address', 'defaultValue' => '{embed_url}' ),
		), $turnstile ),
		'notifications'  => array(
			'nhhinquiry0001' => array(
				'id'       => 'nhhinquiry0001',
				'name'     => 'New inquiry to NHH',
				'isActive' => true,
				'event'    => 'form_submission',
				'toType'   => 'email',
				'from'     => 'website@nexthorizonhomes.com',
				'fromName' => 'Next Horizon Homes',
				'to'       => 'matt@nexthorizonhomes.com,mail@nexthorizonhomes.com',
				'replyTo'  => '{Email:2}',
				'subject'  => 'New inquiry: {Name (First):1.3} {Name (Last):1.6}, {What are you planning?:4}',
				'message'  => '{all_fields}',
			),
		),
		'confirmations'  => array(
			'nhhinquiry0002' => array(
				'id'        => 'nhhinquiry0002',
				'name'      => 'Thank you',
				'isDefault' => true,
				'type'      => 'message',
				'message'   => '<div class="nhh-thanks"><p class="nhh-thanks__title">Thank you, {Name (First):1.3}.</p><p>Your project details are on their way to our team. A project consultant will reach out by phone or email to set up a conversation about your property, your goals, your budget and your timeline.</p><p>If you would rather talk sooner, call <a href="tel:+17049660510">(704) 966-0510</a>.</p></div>',
			),
		),
	);
}

/**
 * Create the form once Gravity Forms is active (never replaces an existing one).
 */
add_action(
	'wp_loaded',
	static function () {
		if ( ! class_exists( 'GFAPI' ) ) {
			return;
		}
		$id   = (int) get_option( 'nhh_gf_form_id' );
		$form = $id ? GFAPI::get_form( $id ) : false;
		if ( $form ) {
			// Bring a form made by an earlier version up to date (fields, email, thank-you).
			if ( (string) get_option( 'nhh_gf_form_rev' ) !== nhh_inquiry_form_signature() ) {
				$def                   = nhh_inquiry_form_definition();
				$form['fields']        = $def['fields'];
				$form['notifications'] = $def['notifications'];
				$form['confirmations'] = $def['confirmations'];
				$form['button']        = $def['button'];
				$form['enableHoneypot'] = true;
				$result                = GFAPI::update_form( $form, $id );
				if ( ! is_wp_error( $result ) ) {
					update_option( 'nhh_gf_form_rev', nhh_inquiry_form_signature() );
				}
			}
			return;
		}
		foreach ( GFAPI::get_forms() as $form ) {
			if ( 'Start a conversation' === ( $form['title'] ?? '' ) ) {
				update_option( 'nhh_gf_form_id', (int) $form['id'] );
				return;
			}
		}
		$new = GFAPI::add_form( nhh_inquiry_form_definition() );
		if ( ! is_wp_error( $new ) ) {
			update_option( 'nhh_gf_form_id', (int) $new );
			update_option( 'nhh_gf_form_rev', nhh_inquiry_form_signature() );
		}
	}
);

/* ---------------------------------------------------------------------------------
 * Settings → JobTread
 * ------------------------------------------------------------------------------- */

add_action(
	'admin_menu',
	static function () {
		add_options_page( __( 'JobTread', 'nhh-core' ), __( 'JobTread', 'nhh-core' ), 'manage_options', 'nhh-jobtread', 'nhh_jobtread_settings_page' );
	}
);

/**
 * Settings screen: save, test or remove the grant key. The key is never shown again.
 */
function nhh_jobtread_settings_page(): void {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	echo '<div class="wrap"><h1>' . esc_html__( 'JobTread', 'nhh-core' ) . '</h1><h2>' . esc_html__( 'Connection and website inquiries', 'nhh-core' ) . '</h2>';
	if ( isset( $_POST['nhh_jobtread_save'] ) && check_admin_referer( 'nhh_jobtread' ) ) {
		$key = trim( sanitize_text_field( wp_unslash( $_POST['nhh_jobtread_key'] ?? '' ) ) );
		if ( '' !== $key ) {
			update_option( 'nhh_jobtread_key', $key, false );
		}
		update_option( 'nhh_jobtread_enabled', ! empty( $_POST['nhh_jobtread_enabled'] ), false );
		echo '<div class="notice notice-success"><p>' . esc_html__( 'Saved.', 'nhh-core' ) . '</p></div>';
	}
	if ( isset( $_POST['nhh_jobtread_remove'] ) && check_admin_referer( 'nhh_jobtread' ) ) {
		delete_option( 'nhh_jobtread_key' );
		echo '<div class="notice notice-warning"><p>' . esc_html__( 'The key was removed. Inquiries are still emailed; they no longer go to JobTread.', 'nhh-core' ) . '</p></div>';
	}
	if ( isset( $_POST['nhh_jobtread_test'] ) && check_admin_referer( 'nhh_jobtread' ) ) {
		$r = nhh_jobtread_query( array( 'organization' => array( '$' => array( 'id' => nhh_jobtread_ids()['organization'] ), 'name' => new stdClass() ) ) );
		if ( is_wp_error( $r ) ) {
			echo '<div class="notice notice-error"><p>' . esc_html( __( 'JobTread did not accept the connection: ', 'nhh-core' ) . $r->get_error_message() ) . '</p></div>';
		} else {
			echo '<div class="notice notice-success"><p>' . esc_html( sprintf( /* translators: %s: organization name */ __( 'Connected to %s.', 'nhh-core' ), $r['organization']['name'] ?? '' ) ) . '</p></div>';
		}
	}
	$has_key = (bool) get_option( 'nhh_jobtread_key' );
	$enabled = (bool) get_option( 'nhh_jobtread_enabled', true );
	?>
	<p><?php esc_html_e( 'Website inquiries are added to JobTread as new customers (Status: New Lead, Lead Source: Website). When the visitor gives a property address or town, a location and a job are added too. Inquiries are always emailed as well.', 'nhh-core' ); ?></p>
	<p><?php esc_html_e( 'Create a grant key in JobTread (your profile → Grants) and paste it here. The same key also powers the project pages below. After saving, the key is never shown again.', 'nhh-core' ); ?></p>
	<form method="post">
		<?php wp_nonce_field( 'nhh_jobtread' ); ?>
		<table class="form-table" role="presentation">
			<tr><th scope="row"><label for="nhh_jobtread_key"><?php esc_html_e( 'Grant key', 'nhh-core' ); ?></label></th>
				<td><input type="password" id="nhh_jobtread_key" name="nhh_jobtread_key" class="regular-text" autocomplete="off" placeholder="<?php echo $has_key ? esc_attr__( 'Saved. Paste a new key to replace it.', 'nhh-core' ) : ''; ?>"></td></tr>
			<tr><th scope="row"><?php esc_html_e( 'Send inquiries to JobTread', 'nhh-core' ); ?></th>
				<td><label><input type="checkbox" name="nhh_jobtread_enabled" value="1" <?php checked( $enabled ); ?>> <?php esc_html_e( 'On', 'nhh-core' ); ?></label></td></tr>
		</table>
		<p>
			<button type="submit" name="nhh_jobtread_save" value="1" class="button button-primary"><?php esc_html_e( 'Save', 'nhh-core' ); ?></button>
			<?php if ( $has_key ) : ?>
				<button type="submit" name="nhh_jobtread_test" value="1" class="button"><?php esc_html_e( 'Test connection', 'nhh-core' ); ?></button>
				<button type="submit" name="nhh_jobtread_remove" value="1" class="button-link-delete" style="margin-left:12px"><?php esc_html_e( 'Remove key', 'nhh-core' ); ?></button>
			<?php endif; ?>
		</p>
	</form>
	<?php do_action( 'nhh_jobtread_settings_after' ); ?>
	</div>
	<?php
}

/* ---------------------------------------------------------------------------------
 * JobTread API
 * ------------------------------------------------------------------------------- */

/**
 * Run one Pave query. Returns the decoded result or WP_Error.
 *
 * @param array $query Pave query (without the grant key).
 * @return array|WP_Error
 */
function nhh_jobtread_query( array $query ) {
	$key = (string) get_option( 'nhh_jobtread_key' );
	if ( '' === $key ) {
		return new WP_Error( 'nhh_jobtread_no_key', __( 'No JobTread key is saved.', 'nhh-core' ) );
	}
	$query['$'] = array( 'grantKey' => $key );
	$response   = wp_remote_post(
		NHH_JOBTREAD_ENDPOINT,
		array(
			'timeout' => 20,
			'headers' => array( 'Content-Type' => 'application/json' ),
			'body'    => wp_json_encode( array( 'query' => $query ) ),
		)
	);
	if ( is_wp_error( $response ) ) {
		return $response;
	}
	$code = wp_remote_retrieve_response_code( $response );
	$body = wp_remote_retrieve_body( $response );
	$data = json_decode( $body, true );
	if ( 200 !== $code || ! is_array( $data ) ) {
		return new WP_Error( 'nhh_jobtread_http', sprintf( 'HTTP %d: %s', $code, wp_strip_all_tags( substr( (string) $body, 0, 300 ) ) ) );
	}
	return $data;
}

/**
 * Job name and number base in NHH's convention, "Last:Type" (Matt, Dec 14, 2026), e.g. "Patterson:Custom".
 * The surname keeps letters and digits only ("Van Dyke" → "VanDyke", "O'Neil" → "ONeil").
 */
function nhh_jobtread_job_base( string $last, string $type ): string {
	$last = remove_accents( trim( $last ) );
	$last = preg_replace( '/[^A-Za-z0-9]+/', '', ucwords( strtolower( $last ), " -'" ) );
	if ( '' === $last ) {
		$last = 'Lead';
	}
	return mb_substr( $last, 0, 24 ) . ':' . ( '' !== $type ? $type : 'Lead' );
}

/**
 * The first free label: "Smith:Reno", then "Smith:Reno2", "Smith:Reno3"… checked against every
 * job's name and number in JobTread. Without a number, JobTread would copy the last job's number
 * plus one (which is how "Shepherd:Reno10" ended up on website leads).
 */
function nhh_jobtread_unique_job_label( string $base ): string {
	$pv    = new stdClass();
	$taken = array();
	$r     = nhh_jobtread_query(
		array(
			'organization' => array(
				'$'    => array( 'id' => nhh_jobtread_ids()['organization'] ),
				'jobs' => array(
					'$'     => array(
						'where' => array( 'or' => array( array( 'name', 'like', $base . '%' ), array( 'number', 'like', $base . '%' ) ) ),
						'size'  => 100,
					),
					'nodes' => array( 'name' => $pv, 'number' => $pv ),
				),
			),
		)
	);
	if ( ! is_wp_error( $r ) ) {
		foreach ( (array) ( $r['organization']['jobs']['nodes'] ?? array() ) as $j ) {
			$taken[ strtolower( (string) $j['name'] ) ]   = true;
			$taken[ strtolower( (string) $j['number'] ) ] = true;
		}
	}
	for ( $n = 1; $n < 100; $n++ ) {
		$label = 1 === $n ? $base : $base . $n;
		if ( empty( $taken[ strtolower( $label ) ] ) ) {
			return $label;
		}
	}
	return $base . wp_rand( 100, 999 );
}

/**
 * Build the JobTread records for one inquiry. Pure: returns the data, sends nothing.
 *
 * @param array $in Normalized inquiry: first, last, email, phone, type, location, lot, timeline, message, page, url.
 */
function nhh_jobtread_lead_payload( array $in ): array {
	$ids     = nhh_jobtread_ids();
	$types   = nhh_inquiry_project_types() + array( 'Land' => array( 'Land', '' ) );
	$type    = $types[ $in['type'] ] ?? array( 'Lead', '' );
	$is_land = 'land' === ( $in['kind'] ?? '' );
	$name    = trim( $in['first'] . ' ' . $in['last'] );
	$notes   = array_filter(
		array(
			! empty( $in['label'] ) ? $in['label'] : ( $is_land ? 'Website land submission' : 'Website inquiry: ' . ( $in['type'] ?: 'not given' ) ),
			! empty( $in['extra'] ) ? implode( "\n", array_filter( (array) $in['extra'] ) ) : '',
			$in['location'] ? 'Property: ' . $in['location'] : '',
			! empty( $in['acreage'] ) ? 'Acreage: ' . $in['acreage'] : '',
			$in['lot'] ? 'Owns lot: ' . $in['lot'] : '',
			$in['timeline'] ? 'Start: ' . $in['timeline'] : '',
			'Text messages: ' . ( ! empty( $in['sms'] ) ? 'agreed on the website form (' . wp_date( 'M j, Y g:i a T' ) . ')' : 'not given on the form' ),
			$in['page'] ? 'Sent from: ' . $in['page'] . ( $in['url'] ? ' (' . $in['url'] . ')' : '' ) : '',
			$in['message'] ? "\n" . $in['message'] : '',
		)
	);
	$customer = array(
		$ids['customer_source'] => 'Website',
		$ids['customer_status'] => 'New Lead',
		$ids['customer_notes']  => implode( "\n", $notes ),
	);
	if ( in_array( $in['timeline'], array( 'As soon as possible', '3-6 Months', '6-12 Months', '12+ Months' ), true ) ) {
		$customer[ $ids['customer_timeline'] ] = $in['timeline'];
	}
	if ( $in['lot'] ) {
		$customer[ $ids['customer_lot'] ] = $in['lot'];
	}
	$contact = array( $ids['contact_email'] => $in['email'] );
	if ( $in['phone'] ) {
		$contact[ $ids['contact_phone'] ] = $in['phone'];
	}
	$job_fields = array( $ids['job_status'] => 'New Lead' );
	if ( $type[1] ) {
		$job_fields[ $ids['job_type'] ] = $type[1];
	}
	$job_name = nhh_jobtread_job_base( $in['last'] ?: $in['first'], $type[0] );
	return (array) apply_filters( 'nhh_jobtread_lead_payload', array(
		'account_name'    => $name,
		'customer_fields' => $customer,
		'contact_name'    => $name,
		'contact_fields'  => $contact,
		'location'        => $in['location'],
		'job_name'        => $job_name,
		'job_fields'      => $job_fields,
		'job_description' => implode( "\n", $notes ),
	), $in );
}

/**
 * Send one inquiry to JobTread. Returns a short summary or WP_Error.
 *
 * @param array $in Normalized inquiry.
 * @return string|WP_Error
 */
function nhh_jobtread_send_lead( array $in ) {
	$ids = nhh_jobtread_ids();
	$p   = nhh_jobtread_lead_payload( $in );
	$id  = new stdClass();

	// 1. Existing customer with this email?
	$found = nhh_jobtread_query(
		array(
			'organization' => array(
				'$'        => array( 'id' => $ids['organization'] ),
				'contacts' => array(
					'$'     => array(
						'with'  => array(
							'emailMatch' => array(
								'_' => 'customFieldValues',
								'$' => array( 'where' => array( 'and' => array( array( array( 'customField', 'id' ), $ids['contact_email'] ), array( 'value', $in['email'] ) ) ) ),
							),
						),
						'where' => array( 'and' => array( array( array( 'account', 'type' ), 'customer' ), array( array( 'emailMatch', 'count' ), '>', 0 ) ) ),
						'size'  => 1,
					),
					'nodes' => array( 'id' => $id, 'account' => array( 'id' => $id, 'name' => $id ) ),
				),
			),
		)
	);
	if ( is_wp_error( $found ) ) {
		return $found;
	}
	$match      = $found['organization']['contacts']['nodes'][0] ?? null;
	$summary    = array();
	$account_id = $match['account']['id'] ?? '';
	$contact_id = $match['id'] ?? '';

	// 2. New customer and contact.
	if ( ! $account_id ) {
		$r = nhh_jobtread_query(
			array(
				'createAccount' => array(
					'$'              => array(
						'organizationId'    => $ids['organization'],
						'type'              => 'customer',
						'name'              => $p['account_name'],
						'suffixIfNecessary' => true,
						'customFieldValues' => $p['customer_fields'],
					),
					'createdAccount' => array( 'id' => $id, 'name' => $id ),
				),
			)
		);
		if ( is_wp_error( $r ) ) {
			return $r;
		}
		$account_id = $r['createAccount']['createdAccount']['id'] ?? '';
		$summary[]  = 'customer "' . ( $r['createAccount']['createdAccount']['name'] ?? $p['account_name'] ) . '"';

		$r = nhh_jobtread_query(
			array(
				'createContact' => array(
					'$'              => array( 'accountId' => $account_id, 'name' => $p['contact_name'], 'customFieldValues' => $p['contact_fields'] ),
					'createdContact' => array( 'id' => $id ),
				),
			)
		);
		if ( is_wp_error( $r ) ) {
			return $r;
		}
		$contact_id = $r['createContact']['createdContact']['id'] ?? '';
		$summary[]  = 'contact';
	} else {
		$summary[] = 'existing customer "' . $match['account']['name'] . '"';
	}

	// 3. Location and job, when the visitor gave a place.
	if ( '' !== trim( $p['location'] ) ) {
		$r = nhh_jobtread_query(
			array(
				'createLocation' => array(
					'$'               => array_filter( array( 'accountId' => $account_id, 'contactId' => $contact_id, 'address' => $p['location'] ) ),
					'createdLocation' => array( 'id' => $id ),
				),
			)
		);
		if ( is_wp_error( $r ) ) {
			return $r;
		}
		$location_id = $r['createLocation']['createdLocation']['id'] ?? '';
		$summary[]   = 'location';
		$job_label   = nhh_jobtread_unique_job_label( $p['job_name'] );
		$r           = nhh_jobtread_query(
			array(
				'createJob' => array(
					'$'          => array( 'locationId' => $location_id, 'name' => $job_label, 'number' => $job_label, 'description' => $p['job_description'], 'customFieldValues' => $p['job_fields'] ),
					'createdJob' => array( 'id' => $id, 'name' => $id ),
				),
			)
		);
		if ( is_wp_error( $r ) ) {
			return $r;
		}
		$summary[] = 'job "' . ( $r['createJob']['createdJob']['name'] ?? $p['job_name'] ) . '"';
	}
	return 'Added to JobTread: ' . implode( ', ', $summary ) . '.';
}

/**
 * Normalize a Gravity Forms entry from the inquiry form.
 */
function nhh_inquiry_from_entry( array $entry ): array {
	$v = static fn( $k ) => trim( (string) rgar( $entry, (string) $k ) );
	return array(
		'first'    => $v( '1.3' ),
		'last'     => $v( '1.6' ),
		'email'    => $v( 2 ),
		'phone'    => $v( 3 ),
		'type'     => $v( 4 ),
		'location' => $v( 5 ),
		'lot'      => $v( 6 ),
		'timeline' => $v( 7 ),
		'message'  => $v( 8 ),
		'page'     => $v( 9 ),
		'url'      => $v( 10 ),
		'sms'      => '' !== $v( '12.1' ),
		'extra'    => array_filter(
			array(
				'' !== ( $v( 14 ) . $v( 15 ) ) ? 'Budget: ' . ( $v( 14 ) ?: $v( 15 ) ) : '',
				'' !== $v( 16 ) ? 'Owns the home: ' . $v( 16 ) : '',
			)
		),
	);
}

add_action(
	'gform_after_submission',
	static function ( $entry, $form ) {
		if ( (int) ( $form['id'] ?? 0 ) !== (int) get_option( 'nhh_gf_form_id' ) ) {
			return;
		}
		if ( ! get_option( 'nhh_jobtread_key' ) || ! get_option( 'nhh_jobtread_enabled', true ) ) {
			return;
		}
		if ( ! empty( $entry['status'] ) && 'spam' === $entry['status'] ) {
			return;
		}
		$result = nhh_jobtread_send_lead( nhh_inquiry_from_entry( $entry ) );
		$ok     = ! is_wp_error( $result );
		$note   = $ok ? $result : 'JobTread error: ' . $result->get_error_message();
		if ( class_exists( 'GFAPI' ) ) {
			GFAPI::add_note( (int) $entry['id'], 0, 'NHH', $note, 'nhh-jobtread', $ok ? 'success' : 'error' );
		}
		if ( ! $ok ) {
			wp_mail(
				get_option( 'admin_email' ),
				'Website inquiry was not added to JobTread',
				"A website inquiry was emailed as usual, but adding it to JobTread failed.\n\n" . $note . "\n\nOpen the entry: " . admin_url( 'admin.php?page=gf_entries&view=entry&id=' . (int) $form['id'] . '&lid=' . (int) $entry['id'] )
			);
		}
	},
	10,
	2
);
