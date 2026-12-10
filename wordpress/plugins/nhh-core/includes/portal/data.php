<?php
/**
 * Client portal: reading a job from JobTread (0.6.45).
 *
 * Everything the portal shows comes from JobTread through the grant key saved in
 * Settings → JobTread. All calls run on the server; the key never reaches the browser.
 * One job's data is cached for NHH_PORTAL_CACHE seconds (and dropped on "Refresh now").
 *
 * What is read, and the rules applied:
 * - Job: name, town, location (for weather only), custom fields (Project Manager,
 *   Superintendent, Assistant Superintendent, utility providers, Warranty Start Date, Job Type).
 * - Schedule: tasks that are not to-dos. Task groups become phases when the job has them.
 *   Tasks whose names look internal (orders, draws, vendor, bids, invoices, personal) are left out.
 * - Daily logs: date, notes (only when the job's "show log notes" setting is on) and every photo.
 *   The "Internal Notes" field is never read.
 * - Files: only files tagged "Client" in JobTread.
 * - Payments: customer invoices with their payments (homeowner and lender draws alike),
 *   approved customer orders for the contract total.
 * - Contacts: team fields on the job, and vendors on the job's purchase orders whose
 *   Specialities include Plumbing, Electrical or HVAC (business name and business phone only).
 *
 * @package NHH_Core
 */

defined( 'ABSPATH' ) || exit;

const NHH_PORTAL_CACHE      = 600; // Seconds.
const NHH_PORTAL_CLIENT_TAG = 'Client';
const NHH_PORTAL_PHOTO_SIZE = 1024;

/**
 * Shorthand for an empty selection in a Pave query.
 */
function nhh_pv(): stdClass {
	return new stdClass();
}

/**
 * The Pave queries for one job, by name. Kept separate so they can be inspected and tested.
 *
 * @param string $job_id JobTread job id.
 * @param array  $pages  Next-page tokens by query name.
 */
