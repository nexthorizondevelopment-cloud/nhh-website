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
			'<div class="wp-block-site-logo%1$s"><a href="%2$s" class="custom-logo-link" rel="home"><img src="%3$s" alt="%4$s" width="480" height="361" class="custom-logo"></a></div>',
			esc_attr( $class ),
			esc_url( home_url( '/' ) ),
			esc_url( get_theme_file_uri( 'assets/images/logo-oval.png' ) ),
			esc_attr( get_bloginfo( 'name' ) )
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
		$poster = esc_url( get_theme_file_uri( 'assets/images/home/hero-video-poster.webp' ) );
		$mobile = esc_url( get_theme_file_uri( 'assets/video/hero-home-2026-12b-mobile.mp4' ) );
		$html   = str_replace( '<video ', '<video poster="' . $poster . '" aria-hidden="true" data-nhh-mobile="' . $mobile . '" ', $html );
		// Phones get a lighter copy of the video (about a third of the size).
		$script = '<script>(function(){var v=document.querySelector(".nhh-hero-home video[data-nhh-mobile]");if(v&&window.matchMedia("(max-width: 781px)").matches){v.src=v.getAttribute("data-nhh-mobile");}})();</script>';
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
