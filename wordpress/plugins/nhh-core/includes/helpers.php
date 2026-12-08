<?php
/**
 * Helpers shared by the project blocks.
 *
 * @package NHH_Core
 */

defined( 'ABSPATH' ) || exit;

/**
 * First term name of a taxonomy on a post, or ''.
 */
function nhh_first_term( int $post_id, string $taxonomy ): string {
	$terms = get_the_terms( $post_id, $taxonomy );
	return ( $terms && ! is_wp_error( $terms ) ) ? $terms[0]->name : '';
}

/**
 * Eyebrow parts for a project: status, type, location (whichever are set).
 *
 * @return string[]
 */
function nhh_project_eyebrow_parts( int $post_id, bool $with_type = true ): array {
	$parts = array( nhh_first_term( $post_id, 'project_status' ) );
	if ( $with_type ) {
		$parts[] = nhh_first_term( $post_id, 'project_type' );
	}
	$parts[] = nhh_first_term( $post_id, 'project_location' );
	return array_values( array_filter( $parts ) );
}

/**
 * Eyebrow text, e.g. "Completed · Custom home · Sherrills Ford" (shown uppercase by CSS).
 */
function nhh_project_eyebrow( int $post_id, bool $with_type = true ): string {
	return implode( ' · ', nhh_project_eyebrow_parts( $post_id, $with_type ) );
}

/**
 * Ordered gallery attachment IDs for a project.
 *
 * @return int[]
 */
function nhh_project_gallery_ids( int $post_id ): array {
	$ids = get_post_meta( $post_id, 'nhh_gallery', true );
	if ( is_string( $ids ) && '' !== $ids ) {
		$ids = array_map( 'intval', explode( ',', $ids ) );
	}
	return is_array( $ids ) ? array_values( array_filter( array_map( 'intval', $ids ) ) ) : array();
}

/**
 * One project card: 3:2 photo, eyebrow, title. The whole card is the link.
 */
function nhh_project_card( int $post_id, string $size = 'nhh-card', string $extra_class = '' ): string {
	$thumb_id = (int) get_post_thumbnail_id( $post_id );
	$image    = $thumb_id
		? wp_get_attachment_image(
			$thumb_id,
			$size,
			false,
			array(
				'class'   => 'nhh-card__img',
				'loading' => 'lazy',
				'sizes'   => '(max-width: 767px) 100vw, (max-width: 1240px) 50vw, 620px',
			)
		)
		: '<span class="nhh-card__img nhh-card__img--empty" aria-hidden="true"></span>';

	$label = get_post_meta( $post_id, 'nhh_rendering', true ) ? '<span class="nhh-card__flag">' . esc_html__( 'Rendering', 'nhh-core' ) . '</span>' : '';

	return sprintf(
		'<a class="nhh-card %1$s" href="%2$s"><span class="nhh-card__media">%3$s%4$s</span><span class="nhh-eyebrow nhh-card__eyebrow">%5$s</span><span class="nhh-card__title">%6$s</span>%7$s</a>',
		esc_attr( $extra_class ),
		esc_url( get_permalink( $post_id ) ),
		$image,
		$label,
		esc_html( nhh_project_eyebrow( $post_id ) ),
		esc_html( get_the_title( $post_id ) ),
		( function_exists( 'nhh_jt_updated_label' ) && nhh_jt_updated_label( $post_id ) ) ? '<span class="nhh-card__updated">' . esc_html( nhh_jt_updated_label( $post_id ) ) . '</span>' : ''
	);
}

/**
 * Format a spec number for display (no trailing .0).
 *
 * @param mixed $value Stored meta value.
 */
function nhh_format_spec( $value ): string {
	if ( '' === $value || null === $value ) {
		return '';
	}
	$number = (float) $value;
	return floor( $number ) === $number ? number_format_i18n( $number ) : number_format_i18n( $number, 1 );
}
