<?php
/* Template Name: Bank of Cyber - Lajme */
get_header();

$boc_posts = new WP_Query([
    'post_type'      => 'post',
    'post_status'    => 'publish',
    'posts_per_page' => 10,
]);
?>
<section class="boc-page" style="max-width:900px;">
  <span class="boc-pill"><?php echo boc_icon('file-text', 16); ?> Lajme &amp; Njoftime</span>
  <h1>Lajmet e Fundit</h1>

  <?php if ($boc_posts->have_posts()): ?>
    <div style="display:flex;flex-direction:column;gap:24px;margin-top:24px;">
      <?php while ($boc_posts->have_posts()): $boc_posts->the_post(); ?>
        <article class="boc-feature-card" style="background:#fff;">
          <div style="display:flex;align-items:center;gap:8px;color:#5c6b7a;font-size:0.85rem;margin-bottom:8px;">
            <?php echo boc_icon('calendar', 14); ?> <?php echo get_the_date('d M Y'); ?>
          </div>
          <h3 style="margin-top:0;"><a href="<?php the_permalink(); ?>" style="color:#164a94;"><?php the_title(); ?></a></h3>
          <p style="color:#5c6b7a;"><?php echo wp_trim_words(get_the_content(), 30); ?></p>
        </article>
      <?php endwhile; wp_reset_postdata(); ?>
    </div>
  <?php else: ?>
    <p style="color:#5c6b7a;">S'ka lajme të publikuara ende.</p>
  <?php endif; ?>
</section>
<?php get_footer(); ?>
