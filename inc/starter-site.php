<?php
/**
 * Weavit Starter Site: lets Weavit Engine > Starter Sites install this theme's content in one click.
 * Steps are listed here and run one at a time through the `weavit_starter_site_run_step` filter.
 * Every step is safe to run twice (it skips what already exists), and never overwrites an existing page's content.
 * Pages are hardcoded in the theme templates, so a page here is just an empty shell that the template fills.
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }

add_filter( 'weavit_starter_sites', function ( $sites ) {
	$sites[] = [
		'id'          => 'abb',
		'title'       => 'About Business Bookkeeping',
		'description' => 'The rebrand: homepage with the GSAP scroll story, services, Clarity Check, accountants, client stories, contact, content hub, blog and guides.',
		'preview_url' => home_url( '/' ),
		'theme'       => [ 'slug' => 'abb-rebrand', 'repo' => 'BSICTVince/abb-rebrand' ],
		'steps'       => [
			[ 'key' => 'pages',      'label' => 'Create the pages (and their parents)' ],
			[ 'key' => 'front_page', 'label' => 'Set the homepage and permalinks' ],
			[ 'key' => 'categories', 'label' => 'Create the Guide category' ],
			[ 'key' => 'redirects',  'label' => 'Note the old URLs that need redirects' ],
		],
	];
	return $sites;
} );

/** slug => [ title, parent slug ] */
function abb_starter_pages() {
	return [
		'what-we-do-differently'      => [ 'What we do differently', '' ],
		'clarity-check'               => [ 'Clarity Check', '' ],
		'services'                    => [ 'Services', '' ],
		'registered-bas-agents'       => [ 'Registered BAS Agents', 'services' ],
		'payroll-services'            => [ 'Payroll Services', 'services' ],
		'remote-bookkeeping-services' => [ 'Remote Bookkeeping', 'services' ],
		'rescue-bookkeeping-services' => [ 'Rescue & Catch-Up Bookkeeping', 'services' ],
		'start-up-business-training'  => [ 'Start Up Business & Training', 'services' ],
		'our-practice'                => [ 'Our Practice', '' ],
		'accountants'                 => [ 'For Accountants', '' ],
		'software'                    => [ 'Software', '' ],
		'client-stories'              => [ 'Client Stories', '' ],
		'lauren-parry'                => [ 'Lauren Parry', 'client-stories' ],
		'contact-us'                  => [ 'Contact Us', '' ],
		'resources'                   => [ 'Content Hub', '' ],
		'blog'                        => [ 'Blog', '' ],
		'guide'                       => [ 'Guides', '' ],
		'knowledgebase'               => [ 'Knowledgebase', '' ],
	];
}

function abb_find_page( $slug ) {
	$q = get_posts( [ 'post_type' => 'page', 'name' => $slug, 'post_status' => 'any', 'numberposts' => 1 ] );
	return $q ? $q[0] : null;
}

add_filter( 'weavit_starter_site_run_step', function ( $result, $site, $step ) {
	if ( 'abb' !== $site ) { return $result; }

	switch ( $step ) {
		case 'pages':
			$made = 0; $kept = 0;
			foreach ( abb_starter_pages() as $slug => $info ) {
				if ( abb_find_page( $slug ) ) { $kept++; continue; }
				$parent = $info[1] ? abb_find_page( $info[1] ) : null;
				$id = wp_insert_post( [ 'post_type' => 'page', 'post_status' => 'publish', 'post_title' => $info[0], 'post_name' => $slug, 'post_parent' => $parent ? $parent->ID : 0 ], true );
				if ( is_wp_error( $id ) ) { return $id; }
				$made++;
			}
			return [ 'message' => "$made pages created, $kept already existed (left untouched)." ];

		case 'front_page':
			$home = get_option( 'page_on_front' ) ? get_post( get_option( 'page_on_front' ) ) : abb_find_page( 'home' );
			if ( ! $home ) { $home = get_post( wp_insert_post( [ 'post_type' => 'page', 'post_status' => 'publish', 'post_title' => 'Home', 'post_name' => 'home' ] ) ); }
			update_option( 'show_on_front', 'page' );
			update_option( 'page_on_front', $home->ID );
			if ( '/%postname%/' !== get_option( 'permalink_structure' ) ) { update_option( 'permalink_structure', '/%postname%/' ); flush_rewrite_rules(); }
			return [ 'message' => 'Homepage set to "' . $home->post_title . '". Permalinks use the post name.' ];

		case 'categories':
			if ( ! term_exists( 'guide', 'category' ) ) { wp_insert_term( 'Bookkeeping and BAS Guides', 'category', [ 'slug' => 'guide' ] ); return [ 'message' => 'Guide category created. Put guides in it and they appear on /guide/.' ]; }
			return [ 'message' => 'Guide category already exists.' ];

		case 'redirects':
			return [ 'message' => 'Add a 301 from /diagnostic-quiz/ to /clarity-check/ (the theme does this itself once the page exists). Review other changed URLs in Weavit > Redirects.' ];
	}
	return $result;
}, 10, 3 );
