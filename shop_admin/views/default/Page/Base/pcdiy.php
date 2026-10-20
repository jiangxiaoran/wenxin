<?php if (!defined('ROOT_PATH')) exit('No Permission');
$assetUrl = Zero_Registry::get('base_url') . '/shop_admin/static/src/default/layoutit';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Title</title>
    <link rel="stylesheet" href="//code.jquery.com/ui/1.12.1/themes/smoothness/jquery-ui.css">
    <link rel="stylesheet" type="text/css" href="/shop_admin/static/src/default/layoutit/jquery-ui/jquery-ui.css">
    <link rel="stylesheet" type="text/css" href="/shop_admin/static/src/default/layoutit/switchery/dist/switchery.css">
    <link rel="stylesheet" type="text/css" href="/shop_admin/static/src/default/layoutit/jquery-treegrid/css/jquery.treegrid.css">
    <link rel="stylesheet" type="text/css" href="/shop_admin/static/src/default/layoutit/swiper/swiper-bundle.css">
    <link rel="stylesheet" type="text/css" href="/shop_admin/static/src/default/layoutit/pickr/dist/themes/monolith.min.css">
    <link rel="stylesheet" type="text/css" href="/shop_admin/static/src/default/layoutit/select2/css/select2.min.css">
    <link rel="stylesheet" type="text/css" href="/shop_admin/static/src/default/layoutit/css/normal.css">
    <link rel="stylesheet" type="text/css" href="/shop_admin/static/src/default/layoutit/css/page.css?id=<?=rand(0,10000000000)?>">
    <link rel="stylesheet" type="text/css" href="/shop_admin/static/src/default/layoutit/css/web.css?id=<?=rand(0,10000000000)?>">
    <link rel="stylesheet" type="text/css" href="/shop_admin/static/src/default/layoutit/css/module.css?id=<?=rand(0,10000000000)?>">
    <script src="https://cdn.jsdelivr.net/npm/vue@2.6.14"></script>
    <script type="text/javascript">
        window.SYS = {};
        SYS.VER = '<?=VER?>';
        SYS.DEBUG = <?=intval(DEBUG)?>;
        SYS.CONFIG = {
            account_url: '<?=Zero_Registry::get('base_url')?>/account.php',
            admin_url: '<?=Zero_Registry::get('base_url')?>/administrator.php',
            base_url: '<?=Zero_Registry::get('base_url')?>',
            index_url: "<?=Zero_Registry::get('url')?>",
            index_page: '<?=Zero_Registry::get('index_page')?>',
            static_url: '<?=Zero_Registry::get('static_url')?>'
        };

        var SYSTEM = SYSTEM || {};
        SYSTEM.skin = 'green';
        var page_id = <?=i('page_id')?>;
        var baseUrl = SYS.CONFIG.base_url;
        var assetUrl = SYS.CONFIG.base_url + '/shop_admin/static/src/default/layoutit';
        var data = <?=json_encode($data)?>;
        var pageData = data.data.length ? data.data : null;
        var banner = data.banner;
        var navs = data.navs;
        var categorys = data.categorys;
    </script>
