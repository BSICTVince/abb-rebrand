<main id="main">
<section class="bg-black text-white">
  <div class="mx-auto max-w-7xl px-4 md:px-6 py-14 md:py-20">
    <nav class="text-sm text-white/60" aria-label="Breadcrumb"><a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="hover:text-white">Home</a> <span class="mx-2">/</span> <?php $abb_kb_topic = is_category() && abb_term_in_kb( get_queried_object_id() ); ?><a href="<?php echo esc_url( home_url( $abb_kb_topic ? '/knowledgebase/' : '/blog/' ) ); ?>" class="hover:text-white"><?php echo $abb_kb_topic ? 'Knowledge Base' : 'Blog'; ?></a></nav>
    <h1 class="mt-6 font-display font-semibold text-4xl sm:text-5xl leading-[1.05]"><?php echo is_search() ? 'Search: ' . esc_html( get_search_query() ) : esc_html( ( is_category() || is_tag() ) ? single_term_title( '', false ) : wp_strip_all_tags( get_the_archive_title() ) ); ?></h1>
  </div>
</section>
<section class="mx-auto max-w-7xl px-4 md:px-6 py-12 md:py-16">
  <?php if ( have_posts() ) : ?>
  <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-5"><?php while ( have_posts() ) : the_post(); abb_card(); endwhile; ?></div>
  <nav class="mt-10 flex justify-center" aria-label="Pages"><?php the_posts_pagination( [ 'mid_size' => 1, 'prev_text' => '← Previous', 'next_text' => 'Next →' ] ); ?></nav>
  <?php else : ?>
  <p class="text-ink/60">Nothing here yet. <a href="<?php echo esc_url( home_url( '/contact-us/' ) ); ?>" class="underline">Ask us directly</a>.</p>
  <?php endif; ?>
</section>
</main>
