<?php
/**
 * Forms: contact enquiry, Clarity Check report request, newsletter.
 * Each one is saved in WordPress (Enquiries in the admin menu), emailed to the team, and confirmed to the sender.
 * Spam control: honeypot field, a per-IP limit, and server-side validation. Add Cloudflare Turnstile later if spam appears.
 * Never ask people for TFNs, bank details or passwords here; the form copy already says so.
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }

add_action( 'init', function () {
	register_post_type( 'abb_enquiry', [
		'labels' => [ 'name' => 'Enquiries', 'singular_name' => 'Enquiry', 'menu_name' => 'Enquiries' ],
		'public' => false, 'show_ui' => true, 'show_in_menu' => true, 'menu_icon' => 'dashicons-email-alt', 'menu_position' => 25,
		'supports' => [ 'title', 'editor' ], 'capability_type' => 'post', 'map_meta_cap' => true,
		'capabilities' => [ 'create_posts' => 'do_not_allow' ],
	] );
} );

foreach ( [ 'abb_enquiry', 'abb_lead', 'abb_newsletter' ] as $abb_action ) {
	add_action( "wp_ajax_$abb_action", "{$abb_action}_handler" );
	add_action( "wp_ajax_nopriv_$abb_action", "{$abb_action}_handler" );
}

function abb_reply( $ok, $message ) { wp_send_json( [ 'ok' => (bool) $ok, 'message' => $message ] ); }

function abb_guard() {
	if ( ! empty( $_POST['website'] ) ) { abb_reply( true, 'Thanks.' ); } // honeypot: pretend it worked
	$ip  = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : 'x';
	$key = 'abb_rl_' . md5( $ip );
	$n   = (int) get_transient( $key );
	if ( $n >= 8 ) { abb_reply( false, 'Too many attempts from your connection. Please call us on 1300 710 863.' ); }
	set_transient( $key, $n + 1, HOUR_IN_SECONDS );
}
function abb_field( $k ) { return isset( $_POST[ $k ] ) ? sanitize_text_field( wp_unslash( $_POST[ $k ] ) ) : ''; }
function abb_area( $k ) { return isset( $_POST[ $k ] ) ? sanitize_textarea_field( wp_unslash( $_POST[ $k ] ) ) : ''; }
function abb_list( $k ) {
	$v = isset( $_POST[ $k ] ) ? (array) wp_unslash( $_POST[ $k ] ) : [];
	return array_values( array_filter( array_map( 'sanitize_text_field', $v ) ) );
}
function abb_save( $title, $body, $type ) {
	$id = wp_insert_post( [ 'post_type' => 'abb_enquiry', 'post_status' => 'publish', 'post_title' => $title, 'post_content' => $body ] );
	if ( $id && ! is_wp_error( $id ) ) { update_post_meta( $id, 'abb_kind', $type ); }
	return $id;
}
function abb_mail_team( $subject, $body, $reply_to = '' ) {
	$headers = [ 'Content-Type: text/plain; charset=UTF-8' ];
	if ( $reply_to ) { $headers[] = 'Reply-To: ' . $reply_to; }
	return wp_mail( ABB_NOTIFY_EMAIL, $subject, $body, $headers );
}
function abb_mail_sender( $to, $subject, $body ) {
	return wp_mail( $to, $subject, $body, [ 'Content-Type: text/plain; charset=UTF-8', 'Reply-To: ' . ABB_NOTIFY_EMAIL ] );
}
/** Strip anything that could inject a header into a subject line. */
function abb_one_line( $s ) { return trim( preg_replace( '/[\r\n]+/', ' ', $s ) ); }

function abb_enquiry_handler() {
	abb_guard();
	$first = abb_field( 'first' ); $biz = abb_field( 'business' ); $email = sanitize_email( abb_field( 'email' ) );
	$phone = abb_field( 'phone' ); $help = abb_list( 'help' ); $software = abb_field( 'software' ); $reach = abb_field( 'reach' );
	$msg = abb_area( 'message' );
	if ( ! $first || ! is_email( $email ) || ! $phone || ! $help || ! abb_field( 'consent' ) ) {
		abb_reply( false, 'Please add your first name, a valid email, phone, what you need help with, and tick the consent box.' );
	}
	$subject = abb_one_line( 'New website enquiry - ' . $first . ( $biz ? ' - ' . $biz : '' ) );
	$body = "Name: $first\nBusiness: $biz\nEmail: $email\nPhone: $phone\nNeeds help with: " . implode( ', ', $help ) . "\nSoftware: $software\nBest way to reach: $reach\n\nMessage:\n$msg\n\nSent from: " . home_url( '/contact-us/' );
	abb_save( $subject, $body, 'enquiry' );
	abb_mail_team( $subject, $body, $email );
	abb_mail_sender( $email, 'We got your enquiry',
		"Hi $first,\n\nThanks for getting in touch. We have your enquiry and a Registered BAS Agent will come back to you, usually within one working day.\n\nIf it is urgent, call us on 1300 710 863.\n\nAbout Business Bookkeeping\nhttps://aboutbusinessbooks.com.au/\n\nThis is an automatic confirmation. Please do not send tax file numbers or bank details by email." );
	abb_reply( true, 'Thanks ' . $first . '. Your enquiry is in, and we have sent you a confirmation email.' );
}

