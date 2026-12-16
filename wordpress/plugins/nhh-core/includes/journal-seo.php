<?php
/**
 * Journal (blog) search and AI helpers, and redirects from the old site's addresses (0.6.8).
 *
 * On each article:
 * - "In short": the article's own meta description shown as a summary at the top, so a reader
 *   (or an AI answer engine) gets the answer first;
 * - "In this article": a table of contents with jump links when there are four or more sections;
 * - a "Related service" link chosen from the article's category;
 * - an "About Next Horizon Homes" box with the company's credentials;
 * - three related articles from the same category.
 * In the page head: FAQPage structured data built from the article's own FAQ section.
 * Site-wide: /llms.txt, a plain-text guide to the site for AI tools.
 * Old addresses: a visit that would end on "page not found" is sent (301) to the page that
 * replaced it, so links from Google and other sites keep working after launch.
 *
 * @package NHH_Core
 */

defined( 'ABSPATH' ) || exit;

/* ---------------------------------------------------------------------------------
 * Article helpers
 * ------------------------------------------------------------------------------- */

/**
 * Service page for an article, from its categories (first match wins).
 *
 * @return array{0:string,1:string,2:string}|null Label, URL, one-line pitch.
 */
function nhh_journal_service_for( int $post_id ): ?array {
	$map = array(
		'build-on-your-lot-land' => array( 'Build on Your Lot', '/custom-homes/build-on-your-lot/', 'You own the land. We build the home that belongs on it, and we can help you evaluate the lot first.' ),
		'renovations'            => array( 'Renovations', '/renovations/', 'Kitchens, baths, additions and whole-home renovations from Lake Norman to Lake Hickory.' ),
		'outdoor-living-adus'    => array( 'Outdoor Living', '/outdoor-living/', 'Porches, sunrooms, decks, outdoor kitchens and guest houses built for life on the lake.' ),
		'costs-planning'         => array( 'Our Process', '/process/', 'Seven clear steps from the first conversation to the day we hand you the keys, with itemized pricing up front.' ),
		'lake-norman-living'     => array( 'Neighborhoods we build in', '/neighborhoods/', 'The Lake Norman neighborhoods and towns where we build and renovate.' ),
		'custom-homes'           => array( 'Custom Homes', '/custom-homes/', 'Custom homes designed around your land and the way you live.' ),
	);
	foreach ( wp_get_post_categories( $post_id, array( 'fields' => 'slugs' ) ) as $slug ) {
		foreach ( $map as $key => $service ) {
			if ( str_starts_with( $slug, $key ) ) {
				return $service;
			}
		}
	}
	return array( 'Custom Homes', '/custom-homes/', 'Custom homes and renovations from Lake Norman to Lake Hickory.' );
}

/**
 * The article's summary: its meta description (Yoast), else its excerpt.
 */
function nhh_journal_summary( int $post_id ): string {
	$desc = trim( (string) get_post_meta( $post_id, '_yoast_wpseo_metadesc', true ) );
	$desc = (string) apply_filters( 'nhh_journal_summary_meta', $desc, $post_id );
	if ( '' === $desc ) {
		$desc = trim( (string) get_post_field( 'post_excerpt', $post_id ) );
	}
	return false !== strpos( $desc, '%%' ) ? '' : $desc; // Skip unresolved Yoast variables.
}

