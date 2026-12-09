<!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<script>document.documentElement.classList.add('gsap-pending');</script>
<?php wp_head(); ?>
</head>
<body <?php body_class( abb_is_funnel() ? 'font-sans antialiased min-h-screen flex flex-col' : 'font-sans antialiased text-[17px] leading-relaxed' ); ?><?php echo abb_body_attrs(); ?>>
<?php wp_body_open(); ?>
<a href="#main" class="sr-only focus:not-sr-only focus:fixed focus:left-4 focus:top-4 focus:z-[100] focus:rounded-full focus:bg-ink focus:px-5 focus:py-3 focus:text-white">Skip to content</a>
<?php get_template_part( 'parts/' . ( abb_is_funnel() ? 'funnel-header' : 'chrome-header' ) ); ?>
