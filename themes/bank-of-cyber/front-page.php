<?php get_header(); ?>

<section class="boc-hero">
  <div class="boc-hero-inner">
    <div>
      <span class="boc-pill"><?php echo boc_icon('lock', 16); ?> Banking i Sigurt Digjital</span>
      <h1>Banka juaj, gjithmonë me ju.</h1>
      <p>Hap një llogari falas në 3 minuta. Transferta të menjëhershme, kartë virtuale, dhe mbrojtje kundër mashtrimeve 24/7. (Sajt demo për CTF/trajnim.)</p>
      <a href="<?php echo esc_url(home_url('/hap-llogari')); ?>" class="boc-btn">Hap Llogari Falas</a>
      <a href="<?php echo esc_url(home_url('/rreth-nesh')); ?>" class="boc-btn-outline">Mëso Më Shumë</a>
    </div>
    <div class="boc-hero-card">
      <div class="balance-label">Bilanci Total</div>
      <div class="balance-amount">€12,480.50</div>
      <a href="<?php echo esc_url(home_url('/hyr')); ?>" class="boc-btn">Hyr në Llogari</a>
    </div>
  </div>
</section>

<section class="boc-features">
  <div class="boc-container">
    <h2>Pse Bank of Cyber?</h2>
    <div class="boc-feature-grid">
      <div class="boc-feature-card">
        <div class="icon"><?php echo boc_icon('zap'); ?></div>
        <h3>Transferta të Menjëhershme</h3>
        <p>Dërgo dhe merr para brenda sekondave, 24/7, pa komisione të fshehura.</p>
      </div>
      <div class="boc-feature-card">
        <div class="icon"><?php echo boc_icon('shield'); ?></div>
        <h3>Mbrojtje Kundër Mashtrimeve</h3>
        <p>Monitorim i vazhdueshëm dhe njoftime në kohë reale për çdo transaksion.</p>
      </div>
      <div class="boc-feature-card">
        <div class="icon"><?php echo boc_icon('smartphone'); ?></div>
        <h3>Banking Nga Celulari</h3>
        <p>Menaxho llogaritë, kartat dhe kursimet nga çdo pajisje, kudo qofsh.</p>
      </div>
      <div class="boc-feature-card">
        <div class="icon"><?php echo boc_icon('credit-card'); ?></div>
        <h3>Karta Virtuale Falas</h3>
        <p>Krijo kartë virtuale për blerje online në sekonda, pa pritje.</p>
      </div>
      <div class="boc-feature-card">
        <div class="icon"><?php echo boc_icon('trending-up'); ?></div>
        <h3>Kursime me Interes</h3>
        <p>Rrit kursimet e tua me norma interesi konkurruese, pa afat minimal.</p>
      </div>
      <div class="boc-feature-card">
        <div class="icon"><?php echo boc_icon('users'); ?></div>
        <h3>Suport 24/7</h3>
        <p>Ekipi ynë i asistencës është gjithmonë gati t'ju ndihmojë.</p>
      </div>
    </div>
  </div>
</section>

<?php get_footer(); ?>
