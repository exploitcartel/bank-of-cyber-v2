<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
  <meta charset="<?php bloginfo('charset'); ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?php wp_title('|', true, 'right'); ?><?php bloginfo('name'); ?></title>
  <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>

<header class="boc-header">
  <div class="boc-header-inner">
    <a href="<?php echo esc_url(home_url('/')); ?>" class="boc-logo">
      <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
        <rect width="24" height="24" rx="6" fill="#1e5fbf"/>
        <path d="M6 10L12 6L18 10V11H6V10Z" fill="white"/>
        <rect x="7" y="12" width="2" height="6" fill="white"/>
        <rect x="11" y="12" width="2" height="6" fill="white"/>
        <rect x="15" y="12" width="2" height="6" fill="white"/>
        <rect x="6" y="19" width="12" height="1.5" fill="white"/>
      </svg>
      Bank of Cyber
    </a>
    <nav class="boc-nav">
      <a href="<?php echo esc_url(home_url('/')); ?>">Ballina</a>
      <a href="<?php echo esc_url(home_url('/rreth-nesh')); ?>">Rreth Nesh</a>
      <a href="<?php echo esc_url(home_url('/lajme')); ?>">Lajme</a>
      <a href="<?php echo esc_url(home_url('/na-kontaktoni')); ?>">Kontakt</a>
      <a href="<?php echo esc_url(home_url('/hyr')); ?>">Hyr</a>
    </nav>
    <a href="<?php echo esc_url(home_url('/hap-llogari')); ?>" class="boc-cta">Hap Llogari</a>
  </div>
</header>
