<footer class="footer">
    <div class="container">
        <div class="footer-top">
            <a href="<?php echo esc_url(home_url('/')); ?>" class="footer-logo" title="<?php bloginfo('name'); ?>">
                Footdaily
            </a>

            <nav class="footer-navigation" aria-label="Footer Menu">
                <h4 class="footer-navigation__title">Pages</h4>
                <?php
                echo get_cached_nav_menu('Footer Pages Menu', array(
                    'container'      => false,
                    'menu_class'     => 'footer-menu',
                    'fallback_cb'    => false
                ));
                ?>
            </nav>

            <nav class="footer-navigation" aria-label="Footer Menu">
                <h4 class="footer-navigation__title">Trending</h4>
                <?php
                echo get_cached_nav_menu('Footer Trending Menu', array(
                    'container'      => false,
                    'menu_class'     => 'footer-menu',
                    'fallback_cb'    => false
                ));
                ?>
            </nav>

            <nav class="footer-navigation" aria-label="Footer Menu">
                <h4 class="footer-navigation__title">Legal</h4>
                <?php
                echo get_cached_nav_menu('Footer Legal Menu', array(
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