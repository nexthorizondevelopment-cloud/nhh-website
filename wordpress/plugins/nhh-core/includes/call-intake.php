<?php
/**
 * Call intake (0.6.66): a private page where the call center and the office CSR log phone calls.
 *
 * - Page /call-intake/ is created Private (only logged-in editors see it). Matt switches it to
 *   Password protected (Page → Visibility) and gives that password to the call center.
 *   It is always noindex and out of the sitemap.
 * - The Gravity Form "Call intake (staff)" is defined here and kept in sync like the other forms.
 *   It only accepts submissions made on that page by someone who passed its password.
 * - Each call goes to JobTread:
 *   - Caller's phone or email matches a customer: a to-do on their latest job for the job's
 *     Project Manager (Matt when the job has none, or a customer-level to-do for Matt when they
 *     have no job).
 *   - No match, project or service call: a new customer (Status New Lead, Lead Source as the agent
 *     picked) with a contact, plus a location and job when an address or town is given, and a
 *     call-back to-do for Matt.
 *   - No match, vendor / sales / billing / other: a to-do for Matt only, no customer.
 *   To-dos are due the next business day (the callback promise, approved by Matt Dec 14, 2026).
 * - The result is added to the entry as a note and shown to the agent after saving.
 *
 * @package NHH_Core
 */

defined( 'ABSPATH' ) || exit;

const NHH_INTAKE_FORM_REV = 4; // Raise when the form definition below changes.
const NHH_INTAKE_MATT     = '22P95s88xVDA'; // Matt Phillips's JobTread membership (Admin).

/**
 * Call reasons: label => array( kind, job name suffix, JobTread Job Type ).
 * kind: project (new lead with a job), service, other (no customer when there is no match).
 */
function nhh_intake_reasons(): array {
	return array(
		'New custom home'                                => array( 'project', 'Custom', 'New Construction' ),
		'Major renovation'                               => array( 'project', 'Reno', 'Reno' ),
		'Smaller project or repair'                      => array( 'project', 'Repair', 'Maintenance / Repair' ),
		'Service or warranty on work we did'             => array( 'service', 'Service', 'Service' ),
		'Question about an estimate or project underway' => array( 'service', 'Follow-up', '' ),
		'Billing or payment'                             => array( 'other', '', '' ),
		'Vendor, subcontractor or sales call'            => array( 'other', '', '' ),
		'Other'                                          => array( 'other', '', '' ),
	);
}

/**
 * Lead Source choices, as in JobTread's Lead Source field.
 */
function nhh_intake_sources(): array {
	return array( 'Google Ads', 'Google LSA', 'Google Business Profile', 'Google Organic', 'Google', 'Bing', 'Internet Search', 'Website', 'Facebook Ads', 'Instagram Ads', 'Facebook', 'Instagram', 'Vehicle Wrap', 'Billboard', 'Yard Sign / Jobsite', 'Referral', 'Realtor / Architect / Lender Referral', 'Repeat Client', 'Trade Show', 'Angi', 'Home Advisor', 'Insurance', 'Direct / Unknown' );
}

