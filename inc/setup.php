<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }

add_action( 'after_setup_theme', function () {
	add_theme_support( 'title-tag' );
	add_theme_support( 'weavit-engine' ); // tells Weavit Engine this theme is built for it (clears the admin notice)
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'html5', [ 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ] );
	add_image_size( 'abb-card', 800, 450, true );
	register_nav_menus( [ 'footer-legal' => 'Footer legal links (optional)' ] );
} );

/** Templates call abb_page('slug') before get_header(). It picks the page JS, SEO data and the funnel layout. */
function abb_page( $key ) { $GLOBALS['abb_page'] = $key; }
function abb_current_page() { return $GLOBALS['abb_page'] ?? ''; }
function abb_is_funnel() { return abb_current_page() === 'clarity-check'; }

function abb_body_attrs() {
	return is_singular( 'post' ) ? ' data-newsletter-popup' : '';
}

/** The old diagnostic quiz URL redirects to the Clarity Check. */
add_action( 'template_redirect', function () {
	if ( is_page( 'diagnostic-quiz' ) && get_page_by_path( 'clarity-check' ) ) {
		wp_safe_redirect( home_url( '/clarity-check/' ), 301 );
		exit;
	}
} );

/** Tidy the head a little; nothing the design needs. */
remove_action( 'wp_head', 'wp_generator' );
remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
remove_action( 'wp_print_styles', 'print_emoji_styles' );
