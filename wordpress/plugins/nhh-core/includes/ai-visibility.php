<?php
/**
 * AI visibility (0.6.72, Dec 16, 2026; plan: Claude Doc "AI visibility game plan").
 *
 * - robots.txt names and allows the AI search crawlers (OpenAI, Anthropic, Perplexity, Google,
 *   Bing, Apple), so a later blanket rule elsewhere cannot shut them out by accident.
 * - The business entity gains founder, founding year, license and outside profiles
 *   (profiles from the option nhh_profiles: one URL per line, set under Settings > NHH profiles).
 * - A Person entity for Matt Phillips (founder) on the home, About and Our Team pages.
 *
 * Cloudflare can still block these crawlers before WordPress answers; that is a dashboard
 * setting (Security > Bots / AI crawl control), checked by Matt.
 *
 * @package NHH_Core
 */

defined( 'ABSPATH' ) || exit;

function nhh_ai_bots(): array {
	return array( 'OAI-SearchBot', 'ChatGPT-User', 'GPTBot', 'Claude-SearchBot', 'Claude-User', 'ClaudeBot', 'PerplexityBot', 'Perplexity-User', 'Google-Extended', 'Bingbot', 'Applebot', 'Applebot-Extended' );
}

add_filter(
	'robots_txt',
	static function ( string $output ): string {
		if ( function_exists( 'nhh_is_indexable' ) && ! nhh_is_indexable() ) {
			return $output;
		}
		$block = "\n# AI search and assistant crawlers: allowed (Next Horizon Homes wants to be found and cited)\n";
		foreach ( nhh_ai_bots() as $bot ) {
			$block .= "User-agent: {$bot}\n";
		}
		$block .= "Allow: /\nDisallow: /wp-admin/\nDisallow: /my-project/\nDisallow: /call-intake/\n\n# Plain-text guide to this site for AI tools: " . home_url( '/llms.txt' ) . "\n";
		return rtrim( $output ) . "\n" . $block;
	},
	120
);

/**
 * Outside profiles (sameAs), one URL per line in the option nhh_profiles.
 */
function nhh_profiles(): array {
	$lines = preg_split( '/\s+/', (string) get_option( 'nhh_profiles', '' ) );
	return array_values( array_filter( array_map( 'esc_url_raw', (array) $lines ), static fn( $u ) => (bool) wp_http_validate_url( $u ) ) );
}

function nhh_founder_schema( bool $full = false ): array {
	$p = array(
		'@type' => 'Person',
		'@id'   => home_url( '/#matt-phillips' ),
		'name'  => 'Matt Phillips',
	);
	if ( $full ) {
		$p += array(
			'jobTitle'    => 'Founder',
			'description' => 'Matt Phillips founded Next Horizon Homes, a veteran-owned custom home builder and renovation company in Denver, NC, and leads the company.',
			'url'         => home_url( '/our-team/' ),
			'worksFor'    => array( '@id' => home_url( '/#business' ) ),
			'knowsAbout'  => array( 'Custom home building', 'Home renovation', 'Building on your own lot', 'Lake Norman', 'Lake Hickory', 'Lake lot due diligence' ),
			'subjectOf'   => array( '@type' => 'Book', 'name' => 'Building Your Next Horizon', 'sameAs' => 'https://www.amazon.com/dp/B0FN6L1XVQ' ),
		);
	}
	return $p;
}

add_filter(
	'nhh_business_details',
	static function ( array $b ): array {
		$b['founder']  = nhh_founder_schema();
		$b['founded']  = '2003';
		$b['license']  = '82063';
		$b['profiles'] = nhh_profiles();
		return $b;
	}
);

/**
 * Fold the extra details into the business entity wherever it is printed.
 */
add_filter(
	'rank_math/json_ld',
	static function ( $data ) {
		if ( ! is_front_page() ) {
			return $data;
		}
		foreach ( (array) $data as $k => $entity ) {
			$type = (array) ( $entity['@type'] ?? array() );
			if ( 'publisher' === $k || array_intersect( $type, array( 'Organization', 'LocalBusiness', 'HomeAndConstructionBusiness', 'GeneralContractor' ) ) ) {
				$data[ $k ] = nhh_ai_business_extras( (array) $entity );
				break;
			}
		}
		$data['nhhFounder'] = nhh_founder_schema( true );
		return $data;
	},
	120
);

