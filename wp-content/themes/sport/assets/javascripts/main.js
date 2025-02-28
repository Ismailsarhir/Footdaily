
jQuery(document).ready(function ($ = jQuery) {
    if (!isMobile()) {
        var sidebar = $(".sidebar");
        var footer = $("footer");
        var offset = sidebar.offset();
        var marginTop = -150; 
        var sidebareWidgets = $(".sidebare-widgets");

        // Function to update the sidebar position on scroll
        function updateSidebarPosition() {
            var scrollTop = $(window).scrollTop();
            var footerTop = footer.offset().top;
            var sidebarHeight = sidebareWidgets.outerHeight();
            var windowHeight = $(window).height();

            if (scrollTop > offset.top - marginTop) {
                if (scrollTop + sidebarHeight < footerTop) {
                    sidebareWidgets.addClass("sticky").removeClass("bottom");
                } else {
                    var visibleHeight = (scrollTop + sidebarHeight) - footerTop;
                    sidebareWidgets.removeClass("sticky").addClass("bottom").css("bottom", visibleHeight + "px");
                }
            } else {
                sidebareWidgets.removeClass("sticky").removeClass("bottom");
            }
        }

        // Call the updateSidebarPosition function on page load
        updateSidebarPosition();

        // Call the updateSidebarPosition function on scroll
        $(window).scroll(function () {
            updateSidebarPosition();
        });
    }


    if (isMobile()) {
        $('.header .menu-button').on('click', function (e) {
            var isMenuOpen;
            $(this).toggleClass('active');
            $('.header .header-menu').toggleClass('active');
            isMenuOpen = $(this).hasClass('active');
            if (isMenuOpen) {
                $('body').addClass('remove-scroll');
                //black-shadow
            } else {
                $('body').removeClass('remove-scroll');
            }
        });
    }

    var $search_box_dialog = $('.header .search-box-dialog'),
        $closeSearchBox = $('.header .search-box-dialog .close'),
        $black_shadow = $('.black-shadow'),
        $body = $('body');

    $('.header .search-box button').on('click', function (e) {
        var $isMenuOpen = $('.header .header-menu').hasClass('active');
        var $isSearchBoxOpen = $search_box_dialog.hasClass('active');
        if ($isMenuOpen) {
            $('.header .menu-button').click();
        }
        if ($isSearchBoxOpen) {
            $search_box_dialog.removeClass('active');
            $body.removeClass("remove-scroll");
            $black_shadow.removeClass("active");
        } else {
            $search_box_dialog.addClass('active');
            $('body').addClass("remove-scroll");
            $black_shadow.addClass("active");
        }
    });
    $closeSearchBox.on('click', function (e) {
        $search_box_dialog.removeClass("active");
        $body.removeClass("remove-scroll");
        $black_shadow.removeClass("active");
    });
});

function isMobile() {
    return ('ontouchstart' in document.documentElement);
}


