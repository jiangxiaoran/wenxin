<style>
    .join_in_top {
        min-height:350px;
        background-color: rgb(255, 255, 255);
        background-image: url("https://shop.xunyoutest.com/image.php/shop/data/upload/media/plantform/image/20171126/1511703909354208.jpg");
        z-index: 900;
        display: block;
        background-position:center;
        background-size:cover;
    }
    .uc-box{
        margin: 25px;
        padding: 25px;
        background-color: rgba(0,0,0,0.2);
        height: 300px;
        color: #fff;
    }

    .uc-nav-box p
    {
      margin: 15px 0;
    }
    .join_in_top .title {
        font-size: 20px;
        text-align: center;
        padding: 20px 0 0;
    }
    .select-row {
        width: 280px;
        height: 280px;
        overflow: hidden;
        border: 1px solid #e7e7eb;
        font-size: 14px;
        margin:20px 0;
    }
    .select-row .select-row-detail {
        position: relative;
    }

    .select-row .select-row-detail dl {
        position: absolute;
        left: 0;
        right: 0;
        top: 0;
        bottom: 0;
        height: auto;
        padding: 20px 40px;
    }
    .select-row .select-row-detail dl .name {
        color: #222;
        font-size: 16px;
        text-align: center;
    }
    
    .select-row .select-row-option {
        width: 100%;
        height: 100%;
        position: relative;
        display: none;
    }
    .select-row .select-row-option a {
        display: inline-block;
        padding: 6px 30px;
        background: #e13c41;
        color: #fff;
        border-radius: 5px;
        position: absolute;
        top: 123px;
        left: 81px;
    } 
    .select-row:hover .select-row-detail {
        display: none;
    }
    .select-row:hover .select-row-option {
        display: block;
    }
    .name .icon {
        width: 125px;
        height: 125px;
        display: block;
        margin: 10px auto;
    }
    .icon-shop {
        background-image: url(<?=$this->img?>/store.jpeg);
        background-repeat: no-repeat;
        background-size: 500%;
        background-position-y: -47px;
        background-position-x: -416px;
    }
    .icon-supplier {
        background-image: url(<?=$this->img?>/store.jpeg);
        background-repeat: no-repeat;
        background-size: 500%;
        background-position-y: -262px;
        background-position-x: -88px;
    }
    .icon-retail {
        background-image: url(<?=$this->img?>/store.jpeg);
        background-repeat: no-repeat;
        background-size: 500%;
        background-position-y: -471px;
        background-position-x: -410px;
    }
</style>

<div class="page-main content">
    <div class="container join_in_top">
        <div class="title"><?=__('选择入驻商家类型')?></div>
        <div class="row" style="width: 75%; margin:auto;display: flex;justify-content: space-between;">
            <div class="select-row">
                <div class="select-row-detail">
                    <dl>
                        <dt class="name">
                            <span class="icon icon-shop"></span>
                            <?=__('普通商家')?>
                        </dt>
                        <dd class=""><?=__('精选好货,服务保证,提供正品低价的购物选择,满足各种购物需求。')?></dd>
                    </dl>
                </div>
                <div class="select-row-option">
                    <a href="<?= url('Join','step')?>" ><?=__('我要入驻')?></a>
                </div>
            </div>
            <div class="select-row">
                <div class="select-row-detail">
                    <dl>
                        <dt class="name">
                            <span class="icon icon-supplier"></span>
                            <?=__('供应商')?>
                        </dt>
                        <dd class=""><?=__('提供各种商品的优质低价货源,上万件优质产品,同步更新,超低折扣供货,一件代发。')?></dd>
                    </dl>
                </div>
                <div class="select-row-option">
                    <a href="<?= url('Join','step','supplier')?>" ><?=__('我要入驻')?></a>
                </div>
            </div>
           
        </div>
    </div>
    <div class="container mt10">
        <ul class="nav nav-tabs">
            <li class="active"><a href="#direction" role="tab" data-toggle="tab"><?=__('招商方向')?></a></li>
            <li><a href="#standard" role="tab" data-toggle="tab"><?=__('入驻标准')?></a></li>
            <li><a href="#condition" role="tab" data-toggle="tab"><?=__('入驻资质')?></a></li>
            <li><a href="#cooperation" role="tab" data-toggle="tab"><?=__('合作细则')?></a></li>
            <li><a href="#expenses" role="tab" data-toggle="tab"><?=__('资费标准')?></a></li>
        </ul>
        <div class="tab-content pd20" style="background-color: #fff;border:1px solid #ddd;border-top:0; ">
            <div role="tabpanel" class="tab-pane active" id="direction">
                <?= Base_ConfigModel::getConfig('joinin_investment_direction'); ?>
            </div>
            <div role="tabpanel" class="tab-pane" id="standard">
                <?= Base_ConfigModel::getConfig('joinin_standard'); ?>
            </div>
            <div role="tabpanel" class="tab-pane" id="condition">
                <?= Base_ConfigModel::getConfig('joinin_condition'); ?>
            </div>
            <div role="tabpanel" class="tab-pane" id="cooperation">
                <?= Base_ConfigModel::getConfig('joinin_cooperation_details'); ?>
            </div>
            <div role="tabpanel" class="tab-pane" id="expenses">
                <?= Base_ConfigModel::getConfig('joinin_expenses_details'); ?>
            </div>
        </div>
    </div>
</div>
