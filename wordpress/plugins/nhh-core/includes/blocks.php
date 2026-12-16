<?php
/**
 * Dynamic project blocks. All render on the server; the editor shows a live preview.
 *
 * @package NHH_Core
 */

defined( 'ABSPATH' ) || exit;

add_action( 'init', 'nhh_register_blocks' );
add_action( 'wp_enqueue_scripts', 'nhh_enqueue_front_assets' );
add_action( 'enqueue_block_assets', 'nhh_enqueue_block_styles' );

/**
 * Register scripts, styles and blocks.
 */
function nhh_register_blocks(): void {
	wp_register_script(
		'nhh-core-editor',
		NHH_CORE_URL . 'blocks/editor.js',
		array( 'wp-blocks', 'wp-element', 'wp-server-side-render', 'wp-block-editor', 'wp-components', 'wp-i18n' ),
		NHH_CORE_VERSION,
		true
	);
	wp_register_style( 'nhh-core', NHH_CORE_URL . 'assets/nhh-core.css', array(), NHH_CORE_VERSION );
	wp_register_script( 'nhh-lightbox', NHH_CORE_URL . 'assets/lightbox.js', array(), NHH_CORE_VERSION, array( 'strategy' => 'defer', 'in_footer' => true ) );

	$context = array( 'postId', 'postType' );
	$blocks  = array(
		'project-grid'    => array(
			'render'     => 'nhh_render_project_grid',
			'attributes' => array(
				'source'  => array( 'type' => 'string', 'default' => 'featured' ), // archive | featured | related | latest.
				'count'   => array( 'type' => 'integer', 'default' => 6 ),
				'columns' => array( 'type' => 'integer', 'default' => 3 ),
				'layout'  => array( 'type' => 'string', 'default' => 'grid' ), // grid | feature (first card large).
				'type'    => array( 'type' => 'string', 'default' => '' ), // project_type slug, for latest/featured.
				'slugs'   => array( 'type' => 'string', 'default' => '' ), // Comma-separated project slugs, shown in this order.
			),
		),
		'project-filters' => array( 'render' => 'nhh_render_project_filters', 'attributes' => array() ),
		'project-meta'    => array(
			'render'     => 'nhh_render_project_meta',
			'attributes' => array( 'withType' => array( 'type' => 'boolean', 'default' => true ) ),
		),
		'project-summary' => array( 'render' => 'nhh_render_project_summary', 'attributes' => array() ),
		'spec-strip'      => array( 'render' => 'nhh_render_spec_strip', 'attributes' => array() ),
		'project-gallery' => array( 'render' => 'nhh_render_project_gallery', 'attributes' => array() ),
		'project-video'   => array( 'render' => 'nhh_render_project_video', 'attributes' => array() ),
		'inquiry-form'    => array(
			'render'     => 'nhh_render_inquiry_form',
			'attributes' => array(
				'formId' => array( 'type' => 'integer', 'default' => 1 ),
				'form'   => array( 'type' => 'string', 'default' => '' ),
			),
		),
	);
	foreach ( $blocks as $name => $args ) {
		register_block_type(
			'nhh/' . $name,
			array(
				'api_version'     => 3,
				'editor_script'   => 'nhh-core-editor',
				'render_callback' => $args['render'],
				'attributes'      => $args['attributes'],
				'uses_context'    => $context,
				'supports'        => array( 'html' => false, 'align' => array( 'wide', 'full' ) ),
			)
		);
	}
}

/**
 * Front-end assets.
 */
function nhh_enqueue_front_assets(): void {
	if ( is_singular( 'nhh_project' ) ) {
		wp_enqueue_script( 'nhh-lightbox' );
	}
}

/**
 * Block styles, front end and editor.
 */
function nhh_enqueue_block_styles(): void {
	wp_enqueue_style( 'nhh-core' );
}

/**
 * The post a block renders for: block context first, then the loop.
 */
function nhh_block_post_id( $block ): int {
	if ( $block instanceof WP_Block && ! empty( $block->context['postId'] ) ) {
		return (int) $block->context['postId'];
	}
	return (int) get_the_ID();
}

/**
 * Wrapper attributes, falling back outside a block render.
 */
function nhh_wrapper( string $class ): string {
	return WP_Block_Supports::$block_to_render ? get_block_wrapper_attributes( array( 'class' => $class ) ) : 'class="' . esc_attr( $class ) . '"';
}

