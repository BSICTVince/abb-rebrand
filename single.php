<?php
/**
 * Single article. One template, two layouts: a blog post, or a guide (a post in the "guide" category).
 */
get_header();
while ( have_posts() ) : the_post();
	$kind     = abb_article_kind();
	$is_guide = 'blog' !== $kind; // guides and knowledge base articles share the lesson layout (contents list beside the article)
	$kind_label = [ 'guide' => 'Guide', 'kb' => 'Knowledge Base', 'blog' => 'Blog' ][ $kind ];
	$topic    = abb_primary_topic();
	list( $content, $toc ) = abb_toc( apply_filters( 'the_content', get_the_content() ) );
	$author   = get_the_author() ?: 'Jacqui Cubis';
	$mins     = abb_reading_time();
	$crumb_ln = [ 'guide' => [ 'Guides', '/guide/' ], 'kb' => [ 'Knowledge Base', '/knowledgebase/' ], 'blog' => [ 'Blog', '/blog/' ] ][ $kind ];
	$thumb    = get_the_post_thumbnail_url( null, 'full' );
	$avatar   = get_avatar_url( get_the_author_meta( 'ID' ), [ 'size' => 80 ] );
?>
<main id="main">
<article>
<?php if ( $is_guide ) : ?>
  <header class="bg-sand">
    <div class="mx-auto max-w-7xl px-4 md:px-6 py-12 md:py-16 grid lg:grid-cols-[1.3fr_1fr] gap-10 items-center">
      <div>
        <nav class="text-sm text-ink/55" aria-label="Breadcrumb"><a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="hover:text-ink">Home</a> <span class="mx-2">/</span> <a href="<?php echo esc_url( home_url( $crumb_ln[1] ) ); ?>" class="hover:text-ink"><?php echo esc_html( $crumb_ln[0] ); ?></a> <span class="mx-2">/</span> <?php the_title(); ?></nav>
        <p class="mt-6 eyebrow text-ink/55"><?php echo esc_html( $kind_label ); ?><?php echo $topic ? ' · ' . esc_html( $topic->name ) : ''; ?></p>
        <h1 class="mt-3 font-display font-semibold text-4xl md:text-5xl leading-[1.08]"><?php the_title(); ?></h1>
        <?php if ( has_excerpt() ) : ?><p class="mt-5 text-lg text-ink/75"><?php echo esc_html( get_the_excerpt() ); ?></p><?php endif; ?>
        <p class="mt-5 text-sm text-ink/60">By <span class="font-semibold text-ink"><?php echo esc_html( $author ); ?></span>, Registered BAS Agent · Updated <time datetime="<?php echo esc_attr( get_the_modified_date( 'c' ) ); ?>"><?php echo esc_html( get_the_modified_date( 'j M Y' ) ); ?></time> · <?php echo (int) $mins; ?> min read</p>
      </div>
      <?php if ( $thumb ) : ?><img fetchpriority="high" src="<?php echo esc_url( $thumb ); ?>" alt="<?php echo esc_attr( get_post_meta( get_post_thumbnail_id(), '_wp_attachment_image_alt', true ) ); ?>" class="w-full rounded-3xl object-cover aspect-[4/3]"><?php endif; ?>
    </div>
  </header>
  <div class="mx-auto max-w-7xl px-4 md:px-6 py-12 md:py-16 grid lg:grid-cols-[16rem_1fr] gap-12">
    <aside class="hidden lg:block"><?php if ( $toc ) : ?><nav class="sticky top-40 text-sm" aria-label="In this guide"><p class="eyebrow text-ink/50 mb-3">In this guide</p><ol class="space-y-2 text-ink/65"><?php foreach ( $toc as $t ) : ?><li><a href="#<?php echo esc_attr( $t[0] ); ?>" class="hover:text-ink"><?php echo esc_html( $t[1] ); ?></a></li><?php endforeach; ?></ol></nav><?php endif; ?></aside>
    <div class="max-w-3xl prose-abb space-y-5 text-[18px] leading-relaxed text-ink/85"><?php echo $content; // phpcs:ignore WordPress.Security.EscapeOutput ?></div>
  </div>