function nhh_intake_form_definition(): array {
	$choices  = static fn( array $labels ) => array_map( static fn( $l ) => array( 'text' => $l, 'value' => $l ), $labels );
	$show_if  = static fn( int $field, array $values ) => array(
		'actionType' => 'show',
		'logicType'  => 'any',
		'rules'      => array_map( static fn( $v ) => array( 'fieldId' => $field, 'operator' => 'is', 'value' => $v ), $values ),
	);
	$projects = array( 'New custom home', 'Major renovation', 'Smaller project or repair' );
	$fields   = array(
		array(
			'type'    => 'html',
			'id'      => 20,
			'label'   => 'Script',
			'content' => '<div class="nhh-intake-script"><p><strong>Greeting:</strong> "Thank you for calling Next Horizon Homes, this is [your name]. How can I help you today?"</p><p><strong>Before you hang up:</strong> "Someone from our team will call you back within 1 business day."</p><p>Never quote prices, budgets or schedules. If someone reports an active leak, no heat or a safety problem, tick <em>Urgent</em>.</p></div>',
		),
		array( 'type' => 'text', 'id' => 1, 'label' => 'Your name (agent)', 'isRequired' => true, 'layoutGridColumnSpan' => 6 ),
		array(
			'type'                 => 'radio',
			'id'                   => 2,
			'label'                => 'Who is calling?',
			'isRequired'           => true,
			'layoutGridColumnSpan' => 6,
			'choices'              => $choices( array( 'New caller', 'Current or past client', 'Not sure' ) ),
		),
		array(
			'type'       => 'name',
			'id'         => 3,
			'label'      => 'Caller name',
			'isRequired' => true,
			'nameFormat' => 'advanced',
			'inputs'     => array(
				array( 'id' => '3.2', 'label' => 'Prefix', 'isHidden' => true ),
				array( 'id' => '3.3', 'label' => 'First' ),
				array( 'id' => '3.4', 'label' => 'Middle', 'isHidden' => true ),
				array( 'id' => '3.6', 'label' => 'Last' ),
				array( 'id' => '3.8', 'label' => 'Suffix', 'isHidden' => true ),
			),
		),
		array( 'type' => 'phone', 'id' => 4, 'label' => 'Caller phone', 'isRequired' => true, 'phoneFormat' => 'standard', 'layoutGridColumnSpan' => 6 ),
		array( 'type' => 'email', 'id' => 5, 'label' => 'Caller email', 'description' => 'Ask for it; it helps us find their file.', 'layoutGridColumnSpan' => 6 ),
		array(
			'type'        => 'select',
			'id'          => 6,
			'label'       => 'Reason for the call',
			'isRequired'  => true,
			'placeholder' => 'Choose one',
			'choices'     => $choices( array_keys( nhh_intake_reasons() ) ),
		),
		array(
			'type'             => 'text',
			'id'               => 7,
			'label'            => 'Property address or town',
			'isRequired'       => true,
			'description'      => 'Where the home or project is. A town is enough if they won\'t give an address. Needed to open the job in JobTread.',
			'conditionalLogic' => $show_if( 6, array_keys( array_filter( nhh_intake_reasons(), static fn( $r ) => 'other' !== $r[0] ) ) ),
		),
		array(
			'type'             => 'select',
			'id'               => 8,
			'label'            => 'Construction budget the caller mentioned, not counting land',
			'placeholder'      => 'Choose one',
			'choices'          => $choices( nhh_inquiry_budgets( 'custom' ) ),
			'conditionalLogic' => $show_if( 6, array( 'New custom home' ) ),
		),
		array(
			'type'             => 'select',
			'id'               => 9,
			'label'            => 'Renovation budget the caller mentioned',
			'placeholder'      => 'Choose one',
			'choices'          => $choices( nhh_inquiry_budgets( 'renovation' ) ),
			'conditionalLogic' => $show_if( 6, array( 'Major renovation' ) ),
		),
		array(
			'type'             => 'select',
			'id'               => 10,
			'label'            => 'Do they own the lot?',
			'placeholder'      => 'Choose one',
			'choices'          => $choices( array( 'Yes', 'No', 'No - but under contract', 'Currently searching', 'Would like help finding land' ) ),
			'conditionalLogic' => $show_if( 6, array( 'New custom home' ) ),
		),
		array(
			'type'             => 'select',
			'id'               => 11,
			'label'            => 'When would they like to start?',
			'placeholder'      => 'Choose one',
			'choices'          => $choices( array( 'As soon as possible', '3-6 Months', '6-12 Months', '12+ Months', 'Just exploring' ) ),
			'conditionalLogic' => $show_if( 6, $projects ),
		),
		array( 'type' => 'textarea', 'id' => 12, 'label' => 'What do they need?', 'isRequired' => true, 'description' => 'In the caller\'s words: the project, the problem, the room, anything they asked.' ),
		array(
			'type'    => 'checkbox',
			'id'      => 13,
			'label'   => 'Urgent',
			'choices' => array( array( 'text' => 'Urgent: active leak, no heat or water, or a safety problem', 'value' => 'Urgent' ) ),
			'inputs'  => array( array( 'id' => '13.1', 'label' => 'Urgent: active leak, no heat or water, or a safety problem', 'name' => '' ) ),
		),
		array( 'type' => 'text', 'id' => 14, 'label' => 'Best time to call back', 'layoutGridColumnSpan' => 6 ),
		array(
			'type'                 => 'select',
			'id'                   => 15,
			'label'                => 'How did they hear about us?',
			'placeholder'          => 'Choose one',
			'layoutGridColumnSpan' => 6,
			'choices'              => $choices( nhh_intake_sources() ),
		),
	);
	return array(
		'title'          => 'Call intake (staff)',
		'description'    => '',
		'labelPlacement' => 'top_label',
		'button'         => array( 'type' => 'text', 'text' => 'Save call' ),
		'enableHoneypot' => true,
		'cssClass'       => 'nhh-intake-form',
		'fields'         => $fields,
		'notifications'  => array(
			'nhhint0001' => array(
				'id'       => 'nhhint0001',
				'name'     => 'Call logged',
				'isActive' => true,
				'event'    => 'form_submission',
				'toType'   => 'email',
				'from'     => 'website@nexthorizonhomes.com',
				'fromName' => 'Next Horizon Homes',
				'to'       => 'matt@nexthorizonhomes.com,mail@nexthorizonhomes.com',
				'replyTo'  => '{Caller email:5}',
				'subject'  => '{Urgent:13.1} Call: {Reason for the call:6} – {Caller name (First):3.3} {Caller name (Last):3.6}',
				'message'  => '{all_fields}',
			),
		),
		'confirmations'  => array(
			'nhhint0002' => array(
				'id'        => 'nhhint0002',
				'name'      => 'Saved',
				'isDefault' => true,
				'type'      => 'message',
				'message'   => '<div class="nhh-thanks"><p class="nhh-thanks__title">Call saved.</p><p>Tell the caller: "Someone from our team will call you back within 1 business day."</p>{nhh_intake_result}<p><a class="wp-element-button" href="{nhh_intake_again}">Log another call</a></p></div>',
			),
		),
	);
}