/**
 * Project grid.
 *
 * @param array    $attributes Block attributes.
 * @param string   $content    Inner content.
 * @param WP_Block $block      Block instance.
 */
function nhh_render_project_grid( array $attributes, string $content = '', $block = null ): string {
	$source  = $attributes['source'] ?? 'featured';
	$count   = max( 1, (int) ( $attributes['count'] ?? 6 ) );
	$columns = in_array( (int) ( $attributes['columns'] ?? 3 ), array( 2, 3 ), true ) ? (int) $attributes['columns'] : 3;
	$layout  = 'feature' === ( $attributes['layout'] ?? 'grid' ) ? 'feature' : 'grid';

	if ( 'archive' === $source ) {
		global $wp_query;
		$posts = $wp_query instanceof WP_Query ? wp_list_pluck( $wp_query->posts, 'ID' ) : array();
		$total = $wp_query instanceof WP_Query ? (int) $wp_query->found_posts : 0;
	} else {
		$args = array(
			'post_type'      => 'nhh_project',
			'posts_per_page' => $count,
			'fields'         => 'ids',
			'no_found_rows'  => true,
			'orderby'        => array( 'menu_order' => 'ASC', 'date' => 'DESC' ),
		);
		if ( 'featured' === $source ) {
			$args['meta_query'] = array( array( 'key' => 'nhh_featured', 'value' => '1' ) );
		}
		if ( ! empty( $attributes['type'] ) && 'related' !== $source ) {
			$args['tax_query'] = array( array( 'taxonomy' => 'project_type', 'field' => 'slug', 'terms' => sanitize_key( $attributes['type'] ) ) );
		}
		if ( 'related' === $source ) {
			$current              = nhh_block_post_id( $block );
			$args['post__not_in'] = array( $current );
			$type                 = wp_get_post_terms( $current, 'project_type', array( 'fields' => 'ids' ) );
			if ( $type && ! is_wp_error( $type ) ) {
				$args['tax_query'] = array( array( 'taxonomy' => 'project_type', 'terms' => $type ) );
			}
		}
		$slugs = array_filter( array_map( 'sanitize_title', explode( ',', (string) ( $attributes['slugs'] ?? '' ) ) ) );
		if ( $slugs && 'related' !== $source ) {
			unset( $args['meta_query'], $args['tax_query'] );
			$args['post_name__in'] = array_values( $slugs );
			$args['orderby']       = 'post_name__in';
		} else {
			$args['nhh_rank']         = true;
			$args['suppress_filters'] = false;
		}
		$posts = get_posts( $args );
		$total = count( $posts );
	}

	if ( ! $posts ) {
		$message = 'archive' === $source
			? __( 'No projects match these filters yet. Try another combination, or view all projects.', 'nhh-core' )
			: __( 'Projects will appear here once they are published.', 'nhh-core' );
		return '<div ' . nhh_wrapper( 'nhh-grid-empty' ) . '><p>' . esc_html( $message ) . '</p></div>';
	}

	$cards = '';
	foreach ( array_values( $posts ) as $index => $post_id ) {
		$big    = ( 'feature' === $layout && 0 === $index );
		$cards .= nhh_project_card( (int) $post_id, $big ? 'nhh-hero' : 'nhh-card', $big ? 'nhh-card--feature' : '' );
	}

	$count_line = 'archive' === $source
		? '<p class="nhh-grid__count">' . esc_html( sprintf( /* translators: %d: number of projects */ _n( 'Showing %d project', 'Showing %d projects', $total, 'nhh-core' ), $total ) ) . '</p>'
		: '';

	$pagination = '';
	if ( 'archive' === $source ) {
		$pagination = paginate_links( array( 'type' => 'list', 'prev_text' => __( 'Previous', 'nhh-core' ), 'next_text' => __( 'Next', 'nhh-core' ) ) );
		$pagination = $pagination ? '<nav class="nhh-grid__pages" aria-label="' . esc_attr__( 'Project pages', 'nhh-core' ) . '">' . $pagination . '</nav>' : '';
	}

	return sprintf(
		'<div %1$s>%2$s<div class="nhh-grid__items nhh-grid__items--cols-%3$d nhh-grid__items--%4$s">%5$s</div>%6$s</div>',
		nhh_wrapper( 'nhh-grid' ),
		$count_line,
		$columns,
		esc_attr( $layout ),
		$cards,
		$pagination
	);
}

/**
 * Filter chips: one row per taxonomy, each chip a link (works without JavaScript).
 */
