<?php
/* Template Name: Bank of Cyber - Sign Up */
get_header();
?>
<section class="boc-page">
  <div class="boc-form-wrap">
    <span class="boc-pill"><?php echo boc_icon('user-check', 16); ?> Klient i Ri</span>
    <h1>Hap Llogari Falas</h1>
    <p style="color:#5c6b7a;font-size:0.9rem;margin-top:-8px;">Plotëso të dhënat më poshtë për të filluar procesin e hapjes së llogarisë.</p>

    <div class="boc-field">
      <label>Emri i Plotë</label>
      <input type="text" placeholder="Emri Mbiemri">
    </div>
    <div class="boc-field">
      <label>Email</label>
      <input type="email" placeholder="ju@example.com">
    </div>
    <div class="boc-field">
      <label>Numri i Telefonit</label>
      <input type="text" placeholder="+355 6X XXX XXXX">
    </div>
    <div class="boc-field">
      <label>Lloji i Llogarisë</label>
      <input type="text" placeholder="Llogari Rrjedhëse / Kursimi">
    </div>
    <button class="boc-btn" type="button" disabled>Vazhdo Regjistrimin (demo)</button>
    <p class="boc-muted-link">
      Ky është një formular demo për qëllime CTF/trajnimi — asnjë llogari reale s'krijohet.<br>
      Keni tashmë llogari? <a href="<?php echo esc_url(home_url('/hyr')); ?>">Hyr këtu</a>
    </p>
  </div>
</section>
<?php get_footer(); ?>
