$ = jQuery;
$(document).ready(function ($) {
    $('.archive-team-status h2').on('click', function () {

        $('.archive-team-status h2').removeClass('active');
        $(this).addClass('active');

        if ($(this).hasClass('archive-team-status-timed')) {
            $('.archive-team-match-timed').addClass('active');
            $('.archive-team-match-finished').removeClass('active');
        } else {
            $('.archive-team-match-finished').addClass('active');
            $('.archive-team-match-timed').removeClass('active');
        }
    });
});