function nhh_render_project_filters(): string {
	$rows = '';
	foreach ( nhh_project_filters() as $var => $filter ) {
		$terms = get_terms( array( 'taxonomy' => $filter[0], 'hide_empty' => true ) );
		if ( ! $terms || is_wp_error( $terms ) ) {
			continue;
		}
		$active = nhh_active_filter( $var );
		$chips  = sprintf(
			'<a class="nhh-chip%1$s" href="%2$s"%3$s>%4$s</a>',
			'' === $active ? ' is-active' : '',
			esc_url( remove_query_arg( array( $var, 'paged' ), add_query_arg( array() ) ) ),
			'' === $active ? ' aria-current="true"' : '',
			esc_html__( 'All', 'nhh-core' )
		);
		foreach ( $terms as $term ) {
			$is_on  = ( $active === $term->slug );
			$url    = remove_query_arg( 'paged', add_query_arg( $var, $term->slug ) );
			$chips .= sprintf(
				'<a class="nhh-chip%1$s" href="%2$s"%3$s>%4$s</a>',
				$is_on ? ' is-active' : '',
				esc_url( $url ),
				$is_on ? ' aria-current="true"' : '',
				esc_html( $term->name )
			);
		}
		$rows .= sprintf(
			'<div class="nhh-filters__row" role="group" aria-label="%1$s"><span class="nhh-eyebrow nhh-filters__label">%2$s</span><div class="nhh-filters__chips">%3$s</div></div>',
			esc_attr( $filter[1] ),
			esc_html( $filter[1] ),
			$chips
		);
	}
	if ( '' === $rows ) {
		return '';
	}
	return '<nav ' . nhh_wrapper( 'nhh-filters' ) . ' aria-label="' . esc_attr__( 'Filter projects', 'nhh-core' ) . '">' . $rows . '</nav>';
}

/**
 * Eyebrow for the current project: status · type · location.
 */
function nhh_render_project_meta( array $attributes, string $content = '', $block = null ): string {
	$post_id = nhh_block_post_id( $block );
	$text    = nhh_project_eyebrow( $post_id, (bool) ( $attributes['withType'] ?? true ) );
	if ( '' === $text ) {
		return '';
	}
	$flag = get_post_meta( $post_id, 'nhh_rendering', true ) ? ' <span class="nhh-flag">' . esc_html__( 'Rendering', 'nhh-core' ) . '</span>' : '';
	return '<p ' . nhh_wrapper( 'nhh-eyebrow nhh-project-meta' ) . '>' . esc_html( $text ) . $flag . '</p>';
}

/**
 * One-line summary.
 */
function nhh_render_project_summary( array $attributes, string $content = '', $block = null ): string {
	$summary = (string) get_post_meta( nhh_block_post_id( $block ), 'nhh_summary', true );
	return '' === $summary ? '' : '<h2 ' . nhh_wrapper( 'nhh-project-summary' ) . '>' . esc_html( $summary ) . '</h2>';
}

/**
 * Spec strip: only the figures that are filled in.
 */
