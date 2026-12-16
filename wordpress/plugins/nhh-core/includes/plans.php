<?php
/**
 * Home plans (`property`) and ADU plans (`adu-pages`).
 *
 * Plans come from The House Designers (THD) under NHH's Pro membership. Each plan
 * keeps its THD plan number, a link to the THD plan page and a visible credit.
 * Hubs (/custom-home-plans/ and /accessory-dwelling-units/plans/) are ordinary pages
 * holding the nhh/plan-filters and nhh/plan-grid blocks. Filters are plain links
 * (?collection=lake&beds=4&stories=2&size=3000-4000) that work without JavaScript.
 *
 * @package NHH_Core
 */

defined( 'ABSPATH' ) || exit;

/**
 * Plan post types.
 *
 * @return string[]
 */
function nhh_plan_types(): array {
	return array( 'property', 'adu-pages' );
}

/**
 * Plan meta keys and types.
 *
 * @return array<string,string>
 */
function nhh_plan_meta_keys(): array {
	return array(
		'nhh_plan_number' => 'string',  // THD plan number, e.g. "9920".
		'nhh_summary'     => 'string',  // One line under the title.
		'nhh_sq_ft'       => 'integer', // Heated square feet.
		'nhh_beds'        => 'number',
		'nhh_baths'       => 'number',
		'nhh_garage'      => 'integer', // Garage bays.
		'nhh_stories'     => 'number',
		'nhh_width'       => 'string',  // As drawn, e.g. 72' 0".
		'nhh_depth'       => 'string',
		'nhh_features'    => 'string',  // One feature per line.
		'nhh_plan_video'  => 'string',  // YouTube URL of the designer's video tour.
		'nhh_source_url'  => 'string',  // The plan's page at the designer.
		'nhh_designer'    => 'string',  // Credit line, e.g. "The House Designers".
		'nhh_featured'    => 'boolean',
	);
}

add_action( 'init', 'nhh_register_plan_data', 11 );

/**
 * Meta, the collection taxonomy and its fixed terms.
 */
function nhh_register_plan_data(): void {
	foreach ( nhh_plan_types() as $type ) {
		foreach ( nhh_plan_meta_keys() as $key => $meta_type ) {
			register_post_meta(
				$type,
				$key,
				array(
					'type'          => $meta_type,
					'single'        => true,
					'show_in_rest'  => true,
					'auth_callback' => static fn() => current_user_can( 'edit_posts' ),
				)
			);
		}
		foreach ( array( 'nhh_gallery', 'nhh_floor_plans' ) as $key ) {
			register_post_meta(
				$type,
				$key,
				array(
					'type'          => 'array',
					'single'        => true,
					'show_in_rest'  => array( 'schema' => array( 'type' => 'array', 'items' => array( 'type' => 'integer' ) ) ),
					'auth_callback' => static fn() => current_user_can( 'edit_posts' ),
				)
			);
		}
	}

	register_taxonomy(
		'plan_collection',
		'property',
		array(
			'labels'            => array(
				'name'          => __( 'Plan Collections', 'nhh-core' ),
				'singular_name' => __( 'Plan Collection', 'nhh-core' ),
			),
			'hierarchical'      => true,
			'public'            => false,
			'show_ui'           => true,
			'show_admin_column' => true,
			'show_in_rest'      => true,
			'rewrite'           => false,
			'query_var'         => false,
		)
	);
}

/**
 * Fixed collection terms (called on activation and by the seed).
 */
function nhh_seed_plan_terms(): void {
	foreach ( array( 'luxury' => 'Luxury', 'lake' => 'Lake house', 'barndominium' => 'Barndominium' ) as $slug => $name ) {
		if ( ! term_exists( $slug, 'plan_collection' ) ) {
			wp_insert_term( $name, 'plan_collection', array( 'slug' => $slug ) );
		}
	}
}

/*
 * Filters ------------------------------------------------------------------
 */

