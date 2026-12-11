<?php
/**
 * NHH Theme setup.
 *
 * @package NHH_Theme
 */

defined( 'ABSPATH' ) || exit;

define( 'NHH_THEME_VERSION', wp_get_theme( 'nhh-theme' )->get( 'Version' ) ?: '0.1.0' );

add_action(
	'after_setup_theme',
	static function () {
		add_theme_support( 'wp-block-styles' );
		add_theme_support( 'editor-styles' );
		add_editor_style( 'style.css' );
		add_theme_support( 'responsive-embeds' );
		add_theme_support(
			'custom-logo',
			array(
				'height'      => 361,
				'width'       => 480,
				'flex-height' => true,
				'flex-width'  => true,
			)
		);
		remove_theme_support( 'core-block-patterns' ); // Pages are assembled from NHH patterns only.
	}
);

add_action(
	'wp_enqueue_scripts',
	static function () {
		wp_enqueue_style( 'nhh-theme', get_stylesheet_uri(), array(), NHH_THEME_VERSION );
	}
);

// Preload the one font file so headlines don't shift.
add_action(
	'wp_head',
	static function () {
		foreach ( array( 'Inter-Variable.woff2', 'EBGaramond-Variable.woff2' ) as $font ) {
			printf(
				'<link rel="preload" href="%s" as="font" type="font/woff2" crossorigin>' . "\n",
				esc_url( get_theme_file_uri( 'assets/fonts/' . $font ) )
			);
		}
	},
	1
);

add_action(
	'init',
	static function () {
		register_block_style( 'core/button', array( 'name' => 'outline-light', 'label' => __( 'Outline on photo', 'nhh-theme' ) ) );
		register_block_style( 'core/paragraph', array( 'name' => 'eyebrow', 'label' => __( 'Eyebrow label', 'nhh-theme' ) ) );
		register_block_style( 'core/paragraph', array( 'name' => 'arrow-link', 'label' => __( 'Link with arrow', 'nhh-theme' ) ) );
		register_block_style( 'core/list', array( 'name' => 'checklist', 'label' => __( 'Checkmark list', 'nhh-theme' ) ) );
		register_block_style( 'core/group', array( 'name' => 'icon-card', 'label' => __( 'Icon card (add an icon class such as nhh-icon--home)', 'nhh-theme' ) ) );

		register_block_pattern_category( 'nhh-sections', array( 'label' => __( 'NHH sections', 'nhh-theme' ) ) );
		register_block_pattern_category( 'nhh-pages', array( 'label' => __( 'NHH full pages', 'nhh-theme' ) ) );
	}
);

// Until a logo is uploaded in Site Editor › Logo, show the brand logo bundled with the theme.
add_filter(
	'render_block_core/site-logo',
	static function ( string $html, array $block ): string {
		if ( '' !== trim( $html ) ) {
			return $html;
		}
		$class = isset( $block['attrs']['className'] ) ? ' ' . $block['attrs']['className'] : '';
		return sprintf(
			'<div class="wp-block-site-logo%1$s"><a href="%2$s" class="custom-logo-link" rel="home"><img src="%3$s" srcset="%5$s 180w, %3$s 320w" sizes="%6$s" alt="%4$s" width="480" height="361" class="custom-logo"></a></div>',
			esc_attr( $class ),
			esc_url( home_url( '/' ) ),
			esc_url( get_theme_file_uri( 'assets/images/logo-oval-320.webp' ) ),
			esc_attr( get_bloginfo( 'name' ) ),
			esc_url( get_theme_file_uri( 'assets/images/logo-oval-180.webp' ) ),
			false !== strpos( $class, 'footer' ) ? '128px' : '86px'
		);
	},
	10,
	2
);

