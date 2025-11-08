$ = jQuery;
$(document).ready(function($) {
    // Toggle header open/close
    $('.header-button').on('click', function () {
        $('.header').toggleClass('open');
    });

    matches_local_times();
});

function convert_to_local_time(utcTime){
    const localTime = new Date(utcTime);
    return localTime.toLocaleString();
}

function matches_local_times() {
    $('.match-date[data-utcdate]').each(function() {
        var $el = $(this);
        var localDate = new Date(convert_to_local_time($el.data('utcdate')));
        var hours = localDate.getHours().toString().padStart(2, '0');
        var minutes = localDate.getMinutes().toString().padStart(2, '0');
        $el.text(hours + ':' + minutes);
    });
}