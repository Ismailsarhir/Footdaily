<div class="follow-and-newsletter-box">
    <div class="row">
        <div class="follow-box col-sm-12 col-md-6 col-lg-6">
            <div class="logo col-xs-12">
                <?php
                $placeholder_src = !core_wp_is_mobile() ? TEMPLATE_DIRECTORY_URI . "/assets/images/placeholder.png" : TEMPLATE_DIRECTORY_URI . "/assets/images/placeholder_small.png";

                ?>
                <img src="<?php echo $placeholder_src ?>" data-src="<?php echo TEMPLATE_DIRECTORY_URI ?>/assets/images/logo.png" alt="Docti logo">
            </div>
            <h1> تابعنا على !!</h1>
            <div class="social-links row">
                <?php
                $social_media_template = apply_filters('social_media_template', 'include/templates/social_media.php');
                ob_start();
                include(locate_template($social_media_template));
                $social_media_html = ob_get_clean();
                echo $social_media_html;
                ?>
            </div>
        </div>
        <span class="v-line"></span>
        <div class="newslatter-box col-sm-12 col-md-6 col-lg-6">
            <div class="title col-xs-12">النشرة البريدية</div>
            <div class="sub-title col-xs-12">
                اشترك الآن في النشرة البريدية لفريق <span>Docti</span> وكن أول من يتلقى أحدث الأخبار والنصائح في مجالات الصحة والجمال والعناية بالجسم.
            </div>
            <div class="newslatter-form row" dir="rtl">
                <?php
                $newsletter_shortcode = get_option('newslatter');
                if (!empty($newsletter_shortcode)) {
                    echo do_shortcode($newsletter_shortcode);
                }
                ?>
            </div>
        </div>
    </div>
</div>