/* ---------------------------------------------------------------------------------
 * Form and page setup
 * ------------------------------------------------------------------------------- */

add_action(
	'wp_loaded',
	static function () {
		if ( ! class_exists( 'GFAPI' ) ) {
			return;
		}
		$sig  = (string) NHH_INTAKE_FORM_REV;
		$id   = (int) get_option( 'nhh_gf_intake' );
		$form = $id ? GFAPI::get_form( $id ) : false;
		$def  = nhh_intake_form_definition();
		if ( $form ) {
			if ( (string) get_option( 'nhh_gf_intake_rev' ) !== $sig ) {
				foreach ( array( 'fields', 'notifications', 'confirmations', 'button', 'cssClass' ) as $k ) {
					$form[ $k ] = $def[ $k ];
				}
				$form['enableHoneypot'] = true;
				if ( ! is_wp_error( GFAPI::update_form( $form, $id ) ) ) {
					update_option( 'nhh_gf_intake_rev', $sig );
				}
			}
		} else {
			$new = GFAPI::add_form( $def );
			if ( is_wp_error( $new ) ) {
				return;
			}
			$id = (int) $new;
			update_option( 'nhh_gf_intake', $id );
			update_option( 'nhh_gf_intake_rev', $sig );
		}
		// The page, once: Private until Matt sets a password.
		if ( ! get_option( 'nhh_intake_page_1' ) ) {
			$page = get_page_by_path( 'call-intake' );
			$pid  = $page ? (int) $page->ID : (int) wp_insert_post(
				array(
					'post_type'    => 'page',
					'post_status'  => 'private',
					'post_title'   => 'Call Intake',
					'post_name'    => 'call-intake',
					'post_content' => '<!-- wp:shortcode -->[gravityform id="' . $id . '" title="false" description="false" ajax="false"]<!-- /wp:shortcode -->',
				)
			);
			if ( $pid ) {
				update_post_meta( $pid, 'rank_math_robots', array( 'noindex', 'nofollow' ) );
				update_option( 'nhh_intake_page', $pid );
				update_option( 'nhh_intake_page_1', time() );
			}
		}
	}
);

function nhh_intake_page_id(): int {
	return (int) get_option( 'nhh_intake_page' );
}

function nhh_intake_is_form( $form ): bool {
	return (int) ( $form['id'] ?? $form ) === (int) get_option( 'nhh_gf_intake' ) && (int) get_option( 'nhh_gf_intake' ) > 0;
}

