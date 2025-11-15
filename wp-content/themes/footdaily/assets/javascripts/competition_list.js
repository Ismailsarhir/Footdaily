$ = jQuery;
$(document).ready(function($){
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
});