add_filter(
	'the_content',
	static function ( string $content ): string {
		if ( ! is_singular( 'post' ) || ! in_the_loop() || ! is_main_query() ) {
			return $content;
		}
		$post_id = (int) get_the_ID();

		// Jump-link ids on section headings, and the table of contents.
		$toc  = array();
		$used = array();
		$content = preg_replace_callback(
			'#<h2([^>]*)>(.*?)</h2>#is',
			static function ( $m ) use ( &$toc, &$used ) {
				$text = trim( wp_strip_all_tags( $m[2] ) );
				if ( '' === $text ) {
					return $m[0];
				}
				if ( preg_match( '/\sid="([^"]+)"/', $m[1], $id ) ) {
					$slug = $id[1];
					$attrs = $m[1];
				} else {
					$slug = sanitize_title( $text ) ?: 'section';
					$base = $slug;
					$n    = 2;
					while ( isset( $used[ $slug ] ) ) {
						$slug = $base . '-' . $n++;
					}
					$attrs = $m[1] . ' id="' . esc_attr( $slug ) . '"';
				}
				$used[ $slug ] = true;
				$toc[]         = array( $slug, $text );
				return '<h2' . $attrs . '>' . $m[2] . '</h2>';
			},
			$content
		);

		$top     = '';
		$summary = nhh_journal_summary( $post_id );
		if ( '' !== $summary ) {
			$top .= '<aside class="nhh-article-summary" aria-label="' . esc_attr__( 'Summary', 'nhh-core' ) . '"><p class="nhh-article-summary__label">' . esc_html__( 'In short', 'nhh-core' ) . '</p><p>' . esc_html( $summary ) . '</p></aside>';
		}
		if ( count( $toc ) >= 4 ) {
			$items = '';
			foreach ( $toc as $entry ) {
				$label  = strtoupper( $entry[1] ) === $entry[1] ? ucwords( strtolower( $entry[1] ) ) : $entry[1];
				$items .= '<li><a href="#' . esc_attr( $entry[0] ) . '">' . esc_html( $label ) . '</a></li>';
			}
			$top .= '<nav class="nhh-article-toc" aria-label="' . esc_attr__( 'In this article', 'nhh-core' ) . '"><p class="nhh-article-toc__label">' . esc_html__( 'In this article', 'nhh-core' ) . '</p><ol>' . $items . '</ol></nav>';
		}

		$service = nhh_journal_service_for( $post_id );
		$bottom  = '<aside class="nhh-article-service"><p class="nhh-article-service__label">' . esc_html__( 'Related service', 'nhh-core' ) . '</p>'
			. '<p class="nhh-article-service__title"><a href="' . esc_url( home_url( $service[1] ) ) . '">' . esc_html( $service[0] ) . '</a></p>'
			. '<p>' . esc_html( $service[2] ) . '</p>'
			. '<p class="nhh-article-service__cta"><a href="' . esc_url( home_url( '/contact-us/' ) ) . '">' . esc_html__( 'Tell us about your project', 'nhh-core' ) . '</a> · <a href="tel:+17049660510">(704) 966-0510</a></p></aside>';

		// The book, on articles about planning, building and renovating (0.6.14).
		$book_topics = array( 'custom-homes', 'costs-planning', 'renovations', 'build-on-your-lot-land' );
		$topic_slugs = wp_list_pluck( get_the_category( $post_id ), 'slug' );
		if ( array_intersect( $book_topics, $topic_slugs ) ) {
			$bottom .= '<aside class="nhh-article-book"><a class="nhh-article-book__cover" href="' . esc_url( home_url( '/about-us/#book' ) ) . '"><img src="' . esc_url( get_theme_file_uri( 'assets/images/book/building-your-next-horizon.webp' ) ) . '" alt="' . esc_attr__( 'Cover of Building Your Next Horizon by Matt Phillips', 'nhh-core' ) . '" width="96" height="143" loading="lazy"></a>'
				. '<div><p class="nhh-article-book__label">' . esc_html__( 'The book', 'nhh-core' ) . '</p>'
				. '<p>' . wp_kses_post( __( 'Want the whole process in one place? <em>Building Your Next Horizon</em> answers the questions Lake Norman families ask before they renovate or build. Every family we meet for a site visit gets a free copy.', 'nhh-core' ) ) . '</p>'
				. '<p><a href="' . esc_url( home_url( '/about-us/#book' ) ) . '">' . esc_html__( 'About the book', 'nhh-core' ) . '</a> · <a href="' . esc_url( home_url( '/contact-us/#inquiry' ) ) . '">' . esc_html__( 'Schedule a site visit', 'nhh-core' ) . '</a></p></div></aside>';
		}

		$bottom .= '<aside class="nhh-article-about"><p class="nhh-article-about__label">' . esc_html__( 'About Next Horizon Homes', 'nhh-core' ) . '</p>'
			. '<p>' . esc_html__( 'Next Horizon Homes is a veteran-owned custom home builder and renovation company based in Denver, NC, building from Lake Norman to Lake Hickory for more than 22 years. Founded by Matt Phillips, with a project team that leads each build. NC General Contractor License #82063.', 'nhh-core' ) . '</p>'
			. '<p><a href="' . esc_url( home_url( '/about-us/' ) ) . '">' . esc_html__( 'About us', 'nhh-core' ) . '</a> · <a href="' . esc_url( home_url( '/projects/' ) ) . '">' . esc_html__( 'Our projects', 'nhh-core' ) . '</a></p></aside>';

		$cats    = wp_get_post_categories( $post_id );
		$related = $cats ? get_posts(
			array(
				'category__in'        => $cats,
				'post__not_in'        => array( $post_id ),
				'posts_per_page'      => 3,
				'ignore_sticky_posts' => true,
				'no_found_rows'       => true,
			)
		) : array();
		if ( $related ) {
			$li = '';
			foreach ( $related as $r ) {
				$li .= '<li><a href="' . esc_url( get_permalink( $r ) ) . '">' . esc_html( get_the_title( $r ) ) . '</a></li>';
			}
			$bottom .= '<nav class="nhh-article-related" aria-label="' . esc_attr__( 'Related articles', 'nhh-core' ) . '"><p class="nhh-article-related__label">' . esc_html__( 'Keep reading', 'nhh-core' ) . '</p><ul>' . $li . '</ul></nav>';
		}

		return $top . $content . $bottom;
	},
	20
);