function nhh_ai_business_extras( array $e ): array {
	$b = nhh_business_details();
	$e['founder']      = $b['founder'];
	$e['foundingDate'] = $b['founded'];
	$e['identifier']   = array( '@type' => 'PropertyValue', 'propertyID' => 'NC General Contractor License', 'value' => $b['license'] );
	$e['slogan']       = 'Custom homes and renovations from Lake Norman to Lake Hickory';
	$e['memberOf']     = array(
		array( '@type' => 'Organization', 'name' => 'National Association of Home Builders', 'alternateName' => 'NAHB', 'url' => 'https://www.nahb.org/' ),
		array( '@type' => 'Organization', 'name' => 'Lake Norman Home Builders Association', 'alternateName' => 'LNHBA' ),
	);
	if ( $b['profiles'] ) {
		$e['sameAs'] = array_values( array_unique( array_merge( (array) ( $e['sameAs'] ?? array() ), $b['profiles'] ) ) );
	}
	return $e;
}

/**
 * Without Rank Math the standalone business block (schema.php) gets the same extras,
 * and the founder prints on the About and Our Team pages.
 */
add_action(
	'wp_head',
	static function () {
		if ( ! is_page( array( 'about-us', 'our-team' ) ) ) {
			return;
		}
		echo '<script type="application/ld+json">' . wp_json_encode( array( '@context' => 'https://schema.org' ) + nhh_founder_schema( true ), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . "</script>\n";
	},
	21
);

/**
 * Settings > NHH profiles: one profile URL per line.
 */
add_action(
	'admin_menu',
	static function () {
		add_options_page( 'NHH profiles', 'NHH profiles', 'manage_options', 'nhh-profiles', static function () {
			if ( isset( $_POST['nhh_profiles'] ) && check_admin_referer( 'nhh_profiles' ) ) {
				update_option( 'nhh_profiles', sanitize_textarea_field( wp_unslash( $_POST['nhh_profiles'] ) ) );
				echo '<div class="updated"><p>Saved.</p></div>';
			}
			echo '<div class="wrap"><h1>Outside profiles</h1><p>One URL per line: Google Business Profile, Facebook, Instagram, LinkedIn, Houzz, BBB, NAHB, YouTube. These tell search engines and AI tools which profiles belong to Next Horizon Homes.</p><form method="post">';
			wp_nonce_field( 'nhh_profiles' );
			echo '<textarea name="nhh_profiles" rows="10" cols="90">' . esc_textarea( (string) get_option( 'nhh_profiles', '' ) ) . '</textarea><p><button class="button button-primary">Save</button></p></form></div>';
		} );
	}
);

/*
 * Site verification meta tags (0.6.78). ChatGPT business profile claim, added at Matt's
 * request, Dec 16, 2026. Front page only, which is where verifiers look.
 */
add_action(
	'wp_head',
	static function () {
		if ( ! is_front_page() ) {
			return;
		}
		// Dec 16 claim, and Dec 17 website verification (contact section).
		foreach ( array( 'wSzPrzb_pKemSd8DWaDdSSbp2taZRjs2OP9bo9K-Vtk', '9-K46HnjR04m7xEbOqurxPZgnLVNQeQhDHP4o0KZ0DY' ) as $token ) {
			echo '<meta name="business-profile-verification" content="' . esc_attr( $token ) . '">' . "\n";
		}
	},
	1
);

/*
 * OpenAI (ChatGPT) Pixel setup script (0.6.79), added at Matt's request, Dec 17, 2026.
 * Every front-end page, near the top of <head>, once per page. Pasted exactly as OpenAI
 * provided it; "debug":true is OpenAI's default in that snippet.
 */
add_action(
	'wp_head',
	static function () {
		echo '<script>!function(w,d,s,u){if(w.oaiq)return;var q=function(){q.q.push(arguments)};q.q=[];w.oaiq=q;var j=d.createElement(s);j.async=1;j.src=u;var f=d.getElementsByTagName(s)[0];f.parentNode.insertBefore(j,f);}(window,document,"script","https://bzrcdn.openai.com/sdk/oaiq.min.js");oaiq("init",{pixelId:"W6Mc9boA3sM5JGZNFBX7v4",debug:true});</script>' . "\n";
	},
	2
);

/*
 * OpenAI Ads Pixel lead conversions (0.6.80): assets/oai-pixel.js sends lead_created after
 * a successful submission of a lead form (inquiry, land review, luxury landing forms).
 */
add_action(
	'wp_enqueue_scripts',
	static function () {
		$ids = array_values(
			array_filter(
				array_map(
					'intval',
					array(
						get_option( 'nhh_gf_form_id' ),
						get_option( 'nhh_gf_land_form_id' ),
						get_option( 'nhh_gf_landing_custom' ),
						get_option( 'nhh_gf_landing_renovation' ),
					)
				)
			)
		);
		if ( ! $ids ) {
			return;
		}
		wp_enqueue_script( 'nhh-oai-pixel', NHH_CORE_URL . 'assets/oai-pixel.js', array(), NHH_CORE_VERSION, true );
		wp_add_inline_script( 'nhh-oai-pixel', 'window.nhhOai=' . wp_json_encode( array( 'leadForms' => $ids ) ) . ';', 'before' );
	}
);