// Never indexed, never in the sitemap, never cached.
add_filter(
	'rank_math/frontend/robots',
	static function ( $robots ) {
		if ( nhh_intake_page_id() && is_page( nhh_intake_page_id() ) ) {
			$robots['index']  = 'noindex';
			$robots['follow'] = 'nofollow';
		}
		return $robots;
	}
);
add_filter(
	'rank_math/sitemap/exclude_post',
	static function ( $exclude, $post ) {
		return ( is_object( $post ) && (int) $post->ID === nhh_intake_page_id() ) ? true : $exclude;
	},
	10,
	2
);
add_action(
	'template_redirect',
	static function () {
		if ( nhh_intake_page_id() && is_page( nhh_intake_page_id() ) ) {
			nocache_headers();
			header( 'X-Robots-Tag: noindex, nofollow', true );
			if ( ! defined( 'DONOTCACHEPAGE' ) ) {
				define( 'DONOTCACHEPAGE', true );
			}
		}
	}
);

// Only accept the form from the intake page, from someone who passed its password (or a logged-in editor).
add_filter(
	'gform_validation',
	static function ( $result ) {
		if ( ! nhh_intake_is_form( $result['form'] ) ) {
			return $result;
		}
		$pid = nhh_intake_page_id();
		$ok  = $pid && (int) get_queried_object_id() === $pid
			&& ( ( 'private' !== get_post_status( $pid ) && ! post_password_required( $pid ) ) || current_user_can( 'read_private_pages' ) );
		if ( ! $ok ) {
			$result['is_valid'] = false;
			foreach ( $result['form']['fields'] as &$field ) {
				if ( 1 === (int) $field->id ) {
					$field->failed_validation  = true;
					$field->validation_message = 'This form can only be used on the call intake page.';
				}
			}
		}
		return $result;
	}
);

/* ---------------------------------------------------------------------------------
 * Page password, checked on the page itself (0.6.68)
 *
 * WordPress normally sends page passwords to wp-login.php, which Rocket.net puts behind a
 * Cloudflare bot check that agents' browsers may not pass. For this page the password box posts
 * to the page instead. The password is still the one set in the page's Visibility (Password
 * protected); the cookie holds a keyed hash of it, never the password, and changing the
 * password logs every browser out. Each visit uses a fresh ?t= address so a cached copy is
 * never served.
 * ------------------------------------------------------------------------------- */

const NHH_INTAKE_COOKIE = 'wp-postpass_nhhintake';

function nhh_intake_cookie_value( string $password ): string {
	return hash_hmac( 'sha256', $password, wp_salt( 'auth' ) . 'nhh-intake' );
}

add_filter(
	'post_password_required',
	static function ( $required, $post ) {
		$post = get_post( $post );
		if ( ! $post || (int) $post->ID !== nhh_intake_page_id() || '' === (string) $post->post_password ) {
			return $required;
		}
		$cookie = isset( $_COOKIE[ NHH_INTAKE_COOKIE ] ) ? (string) wp_unslash( $_COOKIE[ NHH_INTAKE_COOKIE ] ) : ''; // phpcs:ignore WordPress.Security.ValidatedSanitizedInput
		return ! ( '' !== $cookie && hash_equals( nhh_intake_cookie_value( (string) $post->post_password ), $cookie ) );
	},
	10,
	2
);

