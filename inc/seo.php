<?php
/**
 * SEO for the templated pages. The preview's titles, descriptions and schema were written on purpose,
 * so for these pages they win over Rank Math's defaults (Rank Math still handles everything else:
 * posts, guides, sitemap, redirects, breadcrumbs). Remove the page from inc/seo-data.php to hand it back to Rank Math.
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }

function abb_seo() {
	static $data = null;
	if ( null === $data ) { $data = require __DIR__ . '/seo-data.php'; }
	$key = abb_current_page();
	return ( $key && isset( $data[ $key ] ) ) ? $data[ $key ] : null;
}

add_filter( 'pre_get_document_title', function ( $t ) { $s = abb_seo(); return $s && $s['title'] ? $s['title'] : $t; }, 99 );
add_filter( 'rank_math/frontend/title', function ( $t ) { $s = abb_seo(); return $s && $s['title'] ? $s['title'] : $t; }, 99 );
add_filter( 'rank_math/frontend/description', function ( $d ) { $s = abb_seo(); return $s && $s['description'] ? $s['description'] : $d; }, 99 );

// Rank Math would add its own Organization / WebPage graph on top of ours. Use ours on templated pages.
add_filter( 'rank_math/json_ld', function ( $data ) { $s = abb_seo(); return ( $s && ! empty( $s['schema'] ) ) ? [] : $data; }, 99 );

add_action( 'wp_head', function () {
	$s = abb_seo();
	if ( ! $s ) { return; }
	if ( ! defined( 'RANK_MATH_VERSION' ) ) {
		if ( $s['description'] ) { echo '<meta name="description" content="' . esc_attr( $s['description'] ) . "\">\n"; }
		echo '<meta property="og:type" content="website">' . "\n";
		echo '<meta property="og:title" content="' . esc_attr( $s['title'] ) . "\">\n";
		if ( $s['description'] ) { echo '<meta property="og:description" content="' . esc_attr( $s['description'] ) . "\">\n"; }
		if ( $s['og_image'] ) { echo '<meta property="og:image" content="' . esc_url( $s['og_image'] ) . "\">\n"; }
		echo '<meta property="og:locale" content="en_AU">' . "\n";
	}
	foreach ( $s['schema'] as $json ) {
		echo '<script type="application/ld+json">' . wp_json_encode( json_decode( $json ), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . "</script>\n";
	}
}, 5 );

/** Lauren's story stays noindex until she approves it. */
add_filter( 'wp_robots', function ( $robots ) {
	if ( ABB_NOINDEX_CASE_STUDY && abb_current_page() === 'lauren-parry' ) { $robots['noindex'] = true; $robots['nofollow'] = true; unset( $robots['max-image-preview'] ); }
	return $robots;
} );
add_filter( 'rank_math/frontend/robots', function ( $robots ) {
	if ( ABB_NOINDEX_CASE_STUDY && abb_current_page() === 'lauren-parry' ) { $robots['index'] = 'noindex'; $robots['follow'] = 'nofollow'; }
	return $robots;
} );

/**
 * Keep the XML sitemap to real, final, indexable URLs.
 *  - category entries that duplicate a page (/guide/, /knowledgebase/) or only redirect (Uncategorized)
 *  - the old Diagnostic Quiz page, which redirects to the Clarity Check
 *  - Lauren's story while it is noindex (ABB_NOINDEX_CASE_STUDY)
 */
add_filter( 'rank_math/sitemap/entry', function ( $url, $type, $object ) {
	if ( 'term' === $type && $object instanceof WP_Term && in_array( $object->slug, [ 'uncategorized', 'guide', 'knowledge-base' ], true ) ) {
		return false;
	}
	if ( 'post' === $type && is_object( $object ) && ! empty( $object->ID ) ) {
		// Rank Math passes a plain database row here, not a WP_Post, so look the slug up by ID.
		$slug = get_post_field( 'post_name', (int) $object->ID );
		if ( 'diagnostic-quiz' === $slug ) { return false; }
		if ( ABB_NOINDEX_CASE_STUDY && 'lauren-parry' === $slug ) { return false; }
	}
	return $url;
}, 10, 3 );
