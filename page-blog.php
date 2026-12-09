<?php
/**
 * Template Name: Blog (article list)
 * Applies automatically to the page with slug "blog". Real posts, real topics, real search, crawlable pages (?pg=2).
 */
abb_page( 'blog' );
$topic = isset( $_GET['topic'] ) ? sanitize_title( wp_unslash( $_GET['topic'] ) ) : '';
$q     = isset( $_GET['q'] ) ? sanitize_text_field( wp_unslash( $_GET['q'] ) ) : '';
$pg    = isset( $_GET['pg'] ) ? max( 1, (int) $_GET['pg'] ) : 1;
$args  = [ 'post_type' => 'post', 'post_status' => 'publish', 'posts_per_page' => 18, 'paged' => $pg, 'ignore_sticky_posts' => true, 's' => $q ];
if ( $topic ) { $args['category_name'] = $topic; }
$args['category__not_in'] = array_diff( abb_blog_excluded_term_ids(), [ get_category_by_slug( $topic )->term_id ?? 0 ] );
$posts = new WP_Query( $args );
$base  = get_permalink();
$link  = function ( $extra = [] ) use ( $base, $topic, $q ) {
	return esc_url( add_query_arg( array_filter( array_merge( [ 'topic' => $topic, 'q' => $q ], $extra ) ), $base ) );
};
get_header();
?>
<main id="main">
<section class="bg-black text-white">
  <div class="mx-auto max-w-7xl px-4 md:px-6 py-14 md:py-20">
    <nav class="text-sm text-white/60" aria-label="Breadcrumb"><a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="hover:text-white">Home</a> <span class="mx-2">/</span> <a href="<?php echo esc_url( home_url( '/resources/' ) ); ?>" class="hover:text-white">Content Hub</a> <span class="mx-2">/</span> Blog</nav>
    <h1 class="mt-6 font-display font-semibold text-4xl sm:text-5xl lg:text-6xl leading-[1.05] max-w-3xl">Bookkeeping, BAS and payroll, <span class="text-brand">in plain English.</span></h1>
    <p class="mt-5 text-lg text-white/85 max-w-2xl">Practical articles for business owners who would rather be doing their actual job. Cash flow, BAS, payroll, software and what changed this month.</p>
  </div>
</section>
<?php get_template_part( 'parts/hub-nav', null, [ 'current' => 'blog' ] ); ?>

<?php if ( $posts->have_posts() && 1 === $pg && ! $topic && ! $q ) : $posts->the_post(); $t = abb_primary_topic(); ?>
<section class="mx-auto max-w-7xl px-4 md:px-6 pt-12 md:pt-16">
  <h2 class="font-display font-semibold text-3xl md:text-4xl">Latest article</h2>
  <a href="<?php the_permalink(); ?>" class="post group mt-6 flex flex-col overflow-hidden rounded-3xl bg-white ring-1 ring-black/5 hover:ring-brand hover:shadow-lg transition md:grid md:grid-cols-[1.15fr_1fr] md:items-center">
    <?php if ( has_post_thumbnail() ) : ?><img fetchpriority="high" src="<?php echo esc_url( get_the_post_thumbnail_url( null, 'large' ) ); ?>" alt="" class="aspect-[16/9] w-full object-cover bg-sand"><?php endif; ?>
    <div class="flex flex-1 flex-col p-6 lg:p-10">
      <p class="text-xs font-semibold"><?php if ( $t ) : ?><span class="rounded-full bg-brand/15 px-2.5 py-1"><?php echo esc_html( $t->name ); ?></span><?php endif; ?> <span class="ml-2 text-ink/50"><?php echo esc_html( get_the_date( 'j M Y' ) ); ?></span></p>
      <h3 class="mt-3 font-display font-semibold text-2xl md:text-3xl leading-snug group-hover:underline underline-offset-4"><?php the_title(); ?></h3>
      <p class="mt-2 text-[15px] text-ink/70"><?php echo esc_html( wp_trim_words( get_the_excerpt(), 40, '' ) ); ?></p>
      <span class="mt-auto pt-4 text-sm font-semibold">Read more <span class="inline-block transition group-hover:translate-x-1">→</span></span>
    </div>
  </a>
</section>
<?php endif; ?>

