<?php
/**
 * Photos that still live on the current site (team headshots, Matt's photo, the
 * America's Trusted Builders badge). Each one is copied into this site's media library
 * the first time an admin page loads; until then the page shows the original file.
 *
 * Blocks: nhh/team (the team grid) and nhh/remote-image (one photo by URL).
 *
 * @package NHH_Core
 */

defined( 'ABSPATH' ) || exit;

const NHH_REMOTE_MEDIA_OPTION = 'nhh_remote_media';

/**
 * The team, grouped as in the December 2026 org chart. Each member: name, role, bio, photo.
 * Photo is a theme file ('team/…'), a current-site URL (copied into the media library), or ''
 * for no photo yet (an initials circle shows instead). Remote photos carry zoom and focus point.
 */
function nhh_team_groups(): array {
	$u = 'https://nexthorizonhomes.com/wp-content/uploads/';
	return apply_filters(
		'nhh_team_groups',
		array(
			'Leadership'                 => array(
				array( 'Matt Phillips', 'Owner & Builder', 'Matt leads the company and is involved in every project, from the first site visit to the final walkthrough.', 'team/matt-phillips.webp' ),
			),
			'Construction'               => array(
				array( 'Todd Crane', 'Superintendent', 'Todd runs our job sites and keeps construction on quality and on schedule.', 'team/todd-crane.webp' ),
				array( 'Brandon Evans', 'Assistant Superintendent', 'Brandon supports job site coordination and assists with daily construction operations.', 'team/brandon-evans.webp' ),
				array( 'Caleb Micciche', 'Assistant Superintendent', 'Caleb supports job site coordination and day-to-day construction.', '' ),
			),
			'Project Management & Design' => array(
				array( 'Dave Huber', 'Project Manager', 'Dave manages each project’s scope, schedule and budget and keeps homeowners informed.', 'team/dave-huber.webp' ),
				array( 'Christina Geiger', 'Project Coordinator', 'Christina coordinates schedules, selections and paperwork so projects keep moving.', 'team/christina-geiger.webp' ),
				array( 'Kathryn Arthur', 'Designer & Finance', 'Kathryn helps homeowners with design decisions and oversees company finances.', $u . '2026/05/Kathryn-Arthur-Pic.jpg', 1.4, '50% 12%' ),
				array( 'Tara Setzer', 'Designer', 'Tara guides homeowners through design selections that balance style and function.', $u . '2026/04/68963620797dabf4030afb28-HeadshotPro-scaled-1.webp', 1.15, '50% 18%' ),
			),
			'Office, Marketing & Finance' => array(
				array( 'Kim Beazlie', 'Executive Assistant', 'Kim keeps the office running and supports Matt and the team.', 'team/kim-beazlie.webp' ),
				array( 'Heidee Sampang', 'Property Management', 'Heidee handles property management for Next Horizon Homes.', '' ),
				array( 'Joseph Gavine', 'Marketing', 'Joseph manages marketing and branding to connect future homeowners with Next Horizon Homes.', 'team/joseph-gavine.webp' ),
				array( 'Colleen La Bar', 'Bookkeeper', 'Colleen manages bookkeeping for the company.', '' ),
			),
			'Spec Homes Division'        => array(
				array( 'John Pacquiao', 'Land Acquisition & Development', 'John finds and evaluates land for our spec homes and manages its development.', '' ),
				array( 'Ken Nuyad', 'Project Coordinator', 'Ken coordinates schedules and paperwork for our spec home projects.', '' ),
			),
		)
	);
}

/**
 * All team members in one list (used to copy remote photos).
 */
function nhh_team_members(): array {
	return array_merge( ...array_values( nhh_team_groups() ) );
}

/**
 * Other photos copied from the current site.
 */
function nhh_remote_media_extra(): array {
	return array(
		'https://nexthorizonhomes.com/wp-content/uploads/2026/04/image12-1-1024x832.png',
		'https://nexthorizonhomes.com/wp-content/uploads/2026/05/amtb1.webp',
	);
}

/**
 * Attachment ID for a remote URL once it has been copied, else 0.
 */
function nhh_remote_media_id( string $url ): int {
	$map = (array) get_option( NHH_REMOTE_MEDIA_OPTION, array() );
	$id  = (int) ( $map[ $url ] ?? 0 );
	return ( $id && get_post( $id ) ) ? $id : 0;
}

/**
 * <img> for a remote URL: the local copy when there is one, else the original.
 */
