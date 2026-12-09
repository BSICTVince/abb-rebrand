<?php
/**
 * Section URLs for posts, one URL per article.
 *
 *   Knowledge Base  /knowledgebase/{topic}/{article}/
 *   Guides          /guide/{article}/
 *   Blog            /blog/{article}/
 *   KB topic list   /knowledgebase/{topic}/
 *
 * The WordPress permalink structure stays /%postname%/, so old URLs keep resolving and are then 301 redirected to
 * the new address. A post with several categories gets exactly one URL:
 *   - section: Knowledge Base if it sits anywhere under the "knowledge-base" category, Guide if it has the "guide"
 *     category, otherwise Blog.
 *   - KB topic: the Rank Math primary category if it is inside Knowledge Base, otherwise the deepest category inside
 *     Knowledge Base (ties go to the lowest category ID). Set a Rank Math primary category to override.
 * Services are real pages under /services/, so they need nothing here.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** Term ID of the Knowledge Base root category (0 if it does not exist). */
function abb_kb_root_id() {
	static $id = null;
	if ( null === $id ) {
		$t  = get_term_by( 'slug', 'knowledge-base', 'category' );
		$id = $t ? (int) $t->term_id : 0;
	}
	return $id;
}

/** True when the category is the Knowledge Base root or any descendant of it. */
function abb_term_in_kb( $term_id ) {
	$root = abb_kb_root_id();
	$term_id = (int) $term_id;
	if ( ! $root || ! $term_id ) {
		return false;
	}
	return $term_id === $root || term_is_ancestor_of( $root, $term_id, 'category' );
}

/** 'kb' | 'guide' | 'blog' for a post. */
function abb_post_section( $post = null ) {
	$post = get_post( $post );
	if ( ! $post ) {
		return 'blog';
	}
	$ids = wp_get_post_categories( $post->ID );
	foreach ( $ids as $id ) {
		if ( abb_term_in_kb( $id ) ) {
			return 'kb';
		}
	}
	$guide = get_term_by( 'slug', 'guide', 'category' );
	if ( $guide && in_array( (int) $guide->term_id, array_map( 'intval', $ids ), true ) ) {
		return 'guide';
	}
	return 'blog';
}

/** The single Knowledge Base topic (category term) that owns a post's URL, or null. */
function abb_post_topic( $post = null ) {
	$post = get_post( $post );
	if ( ! $post ) {
		return null;
	}
	$root = abb_kb_root_id();
	$ids  = array_map( 'intval', wp_get_post_categories( $post->ID ) );
	$in   = array_values( array_filter( $ids, 'abb_term_in_kb' ) );
	$in   = array_values( array_diff( $in, array( $root ) ) ); // the root itself is not a topic
	if ( ! $in ) {
		return null;
	}
	$primary = (int) get_post_meta( $post->ID, 'rank_math_primary_category', true );
	if ( $primary && in_array( $primary, $in, true ) ) {
		return get_term( $primary, 'category' );
	}
	$best = null;
	$best_depth = -1;
	foreach ( $in as $id ) {
		$depth = count( get_ancestors( $id, 'category' ) );
		if ( $depth > $best_depth || ( $depth === $best_depth && $id < $best ) ) {
			$best       = $id;
			$best_depth = $depth;
		}
	}
	return get_term( $best, 'category' );
}

/** Post permalinks. Drafts and other non-pretty links are left alone. */
add_filter( 'post_link', function ( $permalink, $post ) {
	if ( 'post' !== $post->post_type || false !== strpos( $permalink, '?' ) ) {
		return $permalink;
	}
	$slug = $post->post_name;
	if ( '' === $slug ) {
		return $permalink;
	}
	switch ( abb_post_section( $post ) ) {
		case 'kb':
			$topic = abb_post_topic( $post );
			return home_url( user_trailingslashit( '/knowledgebase/' . ( $topic ? $topic->slug . '/' : '' ) . $slug ) );
		case 'guide':
			return home_url( user_trailingslashit( '/guide/' . $slug ) );
		default:
			return home_url( user_trailingslashit( '/blog/' . $slug ) );
	}
}, 20, 2 );

/** Category links: Knowledge Base topics live under /knowledgebase/. */
add_filter( 'term_link', function ( $link, $term, $taxonomy ) {
	if ( 'category' !== $taxonomy ) {
		return $link;
	}
	if ( abb_kb_root_id() === (int) $term->term_id ) {
		return home_url( '/knowledgebase/' );
	}
	if ( abb_term_in_kb( $term->term_id ) ) {
		return home_url( user_trailingslashit( '/knowledgebase/' . $term->slug ) );
	}
	if ( 'guide' === $term->slug ) {
		return home_url( '/guide/' );
	}
	return $link;
}, 20, 3 );