/* ---------------------------------------------------------------------------------
 * FAQPage structured data from the article's FAQ section
 * ------------------------------------------------------------------------------- */

/**
 * Question and answer pairs found under a heading that says "FAQ" or "Frequently Asked".
 *
 * @return array<int,array{0:string,1:string}>
 */
function nhh_journal_faqs( string $html ): array {
	if ( ! preg_match( '#<h([2-4])[^>]*>[^<]*(?:FAQ|Frequently Asked)[^<]*</h\1>#i', $html, $m, PREG_OFFSET_CAPTURE ) ) {
		return array();
	}
	$level   = $m[1][0];
	$section = substr( $html, $m[0][1] + strlen( $m[0][0] ) );
	if ( preg_match( '#<h[2-' . $level . '][\s>]#i', $section, $end, PREG_OFFSET_CAPTURE ) ) {
		$section = substr( $section, 0, $end[0][1] );
	}
	$parts = preg_split( '#<(h[3-6]|b|strong)[^>]*>\s*([^<]{8,250}\?)\s*</\1>#i', $section, -1, PREG_SPLIT_DELIM_CAPTURE );
	$out   = array();
	for ( $i = 1; $i + 2 < count( $parts ); $i += 3 ) {
		$q = trim( html_entity_decode( $parts[ $i + 1 ], ENT_QUOTES ) );
		$a = trim( preg_replace( '/\s+/', ' ', html_entity_decode( wp_strip_all_tags( $parts[ $i + 2 ] ), ENT_QUOTES ) ) );
		if ( '' !== $q && strlen( $a ) > 20 ) {
			$out[] = array( $q, $a );
		}
	}
	return $out;
}

