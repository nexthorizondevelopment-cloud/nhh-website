<?php
/**
 * Lead attribution (0.6.80).
 *
 * assets/oai-pixel.js saves the ad parameters a visitor arrives with (utm_*, gclid, fbclid,
 * oppref) in a first-party cookie, nhh_attr, for 90 days. When that visitor sends any form
 * that creates a JobTread lead, the parameters are added to the lead's notes, and a visit
 * from a ChatGPT ad (utm_source=chatgpt) sets Lead Source to "ChatGPT Ads", but only once
 * that option exists on JobTread's Lead Source field; until then the source stays "Website"
 * and the notes still say ChatGPT Ads.
 *
 * @package NHH_Core
 */

defined( 'ABSPATH' ) || exit;

const NHH_CHATGPT_LEAD_SOURCE = 'ChatGPT Ads';

/**
 * The saved ad parameters for this visitor (empty array if none).
 *
 * @return array<string,string>
 */
function nhh_lead_attribution(): array {
	if ( empty( $_COOKIE['nhh_attr'] ) ) {
		return array();
	}
	$raw = json_decode( wp_unslash( (string) $_COOKIE['nhh_attr'] ), true ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput
	if ( ! is_array( $raw ) ) {
		return array();
	}
	$out = array();
	foreach ( array( 'utm_source', 'utm_medium', 'utm_campaign', 'utm_term', 'utm_content', 'gclid', 'fbclid', 'oppref', 'landing', 'date' ) as $k ) {
		if ( isset( $raw[ $k ] ) && '' !== (string) $raw[ $k ] ) {
			$out[ $k ] = substr( sanitize_text_field( (string) $raw[ $k ] ), 0, 200 );
		}
	}
	return $out;
}

/**
 * Whether this visit came from a ChatGPT ad.
 *
 * @param array $a Attribution from nhh_lead_attribution().
 */
function nhh_attr_is_chatgpt( array $a ): bool {
	return in_array( strtolower( $a['utm_source'] ?? '' ), array( 'chatgpt', 'openai', 'chatgpt_ads' ), true ) || ! empty( $a['oppref'] );
}

/**
 * Whether JobTread's Lead Source field offers a value (checked at most twice a day).
 *
 * @param string $value Option label.
 */
function nhh_jobtread_source_exists( string $value ): bool {
	$options = get_transient( 'nhh_jt_source_options' );
	if ( ! is_array( $options ) ) {
		$ids = nhh_jobtread_ids();
		$r   = nhh_jobtread_query( array( 'customField' => array( '$' => array( 'id' => $ids['customer_source'] ), 'options' => new stdClass() ) ) );
		$options = is_wp_error( $r ) ? array() : (array) ( $r['customField']['options'] ?? array() );
		set_transient( 'nhh_jt_source_options', $options, $options ? 12 * HOUR_IN_SECONDS : 15 * MINUTE_IN_SECONDS );
	}
	return in_array( $value, $options, true );
}

/**
 * Add the ad parameters to a lead before it goes to JobTread.
 */
add_filter(
	'nhh_jobtread_lead_payload',
	static function ( array $p ): array {
		$a = nhh_lead_attribution();
		if ( ! $a ) {
			return $p;
		}
		$ids   = nhh_jobtread_ids();
		$label = nhh_attr_is_chatgpt( $a ) ? 'Ad click: ChatGPT Ads' : 'Ad click';
		$parts = array();
		foreach ( $a as $k => $v ) {
			$parts[] = $k . '=' . $v;
		}
		$line = $label . ' (' . implode( ', ', $parts ) . ')';
		$p['customer_fields'][ $ids['customer_notes'] ] = trim( ( $p['customer_fields'][ $ids['customer_notes'] ] ?? '' ) . "\n" . $line );
		$p['job_description']                          = trim( ( $p['job_description'] ?? '' ) . "\n" . $line );
		if ( nhh_attr_is_chatgpt( $a ) && nhh_jobtread_source_exists( NHH_CHATGPT_LEAD_SOURCE ) ) {
			$p['customer_fields'][ $ids['customer_source'] ] = NHH_CHATGPT_LEAD_SOURCE;
		}
		return $p;
	}
);