// Home header video: show its still frame until the video plays.
add_filter(
	'render_block_core/cover',
	static function ( string $html, array $block ): string {
		if ( empty( $block['attrs']['className'] ) || false === strpos( $block['attrs']['className'], 'nhh-hero-home' ) || false === strpos( $html, '<video' ) ) {
			return $html;
		}
		$poster  = esc_url( get_theme_file_uri( 'assets/images/home/hero-video-poster.webp' ) );
		$mposter = esc_url( get_theme_file_uri( 'assets/images/home/hero-video-poster-mobile.webp' ) );
		$mobile  = esc_url( get_theme_file_uri( 'assets/video/hero-home-2026-12c-mobile.mp4' ) );
		// The video's address moves to data-nhh-src, so nothing downloads until the script below picks a copy.
		$html = preg_replace_callback(
			'/<video\b[^>]*>/i',
			static function ( $m ) use ( $poster, $mobile ) {
				$tag = preg_replace( '/\ssrc="([^"]*)"/', ' data-nhh-src="$1"', $m[0] );
				$tag = preg_replace( '/\sautoplay(="[^"]*")?/', '', $tag );
				return str_replace( '<video ', '<video poster="' . $poster . '" preload="none" aria-hidden="true" data-nhh-mobile="' . $mobile . '" ', $tag );
			},
			$html,
			1
		);
		// Desktop: the full video starts right away. Phones: show a still sized for a phone, then start the lighter
		// video (about a sixth of the size) once the page has loaded or the visitor touches or scrolls, so the first
		// screen appears quickly. No video for visitors who ask for less motion or less data.
		$script = '<script>(function(){var v=document.querySelector(".nhh-hero-home video[data-nhh-src]");if(!v)return;'
			. 'var phone=window.matchMedia("(max-width: 781px)").matches,c=navigator.connection||{};'
			. 'if(window.matchMedia("(prefers-reduced-motion: reduce)").matches)return;'
			. 'function go(){if(v.src)return;v.src=v.getAttribute(phone?"data-nhh-mobile":"data-nhh-src");v.autoplay=true;var p=v.play();if(p&&p.catch)p.catch(function(){});}'
			. 'if(!phone){go();return;}'
			. 'v.poster=' . wp_json_encode( $mposter ) . ';'
			. 'if(c.saveData||/2g/.test(c.effectiveType||""))return;'
			. '["scroll","touchstart","pointerdown","keydown"].forEach(function(e){addEventListener(e,go,{once:true,passive:true});});'
			. 'function later(){setTimeout(go,2500);}if(document.readyState==="complete")later();else addEventListener("load",later);'
			. '})();</script>';
		return $html . $script;
	},
	10,
	2
);

// Service Areas map: load Leaflet and the map script only on pages that contain a .nhh-map block.
add_filter(
	'render_block',
	static function ( string $html ): string {
		static $done = false;
		if ( ! $done && false !== strpos( $html, 'class="nhh-map' ) ) {
			$done = true;
			wp_enqueue_style( 'nhh-leaflet', get_theme_file_uri( 'assets/vendor/leaflet/leaflet.css' ), array(), '1.9.4' );
			wp_enqueue_script( 'nhh-leaflet', get_theme_file_uri( 'assets/vendor/leaflet/leaflet.js' ), array(), '1.9.4', array( 'in_footer' => true ) );
			wp_enqueue_script( 'nhh-service-map', get_theme_file_uri( 'assets/js/service-map.js' ), array( 'nhh-leaflet' ), NHH_THEME_VERSION, array( 'in_footer' => true ) );
		}
		return $html;
	}
);

// Design & Discovery page: the path chooser and the step-by-step journeys inside it.
add_filter(
	'render_block',
	static function ( string $html ): string {
		static $done = false;
		if ( ! $done && false !== strpos( $html, 'class="nhh-paths"' ) ) {
			$done = true;
			wp_enqueue_script( 'nhh-journey', get_theme_file_uri( 'assets/js/journey.js' ), array(), NHH_THEME_VERSION, array( 'in_footer' => true ) );
			wp_enqueue_script( 'nhh-paths', get_theme_file_uri( 'assets/js/paths.js' ), array(), NHH_THEME_VERSION, array( 'in_footer' => true ) );
		}
		return $html;
	}
);