function nhh_portal_queries( string $job_id, array $pages = array() ): array {
	$job = array( '$' => array( 'id' => $job_id ) );
	$q   = array();

	$q['job'] = array(
		'job' => $job + array(
			'id'                => nhh_pv(),
			'name'              => nhh_pv(),
			'location'          => array( 'city' => nhh_pv(), 'state' => nhh_pv(), 'latitude' => nhh_pv(), 'longitude' => nhh_pv() ),
			'customFieldValues' => array(
				'$'     => array( 'size' => 50 ),
				'nodes' => array( 'value' => nhh_pv(), 'customField' => array( 'name' => nhh_pv() ) ),
			),
		),
	);

	$tasks_args = array( 'where' => array( 'isToDo', false ), 'size' => 100, 'sortBy' => array( array( 'field' => 'startDate', 'order' => 'asc' ) ) );
	if ( ! empty( $pages['tasks'] ) ) {
		$tasks_args['page'] = $pages['tasks'];
	}
	$q['tasks'] = array(
		'job' => $job + array(
			'tasks' => array(
				'$'        => $tasks_args,
				'nodes'    => array(
					'id'         => nhh_pv(),
					'name'       => nhh_pv(),
					'startDate'  => nhh_pv(),
					'endDate'    => nhh_pv(),
					'progress'   => nhh_pv(),
					'isGroup'    => nhh_pv(),
					'parentTask' => array( 'id' => nhh_pv() ),
				),
				'nextPage' => nhh_pv(),
			),
		),
	);

	$q['logs'] = array(
		'job' => $job + array(
			'dailyLogs' => array(
				'$'     => array( 'size' => 60, 'sortBy' => array( array( 'field' => 'date', 'order' => 'desc' ) ) ),
				'nodes' => array( 'id' => nhh_pv(), 'date' => nhh_pv(), 'notes' => nhh_pv() ),
			),
		),
	);

	$photo_args = array(
		'where'  => array( 'and' => array( array( array( 'dailyLog', 'id' ), '!=', null ), array( 'type', 'like', 'image/%' ) ) ),
		'size'   => 100,
		'sortBy' => array( array( 'field' => 'createdAt', 'order' => 'desc' ) ),
	);
	if ( ! empty( $pages['photos'] ) ) {
		$photo_args['page'] = $pages['photos'];
	}
	$q['photos'] = array(
		'job' => $job + array(
			'files' => array(
				'$'        => $photo_args,
				'nodes'    => array(
					'id'       => nhh_pv(),
					'dailyLog' => array( 'id' => nhh_pv() ),
					'url'      => array( '$' => array( 'size' => NHH_PORTAL_PHOTO_SIZE ) ),
				),
				'nextPage' => nhh_pv(),
			),
		),
	);

	$q['files'] = array(
		'job' => $job + array(
			'files' => array(
				'$'     => array(
					'with'   => array(
						'c' => array(
							'_'     => 'fileTags',
							'$'     => array( 'where' => array( 'name', NHH_PORTAL_CLIENT_TAG ) ),
							'count' => nhh_pv(),
						),
					),
					'where'  => array( array( 'c', 'count' ), '>', 0 ),
					'size'   => 100,
					'sortBy' => array( array( 'field' => 'createdAt', 'order' => 'desc' ) ),
				),
				'nodes' => array(
					'id'        => nhh_pv(),
					'name'      => nhh_pv(),
					'type'      => nhh_pv(),
					'folder'    => nhh_pv(),
					'createdAt' => nhh_pv(),
					'url'       => nhh_pv(),
				),
			),
		),
	);

	$q['invoices'] = array(
		'job' => $job + array(
			'documents' => array(
				'$'     => array( 'where' => array( 'type', 'customerInvoice' ), 'size' => 50, 'sortBy' => array( array( 'field' => 'issueDate', 'order' => 'desc' ) ) ),
				'nodes' => array(
					'id'               => nhh_pv(),
					'number'           => nhh_pv(),
					'name'             => nhh_pv(),
					'description'      => nhh_pv(),
					'status'           => nhh_pv(),
					'issueDate'        => nhh_pv(),
					'dueDate'          => nhh_pv(),
					'priceWithTax'     => nhh_pv(),
					'amountPaid'       => nhh_pv(),
					'documentPayments' => array(
						'$'     => array( 'size' => 5 ),
						'nodes' => array(
							'amount'  => nhh_pv(),
							'payment' => array( 'id' => nhh_pv(), 'paidAt' => nhh_pv(), 'createdAt' => nhh_pv(), 'description' => nhh_pv() ),
						),
					),
				),
			),
		),
	);

	$q['orders'] = array(
		'job' => $job + array(
			'documents' => array(
				'$'     => array( 'where' => array( 'and' => array( array( 'type', 'customerOrder' ), array( 'status', 'approved' ) ) ), 'size' => 100 ),
				'nodes' => array( 'id' => nhh_pv(), 'number' => nhh_pv(), 'name' => nhh_pv(), 'priceWithTax' => nhh_pv() ),
			),
		),
	);

	$q['vendors'] = array(
		'job' => $job + array(
			'documents' => array(
				'$'     => array( 'where' => array( 'and' => array( array( 'type', 'vendorOrder' ), array( 'status', '!=', 'draft' ) ) ), 'size' => 50 ),
				'nodes' => array(
					'status'  => nhh_pv(),
					'account' => array(
						'id'                => nhh_pv(),
						'name'              => nhh_pv(),
						'customFieldValues' => array(
							'$'     => array( 'size' => 10 ),
							'nodes' => array( 'value' => nhh_pv(), 'customField' => array( 'name' => nhh_pv() ) ),
						),
					),
				),
			),
		),
	);

	return $q;
}

/**
 * Run one named query. Uses nhh_jt_api() so tests can supply answers.
 *
 * @return array|WP_Error
 */
