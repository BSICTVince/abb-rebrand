<?php
/** Content Hub tabs. $args['current'] = overview | blog | guides | kb */
$cur = $args['current'] ?? '';
$tabs = [ 'overview' => [ 'Overview', '/resources/' ], 'blog' => [ 'Blog', '/blog/' ], 'guides' => [ 'Guides', '/guide/' ], 'kb' => [ 'Knowledge Base', '/knowledgebase/' ] ];
?>
<nav class="border-b border-black/10 bg-white" aria-label="Content Hub"><div class="mx-auto max-w-7xl px-4 md:px-6 flex gap-6 overflow-x-auto text-sm font-semibold">
<?php foreach ( $tabs as $k => $t ) : $on = $k === $cur; ?>
<a href="<?php echo esc_url( home_url( $t[1] ) ); ?>" class="py-4 border-b-2 <?php echo $on ? 'border-brand text-ink' : 'border-transparent text-ink/55 hover:text-ink'; ?>"<?php echo $on ? ' aria-current="page"' : ''; ?>><?php echo esc_html( $t[0] ); ?></a>
<?php endforeach; ?>
</div></nav>
