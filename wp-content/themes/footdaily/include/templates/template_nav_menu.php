<header class="header container">
    <a href="<?php echo esc_url(home_url('/')); ?>" class="header-logo" title="<?php bloginfo('name'); ?>">Footdaily</a>

    <button class="header-button">
        <span class="open">Menu</span>
        <span class="close">Close</span>
    </button>

    <nav id="site-navigation" class="header-navigation" aria-label="Main Menu">
        <?php
        wp_nav_menu(array(
            'theme_location' => 'primary-header-menu',
            'container'      => false,
            'menu_class'     => 'menu',
            'fallback_cb'    => false,
            'menu'           => 'primary header',
            'menu_id'        => 'primary-header-menu',
        ));
        ?>
    </nav>
</header>