jQuery(document).ready(function($){

    if($('.e-banner-wrapper .swiper-container').length > 0){
        var ebannerSliderr = new Swiper('.e-banner-wrapper .swiper-container', {
            autoHeight: false,
            autoplay: true,
            loop: true,
            spaceBetween: 0,
            centeredSlides: false,
            speed: 1500,
            autoplay: {
                delay: 5000,
            },
            keyboard: {
                enabled: true,
            },
            navigation: {
                nextEl: '.swiper-button-next',
                prevEl: '.swiper-button-prev',
            },
            pagination: {
                el: '.swiper-pagination',
                clickable: true,
            },
        });
    }

})