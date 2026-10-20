//说明：paths是插件的实际位置，shim是为了使jquery插件兼容requireJS语法
require.config({
    paths: {
        "select2": "../../common/js/plugins/jquery.select2.min",
        "bxslider": "../../common/js/plugins/jquery.bxslider.min",
        "carousel": "../../common/js/plugins/jquery.owl.carousel.min",
        "countdown": "../../common/js/plugins/jquery.countdown.min",
        "actual": "../../common/js/plugins/jquery.actual.min",
        "fancybox": "../../common/js/plugins/jquery.fancybox",
        "elevatezoom": "../../common/js/plugins/jquery.elevatezoom",
        "pjax": "../../common/js/plugins/jquery.pjax",
        "jquery.ladda": "../../common/js/plugins/jquery.ladda",
        "ladda": "../../common/js/ladda",
        "spin": "../../common/js/spin",
        "lazyload": "../../common/js/plugins/jquery.lazyload",
        "cookie": "../../common/js/plugins/jquery.cookie",
        "doT": "../../common/js/doT",
        "icheck": "../../common/js/plugins/icheck/icheck.min",
        "citypicker.data": "../../common/js/plugins/citypicker/city-picker.data.min",
        "citypicker": "../../common/js/plugins/citypicker/city-picker.min",
        "dialog": "../../common/js/plugins/jquery.dialog",

        "jquery": "../../common/js/jquery-1.12.4.min",
        "jquery-ui": "../../common/js/jquery-ui.min",
        "zepto": "../../common/js/zepto",
        "jqueryext": "../../common/js/jquery-ext-re",
        "bootstrap": "../../common/js/bootstrap.min",
        "easing": "../../common/js/easing/EasePack.min",
        "TweenLite": "../../common/js/TweenLite.min",
        "TweenMax": "../../common/js/TweenMax.min",
        "jquery.hoverIntent": "../../common/js/plugins/jquery.hoverIntent",
        "text": "./text"  //用于requirejs导入html类型的依赖
    },
    shim: {                     //引入没有使用requirejs模块写法的类库。backbone依赖underscore
        'underscore': {
            exports: '_'
        },
        'jquery': {
            exports: '$'
        },
        'zepto': {
            exports: '$'
        },
        'backbone': {
            deps: ['underscore', 'jquery'],
            exports: 'Backbone'
        },

        'jqueryext' : ["jquery", "cookie", 'config'],
        'bootstrap' : ["jquery"],
        'elevatezoom' : ["jquery"],
        'carousel' : ["jquery"],
        'fancybox' : ["jquery"],
        'jquery.hoverIntent': ['jquery'],
        'pjax': ['jquery'],
        'dialog': ['jquery'],
        'lazyload': ['jquery'],
        'cookie': ['jquery'],
        'cart-side': ['jquery'],
        'icheck': ['jquery'],
        'citypicker': ['jquery', 'citypicker.data'],
        'cart': ['jqueryext', 'doT', 'icheck', 'theme-script'],

        'theme-script': ['jquery', 'config', 'jqueryext', "bootstrap", "select2", "bxslider", "carousel", "countdown", "actual", "fancybox", "elevatezoom", 'jquery-ui', 'jquery.ladda', 'pjax', 'lazyload', 'citypicker.data', 'citypicker', 'dialog', 'TweenMax']
    }
});

// Start the main app logic.
//requirejs(['jquery', 'config', 'theme-script'], function($, config, public) {
requirejs(['jquery', 'config'], function($, config, public) {

});

define(['jquery', 'cart'], function ($){

});
/*
(function (factory) {
    if (typeof define === 'function' && define.amd) {
        // AMD
        define(['jquery'], factory);
    } else if (typeof exports === 'object') {
        // CommonJS
        factory(require('jquery'));
    } else {
        // Browser globals
        factory(jQuery);
    }
}(function ($) {

}));
*/
