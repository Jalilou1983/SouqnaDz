<?php
/** Full-screen page template provided by Souqna DZ Marketplace. */
if (!defined('ABSPATH')) {
    exit;
}
?><!doctype html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="<?php bloginfo('charset'); ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="theme-color" content="#153d32">
  <meta name="referrer" content="no-referrer">
  <?php wp_head(); ?>
</head>
<body class="souqna-standalone">
<?php wp_body_open(); ?>
<div id="primary" class="souqna-standalone-main">
  <?php echo do_shortcode('[souqna_dz]'); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
</div>
<?php wp_footer(); ?>
</body>
</html>
