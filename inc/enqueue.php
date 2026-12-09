<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }

add_action( 'wp_enqueue_scripts', function () {
	$dir = get_template_directory();
	$uri = get_template_directory_uri();
	$ver = function ( $rel ) use ( $dir ) { $f = $dir . '/' . $rel; return file_exists( $f ) ? filemtime( $f ) : ABB_VERSION; };
	$defer = [ 'strategy' => 'defer', 'in_footer' => true ];

	wp_enqueue_style( 'abb-fonts', 'https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,400;9..144,600;9..144,700&family=Inter+Tight:wght@400;500;600&family=JetBrains+Mono:wght@500&family=Montserrat:wght@500;600&display=swap', [], null );
	wp_enqueue_style( 'abb-tailwind', $uri . '/assets/css/tailwind.css', [], $ver( 'assets/css/tailwind.css' ) );
	wp_enqueue_style( 'abb-theme', get_stylesheet_uri(), [ 'abb-tailwind' ], ABB_VERSION );

	// GSAP, loaded the way gsap.com/resources/Wordpress describes: enqueued in the footer, plugins and our own
	// scripts list the GSAP handles as dependencies. Bundled locally (no CDN). Handles: gsap-js, gsap-st (ScrollTrigger).
	wp_enqueue_script( 'gsap-js', $uri . '/assets/js/vendor/gsap.min.js', [], '3.12.7', $defer );
	wp_enqueue_script( 'gsap-st', $uri . '/assets/js/vendor/ScrollTrigger.min.js', [ 'gsap-js' ], '3.12.7', $defer );

	wp_enqueue_script( 'abb-theme', $uri . '/assets/js/theme.js', [ 'gsap-st' ], $ver( 'assets/js/theme.js' ), $defer );
	wp_localize_script( 'abb-theme', 'ABB', [
		'ajax' => admin_url( 'admin-ajax.php' ),
		'home' => home_url( '/' ),
	] );
	// theme.js defines window.ABB helpers; localize only seeds the data, so make sure the helpers can read it.
	wp_enqueue_script( 'abb-reviews', $uri . '/assets/js/reviews.js', [ 'abb-theme' ], $ver( 'assets/js/reviews.js' ), $defer );
	wp_enqueue_script( 'abb-clarity', $uri . '/assets/js/clarity.js', [ 'abb-theme' ], $ver( 'assets/js/clarity.js' ), $defer );
	wp_enqueue_script( 'abb-newsletter', $uri . '/assets/js/newsletter.js', [ 'abb-theme' ], $ver( 'assets/js/newsletter.js' ), $defer );

	$page = abb_current_page();
	if ( $page && file_exists( "$dir/assets/js/pages/$page.js" ) ) {
		wp_enqueue_script( 'abb-page', $uri . "/assets/js/pages/$page.js", [ 'abb-theme' ], $ver( "assets/js/pages/$page.js" ), $defer );
	}
}, 20 );


/**
 * Designed pages and articles no longer use Elementor. Its front-end scripts and styles would only add weight
 * (and console errors, because there is no Elementor config on these pages), so they are dropped there.
 * Pages still built in Elementor (the fallback page.php) keep them.
 */
add_action( 'wp_enqueue_scripts', function () {
	$designed = abb_current_page() || is_singular( 'post' ) || is_home() || is_archive() || is_404() || is_search();
	if ( ! $designed ) {
		return;
	}
	foreach ( [ 'elementor-frontend', 'elementor-pro-frontend', 'elementor-pro-webpack-runtime', 'elementor-webpack-runtime', 'elementor-frontend-modules', 'pro-elements-handlers', 'pro-preloaded-elements-handlers', 'swiper', 'e-sticky' ] as $h ) {
		wp_dequeue_script( $h );
	}
	foreach ( [ 'elementor-frontend', 'elementor-pro', 'elementor-icons', 'elementor-common', 'swiper', 'e-swiper', 'elementor-global', 'elementor-post-' . get_queried_object_id() ] as $h ) {
		wp_dequeue_style( $h );
	}
}, 100 );
