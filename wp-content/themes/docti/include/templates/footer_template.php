<?php
$logo_class = apply_filters('header_logo_class', 'footer-logo col-xs-12');
$home_url = esc_url(apply_filters('logo_home_url', home_url('/')));
$alt_logo_header = apply_filters('alt_logo_header', get_bloginfo('name'));
$img_logo_path = apply_filters('default_logo_site', TEMPLATE_DIRECTORY_URI . '/assets/images/logo.png');
$footer_menu_class = apply_filters('header_menu_class', 'footer-menu-section  col-xs-12');
?>

<footer id="footer" class="footer">
	<div class="container footer-top-section">
		<div class="<?php echo  $logo_class; ?>">
			<a id="logo_link" class="logo-link" href="<?php echo $home_url; ?>">
				<img src="<?php echo $img_logo_path; ?>" class="img-responsive" alt="<?php echo $alt_logo_header; ?>" />
			</a>
		</div>
		<div class="<?php echo  $footer_menu_class; ?>">
			<?php
			wp_nav_menu(array(
				'menu' => 'Footer Menu',
				'theme_location' => 'primary-footer-menu',
				'menu_class' => 'footer-bottomlinks list-inline list-unstyled',
				'container' => 'ul',
			));
			?>
		</div>
		<div class="<?php echo  $footer_menu_class; ?>">
			<?php
			wp_nav_menu(array(
				'menu' => 'Footer Menu 2',
				'theme_location' => 'primary-footer-menu-2',
				'menu_class' => 'footer-bottomlinks list-inline list-unstyled',
				'container' => 'ul',
			));
			?>
		</div>
		

	</div>
	<div class="container footer-bottom-section">
		<?php
		$social_media_template = apply_filters('social_media_template', 'include/templates/social_media.php');
		ob_start();
		include(locate_template($social_media_template));
		$social_media_html = ob_get_clean();
		echo $social_media_html;
		?>
	</div>
</footer>