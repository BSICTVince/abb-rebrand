<?php
/**
 * Template Name: Guides (list)
 * Applies automatically to the page with slug "guide". Lists every post in the "guide" category.
 */
abb_page( 'guide' );
$guides = new WP_Query( [ 'post_type' => 'post', 'category_name' => 'guide', 'posts_per_page' => 50, 'ignore_sticky_posts' => true, 'orderby' => 'modified', 'order' => 'DESC' ] );
get_header();
?>
<main id="main">
<section class="bg-black text-white">
  <div class="mx-auto max-w-7xl px-4 md:px-6 py-14 md:py-20">
    <nav class="text-sm text-white/60" aria-label="Breadcrumb"><a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="hover:text-white">Home</a> <span class="mx-2">/</span> <a href="<?php echo esc_url( home_url( '/resources/' ) ); ?>" class="hover:text-white">Content Hub</a> <span class="mx-2">/</span> Guides</nav>
    <h1 class="mt-6 font-display font-semibold text-4xl sm:text-5xl lg:text-6xl leading-[1.05] max-w-3xl">The big topics, <span class="text-brand">explained start to finish.</span></h1>
    <p class="mt-5 text-lg text-white/85 max-w-2xl">Longer, plain-English guides that we keep up to date. Read one through, or jump to the part you need.</p>
  </div>
</section>
<?php get_template_part( 'parts/hub-nav', null, [ 'current' => 'guides' ] ); ?>
<section class="mx-auto max-w-7xl px-4 md:px-6 py-12 md:py-16 grid gap-6">
<?php if ( $guides->have_posts() ) : while ( $guides->have_posts() ) : $guides->the_post(); ?>
  <a href="<?php the_permalink(); ?>" class="group grid sm:grid-cols-[14rem_1fr] overflow-hidden rounded-3xl bg-white ring-1 ring-black/5 hover:ring-brand hover:shadow-lg transition">
    <?php if ( has_post_thumbnail() ) : ?><img loading="lazy" decoding="async" src="<?php echo esc_url( get_the_post_thumbnail_url( null, 'abb-card' ) ); ?>" alt="" class="h-48 sm:h-full w-full object-cover"><?php else : ?><div class="h-48 sm:h-full bg-sand" aria-hidden="true"></div><?php endif; ?>
    <div class="p-6 md:p-8"><p class="eyebrow text-ink/50">Guide · updated <?php echo esc_html( get_the_modified_date( 'j M Y' ) ); ?></p><h3 class="mt-2 font-display font-semibold text-2xl leading-snug group-hover:underline underline-offset-4"><?php the_title(); ?></h3><p class="mt-2 text-ink/70"><?php echo esc_html( wp_trim_words( get_the_excerpt(), 32, '' ) ); ?></p><span class="mt-4 inline-block text-sm font-semibold">Read the guide →</span></div>
  </a>
<?php endwhile; wp_reset_postdata(); else : ?>
  <p class="text-ink/60">Guides are on the way. In the meantime, <a class="underline" href="<?php echo esc_url( home_url( '/blog/' ) ); ?>">read the blog</a>.</p>
<?php endif; ?>
</section>
<section class="bg-sand"><div class="mx-auto max-w-5xl px-4 md:px-6 py-12 md:py-14 grid md:grid-cols-3 gap-4 text-[15px]">
  <div><p class="font-display font-semibold text-xl">Blog</p><p class="mt-1 text-ink/70">Short, timely articles and updates when rules change. <a href="<?php echo esc_url( home_url( '/blog/' ) ); ?>" class="font-semibold underline underline-offset-2">Read the blog</a></p></div>
  <div><p class="font-display font-semibold text-xl">Guides</p><p class="mt-1 text-ink/70">The big topics, explained start to finish, kept up to date.</p></div>
  <div><p class="font-display font-semibold text-xl">Knowledge Base</p><p class="mt-1 text-ink/70">Step-by-step help with the software. <a href="<?php echo esc_url( home_url( '/knowledgebase/' ) ); ?>" class="font-semibold underline underline-offset-2">Browse it</a></p></div>
</div></section>
</main>
<?php get_footer();
