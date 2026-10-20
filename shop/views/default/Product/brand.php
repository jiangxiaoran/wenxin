<?php
function multi_url($key, $val)
{
    $query_row = $_GET;

    unset($query_row['ctl']);
    unset($query_row['met']);
    unset($query_row['typ']);
    unset($query_row['_pjax']);



    if ($val)
    {
        if (is_array($val))
        {
            foreach ($val as $item)
            {
                $query_row[$key][] = $item;
            }
        }
        else
        {
            $query_row[$key] = $val;
        }
    }
    else
    {
        unset($query_row[$key]);
    }


    return  url('Product', 'brand', null, '', $query_row);
}
?>


<div class="columns-container">
    <div class="container columns">
        <!-- breadcrumb -->
        <div class="breadcrumb clearfix">
            <a class="home" href="<?=url('Index')?>" data-pjax="#page-container" title="<?=__('返回首页')?>"><?=__('首页')?></a>
            <span class="navigation-pipe">&nbsp;</span>
            <span class="navigation_page"><?=__('所有品牌')?></span>
             <span style="float:right" ><a  href="<?=multi_url('brand_recommend', s('brand_recommend') ? '' : '1')?>" >
             <div class="icheckbox_square-red <?=(s('brand_recommend') ? 'checked' : '')?>" style="position: relative;"><ins class="iCheck-helper" style="position: absolute; top: 0%; left: 0%; display: block; width: 100%; height: 100%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;"></ins></div> &nbsp;&nbsp;显示推荐品牌
             </a>
                </span>
        </div>
        <!-- ./breadcrumb -->
    </div>
</div>


<div class="container J_category category-index">
  
    <?php if ($data['items'] && count($data['items'])>0):?>
        <?php foreach ($data['items'] as $category_row):?>
            <div class="zss-plain-box category-list">
                <div class="box-hd J_box-hd">
                    <h2 class="title">
                        <i class="iconfont fa fa-angle-down"></i>
                        <a data-pjax="#page-container" href="<?= url('Product', 'lists', '', '', array('category_id'=> $category_row['category_id']))?>">
                            <?= $category_row['category_name']?>
                        </a>
                    </h2>
                </div>
                <div class="box-bd J_box-bd">
                    <ul class="clearfix row"><!-- 在循环体外面，则三级和二级分类不换行。-->
                    <?php foreach ($category_row['items'] as $brand_row):?>
                        <?php if(i("brand_recommend")): ?>
                             <?php if($brand_row['brand_recommend'] == 1): ?>
                        <li class="col-md-2 col-sm-3 col-xs-4">
                            <?php if($brand_row['brand_show_type'] == 1 ):?>
                            <a data-pjax="#page-container" href="<?= url('Product', 'lists', '', '', array('brand_id'=> $brand_row['brand_id']))?>" class="category-list-img"><img
                                        src="<?= $brand_row['brand_image']?>" width="70" height="70" alt="<?= $brand_row['brand_name']?>" /></a>
                            <?php endif;?>
                            <a data-pjax="#page-container" href="<?= url('Product', 'lists', '', '', array('brand_id'=> $brand_row['brand_id']))?>" class="category-list-title"><?= $brand_row['brand_name']?></a>
                        </li>
                         <?php endif; ?>
                    <?php endif; ?>
                      <?php if(!i("brand_recommend")): ?>   
                        <li class="col-md-2 col-sm-3 col-xs-4">
                            <?php if($brand_row['brand_show_type'] == 1 ):?>
                            <a data-pjax="#page-container" href="<?= url('Product', 'lists', '', '', array('brand_id'=> $brand_row['brand_id']))?>" class="category-list-img"><img
                                        src="<?= $brand_row['brand_image']?>" width="70" height="70" alt="<?= $brand_row['brand_name']?>" /></a>
                            <?php endif;?>
                            <a data-pjax="#page-container" href="<?= url('Product', 'lists', '', '', array('brand_id'=> $brand_row['brand_id']))?>" class="category-list-title"><?= $brand_row['brand_name']?></a>
                        </li>  
                    <?php endif; ?>
                    <?php endforeach;?>
                    </ul>
                </div>
            </div>
        <?php endforeach;?>
       <!-- <div class="sortPagiBar">
            <div class="bottom-pagination">
                <nav>
                    <?php
/*                    $tmp = $_GET;
                    unset($tmp['page']);
                    echo @Zero_Page::multipage($data['total'], $data['page'], $tmp);
                    */?>
                </nav>
            </div>
        </div>-->
    <?php else:?>
        <?=__('对不起，暂无其它品牌。')?>
    <?php endif;?>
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