
$(function () {
    if($('.banner .swiper-container').length){
        new Swiper('.banner .swiper-container', {
            autoplay: true,//可选选项，自动滑动
            loop:true,
            pagination: {
                el: '.swiper-pagination',
                clickable: true,
            }
        });
    }
    $(document).find('.module-style-5 .swiper-container').each(function () {
        var id = $(this).attr('id');
        new Swiper('#' + id, {
            navigation: {
                nextEl: '.swiper-button-next',
                prevEl: '.swiper-button-prev',
            },
        });
    });

    $(document).find('.module-style-6 .swiper-container').each(function () {
        var id = $(this).attr('id');
        new Swiper('#' + id, {
            slidesPerView: 4,
            navigation: {
                nextEl: '.swiper-button-next',
                prevEl: '.swiper-button-prev',
            },
        });
    });

    $(document).find('.module-style-7 .swiper-container').each(function () {
        var id = $(this).attr('id');
        new Swiper('#' + id, {
            slidesPerView: 5,
            spaceBetween: 5,
            navigation: {
                nextEl: '.swiper-button-next',
                prevEl: '.swiper-button-prev',
            },
        });
    });

    $(document).on('click','.nav-item', function(event,index){
        var i = $(event.currentTarget).index();
        $(event.currentTarget).addClass('active').siblings().removeClass('active');
        $(event.currentTarget).parents('.module').first().find('.tab-content').children('.tab-item').eq(i).addClass('active').siblings().removeClass('active');
    });


    var scrollEnable = true;
    $(document).scroll(function() {
        if( scrollEnable ){
            $(".container .component").each(function (idx, ele) {
                // 2.1获取网页滚动的距离
                var $winOffset = $(window).scrollTop();
                // 获取网页高度
                var $winHeight = $(window).height();
                // 2.2.1获得当前楼层距离顶部距离
                var $floorOffset = $(ele).offset().top;
                // 2.2.2获取当前楼层高度
                var $floorHeight = $(ele).height();
                // 2.2.3判断滚动出去的距离是否大于当前楼层
                var id = $(ele).attr('id');
                if($winOffset >= $floorOffset){
                    if( $('.elevator-item[data-id=' + id + ']').length ){
                        $('.elevator-item[data-id=' + id + ']').addClass('active').siblings().removeClass('active');
                    }
                }else{
                    $('.elevator-item[data-id=' + id + ']').removeClass('active');
                }
            });
        }

    });


    $(document).on('click','#scrollTop',function () {
        $("html,body").animate({
            scrollTop: 0
        }, 500);
    });

    $('.elevator .elevator-item').click(function () {
        if(!$(this).hasClass('active')){
            $(this).addClass('active').siblings().removeClass('active');
            scrollEnable = false;
            $("html,body").animate({scrollTop: $( '#' + $(this).data('id')).offset().top + 2}, 1000,function () {
                scrollEnable = true;
            });
        }
    });
})
