<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }

/** Guides are ordinary posts in the "guide" category (that is how the live site already stores them). */
function abb_is_guide( $post = null ) { return 'guide' === abb_post_section( $post ); }
/** A knowledge base article: a post in the knowledge-base category (or one of its child categories) that is not also a guide. */
function abb_is_kb( $post = null ) { return 'kb' === abb_post_section( $post ); }
/** blog, guide or kb. Every article uses single.php; this picks the layout and the labels. */
function abb_article_kind( $post = null ) { return abb_is_guide( $post ) ? 'guide' : ( abb_is_kb( $post ) ? 'kb' : 'blog' ); }

/** Categories to offer as topic chips: real ones with a few posts, not housekeeping ones. */
function abb_topics( $limit = 8 ) {
	$cats = get_categories( [ 'hide_empty' => true, 'orderby' => 'count', 'order' => 'DESC', 'exclude' => abb_hidden_term_ids(), 'number' => $limit ] );
	return array_filter( $cats, function ( $c ) { return $c->count >= 3; } );
}
function abb_hidden_term_ids() {
	$ids = [ 1 ];
	foreach ( [ 'guide', 'knowledge-base', 'uncategorized' ] as $slug ) {
		$t = get_category_by_slug( $slug ); if ( $t ) { $ids[] = $t->term_id; }
	}
	return array_unique( $ids );
}
/** Guides and Knowledge Base posts have their own pages, so the blog list leaves them out. */
function abb_blog_excluded_term_ids() {
	$ids = [];
	foreach ( [ 'guide', 'knowledge-base' ] as $slug ) { $t = get_category_by_slug( $slug ); if ( $t ) { $ids[] = $t->term_id; } }
	// category__not_in does not cover child categories, so list every Knowledge Base topic too
	$kb = abb_kb_root_id();
	if ( $kb ) { $ids = array_merge( $ids, array_map( 'intval', (array) get_term_children( $kb, 'category' ) ) ); }
	return array_values( array_unique( $ids ) );
}
function abb_primary_topic( $post_id = null ) {
	$post_id = $post_id ?: get_the_ID();
	if ( 'kb' === abb_post_section( $post_id ) && ( $kb_topic = abb_post_topic( $post_id ) ) ) { return $kb_topic; }
	$cats = array_filter( get_the_category( $post_id ), function ( $c ) { return ! in_array( $c->term_id, abb_hidden_term_ids(), true ); } );
	return $cats ? reset( $cats ) : null;
}
function abb_reading_time( $post_id = null ) {
	$words = str_word_count( wp_strip_all_tags( get_post_field( 'post_content', $post_id ?: get_the_ID() ) ) );
	return max( 1, (int) ceil( $words / 220 ) );
}

/** Give every h2 an id and build the "In this article" list from them. Returns [ html, [ [id, text], ... ] ]. */
function abb_toc( $html ) {
	$items = [];
	$html = preg_replace_callback( '/<h2([^>]*)>(.*?)<\/h2>/is', function ( $m ) use ( &$items ) {
		$text = trim( wp_strip_all_tags( $m[2] ) );
		if ( preg_match( '/\bid=["\']([^"\']+)["\']/', $m[1], $idm ) ) {
			$id = $idm[1];
			$attrs = $m[1];
		} else {
			$id = sanitize_title( $text );
			$attrs = $m[1] . ' id="' . esc_attr( $id ) . '"';
		}
		$items[] = [ $id, $text ];
		return '<h2' . $attrs . '>' . $m[2] . '</h2>';
	}, $html );
	return [ $html, $items ];
}

/** Post card used by the blog, guides, related posts and archives. */
function abb_card( $post_id = null, $args = [] ) {
	$post_id = $post_id ?: get_the_ID();
	$topic = abb_primary_topic( $post_id );
	$guide = has_category( 'guide', $post_id );
	set_query_var( 'abb_card', compact( 'post_id', 'topic', 'guide', 'args' ) );
	get_template_part( 'parts/card-post' );
}

/** Excerpts: plain English, no "[...]". */
add_filter( 'excerpt_more', '__return_empty_string' );
add_filter( 'excerpt_length', function () { return 28; } );


/**
 * Reviews source for reviews.js and the homepage carousel. Prefers the Weavit Engine Google Reviews module
 * (live from Google, no widget plugin). Falls back to the Trustindex shortcode while that is not set up.
 */
function abb_reviews_source() {
	if ( function_exists( 'weavit_google_reviews' ) && defined( 'WEAVIT_GREVIEWS_OPTION' ) && ( $data = weavit_google_reviews() ) ) {
		$list = [];
		foreach ( weavit_google_reviews_list( 5, 1 ) as $r ) {
			$list[] = [ 'name' => $r['author'], 'date' => '', 'when' => $r['when'], 'avatar' => $r['photo'], 'stars' => $r['rating'], 'text' => $r['text'] ];
		}
		$json = [ 'live' => true, 'count' => $data['count'], 'rating' => $data['rating'], 'url' => $data['maps_url'], 'list' => $list ];
		echo '<script type="application/json" id="abb-reviews">' . wp_json_encode( $json ) . '</script>';
		return;
	}
	echo do_shortcode( '[trustindex no-registration=google]' );
}