function nhh_remote_media_img( string $url, string $alt, string $size = 'large', string $class = '' ): string {
	$id = nhh_remote_media_id( $url );
	if ( $id ) {
		return wp_get_attachment_image( $id, $size, false, array( 'alt' => $alt, 'class' => $class, 'loading' => 'lazy' ) );
	}
	return sprintf( '<img src="%s" alt="%s" class="%s" loading="lazy">', esc_url( $url ), esc_attr( $alt ), esc_attr( $class ) );
}

/**
 * Copy up to four missing photos per admin page load.
 */
add_action(
	'admin_init',
	static function () {
		if ( wp_doing_ajax() || ! current_user_can( 'upload_files' ) ) {
			return;
		}
		$urls = array_merge( array_filter( array_column( nhh_team_members(), 3 ), static fn( $u ) => 0 === strpos( $u, 'http' ) ), nhh_remote_media_extra() );
		$todo = array_values( array_filter( $urls, static fn( $u ) => ! nhh_remote_media_id( $u ) ) );
		if ( ! $todo ) {
			return;
		}
		require_once ABSPATH . 'wp-admin/includes/media.php';
		require_once ABSPATH . 'wp-admin/includes/file.php';
		require_once ABSPATH . 'wp-admin/includes/image.php';
		$map = (array) get_option( NHH_REMOTE_MEDIA_OPTION, array() );
		foreach ( array_slice( $todo, 0, 4 ) as $url ) {
			if ( 'nexthorizonhomes.com' !== wp_parse_url( $url, PHP_URL_HOST ) ) {
				continue;
			}
			$tmp = download_url( $url, 30 );
			if ( is_wp_error( $tmp ) ) {
				continue;
			}
			$id = media_handle_sideload( array( 'name' => basename( wp_parse_url( $url, PHP_URL_PATH ) ), 'tmp_name' => $tmp ), 0 );
			if ( is_wp_error( $id ) ) {
				wp_delete_file( $tmp );
				continue;
			}
			$map[ $url ] = (int) $id;
		}
		update_option( NHH_REMOTE_MEDIA_OPTION, $map, false );
	}
);

add_action(
	'init',
	static function () {
		register_block_type(
			'nhh/team',
			array(
				'api_version'     => 3,
				'title'           => __( 'Team', 'nhh-core' ),
				'category'        => 'widgets',
				'render_callback' => static function (): string {
					$out = '';
					foreach ( nhh_team_groups() as $group => $members ) {
						$cards = '';
						foreach ( $members as $m ) {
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
							$cards .= '<li class="nhh-team__card"><span class="nhh-team__frame">' . $img . '</span>'
								. '<h4 class="nhh-team__name">' . esc_html( $m[0] ) . '</h4>'
								. ( $m[1] ? '<p class="nhh-team__role">' . esc_html( $m[1] ) . '</p>' : '' )
								. '<p class="nhh-team__bio">' . esc_html( $m[2] ) . '</p></li>';
						}
						$out .= '<div class="nhh-team__group"><h3 class="nhh-team__group-title">' . esc_html( $group ) . '</h3><ul class="nhh-team">' . $cards . '</ul></div>';
					}
					return '<div ' . get_block_wrapper_attributes( array( 'class' => 'nhh-team-groups' ) ) . '>' . $out . '</div>';
				},
			)
		);
		register_block_type(
			'nhh/remote-image',
			array(
				'api_version'     => 3,
				'title'           => __( 'Photo from the current site', 'nhh-core' ),
				'category'        => 'media',
				'attributes'      => array(
					'url'   => array( 'type' => 'string', 'default' => '' ),
					'alt'   => array( 'type' => 'string', 'default' => '' ),
					'ratio' => array( 'type' => 'string', 'default' => '' ),
					'width' => array( 'type' => 'string', 'default' => '' ),
				),
				'render_callback' => static function ( array $a ): string {
					if ( '' === $a['url'] ) {
						return '';
					}
					$style = ( $a['ratio'] ? 'aspect-ratio:' . $a['ratio'] . ';' : '' ) . ( $a['width'] ? 'max-width:' . $a['width'] . ';' : '' );
					return '<figure ' . get_block_wrapper_attributes( array( 'class' => 'nhh-remote-image', 'style' => $style ) ) . '>' . nhh_remote_media_img( $a['url'], $a['alt'], 'large' ) . '</figure>';
				},
			)
		);
	}
);
