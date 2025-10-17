<!DOCTYPE html>
<html dir="ltr" lang="en">
<head>
<?php if ( is_active_sidebar( 'in-header' ) ): ?>
	<?php  dynamic_sidebar( 'in-header' ); ?>
<?php endif; ?>
<meta charset="utf-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link rel="shortcut icon" href="<?php echo TEMPLATE_DIRECTORY_URI_CDN ?>/assets/images/favicon/favicon.ico" type="image/x-icon">
<link rel="icon" href="<?php echo TEMPLATE_DIRECTORY_URI_CDN ?>/assets/images/favicon/favicon-32x32.png" sizes="32x32">
<link rel="icon" href="<?php echo TEMPLATE_DIRECTORY_URI_CDN ?>/assets/images/favicon/android-chrome-192x192.png" sizes="192x192">
<link rel="icon" href="<?php echo TEMPLATE_DIRECTORY_URI_CDN ?>/assets/images/favicon/android-chrome-512x512.png" sizes="512x512">
<link rel="apple-touch-icon" href="<?php echo TEMPLATE_DIRECTORY_URI_CDN ?>/assets/images/favicon/apple-touch-icon.png" sizes="180x180" >
<?php do_action('wp_head'); ?>
<title><?php wp_title_rss(); ?></title>
<?php do_action('wp_head_end'); ?>

</head>

<body <?php body_class(); ?>  >
	<?php do_action('init_body'); ?>
	<div class="black-shadow"></div>
	<div class="cursor-dot" data-cursor-dot></div>
	<div class="cursor-outline" data-cursor-outline></div>
	<div id="page">
		<?php
		require get_template_directory() . '/include/templates/template_nav_menu.php';
		?>