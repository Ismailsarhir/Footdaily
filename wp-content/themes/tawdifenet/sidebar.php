<div id="sidebar" class="sidebar col-xs-12 col-sm-12 col-md-4 col-lg-4 pull-left">
    <div class="sidebare-widgets">
        <?php if(!wp_is_mobile()): ?>
        <div class="dfp-widget">
            <div class="dfp_placeholder" style="max-width:300px; min-height:600px;"></div>
        </div>
        <?php endif; ?>
        <div class="nl-widget">
            <div class="sidebar-ln">
                <div class="nl-title col-xs-12">النشرة البريدية</div>
                <div class="nl-image col-xs-12">
                    <img src="<?php echo TEMPLATE_DIRECTORY_URI ?>/assets/images/nl-image.png" alt="newslatter image">
                </div>
                <div class="nl-sub-title col-xs-12">
                    كن اول شخص يتلقى اخبار التوضيف من خلال التسجيل في نشرة البريدية لفريق
                    <span>Tawdifenet</span>
                </div>
                <div class="nl-form row">
                    <?php
                    $newsletter_shortcode = get_option('newslatter');
                    if (!empty($newsletter_shortcode)) {
                        echo do_shortcode($newsletter_shortcode);
                    }
                    ?>
                </div>
            </div>
        </div>
        <div class="most-popular-widget">
            <div class="most-popular">
                <div class="mp-title col-xs-12">الأكثر مشاهدة</div>
                <div class="mp-posts col-xs-12">
                    <?php do_action("posts_most_popular") ?>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="sidebar-stopper"></div>