jQuery(document).ready(function ($ = jQuery) {
    // Toggle header open/close
    $('.header-button').on('click', function () {
        $('.header').toggleClass('open');
    });
});

function isMobile() {
    return ('ontouchstart' in document.documentElement);
}


