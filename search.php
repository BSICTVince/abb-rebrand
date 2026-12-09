<?php
/** Fallback: lists whatever WordPress asks for (archives, search, anything without a specific template). */
get_header();
get_template_part( 'parts/archive-loop' );
get_footer();
