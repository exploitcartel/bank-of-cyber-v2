<?php
/* Template Name: Bank of Cyber - Hyr */
get_header();
?>
<section class="boc-page">
  <div class="boc-form-wrap">
    <span class="boc-pill"><?php echo boc_icon('lock', 16); ?> Hyrje e Sigurt</span>
    <h1>Hyr në Llogarinë Tënde</h1>

    <div class="boc-login-tabs" role="tablist" aria-label="Lloji i llogarisë">
      <button type="button" class="active" id="boc-tab-client" onclick="document.getElementById('boc-tab-client').classList.add('active');document.getElementById('boc-tab-staff').classList.remove('active');">
        <?php echo boc_icon('user-check', 16); ?> Klient
      </button>
      <button type="button" id="boc-tab-staff" onclick="document.getElementById('boc-tab-staff').classList.add('active');document.getElementById('boc-tab-client').classList.remove('active');">
        <?php echo boc_icon('briefcase', 16); ?> Personel Banke
      </button>
    </div>

    <div class="boc-field">
      <label>Username ose Email</label>
      <input type="text" placeholder="ju@example.com" disabled>
    </div>
    <div class="boc-field">
      <label>Fjalëkalimi</label>
      <input type="password" placeholder="••••••••" disabled>
    </div>
    <button class="boc-btn" type="button" disabled>Hyr (demo)</button>

    <p class="boc-muted-link">
      Ky është një formular demo për qëllime CTF/trajnimi — nuk kryen asnjë autentikim real.<br>
      S'keni llogari ende? <a href="<?php echo esc_url(home_url('/hap-llogari/')); ?>">Regjistrohu si klient i ri</a>
    </p>
  </div>
</section>
<?php get_footer(); ?>