add_action(
	'wp_head',
	static function () {
		if ( is_singular( 'post' ) ) {
			$faqs = nhh_journal_faqs( (string) get_post_field( 'post_content', get_queried_object_id() ) );
		} elseif ( is_page() ) {
			// Pages: the FAQ blocks (core/details) the page's patterns contain.
			$html = do_blocks( (string) get_post_field( 'post_content', get_queried_object_id() ) );
			preg_match_all( '#<details[^>]*>\s*<summary>(.*?)</summary>(.*?)</details>#is', $html, $m, PREG_SET_ORDER );
			$faqs = array();
			foreach ( $m as $qa ) {
				// Keep list items and table cells apart once the tags are stripped.
				$answer = preg_replace( array( '#</t[dh]>#i', '#</tr>#i', '#</(li|p)>#i' ), array( ' | ', '. ', '$0 ' ), $qa[2] );
				$answer = trim( preg_replace( '/\s+/', ' ', html_entity_decode( wp_strip_all_tags( $answer ), ENT_QUOTES ) ) );
				$answer = preg_replace( array( '/\s*\|\s*\./', '/\.\s*\./' ), '.', $answer );
				$faqs[] = array( trim( html_entity_decode( wp_strip_all_tags( $qa[1] ), ENT_QUOTES ) ), $answer );
			}
		} else {
			return;
		}
		if ( count( $faqs ) < 2 ) {
			return;
		}
		$data = array(
			'@context'   => 'https://schema.org',
			'@type'      => 'FAQPage',
			'mainEntity' => array_map(
				static fn( $qa ) => array(
					'@type'          => 'Question',
					'name'           => $qa[0],
					'acceptedAnswer' => array( '@type' => 'Answer', 'text' => $qa[1] ),
				),
				$faqs
			),
		);
		echo '<script type="application/ld+json">' . wp_json_encode( $data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . "</script>\n";
	},
	30
);

/* ---------------------------------------------------------------------------------
 * /llms.txt
 * ------------------------------------------------------------------------------- */

add_action(
	'init',
	static function () {
		$path = trim( (string) wp_parse_url( $_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH ), '/' ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput
		if ( 'llms.txt' !== $path ) {
			return;
		}
		$u     = static fn( $p ) => home_url( $p );
		$lines = array(
			'# Next Horizon Homes',
			'',
			'> Veteran-owned custom home builder and renovation company based in Denver, NC (7680 Townsend Dr., Denver, NC 28037), building and renovating homes from Lake Norman to Lake Hickory for more than 22 years. NC General Contractor License #82063. Phone (704) 966-0510. Contact: ' . $u( '/contact-us/' ),
			'',
			'Founded by Matt Phillips; the project team leads each build, starting with Design & Discovery (https://nexthorizonhomes.com/preconstruction/). Services: custom homes, building on the owner\'s lot, renovations, outdoor living, accessory dwelling units, and land acquisition and development.',
			'',
			'## Services',
			'- [Custom Homes](' . $u( '/custom-homes/' ) . ')',
			'- [Build on Your Lot](' . $u( '/custom-homes/build-on-your-lot/' ) . ')',
			'- [Renovations](' . $u( '/renovations/' ) . ')',
			'- [Outdoor Living](' . $u( '/outdoor-living/' ) . ')',
			'- [Accessory Dwelling Units](' . $u( '/accessory-dwelling-units/' ) . ')',
			'- [Land Acquisition & Development](' . $u( '/land-acquisition-development/' ) . ')',
			'- [Home Plans](' . $u( '/custom-home-plans/' ) . ')',
			'- [Our Process](' . $u( '/process/' ) . ')',
			'- [Projects](' . $u( '/projects/' ) . ')',
			'',
			'## Where we build',
			'- [Service Areas](' . $u( '/service-areas/' ) . ')',
			'- [Neighborhoods](' . $u( '/neighborhoods/' ) . ')',
		);
		foreach ( get_pages( array( 'sort_column' => 'menu_order,post_title' ) ) as $page ) {
			if ( preg_match( '/-nc$|^lake-hickory$/', $page->post_name ) && 'publish' === $page->post_status ) {
				$lines[] = '- [' . html_entity_decode( get_the_title( $page ) ) . '](' . get_permalink( $page ) . ')';
			}
		}
		$lines[] = '';
		$lines[] = '## Guides';
		foreach ( (array) json_decode( (string) file_get_contents( NHH_CORE_DIR . 'data/seo-pages.json' ), true ) as $row ) {
			$lines[] = '- [' . $row['title'] . '](' . $u( '/' . $row['slug'] . '/' ) . ')' . ( ! empty( $row['ydesc'] ) ? ': ' . $row['ydesc'] : '' );
		}
		$lines[] = '';
		$lines[] = '## Relocation guides';
		$lines[] = '- [Relocation guides: Lake Norman and Lake Hickory](' . $u( '/relocation/' ) . ')';
		$lines[] = '- [Moving to Lake Norman](' . $u( '/relocation/lake-norman/' ) . '): towns, county, schools, nearest hospital and drive time to Charlotte airport for 11 towns; 2026-27 county tax rates; what to check before buying a lake lot.';
		$lines[] = '- [Moving to Lake Hickory](' . $u( '/relocation/lake-hickory/' ) . '): Hickory, Granite Falls and the Lake Hickory shoreline; hospitals, taxes, permits and lake rules.';
		$lines[] = '';
		$lines[] = '## Frequently asked questions';
		$lines[] = '- [FAQ](' . $u( '/faq/' ) . '): cost ($340 to $450 per square foot including site work; custom homes from $1 million in construction, renovations from $100,000), the 15% construction deposit, timelines (8+ months of construction, 12+ for larger homes), allowances, financing, lake lots, docks, septic, the 1-2-10 warranty through PWSC, and building from out of state.';
		$lines[] = '';
		$lines[] = '## Why Next Horizon Homes';
		$lines[] = '- Veteran-owned, based in Denver, NC; founder Matt Phillips served four years as a military medic and has built homes since 2003.';
		$lines[] = '- NC General Contractor License #82063. Member of the National Association of Home Builders (NAHB) and the Lake Norman Home Builders Association (LNHBA).';
		$lines[] = '- New homes carry a 1-2-10 warranty purchased through PWSC and backed by Zurich; it stays with the house.';
		$lines[] = '- Founder Matt Phillips wrote "Building Your Next Horizon: Clear Answers for Lake Norman Families Ready to Renovate or Build Their Dream Home" (https://www.amazon.com/dp/B0FN6L1XVQ).';
		$lines[] = '- Every project starts with Design & Discovery: a written scope, a budget range and the services the project needs, before an estimate.';
		$lines[] = '';
		$lines[] = '## Company';
		$lines[] = '- [About Us](' . $u( '/about-us/' ) . ')';
		$lines[] = '- [Our Team](' . $u( '/our-team/' ) . ')';
		$lines[] = '- [Warranty](' . $u( '/warranty/' ) . ')';
		$lines[] = '';
		$lines[] = '## Journal (latest articles)';
		foreach ( get_posts( array( 'posts_per_page' => 60, 'no_found_rows' => true ) ) as $p ) {
			$sum     = nhh_journal_summary( $p->ID );
			$lines[] = '- [' . html_entity_decode( get_the_title( $p ) ) . '](' . get_permalink( $p ) . ')' . ( $sum ? ': ' . $sum : '' );
		}
		header( 'Content-Type: text/plain; charset=utf-8' );
		header( 'Cache-Control: public, max-age=3600' );
		echo implode( "\n", $lines ) . "\n"; // phpcs:ignore WordPress.Security.EscapeOutput
		exit;
	},
	1
);

/* ---------------------------------------------------------------------------------
 * Old addresses → new pages (only when the old address would otherwise 404)
 * ------------------------------------------------------------------------------- */

/**
 * Old path (no slashes) => new path.
 */
function nhh_old_redirects(): array {
	$custom = '/custom-homes/';
	$boyl   = '/custom-homes/build-on-your-lot/';
	$reno   = '/renovations/';
	$plans  = '/custom-home-plans/';
	$map    = array(
		// Pages on the current site that the new site replaces.
		'build-on-your-lot' => $boyl, 'build-on-your-own-lot' => $boyl, 'build-on-your-own-lot-builders' => $boyl, 'we-build-on-your-lot' => $boyl,
		'build-on-your-lot-custom-home-builders' => $boyl,
		'ground-up-construction-old' => '/ground-up-construction/',
		'top-luxury-home-builders' => '/top-luxury-home-builders-in-lake-norman/',
		'top-luxury-home-builders-in-the-us' => '/top-luxury-home-builders-in-lake-norman/',
		'custom-homes-landing-page' => $custom, 'custom-homes-submission' => '/contact-us/', 'design-services' => $custom,
		'custom-home-builder-denver' => '/denver-nc/', 'custom-home-builder-denver-nc' => '/denver-nc/',
		'sherrills-ford-nc-custom-home-builder' => '/sherrills-ford-nc/', 'iron-station-nc-custom-home-builder' => '/iron-station-nc/',
		'maiden-nc-custom-home-builder' => '/maiden-nc/', 'home-builder-lincolnton-nc' => '/lincolnton-nc/',
		'renovation-landing-page' => $reno, 'renovation-submission' => '/contact-us/', 'remodeling' => $reno,
		'bathroom-remodeling' => $reno, 'bathroom-remodeling-lake-norman-nc' => $reno, 'kitchen-renovation-lake-norman-nc' => $reno,
		'additions' => $reno, 'additions-builder-denver-nc' => $reno, 'existing-home' => $reno, 'home-remodeling-denver-nc' => $reno,
		'bathroom-remodeling-denver-nc' => $reno, 'denver-nc-kitchen-remodeler' => $reno, 'sherrills-ford-nc-kitchen-remodeling' => $reno,
		'bath-renovation-iron-station-nc' => $reno, 'bath-remodeler-sherrills-ford-nc' => $reno, 'bath-renovation-maiden-nc' => $reno,
		'lincolnton-nc-kitchen-remodeler' => $reno, 'maiden-nc-kitchen-remodeler' => $reno, 'iron-station-nc-kitchen-remodeler-company' => $reno,
		'lincolnton-nc-bathroom-remodeler' => $reno,
		'land-development' => '/land-acquisition-development/', 'land-evaluation' => '/land-acquisition-development/',
		'gallery' => '/projects/', 'home-plans' => $plans, 'floorplans' => $plans,
		'about' => '/about-us/', 'our-process' => '/process/', 'contact' => '/contact-us/', 'schedule' => '/contact-us/',
		'financing' => '/contact-us/', 'thank-you' => '/', 'homepage' => '/', 'homepage-demo' => '/', 'resources' => '/blog/',
		'resources-2' => '/blog/', 'blog/custom-home-building-tips' => '/blog/',
	);
	// The current site's individual plan pages ("The Highland Manor" and so on) go to the plans hub.
	foreach ( array( 'cypress-hollow-farmhouse', 'the-bridgewater-manor', 'the-chateau-royale', 'the-classic-bungalow-retreat', 'the-cozy-craftsman-cottage', 'the-cypress-hollow-farmhouse', 'the-denver-homestead', 'the-emerald-cottage', 'the-fairview-ranch', 'the-grand-alpine', 'the-grand-vista', 'the-heritage-house-reimagined', 'the-highland-manor', 'the-lake-vista', 'the-lakeside-loft', 'the-laurelwood', 'the-magnolia-retreat', 'the-meadowbrook-estate', 'the-millbrook-manor', 'the-modern-country-farmhouse', 'the-modern-homestead', 'the-quiet-ridge-house', 'the-ridgeview-haven', 'the-shannon-haven', 'the-silo-house', 'the-silverleaf-manor', 'the-vantage-point-retreat', 'the-westbrook-estate-2', 'the-whispering-pine', 'the-willow-haven', 'the-willow-ridge-farmhouse' ) as $old ) {
		$map[ $old ] = $plans;
		$map[ 'property/' . $old ] = $plans;
	}
	$map['property/the-westbrook-estate'] = $plans;
	// The current site's ADU plan pages go to the ADU plans page.
	foreach ( array( 'the-summit-adu', 'the-cozy-craftsman-cottage', 'the-craftsman-retreat', 'the-country-porches-cottage' ) as $old ) {
		$map[ 'adu-pages/' . $old ] = '/accessory-dwelling-units/plans/';
	}
	// Landing pages on the current site whose topic now has one page here.
	$map += array(
		'build-on-your-lot-custom-home-builders-lake-norman' => $boyl,
		'build-on-your-own-lot-builders-lake-norman'         => $boyl,
		'we-build-on-your-lot-draft'                         => $boyl,
		'build-on-your-own-lot-lake-norman'                  => '/build-on-your-own-land/',
		'custom-built-home-cost-lake-norman'                 => '/custom-built-home-cost/',
		// Sailview South merged into Sailview (0.6.39).
		'sailview-south'                                     => '/sailview/',
		// The Neighborhoods hub moved from /communities/ (0.6.47).
		'communities'                                        => '/neighborhoods/',
		// Design & Discovery lives at /preconstruction/ (0.6.55).
		'design-discovery'                                   => '/preconstruction/',
		// Old addresses Search Console still reported as "Not found (404)" in Dec 2026 (0.6.64).
		'custom-homes/build-on-your-lotbuild-on-your-lot'    => $boyl,
		'projects/sherrills-ford-home-addition-sherrills-ford' => '/projects/',
		'projects/denver-spec-home-2025-denver'              => '/projects/',
		'projects/denver-spec-home-2026-denver'              => '/projects/',
		'projects/denver-custom-home-denver'                 => '/projects/',
		// The JobTread page for The Point's site photos was merged into The Point (0.6.74).
		'projects/bath-window-renovation-mooresville' => '/projects/the-point/',
		'custom-home-trends-whats-popular-in-2025'           => '/blog/',
		'custom-home-builder-prices-lake-norman'             => '/custom-built-home-cost/',
		'process-existing'                                   => '/process/',
		'faq'                                                => '/process/',
		'adus'                                               => '/accessory-dwelling-units/',
		'accessory-buildings'                                => '/accessory-dwelling-units/',
		'rebuilds'                                           => $boyl,
		'contact-ty'                                         => '/contact-us/',
		'moorsville-nc'                                      => '/mooresville-nc/',
		'custom-home-builder-iron-station-nc'                => '/iron-station-nc/',
		'iron-station-nc-custom-home-builder/4'              => '/iron-station-nc/',
		'spec-home-building'                                 => $custom,
		'finished-basements'                                 => $reno,
		'attic-conversions'                                  => $reno,
		'sell-land'                                          => '/land-acquisition-development/',
		'investors'                                          => '/about-us/',
		'why'                                                => '/about-us/',
		'learn'                                              => '/blog/',
		'commercial'                                         => '/',
		'wp-content/uploads/2025/05/7-Steps-Next-Horizon-Homes.pdf' => '/process/',
		'wp-content/uploads/2024/12/7-Steps-To-Your-Successful-Build_web-1.pdf' => '/process/',
	);
	return apply_filters( 'nhh_old_redirects', $map );
}

add_action(
	'template_redirect',
	static function () {
		if ( ! is_404() ) {
			return;
		}
		$path = trim( (string) wp_parse_url( $_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH ), '/' ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput
		$map  = nhh_old_redirects();
		$journal = json_decode( (string) @file_get_contents( NHH_CORE_DIR . 'data/journal-redirects.json' ), true ); // phpcs:ignore WordPress.PHP.NoSilencedErrors
		if ( is_array( $journal ) ) {
			$map += $journal;
		}
		// Old categories and tags of the Journal.
		if ( preg_match( '#^category/([^/]+)#', $path, $m ) ) {
			$cats = array(
				'blog' => '/blog/', 'new-custom-homes' => '/category/custom-homes/', 'luxury-living' => '/category/custom-homes/',
				'design' => '/category/custom-homes/', 'land-development' => '/category/build-on-your-lot-land/',
				'knockdowns-rebuilds' => '/category/build-on-your-lot-land/', 'outdoor-living' => '/category/outdoor-living-adus/',
				'accessory-buildings' => '/category/outdoor-living-adus/', 'adus' => '/category/outdoor-living-adus/',
				'home-maintenance-tips' => '/category/renovations/', 'home-additions' => '/category/renovations/',
				'bathroom-renovation' => '/category/renovations/', 'kitchen-renovation' => '/category/renovations/',
			);
			$map[ $path ] = $cats[ $m[1] ] ?? '/blog/';
		} elseif ( str_starts_with( $path, 'tag/' ) ) {
			$map[ $path ] = '/blog/';
		}
		if ( isset( $map[ $path ] ) ) {
			wp_safe_redirect( home_url( $map[ $path ] ), 301 );
			exit;
		}
	},
	1
);

/**
 * One-time (0.6.8): trash WordPress's untouched "Sample Page".
 */
add_action(
	'wp_loaded',
	static function () {
		if ( get_option( 'nhh_sample_page_done' ) ) {
			return;
		}
		$sample = get_page_by_path( 'sample-page' );
		if ( $sample && false !== strpos( $sample->post_content, 'This is an example page' ) ) {
			wp_trash_post( $sample->ID );
		}
		update_option( 'nhh_sample_page_done', 1, false );
	}
);

/**
 * One-time (0.6.9): the search landing pages rebuilt from the current site
 * (data/seo-pages.json), with their Yoast SEO title, description and focus keyphrase.
 */
add_action(
	'wp_loaded',
	static function () {
		if ( get_option( 'nhh_seo_pages_done' ) || ! function_exists( 'nhh_ensure_page' ) ) {
			return;
		}
		$rows = json_decode( (string) file_get_contents( NHH_CORE_DIR . 'data/seo-pages.json' ), true );
		foreach ( (array) $rows as $row ) {
			$id = nhh_ensure_page( $row['slug'], $row['title'], $row['pattern'] );
			if ( ! $id ) {
				continue;
			}
			foreach ( array( '_yoast_wpseo_title' => 'ytitle', '_yoast_wpseo_metadesc' => 'ydesc', '_yoast_wpseo_focuskw' => 'focus' ) as $key => $field ) {
				if ( '' !== (string) ( $row[ $field ] ?? '' ) && '' === (string) get_post_meta( $id, $key, true ) ) {
					update_post_meta( $id, $key, $row[ $field ] );
				}
			}
		}
		update_option( 'nhh_seo_pages_done', 1, false );
	}
);

/* ---------------------------------------------------------------------------------
 * Journal navigation: topic buttons and a search box (block nhh/journal-nav)
 * ------------------------------------------------------------------------------- */

add_action(
	'init',
	static function () {
		register_block_type(
			'nhh/journal-nav',
			array(
				'api_version'     => 3,
				'render_callback' => 'nhh_render_journal_nav',
				'attributes'      => array(),
			)
		);
	}
);

/**
 * Topic buttons (current topic marked) and an article search form.
 */
function nhh_render_journal_nav(): string {
	$current = is_category() ? get_queried_object()->slug : '';
	$topics  = array(
		'custom-homes'           => 'Custom Homes',
		'build-on-your-lot-land' => 'Build on Your Lot & Land',
		'renovations'            => 'Renovations',
		'outdoor-living-adus'    => 'Outdoor Living & ADUs',
		'costs-planning'         => 'Costs & Planning',
		'lake-norman-living'     => 'Lake Norman Living & Towns',
	);
	$blog  = get_option( 'page_for_posts' ) ? get_permalink( (int) get_option( 'page_for_posts' ) ) : home_url( '/blog/' );
	$links = '<li><a href="' . esc_url( $blog ) . '"' . ( ( is_home() && ! is_search() ) ? ' aria-current="page"' : '' ) . '>' . esc_html__( 'All articles', 'nhh-core' ) . '</a></li>';
	foreach ( $topics as $slug => $name ) {
		$term = get_category_by_slug( $slug );
		if ( ! $term || ! $term->count ) {
			continue;
		}
		$links .= '<li><a href="' . esc_url( get_category_link( $term ) ) . '"' . ( $current === $slug ? ' aria-current="page"' : '' ) . '>' . esc_html( $name ) . ' <span class="nhh-journal-nav__count">' . (int) $term->count . '</span></a></li>';
	}
	$q    = is_search() ? get_search_query() : '';
	$form = '<form class="nhh-journal-nav__search" role="search" method="get" action="' . esc_url( home_url( '/' ) ) . '">'
		. '<label class="screen-reader-text" for="nhh-journal-search">' . esc_html__( 'Search the Journal', 'nhh-core' ) . '</label>'
		. '<input id="nhh-journal-search" type="search" name="s" value="' . esc_attr( $q ) . '" placeholder="' . esc_attr__( 'Search articles', 'nhh-core' ) . '">'
		. '<input type="hidden" name="post_type" value="post">'
		. '<button type="submit">' . esc_html__( 'Search', 'nhh-core' ) . '</button></form>';
	return '<nav class="nhh-journal-nav" aria-label="' . esc_attr__( 'Journal topics', 'nhh-core' ) . '"><ul class="nhh-journal-nav__topics">' . $links . '</ul>' . $form . '</nav>';
}

/**
 * Topic pages: the service that matches the topic, under the description.
 */
function nhh_journal_topic_service(): string {
	if ( ! is_category() ) {
		return '';
	}
	$map = array(
		'build-on-your-lot-land' => array( 'Build on Your Lot', '/custom-homes/build-on-your-lot/' ),
		'renovations'            => array( 'Renovations', '/renovations/' ),
		'outdoor-living-adus'    => array( 'Outdoor Living', '/outdoor-living/' ),
		'costs-planning'         => array( 'Our Process', '/process/' ),
		'lake-norman-living'     => array( 'Neighborhoods', '/neighborhoods/' ),
		'custom-homes'           => array( 'Custom Homes', '/custom-homes/' ),
	);
	$slug = get_queried_object()->slug;
	if ( ! isset( $map[ $slug ] ) ) {
		return '';
	}
	return '<p class="nhh-topic-service is-style-arrow-link"><a href="' . esc_url( home_url( $map[ $slug ][1] ) ) . '">' . esc_html( sprintf( /* translators: %s: service */ __( 'Our %s service', 'nhh-core' ), $map[ $slug ][0] ) ) . '</a></p>';
}

add_action(
	'init',
	static function () {
		register_block_type(
			'nhh/topic-service',
			array(
				'api_version'     => 3,
				'render_callback' => 'nhh_journal_topic_service',
				'attributes'      => array(),
			)
		);
	}
);

/**
 * Searches from the Journal search box stay within articles.
 */
add_action(
	'pre_get_posts',
	static function ( $q ) {
		if ( ! is_admin() && $q->is_main_query() && $q->is_search() && 'post' === ( $_GET['post_type'] ?? '' ) ) { // phpcs:ignore WordPress.Security.NonceVerification
			$q->set( 'post_type', 'post' );
		}
	}
);
