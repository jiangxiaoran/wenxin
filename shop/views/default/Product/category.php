<link rel="stylesheet" href="<?=$this->css('index')?>">
<style type="text/css">
    .box-hds a:hover{
        background-color:#666;
        color: #fff; 
    }
    .fixed {

        position: fixed;top: 5px;left: calc(50%-600px);
    }
</style>

<div class="columns-container">
    <div class="container columns">
        <!-- breadcrumb -->
        <div class="breadcrumb clearfix">
            <a class="home" href="<?=url('Index')?>" data-pjax="#page-container" title="<?=__('返回首页')?>"><?=__('首页')?></a>
            <span class="navigation-pipe">&nbsp;</span>
            <span class="navigation_page"><?=__('所有分类')?></span>
        </div>
        <!-- ./breadcrumb -->
    </div>
</div>
<?php if (isset($data['floor'][1000]) && $pm_row = $data['floor'][1000]):?>
    <?php
    $pm_json = $pm_row['pm_json'];
    ?>
    <div class="slide_banner full-width-homeslider-box">
        <div class="section-slide">
            <div class="owl-carousel bd" data-margin="0" data-items="1" data-nav="false" data-autoplay="true" data-loop="true">
                <?php foreach ($pm_json['items'] as $i=>$row):?>
                    <a href="<?=empty($row['url'])?'#':$row['url']?>"><li style="background:url(<?=img($row['picimg'], 1920, 500)?>) center center no-repeat;"></li></a>
                <?php endforeach;?>
            </div>
            <div class="container">
                <div class="row">
                    <div class="section-slide-banner-box-1">
                        <ul class="section-slide-banner">
                            <li>
                                <a href="<?=$pm_json['banner1']['url']?>"><img alt="<?=$pm_json['banner1']['name']?>" data-original="<?=img($pm_json['banner1']['picimg'], 210, 210)?>" /></a>
                            </li>
                            <li>
                                <a href="<?=$pm_json['banner2']['url']?>"><img alt="<?=$pm_json['banner2']['name']?>" data-original="<?=img($pm_json['banner2']['picimg'], 210, 210)?>" /></a>
                            </li>
                        </ul>
                    </div>


                </div>
            </div>
        </div>
    </div>
<?php endif; ?>
<div style="display: flex;margin: 0 auto;width: 1200px;position: relative">
<div id="categorys" style="width: 200px; margin-top: 5px;height: auto;box-shadow: 2px 2px 10px #f2f1f1;-moz-box-shadow: 2px 2px 10px #f2f1f1;-webkit-box-shadow: 2px 2px 10px #f2f1f1;position: absolute;left: 0;top: 0"  class="container J_category category-index">

    <?php if ($data['items'] && count($data['items'])>0):?>
        <?php foreach ($data['items'] as $item):?>
            <div class="zss-plain-box category-list category-lists">
                <div class="box-hd J_box-hd box-hds">
                    <h6 style="font-weight: bold;text-align: center;" class="title">
                        <a style="    display: block;width: 100%;height: 40px;line-height: 40px" data-pjax="#page-container" href="#<?=$item['category_id']?>">
                            <?= $item['category_name']?>
                        </a>
                    </h6>
                </div>
                
            </div>
        <?php endforeach;?>
    <?php endif;?>

</div>

<div style="margin-left: 220px;" class="container J_category category-index">
    
    <?php if ($data['items'] && count($data['items'])>0):?>
        <?php foreach ($data['items'] as $item):?>
            <div style=" margin-top: 20px;" class="zss-plain-box category-list">
                <div style="margin-left: 30px;" id="<?=$item['category_id'] ?>" class="box-hd J_box-hd">
                    <h4 style="margin: 20px 0;display: block" class="title">
                        <a data-pjax="#page-container" href="<?= url('Product', 'lists', '', '', array('category_id'=>$item['category_id']))?>">
                            <?= $item['category_name']?>
                        </a>
                    </h4>
                </div>
                <div style="margin-left: 30px;border: solid 1px #e6e3e3;" class="box-bd J_box-bd">
                    <ul style="margin: 50px;" class="clearfix row"><!-- 在循环体外面，则三级和二级分类不换行。-->
                    <?php foreach ($item['sub'] as $sub):?>
                        <li style="float:none;width: 100%" class="col-md-2 col-sm-3 col-xs-4">
                            <a data-pjax="#page-container" href="<?= url('Product', 'lists', '', '', array('category_id'=>$sub['category_id']))?>" class="category-list-img"><img
                                        src="<?= $sub['category_image']?>" width="50" height="50" alt="<?= $sub['category_name']?>" /></a>
                            <a style="margin:10px; font-size: 16px;font-weight: bold;width: 200px;margin-left: 124px;" data-pjax="#page-container" href="<?= url('Product', 'lists', '', '', array('category_id'=>$sub['category_id']))?>" class="category-list-title"><?= $sub['category_name']?></a>
                           
                            <div class="" style="display: flex;flex-direction: row;flex-wrap: wrap;">
                                 <?php foreach ($sub['sub'] as $last):?>
                                <a style="margin: 5px;margin-left: 25px;"  data-pjax="#page-container" href="<?= url('Product', 'lists', '', '', array('category_id'=>$last['category_id']))?>" class="category-list-title"><?= $last['category_name']?></a>
                                 <?php endforeach;?>
                            </div>
                           
                        </li>
    
                      
                    <?php endforeach;?>
                    </ul>
                </div>
            </div>
        <?php endforeach;?>
    <?php endif;?>

</div>
</div>
<script type="text/javascript">
    window.addEventListener( 'scroll', function() {
           console.log(window.scrollY, window.pageYOffset)
           if(window.scrollY>850){
                document.getElementById("categorys").style.position = "fixed";
                document.getElementById("categorys").style.left = "calc(50% - 600px)";
           }else{
               document.getElementById("categorys").style.position = "absolute";
               document.getElementById("categorys").style.left = "0";
           }

       }) 
</script>