/**
 * Filter definitions: var => [label, options(value => label)].
 * Collection only applies to home plans.
 *
 * @return array<string,array{0:string,1:array<string,string>}>
 */
function nhh_plan_filters( string $post_type ): array {
	$filters = array();
	if ( 'property' === $post_type ) {
		$filters['collection'] = array(
			__( 'Collection', 'nhh-core' ),
			array(
				'luxury'       => __( 'Luxury', 'nhh-core' ),
				'lake'         => __( 'Lake house', 'nhh-core' ),
				'barndominium' => __( 'Barndominium', 'nhh-core' ),
			),
		);
	}
	$filters['beds'] = array(
		__( 'Bedrooms', 'nhh-core' ),
		'property' === $post_type
			? array( '3' => '3', '4' => '4', '5' => '5+' )
			: array( '1' => '1', '2' => '2', '3' => '3+' ),
	);
	$filters['stories'] = array(
		__( 'Stories', 'nhh-core' ),
		array( '1' => __( 'One', 'nhh-core' ), '2' => __( 'Two or more', 'nhh-core' ) ),
	);
	$filters['size'] = array(
		__( 'Size', 'nhh-core' ),
		'property' === $post_type
			? array(
				'1800-2999' => __( 'Under 3,000 sq ft', 'nhh-core' ),
				'3000-3999' => __( '3,000–3,999', 'nhh-core' ),
				'4000-99999' => __( '4,000+', 'nhh-core' ),
			)
			: array(
				'0-599'    => __( 'Under 600 sq ft', 'nhh-core' ),
				'600-899'  => __( '600–899', 'nhh-core' ),
				'900-99999' => __( '900+', 'nhh-core' ),
			),
	);
	return $filters;
}

add_filter(
	'query_vars',
	static fn( array $vars ): array => array_merge( $vars, array( 'collection', 'beds', 'stories', 'size' ) )
);

/**
 * The active value of a plan filter, validated against its options, or ''.
 */