<?php else : ?>
  <header class="mx-auto max-w-3xl px-4 pt-12 md:pt-16">
    <nav class="text-sm text-ink/55" aria-label="Breadcrumb"><a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="hover:text-ink">Home</a> <span class="mx-2">/</span> <a href="<?php echo esc_url( home_url( '/blog/' ) ); ?>" class="hover:text-ink">Blog</a><?php if ( $topic ) : ?> <span class="mx-2">/</span> <?php echo esc_html( $topic->name ); endif; ?></nav>
    <?php if ( $topic ) : ?><p class="mt-6"><span class="rounded-full bg-brand/15 px-3 py-1 text-xs font-semibold"><?php echo esc_html( $topic->name ); ?></span></p><?php endif; ?>
    <h1 class="mt-4 font-display font-semibold text-4xl md:text-5xl leading-[1.08]"><?php the_title(); ?></h1>
    <div class="mt-6 flex flex-wrap items-center gap-4 text-sm text-ink/65">
      <?php if ( $avatar ) : ?><img loading="lazy" src="<?php echo esc_url( $avatar ); ?>" alt="" class="h-10 w-10 rounded-full object-cover object-top"><?php endif; ?>
      <span><span class="font-semibold text-ink"><?php echo esc_html( $author ); ?></span> · Registered BAS Agent</span>
      <span>· <time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date( 'j M Y' ) ); ?></time></span><span>· <?php echo (int) $mins; ?> min read</span>
    </div>
  </header>
  <?php if ( $thumb ) : ?><img fetchpriority="high" src="<?php echo esc_url( $thumb ); ?>" alt="<?php echo esc_attr( get_post_meta( get_post_thumbnail_id(), '_wp_attachment_image_alt', true ) ); ?>" class="mx-auto mt-8 block w-full max-w-5xl md:rounded-3xl object-cover aspect-[16/7]"><?php endif; ?>
  <div class="mx-auto max-w-3xl px-4 py-10 md:py-14">
    <?php if ( count( $toc ) > 2 ) : ?><nav class="rounded-2xl ring-1 ring-black/10 p-5 text-[15px]" aria-label="In this article"><p class="font-semibold">In this article</p><ol class="mt-2 list-decimal pl-5 space-y-1 text-ink/75"><?php foreach ( $toc as $t ) : ?><li><a href="#<?php echo esc_attr( $t[0] ); ?>" class="hover:underline"><?php echo esc_html( $t[1] ); ?></a></li><?php endforeach; ?></ol></nav><?php endif; ?>
    <div class="prose-abb mt-10 space-y-5 text-[18px] leading-relaxed text-ink/85"><?php echo $content; // phpcs:ignore WordPress.Security.EscapeOutput ?></div>
    <aside class="mt-12 flex gap-4 rounded-3xl bg-sand p-6">
      <?php if ( $avatar ) : ?><img loading="lazy" src="<?php echo esc_url( $avatar ); ?>" alt="" class="h-14 w-14 shrink-0 rounded-full object-cover object-top"><?php endif; ?>
      <div><p class="font-display font-semibold text-lg"><?php echo esc_html( $author ); ?></p><p class="text-[15px] text-ink/70">Founder of About Business Bookkeeping and a Registered BAS Agent since 2008. <a href="<?php echo esc_url( home_url( '/our-practice/#team' ) ); ?>" class="underline underline-offset-2">Meet the team</a>.</p></div>
    </aside>
  </div>
<?php endif; ?>
</article>

<section class="bg-ink text-white">
  <div class="mx-auto max-w-4xl px-4 py-14 md:py-16 text-center">
    <p class="eyebrow text-brand">Talk to a Registered BAS Agent</p>
    <h2 class="mt-3 font-display font-semibold text-3xl md:text-4xl">Need a hand getting your business financials on track?</h2>
    <p class="mt-3 text-white/80">Book a free 30-minute chat. We look under the hood, flag anything that needs attention, and give you a plain-English summary.</p>
    <div class="mt-7 flex flex-wrap justify-center gap-3"><a href="https://calendly.com/jacquicubis/chat-with-jacqui" class="rounded-full bg-brand text-ink px-7 py-3.5 font-semibold hover:bg-white">Book a free clarity chat</a><a href="<?php echo esc_url( home_url( '/clarity-check/' ) ); ?>" data-clarity-cta class="rounded-full border border-white/50 px-7 py-3.5 font-medium hover:bg-white/10">Take the Clarity Check</a></div>
    <p class="mt-6 text-xs text-white/50">General information only, not tax or financial advice. For tax questions, speak to your tax agent.</p>
  </div>
</section>

<?php
$related = new WP_Query( [ 'post_type' => 'post', 'posts_per_page' => 3, 'post__not_in' => [ get_the_ID() ], 'ignore_sticky_posts' => true,
	'category__in' => wp_list_pluck( array_filter( get_the_category(), function ( $c ) { return ! in_array( $c->term_id, abb_hidden_term_ids(), true ); } ), 'term_id' ) ?: wp_list_pluck( get_the_category(), 'term_id' ) ] );
if ( $related->have_posts() ) : ?>
<section class="mx-auto max-w-7xl px-4 md:px-6 py-14 md:py-16">
  <h2 class="font-display font-semibold text-3xl">Related articles</h2>
  <div class="mt-8 grid md:grid-cols-3 gap-5"><?php while ( $related->have_posts() ) : $related->the_post(); abb_card(); endwhile; wp_reset_postdata(); ?></div>
</section>
<?php endif; ?>
</main>
<?php endwhile;
get_footer();