function nhh_portal_run( string $name, array $query ) {
	$data = function_exists( 'nhh_jt_api' ) ? nhh_jt_api( $query ) : nhh_jobtread_query( $query );
	if ( is_wp_error( $data ) ) {
		return new WP_Error( $data->get_error_code(), $name . ': ' . $data->get_error_message() );
	}
	return (array) $data;
}

/**
 * Custom field values of a record, by field name.
 */
function nhh_portal_cf( array $record ): array {
	$out = array();
	foreach ( (array) ( $record['customFieldValues']['nodes'] ?? array() ) as $v ) {
		$name = (string) ( $v['customField']['name'] ?? '' );
		if ( '' === $name ) {
			continue;
		}
		// A field with several choices comes back once per choice: collect them.
		if ( array_key_exists( $name, $out ) ) {
			$out[ $name ]   = (array) $out[ $name ];
			$out[ $name ][] = $v['value'];
		} else {
			$out[ $name ] = $v['value'];
		}
	}
	return $out;
}

/**
 * Whether a task name looks internal (kept off the client's schedule).
 */
function nhh_portal_task_is_internal( string $name ): bool {
	$re = (string) apply_filters(
		'nhh_portal_internal_task_pattern',
		'/\b(order|ordering|draw|invoice|bid|bids|quote|vendor|po|purchase|pay|payment|internal|admin|ski trip|vacation|out of town|personal)\b/i'
	);
	return (bool) preg_match( $re, $name );
}

/**
 * Whether a task is a client walkthrough or meeting the client should attend.
 */
function nhh_portal_task_is_client( string $name ): bool {
	return (bool) preg_match( '/\b(client|walkthrough|walk-through|walk through|hand ?off|handoff|orientation)\b/i', $name );
}

/**
 * Whether a task is a selection deadline.
 */
function nhh_portal_task_is_selection( string $name ): bool {
	return (bool) preg_match( '/\bselection/i', $name );
}

/**
 * Fetch and shape everything the portal shows for one job.
 *
 * @param string $job_id JobTread job id.
 * @param bool   $fresh  Skip the cache.
 * @return array|WP_Error
 */
function nhh_portal_job( string $job_id, bool $fresh = false ) {
	$job_id = preg_replace( '/[^A-Za-z0-9]/', '', $job_id );
	if ( '' === $job_id ) {
		return new WP_Error( 'nhh_portal_no_job', 'No job is linked to this account.' );
	}
	$key = 'nhh_portal_job_' . $job_id;
	if ( ! $fresh ) {
		$cached = get_transient( $key );
		if ( is_array( $cached ) ) {
			return $cached;
		}
	}

	$q   = nhh_portal_queries( $job_id );
	$raw = array();
	foreach ( array( 'job', 'logs', 'files', 'invoices', 'orders', 'vendors' ) as $name ) {
		$r = nhh_portal_run( $name, $q[ $name ] );
		if ( is_wp_error( $r ) ) {
			return $r;
		}
		$raw[ $name ] = $r;
	}
	// Tasks and photos can run past one page.
	$photos = array();
	$page   = null;
	$guard  = 0;
	do {
		$pq = nhh_portal_queries( $job_id, $page ? array( 'photos' => $page ) : array() )['photos'];
		$r  = nhh_portal_run( 'photos', $pq );
		if ( is_wp_error( $r ) ) {
			return $r;
		}
		$conn   = $r['job']['files'] ?? array();
		$photos = array_merge( $photos, (array) ( $conn['nodes'] ?? array() ) );
		$page   = $conn['nextPage'] ?? null;
	} while ( $page && ++$guard < 5 );
	$raw['photos'] = array( 'job' => array( 'files' => array( 'nodes' => $photos ) ) );

	$tasks = array();
	$page  = null;
	$guard = 0;
	do {
		$tq = nhh_portal_queries( $job_id, $page ? array( 'tasks' => $page ) : array() )['tasks'];
		$r  = nhh_portal_run( 'tasks', $tq );
		if ( is_wp_error( $r ) ) {
			return $r;
		}
		$conn  = $r['job']['tasks'] ?? array();
		$tasks = array_merge( $tasks, (array) ( $conn['nodes'] ?? array() ) );
		$page  = $conn['nextPage'] ?? null;
	} while ( $page && ++$guard < 10 );
	$raw['tasks'] = $tasks;

	if ( empty( $raw['job']['job']['id'] ) ) {
		return new WP_Error( 'nhh_portal_job_missing', 'This job could not be found in JobTread.' );
	}

	$data = nhh_portal_shape( $raw );
	set_transient( $key, $data, NHH_PORTAL_CACHE );
	return $data;
}