/** Rewrite rules for the new addresses (they resolve to the same post by name, so old URLs keep working too). */
add_action( 'init', function () {
	$skip = '(?!(?:page|feed|embed)/?$)';
	add_rewrite_rule( '^knowledgebase/([^/]+)/page/([0-9]+)/?$', 'index.php?category_name=$matches[1]&paged=$matches[2]&abb_topic=1', 'top' );
	add_rewrite_rule( '^knowledgebase/([^/]+)/([^/]+)/?$', 'index.php?name=$matches[2]&abb_url=kb', 'top' );
	add_rewrite_rule( '^knowledgebase/' . $skip . '([^/]+)/?$', 'index.php?category_name=$matches[1]&abb_topic=1', 'top' );
	add_rewrite_rule( '^guide/' . $skip . '([^/]+)/?$', 'index.php?name=$matches[1]&abb_url=guide', 'top' );
	add_rewrite_rule( '^blog/' . $skip . '([^/]+)/?$', 'index.php?name=$matches[1]&abb_url=blog', 'top' );
} );
add_filter( 'query_vars', function ( $v ) {
	$v[] = 'abb_url';
	$v[] = 'abb_topic';
	return $v;
} );

/** One-off rewrite flush whenever these rules change (bump the number). */
add_action( 'init', function () {
	if ( '3' !== get_option( 'abb_permalinks_version' ) ) {
		flush_rewrite_rules( false );
		update_option( 'abb_permalinks_version', '3', false );
	}
}, 99 );

/**
 * Old topic addresses (/category/quickbooks/, or the bare /quickbooks/ that Rank Math's "strip category base" creates)
 * go straight to /knowledgebase/{topic}/ in one hop.
 */
function abb_redirect_old_topic( $slug ) {
	$term = get_term_by( 'slug', basename( untrailingslashit( (string) $slug ) ), 'category' );
	if ( ! $term || ! abb_term_in_kb( $term->term_id ) ) {
		return;
	}
	$to = get_term_link( $term );
	if ( ! is_wp_error( $to ) ) {
		wp_safe_redirect( $to, 301 );
		exit;
	}
}
// Rank Math handles /category/{x}/ in the 'request' filter (priority 10), so go first.
add_filter( 'request', function ( $vars ) {
	if ( ! is_admin() && ! empty( $vars['rank_math_category_redirect'] ) ) {
		abb_redirect_old_topic( $vars['rank_math_category_redirect'] );
	}
	return $vars;
}, 1 );
add_action( 'parse_request', function ( $wp ) {
	if ( ! is_admin() && ! empty( $wp->request ) && 0 === strpos( $wp->request, 'category/' ) ) {
		abb_redirect_old_topic( $wp->request );
	}
}, 1 );

/** Send every old or wrong address to the one canonical URL (301), and 404 invalid topic pages. */
add_action( 'template_redirect', function () {
	if ( is_admin() || is_preview() || is_feed() || is_embed() || ( function_exists( 'wp_doing_ajax' ) && wp_doing_ajax() ) ) {
		return;
	}
	$path  = trim( (string) wp_parse_url( $_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH ), '/' );
	$query = (string) wp_parse_url( $_SERVER['REQUEST_URI'] ?? '', PHP_URL_QUERY );

	$target = '';
	if ( is_singular( 'post' ) && 'publish' === get_post_status() ) {
		$canon = get_permalink();
		if ( trim( (string) wp_parse_url( $canon, PHP_URL_PATH ), '/' ) !== $path ) {
			$target = $canon;
		}
	} elseif ( is_category() ) {
		$term = get_queried_object();
		if ( $term && abb_term_in_kb( $term->term_id ) && abb_kb_root_id() !== (int) $term->term_id ) {
			$canon = get_term_link( $term );
			if ( ! is_wp_error( $canon ) && trim( (string) wp_parse_url( $canon, PHP_URL_PATH ), '/' ) !== preg_replace( '#/page/[0-9]+$#', '', $path ) ) {
				$target = $canon;
			}
		} elseif ( get_query_var( 'abb_topic' ) ) {
			// /knowledgebase/{x}/ where x is not a Knowledge Base topic
			global $wp_query;
			$wp_query->set_404();
			status_header( 404 );
			nocache_headers();
			return;
		}
	}
	if ( $target ) {
		wp_safe_redirect( $query ? $target . ( false === strpos( $target, '?' ) ? '?' : '&' ) . $query : $target, 301 );
		exit;
	}
}, 0 );