</head>
<body class="edit">
    <div id="app" :class="env == 'dev' ? 'dev' : 'prod'" v-cloak>
        <header class="header header-fixed">
            <div class="header-inner">
                <div class="logo">
                    <img src="<?=$assetUrl?>/img/favicon.png">
                    <span>可视化布局</span>
                </div>
                <div class="tool-nav">
                    <div class="tool-item" title="编辑" :class="{active:env == 'dev'}" @click="changeEnv('dev')">
                        <img src="<?=$assetUrl?>/img/top_edit.png"/>
                    </div>
                    <a class="tool-item" title="预览" target="_blank" href="https://www.hytong.com/?ctl=Index&met=diypage&pageid=<?=i('page_id')?>">
                        <img src="<?=$assetUrl?>/img/view.png"/>
                    </a>

                    <div class="tool-item" title="上一步" :class="{disabled:historyStep == 0}" @click="prevStep()">
                        <svg t="1627442324610" class="icon" viewBox="0 0 1024 1024" version="1.1" xmlns="http://www.w3.org/2000/svg" p-id="1694" width="20" height="20"><path d="M967.111111 967.111111h-113.777778v-113.777778c0-221.866667-176.355556-398.222222-398.222222-398.222222H113.777778V341.333333h341.333333c284.444444 0 512 227.555556 512 512v113.777778z" fill="#333333" p-id="1695"></path><path d="M409.6 762.311111L51.2 398.222222 409.6 39.822222l85.333333 79.644445-284.444444 278.755555 284.444444 284.444445z" fill="#333333" p-id="1696"></path></svg>
                    </div>
                    <div class="tool-item" title="下一步" :class="{disabled:historyStep == history.length - 1}" @click="nextStep()">
                        <svg t="1627442402804" class="icon" viewBox="0 0 1024 1024" version="1.1" xmlns="http://www.w3.org/2000/svg" p-id="2566" width="20" height="20"><path d="M170.666667 967.111111H56.888889v-113.777778c0-284.444444 227.555556-512 512-512h341.333333v113.777778h-341.333333c-221.866667 0-398.222222 176.355556-398.222222 398.222222v113.777778z" fill="#333333" p-id="2567"></path><path d="M614.4 762.311111L529.066667 682.666667l284.444444-284.444445-284.444444-278.755555L614.4 39.822222 972.8 398.222222z" fill="#333333" p-id="2568"></path></svg>
                    </div>
                </div>
                <div class="btn-wrap">
                    <span class="btn btn-light" @click="savePage()">保存</span>
                    <span class="btn btn-dark">下载</span>
                </div>
            </div>
        </header>
        <div class="main">
            <div class="web-page">
                <div id="banner" class="banner">
                    <tree-item
                        @set-style="setStyle"
                        @set-properties="setProperties"
                        @show-toolbar="showToolBar"
                        @hide-toolbar="hideToolBar"
                        @show-above="showAbove"
                        @remove-element="removeElement"
                        @show-resize="showResize"
                        @add-item="addItem"
                        :item="banner"
                        :parent="{}"
                        :toolbar="{item:banner,class:'',drag:false,edit:true,remove:false,above:false,resize:true}"
                    >
                    </tree-item>
                </div>
                <div id="container" class="container">
                    <tree-item
                        @set-style="setStyle"
                        @set-properties="setProperties"
                        @show-toolbar="showToolBar"
                        @hide-toolbar="hideToolBar"
                        @show-above="showAbove"
                        @remove-element="removeElement"
                        @show-resize="showResize"
                        @add-item="addItem"
                        :item="item"
                        :parent="{}"
                        :toolbar="{item:item,class:'',drag:false,edit:true,remove:false,above:false,resize:false}"
                        :key="item.id"
                        v-for="item in pageData"
                    >
                    </tree-item>
                </div>
            </div>
        </div>
        <div class="footer">
            <span>Powered by</span>
            <span>上海讯有</span>
        </div>
        <div class="aside aside-fixed">
            <div class="aside-item" @click="tabIndex = 0">
                <div class="action-btn">
                    <svg t="1627375686866" class="icon icon-default" viewBox="0 0 1024 1024" version="1.1" xmlns="http://www.w3.org/2000/svg" p-id="4724" width="25" height="25"><path d="M63.99892 864.0027A95.99835 95.99835 0 0 0 159.9973 960.00108h475.447977a95.99835 95.99835 0 0 0 95.99835-95.99835v-135.355714a31.99946 31.99946 0 0 1 53.3111-23.871597 105.150226 105.150226 0 1 0 0-156.797354 31.99946 31.99946 0 0 1-53.3111-23.807598V358.554723a95.99835 95.99835 0 0 0-95.99835-95.99835H499.959563a31.99946 31.99946 0 0 1-23.871597-53.3111 105.150226 105.150226 0 1 0-156.797354 0 31.99946 31.99946 0 0 1-23.807598 53.3111H159.9973a95.99835 95.99835 0 0 0-95.99835 95.99835v79.358661a169.149146 169.149146 0 1 1 0 316.794654V864.0027z m731.443657 0a159.9973 159.9973 0 0 1-159.9973 159.9973H159.9973A159.9973 159.9973 0 0 1 0 864.0027v-135.355714a31.99946 31.99946 0 0 1 53.3111-23.871597 105.150226 105.150226 0 1 0 0-156.797354A31.99946 31.99946 0 0 1 0 524.168435V358.554723a159.9973 159.9973 0 0 1 159.9973-159.9973h79.358661a169.149146 169.149146 0 1 1 316.794654 0h79.294662a159.9973 159.9973 0 0 1 159.9973 159.9973v79.358661a169.149146 169.149146 0 1 1 0 316.794654V864.0027z" p-id="4725" fill="#262626"></path></svg>
                    <svg t="1627375686866" class="icon icon-white" viewBox="0 0 1024 1024" version="1.1" xmlns="http://www.w3.org/2000/svg" p-id="4724" width="25" height="25"><path d="M63.99892 864.0027A95.99835 95.99835 0 0 0 159.9973 960.00108h475.447977a95.99835 95.99835 0 0 0 95.99835-95.99835v-135.355714a31.99946 31.99946 0 0 1 53.3111-23.871597 105.150226 105.150226 0 1 0 0-156.797354 31.99946 31.99946 0 0 1-53.3111-23.807598V358.554723a95.99835 95.99835 0 0 0-95.99835-95.99835H499.959563a31.99946 31.99946 0 0 1-23.871597-53.3111 105.150226 105.150226 0 1 0-156.797354 0 31.99946 31.99946 0 0 1-23.807598 53.3111H159.9973a95.99835 95.99835 0 0 0-95.99835 95.99835v79.358661a169.149146 169.149146 0 1 1 0 316.794654V864.0027z m731.443657 0a159.9973 159.9973 0 0 1-159.9973 159.9973H159.9973A159.9973 159.9973 0 0 1 0 864.0027v-135.355714a31.99946 31.99946 0 0 1 53.3111-23.871597 105.150226 105.150226 0 1 0 0-156.797354A31.99946 31.99946 0 0 1 0 524.168435V358.554723a159.9973 159.9973 0 0 1 159.9973-159.9973h79.358661a169.149146 169.149146 0 1 1 316.794654 0h79.294662a159.9973 159.9973 0 0 1 159.9973 159.9973v79.358661a169.149146 169.149146 0 1 1 0 316.794654V864.0027z" p-id="4725" fill="#ffffff"></path></svg>
                </div>
                <span>组件</span>
            </div>
            <div class="aside-item" @click="tabIndex = 1">
                <div class="action-btn">
                    <svg t="1627375655109" class="icon icon-default" viewBox="0 0 1024 1024" version="1.1" xmlns="http://www.w3.org/2000/svg" p-id="3771" width="25" height="25"><path d="M274.8 137c37.3 0 72.3 14.5 98.6 35.9 26.3 26.3 35.9 61.4 35.9 98.6 0 37.3-14.5 72.3-35.9 98.6-26.3 26.3-61.4 35.9-98.6 35.9s-72.3-14.5-98.6-35.9c-26.3-26.3-35.9-61.4-35.9-98.6s14.5-72.3 35.9-98.6c26.3-26.4 61.4-35.9 98.6-35.9m0-72C158 65 63.3 159.7 63.3 276.5S158 358 274.8 358s211.5-94.7 211.5-211.5S391.6 65 274.8 65zM888.2 135.9v279.7H608.5V135.9h279.7m52-72H556.5c-11 0-20 9-20 20v353.7c0 11 9 20 20 20h353.7c11 0 20-9 20-20V83.9c0-11.1-9-20-20-20zM888.2 608.2v279.7H608.5V608.2h279.7m52-72H556.5c-11 0-20 9-20 20v353.7c0 11 9 20 20 20h353.7c11 0 20-9 20-20V556.2c0-11-9-20-20-20zM414.7 608.2v279.7H135V608.2h279.7m52-72H83c-11 0-20 9-20 20v353.7c0 11 9 20 20 20h353.7c11 0 20-9 20-20V556.2c0-11-9-20-20-20z" p-id="3772" fill="#262626"></path></svg>
                    <svg t="1627378517192" class="icon icon-white" viewBox="0 0 1024 1024" version="1.1" xmlns="http://www.w3.org/2000/svg" p-id="6006" width="25" height="25"><path d="M274.8 137c37.3 0 72.3 14.5 98.6 40.9 26.3 26.3 40.9 61.4 40.9 98.6 0 37.3-14.5 72.3-40.9 98.6-26.3 26.3-61.4 40.9-98.6 40.9s-72.3-14.5-98.6-40.9c-26.3-26.3-40.9-61.4-40.9-98.6s14.5-72.3 40.9-98.6c26.3-26.4 61.4-40.9 98.6-40.9m0-72C158 65 63.3 159.7 63.3 276.5S158 488 274.8 488s211.5-94.7 211.5-211.5S391.6 65 274.8 65zM888.2 135.9v279.7H608.5V135.9h279.7m52-72H556.5c-11 0-20 9-20 20v383.7c0 11 9 20 20 20h383.7c11 0 20-9 20-20V83.9c0-11.1-9-20-20-20zM888.2 608.2v279.7H608.5V608.2h279.7m52-72H556.5c-11 0-20 9-20 20v383.7c0 11 9 20 20 20h383.7c11 0 20-9 20-20V556.2c0-11-9-20-20-20zM414.7 608.2v279.7H135V608.2h279.7m52-72H83c-11 0-20 9-20 20v383.7c0 11 9 20 20 20h383.7c11 0 20-9 20-20V556.2c0-11-9-20-20-20z" p-id="6007" fill="#ffffff"></path></svg>
                </div>
                <span>模块</span>
            </div>
            <div class="aside-item" @click="tabIndex = 2">
                <div class="action-btn">
                    <svg t="1627454470285" class="icon icon-default" viewBox="0 0 1024 1024" version="1.1" xmlns="http://www.w3.org/2000/svg" p-id="2971" width="25" height="25"><path d="M234.0864 65.8432L51.2 234.0352l168.2432 182.8864 563.2 607.0784 182.8352-160.9216zM124.3648 234.0352l102.4-87.7568 102.4 102.4-102.4 87.7568-102.4-102.4z m248.6784 599.808l-29.2352 65.8432-65.8432 7.3216 51.2 43.8784L314.5216 1024l58.5216-29.2352L431.5648 1024l-7.3216-73.1648 43.8784-51.2-65.8432-7.3216-29.2352-58.5216z m-226.7648-299.8784l-43.8784 102.4-102.4 14.6432 73.1648 73.1648-14.6432 109.7216 87.7568-51.2 87.7568 51.2-14.6432-109.7216 73.1648-73.1648-102.4-14.6432zM819.2 0l-58.5216 131.6352L621.7216 153.6l102.4 102.4-21.9648 146.2784 124.3648-73.1648 124.3648 73.1648L928.9216 256 1024 153.6l-138.9568-21.9648L819.2 0z" p-id="2972" fill="#262626"></path></svg>
                    <svg t="1627454470285" class="icon icon-white" viewBox="0 0 1024 1024" version="1.1" xmlns="http://www.w3.org/2000/svg" p-id="2971" width="25" height="25"><path d="M234.0864 65.8432L51.2 234.0352l168.2432 182.8864 563.2 607.0784 182.8352-160.9216zM124.3648 234.0352l102.4-87.7568 102.4 102.4-102.4 87.7568-102.4-102.4z m248.6784 599.808l-29.2352 65.8432-65.8432 7.3216 51.2 43.8784L314.5216 1024l58.5216-29.2352L431.5648 1024l-7.3216-73.1648 43.8784-51.2-65.8432-7.3216-29.2352-58.5216z m-226.7648-299.8784l-43.8784 102.4-102.4 14.6432 73.1648 73.1648-14.6432 109.7216 87.7568-51.2 87.7568 51.2-14.6432-109.7216 73.1648-73.1648-102.4-14.6432zM819.2 0l-58.5216 131.6352L621.7216 153.6l102.4 102.4-21.9648 146.2784 124.3648-73.1648 124.3648 73.1648L928.9216 256 1024 153.6l-138.9568-21.9648L819.2 0z" p-id="2972" fill="#ffffff"></path></svg>
                </div>
                <span>样式</span>
            </div>
            <div class="aside-item" @click="tabIndex = 3">
                <div class="action-btn">
                    <svg t="1627375535472" class="icon icon-default" viewBox="0 0 1024 1024" version="1.1" xmlns="http://www.w3.org/2000/svg" p-id="1216" width="25" height="25"><path d="M914.5 653.5c-5.5 0-11 1.1-16 3.3l-0.2 0.1h-0.2L510.2 822.2 122.2 657h-0.2l-0.2-0.1c-5-2.1-10.3-3.3-16-3.3-23.1 0-41.8 19.3-41.8 43.1 0 18 10.7 33.3 25.8 39.8l353.9 172.1 0.4 0.1c10.2 4.4 21.8 4.4 32 0l0.2-0.1c0.1 0 0.1-0.1 0.2-0.1l353.9-172.1c15.1-6.5 25.8-21.8 25.8-39.8 0.1-23.8-18.6-43.1-41.7-43.1z m0-186.5c-7.9-0.2-16 3.2-16 3.2L510.2 635.6 121.8 470.2s-10.3-3.2-16-3.2C82.7 467 64 356.2 64 510c0 17.9 10.7 33.3 25.8 39.7l353.9 172c0.1 0 0.1 0.1 0.2 0.1l0.1 0.1c5 2.1 10.3 3.3 16 3.3 5.7 0 11.1-1.2 16-3.3l0.2-0.1c0.1 0 0.1 0 0.2-0.1l353.9-172c15.1-6.4 25.8-21.8 25.9-39.7 0.1-23.8-18.6-43-41.7-43zM89.8 363.2l353.9 172.1c0.1 0 0.1 0 0.2 0.1l0.1 0.1c5 2.1 10.3 3.2 16 3.2 5.5 0 10.9-1.1 16-3.2l0.2-0.1 0.2-0.1 353.9-172c15.1-6.5 25.8-21.8 25.9-39.7 0-18-10.7-33.3-25.8-39.8L526.5 111.6c-0.1 0-0.1 0-0.2-0.1l-0.2-0.1c-10.2-4.4-21.8-4.4-32 0l-0.1 0.1L89.8 283.7C74.7 290.1 64 305.5 64 323.5c0 17.9 10.7 33.2 25.8 39.7z" p-id="1217" fill="#262626"></path></svg>
                    <svg t="1627378420142" class="icon icon-white" viewBox="0 0 1024 1024" version="1.1" xmlns="http://www.w3.org/2000/svg" p-id="4977" width="25" height="25"><path d="M914.5 653.5c-5.5 0-11 1.1-16 3.3l-0.2 0.1h-0.2L510.2 822.2 122.2 657h-0.2l-0.2-0.1c-5-2.1-10.3-3.3-16-3.3-23.1 0-41.8 19.3-41.8 43.1 0 18 10.7 33.3 25.8 39.8l403.9 172.1 0.4 0.1c10.2 4.4 21.8 4.4 32 0l0.2-0.1c0.1 0 0.1-0.1 0.2-0.1l403.9-172.1c15.1-6.5 25.8-21.8 25.8-39.8 0.1-23.8-18.6-43.1-41.7-43.1z m0-186.5c-7.9-0.2-16 3.2-16 3.2L510.2 635.6 121.8 470.2s-10.3-3.2-16-3.2C82.7 467 64 486.2 64 510c0 17.9 10.7 33.3 25.8 39.7l403.9 172c0.1 0 0.1 0.1 0.2 0.1l0.1 0.1c5 2.1 10.3 3.3 16 3.3 5.7 0 11.1-1.2 16-3.3l0.2-0.1c0.1 0 0.1 0 0.2-0.1l403.9-172c15.1-6.4 25.8-21.8 25.9-39.7 0.1-23.8-18.6-43-41.7-43zM89.8 363.2l403.9 172.1c0.1 0 0.1 0 0.2 0.1l0.1 0.1c5 2.1 10.3 3.2 16 3.2 5.5 0 10.9-1.1 16-3.2l0.2-0.1 0.2-0.1 403.9-172c15.1-6.5 25.8-21.8 25.9-39.7 0-18-10.7-33.3-25.8-39.8L526.5 111.6c-0.1 0-0.1 0-0.2-0.1l-0.2-0.1c-10.2-4.4-21.8-4.4-32 0l-0.1 0.1L89.8 283.7C74.7 290.1 64 305.5 64 323.5c0 17.9 10.7 33.2 25.8 39.7z" p-id="4978" fill="#ffffff"></path></svg>
                </div>
                <span>布局</span>
            </div>
        </div>
        <div class="drawer drawer-fixed" :class="{show:tabIndex != -1}">
            <div class="drawer-mask"></div>
            <div class="drawer-header">
                <a href="javascript:;" class="drag">
                    <svg t="1627464419159" class="icon" viewBox="0 0 1024 1024" version="1.1" xmlns="http://www.w3.org/2000/svg" p-id="1076" width="16" height="16"><path d="M1020.928353 527.024211a39.408053 39.408053 0 0 0 3.056594-15.047455c0-5.247922-1.095664-10.342246-3.056594-15.124255a38.445507 38.445507 0 0 0-8.463234-12.620612l-162.542218-162.547338c-15.277852-15.282972-40.042923-15.282972-55.407814 0-15.277852 15.359771-15.277852 40.129962 0 55.412934l95.691374 95.691374h-339.031109V133.665592l95.691374 95.691375a39.044538 39.044538 0 0 0 27.668068 11.443029c10.029931 0 20.059861-3.839943 27.739747-11.443029 15.282972-15.359771 15.282972-40.124842 0-55.407815L539.655524 11.396694c-1.802213-1.879012-4.075459-2.739159-6.189988-4.147138-2.114528-1.413099-3.99354-3.215312-6.425504-4.234177a39.459252 39.459252 0 0 0-30.171711 0c-2.431964 1.018865-4.234177 2.815958-6.425504 4.229057-2.03773 1.413099-4.310976 2.273246-6.195107 4.152258L321.710611 173.949152c-15.282972 15.282972-15.282972 40.048043 0 55.407815a39.208376 39.208376 0 0 0 55.407815 0l95.691374-95.691375V472.788859H133.778692l95.609455-95.691374c15.359771-15.282972 15.359771-40.053163 0-55.412934-15.282972-15.282972-40.048043-15.282972-55.407815 0L11.525153 484.231889A37.273045 37.273045 0 0 0 3.051679 496.852501 38.368708 38.368708 0 0 0 0.000205 511.976756a37.989834 37.989834 0 0 0 3.056594 15.052575 37.58536 37.58536 0 0 0 8.463234 12.697411l162.460299 162.465419a39.029178 39.029178 0 0 0 27.744867 11.44303c10.03505 0 20.064981-3.763144 27.662948-11.44303 15.359771-15.282972 15.359771-40.124842 0-55.407814L133.783811 551.164652h339.031109v339.051588l-95.691374-95.619695a39.065018 39.065018 0 0 0-55.407815 0c-15.282972 15.282972-15.282972 40.048043 0 55.412934l162.4603 162.470539a39.438772 39.438772 0 0 0 12.851008 8.463234A37.887435 37.887435 0 0 0 511.992576 1023.999846c5.094324 0 10.188648-1.018865 14.888738-3.056594a38.629824 38.629824 0 0 0 12.851009-8.463234l162.542218-162.470539c15.282972-15.359771 15.282972-40.129962 0-55.412934-15.359771-15.359771-40.124842-15.359771-55.407815 0l-95.691374 95.619695v-339.051588h339.031109l-95.691374 95.619695c-15.277852 15.282972-15.277852 40.124842 0 55.407814a39.029178 39.029178 0 0 0 27.744866 11.44303c10.03505 0 20.064981-3.763144 27.662948-11.44303l162.542218-162.470539a38.773182 38.773182 0 0 0 8.463234-12.697411" fill="#ffffff" p-id="1077"></path></svg>
                </a>
                <a href="javascript:;" class="close" @click="tabIndex = -1">
                    <svg t="1627464487073" class="icon" viewBox="0 0 1024 1024" version="1.1" xmlns="http://www.w3.org/2000/svg" p-id="1954" width="16" height="16"><path d="M566.97558594 521.09667969L856.8828125 231.18945312c14.63378906-14.63378906 14.63378906-38.75976563 0-53.39355468l-1.58203125-1.58203125c-14.63378906-14.63378906-38.75976563-14.63378906-53.39355469 0L512 466.51660156 222.09277344 176.21386719c-14.63378906-14.63378906-38.75976563-14.63378906-53.39355469 0l-1.58203125 1.58203125c-15.02929688 14.63378906-15.02929688 38.75976563 0 53.39355469l289.90722656 289.90722656L167.1171875 811.00390625c-14.63378906 14.63378906-14.63378906 38.75976563 0 53.39355469l1.58203125 1.58203125c14.63378906 14.63378906 38.75976563 14.63378906 53.39355469 0L512 576.07226563 801.90722656 865.97949219c14.63378906 14.63378906 38.75976563 14.63378906 53.39355469 0l1.58203125-1.58203125c14.63378906-14.63378906 14.63378906-38.75976563 0-53.39355469L566.97558594 521.09667969z" fill="#ffffff" p-id="1955"></path></svg>
                </a>
            </div>
            <div class="drawer-body">
                <div class="drawer-content">
                    <div class="navbar">
                        <ul>
                            <li :class="{active:tabIndex == 0}" @click="tabIndex = 0">
                                <svg t="1627375686866" class="icon icon-default" viewBox="0 0 1024 1024" version="1.1" xmlns="http://www.w3.org/2000/svg" p-id="4724" width="20" height="20"><path d="M63.99892 864.0027A95.99835 95.99835 0 0 0 159.9973 960.00108h475.447977a95.99835 95.99835 0 0 0 95.99835-95.99835v-135.355714a31.99946 31.99946 0 0 1 53.3111-23.871597 105.150226 105.150226 0 1 0 0-156.797354 31.99946 31.99946 0 0 1-53.3111-23.807598V358.554723a95.99835 95.99835 0 0 0-95.99835-95.99835H499.959563a31.99946 31.99946 0 0 1-23.871597-53.3111 105.150226 105.150226 0 1 0-156.797354 0 31.99946 31.99946 0 0 1-23.807598 53.3111H159.9973a95.99835 95.99835 0 0 0-95.99835 95.99835v79.358661a169.149146 169.149146 0 1 1 0 316.794654V864.0027z m731.443657 0a159.9973 159.9973 0 0 1-159.9973 159.9973H159.9973A159.9973 159.9973 0 0 1 0 864.0027v-135.355714a31.99946 31.99946 0 0 1 53.3111-23.871597 105.150226 105.150226 0 1 0 0-156.797354A31.99946 31.99946 0 0 1 0 524.168435V358.554723a159.9973 159.9973 0 0 1 159.9973-159.9973h79.358661a169.149146 169.149146 0 1 1 316.794654 0h79.294662a159.9973 159.9973 0 0 1 159.9973 159.9973v79.358661a169.149146 169.149146 0 1 1 0 316.794654V864.0027z" p-id="4725" fill="#262626"></path></svg>
                                <svg t="1627375686866" class="icon icon-white" viewBox="0 0 1024 1024" version="1.1" xmlns="http://www.w3.org/2000/svg" p-id="4724" width="20" height="20"><path d="M63.99892 864.0027A95.99835 95.99835 0 0 0 159.9973 960.00108h475.447977a95.99835 95.99835 0 0 0 95.99835-95.99835v-135.355714a31.99946 31.99946 0 0 1 53.3111-23.871597 105.150226 105.150226 0 1 0 0-156.797354 31.99946 31.99946 0 0 1-53.3111-23.807598V358.554723a95.99835 95.99835 0 0 0-95.99835-95.99835H499.959563a31.99946 31.99946 0 0 1-23.871597-53.3111 105.150226 105.150226 0 1 0-156.797354 0 31.99946 31.99946 0 0 1-23.807598 53.3111H159.9973a95.99835 95.99835 0 0 0-95.99835 95.99835v79.358661a169.149146 169.149146 0 1 1 0 316.794654V864.0027z m731.443657 0a159.9973 159.9973 0 0 1-159.9973 159.9973H159.9973A159.9973 159.9973 0 0 1 0 864.0027v-135.355714a31.99946 31.99946 0 0 1 53.3111-23.871597 105.150226 105.150226 0 1 0 0-156.797354A31.99946 31.99946 0 0 1 0 524.168435V358.554723a159.9973 159.9973 0 0 1 159.9973-159.9973h79.358661a169.149146 169.149146 0 1 1 316.794654 0h79.294662a159.9973 159.9973 0 0 1 159.9973 159.9973v79.358661a169.149146 169.149146 0 1 1 0 316.794654V864.0027z" p-id="4725" fill="#ffffff"></path></svg>
                                <span>组件</span>
                            </li>
                            <li :class="{active:tabIndex == 1}" @click="tabIndex = 1">
                                <svg t="1627375655109" class="icon icon-default" viewBox="0 0 1024 1024" version="1.1" xmlns="http://www.w3.org/2000/svg" p-id="3771" width="20" height="20"><path d="M274.8 137c37.3 0 72.3 14.5 98.6 35.9 26.3 26.3 35.9 61.4 35.9 98.6 0 37.3-14.5 72.3-35.9 98.6-26.3 26.3-61.4 35.9-98.6 35.9s-72.3-14.5-98.6-35.9c-26.3-26.3-35.9-61.4-35.9-98.6s14.5-72.3 35.9-98.6c26.3-26.4 61.4-35.9 98.6-35.9m0-72C158 65 63.3 159.7 63.3 276.5S158 358 274.8 358s211.5-94.7 211.5-211.5S391.6 65 274.8 65zM888.2 135.9v279.7H608.5V135.9h279.7m52-72H556.5c-11 0-20 9-20 20v353.7c0 11 9 20 20 20h353.7c11 0 20-9 20-20V83.9c0-11.1-9-20-20-20zM888.2 608.2v279.7H608.5V608.2h279.7m52-72H556.5c-11 0-20 9-20 20v353.7c0 11 9 20 20 20h353.7c11 0 20-9 20-20V556.2c0-11-9-20-20-20zM414.7 608.2v279.7H135V608.2h279.7m52-72H83c-11 0-20 9-20 20v353.7c0 11 9 20 20 20h353.7c11 0 20-9 20-20V556.2c0-11-9-20-20-20z" p-id="3772" fill="#262626"></path></svg>
                                <svg t="1627378517192" class="icon icon-white" viewBox="0 0 1024 1024" version="1.1" xmlns="http://www.w3.org/2000/svg" p-id="6006" width="20" height="20"><path d="M274.8 137c37.3 0 72.3 14.5 98.6 40.9 26.3 26.3 40.9 61.4 40.9 98.6 0 37.3-14.5 72.3-40.9 98.6-26.3 26.3-61.4 40.9-98.6 40.9s-72.3-14.5-98.6-40.9c-26.3-26.3-40.9-61.4-40.9-98.6s14.5-72.3 40.9-98.6c26.3-26.4 61.4-40.9 98.6-40.9m0-72C158 65 63.3 159.7 63.3 276.5S158 488 274.8 488s211.5-94.7 211.5-211.5S391.6 65 274.8 65zM888.2 135.9v279.7H608.5V135.9h279.7m52-72H556.5c-11 0-20 9-20 20v383.7c0 11 9 20 20 20h383.7c11 0 20-9 20-20V83.9c0-11.1-9-20-20-20zM888.2 608.2v279.7H608.5V608.2h279.7m52-72H556.5c-11 0-20 9-20 20v383.7c0 11 9 20 20 20h383.7c11 0 20-9 20-20V556.2c0-11-9-20-20-20zM414.7 608.2v279.7H135V608.2h279.7m52-72H83c-11 0-20 9-20 20v383.7c0 11 9 20 20 20h383.7c11 0 20-9 20-20V556.2c0-11-9-20-20-20z" p-id="6007" fill="#ffffff"></path></svg>
                                <span>模块</span>
                            </li>
                            <li :class="{active:tabIndex == 2}" @click="tabIndex = 2">
                                <svg t="1627454470285" class="icon icon-default" viewBox="0 0 1024 1024" version="1.1" xmlns="http://www.w3.org/2000/svg" p-id="2971" width="20" height="20"><path d="M234.0864 65.8432L51.2 234.0352l168.2432 182.8864 563.2 607.0784 182.8352-160.9216zM124.3648 234.0352l102.4-87.7568 102.4 102.4-102.4 87.7568-102.4-102.4z m248.6784 599.808l-29.2352 65.8432-65.8432 7.3216 51.2 43.8784L314.5216 1024l58.5216-29.2352L431.5648 1024l-7.3216-73.1648 43.8784-51.2-65.8432-7.3216-29.2352-58.5216z m-226.7648-299.8784l-43.8784 102.4-102.4 14.6432 73.1648 73.1648-14.6432 109.7216 87.7568-51.2 87.7568 51.2-14.6432-109.7216 73.1648-73.1648-102.4-14.6432zM819.2 0l-58.5216 131.6352L621.7216 153.6l102.4 102.4-21.9648 146.2784 124.3648-73.1648 124.3648 73.1648L928.9216 256 1024 153.6l-138.9568-21.9648L819.2 0z" p-id="2972" fill="#262626"></path></svg>
                                <svg t="1627454470285" class="icon icon-white" viewBox="0 0 1024 1024" version="1.1" xmlns="http://www.w3.org/2000/svg" p-id="2971" width="20" height="20"><path d="M234.0864 65.8432L51.2 234.0352l168.2432 182.8864 563.2 607.0784 182.8352-160.9216zM124.3648 234.0352l102.4-87.7568 102.4 102.4-102.4 87.7568-102.4-102.4z m248.6784 599.808l-29.2352 65.8432-65.8432 7.3216 51.2 43.8784L314.5216 1024l58.5216-29.2352L431.5648 1024l-7.3216-73.1648 43.8784-51.2-65.8432-7.3216-29.2352-58.5216z m-226.7648-299.8784l-43.8784 102.4-102.4 14.6432 73.1648 73.1648-14.6432 109.7216 87.7568-51.2 87.7568 51.2-14.6432-109.7216 73.1648-73.1648-102.4-14.6432zM819.2 0l-58.5216 131.6352L621.7216 153.6l102.4 102.4-21.9648 146.2784 124.3648-73.1648 124.3648 73.1648L928.9216 256 1024 153.6l-138.9568-21.9648L819.2 0z" p-id="2972" fill="#ffffff"></path></svg>
                                <span>样式</span>
                            </li>
                            <li :class="{active:tabIndex == 3}" @click="tabIndex = 3">
                                <svg t="1627375535472" class="icon icon-default" viewBox="0 0 1024 1024" version="1.1" xmlns="http://www.w3.org/2000/svg" p-id="1216" width="20" height="20"><path d="M914.5 653.5c-5.5 0-11 1.1-16 3.3l-0.2 0.1h-0.2L510.2 822.2 122.2 657h-0.2l-0.2-0.1c-5-2.1-10.3-3.3-16-3.3-23.1 0-41.8 19.3-41.8 43.1 0 18 10.7 33.3 25.8 39.8l353.9 172.1 0.4 0.1c10.2 4.4 21.8 4.4 32 0l0.2-0.1c0.1 0 0.1-0.1 0.2-0.1l353.9-172.1c15.1-6.5 25.8-21.8 25.8-39.8 0.1-23.8-18.6-43.1-41.7-43.1z m0-186.5c-7.9-0.2-16 3.2-16 3.2L510.2 635.6 121.8 470.2s-10.3-3.2-16-3.2C82.7 467 64 356.2 64 510c0 17.9 10.7 33.3 25.8 39.7l353.9 172c0.1 0 0.1 0.1 0.2 0.1l0.1 0.1c5 2.1 10.3 3.3 16 3.3 5.7 0 11.1-1.2 16-3.3l0.2-0.1c0.1 0 0.1 0 0.2-0.1l353.9-172c15.1-6.4 25.8-21.8 25.9-39.7 0.1-23.8-18.6-43-41.7-43zM89.8 363.2l353.9 172.1c0.1 0 0.1 0 0.2 0.1l0.1 0.1c5 2.1 10.3 3.2 16 3.2 5.5 0 10.9-1.1 16-3.2l0.2-0.1 0.2-0.1 353.9-172c15.1-6.5 25.8-21.8 25.9-39.7 0-18-10.7-33.3-25.8-39.8L526.5 111.6c-0.1 0-0.1 0-0.2-0.1l-0.2-0.1c-10.2-4.4-21.8-4.4-32 0l-0.1 0.1L89.8 283.7C74.7 290.1 64 305.5 64 323.5c0 17.9 10.7 33.2 25.8 39.7z" p-id="1217" fill="#262626"></path></svg>
                                <svg t="1627378420142" class="icon icon-white" viewBox="0 0 1024 1024" version="1.1" xmlns="http://www.w3.org/2000/svg" p-id="4977" width="20" height="20"><path d="M914.5 653.5c-5.5 0-11 1.1-16 3.3l-0.2 0.1h-0.2L510.2 822.2 122.2 657h-0.2l-0.2-0.1c-5-2.1-10.3-3.3-16-3.3-23.1 0-41.8 19.3-41.8 43.1 0 18 10.7 33.3 25.8 39.8l403.9 172.1 0.4 0.1c10.2 4.4 21.8 4.4 32 0l0.2-0.1c0.1 0 0.1-0.1 0.2-0.1l403.9-172.1c15.1-6.5 25.8-21.8 25.8-39.8 0.1-23.8-18.6-43.1-41.7-43.1z m0-186.5c-7.9-0.2-16 3.2-16 3.2L510.2 635.6 121.8 470.2s-10.3-3.2-16-3.2C82.7 467 64 486.2 64 510c0 17.9 10.7 33.3 25.8 39.7l403.9 172c0.1 0 0.1 0.1 0.2 0.1l0.1 0.1c5 2.1 10.3 3.3 16 3.3 5.7 0 11.1-1.2 16-3.3l0.2-0.1c0.1 0 0.1 0 0.2-0.1l403.9-172c15.1-6.4 25.8-21.8 25.9-39.7 0.1-23.8-18.6-43-41.7-43zM89.8 363.2l403.9 172.1c0.1 0 0.1 0 0.2 0.1l0.1 0.1c5 2.1 10.3 3.2 16 3.2 5.5 0 10.9-1.1 16-3.2l0.2-0.1 0.2-0.1 403.9-172c15.1-6.5 25.8-21.8 25.9-39.7 0-18-10.7-33.3-25.8-39.8L526.5 111.6c-0.1 0-0.1 0-0.2-0.1l-0.2-0.1c-10.2-4.4-21.8-4.4-32 0l-0.1 0.1L89.8 283.7C74.7 290.1 64 305.5 64 323.5c0 17.9 10.7 33.2 25.8 39.7z" p-id="4978" fill="#ffffff"></path></svg>
                                <span>布局</span>
                            </li>
                        </ul>
                    </div>
                    <div class="tab-panel">
                        <div class="tab-content">
                            <div class="tab-item" :class="{active:tabIndex == 0}">
                                <div class="card">
                                    <div class="card-header">
                                        <p>布局组件</p>
                                        <a href="javascript:;" class="expand">
                                            >
                                        </a>
                                    </div>
                                    <div class="card-body">
                                        <div class="component-content" ref="gridComponent">
                                            <div class="component grid-component" :key="index" v-for="(item,index) in components.gridComponent">
                                                <a href="javascript:;" class="preview" title="布局一" v-if="item.name == '布局一'">
                                                    <img src="<?=$assetUrl?>/img/grid-01.png" />
                                                </a>
                                                <a href="javascript:;" class="preview" title="布局二" v-else-if="item.name == '布局二'">
                                                    <img src="<?=$assetUrl?>/img/grid-02.png" />
                                                </a>
                                                <a href="javascript:;" class="preview" title="布局三" v-else-if="item.name == '布局三'">
                                                    <img src="<?=$assetUrl?>/img/grid-03.png" />
                                                </a>
                                                <a href="javascript:;" class="preview" title="布局四" v-else-if="item.name == '布局四'">
                                                    <img src="<?=$assetUrl?>/img/grid-04.png" />
                                                </a>
                                                <a href="javascript:;" class="preview" title="布局五" v-else-if="item.component == 'Flex'" style="display: block;background: #f1f4f9;border-radius: 8px;padding: 7px 0;border: 1px solid #d8d8d8;">
                                                    浮动盒子
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="card">
                                    <div class="card-header">
                                        <p>基本组件</p>
                                        <a href="javascript:;" class="expand">
                                            >
                                        </a>
                                    </div>
                                    <div class="card-body">
                                        <div class="component-content" ref="baseComponent">
                                            <div class="component" :key="index" v-for="(item,index) in components.baseComponent">
                                                <div class="preview" v-if="item.component == 'Title'">
                                                    <img src="<?=$assetUrl?>/img/zj_title.png" />
                                                    <div class="text">{{item.name}}</div>
                                                </div>
                                                <div class="preview" v-else-if="item.component == 'Text'">
                                                    <img src="<?=$assetUrl?>/img/zj_wenzi.png" />
                                                    <div class="text">{{item.name}}</div>
                                                </div>
                                                <div class="preview" v-else-if="item.component == 'Button'">
                                                    <img src="<?=$assetUrl?>/img/zj_anniu.png" />
                                                    <div class="text">{{item.name}}</div>
                                                </div>
                                                <div class="preview" v-else-if="item.component == 'Image'">
                                                    <img src="<?=$assetUrl?>/img/zj_tupian.png" />
                                                    <div class="text">{{item.name}}</div>
                                                </div>
                                                <div class="preview" v-else-if="item.component == 'Video'">
                                                    <img src="<?=$assetUrl?>/img/zj_shipin.png" />
                                                    <div class="text">{{item.name}}</div>
                                                </div>
                                                <div class="preview" v-else-if="item.component == 'Swiper'">
                                                    <img src="<?=$assetUrl?>/img/zj_swiper.png" />
                                                    <div class="text">{{item.name}}</div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="tab-item" :class="{active:tabIndex == 1}">
                                <div class="card">
                                    <div class="card-header">
                                        <p>Container</p>
                                        <a href="javascript:;" class="expand">
                                            >
                                        </a>
                                    </div>
                                    <div class="card-body">
                                        <div class="section-content"  ref="sectionComponent">
                                            <div class="section" key="index" v-for="(item,index) in components.sectionComponent">
                                                <div class="preview" v-if="item.name == '模块一'">
                                                    <img src="<?=$assetUrl?>/img/module-01.png" />
                                                    <div class="text">{{item.name}}</div>
                                                </div>
                                                <div class="preview" v-else-if="item.name == '模块二'">
                                                    <img src="<?=$assetUrl?>/img/module-02.png" />
                                                    <div class="text">{{item.name}}</div>
                                                </div>
                                                <div class="preview" v-else-if="item.name == '模块三'">
                                                    <img src="<?=$assetUrl?>/img/module-03.png" />
                                                    <div class="text">{{item.name}}</div>
                                                </div>
                                                <div class="preview" v-else-if="item.name == '模块四'">
                                                    <img src="<?=$assetUrl?>/img/module-04.png" />
                                                    <div class="text">{{item.name}}</div>
                                                </div>
                                                <div class="preview" v-else-if="item.name == '模块五'">
                                                    <img src="<?=$assetUrl?>/img/module-05.png" />
                                                    <div class="text">{{item.name}}</div>
                                                </div>
                                                <div class="preview" v-else-if="item.name == '模块六'">
                                                    <img src="<?=$assetUrl?>/img/module-06.png" />
                                                    <div class="text">{{item.name}}</div>
                                                </div>
                                                <div class="preview" v-else-if="item.name == '模块七'">
                                                    <img src="<?=$assetUrl?>/img/module-07.png" />
                                                    <div class="text">{{item.name}}</div>
                                                </div>
                                                <div class="preview" v-else-if="item.name == '模块八'">
                                                    <img src="<?=$assetUrl?>/img/module-08.png" />
                                                    <div class="text">{{item.name}}</div>
                                                </div>
                                                <div class="preview" v-else-if="item.name == '模块九'">
                                                    <img src="<?=$assetUrl?>/img/module-09.png" />
                                                    <div class="text">{{item.name}}</div>
                                                </div>
                                                <div class="preview" v-else-if="item.name == '模块十'">
                                                    <img src="<?=$assetUrl?>/img/module-10.png" />
                                                    <div class="text">{{item.name}}</div>
                                                </div>
                                                <div class="preview" v-else-if="item.name == '模块十一'">
                                                    <img src="<?=$assetUrl?>/img/module-11.png" />
                                                    <div class="text">{{item.name}}</div>
                                                </div>
                                                <div class="preview" v-else-if="item.name == '模块十二'">
                                                    <img src="<?=$assetUrl?>/img/module-12.png" />
                                                    <div class="text">{{item.name}}</div>
                                                </div>
                                                <div class="preview" v-else-if="item.name == '模块十三'">
                                                    <img src="<?=$assetUrl?>/img/module-13.png" />
                                                    <div class="text">{{item.name}}</div>
                                                </div>
                                                <div class="preview" v-else-if="item.name == '模块十四'">
                                                    <img src="<?=$assetUrl?>/img/module-14.png" />
                                                    <div class="text">{{item.name}}</div>
                                                </div>
                                                <div class="preview" v-else-if="item.name == '模块十五'">
                                                    <img src="<?=$assetUrl?>/img/module-15.png" />
                                                    <div class="text">{{item.name}}</div>
                                                </div>
                                                <div class="preview" v-else-if="item.name == '模块十六'">
                                                    <img src="<?=$assetUrl?>/img/module-16.png" />
                                                    <div class="text">{{item.name}}</div>
                                                </div>
                                                <div class="preview" v-else-if="item.name == '模块十七'">
                                                    <img src="<?=$assetUrl?>/img/module-17.png" />
                                                    <div class="text">{{item.name}}</div>
                                                </div>
                                                <div class="preview" v-else>
                                                    <div class="text">{{item.name}}</div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="tab-item" :class="{active:tabIndex == 2}">
                                <div class="card" v-show="properties.component == 'Nav'">
                                    <div class="card-header">
                                        <p>导航</p>
                                        <a href="javascript:;" class="expand">
                                            >
                                        </a>
                                    </div>
                                    <div class="card-body">
                                        <div class="control-box">
                                            <div class="control-item">
                                                <a href="<?=Zero_Registry::get('base_url')?>/administrator.php?mdu=&ctl=Base_SiteNav&met=index&typ=e&menu_id=90102&nav_for=<?=$data['type']?>" target="_blank" class="btn btn-dark">编辑导航</a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="card" v-show="properties.component == 'Category'">
                                    <div class="card-header">
                                        <p>分类</p>
                                        <a href="javascript:;" class="expand">
                                            >
                                        </a>
                                    </div>
                                    <div class="card-body">
                                        <div class="control-box">
                                            <div class="control-item">
                                                <a href="<?=Zero_Registry::get('base_url')?>/administrator.php?mdu=&ctl=Base_ProductCategoryNav&met=index&typ=e&menu_id=90103&category_type=<?=$data['type']?>" target="_blank" class="btn btn-dark">编辑导航</a>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="card" v-show="properties.component == 'Product'">
                                    <div class="card-header">
                                        <p>商品</p>
                                        <a href="javascript:;" class="expand">
                                            >
                                        </a>
                                    </div>
                                    <div class="card-body">
                                        <div class="control-box">
                                            <div class="control-item" style="display: flex;justify-content: center">
                                                <a href="javascript:;" class="btn btn-dark" :class="{disabled:properties.dataType && properties.dataType == 'request'}" @click="openProdModal('content')">选择商品</a>
                                                <a href="javascript:;" class="btn btn-dark" :class="{disabled:!properties.dataType || properties.dataType == 'content'}" @click="openProdModal('request')">获取商品</a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="card" v-show="properties.component == 'Store'">
                                    <div class="card-header">
                                        <p>店铺</p>
                                        <a href="javascript:;" class="expand">
                                            >
                                        </a>
                                    </div>
                                    <div class="card-body">
                                        <div class="control-box">
                                            <div class="control-item" style="display: flex;justify-content: center">
                                                <a href="javascript:;" class="btn btn-dark" :class="{disabled:properties.dataType && properties.dataType == 'request'}" @click="openStoreModal('content')">选择店铺</a>
                                                <a href="javascript:;" class="btn btn-dark" :class="{disabled:!properties.dataType || properties.dataType == 'content'}" @click="openStoreModal('request')">获取店铺</a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="card" v-show="properties.component == 'News' || properties.component == 'Notice'">
                                    <div class="card-header">
                                        <p>新闻</p>
                                        <a href="javascript:;" class="expand">
                                            >
                                        </a>
                                    </div>
                                    <div class="card-body">
                                        <div class="control-box">
                                            <div class="control-item" style="display: flex;justify-content: center">
                                                <a href="javascript:;" class="btn btn-dark" :class="{disabled:properties.dataType && properties.dataType == 'request'}" @click="openNewsModal('content')">选择新闻</a>
                                                <a href="javascript:;" class="btn btn-dark" :class="{disabled:!properties.dataType || properties.dataType == 'content'}" @click="openNewsModal('request')">获取新闻</a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="card" v-show="properties.component == 'Brand'">
                                    <div class="card-header">
                                        <p>品牌</p>
                                        <a href="javascript:;" class="expand">
                                            >
                                        </a>
                                    </div>
                                    <div class="card-body">
                                        <div class="control-box">
                                            <div class="control-item">
                                                <a href="javascript:;" class="btn btn-dark" @click="openBrandModal('content')">选择品牌</a>
                                            </div>
                                        </div>
                                    </div>
                                </div>


                                <div class="card" v-show="properties.component == 'Image' || properties.component == 'Icon'">
                                    <div class="card-header">
                                        <p>图片</p>
                                        <a href="javascript:;" class="expand">
                                            >
                                        </a>
                                    </div>
                                    <div class="card-body">
                                        <div class="control-box">
                                            <div class="control-item">
                                                <div class="upload-view image-upload">
                                                    <img :src="properties.content.src">
                                                    <span v-else>点击上传图片</span>
                                                </div>
                                                <div class="upload-input">
                                                    <input id="image-uploader" type="file" name="file" multiple style="display: none" />
                                                </div>
                                            </div>
                                            <div class="control-item">
                                                <a href="javascript:;" class="btn btn-dark" @click="openAlbumModal()">选择图片</a>
                                            </div>
                                        </div>

                                        <div class="control-box">
                                            <div class="control-item">
                                                <label class="control-label">Alt</label>
                                                <input type="text" class="control-input" v-model="properties.content.alt">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="card" v-show="properties.component == 'Video'">
                                    <div class="card-header">
                                        <p>视频</p>
                                        <a href="javascript:;" class="expand">
                                            >
                                        </a>
                                    </div>
                                    <div class="card-body">
                                        <div class="control-box">
                                            <div class="control-item">
                                                <label class="control-label">视频地址</label>
                                                <input type="text" class="control-input" v-model="properties.content.src">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="card" v-if="properties.component == 'Navigation'">
                                    <div class="card-header">
                                        <p>导航</p>
                                        <a href="javascript:;" class="expand">
                                            >
                                        </a>
                                    </div>
                                    <div class="card-body">
                                        <ul class="nav-list">
                                            <li class="nav-item" :key="index" v-for="(nav,index) in properties.content.items">
                                                <span v-html="nav.content.html" v-if="nav.id"></span>
                                                <div class="control-group" v-else>
                                                    <input type="text" class="control-input" placeholder="单位px或者%" v-model="nav.content.html">
                                                    <span class="control-text" @click="setNavId(nav)">确定</span>
                                                </div>
                                                <a class="remove" href="javascript:;" title="删除" @click="delNavItem(properties.id,index)">
                                                    <svg t="1627616596581" class="icon" viewBox="0 0 1024 1024" version="1.1" xmlns="http://www.w3.org/2000/svg" p-id="3720" width="18" height="18"><path d="M517.59 21.609c-100.299 0-181.703 79.514-185.167 179.34H98.603c-25.979 0-47.235 21.099-47.235 47.236 0 25.98 21.099 47.237 47.236 47.237h52.117v528.416c0 99.196 67.233 180.285 150.37 180.285h423.55c82.98 0 150.37-80.616 150.37-180.285V295.737h47.236c25.98 0 47.236-21.1 47.236-47.237 0-25.98-21.099-47.236-47.236-47.236H702.441C699.449 101.124 617.888 21.61 517.59 21.61z m-96.677 179.34c3.464-51.172 45.19-90.85 96.834-90.85s93.37 39.835 96.362 90.85H420.913z m-119.98 714.842c-29.444 0-61.88-37.789-61.88-91.953V295.737h547.311V824.31c0 54.007-32.436 91.954-61.88 91.954H300.933v-0.473z m0 0" p-id="3721" fill="#262626"></path><path d="M364.387 802.267c21.57 0 39.363-21.571 39.363-48.653V476.022c0-27.082-17.635-48.654-39.363-48.654-21.572 0-39.364 21.572-39.364 48.654v277.592c0 26.924 17.32 48.653 39.364 48.653z m142.496 0c21.571 0 39.363-21.571 39.363-48.653V476.022c0-27.082-17.635-48.654-39.363-48.654-21.571 0-39.364 21.572-39.364 48.654v277.592c0 26.924 17.793 48.653 39.364 48.653z m149.896 0c21.571 0 39.364-21.571 39.364-48.653V476.022c0-27.082-17.635-48.654-39.364-48.654-21.571 0-39.363 21.572-39.363 48.654v277.592c0 26.924 17.162 48.653 39.363 48.653z m0 0" p-id="3722" fill="#262626"></path></svg>
                                                </a>
                                            </li>
                                            <li class="nav-item nav-item-last">
                                                <a href="javascript:;" class="btn btn-dark" @click="addNavItem(properties)">添加导航</a>
                                            </li>
                                        </ul>
                                    </div>
                                </div>

                                <div class="card">
                                    <div class="card-header">
                                        <p>尺寸</p>
                                        <a href="javascript:;" class="expand">
                                            >
                                        </a>
                                    </div>
                                    <div class="card-body">
                                        <div class="control-box">
                                            <div class="control-item one-half">
                                                <label class="control-label">长度</label>
                                                <input type="text" class="control-input" placeholder="单位px或者%" v-model="properties.style.width">
                                            </div>
                                            <div class="control-item one-half">
                                                <label class="control-label">高度</label>
                                                <input type="text" class="control-input" placeholder="单位px或者%" v-model="properties.style.height">
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="card" v-if="properties.component == 'Button' || properties.component == 'Link' || properties.component == 'Image' || properties.component == 'Action'">
                                    <div class="card-header">
                                        <p>链接</p>
                                        <a href="javascript:;" class="expand">
                                            >
                                        </a>
                                    </div>
                                    <div class="card-body">
                                        <div class="control-box">
                                            <div class="control-item">
                                                <label class="control-label">链接地址</label>
                                                <input type="text" class="control-input" v-model="properties.content.href">
                                            </div>
                                            <div class="control-item one-half">
                                                <label class="control-label">链接提示</label>
                                                <input type="text" class="control-input" v-model="properties.content.title">
                                            </div>
                                            <div class="control-item one-half">
                                                <label class="control-label">打开方式</label>
                                                <select class="control-input" v-model="properties.content.target">
                                                    <option>当前窗口</option>
                                                    <option>新窗口</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="card" v-show="properties.component == 'Btn' || properties.component == 'Title' || properties.component == 'Text' || properties.component == 'Link'">
                                    <div class="card-header">
                                        <p>文字</p>
                                        <a href="javascript:;" class="expand">
                                            >
                                        </a>
                                    </div>
                                    <div class="card-body">
                                        <div class="control-box">
                                            <div class="control-item one-half">
                                                <label class="control-label">文字大小</label>
                                                <input type="text" class="control-input" placeholder="单位px或者%" v-model="properties.style.fontSize">
                                            </div>
                                            <div class="control-item one-half">
                                                <label class="control-label">文字高度</label>
                                                <input type="text" class="control-input" placeholder="单位px或者%" v-model="properties.style.lineHeight">
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="card" v-show="properties.component == 'Btn' || properties.component == 'Flex' || properties.component == 'Col' || properties.component == 'Module'">
                                    <div class="card-header">
                                        <p>颜色</p>
                                        <a href="javascript:;" class="expand">
                                            >
                                        </a>
                                    </div>
                                    <div class="card-body">
                                        <div class="control-box">
                                            <div class="control-item">
                                                <label class="control-label">背景色</label>
                                                <div class="backgroundColor">
                                                    <button type="button" class="pcr-button" role="button" aria-label="toggle color picker dialog" style="--pcr-color:rgba(66, 68, 90, 1);border: 1px solid"></button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="card" v-show="properties.component == 'Flex' || properties.component == 'Row'">
                                    <div class="card-header">
                                        <p>浮动</p>
                                        <a href="javascript:;" class="expand">
                                            >
                                        </a>
                                    </div>
                                    <div class="card-body">
                                        <div class="control-box">
                                            <div class="control-item one-half">
                                                <label class="control-label">浮动方向</label>
                                                <select class="select" v-model="properties.style.flexDirection">
                                                    <option value="row">row</option>
                                                    <option value="column">column</option>
                                                    <option value="row-reverse">row-reverse</option>
                                                    <option value="column-reverse">column-reverse</option>
                                                </select>

                                            </div>
                                            <div class="control-item one-half">
                                                <label class="control-label">浮动换行</label>
                                                <select class="select" v-model="properties.style.flexWrap">
                                                    <option value="nowrap">nowrap</option>
                                                    <option value="wrap">wrap</option>
                                                    <option value="row-reverse">wrap-reverse</option>
                                                </select>
                                            </div>
                                            <div class="control-item one-half">
                                                <label class="control-label">主轴对齐</label>
                                                <select class="select" v-model="properties.style.justifyContent">
                                                    <option value="flex-start">flex-start</option>
                                                    <option value="flex-end">flex-end</option>
                                                    <option value="center">center</option>
                                                    <option value="space-between">space-between</option>
                                                    <option value="space-around">space-around</option>
                                                </select>
                                            </div>
                                            <div class="control-item one-half">
                                                <label class="control-label">交叉轴对齐</label>
                                                <select class="select" v-model="properties.style.alignItems">
                                                    <option value="flex-start">flex-start</option>
                                                    <option value="flex-end">flex-end</option>
                                                    <option value="center">center</option>
                                                    <option value="baseline">baseline</option>
                                                    <option value="stretch">stretch</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="card">
                                    <div class="card-header">
                                        <p>内边距</p>
                                        <a href="javascript:;" class="expand">
                                            >
                                        </a>
                                    </div>
                                    <div class="card-body">
                                        <div class="control-box">
                                            <div class="control-item one-half">
                                                <label class="control-label">顶部</label>
                                                <input type="text" class="control-input" placeholder="单位px或者%" v-model="properties.style.paddingTop">
                                            </div>
                                            <div class="control-item one-half">
                                                <label class="control-label">底部</label>
                                                <input type="text" class="control-input" placeholder="单位px或者%" v-model="properties.style.paddingBottom">
                                            </div>
                                            <div class="control-item one-half">
                                                <label class="control-label">左边</label>
                                                <input type="text" class="control-input" placeholder="单位px或者%" v-model="properties.style.paddingLeft">
                                            </div>
                                            <div class="control-item one-half">
                                                <label class="control-label">右边</label>
                                                <input type="text" class="control-input" placeholder="单位px或者%" v-model="properties.style.paddingRight">
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="card">
                                    <div class="card-header">
                                        <p>外边距</p>
                                        <a href="javascript:;" class="expand">
                                            >
                                        </a>
                                    </div>
                                    <div class="card-body">
                                        <div class="control-box">
                                            <div class="control-item one-half">
                                                <label class="control-label">顶部</label>
                                                <input type="text" class="control-input" placeholder="单位px或者%" placeholder="单位px或者%" v-model="properties.style.marginTop">
                                            </div>
                                            <div class="control-item one-half">
                                                <label class="control-label">底部</label>
                                                <input type="text" class="control-input" placeholder="单位px或者%" v-model="properties.style.marginBottom">
                                            </div>
                                            <div class="control-item one-half">
                                                <label class="control-label">左边</label>
                                                <input type="text" class="control-input" placeholder="单位px或者%" v-model="properties.style.marginLeft">
                                            </div>
                                            <div class="control-item one-half">
                                                <label class="control-label">右边</label>
                                                <input type="text" class="control-input" placeholder="单位px或者%" v-model="properties.style.marginRight">
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="card">
                                    <div class="card-header">
                                        <p>位置</p>
                                        <a href="javascript:;" class="expand">
                                            >
                                        </a>
                                    </div>
                                    <div class="card-body">
                                        <div class="control-box">
                                            <div class="control-item">
                                                <label class="control-label">定位</label>
                                                <select>
                                                    <option value="relative">relative</option>
                                                    <option value="absolute">absolute</option>
                                                    <option value="fixed">fixed</option>
                                                </select>
                                            </div>
                                            <div class="control-item one-half">
                                                <label class="control-label">顶部</label>
                                                <input type="text" class="control-input" placeholder="单位px或者%" v-model="properties.style.top">
                                            </div>
                                            <div class="control-item one-half">
                                                <label class="control-label">底部</label>
                                                <input type="text" class="control-input" placeholder="单位px或者%" v-model="properties.style.bottom">
                                            </div>
                                            <div class="control-item one-half">
                                                <label class="control-label">左边</label>
                                                <input type="text" class="control-input" placeholder="单位px或者%" v-model="properties.style.left">
                                            </div>
                                            <div class="control-item one-half">
                                                <label class="control-label">右边</label>
                                                <input type="text" class="control-input" placeholder="单位px或者%" v-model="properties.style.right">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="tab-item" :class="{active:tabIndex == 3}">
                                <div id="containerLayout" class="layout-content">
                                    <div class="card" v-for="(child,i) in pageData" @click="scrollTo(child.id)" style="cursor: pointer">
                                        <div class="preview" >
                                            <img src="<?=$asset->baseUrl?>/img/dian.png">
                                            <span>{{child.name}}</span>
                                            <img style="cursor: pointer" src="<?=$asset->baseUrl?>/img/delete2.png" @click.stop="removeElement(child.id)" >
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- 相册 -->
    <div class="modalBoxPopup" id="album" >
        <div class="modalBox">
            <div class="modalBox_header">
                <div class="left">
                    图片库
                </div>
                <div class="right">
                    <input type="text" placeholder="搜索" maxlength="30" v-model="search.name" @keyup.enter="handleSearch()">
                    <i class="icon-remove" @click="close()"></i>
                </div>
            </div>
            <div class="modalBox_main">
                <div class="folder">
                    <div class="item" :key="-1" @click="albumtClickHandle(0);">
                        <div>
                            <img src="<?=$assetUrl?>/img/folder1.png" class="folderIcon1">
                            <img src="<?=$assetUrl?>/img/folder2.png" class="folderIcon2">
                            <span>全部</span>
                        </div>
                        <i class="icon-arrow-right"></i>
                    </div>

                    <div class="item" :key="index" v-for="(item,index) in albums.items" @click="albumtClickHandle(item.gallery_id)">
                        <div>
                            <img src="<?=$assetUrl?>/img/folder1.png" class="folderIcon1">
                            <img src="<?=$assetUrl?>/img/folder2.png" class="folderIcon2">
                            <span>{{item.gallery_name}}</span>
                        </div>
                        <i class="icon-arrow-right"></i>
                    </div>
                </div>
                <div class="pictureBox single">
                    <div class="pictureList">
                        <div class="picture" :key="index" v-for="(item,index) in attachments.items" @click="attachmentClickHandle(item)">
                            <img :src="item.media_url" >
                            <div class="name">{{item.media_number}}</div>
                            <div class="time">{{item.media_time}}</div>
                            <div class="size">{{item.media_size / 1000}}KB</div>
                        </div>
                    </div>
                    <div class="pagination">
                        <ul id="pagination"></ul>
                    </div>
                </div>
            </div>
            <div class="modalBox_footer clearfix">
                <div class="right">
                    <a href="javascript:;" class="btn btn-submit" @click="confirm()">确定</a>
                    <a href="javascript:;" class="btn btn-cancel" @click="close()">取消</a>
                </div>
            </div>
        </div>
    </div>
    <!-- 商品 -->
    <div class="modalBoxPopup" id="prod" :class="visible ? 'show' : 'hide'">
        <div class="modalBox" v-if="component.dataType && component.dataType == 'request'">
            <div class="modalBox_header">
                <div class="left">
                    获取商品
                </div>

            </div>
            <div class="modalBox_main">
                <div class="searchBox" style="overflow-y:auto;">
                    <div class="alter">
                        <p>1.请填写搜索条件，点击确认按钮获取预览数据</p>
                        <p>2.预览数据仅为当前展示数据，实际展示数据为实时请求的系统数据</p>
                    </div>
                    <div class="searchContent">
                        <div class="searchCard">
                            <div class="searchCard-header">查询</div>
                            <div class="searchCard-body">
                                <div class="searchForm">
                                    <div class="searchControl">
                                        <label class="searchLabel">
                                            商品名称
                                        </label>
                                        <input class="searchInput" v-model="search.product_name"/>
                                    </div>
                                    <div class="searchControl">
                                        <label class="searchLabel">
                                            店铺名称
                                        </label>
                                        <select v-select2="" id="storeSelect2" class="searchInput" v-model="search.store_id">
                                            <option value="0">选择店铺</option>
                                            <option :value="item.store_id" :key="index" v-for="(item,index) in stores">{{item.store_name}}</option>
                                        </select>
                                    </div>
                                    <div class="searchControl">
                                        <label class="searchLabel">
                                            商品品牌
                                        </label>
                                        <select class="searchInput" v-model="search.brand_id">
                                            <option value="0">选择品牌</option>
                                            <option :value="item.brand_id" :key="index" v-for="(item,index) in brands">{{item.brand_name}}</option>
                                        </select>
                                    </div>
                                    <div class="searchControl">
                                        <label class="searchLabel">
                                            商品活动
                                        </label>

                                    </div>
                                    <div class="searchControl">
                                        <label class="searchLabel">
                                            商品分类
                                        </label>
                                        <div class="selectTree">
                                            <select v-model="category1" @change="handleChanges(1)">
                                                <option value="0">一级分类</option>
                                                <option :value="item.category_id" :key="index" v-for="(item,index) in categorys[0]">{{item.category_name}}</option>
                                            </select>
                                            <select v-model="category2" @change="handleChanges(2)">
                                                <option value="0">二级分类</option>
                                                <option :value="item.category_id" :key="index" v-for="(item,index) in categorys[1]">{{item.category_name}}</option>
                                            </select>
                                            <select v-model="category3" @change="handleChanges(3)">
                                                <option value="0">三级分类</option>
                                                <option :value="item.category_id" :key="index" v-for="(item,index) in categorys[2]">{{item.category_name}}</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="searchCard">
                            <div class="searchCard-header">排序</div>
                            <div class="searchCard-body">
                                <div class="searchForm">
                                    <div class="searchControl">
                                        <label class="searchLabel">
                                            最新商品
                                        </label>
                                        <input type="checkbox" class="js-switch" v-model="search.product_is_new">
                                    </div>
                                    <div class="searchControl">
                                        <label class="searchLabel">
                                            商品销量
                                        </label>
                                        <input type="checkbox" class="js-switch" v-model="search.product_is_popular">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="searchCard">
                            <div class="searchCard-header">分页</div>
                            <div class="searchCard-body">
                                <div class="searchForm">
                                    <div class="searchControl" style="width: auto;">
                                        <span style="margin: 0 5px">第</span>
                                        <input class="searchInput searchInput-small" v-model="search.page"/>
                                        <span style="margin: 0 5px">页</span>
                                    </div>
                                    <div class="searchControl" style="width: auto;">
                                        <span style="margin: 0 5px">每页</span>
                                        <input type="number" class="searchInput searchInput-small" :max="limit" v-model="search.rows"/>
                                        <span style="margin: 0 5px">条</span>

                                        <span style="margin: 0 5px">共{{products.total}}条</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="searchForm">
                            <div class="searchBottom">
                                <a href="javascript:;" class="btn btn-submit" @click="getProduct()" >确定</a>
                                <a href="javascript:;" class="btn btn-reset" >重置</a>
                            </div>
                        </div>

                    </div>
                </div>
                <div class="pictureBox multiple">
                    <div class="pictureList">
                        <div class="picture" :key="index" v-for="(item,index) in products.items">
                            <img :src="item.product_image" >
                            <div class="name">{{item.product_name}}</div>
                            <div class="store">{{item.store_name}}</div>
                            <div class="size">{{item.product_unit_price.toFixed(2)}}¥</div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modalBox_footer clearfix">
                <div class="right">
                    <a href="javascript:;" class="btn btn-submit" @click="confirm()">确定</a>
                    <a href="javascript:;" class="btn btn-cancel" @click="close()">取消</a>
                </div>
            </div>
        </div>
        <div class="modalBox" v-else>
            <div class="modalBox_header">
                <div class="left">
                    选择商品
                </div>
                <div class="right">
                    <i class="icon-remove" @click="close()">
                        <svg t="1631582414173" class="icon" viewBox="0 0 1024 1024" version="1.1" xmlns="http://www.w3.org/2000/svg" p-id="2194" width="30" height="30"><path d="M571.733333 512l226.133334-226.133333c17.066667-17.066667 17.066667-42.666667 0-59.733334s-42.666667-17.066667-59.733334 0L512 452.266667 285.866667 226.133333c-17.066667-17.066667-42.666667-17.066667-59.733334 0s-17.066667 42.666667 0 59.733334l226.133334 226.133333-226.133334 226.133333c-17.066667 17.066667-17.066667 42.666667 0 59.733334 8.533333 8.533333 17.066667 12.8 29.866667 12.8s21.333333-4.266667 29.866667-12.8l226.133333-226.133334 226.133333 226.133334c8.533333 8.533333 21.333333 12.8 29.866667 12.8s21.333333-4.266667 29.866667-12.8c17.066667-17.066667 17.066667-42.666667 0-59.733334L571.733333 512z" p-id="2195"></path></svg>
                    </i>
                </div>
            </div>
            <div class="modalBox_main">
                <div class="selectedBox" style="overflow-y:auto;">
                    <div class="selectedTitle">已选商品</div>
                    <ul class="selectedList" ref="sortable">
                        <li class="selectedItem" :key="index" v-for="(item,index) in selecteds">
                            <span class="number">{{index + 1}}</span>
                            <span class="title">{{item.product_name}}</span>
                            <a href="javascript:;" class="remove" title="删除" @click="removeSelected(index)">
                                <svg t="1627616596581" class="icon" viewBox="0 0 1024 1024" version="1.1" xmlns="http://www.w3.org/2000/svg" p-id="3720" width="20" height="20"><path d="M517.59 21.609c-100.299 0-181.703 79.514-185.167 179.34H98.603c-25.979 0-47.235 21.099-47.235 47.236 0 25.98 21.099 47.237 47.236 47.237h52.117v528.416c0 99.196 67.233 180.285 150.37 180.285h423.55c82.98 0 150.37-80.616 150.37-180.285V295.737h47.236c25.98 0 47.236-21.1 47.236-47.237 0-25.98-21.099-47.236-47.236-47.236H702.441C699.449 101.124 617.888 21.61 517.59 21.61z m-96.677 179.34c3.464-51.172 45.19-90.85 96.834-90.85s93.37 39.835 96.362 90.85H420.913z m-119.98 714.842c-29.444 0-61.88-37.789-61.88-91.953V295.737h547.311V824.31c0 54.007-32.436 91.954-61.88 91.954H300.933v-0.473z m0 0" p-id="3721" fill="#262626"></path><path d="M364.387 802.267c21.57 0 39.363-21.571 39.363-48.653V476.022c0-27.082-17.635-48.654-39.363-48.654-21.572 0-39.364 21.572-39.364 48.654v277.592c0 26.924 17.32 48.653 39.364 48.653z m142.496 0c21.571 0 39.363-21.571 39.363-48.653V476.022c0-27.082-17.635-48.654-39.363-48.654-21.571 0-39.364 21.572-39.364 48.654v277.592c0 26.924 17.793 48.653 39.364 48.653z m149.896 0c21.571 0 39.364-21.571 39.364-48.653V476.022c0-27.082-17.635-48.654-39.364-48.654-21.571 0-39.363 21.572-39.363 48.654v277.592c0 26.924 17.162 48.653 39.363 48.653z m0 0" p-id="3722" fill="#262626"></path></svg>
                            </a>
                        </li>
                    </ul>
                </div>
                <div class="pictureBox multiple">
                    <div class="searchBox" style="width: 100%">
                        <div class="searchContent">
                            <div class="searchForm">
                                <div class="searchControl">
                                    <label class="searchLabel">
                                        商品名称
                                    </label>
                                    <input class="searchInput" v-model="search.product_name"/>
                                </div>
                                <div class="searchControl">
                                    <label class="searchLabel">
                                        店铺名称
                                    </label>
                                    <select v-select2="" id="storeSelect2" class="searchInput" v-model="search.store_id">
                                        <option value="0">选择店铺</option>
                                        <option :value="item.store_id" :key="index" v-for="(item,index) in stores">{{item.store_name}}</option>
                                    </select>
                                </div>
                                <div class="searchControl">
                                    <label class="searchLabel">
                                        商品品牌
                                    </label>
                                    <select class="searchInput" v-model="search.brand_id">
                                        <option value="0">选择品牌</option>
                                        <option :value="item.brand_id" :key="index" v-for="(item,index) in brands">{{item.brand_name}}</option>
                                    </select>
                                </div>
                                <div class="searchControl">
                                    <label class="searchLabel">
                                        商品活动
                                    </label>

                                </div>
                                <div class="searchControl">
                                    <label class="searchLabel">
                                        商品分类
                                    </label>
                                    <div class="selectTree">
                                        <select v-model="category1" @change="handleChanges(1)">
                                            <option>一级分类</option>
                                            <option :value="item.category_id" :key="index" v-for="(item,index) in categorys[0]">{{item.category_name}}</option>
                                        </select>
                                        <select v-model="category2" @change="handleChanges(2)">
                                            <option>二级分类</option>
                                            <option :value="item.category_id" :key="index" v-for="(item,index) in categorys[1]">{{item.category_name}}</option>
                                        </select>
                                        <select v-model="category3" @change="handleChanges(3)">
                                            <option>三级分类</option>
                                            <option :value="item.category_id" :key="index" v-for="(item,index) in categorys[2]">{{item.category_name}}</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="btnBox">
                            <a href="javascript:;" class="btn btn-submit" @click="getProduct()" >确定</a>
                            <a href="javascript:;" class="btn btn-reset" >重置</a>
                        </div>
                    </div>
                    <div class="pictureList">
                        <div class="picture" :class="{active:isSelected(item.product_id)}" :key="index" v-for="(item,index) in products.items" @click="prodClickHandle(item)">
                            <img :src="item.product_image" >
                            <div class="name">{{item.product_name}}</div>
                            <div class="store">{{item.store_name}}</div>
                            <div class="size">{{item.product_unit_price.toFixed(2)}}¥</div>
                        </div>
                    </div>
                    <div class="pagination">
                        <ul id="pagination"></ul>
                    </div>
                </div>
            </div>
            <div class="modalBox_footer clearfix">
                <div class="right">
                    <a href="javascript:;" class="btn btn-submit" @click="confirm()">确定</a>
                    <a href="javascript:;" class="btn btn-cancel" @click="close()">取消</a>
                </div>
            </div>
        </div v>
    </div>
    <!-- 店铺 -->
    <div class="modalBoxPopup" id="store" :class="visible ? 'show' : 'hide'">
        <div class="modalBox" v-if="component.dataType && component.dataType == 'request'">
            <div class="modalBox_header">
                <div class="left">
                    获取店铺
                </div>
            </div>
            <div class="modalBox_main">
                <div class="searchBox" style="overflow-y:auto;">
                    <div class="alter">
                        <p>1.请填写搜索条件，点击确认按钮获取预览数据</p>
                        <p>2.预览数据仅为当前展示数据，实际展示数据为实时请求的系统数据</p>
                    </div>

                    <div class="searchContent">
                        <div class="searchCard">
                            <div class="searchCard-header">查询</div>
                            <div class="searchCard-body">
                                <div class="searchForm">
                                    <div class="searchControl">
                                        <label class="searchLabel">
                                            店铺名称
                                        </label>
                                        <input class="searchInput" v-model="search.store_name"/>
                                    </div>
                                    <div class="searchControl">
                                        <label class="searchLabel">
                                            店铺类别
                                        </label>
                                        <select class="searchInput" v-model="search.store_role_id">
                                            <option value="0">全部类别</option>
                                            <option value="2">药店</option>
                                            <option value="3">供应商</option>
                                            <option value="4">厂商</option>
                                            <option value="5">医疗机构</option>
                                        </select>
                                    </div>
                                    <div class="searchControl">
                                        <label class="searchLabel">
                                            店铺地址
                                        </label>
                                        <input class="searchInput" v-model="search.city_name"/>
                                    </div>
                                    <div class="searchControl">
                                        <label class="searchLabel">
                                            店铺类别
                                        </label>
                                        <select class="searchInput" v-model="search.store_is_selfsupport">
                                            <option value="-1">全部店铺</option>
                                            <option value="1">自营店铺</option>
                                            <option value="2">入驻店铺</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="searchCard">
                            <div class="searchCard-header">排序</div>
                            <div class="searchCard-body">
                                <div class="searchForm">
                                    <div class="searchControl">
                                        <label class="searchLabel">
                                            最新店铺
                                        </label>
                                        <input type="checkbox" class="js-switch" v-model="search.store_is_new">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="searchCard">
                            <div class="searchCard-header">分页</div>
                            <div class="searchCard-body">
                                <div class="searchForm">
                                    <div class="searchControl">
                                        <span style="margin: 0 5px">第</span>
                                        <input class="searchInput" v-model="search.page"/>
                                        <span style="margin: 0 5px">页</span>
                                    </div>
                                    <div class="searchControl">
                                        <span style="margin: 0 5px">每页</span>
                                        <input type="number" class="searchInput" :max="limit" v-model="search.rows"/>
                                        <span style="margin: 0 5px">条</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="searchForm">
                            <div class="searchBottom">
                                <a href="javascript:;" class="btn btn-submit" @click="getStore()" >确定</a>
                                <a href="javascript:;" class="btn btn-reset" >重置</a>
                            </div>
                        </div>

                    </div>
                </div>
                <div class="pictureBox multiple">
                    <div class="pictureList">
                        <div class="picture" :key="index" v-for="(item,index) in stores.items">
                            <img :src="item.store_logo" >
                            <div class="name">{{item.store_name}}</div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modalBox_footer clearfix">
                <div class="right">
                    <a href="javascript:;" class="btn btn-submit" @click="confirm()">确定</a>
                    <a href="javascript:;" class="btn btn-cancel" @click="close()">取消</a>
                </div>
            </div>
        </div>
        <div class="modalBox" v-else>
            <div class="modalBox_header">
                <div class="left">
                    选择店铺
                </div>
                <div class="right">
                    <input type="text" placeholder="搜索" maxlength="30" v-model="search.store_name">
                    <a href="javascript:;" class="btn" @click="handleSearch()">搜索</a>
                    <i class="icon-remove" @click="close()"></i>
                </div>
            </div>
            <div class="modalBox_main">
                <div class="selectedBox" style="overflow-y:auto;">
                    <div class="selectedTitle">已选店铺</div>
                    <ul class="selectedList" ref="sortable">
                        <li class="selectedItem" :key="index" v-for="(item,index) in selecteds">
                            <span class="number">{{index + 1}}</span>
                            <span class="title">{{item.store_name}}</span>
                            <a href="javascript:;" class="remove" title="删除" @click="removeSelected(index)">
                                <svg t="1627616596581" class="icon" viewBox="0 0 1024 1024" version="1.1" xmlns="http://www.w3.org/2000/svg" p-id="3720" width="20" height="20"><path d="M517.59 21.609c-100.299 0-181.703 79.514-185.167 179.34H98.603c-25.979 0-47.235 21.099-47.235 47.236 0 25.98 21.099 47.237 47.236 47.237h52.117v528.416c0 99.196 67.233 180.285 150.37 180.285h423.55c82.98 0 150.37-80.616 150.37-180.285V295.737h47.236c25.98 0 47.236-21.1 47.236-47.237 0-25.98-21.099-47.236-47.236-47.236H702.441C699.449 101.124 617.888 21.61 517.59 21.61z m-96.677 179.34c3.464-51.172 45.19-90.85 96.834-90.85s93.37 39.835 96.362 90.85H420.913z m-119.98 714.842c-29.444 0-61.88-37.789-61.88-91.953V295.737h547.311V824.31c0 54.007-32.436 91.954-61.88 91.954H300.933v-0.473z m0 0" p-id="3721" fill="#262626"></path><path d="M364.387 802.267c21.57 0 39.363-21.571 39.363-48.653V476.022c0-27.082-17.635-48.654-39.363-48.654-21.572 0-39.364 21.572-39.364 48.654v277.592c0 26.924 17.32 48.653 39.364 48.653z m142.496 0c21.571 0 39.363-21.571 39.363-48.653V476.022c0-27.082-17.635-48.654-39.363-48.654-21.571 0-39.364 21.572-39.364 48.654v277.592c0 26.924 17.793 48.653 39.364 48.653z m149.896 0c21.571 0 39.364-21.571 39.364-48.653V476.022c0-27.082-17.635-48.654-39.364-48.654-21.571 0-39.363 21.572-39.363 48.654v277.592c0 26.924 17.162 48.653 39.363 48.653z m0 0" p-id="3722" fill="#262626"></path></svg>
                            </a>
                        </li>
                    </ul>
                </div>
                <div class="pictureBox multiple">
                    <div class="searchBox" style="width: 100%">
                        <div class="searchContent">
                            <div class="searchForm">
                                <div class="searchControl">
                                    <label class="searchLabel">
                                        店铺名称
                                    </label>
                                    <input class="searchInput" v-model="search.store_name"/>
                                </div>
                                <div class="searchControl">
                                    <label class="searchLabel">
                                        店铺类别
                                    </label>
                                    <select class="searchInput" v-model="search.store_role_id">
                                        <option value="0">全部类别</option>
                                        <option value="2">药店</option>
                                        <option value="3">供应商</option>
                                        <option value="4">厂商</option>
                                        <option value="5">医疗机构</option>
                                    </select>
                                </div>
                                <div class="searchControl">
                                    <label class="searchLabel">
                                        店铺地址
                                    </label>
                                    <input class="searchInput" v-model="search.city_name"/>
                                </div>
                                <div class="searchControl">
                                    <label class="searchLabel">
                                        店铺类型
                                    </label>
                                    <select class="searchInput" v-model="search.store_is_selfsupport">
                                        <option value="-1">全部店铺</option>
                                        <option value="1">自营店铺</option>
                                        <option value="2">入驻店铺</option>
                                    </select>
                                </div>

                            </div>
                        </div>
                        <div class="btnBox">
                            <a href="javascript:;" class="btn btn-submit" @click="getStore()" >确定</a>
                            <a href="javascript:;" class="btn btn-reset" >重置</a>
                        </div>
                    </div>

                    <div class="pictureList">
                        <div class="picture" :class="{active:isSelected(item.store_id)}" :key="index" v-for="(item,index) in stores.items" @click="storeClickHandle(item)">
                            <img :src="item.store_logo" >
                            <div class="name">{{item.store_name}}</div>
                        </div>
                    </div>

                    <div class="pagination">
                        <ul id="pagination"></ul>
                    </div>
                </div>
            </div>
            <div class="modalBox_footer clearfix">
                <div class="right">
                    <a href="javascript:;" class="btn btn-submit" @click="confirm()">确定</a>
                    <a href="javascript:;" class="btn btn-cancel" @click="close()">取消</a>
                </div>
            </div>
        </div>
    </div>
    <!-- 品牌 -->
    <div class="modalBoxPopup" id="brand" :class="visible ? 'show' : 'hide'">
        <div class="modalBox">
            <div class="modalBox_header">
                <div class="left">
                    选择品牌
                </div>
                <div class="right">
                    <input type="text" placeholder="搜索" maxlength="30" v-model="search.brand_name">
                    <a href="javascript:;" class="btn" @click="handleSearch()">搜索</a>
                    <i class="icon-remove" @click="close()"></i>
                </div>
            </div>
            <div class="modalBox_main">
                <div class="selectedBox" style="overflow-y:auto;">
                    <div class="selectedTitle">已选品牌</div>
                    <ul class="selectedList" ref="sortable">
                        <li class="selectedItem" :key="index" v-for="(item,index) in selecteds">
                            <span class="number">{{index + 1}}</span>
                            <span class="title">{{item.brand_name}}</span>
                            <a href="javascript:;" class="remove" title="删除" @click="removeSelected(index)">
                                <svg t="1627616596581" class="icon" viewBox="0 0 1024 1024" version="1.1" xmlns="http://www.w3.org/2000/svg" p-id="3720" width="20" height="20"><path d="M517.59 21.609c-100.299 0-181.703 79.514-185.167 179.34H98.603c-25.979 0-47.235 21.099-47.235 47.236 0 25.98 21.099 47.237 47.236 47.237h52.117v528.416c0 99.196 67.233 180.285 150.37 180.285h423.55c82.98 0 150.37-80.616 150.37-180.285V295.737h47.236c25.98 0 47.236-21.1 47.236-47.237 0-25.98-21.099-47.236-47.236-47.236H702.441C699.449 101.124 617.888 21.61 517.59 21.61z m-96.677 179.34c3.464-51.172 45.19-90.85 96.834-90.85s93.37 39.835 96.362 90.85H420.913z m-119.98 714.842c-29.444 0-61.88-37.789-61.88-91.953V295.737h547.311V824.31c0 54.007-32.436 91.954-61.88 91.954H300.933v-0.473z m0 0" p-id="3721" fill="#262626"></path><path d="M364.387 802.267c21.57 0 39.363-21.571 39.363-48.653V476.022c0-27.082-17.635-48.654-39.363-48.654-21.572 0-39.364 21.572-39.364 48.654v277.592c0 26.924 17.32 48.653 39.364 48.653z m142.496 0c21.571 0 39.363-21.571 39.363-48.653V476.022c0-27.082-17.635-48.654-39.363-48.654-21.571 0-39.364 21.572-39.364 48.654v277.592c0 26.924 17.793 48.653 39.364 48.653z m149.896 0c21.571 0 39.364-21.571 39.364-48.653V476.022c0-27.082-17.635-48.654-39.364-48.654-21.571 0-39.363 21.572-39.363 48.654v277.592c0 26.924 17.162 48.653 39.363 48.653z m0 0" p-id="3722" fill="#262626"></path></svg>
                            </a>
                        </li>
                    </ul>
                </div>
                <div class="pictureBox multiple">
                    <div class="pictureList">
                        <div class="picture" :class="{active:isSelected(item.brand_id)}" :key="index" v-for="(item,index) in brands.items" @click="brandClickHandle(item)">
                            <img :src="item.brand_image" >
                            <div class="name">{{item.brand_name}}</div>
                        </div>
                    </div>

                    <div class="pagination">
                        <ul id="pagination"></ul>
                    </div>
                </div>
            </div>
            <div class="modalBox_footer clearfix">
                <div class="right">
                    <a href="javascript:;" class="btn btn-submit" @click="confirm()">确定</a>
                    <a href="javascript:;" class="btn btn-cancel" @click="close()">取消</a>
                </div>
            </div>
        </div>
    </div>

    <script type="text/x-template" id="item-template">
        <div class="lyrow" :key="item.id" @mouseenter.stop="showToolBar(item,$event)" @mouseleave.stop="hideToolBar(item,$event)">
            <tool-bar
                @set-properties="setProperties"
                @show-toolbar="showToolBar"
                @hide-toolbar="hideToolBar"
                @show-above="showAbove"
                @remove-element="removeElement"
                @show-resize="showResize"
                @add-item="addItem"
                :toolbar="toolbar"
                :parent="parent"
            >
            </tool-bar>
            <div class="view" v-if="item.component == 'Swiper' || item.component == 'Banner'">
                <div :id="item.id" class="swiper" :class="item.class" :style="setStyle(item.style)">
                    <div class="swiper-container">
                        <div class="swiper-wrapper">
                            <div class="swiper-slide swiper-no-swiping" v-for="(slide,slideIndex) in item.content.items">
                                <tree-item
                                    @set-style="setStyle"
                                    @set-properties="setProperties"
                                    @show-toolbar="showToolBar"
                                    @hide-toolbar="hideToolBar"
                                    @show-above="showAbove"
                                    @remove-element="delSlide(item.id,slide.id)"
                                    @show-resize="showResize"
                                    @add-item="addItem"
                                    :item="slide"
                                    :parent="item"
                                    :toolbar="{item:slide,class:'center',drag:false,edit:true,remove:true,above:true,resize:false}"
                                >
                                </tree-item>
                            </div>

                            <div class="swiper-slide swiper-no-swiping swiper-slide-add placeholder-empty" @click="addItem(item)">
                                添加轮播图{{item.id}}
                            </div>

                        </div>
                        <div class="swiper-pagination"></div>
                        <div class="swiper-button-next"></div>
                        <div class="swiper-button-prev"></div>
                    </div>
                </div>
            </div>
            <div class="view" v-else-if="item.component == 'Shortcut'">
                <div :id="item.id" class="shortcut">
                    <div class="member">
                        <h1>HI 你好</h1>
                        <tree-item
                            @set-style="setStyle"
                            @set-properties="setProperties"
                            @show-toolbar="showToolBar"
                            @hide-toolbar="hideToolBar"
                            @show-above="showAbove"
                            @remove-element="removeElement"
                            @show-resize="showResize"
                            :item="item.content.member.content.text"
                            :parent="item.content.member"
                            :toolbar="{item:item.content.member.content.text,class:'',drag:true,edit:true,remove:true,above:true,resize:false}"
                        >
                        </tree-item>
                        <div class="action">
                            <tree-item
                                @set-style="setStyle"
                                @set-properties="setProperties"
                                @show-toolbar="showToolBar"
                                @hide-toolbar="hideToolBar"
                                @show-above="showAbove"
                                @remove-element="removeElement"
                                @show-resize="showResize"
                                :item="item.content.member.content.register"
                                :parent="item.content.member"
                                :toolbar="{item:item.content.member.content.register,class:'',drag:true,edit:true,remove:true,above:true,resize:false}"
                            >
                            </tree-item>
                            <tree-item
                                @set-style="setStyle"
                                @set-properties="setProperties"
                                @show-toolbar="showToolBar"
                                @hide-toolbar="hideToolBar"
                                @show-above="showAbove"
                                @remove-element="removeElement"
                                @show-resize="showResize"
                                :item="item.content.member.content.login"
                                :parent="item.content.member"
                                :toolbar="{item:item.content.member.content.login,class:'',drag:true,edit:true,remove:true,above:true,resize:false}"
                            >
                            </tree-item>
                        </div>
                    </div>
                    <div class="lyrow" @mouseenter="showToolBar(item.content.menu,$event)" @mouseleave="hideToolBar(item.content.menu,$event)">
                        <tool-bar
                            @set-properties="setProperties"
                            @show-toolbar="showToolBar"
                            @hide-toolbar="hideToolBar"
                            @show-above="showAbove"
                            @remove-element="removeElement"
                            @show-resize="showResize"
                            @add-item="addItem"
                            :parent="item"
                            :toolbar="{item:item.content.menu,class:'',drag:false,add:true,edit:true,remove:false,above:true,resize:false}"
                        >
                        </tool-bar>
                        <div class="view">
                            <div class="menu">
                                <div class="menu-item" :key="menu.id" v-for="(menu,index) in item.content.menu.content.items">
                                    <div class="menu-icon">
                                        <tree-item
                                            @set-style="setStyle"
                                            @set-properties="setProperties"
                                            @show-toolbar="showToolBar"
                                            @hide-toolbar="hideToolBar"
                                            @show-above="showAbove"
                                            @remove-element="removeElement"
                                            @show-resize="showResize"
                                            :item="menu.content.icon"
                                            :parent="item.content.menu"
                                            :toolbar="{item:menu.content.icon,class:'',drag:true,edit:true,remove:true,above:true,resize:false}"
                                        >
                                        </tree-item>
                                    </div>
                                    <tree-item
                                        @set-style="setStyle"
                                        @set-properties="setProperties"
                                        @show-toolbar="showToolBar"
                                        @hide-toolbar="hideToolBar"
                                        @show-above="showAbove"
                                        @remove-element="removeElement"
                                        @show-resize="showResize"
                                        :item="menu.content.text"
                                        :parent="item.content.menu"
                                        :toolbar="{item:menu.content.text,class:'',drag:true,edit:true,remove:true,above:true,resize:false}"
                                    >
                                    </tree-item>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="ad">
                        <tree-item
                            @set-style="setStyle"
                            @set-properties="setProperties"
                            @show-toolbar="showToolBar"
                            @hide-toolbar="hideToolBar"
                            @show-above="showAbove"
                            @remove-element="removeElement"
                            @show-resize="showResize"
                            :item="item.content.image"
                            :parent="item"
                            :toolbar="{item:item.content.image,class:'',drag:true,edit:true,remove:true,above:true,resize:false}"
                        >
                        </tree-item>
                    </div>
                </div>
            </div>
            <div class="view" v-else-if="item.component == 'Row'">
                <div :id="item.id" :class="item.class" :style="setStyle(item.style)">
                    <div :id="colData.id" class="ui-resizable" :class="colData.class + ' ' + ( colData.content.items.length == 0 ? 'placeholder-empty' : '')" :style="setStyle(colData.style)" :key="colData.id" v-for="(colData,colIndex) in item.content.items">
                        <div class="lyrow" @mouseenter="showToolBar(colData,$event)" @mouseleave="hideToolBar(colData,$event)" style="width: 100%;height: 100%">
                            <tool-bar
                                @set-properties="setProperties"
                                @show-toolbar="showToolBar"
                                @hide-toolbar="hideToolBar"
                                @show-above="showAbove"
                                @remove-element="removeElement"
                                @show-resize="showResize"
                                @add-item="addItem"
                                :toolbar="{item:colData,class:'',drag:false,edit:true,remove:false,above:true,resize:true}"
                            >
                            </tool-bar>
                            <div class="view">
                                <tree-item
                                    @set-style="setStyle"
                                    @set-properties="setProperties"
                                    @show-toolbar="showToolBar"
                                    @hide-toolbar="hideToolBar"
                                    @show-above="showAbove"
                                    @remove-element="removeElement"
                                    @show-resize="showResize"
                                    :item="child"
                                    :parent="colData"
                                    :toolbar="{item:child,class:'',drag:true,edit:true,remove:true,above:true,resize:ifResize(child)}"
                                    v-for="child in colData.content.items"
                                    v-if="colData.content.items && colData.content.items.length"
                                >
                                </tree-item>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="view" v-else-if="item.component == 'Flex'">
                <div :id="item.id" class="flex ui-resizable" :class="item.class + ( item.content.items.length == 0 ? 'placeholder-empty' : '')" :style="setStyle(item.style)">
                    <tree-item
                        @set-style="setStyle"
                        @set-properties="setProperties"
                        @show-toolbar="showToolBar"
                        @hide-toolbar="hideToolBar"
                        @show-above="showAbove"
                        @remove-element="removeElement"
                        @show-resize="showResize"
                        @add-item="addItem"
                        :item="child"
                        :parent="item"
                        :toolbar="{item:child,class:'',drag:true,add:ifAdd(child),edit:true,remove:true,above:true,resize:ifResize(child)}"
                        v-for="child in item.content.items"
                        v-if="item.content.items && item.content.items.length"
                    >
                    </tree-item>
                </div>
            </div>
            <div class="view" v-else-if="item.component == 'Div'">
                <div :id="item.id" :class="item.class" :style="setStyle(item.style)">
                    <tree-item
                        @set-style="setStyle"
                        @set-properties="setProperties"
                        @show-toolbar="showToolBar"
                        @hide-toolbar="hideToolBar"
                        @show-above="showAbove"
                        @remove-element="removeElement"
                        @show-resize="showResize"
                        @add-item="addItem"
                        :item="child"
                        :parent="item"
                        :toolbar="{item:child,class:'',drag:true,add:ifAdd(child),edit:true,remove:false,above:true,resize:ifResize(child)}"
                        v-for="child in item.content"
                        v-if="item.content && item.content"
                    >
                    </tree-item>
                </div>
            </div>
            <div class="view" v-else-if="item.component == 'Title' || item.component == 'Text' || item.component == 'Button' || item.component == 'Link'" :style="setStyle(item.style)">
                <div :id="item.id" role="application" :class="item.class" v-html="item.content.html" ></div>
            </div>
            <div class="view" v-else-if="item.component == 'Image'">
                <div>
                    <img :id="item.id" class="resizable" :class="item.class" :alt="item.content.alt" :src="item.content.src" :style="setStyle(item.style)">
                </div>
            </div>
            <div class="view" v-else-if="item.component == 'Icon'">
                <img :id="item.id" :class="item.class" :alt="item.content.alt" :src="item.content.src" :style="setStyle(item.style)">
            </div>
            <div class="view" v-else-if="item.component == 'Video'">
                <div :id="item.id" style="text-align: center">
                    <video controls :class="item.class" :style="setStyle(item.style)" >
                        <source :src="item.content.src" type="video/mp4">
                        <source :src="item.content.src" type="video/ogg">
                        您的浏览器不支持Video标签。
                    </video>
                </div>
            </div>
            <div class="view" v-else-if="item.component == 'Action'">
                <div :id="item.id" :class="item.class">
                    <tree-item
                        @set-style="setStyle"
                        @set-properties="setProperties"
                        @show-toolbar="showToolBar"
                        @hide-toolbar="hideToolBar"
                        @show-above="showAbove"
                        @remove-element="removeElement"
                        @show-resize="showResize"
                        @add-item="addItem"
                        :item="item.content.icon"
                        :parent="item"
                        :toolbar="{item:item.content.icon,class:'',drag:false,edit:true,remove:false,above:true,resize:false}"
                        v-if="item.content.icon"
                    >
                    </tree-item>
                    <tree-item
                        @set-style="setStyle"
                        @set-properties="setProperties"
                        @show-toolbar="showToolBar"
                        @hide-toolbar="hideToolBar"
                        @show-above="showAbove"
                        @remove-element="removeElement"
                        @show-resize="showResize"
                        @add-item="addItem"
                        :item="item.content.text"
                        :parent="item"
                        :toolbar="{item:item.content.text,class:'',drag:false,edit:true,remove:false,above:true,resize:false}"
                        v-if="item.content.text"
                    >
                    </tree-item>
                </div>
            </div>
            <div class="view" v-else-if="item.component == 'Navigation'">
                <ul :id="item.id" class="nav-content" :class="item.class" :style="setStyle(item.style)" >
                    <li :key="nav.id" class="nav-item" :class="(index == 0 ? 'active' : '')" v-for="(nav,index) in item.content.items">
                        <tree-item
                            @set-style="setStyle"
                            @set-properties="setProperties"
                            @show-toolbar="showToolBar"
                            @hide-toolbar="hideToolBar"
                            @show-above="showAbove"
                            @remove-element="removeElement"
                            @show-resize="showResize"
                            @add-item="addItem"
                            :isChild="false"
                            :item="nav"
                            :parent="item"
                            :toolbar="{item:nav,class:'',drag:false,edit:true,remove:true,above:true,resize:false}"
                        >
                        </tree-item>
                    </li>
                </ul>
            </div>
            <div class="view" v-else-if="item.component == 'LinkNavigation'">
                <ul :id="item.id" class="link-content" :class="item.class" :style="setStyle(item.style)" >
                    <li :key="nav.id" class="link-item" :class="(index == 0 ? 'active' : '')" v-for="(nav,index) in item.content.items">
                        <tree-item
                                @set-style="setStyle"
                                @set-properties="setProperties"
                                @show-toolbar="showToolBar"
                                @hide-toolbar="hideToolBar"
                                @show-above="showAbove"
                                @remove-element="removeElement"
                                @show-resize="showResize"
                                @add-item="addItem"
                                :isChild="false"
                                :item="nav"
                                :parent="item"
                                :toolbar="{item:nav,class:'',drag:false,edit:true,remove:true,above:true,resize:false}"
                        >
                        </tree-item>
                    </li>
                </ul>
            </div>
            <div class="view" v-else-if="item.component == 'Module' && item.name == '模块一'">
                <div :id="item.id" class="module module-style-1 bg-white" style="width:595px">
                    <div class="module-header">
                        <div class="module-title">
                            <div class="lyrow" @mouseenter.stop="showToolBar(item.content.title,$event)" @mouseleave.stop="hideToolBar(item.content.title,$event)">
                                <tool-bar
                                    @set-properties="setProperties"
                                    @show-toolbar="showToolBar"
                                    @hide-toolbar="hideToolBar"
                                    @show-above="showAbove"
                                    @remove-element="removeElement"
                                    @show-resize="showResize"
                                    :toolbar="{item:item.content.title,class:'',drag:false,edit:true,remove:false,above:true,resize:false}"
                                >
                                </tool-bar>
                                <div class="view">
                                    <h3 :id="item.content.title.id"  class="module-title-main" :class="item.content.title.class" :style="setStyle(item.content.title.style)" v-html="item.content.title.content.html" >
                                    </h3>
                                </div>
                            </div>
                        </div>
                        <div class="module-right">
                            <div class="module-more" href="javascript:;">
                                <div class="lyrow" @mouseenter.stop="showToolBar(item.content.more,$event)" @mouseleave.stop="hideToolBar(item.content.more,$event)">
                                    <tool-bar
                                        @set-properties="setProperties"
                                        @show-toolbar="showToolBar"
                                        @hide-toolbar="hideToolBar"
                                        @show-above="showAbove"
                                        @remove-element="removeElement"
                                        @show-resize="showResize"
                                        :toolbar="{item:item.content.more,class:'',drag:false,edit:true,remove:false,above:true,resize:false}"
                                    >
                                    </tool-bar>

                                    <div class="view">
                                        <span :id="item.content.more.id" :class="item.content.more.class" :style="setStyle(item.content.more.style)" v-html="item.content.more.content.html">
                                        </span>
                                    </div>
                                </div>
                                <span class="icon icon-right-arrow"></span>
                            </div>
                        </div>
                    </div>
                    <div class="module-body">
                        <div class="lyrow" @mouseenter.stop="showToolBar(item.content.products,$event)" @mouseleave.stop="hideToolBar(item.content.products,$event)">
                            <tool-bar
                                @set-properties="setProperties"
                                @show-toolbar="showToolBar"
                                @hide-toolbar="hideToolBar"
                                @show-above="showAbove"
                                @remove-element="removeElement"
                                @show-resize="showResize"
                                :toolbar="{item:item.content.products,class:'',drag:false,edit:true,remove:false,above:true,resize:false}"
                            >
                            </tool-bar>
                            <div class="view" >
                                <div :id="item.content.products.id" class="prod-content" :class="item.class + ' ' + ( item.content.products.content.items.length == 0 ? 'placeholder-empty' : '')" :style="setStyle(item.content.products.style)">
                                    <div class="prod-item" :key="product.id" v-for="product in item.content.products.content.items">
                                        <div class="prod-img">
                                            <img :src="product.picture">
                                        </div>
                                        <p class="prod-name">{{product.name}}</p>
                                        <p class="prod-price">
                                            <span class="strong">
                                                <i class="money-unit">¥</i>{{product.sale_price}}
                                            </span>
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="view" v-else-if="item.component == 'Module' && item.name == '模块二'">
                <div :id="item.id" class="module module-style-2 bg-white" :class="item.class" :style="setStyle(item.style)">
                    <div class="module-header">
                        <div class="module-title">
                            <div class="module-title-main">
                                <tree-item
                                    @set-style="setStyle"
                                    @set-properties="setProperties"
                                    @show-toolbar="showToolBar"
                                    @hide-toolbar="hideToolBar"
                                    @show-above="showAbove"
                                    @remove-element="removeElement"
                                    @show-resize="showResize"
                                    @add-item="addItem"
                                    :item="item.content.title"
                                    :parent="item"
                                    :toolbar="{item:item.content.title,class:'',drag:false,edit:true,remove:false,above:true,resize:false}"
                                >
                                </tree-item>
                            </div>
                        </div>
                        <div class="module-right">
                            <tree-item
                                @set-style="setStyle"
                                @set-properties="setProperties"
                                @show-toolbar="showToolBar"
                                @hide-toolbar="hideToolBar"
                                @show-above="showAbove"
                                @remove-element="removeElement"
                                @show-resize="showResize"
                                @add-item="addItem"
                                :item="item.content.nav"
                                :parent="item"
                                :toolbar="{item:item.content.nav,class:'',drag:false,add:true,edit:true,remove:false,above:true,resize:false}"
                            >
                            </tree-item>
                            <a class="module-more" href="javascript:;">
                                <tree-item
                                    @set-style="setStyle"
                                    @set-properties="setProperties"
                                    @show-toolbar="showToolBar"
                                    @hide-toolbar="hideToolBar"
                                    @show-above="showAbove"
                                    @remove-element="removeElement"
                                    @show-resize="showResize"
                                    @add-item="addItem"
                                    :item="item.content.more"
                                    :parent="item"
                                    :toolbar="{item:item.content.more,class:'',drag:false,edit:true,remove:false,above:true,resize:false}"
                                >
                                </tree-item>

                            </a>
                        </div>
                    </div>
                    <div class="module-body">
                        <div class="tab-content">
                            <div class="tab-item" :class="{active:index == 0}" :key="tab.id" v-for="(tab,index) in item.content.tab.content.items">
                                <div class="lyrow" @mouseenter.stop="showToolBar(tab,$event)" @mouseleave.stop="hideToolBar(tab,$event)">
                                    <tool-bar
                                        @set-properties="setProperties"
                                        @show-toolbar="showToolBar"
                                        @hide-toolbar="hideToolBar"
                                        @show-above="showAbove"
                                        @remove-element="removeElement"
                                        @show-resize="showResize"
                                        :toolbar="{item:tab,class:'',drag:false,edit:true,remove:false,above:true,resize:false}"
                                    >
                                    </tool-bar>
                                    <div class="view">
                                        <div class="prod-content" :class="tab.class + ' ' + ( tab.content.items.length == 0 ? 'placeholder-empty' : '')" :style="setStyle(tab.style)">
                                            <div class="prod-item" :key="product.product_id" v-for="(product) in tab.content.items">
                                                <div class="prod-img">
                                                    <img :src="product.picture">
                                                </div>
                                                <div class="prod-name">{{product.name}}</div>
                                                <p class="prod-price">
                                                    <span class="strong">
                                                        <i class="money-unit">¥</i>{{product.sale_price}}
                                                    </span>
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="view" v-else-if="item.component == 'Module' && item.name == '模块三'">
                <div :id="item.id" class="module module-style-3 bg-white" :class="item.class" :style="setStyle(item.style)">
                    <div class="module-header">
                        <div class="module-title">
                            <div class="module-title-main">
                                <tree-item
                                    @set-style="setStyle"
                                    @set-properties="setProperties"
                                    @show-toolbar="showToolBar"
                                    @hide-toolbar="hideToolBar"
                                    @show-above="showAbove"
                                    @remove-element="removeElement"
                                    @show-resize="showResize"
                                    @add-item="addItem"
                                    :item="item.content.title"
                                    :parent="item"
                                    :toolbar="{item:item.content.title,class:'',drag:false,edit:true,remove:false,above:true,resize:false}"
                                >
                                </tree-item>
                            </div>
                        </div>
                        <div class="module-right">
                            <a class="module-more" href="javascript:;">
                                <tree-item
                                    @set-style="setStyle"
                                    @set-properties="setProperties"
                                    @show-toolbar="showToolBar"
                                    @hide-toolbar="hideToolBar"
                                    @show-above="showAbove"
                                    @remove-element="removeElement"
                                    @show-resize="showResize"
                                    @add-item="addItem"
                                    :item="item.content.more"
                                    :parent="item"
                                    :toolbar="{item:item.content.more,class:'',drag:false,edit:true,remove:false,above:true,resize:false}"
                                >
                                </tree-item>

                            </a>
                        </div>
                    </div>
                    <div class="module-body">
                        <div class="pic-content">
                            <div class="pic-item" :key="image.id" v-for="(image,index) in item.content.items">
                                <tree-item
                                    @set-style="setStyle"
                                    @set-properties="setProperties"
                                    @show-toolbar="showToolBar"
                                    @hide-toolbar="hideToolBar"
                                    @show-above="showAbove"
                                    @remove-element="removeElement"
                                    @show-resize="showResize"
                                    @add-item="addItem"
                                    :item="image"
                                    :parent="item"
                                    :toolbar="{item:image,class:'',drag:false,edit:true,remove:false,above:true,resize:false}"
                                >
                                </tree-item>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="view" v-else-if="item.component == 'Module' && item.name == '模块四'">
                <div :id="item.id" class="module module-style-4 bg-white" :class="item.class" :style="setStyle(item.style)">
                    <div class="module-header">
                        <div class="module-title">
                            <div class="module-title-main">
                                <tree-item
                                    @set-style="setStyle"
                                    @set-properties="setProperties"
                                    @show-toolbar="showToolBar"
                                    @hide-toolbar="hideToolBar"
                                    @show-above="showAbove"
                                    @remove-element="removeElement"
                                    @show-resize="showResize"
                                    @add-item="addItem"
                                    :item="item.content.title"
                                    :parent="item"
                                    :toolbar="{item:item.content.title,class:'',drag:false,edit:true,remove:false,above:true,resize:false}"
                                >
                                </tree-item>
                            </div>
                        </div>
                        <div class="module-right">
                            <tree-item
                                @set-style="setStyle"
                                @set-properties="setProperties"
                                @show-toolbar="showToolBar"
                                @hide-toolbar="hideToolBar"
                                @show-above="showAbove"
                                @remove-element="removeElement"
                                @show-resize="showResize"
                                @add-item="addItem"
                                :item="item.content.nav"
                                :parent="item"
                                :toolbar="{item:item.content.nav,class:'',drag:false,add:true,edit:true,remove:false,above:true,resize:false}"
                            >
                            </tree-item>
                            <a class="module-more" href="javascript:;">
                                <tree-item
                                    @set-style="setStyle"
                                    @set-properties="setProperties"
                                    @show-toolbar="showToolBar"
                                    @hide-toolbar="hideToolBar"
                                    @show-above="showAbove"
                                    @remove-element="removeElement"
                                    @show-resize="showResize"
                                    @add-item="addItem"
                                    :item="item.content.more"
                                    :parent="item"
                                    :toolbar="{item:item.content.more,class:'',drag:false,edit:true,remove:false,above:true,resize:false}"
                                >
                                </tree-item>

                            </a>
                        </div>
                    </div>
                    <div class="module-body">
                        <div class="tab-content">
                            <div class="tab-item" :class="{active:index == 0}" :key="tab.id" v-for="(tab,index) in item.content.tab.content.items">
                                <div class="lyrow" @mouseenter.stop="showToolBar(tab,$event)" @mouseleave.stop="hideToolBar(tab,$event)">
                                    <tool-bar
                                        @set-properties="setProperties"
                                        @show-toolbar="showToolBar"
                                        @hide-toolbar="hideToolBar"
                                        @show-above="showAbove"
                                        @remove-element="removeElement"
                                        @show-resize="showResize"
                                        :toolbar="{item:tab,class:'',drag:false,edit:true,remove:false,above:true,resize:false}"
                                    >
                                    </tool-bar>
                                    <div class="view">
                                        <div class="store-content" :class="tab.class + ' ' + ( tab.content.items.length == 0 ? 'placeholder-empty' : '')" :style="setStyle(tab.style)">
                                            <div class="store-item" :key="store.id" v-for="(store) in tab.content.items">
                                                <div class="store-info">
                                                    <div class="store-name">{{store.name}}</div>
                                                    <div class="store-tag">
                                                        <span class="bd-color-3" v-if="store.isself">自营</span>
                                                    </div>
                                                </div>
                                                <div class="store-logo">
                                                    <img :src="store.logo">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="view" v-else-if="item.component == 'Module' && item.name == '模块五'">
                <div :id="item.id" class="module module-style-5 bg-white">
                    <div class="module-header">
                        <div class="module-title">
                            <div class="lyrow" @mouseenter.stop="showToolBar(item.content.title,$event)" @mouseleave.stop="hideToolBar(item.content.title,$event)">
                                <tool-bar
                                    @set-properties="setProperties"
                                    @show-toolbar="showToolBar"
                                    @hide-toolbar="hideToolBar"
                                    @show-above="showAbove"
                                    @remove-element="removeElement"
                                    @show-resize="showResize"
                                    :toolbar="{item:item.content.title,class:'',drag:false,edit:true,remove:false,above:true,resize:false}"
                                >
                                </tool-bar>

                                <div class="view">
                                    <h3 :id="item.content.title.id"  class="module-title-main" :class="item.content.title.class" :style="setStyle(item.content.title.style)" v-html="item.content.title.content.html" >
                                    </h3>
                                </div>
                            </div>
                        </div>
                        <div class="module-right">
                            <div class="module-more" href="javascript:;">
                                <div class="lyrow" @mouseenter.stop="showToolBar(item.content.more,$event)" @mouseleave.stop="hideToolBar(item.content.more,$event)">
                                    <tool-bar
                                        @set-properties="setProperties"
                                        @show-toolbar="showToolBar"
                                        @hide-toolbar="hideToolBar"
                                        @show-above="showAbove"
                                        @remove-element="removeElement"
                                        @show-resize="showResize"
                                        :toolbar="{item:item.content.more,class:'',drag:false,edit:true,remove:false,above:true,resize:false}"
                                    >
                                    </tool-bar>
                                    <div class="view">
                                        <span :id="item.content.more.id" :class="item.content.more.class" :style="setStyle(item.content.more.style)" v-html="item.content.more.content.html">
                                        </span>
                                    </div>
                                </div>
                                <span class="icon icon-right-arrow"></span>
                            </div>
                        </div>
                    </div>
                    <div class="module-body">
                        <div class="lyrow" @mouseenter.stop="showToolBar(item.content.group,$event)" @mouseleave.stop="hideToolBar(item.content.group,$event)">
                            <tool-bar
                                @set-properties="setProperties"
                                @show-toolbar="showToolBar"
                                @hide-toolbar="hideToolBar"
                                @show-above="showAbove"
                                @remove-element="removeElement"
                                @show-resize="showResize"
                                @add-item="addItem"
                                :toolbar="{item:item.content.group,class:'',drag:false,add:true,edit:true,remove:false,above:true,resize:false}"
                            >
                            </tool-bar>
                            <div class="view">
                                <div class="swiper-container" :id="item.content.group.id" :class="item.content.group.class" :style="setStyle(item.content.group.style)">
                                    <div class="swiper-wrapper">
                                        <div class="swiper-slide" :key="productsIndex" v-for="(products,productsIndex) in item.content.group.content.items">
                                            <div class="lyrow" @mouseenter.stop="showToolBar(products,$event)" @mouseleave.stop="hideToolBar(products,$event)">
                                                <tool-bar
                                                    @set-properties="setProperties"
                                                    @show-toolbar="showToolBar"
                                                    @hide-toolbar="hideToolBar"
                                                    @show-above="showAbove"
                                                    @remove-element="removeElement"
                                                    @show-resize="showResize"
                                                    :toolbar="{item:products,class:'isself',drag:false,edit:true,remove:false,above:true,resize:false,style:{top:0}}"
                                                >
                                                </tool-bar>
                                                <div class="view">
                                                    <div class="prod-content">
                                                        <div class="prod-item" :class="productIndex == 0 || productIndex == 3 ? 'big-item' : 'small-item'" :key="productIndex" v-for="(product,productIndex) in products.content.items">
                                                            <div class="prod-store" v-if="productIndex == 0 || productIndex == 3">
                                                                {{product.store_name}}
                                                            </div>
                                                            <div class="prod-box">
                                                                <div class="prod-img">
                                                                    <img :src="product.picture">
                                                                </div>
                                                                <div class="prod-info">
                                                                    <div class="prod-store" v-if="productIndex != 0 && productIndex != 3">
                                                                        {{product.store_name}}
                                                                    </div>
                                                                    <div class="prod-name">{{product.name}}</div>
                                                                    <p class="prod-price">
                                                                        <span class="strong">
                                                                            <i class="money-unit">¥</i>{{product.sale_price}}
                                                                        </span>
                                                                    </p>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                        </div>

                                    </div>
                                    <div class="swiper-button-next"></div>
                                    <div class="swiper-button-prev"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="view" v-else-if="item.component == 'Module' && item.name == '模块六'">
                <div :id="item.id" class="module module-style-6">
                    <div class="module-body">
                        <div class="flex flex-between">
                            <tree-item
                                @set-style="setStyle"
                                @set-properties="setProperties"
                                @show-toolbar="showToolBar"
                                @hide-toolbar="hideToolBar"
                                @show-above="showAbove"
                                @remove-element="removeElement"
                                @show-resize="showResize"
                                @add-item="addItem"
                                :item="item.content.image"
                                :parent="item"
                                :toolbar="{item:item.content.image,class:'',drag:false,edit:true,remove:false,above:true,resize:false}"
                            >
                            </tree-item>
                            <div class="lyrow" @mouseenter.stop="showToolBar(item.content.products,$event)" @mouseleave.stop="hideToolBar(item.content.products,$event)">
                                <tool-bar
                                    @set-properties="setProperties"
                                    @show-toolbar="showToolBar"
                                    @hide-toolbar="hideToolBar"
                                    @show-above="showAbove"
                                    @remove-element="removeElement"
                                    @show-resize="showResize"
                                    @add-item="addItem"
                                    :toolbar="{item:item.content.products,class:'',drag:false,edit:true,remove:false,above:true,resize:false}"
                                >
                                </tool-bar>
                                <div class="view">
                                    <div class="prod-content" :class="item.class + ' ' + ( item.content.products.content.items.length == 0 ? 'placeholder-empty' : '')" :style="setStyle(item.content.products.style)">
                                        <div class="swiper-container" :id="item.content.products.id">
                                            <div class="swiper-wrapper">
                                                <div class="swiper-slide" :key="product.id" v-for="product in item.content.products.content.items">
                                                    <div class="prod-item">
                                                        <div class="prod-img">
                                                            <img :src="product.picture">
                                                        </div>
                                                        <div class="prod-name">{{product.name}}</div>
                                                        <p class="prod-price">
                                                            <span class="strong">
                                                                <i class="money-unit">¥</i>{{product.sale_price}}
                                                            </span>
                                                        </p>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="swiper-button-next"></div>
                                            <div class="swiper-button-prev"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
            <div class="view" v-else-if="item.component == 'Module' && item.name == '模块七'">
                <div :id="item.id" class="module module-style-7" :class="item.class" :style="setStyle(item.style)">
                    <div class="module-header bg-white">
                        <div class="module-title">
                            <div class="module-title-main">
                                <tree-item
                                    @set-style="setStyle"
                                    @set-properties="setProperties"
                                    @show-toolbar="showToolBar"
                                    @hide-toolbar="hideToolBar"
                                    @show-above="showAbove"
                                    @remove-element="removeElement"
                                    @show-resize="showResize"
                                    @add-item="addItem"
                                    :item="item.content.title"
                                    :parent="item"
                                    :toolbar="{item:item.content.title,class:'',drag:false,edit:true,remove:false,above:true,resize:false}"
                                >
                                </tree-item>
                            </div>
                        </div>
                        <div class="module-right">
                            <tree-item
                                @set-style="setStyle"
                                @set-properties="setProperties"
                                @show-toolbar="showToolBar"
                                @hide-toolbar="hideToolBar"
                                @show-above="showAbove"
                                @remove-element="removeElement"
                                @show-resize="showResize"
                                @add-item="addItem"
                                :item="item.content.nav"
                                :parent="item"
                                :toolbar="{item:item.content.nav,class:'',drag:false,add:true,edit:true,remove:false,above:true,resize:false}"
                            >
                            </tree-item>
                            <a class="module-more" href="javascript:;">
                                <tree-item
                                    @set-style="setStyle"
                                    @set-properties="setProperties"
                                    @show-toolbar="showToolBar"
                                    @hide-toolbar="hideToolBar"
                                    @show-above="showAbove"
                                    @remove-element="removeElement"
                                    @show-resize="showResize"
                                    @add-item="addItem"
                                    :item="item.content.more"
                                    :parent="item"
                                    :toolbar="{item:item.content.more,class:'',drag:false,edit:true,remove:false,above:true,resize:false}"
                                >
                                </tree-item>

                            </a>
                        </div>
                    </div>
                    <div class="module-body">
                        <div class="tab-content">
                            <div class="tab-item" :class="{active:index == 0}" :key="products.id" v-for="(products,index) in item.content.tab.content.items">
                                <div class="lyrow" @mouseenter.stop="showToolBar(products,$event)" @mouseleave.stop="hideToolBar(products,$event)">
                                    <tool-bar
                                        @set-properties="setProperties"
                                        @show-toolbar="showToolBar"
                                        @hide-toolbar="hideToolBar"
                                        @show-above="showAbove"
                                        @remove-element="removeElement"
                                        @show-resize="showResize"
                                        :toolbar="{item:products,class:'',drag:false,edit:true,remove:false,above:true,resize:false}"
                                    >
                                    </tool-bar>
                                    <div class="view">
                                        <div class="prod-content" :class="products.class + ' ' + ( products.content.items.length == 0 ? 'placeholder-empty' : '')" :style="setStyle(products.style)">
                                            <div :id="products.id" class="swiper-container">
                                                <div class="swiper-wrapper">
                                                    <div class="swiper-slide" :key="product.product_id" v-for="product in products.content.items">
                                                        <div class="prod-item">
                                                            <div class="prod-img">
                                                                <img :src="product.picture">
                                                            </div>
                                                            <div class="prod-name">{{product.name}}</div>
                                                            <p class="prod-price">
                                                                <span class="strong">
                                                                    <i class="money-unit">¥</i>{{product.sale_price}}
                                                                </span>
                                                            </p>
                                                            <div class="prod-buy">立即抢购</div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="swiper-button-next"></div>
                                                <div class="swiper-button-prev"></div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="view" v-else-if="item.component == 'Module' && item.name == '模块八'">
                <div :id="item.id" class="module module-style-8">
                    <div class="module-body">
                        <div class="lyrow" @mouseenter.stop="showToolBar(item.content.products,$event)" @mouseleave.stop="hideToolBar(item.content.products,$event)">
                            <tool-bar
                                @set-properties="setProperties"
                                @show-toolbar="showToolBar"
                                @hide-toolbar="hideToolBar"
                                @show-above="showAbove"
                                @remove-element="removeElement"
                                @show-resize="showResize"
                                :toolbar="{item:item.content.products,class:'',drag:false,edit:true,remove:false,above:true,resize:false}"
                            >
                            </tool-bar>
                            <div class="view" >
                                <div :id="item.content.products.id" class="prod-content" :class="item.class + ' ' + ( item.content.products.content.items.length == 0 ? 'placeholder-empty' : '')" :style="setStyle(item.content.products.style)">
                                    <div class="prod-item" :key="product.id" v-for="product in item.content.products.content.items">
                                        <div class="prod-img">
                                            <img :src="product.picture">
                                        </div>
                                        <p class="prod-name">{{product.name}}</p>
                                        <p class="prod-price">
                                            <span class="strong">
                                                <i class="money-unit">¥</i>{{product.sale_price}}
                                            </span>
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="view" v-else-if="item.component == 'Module' && item.name == '模块九'">
                <div :id="item.id" class="module module-style-9" :class="item.class" :style="setStyle(item.style)">
                    <div class="module-header bg-white flex flex-between">
                        <div class="lyrow" style="width: 100%" @mouseenter.stop="showToolBar(item.content.nav,$event)" @mouseleave.stop="hideToolBar(item.content.nav,$event)">
                            <tool-bar
                                @set-properties="setProperties"
                                @show-toolbar="showToolBar"
                                @hide-toolbar="hideToolBar"
                                @show-above="showAbove"
                                @remove-element="removeElement"
                                @show-resize="showResize"
                                @add-item="addItem"
                                :toolbar="{item:item.content.nav,class:'',drag:false,add:true,edit:true,remove:false,above:true,resize:false}"
                            >
                            </tool-bar>
                            <div class="view">
                                <ul class="nav-content">
                                    <li class="nav-item" :class="{active:index == 0}" :key="nav.id" v-for="(nav,index) in item.content.nav.content.items">
                                        <div class="lyrow" style="width: 100%" @mouseenter.stop="showToolBar(nav,$event)" @mouseleave.stop="hideToolBar(nav,$event)">
                                            <tool-bar
                                                @set-properties="setProperties"
                                                @show-toolbar="showToolBar"
                                                @hide-toolbar="hideToolBar"
                                                @show-above="showAbove"
                                                @remove-element="removeElement"
                                                @show-resize="showResize"
                                                @add-item="addItem"
                                                :toolbar="{item:nav,class:'',drag:false,add:false,edit:true,remove:true,above:true,resize:false}"
                                            >
                                            </tool-bar>
                                            <div class="view">
                                                <tree-item
                                                    @set-style="setStyle"
                                                    @set-properties="setProperties"
                                                    @show-toolbar="showToolBar"
                                                    @hide-toolbar="hideToolBar"
                                                    @show-above="showAbove"
                                                    @remove-element="removeElement"
                                                    @show-resize="showResize"
                                                    @add-item="addItem"
                                                    :item="nav.content.title"
                                                    :parent="nav"
                                                    :toolbar="{item:nav.content.title,class:'',drag:false,edit:true,remove:false,above:true,resize:false}"
                                                >
                                                </tree-item>
                                                <tree-item
                                                    @set-style="setStyle"
                                                    @set-properties="setProperties"
                                                    @show-toolbar="showToolBar"
                                                    @hide-toolbar="hideToolBar"
                                                    @show-above="showAbove"
                                                    @remove-element="removeElement"
                                                    @show-resize="showResize"
                                                    @add-item="addItem"
                                                    :item="nav.content.text"
                                                    :parent="nav"
                                                    :toolbar="{item:nav.content.text,class:'',drag:false,edit:true,remove:false,above:true,resize:false}"
                                                >
                                                </tree-item>
                                            </div>
                                        </div>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <div class="module-body ">
                        <div class="tab-content">
                            <div class="tab-item" :class="{active:index == 0}" :key="products.id" v-for="(products,index) in item.content.tab.content.items">
                                <div class="lyrow" @mouseenter.stop="showToolBar(products,$event)" @mouseleave.stop="hideToolBar(products,$event)">
                                    <tool-bar
                                        @set-properties="setProperties"
                                        @show-toolbar="showToolBar"
                                        @hide-toolbar="hideToolBar"
                                        @show-above="showAbove"
                                        @remove-element="removeElement"
                                        @show-resize="showResize"
                                        :toolbar="{item:products,class:'',drag:false,edit:true,remove:false,above:true,resize:false}"
                                    >
                                    </tool-bar>
                                    <div class="view">
                                        <div class="prod-content" :class="{'placeholder-empty' : !products.content.items.length }">
                                            <div class="prod-item" :key="product.product_id" v-for="(product) in products.content.items">
                                                <div class="prod-img">
                                                    <img :src="product.picture">
                                                </div>
                                                <div class="prod-name">{{product.name}}</div>
                                                <p class="prod-price">
                                                    <span class="strong">
                                                        <i class="money-unit">¥</i>{{product.sale_price}}
                                                    </span>
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="view" v-else-if="item.component == 'Module' && item.name == '模块十'">
                <div :id="item.id" class="module module-style-10" :class="item.class" :style="setStyle(item.style)">
                    <div class="module-body">
                        <div class="lyrow" @mouseenter.stop="showToolBar(item.content.brand,$event)" @mouseleave.stop="hideToolBar(item.content.brand,$event)">
                            <tool-bar
                                @set-properties="setProperties"
                                @show-toolbar="showToolBar"
                                @hide-toolbar="hideToolBar"
                                @show-above="showAbove"
                                @remove-element="removeElement"
                                @show-resize="showResize"
                                :toolbar="{item:item.content.brand,class:'',drag:false,edit:true,remove:false,above:true,resize:false}"
                            >
                            </tool-bar>
                            <div class="view">
                                <div class="brand">
                                    <div class="brand-content">
                                        <div class="brand-item" :key="brand.id" v-for="(brand,index) in item.content.brand.content.items">
                                            <div class="brand-front">
                                                <img :src="brand.logo">
                                            </div>
                                            <div class="brand-back">
                                                <div class="brand-name">{{brand.name}}</div>
                                                <div class="brand-btn">点击进入</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="view" v-else-if="item.component == 'Module' && item.name == '模块十一'">
                <div :id="item.id" class="module module-style-11 bg-white">
                    <div class="module-header">
                        <div class="module-title">
                            <div class="module-title-main">
                                <tree-item
                                    @set-style="setStyle"
                                    @set-properties="setProperties"
                                    @show-toolbar="showToolBar"
                                    @hide-toolbar="hideToolBar"
                                    @show-above="showAbove"
                                    @remove-element="removeElement"
                                    @show-resize="showResize"
                                    @add-item="addItem"
                                    :item="item.content.title"
                                    :parent="item"
                                    :toolbar="{item:item.content.title,class:'',drag:false,edit:true,remove:false,above:true,resize:false}"
                                >
                                </tree-item>
                            </div>
                        </div>
                        <div class="module-right">
                            <a class="module-more" href="javascript:;">
                                <tree-item
                                    @set-style="setStyle"
                                    @set-properties="setProperties"
                                    @show-toolbar="showToolBar"
                                    @hide-toolbar="hideToolBar"
                                    @show-above="showAbove"
                                    @remove-element="removeElement"
                                    @show-resize="showResize"
                                    @add-item="addItem"
                                    :item="item.content.more"
                                    :parent="item"
                                    :toolbar="{item:item.content.more,class:'',drag:false,edit:true,remove:false,above:true,resize:false}"
                                >
                                </tree-item>
                            </a>
                        </div>
                    </div>
                    <div class="module-body">
                        <div class="lyrow" @mouseenter.stop="showToolBar(item.content.stores,$event)" @mouseleave.stop="hideToolBar(item.content.stores,$event)">
                            <tool-bar
                                @set-properties="setProperties"
                                @show-toolbar="showToolBar"
                                @hide-toolbar="hideToolBar"
                                @show-above="showAbove"
                                @remove-element="removeElement"
                                @show-resize="showResize"
                                :toolbar="{item:item.content.stores,class:'',drag:false,edit:true,remove:false,above:true,resize:false}"
                            >
                            </tool-bar>
                            <div class="view" >
                                <div class="store-content">
                                    <div class="store-item" :key="store.id" v-for="(store) in item.content.stores.content.items">
                                        <div class="store-logo">
                                            <img :src="store.logo">
                                        </div>
                                        <div class="store-info">
                                            <p class="store-name">{{store.name}}</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="view" v-else-if="item.component == 'Module' && item.name == '模块十二'">
                <div :id="item.id" class="module module-style-12">
                    <div class="module-body">
                        <div class="image-content">
                            <div class="image-item zoom" :key="image.id" v-for="image in item.content">
                                <tree-item
                                        @set-style="setStyle"
                                        @set-properties="setProperties"
                                        @show-toolbar="showToolBar"
                                        @hide-toolbar="hideToolBar"
                                        @show-above="showAbove"
                                        @remove-element="removeElement"
                                        @show-resize="showResize"
                                        @add-item="addItem"
                                        :item="image"
                                        :toolbar="{item:image,class:'',drag:false,edit:true,remove:false,above:true,resize:true}"
                                >
                                </tree-item>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="view" v-else-if="item.component == 'Module' && item.name == '模块十三'">
                <div :id="item.id" class="module module-style-13">
                    <div class="module-header">
                        <div class="module-title">
                            <div class="module-title-main">
                                <tree-item
                                        @set-style="setStyle"
                                        @set-properties="setProperties"
                                        @show-toolbar="showToolBar"
                                        @hide-toolbar="hideToolBar"
                                        @show-above="showAbove"
                                        @remove-element="removeElement"
                                        @show-resize="showResize"
                                        @add-item="addItem"
                                        :item="item.content.title"
                                        :parent="item"
                                        :toolbar="{item:item.content.title,class:'',drag:false,edit:true,remove:false,above:true,resize:false}"
                                >
                                </tree-item>
                            </div>
                        </div>
                        <tree-item
                            @set-style="setStyle"
                            @set-properties="setProperties"
                            @show-toolbar="showToolBar"
                            @hide-toolbar="hideToolBar"
                            @show-above="showAbove"
                            @remove-element="removeElement"
                            @show-resize="showResize"
                            @add-item="addItem"
                            :item="item.content.nav"
                            :parent="item"
                            :toolbar="{item:item.content.nav,class:'',drag:false,edit:true,remove:false,above:true,resize:false}"
                        >
                        </tree-item>
                    </div>
                    <div class="module-body">
                        <div class="left">
                            <tree-item
                                @set-style="setStyle"
                                @set-properties="setProperties"
                                @show-toolbar="showToolBar"
                                @hide-toolbar="hideToolBar"
                                @show-above="showAbove"
                                @remove-element="removeElement"
                                @show-resize="showResize"
                                @add-item="addItem"
                                :item="item.content.left"
                                :parent="item"
                                :toolbar="{item:item.content.left,class:'',drag:false,edit:true,remove:false,above:true,resize:false}"
                            >
                            </tree-item>
                        </div>
                        <div class="center">
                            <tree-item
                                    @set-style="setStyle"
                                    @set-properties="setProperties"
                                    @show-toolbar="showToolBar"
                                    @hide-toolbar="hideToolBar"
                                    @show-above="showAbove"
                                    @remove-element="removeElement"
                                    @show-resize="showResize"
                                    @add-item="addItem"
                                    :item="item.content.center"
                                    :parent="item"
                                    :toolbar="{item:item.content.center,class:'',drag:false,edit:true,remove:false,above:true,resize:true}"
                            >
                            </tree-item>
                        </div>
                        <div class="right">
                            <tree-item
                                @set-style="setStyle"
                                @set-properties="setProperties"
                                @show-toolbar="showToolBar"
                                @hide-toolbar="hideToolBar"
                                @show-above="showAbove"
                                @remove-element="removeElement"
                                @show-resize="showResize"
                                @add-item="addItem"
                                :item="item.content.right"
                                :parent="item"
                                :toolbar="{item:item.content.right,class:'',drag:false,edit:true,remove:false,above:true,resize:true}"
                            >
                            </tree-item>
                        </div>
                    </div>
                </div>
            </div>
            <div class="view" v-else-if="item.component == 'Module' && item.name == '模块十四'">
                <div :id="item.id" class="module module-style-14">
                    <div class="module-header">
                        <div class="module-title">
                            <div class="module-title-main">
                                <tree-item
                                        @set-style="setStyle"
                                        @set-properties="setProperties"
                                        @show-toolbar="showToolBar"
                                        @hide-toolbar="hideToolBar"
                                        @show-above="showAbove"
                                        @remove-element="removeElement"
                                        @show-resize="showResize"
                                        @add-item="addItem"
                                        :item="item.content.title"
                                        :parent="item"
                                        :toolbar="{item:item.content.title,class:'',drag:false,edit:true,remove:false,above:true,resize:false}"
                                >
                                </tree-item>
                            </div>
                        </div>
                        <tree-item
                                @set-style="setStyle"
                                @set-properties="setProperties"
                                @show-toolbar="showToolBar"
                                @hide-toolbar="hideToolBar"
                                @show-above="showAbove"
                                @remove-element="removeElement"
                                @show-resize="showResize"
                                @add-item="addItem"
                                :item="item.content.nav"
                                :parent="item"
                                :toolbar="{item:item.content.nav,class:'',drag:false,edit:true,remove:false,above:true,resize:false}"
                        >
                        </tree-item>
                    </div>
                    <div class="module-body">
                        <div class="left">
                            <tree-item
                                    @set-style="setStyle"
                                    @set-properties="setProperties"
                                    @show-toolbar="showToolBar"
                                    @hide-toolbar="hideToolBar"
                                    @show-above="showAbove"
                                    @remove-element="removeElement"
                                    @show-resize="showResize"
                                    @add-item="addItem"
                                    :item="item.content.left"
                                    :parent="item"
                                    :toolbar="{item:item.content.left,class:'',drag:false,edit:true,remove:false,above:true,resize:false}"
                            >
                            </tree-item>
                        </div>
                        <div class="right">
                            <tree-item
                                    @set-style="setStyle"
                                    @set-properties="setProperties"
                                    @show-toolbar="showToolBar"
                                    @hide-toolbar="hideToolBar"
                                    @show-above="showAbove"
                                    @remove-element="removeElement"
                                    @show-resize="showResize"
                                    @add-item="addItem"
                                    :item="item.content.right"
                                    :parent="item"
                                    :toolbar="{item:item.content.right,class:'',drag:false,edit:true,remove:false,above:true,resize:true}"
                            >
                            </tree-item>
                        </div>
                    </div>
                </div>
            </div>
            <div class="view" v-else-if="item.component == 'Module' && item.name == '模块十五'">
                <div :id="item.id" class="module module-style-15">
                    <div class="module-header">
                        <div class="module-title">
                            <div class="module-title-main">
                                <tree-item
                                        @set-style="setStyle"
                                        @set-properties="setProperties"
                                        @show-toolbar="showToolBar"
                                        @hide-toolbar="hideToolBar"
                                        @show-above="showAbove"
                                        @remove-element="removeElement"
                                        @show-resize="showResize"
                                        @add-item="addItem"
                                        :item="item.content.title"
                                        :parent="item"
                                        :toolbar="{item:item.content.title,class:'',drag:false,edit:true,remove:false,above:true,resize:false}"
                                >
                                </tree-item>
                            </div>
                        </div>
                        <tree-item
                                @set-style="setStyle"
                                @set-properties="setProperties"
                                @show-toolbar="showToolBar"
                                @hide-toolbar="hideToolBar"
                                @show-above="showAbove"
                                @remove-element="removeElement"
                                @show-resize="showResize"
                                @add-item="addItem"
                                :item="item.content.nav"
                                :parent="item"
                                :toolbar="{item:item.content.nav,class:'',drag:false,edit:true,remove:false,above:true,resize:false}"
                        >
                        </tree-item>
                    </div>
                    <div class="module-body">
                        <div class="left">
                            <tree-item
                                    @set-style="setStyle"
                                    @set-properties="setProperties"
                                    @show-toolbar="showToolBar"
                                    @hide-toolbar="hideToolBar"
                                    @show-above="showAbove"
                                    @remove-element="removeElement"
                                    @show-resize="showResize"
                                    @add-item="addItem"
                                    :item="item.content.left"
                                    :parent="item"
                                    :toolbar="{item:item.content.left,class:'',drag:false,edit:true,remove:false,above:true,resize:false}"
                            >
                            </tree-item>
                        </div>
                        <div class="right">
                            <tree-item
                                    @set-style="setStyle"
                                    @set-properties="setProperties"
                                    @show-toolbar="showToolBar"
                                    @hide-toolbar="hideToolBar"
                                    @show-above="showAbove"
                                    @remove-element="removeElement"
                                    @show-resize="showResize"
                                    @add-item="addItem"
                                    :item="item.content.right"
                                    :parent="item"
                                    :toolbar="{item:item.content.right,class:'',drag:false,edit:true,remove:false,above:true,resize:true}"
                            >
                            </tree-item>
                        </div>
                    </div>
                </div>
            </div>
            <div class="view" v-else-if="item.component == 'Module' && item.name == '模块十六'">
                <div :id="item.id" class="module module-style-16">
                    <div class="module-header">
                        <div class="module-title">
                            <div class="module-title-main">
                                <tree-item
                                        @set-style="setStyle"
                                        @set-properties="setProperties"
                                        @show-toolbar="showToolBar"
                                        @hide-toolbar="hideToolBar"
                                        @show-above="showAbove"
                                        @remove-element="removeElement"
                                        @show-resize="showResize"
                                        @add-item="addItem"
                                        :item="item.content.title"
                                        :parent="item"
                                        :toolbar="{item:item.content.title,class:'',drag:false,edit:true,remove:false,above:true,resize:false}"
                                >
                                </tree-item>
                            </div>
                        </div>
                        <tree-item
                                @set-style="setStyle"
                                @set-properties="setProperties"
                                @show-toolbar="showToolBar"
                                @hide-toolbar="hideToolBar"
                                @show-above="showAbove"
                                @remove-element="removeElement"
                                @show-resize="showResize"
                                @add-item="addItem"
                                :item="item.content.nav"
                                :parent="item"
                                :toolbar="{item:item.content.nav,class:'',drag:false,edit:true,remove:false,above:true,resize:false}"
                        >
                        </tree-item>
                    </div>
                    <div class="module-body">
                        <div class="left">
                            <tree-item
                                    @set-style="setStyle"
                                    @set-properties="setProperties"
                                    @show-toolbar="showToolBar"
                                    @hide-toolbar="hideToolBar"
                                    @show-above="showAbove"
                                    @remove-element="removeElement"
                                    @show-resize="showResize"
                                    @add-item="addItem"
                                    :item="item.content.left"
                                    :parent="item"
                                    :toolbar="{item:item.content.left,class:'',drag:false,edit:true,remove:false,above:true,resize:false}"
                            >
                            </tree-item>
                        </div>
                        <div class="center">
                            <tree-item
                                    @set-style="setStyle"
                                    @set-properties="setProperties"
                                    @show-toolbar="showToolBar"
                                    @hide-toolbar="hideToolBar"
                                    @show-above="showAbove"
                                    @remove-element="removeElement"
                                    @show-resize="showResize"
                                    @add-item="addItem"
                                    :item="item.content.center"
                                    :parent="item"
                                    :toolbar="{item:item.content.center,class:'',drag:false,edit:true,remove:false,above:true,resize:true}"
                            >
                            </tree-item>
                        </div>
                        <div class="right">
                            <tree-item
                                    @set-style="setStyle"
                                    @set-properties="setProperties"
                                    @show-toolbar="showToolBar"
                                    @hide-toolbar="hideToolBar"
                                    @show-above="showAbove"
                                    @remove-element="removeElement"
                                    @show-resize="showResize"
                                    @add-item="addItem"
                                    :item="item.content.right"
                                    :parent="item"
                                    :toolbar="{item:item.content.right,class:'',drag:false,edit:true,remove:false,above:true,resize:true}"
                            >
                            </tree-item>
                        </div>
                    </div>
                </div>
            </div>
            <div class="view" v-else-if="item.component == 'Module' && item.name == '模块十七'">
                <div :id="item.id" class="module module-style-17 bg-white">
                    <div class="module-body">
                        <tree-item
                                @set-style="setStyle"
                                @set-properties="setProperties"
                                @show-toolbar="showToolBar"
                                @hide-toolbar="hideToolBar"
                                @show-above="showAbove"
                                @remove-element="removeElement"
                                @show-resize="showResize"
                                @add-item="addItem"
                                :item="item.content.banner"
                                :parent="item"
                                :toolbar="{item:item.content.banner,class:'',drag:false,edit:true,remove:false,above:true,resize:true}"
                        >
                        </tree-item>
                    </div>
                </div>
            </div>
            <div class="view" v-else>
                <h3>error module</h3>
            </div>
        </div>
    </script>
    <script type="text/x-template" id="toolbar-template">
        <div class="toolbar" :class="toolbar.class" :style="toolbar.style">
            <span class="label" v-if="toolbar.item.name">{{toolbar.item.name}}</span>
            <a href="javascript:;" class="above label" title="上级" @click.stop="showAbove($event)" v-if="toolbar.above">
                <svg t="1627616658369" class="icon" viewBox="0 0 1024 1024" version="1.1" xmlns="http://www.w3.org/2000/svg" p-id="4215" width="20" height="20"><path d="M575.936 895.936c-70.656 0-128-57.344-128-128L447.936 512l320 0L383.936 0.064 0 512l320 0 0 255.936c0 141.376 114.624 256 256 256l448 0 0-128L575.936 895.936 575.936 895.936zM575.936 895.936" p-id="4216" fill="#262626"></path></svg>
            </a>
            <a href="javascript:;" class="handle label" title="拖动" v-if="toolbar.drag">
                <svg t="1627616345907" viewBox="0 0 1024 1024" version="1.1" xmlns="http://www.w3.org/2000/svg" p-id="1767" width="20" height="20"><path d="M476.5 924V100c0-19.8 16.2-36 36-36s36 16.2 36 36v824c0 19.8-16.2 36-36 36s-36-16.2-36-36z" p-id="1768" fill="#262626"></path><path d="M100.5 476h824c19.8 0 36 16.2 36 36s-16.2 36-36 36h-824c-19.8 0-36-16.2-36-36s16.2-36 36-36zM690.1 797.6L538.4 949.3c-14.3 14.3-37.4 14.3-51.7 0L334.2 796.8c-14.3-14.3-14.6-37.9 0-52 14.1-13.5 36.5-13.4 50.4 0.5l117.6 117.6c5.8 5.8 15.1 5.8 20.8 0l115.6-115.6c14.3-14.3 37.9-14.6 52 0 13.5 14.1 13.4 36.5-0.5 50.3zM333.7 226.4L485.4 74.7c14.3-14.3 37.4-14.3 51.7 0l152.5 152.5c14.3 14.3 14.6 37.9 0 52-14.1 13.5-36.5 13.4-50.4-0.5L521.6 161.1c-5.8-5.8-15.1-5.8-20.8 0L385.1 276.7c-14.3 14.3-37.9 14.6-52 0-13.4-14.1-13.3-36.5 0.6-50.3z" p-id="1769" fill="#262626"></path><path d="M226.7 690.1L75.1 538.4c-14.3-14.3-14.3-37.4 0-51.7l152.5-152.5c14.3-14.3 37.9-14.6 52 0 13.5 14.1 13.4 36.5-0.5 50.4L161.5 502.2c-5.8 5.8-5.8 15.1 0 20.8l115.6 115.6c14.3 14.3 14.6 37.9 0 52-14.1 13.5-36.5 13.4-50.4-0.5zM798.1 333.7l151.7 151.7c14.3 14.3 14.3 37.4 0 51.7L797.3 689.6c-14.3 14.3-37.9 14.6-52 0-13.5-14.1-13.4-36.5 0.5-50.4l117.6-117.6c5.8-5.8 5.8-15.1 0-20.8L747.8 385.1c-14.3-14.3-14.6-37.9 0-52 14.1-13.4 36.5-13.3 50.3 0.6z" p-id="1770" fill="#262626"></path></svg>
            </a>
            <a href="javascript:;" class="edit label" title="编辑" @click.stop="setProperties(toolbar.item)" v-if="toolbar.edit">
                <svg t="1627616514839" class="icon" viewBox="0 0 1024 1024" version="1.1" xmlns="http://www.w3.org/2000/svg" p-id="2676" width="20" height="20"><path d="M964.096 496.360727L705.652364 754.292364a45.661091 45.661091 0 0 1-64.628364-64.488728L899.490909 431.872a45.637818 45.637818 0 0 1 64.605091 64.488727zM581.818182 861.090909a46.545455 46.545455 0 1 1 46.545454-46.545454 46.545455 46.545455 0 0 1-46.545454 46.545454zM256 605.090909h232.727273a23.272727 23.272727 0 0 1 0 46.545455H256a23.272727 23.272727 0 0 1 0-46.545455z m372.363636-325.818182H256a23.272727 23.272727 0 0 1 0-46.545454h372.363636a23.272727 23.272727 0 0 1 0 46.545454z m0 186.181818H256a23.272727 23.272727 0 0 1 0-46.545454h372.363636a23.272727 23.272727 0 0 1 0 46.545454z m162.909091-46.545454a46.545455 46.545455 0 0 1-46.545454-46.545455V139.636364a46.545455 46.545455 0 0 0-46.545455-46.545455H186.181818a46.545455 46.545455 0 0 0-46.545454 46.545455v744.727272a46.545455 46.545455 0 0 0 46.545454 46.545455h512a46.545455 46.545455 0 0 0 46.545455-46.545455v-69.818181a46.545455 46.545455 0 0 1 93.090909 0v116.363636a93.090909 93.090909 0 0 1-93.090909 93.090909H139.636364a93.090909 93.090909 0 0 1-93.090909-93.090909V93.090909a93.090909 93.090909 0 0 1 93.090909-93.090909h605.090909a93.090909 93.090909 0 0 1 93.090909 93.090909v279.272727a46.545455 46.545455 0 0 1-46.545455 46.545455z" p-id="2677" fill="#262626"></path></svg>
            </a>
            <a href="javascript:;" class="remove label" title="删除" @click="removeElement(toolbar.item)" v-if="toolbar.remove">
                <svg t="1627616596581" class="icon" viewBox="0 0 1024 1024" version="1.1" xmlns="http://www.w3.org/2000/svg" p-id="3720" width="20" height="20"><path d="M517.59 21.609c-100.299 0-181.703 79.514-185.167 179.34H98.603c-25.979 0-47.235 21.099-47.235 47.236 0 25.98 21.099 47.237 47.236 47.237h52.117v528.416c0 99.196 67.233 180.285 150.37 180.285h423.55c82.98 0 150.37-80.616 150.37-180.285V295.737h47.236c25.98 0 47.236-21.1 47.236-47.237 0-25.98-21.099-47.236-47.236-47.236H702.441C699.449 101.124 617.888 21.61 517.59 21.61z m-96.677 179.34c3.464-51.172 45.19-90.85 96.834-90.85s93.37 39.835 96.362 90.85H420.913z m-119.98 714.842c-29.444 0-61.88-37.789-61.88-91.953V295.737h547.311V824.31c0 54.007-32.436 91.954-61.88 91.954H300.933v-0.473z m0 0" p-id="3721" fill="#262626"></path><path d="M364.387 802.267c21.57 0 39.363-21.571 39.363-48.653V476.022c0-27.082-17.635-48.654-39.363-48.654-21.572 0-39.364 21.572-39.364 48.654v277.592c0 26.924 17.32 48.653 39.364 48.653z m142.496 0c21.571 0 39.363-21.571 39.363-48.653V476.022c0-27.082-17.635-48.654-39.363-48.654-21.571 0-39.364 21.572-39.364 48.654v277.592c0 26.924 17.793 48.653 39.364 48.653z m149.896 0c21.571 0 39.364-21.571 39.364-48.653V476.022c0-27.082-17.635-48.654-39.364-48.654-21.571 0-39.363 21.572-39.363 48.654v277.592c0 26.924 17.162 48.653 39.363 48.653z m0 0" p-id="3722" fill="#262626"></path></svg>
            </a>
            <a href="javascript:;" class="resize label" title="尺寸" @click.stop="showResize(toolbar.item)" v-if="toolbar.resize">
                <svg t="1628158174666" class="icon" viewBox="0 0 1024 1024" version="1.1" xmlns="http://www.w3.org/2000/svg" p-id="1182" width="18" height="18"><path d="M725.333333 213.333333H298.666667v85.333334h-85.333334v426.666666h85.333334v85.333334h426.666666v-85.333334h85.333334V298.666667h-85.333334v-85.333334z m0-85.333333V64h234.666667v234.666667h-64v426.666666h64v234.666667H725.333333v-64H298.666667v64H64V725.333333h64V298.666667H64V64h234.666667v64h426.666666zM149.333333 213.333333h64V149.333333H149.333333v64z m0 661.333334h64v-64H149.333333v64z m661.333334 0h64v-64h-64v64z m0-725.333334v64h64V149.333333h-64z" p-id="1183" fill="#262626"></path></svg>
            </a>
            <a href="javascript:;" title="添加" @click.stop="addItem(toolbar.item)" v-if="toolbar.add">
                <svg t="1627974426136" class="icon" viewBox="0 0 1105 1024" version="1.1" xmlns="http://www.w3.org/2000/svg" p-id="3814" width="20" height="20"><path d="M1064.17324 243.437442h-119.495855v119.630575a41.358769 41.358769 0 0 1-82.690594 0V243.437442h-119.522799a41.224049 41.224049 0 1 1 0-82.448098h119.522799V41.358769a41.358769 41.358769 0 0 1 82.690594 0v118.552822h119.495855a41.250993 41.250993 0 0 1 41.358769 41.493487 41.978477 41.978477 0 0 1-41.358769 42.032364z m-563.125904-134.988554H179.661413c-27.105486 0-66.308749-4.041573-82.31338 7.274833-16.974609 12.12472-15.331035 32.06315-15.331035 60.623602v696.228391a88.914616 88.914616 0 0 0 9.080068 56.043152c10.777529 13.471912 30.257913 13.202473 54.776793 13.202473H902.618077c28.371846 0 48.256387 1.347191 60.165557-15.357979a146.52051 146.52051 0 0 0 7.382607-70.323378v-136.066307c0-43.110117-5.14627-74.364952 26.701329-87.567426a31.820655 31.820655 0 0 1 17.028496-2.155506 37.721352 37.721352 0 0 1 33.760611 21.824497 105.350349 105.350349 0 0 1 3.421865 37.182476v161.393501a357.409814 357.409814 0 0 1-2.290225 74.364952 122.055519 122.055519 0 0 1-40.011577 67.09012 136.012419 136.012419 0 0 1-56.582029 28.291014 308.937877 308.937877 0 0 1-63.856861 2.155506H153.256466a259.846231 259.846231 0 0 1-57.336455-2.963821 123.941587 123.941587 0 0 1-89.965426-84.334166 269.815445 269.815445 0 0 1-4.822944-71.401132V191.97474c0-18.052362 0.188607-36.374161 0.296382-54.695961a153.579792 153.579792 0 0 1 10.211709-37.182476 126.635969 126.635969 0 0 1 71.239468-65.742928 136.901566 136.901566 0 0 1 22.120879-5.658203c3.502697-0.269438 7.005394-0.808315 10.508091-1.077753h354.634601c39.068544 0 72.748323-5.927641 84.846099 22.363373a45.804499 45.804499 0 0 1 3.421865 24.788317c-5.227102 29.638205-22.525036 33.679779-57.336455 33.679779z" p-id="3815" fill="#262626"></path></svg>
            </a>
        </div>
    </script>
    <script src="/shop_admin/static/src/default/layoutit/js/html5shiv.js"></script>
    <script src="/shop_admin/static/src/default/layoutit/js/jquery-3.6.0.min.js"></script>
    <script src="/shop_admin/static/src/default/layoutit/jquery-ui/jquery-ui.js"></script>
    <script src="/shop_admin/static/src/default/layoutit/js/bootstrap-pagination.js"></script>
    <script src="/shop_admin/static/src/default/layoutit/jQuery-File-Upload/js/vendor/jquery.ui.widget.js"></script>
    <script src="/shop_admin/static/src/default/layoutit/jQuery-File-Upload/js/jquery.iframe-transport.js"></script>
    <script src="/shop_admin/static/src/default/layoutit/jQuery-File-Upload/js/jquery.fileupload.js"></script>
    <script src="/shop_admin/static/src/default/layoutit/sortablejs/Sortable.min.js"></script>
    <script src="/shop_admin/static/src/default/layoutit/switchery/dist/switchery.js"></script>
    <script src="/shop_admin/static/src/default/layoutit/jquery-treegrid/js/jquery.treegrid.js"></script>
    <script src="/shop_admin/static/src/default/layoutit/swiper/swiper-bundle.js"></script>
    <script src="/shop_admin/static/src/default/layoutit/pickr/dist/pickr.min.js"></script>
    <script src="/shop_admin/static/src/default/layoutit/pickr/dist/pickr.es5.min.js"></script>
    <script src="/shop_admin/static/src/default/layoutit/select2/js/select2.min.js"></script>
    <script src="/shop_admin/static/src/default/layoutit/select2/js/i18n/zh-CN.js"></script>
    <script src="/shop_admin/static/src/default/layoutit/tinymce/js/tinymce/tinymce.min.js"></script>
    <script src="/shop_admin/static/src/default/layoutit/js/data.js?id=<?=rand(0,10000000000)?>"></script>
    <script src="/shop_admin/static/src/default/layoutit/js/app.js?id=<?=rand(0,10000000000)?>"></script>
</body>
</html>
