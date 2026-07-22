<?php
/* Template Name: Bank of Cyber - About */
get_header();
?>
<section class="boc-page">
  <?php while (have_posts()): the_post(); ?>
    <span class="boc-pill"><?php echo boc_icon('shield', 16); ?> Rreth Nesh</span>
    <h1><?php the_title(); ?></h1>
    <?php the_content(); ?>

    <h3>Misioni Ynë</h3>
    <p>Të bëjmë banking-un të thjeshtë, të shpejtë dhe të aksesueshëm për këdo. Që nga themelimi, Bank of Cyber i ka shërbyer mijëra klientëve (demo) me zgjidhje inovative financiare, duke kombinuar teknologjinë më të fundit me shërbimin personal që meritoni.</p>

    <h3>Historiku</h3>
    <p>Bank of Cyber u themelua në vitin 2019 si një nga bankat e para plotësisht digjitale në rajon. Që atëherë, kemi zgjeruar shërbimet tona nga llogaritë bazë të kursimit deri te karta virtuale, transferta ndërkombëtare, dhe mjete të avancuara të menaxhimit financiar — gjithmonë duke e vendosur sigurinë e klientit në qendër të çdo vendimi.</p>

    <h3>Ekipi Ynë</h3>
    <div class="boc-feature-grid" style="margin-top:20px;">
      <div class="boc-feature-card">
        <div class="icon"><?php echo boc_icon('briefcase'); ?></div>
        <h3>Drejtimi Ekzekutiv</h3>
        <p>Ekip me përvojë shumëvjeçare në banking digjital dhe teknologji financiare.</p>
      </div>
      <div class="boc-feature-card">
        <div class="icon"><?php echo boc_icon('shield'); ?></div>
        <h3>Siguria &amp; Rreziku</h3>
        <p>Departament i dedikuar për mbrojtjen e të dhënave dhe parandalimin e mashtrimeve.</p>
      </div>
      <div class="boc-feature-card">
        <div class="icon"><?php echo boc_icon('users'); ?></div>
        <h3>Shërbimi ndaj Klientit</h3>
        <p>Ekip gjithmonë gati t'ju ndihmojë, 24 orë në ditë, 7 ditë në javë.</p>
      </div>
    </div>

    <h3 style="margin-top:32px;">Licencat &amp; Rregullimi</h3>
    <p>Ky është një sajt demonstrimi për qëllime edukative dhe CTF. Nuk përfaqëson një institucion financiar real dhe nuk ka licencë bankare. Çdo emërtim, numër llogarie, ose shifër financiare e shfaqur këtu është plotësisht fiktive.</p>

    <h3>Pyetje të Shpeshta</h3>
    <div style="display:flex;flex-direction:column;gap:16px;margin-top:16px;">
      <div class="boc-feature-card" style="background:#fff;">
        <h3 style="display:flex;align-items:center;gap:8px;margin-top:0;"><?php echo boc_icon('help-circle', 18); ?> Si hap një llogari të re?</h3>
        <p>Kliko "Hap Llogari Falas" në ballinë dhe plotëso formularin e regjistrimit — procesi zgjat vetëm disa minuta (demo).</p>
      </div>
      <div class="boc-feature-card" style="background:#fff;">
        <h3 style="display:flex;align-items:center;gap:8px;margin-top:0;"><?php echo boc_icon('help-circle', 18); ?> A ka komisione të fshehura?</h3>
        <p>Jo — Bank of Cyber ofron transparencë të plotë mbi çdo komision, pa surpriza.</p>
      </div>
      <div class="boc-feature-card" style="background:#fff;">
        <h3 style="display:flex;align-items:center;gap:8px;margin-top:0;"><?php echo boc_icon('help-circle', 18); ?> Si mbrohen të dhënat e mia?</h3>
        <p>Përdorim monitorim të vazhdueshëm dhe protokolle sigurie moderne për të mbrojtur çdo llogari (kontekst demo/CTF).</p>
      </div>
    </div>
  <?php endwhile; ?>
</section>
<?php get_footer(); ?>
