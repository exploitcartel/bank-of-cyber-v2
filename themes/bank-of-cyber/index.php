<?php get_header(); ?>
<section class="boc-page">
  <?php if (have_posts()): while (have_posts()): the_post(); ?>
    <h1><?php the_title(); ?></h1>
    <div><?php the_content(); ?></div>
  <?php endwhile; else: ?>
    <h1>Faqja nuk u gjet</h1>
  <?php endif; ?>
</section>
<?php get_footer(); ?>