<section id="all" class="scroll-mt-32 mx-auto max-w-7xl px-4 md:px-6 py-12 md:py-16">
  <h2 class="font-display font-semibold text-3xl md:text-4xl">All articles</h2>
  <div class="mt-6 grid lg:grid-cols-[minmax(0,22rem)_1fr] gap-4 items-center">
    <form method="get" action="<?php echo esc_url( $base ); ?>#all" role="search" class="relative block">
      <label class="sr-only" for="postSearch">Search articles</label>
      <svg class="pointer-events-none absolute left-4 top-1/2 -translate-y-1/2 text-ink/40" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="M20 20l-3.5-3.5"/></svg>
      <input id="postSearch" name="q" value="<?php echo esc_attr( $q ); ?>" type="search" placeholder="Search articles, e.g. BAS, cash flow" class="w-full rounded-full border-2 border-black/10 bg-white py-3 pl-11 pr-4 outline-none focus:border-brand">
      <?php if ( $topic ) : ?><input type="hidden" name="topic" value="<?php echo esc_attr( $topic ); ?>"><?php endif; ?>
    </form>
    <div class="flex flex-wrap gap-2" role="group" aria-label="Filter by topic">
      <a href="<?php echo esc_url( add_query_arg( array_filter( [ 'q' => $q ] ), $base ) . '#all' ); ?>" class="rounded-full border-2 px-4 py-2 text-sm font-semibold <?php echo $topic ? 'border-black/10 hover:border-brand' : 'border-ink bg-ink text-white'; ?>">All</a>
      <?php foreach ( abb_topics() as $c ) : $on = $topic === $c->slug; ?>
      <a href="<?php echo esc_url( add_query_arg( array_filter( [ 'topic' => $c->slug, 'q' => $q ] ), $base ) . '#all' ); ?>" class="rounded-full border-2 px-4 py-2 text-sm font-semibold <?php echo $on ? 'border-ink bg-ink text-white' : 'border-black/10 hover:border-brand'; ?>"<?php echo $on ? ' aria-current="true"' : ''; ?>><?php echo esc_html( $c->name ); ?></a>
      <?php endforeach; ?>
    </div>
  </div>
  <p class="mt-4 text-sm text-ink/55" role="status"><?php echo (int) $posts->found_posts; ?> article<?php echo 1 === (int) $posts->found_posts ? '' : 's'; ?></p>
  <?php if ( $posts->have_posts() ) : ?>
  <div class="mt-4 grid md:grid-cols-2 lg:grid-cols-3 gap-5"><?php while ( $posts->have_posts() ) : $posts->the_post(); abb_card(); endwhile; wp_reset_postdata(); ?></div>
  <?php else : ?>
  <p class="mt-8 text-ink/60">No articles match. Try another word, or <a href="<?php echo esc_url( home_url( '/contact-us/' ) ); ?>" class="underline">ask us directly</a>.</p>
  <?php endif; ?>
  <?php if ( $posts->max_num_pages > 1 ) : ?>
  <nav class="mt-10 flex flex-wrap items-center justify-center gap-2" aria-label="Blog pages">
    <?php if ( $pg > 1 ) : ?><a rel="prev" href="<?php echo $link( [ 'pg' => $pg > 2 ? $pg - 1 : null ] ); ?>#all" class="min-w-11 h-11 grid place-items-center rounded-full px-4 text-sm font-semibold border-2 border-black/10 hover:border-ink">← Previous</a><?php endif; ?>
    <?php for ( $i = 1; $i <= $posts->max_num_pages; $i++ ) : ?>
    <a href="<?php echo $link( [ 'pg' => $i > 1 ? $i : null ] ); ?>#all" class="min-w-11 h-11 grid place-items-center rounded-full px-4 text-sm font-semibold <?php echo $i === $pg ? 'bg-ink text-white' : 'border-2 border-black/10 hover:border-ink'; ?>"<?php echo $i === $pg ? ' aria-current="page"' : ''; ?>><?php echo (int) $i; ?></a>
    <?php endfor; ?>
    <?php if ( $pg < $posts->max_num_pages ) : ?><a rel="next" href="<?php echo $link( [ 'pg' => $pg + 1 ] ); ?>#all" class="min-w-11 h-11 grid place-items-center rounded-full px-4 text-sm font-semibold border-2 border-black/10 hover:border-ink">Next →</a><?php endif; ?>
  </nav>
  <?php endif; ?>
</section>

<section class="bg-sand">
  <div class="mx-auto max-w-4xl px-4 py-14 md:py-16 grid md:grid-cols-[1.2fr_1fr] gap-6 items-center">
    <div><h2 class="font-display font-semibold text-3xl">Get new articles by email.</h2><p class="mt-2 text-ink/70">One or two a week, plus a heads-up when ATO rules change. Unsubscribe any time.</p></div>
    <form data-newsletter class="flex flex-col sm:flex-row gap-2" novalidate>
      <label class="sr-only" for="subEmail">Email</label>
      <input id="subEmail" type="email" required placeholder="you@business.com.au" class="flex-1 rounded-full border-2 border-black/10 bg-white px-5 py-3 outline-none focus:border-brand">
      <button class="rounded-full bg-ink text-white px-6 py-3 font-semibold hover:bg-black">Subscribe</button>
      <p data-msg class="sm:basis-full text-sm" role="status"></p>
    </form>
  </div>
</section>
</main>
<?php get_footer();
