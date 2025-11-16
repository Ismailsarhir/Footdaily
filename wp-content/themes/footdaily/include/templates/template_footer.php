<footer class="footer">
    <div class="container">
        <div class="footer-top">
            <a href="<?php echo esc_url(home_url('/')); ?>" class="footer-logo" title="<?php bloginfo('name'); ?>">
                Footdaily
            </a>

            <nav class="footer-navigation" aria-label="Footer Menu">
                <h4 class="footer-navigation__title">Pages</h4>
                <?php
                wp_nav_menu(array(
                    'theme_location' => 'primary-footer-pages-menu',
                    'container'      => false,
                    'menu_class'     => 'footer-menu',
                    'fallback_cb'    => false
                ));
                ?>
            </nav>

            <nav class="footer-navigation" aria-label="Footer Menu">
                <h4 class="footer-navigation__title">Trending</h4>
                <?php
                wp_nav_menu(array(
                    'theme_location' => 'primary-footer-Trending-menu',
                    'container'      => false,
                    'menu_class'     => 'footer-menu',
                    'fallback_cb'    => false
                ));
                ?>
            </nav>

            <nav class="footer-navigation" aria-label="Footer Menu">
                <h4 class="footer-navigation__title">Legal</h4>
                <?php
                wp_nav_menu(array(
                    'theme_location' => 'primary-footer-Legal-menu',
                    'container'      => false,
                    'menu_class'     => 'footer-menu',
                    'fallback_cb'    => false
                ));
                ?>
            </nav>
        </div>

        <div class="footer-bottom">
            <p>&copy; <?php echo date('Y'); ?> <?php bloginfo('name'); ?>. Tous droits réservés.</p>
        </div>
    </div>
</footer>