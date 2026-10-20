
<link rel="stylesheet" href="<?=$this->css('citylist')?>">
<div class="container J_category category-index">
    <div class="page index" data-reactroot="">
    <div class="citylist">
        <h3 class="l-attr">
            <?=__('热门分站')?>：
        </h3>
        <p class="r-info">
        <?php foreach ($data['hot_lists'] as $key => $val) :?>
            <a class="link city" href="<?php if( $val['subsite_domain']): ?>//<?=$val['subsite_domain']?><?php else :?> <?=Zero_Registry::get('base_url').'?subsite_id='.$val['subsite_id']?><?php endif;?>" data-id="<?=$val['subsite_id']?>" data-domain="<?=$val['subsite_domain']?>" ><?=$val['subsite_name']?></a>
        <?php endforeach;?>
        </p>
    </div>
        <div class="citylist">
            <h3 class="l-attr">
                <?=__('全国分站')?>： <a class="link city" href="<?=Zero_Registry::get('base_url').'?subsite_id='.'0' ?>" data-id="0">全国</a>
            </h3>
        </div>
    <div class="alphabet">
        <h3 class="l-attr">
            <?=__('按拼音首字母选择')?>：
        </h3>
        <p class="r-info">
            <span class="letter">
                <a href="#A">A</a>
            </span>
            <span class="letter">
                <a href="#B">B</a>
            </span>
            <span class="letter">
                <a href="#C">C</a>
            </span>
            <span class="letter">
                <a href="#D">D</a>
            </span>
            <span class="letter">
                <a href="#E">E</a>
            </span>
            <span class="letter">
                <a href="#F">F</a>
            </span>
            <span class="letter">
                <a href="#G">G</a>
            </span>
            <span class="letter">
                <a href="#H">H</a>
            </span>
            <span class="letter">
                <a href="#J">J</a>
            </span>
            <span class="letter">
                <a href="#K">K</a>
            </span>
            <span class="letter">
                <a href="#L">L</a>
            </span>
            <span class="letter">
                <a href="#M">M</a>
            </span>
            <span class="letter">
                <a href="#N">N</a>
            </span>
            <span class="letter">
                <a href="#P">P</a>
            </span>
            <span class="letter">
                <a href="#Q">Q</a>
            </span>
            <span class="letter">
                <a href="#R">R</a>
            </span>
            <span class="letter">
                <a href="#S">S</a>
            </span>
            <span class="letter">
                <a href="#T">T</a>
            </span>
            <span class="letter">
                <a href="#W">W</a>
            </span>
            <span class="letter">
                <a href="#X">X</a>
            </span>
            <span class="letter">
                <a href="#Y">Y</a>
            </span>
            <span class="letter">
                <a href="#Z">Z</a>
            </span>
        </p>
    </div>
    <div class="alphabet-city-area">
        <?php foreach ($data['city_lists'] as $key => $rows ) :?>
        <div class="city-area" id="<?=$key?>">
            <span class="city-label">
                <?=$key?>
            </span>
            <span class="cities">
            <?php foreach ($rows as $k => $val ) :?>
                <a class="link city" href="<?php if( $val['subsite_domain']): ?>//<?=$val['subsite_domain']?><?php else :?> <?=Zero_Registry::get('base_url').'?subsite_id='.$val['subsite_id']?><?php endif;?>" data-id="<?=$val['subsite_id']?>" data-domain="<?=$val['subsite_domain']?>" ><?=$val['subsite_name']?></a>
            <?php endforeach;?>
            </span>
        </div>
        <?php endforeach;?>

        
       <!--  <div class="city-area" id="city-B">
            <span class="city-label">
                B
            </span>
            <span class="cities">
                <a href="//bj.meituan.com" class="link city sa-city">
                    北京
                </a>
                <a href="//bt.meituan.com" class="link city ">
                    包头
                </a>
                <a href="//bd.meituan.com" class="link city ">
                    保定
                </a>
                <a href="//bengbu.meituan.com" class="link city ">
                    蚌埠
                </a>
                <a href="//bozhou.meituan.com" class="link city ">
                    亳州
                </a>
                <a href="//bz.meituan.com" class="link city ">
                    滨州
                </a>
                <a href="//baoji.meituan.com" class="link city ">
                    宝鸡
                </a>
                <a href="//bc.meituan.com" class="link city ">
                    白城
                </a>
                <a href="//hbbazhou.meituan.com" class="link city ">
                    霸州
                </a>
                <a href="//byne.meituan.com" class="link city ">
                    巴彦淖尔
                </a>
                <a href="//bh.meituan.com" class="link city ">
                    北海
                </a>
                <a href="//baise.meituan.com" class="link city ">
                    百色
                </a>
                <a href="//bazhong.meituan.com" class="link city ">
                    巴中
                </a>
                <a href="//bijie.meituan.com" class="link city ">
                    毕节
                </a>
                <a href="//bs.meituan.com" class="link city ">
                    保山
                </a>
                <a href="//benxi.meituan.com" class="link city ">
                    本溪
                </a>
                <a href="//by.meituan.com" class="link city ">
                    白银
                </a>
                <a href="//baishan.meituan.com" class="link city ">
                    白山
                </a>
                <a href="//bishan.meituan.com" class="link city ">
                    璧山
                </a>
                <a href="//baiquanxian.meituan.com" class="link city ">
                    拜泉县
                </a>
                <a href="//baichengxian.meituan.com" class="link city ">
                    拜城县
                </a>
                <a href="//baoying.meituan.com" class="link city ">
                    宝应
                </a>
                <a href="//beiliu.meituan.com" class="link city ">
                    北流
                </a>
                <a href="//boai.meituan.com" class="link city ">
                    博爱
                </a>
                <a href="//bachuxian.meituan.com" class="link city ">
                    巴楚县
                </a>
                <a href="//baofeng.meituan.com" class="link city ">
                    宝丰
                </a>
                <a href="//boxing.meituan.com" class="link city ">
                    博兴
                </a>
                <a href="//biyang.meituan.com" class="link city ">
                    泌阳
                </a>
                <a href="//binxian.meituan.com" class="link city ">
                    彬州市
                </a>
                <a href="//bayanxian.meituan.com" class="link city ">
                    巴彦县
                </a>
                <a href="//boshan.meituan.com" class="link city ">
                    博山
                </a>
                <a href="//binyang.meituan.com" class="link city ">
                    宾阳
                </a>
                <a href="//botou.meituan.com" class="link city ">
                    泊头市
                </a>
                <a href="//boluoxian.meituan.com" class="link city ">
                    博罗县
                </a>
                <a href="//bobaixian.meituan.com" class="link city ">
                    博白县
                </a>
                <a href="//beizhenshi.meituan.com" class="link city ">
                    北镇市
                </a>
                <a href="//beianshi.meituan.com" class="link city ">
                    北安市
                </a>
                <a href="//binhai.meituan.com" class="link city ">
                    滨海
                </a>
                <a href="//beipei.meituan.com" class="link city ">
                    北碚
                </a>
                <a href="//betl.meituan.com" class="link city ">
                    博尔塔拉
                </a>
                <a href="//baz.meituan.com" class="link city ">
                    巴州
                </a>
            </span>
        </div>
 -->
    </div>
</div>
    
</div>

<script type="text/javascript">
setTimeout(function () {

        $(".J_box-hd").on("click",function(){
            $(this).toggleClass("current");
            var $bd = $(this).siblings(".J_box-bd");
            var $icon = $(this).find("i.iconfont");

            if($bd.is(":visible")){
                $bd.hide();
                $icon.removeClass('fa-angle-down');
                $icon.addClass('fa-angle-up');
            } else {
                $bd.fadeIn();
                $icon.removeClass('fa-angle-up');
                $icon.addClass('fa-angle-down');
            }
        });
    }, 1000);
</script>