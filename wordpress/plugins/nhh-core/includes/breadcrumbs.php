<?php
/**
 * Breadcrumbs (nhh/breadcrumbs): a visible trail plus BreadcrumbList structured data.
 *
 *   Home plan:  Home › Home Plans › Martha's Garden
 *   ADU plan:   Home › Accessory Dwelling Units › Plans › The Chandler
 *   Page:       Home › parent pages › this page
 *
 * @package NHH_Core
 */

defined( 'ABSPATH' ) || exit;

add_action(
	'init',
	static function () {
		register_block_type(
			'nhh/breadcrumbs',
			array(
				'api_version'     => 3,
				'editor_script'   => 'nhh-core-editor',
				'render_callback' => 'nhh_render_breadcrumbs',
				'uses_context'    => array( 'postId' ),
				'supports'        => array( 'html' => false ),
			)
		);
	},
	12
);

/**
 * Trail for the current request as [label, url] pairs (last item = current page).
 *
 * @return array<int,array{0:string,1:string}>
 */
function nhh_breadcrumb_trail( int $post_id ): array {
	$trail = array( array( __( 'Home', 'nhh-core' ), home_url( '/' ) ) );
	$type  = get_post_type( $post_id );

	$page_crumbs = static function ( string $path ) use ( &$trail ) {
		$page = get_page_by_path( $path );
		if ( ! $page ) {
			return;
		}
		foreach ( array_reverse( get_post_ancestors( $page ) ) as $ancestor ) {
			$trail[] = array( get_the_title( $ancestor ), get_permalink( $ancestor ) );
		}
		$trail[] = array( get_the_title( $page ), get_permalink( $page ) );
	};

	if ( 'property' === $type ) {
		$page_crumbs( 'custom-home-plans' );
	} elseif ( 'adu-pages' === $type ) {
		$page_crumbs( 'accessory-dwelling-units/plans' );
	} elseif ( 'page' === $type ) {
		foreach ( array_reverse( get_post_ancestors( $post_id ) ) as $ancestor ) {
			$trail[] = array( get_the_title( $ancestor ), get_permalink( $ancestor ) );
		}
	}
	$trail[] = array( get_the_title( $post_id ), get_permalink( $post_id ) );
	return $trail;
}

/**
 * Render the trail and its structured data.
 */
function nhh_render_breadcrumbs( array $attributes, string $content = '', $block = null ): string {
	$post_id = nhh_block_post_id( $block );
	if ( ! $post_id || is_front_page() ) {
		return '';
	}
	$trail = nhh_breadcrumb_trail( $post_id );
	$items = '';
	$data  = array();
	$last  = count( $trail ) - 1;
	foreach ( $trail as $i => $crumb ) {
		$items .= $i === $last
			? '<li aria-current="page">' . esc_html( $crumb[0] ) . '</li>'
			: '<li><a href="' . esc_url( $crumb[1] ) . '">' . esc_html( $crumb[0] ) . '</a></li>';
		$data[] = array(
			'@type'    => 'ListItem',
			'position' => $i + 1,
			'name'     => html_entity_decode( wp_strip_all_tags( $crumb[0] ), ENT_QUOTES, 'UTF-8' ),
			'item'     => $crumb[1],
		);
	}
	$json = wp_json_encode(
		array(
			'@context'        => 'https://schema.org',
			'@type'           => 'BreadcrumbList',
			'itemListElement' => $data,
		),
		JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE
	);
	return '<nav ' . nhh_wrapper( 'nhh-breadcrumbs' ) . ' aria-label="' . esc_attr__( 'Breadcrumb', 'nhh-core' ) . '"><ol>' . $items . '</ol></nav>'
		. '<script type="application/ld+json">' . $json . '</script>';
}