// Process page: the interactive 7-step journey.
add_filter(
	'render_block',
	static function ( string $html ): string {
		static $done = false;
		if ( ! $done && false !== strpos( $html, 'class="nhh-journey"' ) ) {
			$done = true;
			wp_enqueue_script( 'nhh-journey', get_theme_file_uri( 'assets/js/journey.js' ), array(), NHH_THEME_VERSION, array( 'in_footer' => true ) );
		}
		return $html;
	}
);


/**
 * Theme photos: add width, height and smaller copies (srcset) to every <img> that points at
 * assets/images, using assets/images/manifest.json (made by tools/images/variants.py).
 * Width and height stop the page jumping while photos load; srcset lets phones download
 * an 800- or 1400-pixel copy instead of the full-size file.
 */
function nhh_image_manifest(): array {
	static $m = null;
	if ( null === $m ) {
		$file = get_theme_file_path( 'assets/images/manifest.json' );
		$m    = is_readable( $file ) ? (array) json_decode( (string) file_get_contents( $file ), true ) : array();
	}
	return $m;
}

function nhh_responsive_theme_images( string $html ): string {
	if ( false === strpos( $html, '/assets/images/' ) || false === strpos( $html, '<img' ) ) {
		return $html;
	}
	$base = get_theme_file_uri( 'assets/images/' );
	return preg_replace_callback(
		'/<img\b[^>]*>/i',
		static function ( $m ) use ( $base ) {
			$tag = $m[0];
			if ( ! preg_match( '/\ssrc="([^"]+)"/', $tag, $src ) || 0 !== strpos( $src[1], $base ) ) {
				return $tag;
			}
			$rel  = substr( strtok( $src[1], '?' ), strlen( $base ) );
			$info = nhh_image_manifest()[ $rel ] ?? null;
			if ( ! $info ) {
				return $tag;
			}
			list( $w, $h, $widths ) = $info;
			$add = '';
			if ( ! preg_match( '/\swidth=/', $tag ) && ! preg_match( '/\sheight=/', $tag ) ) {
				$add .= sprintf( ' width="%d" height="%d"', $w, $h );
			}
			if ( $widths && false === strpos( $tag, 'srcset=' ) ) {
				$dir   = dirname( $src[1] ) . '/';
				$name  = pathinfo( $rel, PATHINFO_FILENAME );
				$set   = array_map( static fn( $x ) => $dir . $name . '-' . $x . 'w.webp ' . $x . 'w', $widths );
				$set[] = strtok( $src[1], '?' ) . ' ' . $w . 'w';
				$sizes = false !== strpos( $tag, 'wp-block-cover__image-background' ) ? '100vw' : '(max-width: 600px) 100vw, (max-width: 1100px) 50vw, 40vw';
				$add  .= ' srcset="' . esc_attr( implode( ', ', $set ) ) . '" sizes="' . esc_attr( $sizes ) . '"';
			}
			return '' === $add ? $tag : preg_replace( '/^<img\b/i', '<img' . $add, $tag );
		},
		$html
	);
}
add_filter( 'render_block', 'nhh_responsive_theme_images', 20 );

// Home page: start loading the header video's still frame right away (it is the largest thing on the first screen).
add_action(
	'wp_head',
	static function () {
		if ( is_front_page() ) {
			printf( '<link rel="preload" as="image" href="%s" media="(min-width: 782px)" fetchpriority="high">' . "\n", esc_url( get_theme_file_uri( 'assets/images/home/hero-video-poster.webp' ) ) );
			printf( '<link rel="preload" as="image" href="%s" media="(max-width: 781px)" fetchpriority="high">' . "\n", esc_url( get_theme_file_uri( 'assets/images/home/hero-video-poster-mobile.webp' ) ) );
		}
	},
	1
);
