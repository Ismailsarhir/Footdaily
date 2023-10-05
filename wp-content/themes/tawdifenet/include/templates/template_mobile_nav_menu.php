<header class="header navbar-site">
    <div class="container">
        <?php
        $logo_class = apply_filters('header_logo_class', 'header-top-section  main-logo col-xl-12 col-md-12 col-sm-6');
        $header_menu_class = apply_filters('header_menu_class', 'header-menu  col-xl-12 col-md-12 col-sm-6');
        //$menu_mobile_class = apply_filters('menu_mobile_class', 'col-md-6 col-xs-6 col-sm-6 menu-mobile');
        //$header_menu_wrapper = apply_filters('header_menu_wrapper_class', 'col-xs-12 col-sm-12 header-menu-wrapper');
        //$mini_header_logo = apply_filters('header_logo', TEMPLATE_DIRECTORY_URI . '/assets/images/logo.png');
        //$logo_class_home = apply_filters('logo_class_home', 'navbar-site-logo');
        $home_url = esc_url(apply_filters('logo_home_url', home_url('/')));
        $alt_logo_header = apply_filters('alt_logo_header', get_bloginfo('name'));
        $img_logo_path = apply_filters('default_logo_site', TEMPLATE_DIRECTORY_URI . '/assets/images/horizontal-logo.png');
        ?>
        <div class="row header-container">
            
            <div class="menu-button">
                <span class="bar-item item1"></span>
                <span class="bar-item item2"></span>
                <span class="bar-item item3"></span>
            </div>
            
            <div class="<?php echo  $logo_class; ?>">
                <a id="logo_link" class="logo-link" href="<?php echo $home_url; ?>">
                    <img src="<?php echo $img_logo_path; ?>" class="img-responsive" alt="<?php echo $alt_logo_header; ?>" />
                </a>
            </div>
            <div class="<?php echo  $header_menu_class; ?>">
                <?php
                wp_nav_menu(array(
                    'menu' => 'Topbar Menu',
                    'theme_location' => 'primary-header-menu',
                    'menu_class' => 'header_toplinks list-unstyled',
                    'container' => 'ul',
                ));
                ?>
            </div>
            <div class="search-box">
                    <button type="button" class="toggle_search" data-toggle="modal" ></button>
            </div>
            <?php
                    // load search tenmpate here
                    ob_start();
                    $search_template = apply_filters('search_box_template' , 'include/templates/search_box.php');
                    include(locate_template($search_template));
                    $search_box_output = ob_get_clean();
                    echo $search_box_output;
                ?>
        </div>
    </div>
</header>