/**
 * Turn raw JobTread answers into what the portal shows. Pure (no network).
 *
 * @param array $raw Answers by query name; 'tasks' is the merged node list.
 */
function nhh_portal_shape( array $raw ): array {
	$job = (array) ( $raw['job']['job'] ?? array() );
	$cf  = nhh_portal_cf( $job );
	$loc = (array) ( $job['location'] ?? array() );
	$today = wp_date( 'Y-m-d' );

	// Schedule.
	$groups = array();
	$tasks  = array();
	foreach ( (array) ( $raw['tasks'] ?? array() ) as $t ) {
		$name = trim( (string) ( $t['name'] ?? '' ) );
		if ( '' === $name ) {
			continue;
		}
		$row = array(
			'id'       => (string) ( $t['id'] ?? '' ),
			'name'     => $name,
			'start'    => (string) ( $t['startDate'] ?? '' ),
			'end'      => (string) ( $t['endDate'] ?? ( $t['startDate'] ?? '' ) ),
			'progress' => (float) ( $t['progress'] ?? 0 ),
			'parent'   => (string) ( $t['parentTask']['id'] ?? '' ),
		);
		if ( '' === $row['end'] ) {
			$row['end'] = $row['start'];
		}
		if ( ! empty( $t['isGroup'] ) ) {
			$groups[ $row['id'] ] = $row;
			continue;
		}
		if ( nhh_portal_task_is_internal( $name ) ) {
			continue;
		}
		$tasks[] = $row;
	}

	$phases = array();
	foreach ( $groups as $g ) {
		if ( nhh_portal_task_is_internal( $g['name'] ) ) {
			continue;
		}
		$state = 'next';
		if ( $g['progress'] >= 1 || ( '' !== $g['end'] && $g['end'] < $today ) ) {
			$state = 'done';
		} elseif ( '' !== $g['start'] && $g['start'] <= $today ) {
			$state = 'now';
		}
		$phases[] = array( 'name' => $g['name'], 'start' => $g['start'], 'end' => $g['end'], 'progress' => $g['progress'], 'state' => $state );
	}
	usort( $phases, static fn( $a, $b ) => strcmp( $a['start'], $b['start'] ) );

	$upcoming    = array();
	$walkthrough = array();
	$selections  = array();
	$last_end    = '';
	foreach ( $tasks as $t ) {
		if ( $t['end'] > $last_end ) {
			$last_end = $t['end'];
		}
		if ( nhh_portal_task_is_selection( $t['name'] ) ) {
			$selections[] = array( 'name' => preg_replace( '/^\s*selections?\s*[:\-–]\s*/i', '', $t['name'] ), 'due' => $t['end'], 'done' => $t['progress'] >= 1 );
			continue;
		}
		if ( nhh_portal_task_is_client( $t['name'] ) ) {
			$walkthrough[] = array( 'name' => $t['name'], 'date' => $t['start'], 'done' => $t['progress'] >= 1 || ( '' !== $t['end'] && $t['end'] < $today ) );
		}
		if ( '' !== $t['start'] && $t['start'] >= $today && $t['progress'] < 1 ) {
			$upcoming[] = array( 'name' => $t['name'], 'date' => $t['start'] );
		}
	}
	usort( $upcoming, static fn( $a, $b ) => strcmp( $a['date'], $b['date'] ) );
	usort( $selections, static fn( $a, $b ) => strcmp( $a['due'], $b['due'] ) );

	$current = '';
	foreach ( $phases as $p ) {
		if ( 'now' === $p['state'] ) {
			$current = $p['name'];
		}
	}

	// Daily logs with their photos.
	$by_log = array();
	foreach ( (array) ( $raw['photos']['job']['files']['nodes'] ?? array() ) as $f ) {
		$lid = (string) ( $f['dailyLog']['id'] ?? '' );
		$url = is_array( $f['url'] ?? null ) ? '' : (string) ( $f['url'] ?? '' );
		if ( '' !== $lid && '' !== $url ) {
			$by_log[ $lid ][] = $url;
		}
	}
	$logs = array();
	foreach ( (array) ( $raw['logs']['job']['dailyLogs']['nodes'] ?? array() ) as $l ) {
		$id = (string) ( $l['id'] ?? '' );
		$logs[] = array(
			'date'   => (string) ( $l['date'] ?? '' ),
			'notes'  => trim( (string) ( $l['notes'] ?? '' ) ),
			'photos' => array_values( array_unique( $by_log[ $id ] ?? array() ) ),
		);
	}

	// Files tagged "Client".
	$files = array();
	foreach ( (array) ( $raw['files']['job']['files']['nodes'] ?? array() ) as $f ) {
		$files[] = array(
			'id'     => (string) ( $f['id'] ?? '' ),
			'name'   => (string) ( $f['name'] ?? '' ),
			'type'   => (string) ( $f['type'] ?? '' ),
			'folder' => trim( str_replace( "\x1f", ' / ', (string) ( $f['folder'] ?? '' ) ) ),
			'date'   => substr( (string) ( $f['createdAt'] ?? '' ), 0, 10 ),
			'url'    => (string) ( $f['url'] ?? '' ),
		);
	}

	// Payments.
	$paid     = array();
	$due      = array();
	$paid_sum = 0.0;
	foreach ( (array) ( $raw['invoices']['job']['documents']['nodes'] ?? array() ) as $d ) {
		$status = (string) ( $d['status'] ?? '' );
		if ( in_array( $status, array( 'draft', 'denied', 'void' ), true ) ) {
			continue;
		}
		// "Deposit" says enough; a generic "Invoice" takes the first line of its description.
		$label = trim( (string) ( $d['name'] ?? '' ) );
		$desc  = trim( strtok( (string) ( $d['description'] ?? '' ), "\n" ) ?: '' );
		if ( ( '' === $label || 'invoice' === strtolower( $label ) ) && '' !== $desc ) {
			$label = mb_strimwidth( $desc, 0, 70, '…' );
		}
		if ( '' === $label ) {
			$label = 'Invoice ' . (string) ( $d['number'] ?? '' );
		}
		$total   = (float) ( $d['priceWithTax'] ?? 0 );
		$applied = 0.0;
		foreach ( (array) ( $d['documentPayments']['nodes'] ?? array() ) as $dp ) {
			$amt = (float) ( $dp['amount'] ?? 0 );
			if ( $amt <= 0 ) {
				continue;
			}
			$applied += $amt;
			$when     = (string) ( $dp['payment']['paidAt'] ?? '' );
			if ( '' === $when ) {
				$when = (string) ( $dp['payment']['createdAt'] ?? '' );
			}
			$pdesc  = trim( (string) ( $dp['payment']['description'] ?? '' ) );
			$paid[] = array(
				'label'  => $label,
				'amount' => $amt,
				'date'   => substr( $when, 0, 10 ),
				'lender' => (bool) preg_match( '/\b(lender|loan|draw)\b/i', $label . ' ' . $pdesc ),
			);
		}
		$paid_sum += $applied;
		$open      = round( $total - max( $applied, (float) ( $d['amountPaid'] ?? 0 ) ), 2 );
		if ( $open > 0.009 ) {
			$due[] = array( 'label' => $label, 'amount' => $open, 'due' => (string) ( $d['dueDate'] ?? '' ), 'id' => (string) ( $d['id'] ?? '' ) );
		}
	}
	usort( $paid, static fn( $a, $b ) => strcmp( $b['date'], $a['date'] ) );
	usort( $due, static fn( $a, $b ) => strcmp( $a['due'] ?: '9999', $b['due'] ?: '9999' ) );

	$contract = 0.0;
	foreach ( (array) ( $raw['orders']['job']['documents']['nodes'] ?? array() ) as $o ) {
		$contract += (float) ( $o['priceWithTax'] ?? 0 );
	}

	// Trades from purchase orders (business name and phone only).
	$trades = array();
	$wanted = array( 'Plumbing' => 'Plumber', 'Electrical' => 'Electrician', 'HVAC' => 'Heating & air' );
	foreach ( (array) ( $raw['vendors']['job']['documents']['nodes'] ?? array() ) as $v ) {
		$acc  = (array) ( $v['account'] ?? array() );
		$vcf  = nhh_portal_cf( $acc );
		$spec = $vcf['Specialities'] ?? array();
		$spec = is_array( $spec ) ? $spec : array( $spec );
		foreach ( $wanted as $s => $role ) {
			if ( in_array( $s, $spec, true ) && empty( $trades[ $role ] ) ) {
				$trades[ $role ] = array( 'role' => $role, 'name' => (string) ( $acc['name'] ?? '' ), 'phone' => (string) ( $vcf['Phone'] ?? '' ) );
			}
		}
	}

	$first = static function ( $v ): string {
		return is_array( $v ) ? (string) ( $v[0] ?? '' ) : (string) $v;
	};

	return array(
		'id'         => (string) ( $job['id'] ?? '' ),
		'name'       => (string) ( $job['name'] ?? '' ),
		'town'       => trim( ( $loc['city'] ?? '' ) . ( ! empty( $loc['state'] ) ? ', ' . $loc['state'] : '' ), ', ' ),
		'lat'        => isset( $loc['latitude'] ) ? round( (float) $loc['latitude'], 3 ) : null,
		'lon'        => isset( $loc['longitude'] ) ? round( (float) $loc['longitude'], 3 ) : null,
		'job_type'   => $first( $cf['Job Type'] ?? '' ),
		'warranty'   => (string) ( $cf['Warranty Start Date'] ?? '' ),
		'team'       => array_filter(
			array(
				'Project manager'          => $first( $cf['Project Manager'] ?? '' ),
				'Superintendent'           => $first( $cf['Superintendent'] ?? '' ),
				'Assistant superintendent' => $first( $cf['Assistant Superintendent'] ?? '' ),
			)
		),
		'utilities'  => array(
			'Electricity'            => (string) ( $cf['Electric Provider'] ?? '' ),
			'Water & sewer'          => (string) ( $cf['Water & Sewer Provider'] ?? '' ),
			'Natural gas or propane' => (string) ( $cf['Gas or Propane Provider'] ?? '' ),
			'Internet'               => (string) ( $cf['Internet Provider'] ?? '' ),
			'Trash & recycling'      => (string) ( $cf['Trash & Recycling Provider'] ?? '' ),
		),
		'trades'     => array_values( $trades ),
		'phases'     => $phases,
		'current'    => $current,
		'upcoming'   => array_slice( $upcoming, 0, 12 ),
		'walks'      => $walkthrough,
		'selections' => $selections,
		'finish'     => $last_end,
		'logs'       => $logs,
		'files'      => $files,
		'paid'       => $paid,
		'paid_sum'   => round( $paid_sum, 2 ),
		'due'        => $due,
		'contract'   => round( $contract, 2 ),
		'fetched'    => time(),
	);
}

/**
 * Forget the cached copy of a job (after "Refresh now" or a warranty request).
 */
function nhh_portal_forget( string $job_id ): void {
	delete_transient( 'nhh_portal_job_' . preg_replace( '/[^A-Za-z0-9]/', '', $job_id ) );
}