function nhh_render_spec_strip( array $attributes, string $content = '', $block = null ): string {
	$post_id = nhh_block_post_id( $block );
	$items   = array(
		'nhh_sq_ft'   => __( 'Sq ft', 'nhh-core' ),
		'nhh_beds'    => __( 'Bedrooms', 'nhh-core' ),
		'nhh_baths'   => __( 'Bathrooms', 'nhh-core' ),
		'nhh_garage'  => __( 'Garage bays', 'nhh-core' ),
		'nhh_stories' => __( 'Stories', 'nhh-core' ),
	);
	$cells   = '';
	foreach ( $items as $key => $label ) {
		$value = nhh_format_spec( get_post_meta( $post_id, $key, true ) );
		if ( '' !== $value ) {
			$cells .= '<div class="nhh-spec"><dt class="nhh-eyebrow nhh-spec__label">' . esc_html( $label ) . '</dt><dd class="nhh-spec__value">' . esc_html( $value ) . '</dd></div>';
		}
	}
	$location = nhh_first_term( $post_id, 'project_location' );
	if ( $location ) {
		$cells .= '<div class="nhh-spec"><dt class="nhh-eyebrow nhh-spec__label">' . esc_html__( 'Location', 'nhh-core' ) . '</dt><dd class="nhh-spec__value">' . esc_html( $location ) . '</dd></div>';
	}
	$started = (string) get_post_meta( $post_id, '_nhh_jt_started', true );
	if ( '' !== $started ) {
		$cells .= '<div class="nhh-spec"><dt class="nhh-eyebrow nhh-spec__label">' . esc_html__( 'First photo', 'nhh-core' ) . '</dt><dd class="nhh-spec__value">' . esc_html( wp_date( 'M Y', strtotime( $started ) ) ) . '</dd></div>';
		$photos = count( nhh_project_gallery_ids( $post_id ) );
		$cells .= '<div class="nhh-spec"><dt class="nhh-eyebrow nhh-spec__label">' . esc_html__( 'Photos', 'nhh-core' ) . '</dt><dd class="nhh-spec__value">' . (int) $photos . '</dd></div>';
		$updated = function_exists( 'nhh_jt_updated_label' ) ? nhh_jt_updated_label( $post_id ) : '';
		if ( '' !== $updated ) {
			$cells .= '<div class="nhh-spec"><dt class="nhh-eyebrow nhh-spec__label">' . esc_html__( 'Last update', 'nhh-core' ) . '</dt><dd class="nhh-spec__value">' . esc_html( preg_replace( '/^Updated /', '', $updated ) ) . '</dd></div>';
		}
	}
	$year = (string) get_post_meta( $post_id, 'nhh_year', true );
	if ( '' !== $year ) {
		$cells .= '<div class="nhh-spec"><dt class="nhh-eyebrow nhh-spec__label">' . esc_html__( 'Completed', 'nhh-core' ) . '</dt><dd class="nhh-spec__value">' . esc_html( $year ) . '</dd></div>';
	}
	return '' === $cells ? '' : '<div ' . nhh_wrapper( 'nhh-specs' ) . '><dl class="nhh-specs__list">' . $cells . '</dl></div>';
}

/**
 * Editorial gallery (one full-width photo, then pairs) with a full-screen lightbox.
 */
function nhh_render_project_gallery( array $attributes, string $content = '', $block = null ): string {
	$post_id = nhh_block_post_id( $block );
	$jt_after = '';
	if ( 'nhh_project' === get_post_type( $post_id ) && get_post_meta( $post_id, '_nhh_jt_job', true ) && function_exists( 'nhh_jt_render_updates' ) ) {
		if ( ! get_post_meta( $post_id, '_nhh_jt_merged', true ) ) {
			return nhh_jt_render_updates( $post_id ); // Synced from JobTread: build updates by date.
		}
		// Merged page: the project's own gallery first, then the job-site photos from JobTread.
		$jt_after = nhh_jt_render_updates( $post_id, (array) get_post_meta( $post_id, '_nhh_jt_gallery', true ) );
	}
	$ids     = nhh_project_gallery_ids( $post_id );
	// Plan pages already show the featured photo beside the title, so the gallery starts after it.
	if ( in_array( get_post_type( $post_id ), array( 'property', 'adu-pages', 'nhh_project' ), true ) ) {
		$ids = array_values( array_diff( $ids, array( (int) get_post_thumbnail_id( $post_id ) ) ) );
	}
	if ( ! $ids ) {
		return $jt_after;
	}
	$is_plan = in_array( get_post_type( $post_id ), array( 'property', 'adu-pages' ), true );
	// Plans: two even rows. Projects: a portfolio, every photo shown with its caption.
	$shown   = array_slice( $ids, 0, $is_plan ? 4 : 24 );
	$figures = '';
	foreach ( $ids as $index => $id ) {
		$full    = wp_get_attachment_image_url( $id, 'nhh-hero' );
		$caption = wp_get_attachment_caption( $id );
		$alt     = (string) get_post_meta( $id, '_wp_attachment_image_alt', true );
		$hidden  = $index >= count( $shown );
		$img     = $hidden ? '' : wp_get_attachment_image(
			$id,
			0 === $index ? 'nhh-hero' : 'nhh-card',
			false,
			array(
				'loading' => 'lazy',
				'sizes'   => 0 === $index ? '(max-width: 1240px) 100vw, 1240px' : '(max-width: 767px) 100vw, 620px',
			)
		);
		$figures .= sprintf(
			'<figure class="nhh-gallery__item%1$s"%2$s><button type="button" class="nhh-gallery__open" data-nhh-full="%3$s" data-nhh-alt="%4$s" data-nhh-caption="%5$s" aria-label="%6$s">%7$s</button>%8$s</figure>',
			( 0 === $index && ! $is_plan && 'nhh_project' !== get_post_type( $post_id ) ) ? ' nhh-gallery__item--wide' : '',
			$hidden ? ' hidden' : '',
			esc_url( (string) $full ),
			esc_attr( $alt ),
			esc_attr( (string) $caption ),
			esc_attr( sprintf( /* translators: %s: photo description */ __( 'Open photo: %s', 'nhh-core' ), $alt ? $alt : get_the_title( $post_id ) ) ),
			$img,
			( $caption && ! $hidden ) ? '<figcaption class="nhh-gallery__caption">' . esc_html( $caption ) . '</figcaption>' : ''
		);
	}
	$more = count( $ids ) > count( $shown )
		? '<p class="nhh-gallery__more"><button type="button" class="nhh-button-outline" data-nhh-open-all>' . esc_html( sprintf( /* translators: %d: number of photos */ __( 'View all %d photos', 'nhh-core' ), count( $ids ) ) ) . '</button></p>'
		: '';
	$staged = get_post_meta( $post_id, 'nhh_staged', true ) ? '<p class="nhh-gallery__note">' . esc_html__( 'Some photos are virtually staged.', 'nhh-core' ) . '</p>' : '';
	if ( get_post_meta( $post_id, 'nhh_rendering', true ) ) {
		$staged .= '<p class="nhh-gallery__note">' . esc_html__( 'Some images are conceptual renderings, not photos of completed work.', 'nhh-core' ) . '</p>';
	}
	return '<div ' . nhh_wrapper( $is_plan ? 'nhh-gallery' : 'nhh-gallery nhh-gallery--portfolio' ) . ' data-nhh-gallery>' . $figures . $more . $staged . '</div>' . $jt_after;
}

