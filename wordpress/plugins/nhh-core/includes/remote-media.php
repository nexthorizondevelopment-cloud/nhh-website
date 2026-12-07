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
 * The team, in display order. Image URLs are the current site's originals.
 */
function nhh_team_members(): array {
	$u = 'https://nexthorizonhomes.com/wp-content/uploads/';
	return apply_filters(
		'nhh_team_members',
		array(
			array( 'Matt Phillips', 'Founder', 'Matt sets the company’s strategy and vision while ensuring each project meets the highest standards of quality.', $u . '2026/04/6892670224b24e70dbf5429e-HeadshotPro-scaled-1.webp' ),
			array( 'Jim MacDonald', '', 'Jim ensures homeowners have a smooth and positive experience from start to finish.', $u . '2026/04/6893c9ed02d3a20b7c9857ad-HeadshotPro-scaled-1.webp' ),
			array( 'Kathryn Arthur', '', 'Kathryn oversees operations to keep projects organized and on schedule.', $u . '2026/05/Kathryn-Arthur-Pic.jpg' ),
			array( 'Chelsea Mills', '', 'Chelsea coordinates materials and vendors to keep projects supplied and on schedule.', $u . '2026/04/68938d291e8d5fcb65e3dd48-HeadshotPro-1536x1248-1.webp' ),
			array( 'Todd Crane', '', 'Todd manages new home construction to ensure quality and timely completion.', $u . '2026/04/Todd-Crowe-Headshot-1024x832-1.png' ),
			array( 'Brandon Evans', '', 'Brandon supports job site coordination and assists with daily construction operations.', $u . '2026/04/6893a4c570d0813880f41295-HeadshotPro-scaled-1.webp' ),
			array( 'Tara Setzer', '', 'Tara guides homeowners through design selections that balance style and function.', $u . '2026/04/68963620797dabf4030afb28-HeadshotPro-scaled-1.webp' ),
			array( 'Kharla Dayrit', '', 'Kharla prepares floor plans, elevations, and assists with estimating.', $u . '2026/04/68a4b3884cc3b608903f16c6-HeadshotPro-1024x832-1.png' ),
			array( 'Justin Bosley', 'Finance Manager', 'Justin oversees budgets, financial tracking, and company finances.', $u . '2026/05/Justin-Bosley-Pic.jpg' ),
			array( 'Joseph Gavine', '', 'Joseph manages marketing and branding to connect future homeowners with Next Horizon Homes.', $u . '2026/05/Joseph-Gavine-Pic.jpg' ),
			array( 'Trevor Markwell', '', 'Trevor supports project management and construction operations through coordination, documentation, and jobsite oversight.', $u . '2026/08/Trevor-New-scaled.webp' ),
		)
	);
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
		$urls = array_merge( array_column( nhh_team_members(), 3 ), nhh_remote_media_extra() );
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
					$cards = '';
					foreach ( nhh_team_members() as $m ) {
						$cards .= '<li class="nhh-team__card">' . nhh_remote_media_img( $m[3], $m[0], 'large', 'nhh-team__photo' )
							. '<h3 class="nhh-team__name">' . esc_html( $m[0] ) . '</h3>'
							. ( $m[1] ? '<p class="nhh-team__role">' . esc_html( $m[1] ) . '</p>' : '' )
							. '<p class="nhh-team__bio">' . esc_html( $m[2] ) . '</p></li>';
					}
					return '<ul ' . get_block_wrapper_attributes( array( 'class' => 'nhh-team' ) ) . '>' . $cards . '</ul>';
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
