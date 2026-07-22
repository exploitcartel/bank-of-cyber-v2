<?php
/* Template Name: Bank of Cyber - Contact */
get_header();
?>
<section class="boc-page">
  <?php while (have_posts()): the_post(); ?>
    <span class="boc-pill"><?php echo boc_icon('mail', 16); ?> Kontakt</span>
    <h1><?php the_title(); ?></h1>
    <?php the_content(); ?>
  <?php endwhile; ?>

  <div class="boc-feature-grid" style="margin:28px 0;">
    <div class="boc-feature-card">
      <div class="icon"><?php echo boc_icon('phone'); ?></div>
      <h3>Telefon</h3>
      <p>0800-CYBER (demo)<br>E hënë - E premte, 08:00 - 20:00</p>
    </div>
    <div class="boc-feature-card">
      <div class="icon"><?php echo boc_icon('mail'); ?></div>
      <h3>Email</h3>
      <p>support@bankofcyber.lab<br>Përgjigje brenda 24 orësh</p>
    </div>
    <div class="boc-feature-card">
      <div class="icon"><?php echo boc_icon('map-pin'); ?></div>
      <h3>Adresa</h3>
      <p>Rruga e Bankave, Nr. 1<br>Qyteti Demo</p>
    </div>
    <div class="boc-feature-card">
      <div class="icon"><?php echo boc_icon('clock'); ?></div>
      <h3>Orari i Degëve</h3>
      <p>E hënë - E shtunë<br>09:00 - 17:00</p>
    </div>
  </div>

  <div class="boc-form-wrap" style="margin-top:0;">
    <h1 style="font-size:1.2rem;">Na Shkruaj</h1>
    <div class="boc-field">
      <label>Emri</label>
      <input type="text" placeholder="Emri juaj">
    </div>
    <div class="boc-field">
      <label>Email</label>
      <input type="email" placeholder="ju@example.com">
    </div>
    <div class="boc-field">
      <label>Mesazhi</label>
      <input type="text" placeholder="Si mund t'ju ndihmojmë?">
    </div>
    <button class="boc-btn" type="button" disabled>Dërgo (demo)</button>
  </div>
</section>
<?php get_footer(); ?>
