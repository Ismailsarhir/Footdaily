
jQuery(document).ready(function ($ = jQuery) {
    if (!isMobile()) {
        var $sidebar = $("#sidebar"),
            $sidebare_widgets = $(".sidebare-widgets"),
            $home_sections_height = $(".home-categories-sections").height(),
            $sidebar_height = $sidebare_widgets.height(),
            $window = $(window),
            $page_content = $('.page-content'),
            offset = $sidebar.offset();
        if( $page_content.height() > $sidebar.height() ){
            $window.scroll(function () {
                var $limit = $('#footer').offset().top - $sidebar_height - 20;
                if ($limit < $window.scrollTop()) {
                    var $diff = $limit - $window.scrollTop();
                    $sidebare_widgets.css('top', $diff);
                } else if ($window.scrollTop() > offset.top) {
                    $sidebare_widgets.css('position', 'fixed');
                    $sidebare_widgets.css('top', '5px');
                }
                else {
                    $sidebare_widgets.css('position', 'absolute');
                    $sidebare_widgets.css('top', '0px');
                }
            });
        }
    }


    if(isMobile()){
        $('.header .menu-button').on('click' , function(e){
            var isMenuOpen;
            $(this).toggleClass('active');
            $('.header .header-menu').toggleClass('active');
            isMenuOpen = $(this).hasClass('active'); 
            if(isMenuOpen){
                $('body').addClass('remove-scroll');
                //black-shadow
            }else{
                $('body').removeClass('remove-scroll');
            }
        });
    }
    
    var $search_box_dialog = $('.header .search-box-dialog') ,
        $closeSearchBox = $('.header .search-box-dialog .close') ,
        $black_shadow = $('.black-shadow'),
        $body = $('body');
    
    $('.header .search-box button').on('click' , function(e){
        var $isMenuOpen = $('.header .header-menu').hasClass('active');
        var $isSearchBoxOpen = $search_box_dialog.hasClass('active');
        if($isMenuOpen){
            $('.header .menu-button').click();
        }
        if($isSearchBoxOpen){
            $search_box_dialog.removeClass('active');
            $body.removeClass("remove-scroll");
            $black_shadow.removeClass("active");
        }else{
            $search_box_dialog.addClass('active');
            $('body').addClass("remove-scroll");
            $black_shadow.addClass("active");
        }
    });
    $closeSearchBox.on('click',function(e){
        $search_box_dialog.removeClass("active");
        $body.removeClass("remove-scroll");
        $black_shadow.removeClass("active");
    });
});

function isMobile() {
    return ('ontouchstart' in document.documentElement);
}


