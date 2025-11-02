$ = jQuery;
$(document).ready(function($) {
    // Toggle header open/close
    $('.header-button').on('click', function () {
        $('.header').toggleClass('open');
    });
});