add_action(
	'template_redirect',
	static function () {
		$pid = nhh_intake_page_id();
		if ( ! $pid || ! is_page( $pid ) || 'POST' !== ( $_SERVER['REQUEST_METHOD'] ?? '' ) || ! isset( $_POST['nhh_intake_pw'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification
			return;
		}
		$given = (string) wp_unslash( $_POST['nhh_intake_pw'] ); // phpcs:ignore WordPress.Security.NonceVerification, WordPress.Security.ValidatedSanitizedInput
		$real  = (string) get_post_field( 'post_password', $pid );
		$url   = get_permalink( $pid );
		if ( '' !== $real && hash_equals( $real, $given ) ) {
			setcookie( NHH_INTAKE_COOKIE, nhh_intake_cookie_value( $real ), time() + 30 * DAY_IN_SECONDS, COOKIEPATH, COOKIE_DOMAIN, is_ssl(), true );
			wp_safe_redirect( add_query_arg( 't', time(), $url ) );
		} else {
			wp_safe_redirect( add_query_arg( array( 'wrong' => 1, 't' => time() ), $url ) );
		}
		exit;
	},
	1
);

add_filter(
	'the_password_form',
	static function ( $output, $post = null ) {
		$post = get_post( $post );
		if ( ! $post || (int) $post->ID !== nhh_intake_page_id() ) {
			return $output;
		}
		$wrong = isset( $_GET['wrong'] ) ? '<p class="nhh-intake-wrong">That password did not work. Try again.</p>' : ''; // phpcs:ignore WordPress.Security.NonceVerification
		return '<form class="post-password-form nhh-intake-gate" method="post" action="' . esc_url( add_query_arg( 't', time(), get_permalink( $post ) ) ) . '">'
			. '<p>Enter the call intake password.</p>' . $wrong
			. '<p><label for="nhh_intake_pw">Password</label> <input name="nhh_intake_pw" id="nhh_intake_pw" type="password" autocomplete="current-password" spellcheck="false" required> '
			. '<input type="submit" class="wp-element-button" value="Open the form"></p></form>';
	},
	20,
	2
);

/* ---------------------------------------------------------------------------------
 * JobTread
 * ------------------------------------------------------------------------------- */

/**
 * The next business day (Mon–Fri), as Y-m-d in the site's time zone.
 */
function nhh_intake_next_business_day(): string {
	$d = new DateTimeImmutable( 'tomorrow', wp_timezone() );
	while ( (int) $d->format( 'N' ) > 5 ) {
		$d = $d->modify( '+1 day' );
	}
	return $d->format( 'Y-m-d' );
}

function nhh_intake_digits( string $phone ): string {
	$d = preg_replace( '/\D+/', '', $phone );
	return strlen( $d ) > 10 ? substr( $d, -10 ) : $d;
}

/**
 * Find a customer by phone (last 10 digits) or email. Returns array( account_id, account_name ) or null.
 */
function nhh_intake_find_customer( string $phone, string $email ): ?array {
	$ids    = nhh_jobtread_ids();
	$pv     = new stdClass();
	$digits = nhh_intake_digits( $phone );
	$checks = array();
	if ( strlen( $digits ) >= 7 ) {
		$checks[] = array( $ids['contact_phone'], array( 'value', 'like', '%' . substr( $digits, -4 ) . '%' ) );
	}
	if ( '' !== $email ) {
		$checks[] = array( $ids['contact_email'], array( 'value', $email ) );
	}
	foreach ( $checks as $check ) {
		$r = nhh_jobtread_query(
			array(
				'organization' => array(
					'$'        => array( 'id' => $ids['organization'] ),
					'contacts' => array(
						'$'     => array(
							'with'  => array(
								'm' => array(
									'_' => 'customFieldValues',
									'$' => array( 'where' => array( 'and' => array( array( array( 'customField', 'id' ), $check[0] ), $check[1] ) ) ),
								),
							),
							'where' => array( 'and' => array( array( array( 'account', 'type' ), 'customer' ), array( array( 'm', 'count' ), '>', 0 ) ) ),
							'size'  => 25,
						),
						'nodes' => array(
							'account'           => array( 'id' => $pv, 'name' => $pv ),
							'customFieldValues' => array(
								'$'     => array( 'where' => array( array( 'customField', 'id' ), $check[0] ) ),
								'nodes' => array( 'value' => $pv ),
							),
						),
					),
				),
			)
		);
		if ( is_wp_error( $r ) ) {
			continue;
		}
		foreach ( (array) ( $r['organization']['contacts']['nodes'] ?? array() ) as $c ) {
			foreach ( (array) ( $c['customFieldValues']['nodes'] ?? array() ) as $v ) {
				$value = (string) ( $v['value'] ?? '' );
				$same  = $check[0] === $ids['contact_email']
					? 0 === strcasecmp( trim( $value ), $email )
					: nhh_intake_digits( $value ) === $digits;
				if ( $same && ! empty( $c['account']['id'] ) ) {
					return array( (string) $c['account']['id'], (string) $c['account']['name'] );
				}
			}
		}
	}
	return null;
}

/**
 * The customer's latest job (open first). Returns array( id, name, pm ) or null.
 */
function nhh_intake_latest_job( string $account_id ): ?array {
	$pv = new stdClass();
	$r  = nhh_jobtread_query(
		array(
			'organization' => array(
				'$'    => array( 'id' => nhh_jobtread_ids()['organization'] ),
				'jobs' => array(
					'$'     => array(
						'where'  => array( array( 'location', 'account', 'id' ), $account_id ),
						'sortBy' => array( array( 'field' => 'createdAt', 'order' => 'desc' ) ),
						'size'   => 10,
					),
					'nodes' => array(
						'id'                => $pv,
						'name'              => $pv,
						'closedOn'          => $pv,
						'customFieldValues' => array(
							'$'     => array( 'where' => array( array( 'customField', 'name' ), 'Project Manager' ) ),
							'nodes' => array( 'value' => $pv ),
						),
					),
				),
			),
		)
	);
	if ( is_wp_error( $r ) ) {
		return null;
	}
	$jobs = (array) ( $r['organization']['jobs']['nodes'] ?? array() );
	if ( ! $jobs ) {
		return null;
	}
	$open = array_values( array_filter( $jobs, static fn( $j ) => empty( $j['closedOn'] ) ) );
	$job  = $open[0] ?? $jobs[0];
	return array(
		'id'   => (string) $job['id'],
		'name' => (string) $job['name'],
		'pm'   => (string) ( $job['customFieldValues']['nodes'][0]['value'] ?? '' ),
	);
}

/**
 * Create one to-do. $target is array( type, id ). Returns true or WP_Error.
 */
function nhh_intake_todo( array $target, string $name, string $desc, string $membership ) {
	$r = nhh_jobtread_query(
		array(
			'createTask' => array(
				'$'           => array(
					'targetType'            => $target[0],
					'targetId'              => $target[1],
					'isToDo'                => true,
					'name'                  => mb_strimwidth( $name, 0, 120, '…' ),
					'description'           => mb_substr( $desc, 0, 4000 ),
					'endDate'               => nhh_intake_next_business_day(),
					'assignedMembershipIds' => array( '' !== $membership ? $membership : NHH_INTAKE_MATT ),
				),
				'createdTask' => array( 'id' => new stdClass() ),
			),
		)
	);
	if ( is_wp_error( $r ) ) {
		return $r;
	}
	return ! empty( $r['createTask']['createdTask']['id'] ) ? true : new WP_Error( 'nhh_intake_task', 'JobTread did not return the to-do.' );
}

/**
 * Normalize an intake entry.
 */
function nhh_intake_from_entry( array $entry ): array {
	$v = static fn( $k ) => trim( (string) rgar( $entry, (string) $k ) );
	return array(
		'agent'    => $v( 1 ),
		'who'      => $v( 2 ),
		'first'    => $v( '3.3' ),
		'last'     => $v( '3.6' ),
		'phone'    => $v( 4 ),
		'email'    => $v( 5 ),
		'reason'   => $v( 6 ),
		'place'    => $v( 7 ),
		'budget'   => $v( 8 ) ?: $v( 9 ),
		'lot'      => $v( 10 ),
		'timeline' => $v( 11 ),
		'need'     => $v( 12 ),
		'urgent'   => '' !== $v( '13.1' ),
		'callback' => $v( 14 ),
		'source'   => $v( 15 ),
	);
}

/**
 * Send one call to JobTread. Returns a plain summary, or WP_Error.
 */
function nhh_intake_send( array $in ) {
	$ids    = nhh_jobtread_ids();
	$reason = nhh_intake_reasons()[ $in['reason'] ] ?? array( 'other', '', '' );
	$caller = trim( $in['first'] . ' ' . $in['last'] );
	$lines  = array_filter(
		array(
			'Phone call taken by ' . $in['agent'] . ' on ' . wp_date( 'M j, Y g:i a T' ) . '.',
			'Caller: ' . $caller . ' (' . $in['who'] . ')',
			'Phone: ' . $in['phone'],
			$in['email'] ? 'Email: ' . $in['email'] : '',
			'Reason: ' . $in['reason'],
			$in['place'] ? 'Property: ' . $in['place'] : '',
			$in['budget'] ? 'Budget mentioned: ' . $in['budget'] : '',
			$in['lot'] ? 'Owns the lot: ' . $in['lot'] : '',
			$in['timeline'] ? 'Start: ' . $in['timeline'] : '',
			$in['callback'] ? 'Best time to call back: ' . $in['callback'] : '',
			$in['source'] ? 'Heard about us: ' . $in['source'] : '',
			"\n" . $in['need'],
			"\nThe caller was told someone will call back within 1 business day.",
		)
	);
	$desc   = implode( "\n", $lines );
	$prefix = $in['urgent'] ? 'URGENT – ' : '';
	$todo   = $prefix . 'Call back ' . $caller . ': ' . $in['reason'];

	// 1. Existing customer?
	$match = nhh_intake_find_customer( $in['phone'], $in['email'] );
	if ( $match ) {
		$job = nhh_intake_latest_job( $match[0] );
		if ( $job ) {
			$pm  = '' !== $job['pm'] && function_exists( 'nhh_warranty_membership_for' ) ? nhh_warranty_membership_for( $job['pm'] ) : '';
			$res = nhh_intake_todo( array( 'job', $job['id'] ), $todo, $desc, $pm );
			if ( is_wp_error( $res ) ) {
				return $res;
			}
			return sprintf( 'Existing client "%s": to-do added to job "%s" for %s, due %s.', $match[1], $job['name'], '' !== $pm ? $job['pm'] : 'Matt', nhh_intake_next_business_day() );
		}
		$res = nhh_intake_todo( array( 'account', $match[0] ), $todo, $desc, '' );
		if ( is_wp_error( $res ) ) {
			$res = nhh_intake_todo( array( 'organization', $ids['organization'] ), $todo . ' (' . $match[1] . ')', $desc, '' );
		}
		return is_wp_error( $res ) ? $res : sprintf( 'Existing client "%s" (no job yet): to-do for Matt, due %s.', $match[1], nhh_intake_next_business_day() );
	}

	// 2. No match, not a project: a to-do only.
	if ( 'other' === $reason[0] ) {
		$res = nhh_intake_todo( array( 'organization', $ids['organization'] ), $todo, $desc, '' );
		return is_wp_error( $res ) ? $res : sprintf( 'Not a client in JobTread: to-do for Matt, due %s (no customer created).', nhh_intake_next_business_day() );
	}

	// 3. New lead: customer, contact, and a location and job when a place was given.
	$pv       = new stdClass();
	$customer = array(
		$ids['customer_source'] => in_array( $in['source'], nhh_intake_sources(), true ) ? $in['source'] : 'Direct / Unknown',
		$ids['customer_status'] => 'New Lead',
		$ids['customer_notes']  => $desc,
	);
	if ( in_array( $in['timeline'], array( 'As soon as possible', '3-6 Months', '6-12 Months', '12+ Months' ), true ) ) {
		$customer[ $ids['customer_timeline'] ] = $in['timeline'];
	}
	if ( '' !== $in['lot'] ) {
		$customer[ $ids['customer_lot'] ] = $in['lot'];
	}
	$r = nhh_jobtread_query(
		array(
			'createAccount' => array(
				'$'              => array(
					'organizationId'    => $ids['organization'],
					'type'              => 'customer',
					'name'              => $caller,
					'suffixIfNecessary' => true,
					'customFieldValues' => $customer,
				),
				'createdAccount' => array( 'id' => $pv, 'name' => $pv ),
			),
		)
	);
	if ( is_wp_error( $r ) ) {
		return $r;
	}
	$account_id = (string) ( $r['createAccount']['createdAccount']['id'] ?? '' );
	$account    = (string) ( $r['createAccount']['createdAccount']['name'] ?? $caller );
	$contact    = array_filter( array( $ids['contact_phone'] => $in['phone'], $ids['contact_email'] => $in['email'] ) );
	$r          = nhh_jobtread_query(
		array(
			'createContact' => array(
				'$'              => array( 'accountId' => $account_id, 'name' => $caller, 'customFieldValues' => $contact ),
				'createdContact' => array( 'id' => $pv ),
			),
		)
	);
	$contact_id = is_wp_error( $r ) ? '' : (string) ( $r['createContact']['createdContact']['id'] ?? '' );
	$target     = array( 'account', $account_id );
	$job_name   = '';
	if ( '' !== $in['place'] ) {
		$r = nhh_jobtread_query(
			array(
				'createLocation' => array(
					'$'               => array_filter( array( 'accountId' => $account_id, 'contactId' => $contact_id, 'address' => $in['place'] ) ),
					'createdLocation' => array( 'id' => $pv ),
				),
			)
		);
		$location_id = is_wp_error( $r ) ? '' : (string) ( $r['createLocation']['createdLocation']['id'] ?? '' );
		if ( '' !== $location_id ) {
			$job_fields = array( $ids['job_status'] => 'New Lead' );
			if ( '' !== $reason[2] ) {
				$job_fields[ $ids['job_type'] ] = $reason[2];
			}
			$job_name = nhh_jobtread_unique_job_label( nhh_jobtread_job_base( $in['last'] ?: $in['first'], $reason[1] ) );
			$r        = nhh_jobtread_query(
				array(
					'createJob' => array(
						'$'          => array( 'locationId' => $location_id, 'name' => $job_name, 'number' => $job_name, 'description' => $desc, 'customFieldValues' => $job_fields ),
						'createdJob' => array( 'id' => $pv, 'name' => $pv ),
					),
				)
			);
			if ( ! is_wp_error( $r ) && ! empty( $r['createJob']['createdJob']['id'] ) ) {
				$target   = array( 'job', (string) $r['createJob']['createdJob']['id'] );
				$job_name = (string) ( $r['createJob']['createdJob']['name'] ?? $job_name );
			} else {
				$job_name = '';
			}
		}
	}
	$res = nhh_intake_todo( $target, $todo, $desc, '' );
	if ( is_wp_error( $res ) && 'account' === $target[0] ) {
		$res = nhh_intake_todo( array( 'organization', $ids['organization'] ), $todo, $desc, '' );
	}
	return sprintf(
		'New lead "%s" added to JobTread%s, with a call-back to-do for Matt due %s.%s',
		$account,
		'' !== $job_name ? ' with job "' . $job_name . '"' : '',
		nhh_intake_next_business_day(),
		is_wp_error( $res ) ? ' (The to-do failed: ' . $res->get_error_message() . ')' : ''
	);
}

/* ---------------------------------------------------------------------------------
 * On save
 * ------------------------------------------------------------------------------- */

$GLOBALS['nhh_intake_result'] = '';

add_action(
	'gform_entry_created',
	static function ( $entry, $form ) {
		if ( ! nhh_intake_is_form( $form ) ) {
			return;
		}
		if ( ! get_option( 'nhh_jobtread_key' ) ) {
			$GLOBALS['nhh_intake_result'] = 'JobTread is not connected, so the call was only emailed.';
			return;
		}
		$result = nhh_intake_send( nhh_intake_from_entry( $entry ) );
		$ok     = ! is_wp_error( $result );
		$note   = $ok ? $result : 'JobTread error: ' . $result->get_error_message();
		$GLOBALS['nhh_intake_result'] = $ok ? $result : 'The call was saved and emailed, but adding it to JobTread failed. The office has been told.';
		GFAPI::add_note( (int) $entry['id'], 0, 'NHH', $note, 'nhh-jobtread', $ok ? 'success' : 'error' );
		if ( ! $ok ) {
			wp_mail(
				get_option( 'admin_email' ),
				'Phone call was not added to JobTread',
				"A call was logged on the call intake page, but adding it to JobTread failed.\n\n" . $note . "\n\nOpen the entry: " . admin_url( 'admin.php?page=gf_entries&view=entry&id=' . (int) $form['id'] . '&lid=' . (int) $entry['id'] )
			);
		}
	},
	10,
	2
);

add_filter(
	'gform_confirmation',
	static function ( $confirmation, $form ) {
		if ( ! nhh_intake_is_form( $form ) || ! is_string( $confirmation ) ) {
			return $confirmation;
		}
		$text         = (string) $GLOBALS['nhh_intake_result'];
		$confirmation = str_replace( '{nhh_intake_again}', esc_url( add_query_arg( 't', time(), get_permalink( nhh_intake_page_id() ) ) ), $confirmation );
		return str_replace( '{nhh_intake_result}', '' !== $text ? '<p class="nhh-intake-result">' . esc_html( $text ) . '</p>' : '', $confirmation );
	},
	10,
	2
);
