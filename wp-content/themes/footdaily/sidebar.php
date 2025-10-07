<div id="sidebar" class="sidebar col-xs-12 col-sm-12 col-md-4 col-lg-4 pull-left">
    <div class="sidebare-widgets">
        <?php if ( is_active_sidebar( 'desktop-sidebar' ) && !core_wp_is_mobile()) : ?>
            <?php dynamic_sidebar( 'desktop-sidebar' ); ?>
        <?php endif; ?>
    </div>
</div>
<div class="sidebar-stopper"></div>