/**
 * Bunny Stream video, when one is set.
 */
function nhh_render_project_video( array $attributes, string $content = '', $block = null ): string {
	$url = (string) get_post_meta( nhh_block_post_id( $block ), 'nhh_video', true );
	if ( '' === $url || ! str_starts_with( $url, 'https://iframe.mediadelivery.net/' ) ) {
		return '';
	}
	return sprintf(
		'<div %1$s><iframe src="%2$s" title="%3$s" loading="lazy" allow="accelerometer; gyroscope; encrypted-media; picture-in-picture" allowfullscreen></iframe></div>',
		nhh_wrapper( 'nhh-video' ),
		esc_url( add_query_arg( array( 'autoplay' => 'false', 'preload' => 'false' ), $url ) ),
		esc_attr( sprintf( /* translators: %s: project name */ __( 'Video of %s', 'nhh-core' ), get_the_title() ) )
	);
}

/**
 * Inquiry form: the Gravity Forms form when it exists, else the phone and email.
 */
function nhh_render_inquiry_form( array $attributes ): string {
	$form_id = 'land' === ( $attributes['form'] ?? '' )
		? (int) get_option( 'nhh_gf_land_form_id' )
		: ( (int) get_option( 'nhh_gf_form_id' ) ?: max( 1, (int) ( $attributes['formId'] ?? 1 ) ) );
	if ( function_exists( 'gravity_form' ) && class_exists( 'GFAPI' ) && GFAPI::get_form( $form_id ) ) {
		return '<div ' . nhh_wrapper( 'nhh-inquiry' ) . '>' . gravity_form( $form_id, false, false, false, null, true, 0, false ) . '</div>';
	}
	$b      = nhh_business_details();
	$note   = current_user_can( 'edit_posts' )
		? '<p class="nhh-inquiry__admin">' . esc_html( sprintf( /* translators: %d: form ID */ __( 'Editors only: Gravity Forms form #%d is not set up yet, so visitors see the phone and email below instead.', 'nhh-core' ), $form_id ) ) . '</p>'
		: '';
	return sprintf(
		'<div %1$s>%2$s<p class="nhh-inquiry__fallback">%3$s <a href="tel:%4$s">%5$s</a></p></div>',
		nhh_wrapper( 'nhh-inquiry' ),
		$note,
		esc_html__( 'Call us:', 'nhh-core' ),
		esc_attr( $b['telephone'] ),
		esc_html( '(704) 966-0510' )
	);
}

add_action(
	'after_setup_theme',
	static function () {
		add_image_size( 'nhh-card', 1240, 827, true );   // 3:2 cards at 2x.
		add_image_size( 'nhh-hero', 2880, 1920, false ); // Full-width heroes and the lightbox.
	}
);
