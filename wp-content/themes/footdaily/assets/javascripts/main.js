$ = jQuery;
$(document).ready(function($) {
    // Toggle header open/close
    $('.header-button').on('click', function () {
        $('.header').toggleClass('open');
    });
    $('.marquee-track').slick({
        autoplay: true,
        autoplaySpeed: 0,
        speed: 2500,
        cssEase: 'linear',
        infinite: true,
        arrows: false,
        dots: false,
        variableWidth: true
    });
    matches_local_times();
});

function convert_to_local_time(utcTime){
    if (!utcTime) return null;
    try {
        const localTime = new Date(utcTime);
        if (isNaN(localTime.getTime())) return null;
        return localTime;
    } catch (e) {
        console.error('Error converting UTC time:', e, utcTime);
        return null;
    }
}

function matches_local_times() {
    $('.match-date[data-utcdate]').each(function() {
        var $el = $(this);
        var utcDateStr = $el.data('utcdate');
        if (!utcDateStr) return;
        
        var localDate = convert_to_local_time(utcDateStr);
        if (!localDate || isNaN(localDate.getTime())) {
            console.error('Invalid date for match:', utcDateStr);
            return;
        }
        
        var hours = localDate.getHours().toString().padStart(2, '0');
        var minutes = localDate.getMinutes().toString().padStart(2, '0');
        $el.text(hours + ':' + minutes);
    });
}