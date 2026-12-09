<?php
/** One article card. Set up by abb_card(). Matches the preview's blog card. */
$c = get_query_var( 'abb_card' );
$id = $c['post_id'];
$topic = $c['topic'];
$label = $c['guide'] ? 'Guide' : ( $topic ? $topic->name : '' );
$img = get_the_post_thumbnail_url( $id, 'abb-card' );
?>
<a href="<?php echo esc_url( get_permalink( $id ) ); ?>" class="post group flex flex-col overflow-hidden rounded-3xl bg-white ring-1 ring-black/5 hover:ring-brand hover:shadow-lg transition">
  <?php if ( $img ) : ?><img loading="lazy" decoding="async" src="<?php echo esc_url( $img ); ?>" alt="" class="aspect-[16/9] w-full object-cover bg-sand"><?php else : ?><div class="aspect-[16/9] w-full bg-sand" aria-hidden="true"></div><?php endif; ?>
  <div class="flex flex-1 flex-col p-6">
    <p class="text-xs font-semibold"><?php if ( $label ) : ?><span class="rounded-full bg-brand/15 px-2.5 py-1"><?php echo esc_html( $label ); ?></span><?php endif; ?> <span class="ml-2 text-ink/50"><?php echo esc_html( get_the_date( 'j M Y', $id ) ); ?></span></p>
    <h3 class="mt-3 font-display font-semibold text-xl leading-snug group-hover:underline underline-offset-4"><?php echo esc_html( get_the_title( $id ) ); ?></h3>
    <p class="mt-2 text-[15px] text-ink/70"><?php echo esc_html( wp_trim_words( get_the_excerpt( $id ), 28, '' ) ); ?></p>
    <span class="mt-auto pt-4 text-sm font-semibold">Read more <span class="inline-block transition group-hover:translate-x-1">→</span></span>
  </div>
</a>