function nhh_plan_filter_value( string $var, string $post_type ): string {
	$filters = nhh_plan_filters( $post_type );
	$raw     = isset( $_GET[ $var ] ) ? sanitize_text_field( wp_unslash( $_GET[ $var ] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- read-only filter.
	return ( isset( $filters[ $var ] ) && isset( $filters[ $var ][1][ $raw ] ) ) ? $raw : '';
}

/**
 * Query args for the plan grid, with any active filters.
 */
function nhh_plan_query_args( string $post_type, int $count, bool $use_filters, string $collection = '' ): array {
	$args = array(
		'post_type'      => $post_type,
		'posts_per_page' => $count,
		'fields'         => 'ids',
		'orderby'        => array( 'menu_order' => 'ASC', 'date' => 'DESC' ),
		'meta_query'     => array(),
		'tax_query'      => array(),
	);

	$values = array();
	if ( $use_filters ) {
		foreach ( array_keys( nhh_plan_filters( $post_type ) ) as $var ) {
			$values[ $var ] = nhh_plan_filter_value( $var, $post_type );
		}
		$args['paged'] = max( 1, (int) ( $_GET['pg'] ?? 1 ) ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended
	}
	if ( '' !== $collection ) {
		$values['collection'] = $collection;
	}

	if ( ! empty( $values['collection'] ) && 'property' === $post_type ) {
		$args['tax_query'][] = array( 'taxonomy' => 'plan_collection', 'field' => 'slug', 'terms' => $values['collection'] );
	}
	if ( ! empty( $values['beds'] ) ) {
		$top                  = max( array_keys( nhh_plan_filters( $post_type )['beds'][1] ) );
		$args['meta_query'][] = (string) $top === $values['beds']
			? array( 'key' => 'nhh_beds', 'value' => (int) $values['beds'], 'compare' => '>=', 'type' => 'NUMERIC' )
			: array( 'key' => 'nhh_beds', 'value' => (int) $values['beds'], 'compare' => '=', 'type' => 'NUMERIC' );
	}
	if ( ! empty( $values['stories'] ) ) {
		$args['meta_query'][] = '1' === $values['stories']
			? array( 'key' => 'nhh_stories', 'value' => 1.5, 'compare' => '<', 'type' => 'DECIMAL(3,1)' )
			: array( 'key' => 'nhh_stories', 'value' => 1.5, 'compare' => '>=', 'type' => 'DECIMAL(3,1)' );
	}
	if ( ! empty( $values['size'] ) ) {
		$range                = array_map( 'intval', explode( '-', $values['size'] ) );
		$args['meta_query'][] = array( 'key' => 'nhh_sq_ft', 'value' => $range, 'compare' => 'BETWEEN', 'type' => 'NUMERIC' );
	}
	return $args;
}

// Filtered hub views are near-duplicates for search engines.
add_filter(
	'wp_robots',
	static function ( array $robots ): array {
		if ( is_page() ) {
			foreach ( array( 'collection', 'beds', 'stories', 'size', 'pg' ) as $var ) {
				if ( isset( $_GET[ $var ] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
					$robots['noindex'] = true;
					if ( empty( $robots['nofollow'] ) ) {
						$robots['follow'] = true;
					}
					break;
				}
			}
		}
		return $robots;
	}
);

/*
 * Blocks -------------------------------------------------------------------
 */

add_action( 'init', 'nhh_register_plan_blocks', 12 );

/**
 * Register the plan blocks (same editor script as the project blocks).
 */
function nhh_register_plan_blocks(): void {
	wp_register_script( 'nhh-video-facade', NHH_CORE_URL . 'assets/video-facade.js', array(), NHH_CORE_VERSION, array( 'strategy' => 'defer', 'in_footer' => true ) );

	$type_attr = array( 'type' => 'string', 'default' => 'property' );
	$blocks    = array(
		'plan-grid'        => array(
			'render'     => 'nhh_render_plan_grid',
			'attributes' => array(
				'postType'   => $type_attr,
				'collection' => array( 'type' => 'string', 'default' => '' ),
				'count'      => array( 'type' => 'integer', 'default' => 12 ),
				'useFilters' => array( 'type' => 'boolean', 'default' => true ),
			),
		),
		'plan-filters'     => array(
			'render'     => 'nhh_render_plan_filters',
			'attributes' => array( 'postType' => $type_attr ),
		),
		'plan-meta'        => array( 'render' => 'nhh_render_plan_meta', 'attributes' => array() ),
		'plan-specs'       => array( 'render' => 'nhh_render_plan_specs', 'attributes' => array() ),
		'plan-features'    => array( 'render' => 'nhh_render_plan_features', 'attributes' => array() ),
		'plan-video'       => array( 'render' => 'nhh_render_plan_video', 'attributes' => array() ),
		'plan-floor-plans' => array( 'render' => 'nhh_render_plan_floor_plans', 'attributes' => array() ),
		'plan-credit'      => array( 'render' => 'nhh_render_plan_credit', 'attributes' => array() ),
	);
	foreach ( $blocks as $name => $args ) {
		register_block_type(
			'nhh/' . $name,
			array(
				'api_version'     => 3,
				'editor_script'   => 'nhh-core-editor',
				'render_callback' => $args['render'],
				'attributes'      => $args['attributes'],
				'uses_context'    => array( 'postId', 'postType' ),
				'supports'        => array( 'html' => false, 'align' => array( 'wide', 'full' ) ),
			)
		);
	}
}

add_action(
	'wp_enqueue_scripts',
	static function () {
		if ( is_singular( nhh_plan_types() ) ) {
			wp_enqueue_script( 'nhh-lightbox' );
			wp_enqueue_script( 'nhh-video-facade' );
		}
	}
);

/**
 * "3,385 sq ft · 4 bd · 3.5 ba · 2 story" for cards.
 */
function nhh_plan_spec_line( int $post_id ): string {
	$parts = array();
	$sq    = nhh_format_spec( get_post_meta( $post_id, 'nhh_sq_ft', true ) );
	if ( '' !== $sq ) {
		$parts[] = $sq . ' ' . __( 'sq ft', 'nhh-core' );
	}
	$beds = nhh_format_spec( get_post_meta( $post_id, 'nhh_beds', true ) );
	if ( '' !== $beds ) {
		$parts[] = $beds . ' ' . __( 'bd', 'nhh-core' );
	}
	$baths = nhh_format_spec( get_post_meta( $post_id, 'nhh_baths', true ) );
	if ( '' !== $baths ) {
		$parts[] = $baths . ' ' . __( 'ba', 'nhh-core' );
	}
	$stories = nhh_format_spec( get_post_meta( $post_id, 'nhh_stories', true ) );
	if ( '' !== $stories ) {
		$parts[] = $stories . ' ' . __( 'story', 'nhh-core' );
	}
	return implode( ' · ', $parts );
}

/**
 * One plan card: 3:2 image, "Plan 9920 · Luxury" eyebrow, name, spec line.
 */
function nhh_plan_card( int $post_id ): string {
	$thumb_id = (int) get_post_thumbnail_id( $post_id );
	$image    = $thumb_id
		? wp_get_attachment_image(
			$thumb_id,
			'nhh-card',
			false,
			array(
				'class'   => 'nhh-card__img',
				'loading' => 'lazy',
				'sizes'   => '(max-width: 767px) 100vw, (max-width: 1240px) 33vw, 413px',
			)
		)
		: '<span class="nhh-card__img nhh-card__img--empty" aria-hidden="true"></span>';

	$eyebrow = array();
	$number  = (string) get_post_meta( $post_id, 'nhh_plan_number', true );
	if ( '' !== $number ) {
		/* translators: %s: plan number */
		$eyebrow[] = sprintf( __( 'Plan %s', 'nhh-core' ), $number );
	}
	$collection = nhh_first_term( $post_id, 'plan_collection' );
	if ( $collection ) {
		$eyebrow[] = $collection;
	}
	$flag = get_post_meta( $post_id, 'nhh_plan_video', true ) ? '<span class="nhh-card__flag">' . esc_html__( 'Video tour', 'nhh-core' ) . '</span>' : '';

	return sprintf(
		'<a class="nhh-card nhh-card--plan" href="%1$s"><span class="nhh-card__media">%2$s%3$s</span><span class="nhh-eyebrow nhh-card__eyebrow">%4$s</span><span class="nhh-card__title">%5$s</span><span class="nhh-card__specs">%6$s</span></a>',
		esc_url( get_permalink( $post_id ) ),
		$image,
		$flag,
		esc_html( implode( ' · ', $eyebrow ) ),
		esc_html( get_the_title( $post_id ) ),
		esc_html( nhh_plan_spec_line( $post_id ) )
	);
}

/**
 * Plan grid with optional filters from the address.
 */
function nhh_render_plan_grid( array $attributes ): string {
	$post_type   = in_array( $attributes['postType'] ?? 'property', nhh_plan_types(), true ) ? $attributes['postType'] : 'property';
	$count       = max( 1, min( 48, (int) ( $attributes['count'] ?? 12 ) ) );
	$use_filters = (bool) ( $attributes['useFilters'] ?? true );
	$args        = nhh_plan_query_args( $post_type, $count, $use_filters, sanitize_title( (string) ( $attributes['collection'] ?? '' ) ) );
	if ( is_singular( nhh_plan_types() ) ) {
		$args['post__not_in'] = array( (int) get_queried_object_id() );
	}
	$query = new WP_Query( $args );

	if ( ! $query->posts ) {
		$message = $use_filters
			? __( 'No plans match these filters. Try another combination, or clear the filters.', 'nhh-core' )
			: __( 'Plans will appear here once they are published.', 'nhh-core' );
		return '<div ' . nhh_wrapper( 'nhh-grid-empty' ) . '><p>' . esc_html( $message ) . '</p></div>';
	}

	$cards = '';
	foreach ( $query->posts as $post_id ) {
		$cards .= nhh_plan_card( (int) $post_id );
	}

	$count_line = $use_filters
		? '<p class="nhh-grid__count">' . esc_html( sprintf( /* translators: %d: number of plans */ _n( 'Showing %d plan', 'Showing %d plans', (int) $query->found_posts, 'nhh-core' ), (int) $query->found_posts ) ) . '</p>'
		: '';

	$pagination = '';
	if ( $use_filters && $query->max_num_pages > 1 ) {
		$links = paginate_links(
			array(
				'base'      => esc_url_raw( add_query_arg( 'pg', '%#%' ) ),
				'format'    => '',
				'current'   => max( 1, (int) ( $query->query_vars['paged'] ?? 1 ) ),
				'total'     => (int) $query->max_num_pages,
				'type'      => 'list',
				'prev_text' => __( 'Previous', 'nhh-core' ),
				'next_text' => __( 'Next', 'nhh-core' ),
			)
		);
		$pagination = $links ? '<nav class="nhh-grid__pages" aria-label="' . esc_attr__( 'Plan pages', 'nhh-core' ) . '">' . $links . '</nav>' : '';
	}

	return sprintf(
		'<div %1$s>%2$s<div class="nhh-grid__items nhh-grid__items--cols-3 nhh-grid__items--grid">%3$s</div>%4$s</div>',
		nhh_wrapper( 'nhh-grid nhh-grid--plans' ),
		$count_line,
		$cards,
		$pagination
	);
}

/**
 * Filter chips for a plan hub.
 */
function nhh_render_plan_filters( array $attributes ): string {
	$post_type = in_array( $attributes['postType'] ?? 'property', nhh_plan_types(), true ) ? $attributes['postType'] : 'property';
	$rows      = '';
	foreach ( nhh_plan_filters( $post_type ) as $var => $filter ) {
		$active = nhh_plan_filter_value( $var, $post_type );
		$chips  = sprintf(
			'<a class="nhh-chip%1$s" href="%2$s"%3$s>%4$s</a>',
			'' === $active ? ' is-active' : '',
			esc_url( remove_query_arg( array( $var, 'pg' ) ) ),
			'' === $active ? ' aria-current="true"' : '',
			esc_html__( 'All', 'nhh-core' )
		);
		foreach ( $filter[1] as $value => $label ) {
			$is_on  = ( $active === (string) $value );
			$chips .= sprintf(
				'<a class="nhh-chip%1$s" href="%2$s"%3$s>%4$s</a>',
				$is_on ? ' is-active' : '',
				esc_url( remove_query_arg( 'pg', add_query_arg( $var, $value ) ) ),
				$is_on ? ' aria-current="true"' : '',
				esc_html( $label )
			);
		}
		$rows .= sprintf(
			'<div class="nhh-filters__row" role="group" aria-label="%1$s"><span class="nhh-eyebrow nhh-filters__label">%2$s</span><div class="nhh-filters__chips">%3$s</div></div>',
			esc_attr( $filter[0] ),
			esc_html( $filter[0] ),
			$chips
		);
	}
	return '<nav ' . nhh_wrapper( 'nhh-filters' ) . ' aria-label="' . esc_attr__( 'Filter plans', 'nhh-core' ) . '">' . $rows . '</nav>';
}

/**
 * Eyebrow for a plan page: "Home plan · Plan 9920 · Luxury".
 */
function nhh_render_plan_meta( array $attributes, string $content = '', $block = null ): string {
	$post_id = nhh_block_post_id( $block );
	$parts   = array( 'adu-pages' === get_post_type( $post_id ) ? __( 'ADU plan', 'nhh-core' ) : __( 'Home plan', 'nhh-core' ) );
	$number  = (string) get_post_meta( $post_id, 'nhh_plan_number', true );
	if ( '' !== $number ) {
		/* translators: %s: plan number */
		$parts[] = sprintf( __( 'Plan %s', 'nhh-core' ), $number );
	}
	$collection = nhh_first_term( $post_id, 'plan_collection' );
	if ( $collection ) {
		$parts[] = $collection;
	}
	return '<p ' . nhh_wrapper( 'nhh-eyebrow nhh-project-meta' ) . '>' . esc_html( implode( ' · ', $parts ) ) . '</p>';
}

/**
 * Spec strip for a plan.
 */
function nhh_render_plan_specs( array $attributes, string $content = '', $block = null ): string {
	$post_id = nhh_block_post_id( $block );
	$items   = array(
		'nhh_sq_ft'   => __( 'Heated sq ft', 'nhh-core' ),
		'nhh_beds'    => __( 'Bedrooms', 'nhh-core' ),
		'nhh_baths'   => __( 'Bathrooms', 'nhh-core' ),
		'nhh_stories' => __( 'Stories', 'nhh-core' ),
		'nhh_garage'  => __( 'Garage bays', 'nhh-core' ),
	);
	$cells   = '';
	foreach ( $items as $key => $label ) {
		$value = nhh_format_spec( get_post_meta( $post_id, $key, true ) );
		if ( '' !== $value && ! ( 'nhh_garage' === $key && '0' === $value ) ) {
			$cells .= '<div class="nhh-spec"><dt class="nhh-eyebrow nhh-spec__label">' . esc_html( $label ) . '</dt><dd class="nhh-spec__value">' . esc_html( $value ) . '</dd></div>';
		}
	}
	$width = (string) get_post_meta( $post_id, 'nhh_width', true );
	$depth = (string) get_post_meta( $post_id, 'nhh_depth', true );
	if ( '' !== $width && '' !== $depth ) {
		$cells .= '<div class="nhh-spec"><dt class="nhh-eyebrow nhh-spec__label">' . esc_html__( 'Width × depth', 'nhh-core' ) . '</dt><dd class="nhh-spec__value nhh-spec__value--small">' . esc_html( $width . ' × ' . $depth ) . '</dd></div>';
	}
	return '' === $cells ? '' : '<div ' . nhh_wrapper( 'nhh-specs' ) . '><dl class="nhh-specs__list">' . $cells . '</dl></div>';
}

/**
 * Feature list (one per line in the field).
 */
function nhh_render_plan_features( array $attributes, string $content = '', $block = null ): string {
	$lines = array_filter( array_map( 'trim', explode( "\n", (string) get_post_meta( nhh_block_post_id( $block ), 'nhh_features', true ) ) ) );
	if ( ! $lines ) {
		return '';
	}
	$items = '';
	foreach ( $lines as $line ) {
		$items .= '<li>' . esc_html( $line ) . '</li>';
	}
	return '<ul ' . nhh_wrapper( 'nhh-features' ) . '>' . $items . '</ul>';
}

/**
 * YouTube id from a watch, short or embed URL, or ''.
 */
function nhh_youtube_id( string $url ): string {
	return preg_match( '~(?:youtube(?:-nocookie)?\.com/(?:embed/|watch\?v=)|youtu\.be/)([\w-]{11})~', $url, $m ) ? $m[1] : '';
}

/**
 * Designer's video tour. Shows a poster (the plan's own featured image) and loads
 * YouTube's privacy-enhanced player only when the visitor presses play.
 */
function nhh_render_plan_video( array $attributes, string $content = '', $block = null ): string {
	$post_id = nhh_block_post_id( $block );
	$id      = nhh_youtube_id( (string) get_post_meta( $post_id, 'nhh_plan_video', true ) );
	if ( '' === $id ) {
		return '';
	}
	$title  = sprintf( /* translators: %s: plan name */ __( 'Video tour of %s', 'nhh-core' ), get_the_title( $post_id ) );
	$poster = get_post_thumbnail_id( $post_id ) ? wp_get_attachment_image( (int) get_post_thumbnail_id( $post_id ), 'nhh-hero', false, array( 'class' => 'nhh-video__poster', 'loading' => 'lazy', 'alt' => '' ) ) : '';
	return sprintf(
		'<div %1$s data-nhh-youtube="%2$s" data-nhh-title="%3$s">%4$s<a class="nhh-video__play" href="%5$s" target="_blank" rel="noopener"><span class="nhh-video__icon" aria-hidden="true"></span><span class="nhh-video__label">%6$s</span></a></div>',
		nhh_wrapper( 'nhh-video nhh-video--facade' ),
		esc_attr( $id ),
		esc_attr( $title ),
		$poster,
		esc_url( 'https://www.youtube.com/watch?v=' . $id ),
		esc_html__( 'Play video tour', 'nhh-core' )
	);
}

/**
 * Floor plan drawings, each opening full screen.
 */
function nhh_render_plan_floor_plans( array $attributes, string $content = '', $block = null ): string {
	$post_id = nhh_block_post_id( $block );
	$ids     = get_post_meta( $post_id, 'nhh_floor_plans', true );
	$ids     = is_array( $ids ) ? array_filter( array_map( 'intval', $ids ) ) : array();
	if ( ! $ids ) {
		return '';
	}
	$figures = '';
	foreach ( $ids as $id ) {
		$caption  = (string) wp_get_attachment_caption( $id );
		$alt      = (string) get_post_meta( $id, '_wp_attachment_image_alt', true );
		$figures .= sprintf(
			'<figure class="nhh-gallery__item nhh-floorplan"><button type="button" class="nhh-gallery__open" data-nhh-full="%1$s" data-nhh-alt="%2$s" data-nhh-caption="%3$s" aria-label="%4$s">%5$s</button>%6$s</figure>',
			esc_url( (string) wp_get_attachment_image_url( $id, 'full' ) ),
			esc_attr( $alt ),
			esc_attr( $caption ),
			esc_attr( sprintf( /* translators: %s: drawing name */ __( 'Open floor plan: %s', 'nhh-core' ), $caption ? $caption : $alt ) ),
			wp_get_attachment_image( $id, 'large', false, array( 'loading' => 'lazy', 'sizes' => '(max-width: 767px) 100vw, 620px' ) ),
			$caption ? '<figcaption class="nhh-gallery__caption">' . esc_html( $caption ) . '</figcaption>' : ''
		);
	}
	return '<div ' . nhh_wrapper( 'nhh-gallery nhh-floorplans' ) . ' data-nhh-gallery>' . $figures . '</div>';
}

/**
 * Designer credit and link to the original plan.
 */
function nhh_render_plan_credit( array $attributes, string $content = '', $block = null ): string {
	$post_id  = nhh_block_post_id( $block );
	$designer = (string) get_post_meta( $post_id, 'nhh_designer', true );
	if ( '' === $designer ) {
		return '';
	}
	$number = (string) get_post_meta( $post_id, 'nhh_plan_number', true );
	$url    = (string) get_post_meta( $post_id, 'nhh_source_url', true );
	$text   = '' !== $number
		/* translators: 1: designer, 2: plan number */
		? sprintf( __( 'Plan design by %1$s (plan %2$s). Next Horizon Homes builds it on your lot and can adapt it to your site and wish list.', 'nhh-core' ), $designer, $number )
		/* translators: %s: designer */
		: sprintf( __( 'Plan design by %s. Next Horizon Homes builds it on your lot and can adapt it to your site and wish list.', 'nhh-core' ), $designer );
	$link = '' !== $url ? ' <a href="' . esc_url( $url ) . '" target="_blank" rel="noopener">' . esc_html__( 'View the original plan', 'nhh-core' ) . '</a>' : '';
	return '<p ' . nhh_wrapper( 'nhh-plan-credit' ) . '>' . esc_html( $text ) . $link . '</p>';
}