function abb_lead_handler() {
	abb_guard();
	$first = abb_field( 'first' ); $email = sanitize_email( abb_field( 'email' ) ); $biz = abb_field( 'business' );
	if ( ! $first || ! is_email( $email ) || ! abb_field( 'consent' ) ) { abb_reply( false, 'Please add your first name, a valid email, and tick the box.' ); }
	$score = (int) abb_field( 'score' ); $plan = abb_field( 'plan' ); $profile = abb_field( 'profile' ); $mode = abb_field( 'mode' ) === 'adviser' ? 'Accountant / adviser checking for a client' : 'Business owner';
	$answers = json_decode( wp_unslash( $_POST['answers'] ?? '{}' ), true );
	$lines = [];
	if ( is_array( $answers ) ) { foreach ( $answers as $k => $v ) { $lines[] = sanitize_key( $k ) . ': ' . sanitize_text_field( is_array( $v ) ? implode( ', ', $v ) : (string) $v ); } }
	$subject = abb_one_line( 'Clarity Check report request: ' . $first . ( $biz ? ', ' . $biz : '' ) );
	$body = "Name: $first\nEmail: $email\nBusiness / practice: $biz\nWho: $mode\nClarity score: $score / 100\nProfile: $profile\nSuggested next step: $plan\n\nAnswers:\n" . implode( "\n", $lines );
	abb_save( $subject, $body, 'clarity-check' );
	abb_mail_team( $subject, $body, $email );
	abb_mail_sender( $email, 'Your Clarity Check result',
		"Hi $first,\n\nThanks for taking the Clarity Check.\n\nYour clarity score: $score out of 100\nYour profile: $profile\nA sensible next step: $plan\n\nThis is general guidance about bookkeeping, based only on your answers. It is not tax or financial advice: for tax questions, speak to your tax agent.\n\nWant to talk it through? Book a free chat: https://calendly.com/jacquicubis/chat-with-jacqui\nOr call 1300 710 863.\n\nAbout Business Bookkeeping\nhttps://aboutbusinessbooks.com.au/" );
	abb_reply( true, 'Done. We have emailed your result to ' . $email . '.' );
}

function abb_newsletter_handler() {
	abb_guard();
	$email = sanitize_email( abb_field( 'email' ) );
	if ( ! is_email( $email ) ) { abb_reply( false, 'Please enter a valid email.' ); }

	// Mailchimp for WordPress (already installed): use the default form's audience, or filter abb_mailchimp_list_id.
	if ( function_exists( 'mc4wp_get_api_v3' ) ) {
		$list = apply_filters( 'abb_mailchimp_list_id', '' );
		if ( ! $list && function_exists( 'mc4wp_get_form' ) ) {
			$form = mc4wp_get_form(); $lists = $form ? $form->get_lists() : [];
			$list = $lists ? reset( $lists ) : '';
		}
		if ( $list ) {
			try {
				mc4wp_get_api_v3()->add_list_member( $list, [ 'email_address' => $email, 'status' => 'subscribed' ] );
				abb_reply( true, 'Thanks, you are subscribed.' );
			} catch ( Exception $e ) {
				if ( false !== stripos( $e->getMessage(), 'exists' ) ) { abb_reply( true, 'You are already subscribed. Thank you.' ); }
				error_log( 'ABB newsletter: ' . $e->getMessage() );
			}
		}
	}
	// No Mailchimp audience reachable: keep the address and tell the team, so nobody is lost.
	abb_save( 'Newsletter signup: ' . $email, "Email: $email", 'newsletter' );
	abb_mail_team( 'Newsletter signup, add to Mailchimp: ' . $email, "Please add $email to the newsletter audience." );
	abb_reply( true, 'Thanks, you are on the list.' );
}

/** Show the kind in the Enquiries list. */
add_filter( 'manage_abb_enquiry_posts_columns', function ( $c ) { $c['abb_kind'] = 'Type'; return $c; } );
add_action( 'manage_abb_enquiry_posts_custom_column', function ( $col, $id ) { if ( 'abb_kind' === $col ) { echo esc_html( get_post_meta( $id, 'abb_kind', true ) ); } }, 10, 2 );
