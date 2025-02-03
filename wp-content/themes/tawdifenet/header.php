<!DOCTYPE html>
<html dir="rtl" lang="ar">
<head>
<?php if ( is_active_sidebar( 'in-header' ) ): ?>
	<?php  dynamic_sidebar( 'in-header' ); ?>
<?php endif; ?>
<meta charset="utf-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="google-site-verification" content="oVLiV9R-UhGJZ7Qqiou7iEmK41h8Eyv9xEL8i7iakgE" />
<link rel="shortcut icon" href="<?php echo TEMPLATE_DIRECTORY_URI ?>/assets/images/favicon/favicon.ico" type="image/x-icon">
<link rel="icon" href="<?php echo TEMPLATE_DIRECTORY_URI ?>/assets/images/favicon/favicon-16x16.png" sizes="16x16">
<link rel="icon" href="<?php echo TEMPLATE_DIRECTORY_URI ?>/assets/images/favicon/favicon-32x32.png" sizes="32x32">
<link rel="icon" href="<?php echo TEMPLATE_DIRECTORY_URI ?>/assets/images/favicon/android-chrome-192x192.png" sizes="192x192">
<link rel="icon" href="<?php echo TEMPLATE_DIRECTORY_URI ?>/assets/images/favicon/android-chrome-512x512.png" sizes="512x512">
<link rel="apple-touch-icon" href="<?php echo TEMPLATE_DIRECTORY_URI ?>/assets/images/favicon/apple-touch-icon.png" sizes="180x180" >
<?php do_action('wp_head'); ?>
<title><?php wp_title_rss(); ?></title>
<?php do_action('wp_head_end'); ?>

</head>

<body <?php body_class(); ?>  >
	<?php do_action("init_body"); ?>
	<div class="black-shadow"></div>
	<div id="page">
		<?php
		// 
			$template_nav_menu = apply_filters('template_nav_menu', '/include/templates/template_nav_menu.php');
			include(locate_template($template_nav_menu));
		
		?>
		<div class="container">
		<?php if ( is_active_sidebar( 'after-page-header' ) && !wp_is_mobile() ): ?>
    		<?php dynamic_sidebar( 'after-page-header' ); ?>
		<?php endif; ?>
		<?php if ( is_active_sidebar( 'after-mobile-page-header' ) && wp_is_mobile() ): ?>
    		<?php dynamic_sidebar( 'after-mobile-page-header' ); ?>
		<?php endif; ?>