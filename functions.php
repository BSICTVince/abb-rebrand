<?php
/**
 * About Business Bookkeeping theme bootstrap.
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }

define( 'ABB_VERSION', '1.0.0' );

/** Who gets website enquiries. Override in wp-config.php: define( 'ABB_NOTIFY_EMAIL', '...' ); */
if ( ! defined( 'ABB_NOTIFY_EMAIL' ) ) { define( 'ABB_NOTIFY_EMAIL', 'hello@aboutbusinessbooks.com.au' ); }

/** Keep Lauren's story out of Google until she approves it. Set to false in wp-config.php once approved. */
if ( ! defined( 'ABB_NOINDEX_CASE_STUDY' ) ) { define( 'ABB_NOINDEX_CASE_STUDY', true ); }

foreach ( [ 'setup', 'enqueue', 'seo', 'permalinks', 'content', 'forms', 'starter-site' ] as $abb_inc ) {
	require_once get_template_directory() . '/inc/' . $abb_inc . '.php';
}
unset( $abb_inc );
