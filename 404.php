<?php get_header(); ?>
<main id="main">
<section class="mx-auto max-w-3xl px-4 py-24 text-center">
  <p class="eyebrow text-ink/55">404</p>
  <h1 class="mt-3 font-display font-semibold text-4xl md:text-5xl">We can't find that page.</h1>
  <p class="mt-4 text-lg text-ink/70">It may have moved. Try one of these, or call us on <a class="underline" href="tel:1300710863">1300 710 863</a>.</p>
  <div class="mt-8 flex flex-wrap justify-center gap-3">
    <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="rounded-full bg-ink text-white px-7 py-3.5 font-semibold hover:bg-black">Home</a>
    <a href="<?php echo esc_url( home_url( '/services/' ) ); ?>" class="rounded-full border-2 border-ink px-7 py-3.5 font-semibold hover:bg-ink hover:text-white">Services</a>
    <a href="<?php echo esc_url( home_url( '/blog/' ) ); ?>" class="rounded-full border-2 border-ink px-7 py-3.5 font-semibold hover:bg-ink hover:text-white">Blog</a>
    <a href="<?php echo esc_url( home_url( '/contact-us/' ) ); ?>" class="rounded-full border-2 border-brand bg-brand text-ink px-7 py-3.5 font-semibold hover:bg-ink hover:text-white hover:border-ink">Contact us</a>
  </div>
</section>
</main>
<?php get_footer();
