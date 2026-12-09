<?php
/** Plain pages without a designed template (legal pages, short notices). Content comes from the editor. */
get_header();
while ( have_posts() ) : the_post(); ?>
<main id="main">
<section class="bg-black text-white">
  <div class="mx-auto max-w-4xl px-4 md:px-6 py-14 md:py-20">
    <nav class="text-sm text-white/60" aria-label="Breadcrumb"><a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="hover:text-white">Home</a> <span class="mx-2">/</span> <?php the_title(); ?></nav>
    <h1 class="mt-6 font-display font-semibold text-4xl sm:text-5xl leading-[1.05]"><?php the_title(); ?></h1>
  </div>
</section>
<div class="mx-auto max-w-3xl px-4 py-12 md:py-16 prose-abb space-y-5 text-[18px] leading-relaxed text-ink/85"><?php the_content(); ?></div>
</main>
<?php endwhile;
get_footer();
