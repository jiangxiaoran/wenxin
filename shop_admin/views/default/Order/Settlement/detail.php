<?php if (!defined('ROOT_PATH')) {exit('No Permission');} ?>

 <?php  echo "<script type='text/javascript' language='javascript' src='//shop.xunyoutest.com/shop_admin/static/src/default/js/S_font/iconfont.js'></script>"; ?>


<link rel='stylesheet' href='<?=$this->css('bootstrap-select', true)?>'>
<style type="text/css">

    .steps {
        margin-bottom: 22px
    }

    .steps.row {
        display: block;
        margin-right: 0;
        margin-left: 0
    }

    .step {
        position: relative;
        padding: 10px 15px;
        margin: 0;
        font-size: inherit;
        color: #a3afb7;
        vertical-align: top;
        background-color: #f3f7f9;
        border-radius: 0
    }

    .step-icon {
        float: left;
        margin-top: 4px;
        margin-right: .5em;
        font-size: 16px
    }

    .step-number {
        position: absolute;
        top: 50%;
        left: 15px;
        width: 32px;
        height: 32px;
        font-size: 20px;
        line-height: 32px;
        color: #fff;
        text-align: center;
        background: #e4eaec;
        border-radius: 50%;
        -webkit-transform: translateY(-50%);
        -ms-transform: translateY(-50%);
        -o-transform: translateY(-50%);
        transform: translateY(-50%)
    }

    .step-number ~ .step-desc {
        min-height: 32px;
        margin-left: 42px
    }

    .step-title {
        margin-bottom: 0;
        font-size: 16px;
        color: #526069
    }

    .step-desc {
        text-align: left
    }

    .step-desc p {
        margin-bottom: 0
    }

    .steps-vertical .step {
        display: block;
        padding: 12px 15px
    }

    .steps-vertical .step[class*=col-] {
        float: none;
        width: 100%
    }

    .step.current {
        color: #fff;
        background-color: #62a8ea
    }

    .step.current .step-title {
        color: #fff
    }

    .step.current .step-number {
        color: #62a8ea;
        background-color: #fff
    }

    .step.disabled {
        color: #ccd5db;
        pointer-events: none;
        cursor: auto
    }

    .step.disabled .step-title {
        color: #ccd5db
    }

    .step.disabled .step-number {
        background-color: #ccd5db
    }

    .step.error {
        color: #fff;
        background-color: #f96868
    }

    .step.error .step-title {
        color: #fff
    }

    .step.error .step-number {
        color: #f96868;
        background-color: #fff
    }

    .step.done {
        color: #fff;
        background-color: #46be8a
    }

    .step.done .step-title {
        color: #fff
    }

    .step.done .step-number {
        color: #46be8a;
        background-color: #fff
    }

    .steps-lg .step {
        padding: 15px 15px;
        font-size: 14px
    }

    .steps-lg .step-icon {
        font-size: 18px
    }

    .steps-lg .step-title {
        font-size: 18px
    }

    .steps-lg .step-number {
        width: 46px;
        height: 46px;
        font-size: 28px;
        line-height: 46px
    }

    .steps-lg .step-number ~ .step-desc {
        min-height: 46px;
        margin-left: 56px
    }

    .steps-sm .step {
        font-size: 12px
    }

    .steps-sm .step-icon {
        font-size: 18px
    }

    .steps-sm .step-title {
        font-size: 18px
    }

    .steps-sm .step-number {
        width: 30px;
        height: 30px;
        font-size: 24px;
        line-height: 30px
    }

    .steps-sm .step-number ~ .step-desc {
        min-height: 30px;
        margin-left: 40px
    }

    .steps-sm .step-icon {
        margin-top: 3px
    }

    .steps-xs .step {
        font-size: 12px
    }

    .steps-xs .step-icon {
        font-size: 16px
    }

    .steps-xs .step-title {
        font-size: 16px
    }

    .steps-xs .step-number {
        width: 24px;
        height: 24px;
        font-size: 20px;
        line-height: 24px
    }

    .steps-xs .step-number ~ .step-desc {
        min-height: 24px;
        margin-left: 34px
    }

    .steps-xs .step-icon {
        margin-top: 3px
    }

    .pearls {
        margin-bottom: 22px
    }

    .pearls.row {
        display: block;
        width: 65%;
        margin: 0 auto;
    }

    .pearl {
        position: relative;
        padding: 0;
        margin: 0;
        text-align: center
    }

    .pearl:after, .pearl:before {
        position: absolute;
        top: 18px;
        z-index: 0;
        width: 50%;
        height: 4px;
        content: "";
        background-color: #f3f7f9
    }

    .pearl:before {
        left: 0
    }

    .pearl:after {
        right: 0
    }

    .pearl:first-child:before, .pearl:last-child:after {
        display: none !important
    }

    .pearl-icon, .pearl-number {
        position: relative;
        z-index: 1;
        display: inline-block;
        width: 36px;
        height: 36px;
        line-height: 32px;
        color: #fff;
        text-align: center;
        background: #ccd5db;
        border: 2px solid #ccd5db;
        border-radius: 50%
    }

    .pearl-number {
        font-size: 18px
    }

    .pearl-icon {
        font-size: 18px
    }

    .pearl-title {
        display: block;
        margin-top: 20px;
        margin-bottom: 6px;
        overflow: hidden;
        font-size: 16px;
        color: #526069;
        text-overflow: ellipsis;
        word-wrap: normal;
        white-space: nowrap;

    }

    .pearl.current:after, .pearl.current:before {
        /*background-color: #62a8ea*/
    }

    .pearl.current .pearl-icon, .pearl.current .pearl-number {
        color: #62a8ea;
        background-color: #fff;
        border-color: #62a8ea;
        -webkit-transform: scale(1.3);
        -ms-transform: scale(1.3);
        -o-transform: scale(1.3);
        transform: scale(1.3)
        /*  */
    }

    .pearl.disabled {
        pointer-events: none;
        cursor: auto
    }

    .pearl.disabled:after, .pearl.disabled:before {
        background-color: #f3f7f9
    }

    .pearl.disabled .pearl-icon, .pearl.disabled .pearl-number {
        color: #fff;
        background-color: #ccd5db;
        border-color: #ccd5db
    }
    .pearl-icon.current, .pearl-number.current {
        width: 36px;
        height: 36px;
    }
    .pearl.error:before {
        background-color: #62a8ea
    }

    .pearl.error:after {
        background-color: #f3f7f9
    }

    .pearl.error .pearl-icon, .pearl.error .pearl-number {
        color: #f96868;
        background-color: #fff;
        border-color: #f96868
    }

    .pearl.done:after, .pearl.done:before {
        background-color: #62a8ea
    }

    .pearl.done .pearl-icon, .pearl.done .pearl-number {
        color: #fff;
        background-color: #62a8ea;
        border-color: #62a8ea
    }

    .pearls-lg .pearl:after, .pearls-lg .pearl:before {
        top: 20px
    }

    .pearls-lg .pearl-title {
        font-size: 18px
    }

    .pearls-lg .pearl-icon, .pearls-lg .pearl-number {
        width: 40px;
        height: 40px;
        line-height: 36px
    }

    .pearls-lg .pearl-icon {
        font-size: 20px
    }

    .pearls-lg .pearl-number {
        font-size: 20px
    }

    .pearls-sm .pearl:after, .pearls-sm .pearl:before {
        top: 16px
    }

    .pearls-sm .pearl-title {
        font-size: 14px
    }

    .pearls-sm .pearl-icon, .pearls-sm .pearl-number {
        width: 32px;
        height: 32px;
        line-height: 28px
    }

    .pearls-sm .pearl-number {
        font-size: 16px
    }

    .pearls-sm .pearl-icon {
        font-size: 14px
    }

    .pearls-xs .pearl:after, .pearls-xs .pearl:before {
        top: 12px;
        height: 2px
    }

    .pearls-xs .pearl-title {
        font-size: 12px
    }

    .pearls-xs .pearl-icon, .pearls-xs .pearl-number {
        width: 24px;
        height: 24px;
        line-height: 20px
    }

    .pearls-xs .pearl-number {
        font-size: 12px
    }

    .pearls-xs .pearl-icon {
        font-size: 12px
    }

  /*  */

    .row {
        margin-left: 0;
        margin-right: 0;
    }
    .pearl-icon {
        padding-top: 8px;
    }

    .pearl.current .pearl-icon, .pearl.current .pearl-number {
        background-color: #5264B3;
        color: #fff;
        border-color: #5264B3;
    }
    .icon {
        width: 1em;
        height: 1em;
        vertical-align: -0.15em;
        fill: currentColor;
        overflow: hidden;
    }
    .pearl.current:after, .pearl.current:before {
        background:#5264B3;
    }
    .panel {
        margin-bottom: 0 ;
    }
    .bgc {
        background:#F4F4F4;
    }
    .panel .panel-heading {
        border-bottom: none;
    }
    .panel-default>.panel-heading {
        border: none;
    }


    .round   {
    position:absolute;
    padding:16px;
    top: -20px;
    left: -20px;
    
}
.round  div {
    background:#b7c1ee;
    cursor: pointer;
}
.round .icon {
    margin-top :10px;
}
.round:nth-child(1) div:first-child {
    width:36px;
    height:36px;
    background:#5264B3;
}
.round:nth-child(1) div:nth-child(2) {
    width:36px;
    height:36px;
    background:#5264B3;

}
.round:nth-child(1) div:last-child {
    width:46px;
    height:46px;
    background:#5264B3;

}

.circle {
    background:#5264B3;
    border-radius:100%;
    width:36px;
    height:36px;
    z-index:999;
    text-align:center;
    top:18px;
    left:18px;
    position:absolute;
}
.circle_bottom {
    background:rgba(58,150,225,0.4);
    border-radius:100%;
    width:36px;
    height:36px;
    filter:alpha(opacity=40);
    z-index:-100;
    position:absolute;
    top:18px;
    left:18px;
}
.circle_bottom2 {
    background:rgba(58,150,225,0.2);
    border-radius:100%;
    width:40px;
    height:40px;
    filter:alpha(opacity=20);
    z-index:-110;
    position:relative;
}


 .animation {
    ;-webkit-animation:twinkling 2.1s infinite ease-in-out;
    animation:twinkling 2.1s infinite ease-in-out;
    -webkit-animation-fill-mode:both;
    animation-fill-mode:both;
    background:#5264B3;

}
.animation2 {
    ;-webkit-animation:twinkling 2.1s infinite ease-in-out;
    animation:twinkling 2.1s infinite ease-in-out;
    -webkit-animation-fill-mode:both;
    animation-fill-mode:both;
    background:#5264B3;

}
@-webkit-keyframes twinkling {
    0% {
    opacity:0.2;
    filter:alpha(opacity=20);
    -webkit-transform:scale(1);
    background:#5264B3;

}
50% {
    opacity:0.5;
    filter:alpha(opacity=50);
    -webkit-transform:scale(1.12);
    background:#5264B3;

}
100% {
    opacity:0.2;
    filter:alpha(opacity=20);
    -webkit-transform:scale(1);
    background:#5264B3;

}
}@keyframes twinkling {
    0% {
    opacity:0.2;
    filter:alpha(opacity=20);
    -webkit-transform:scale(1);
    background:#5264B3;

}
50% {
    opacity:0.5;
    filter:alpha(opacity=50);
    -webkit-transform:scale(1.12);
    background:#5264B3;

}
100% {
    opacity:0.2;
    filter:alpha(opacity=20);
    -webkit-transform:scale(1);
    background:#5264B3;

}
}
.pearl-icon  {
 
    -webkit-transform: scale(1.5);
        -ms-transform: scale(1.5);
        -o-transform: scale(1.5);
        transform: scale(1.5)
}
.chose-time {
    background-color: #fff;
    background-clip: padding-box;
    border: 1px solid #ebedf2;
    border-radius: 4px;
}

.chose-time input {
    border: none;
    outline: none;
    width: 95px;
    text-align: center;

}
.chose-time input:focus{
                outline: none;
            }
.chose-time:hover {
    border: 1px solid #ccc;
}
body{

-webkit-user-select: none;
  -moz-user-select: none;
  -ms-user-select: none;
  user-select: none;

}
.form-group {
    color: #000;
}
.filter-option-inner {
    color: #9F9F9F;

}
.bootstrap-select div div {
    height: 100%;
}
</style>


<div class="page-container"><!-- add class "sidebar-collapsed" to close sidebar by default, "chat-visible" to make chat appear always -->
    <div class="main-content">

          <section class="content-header">
            <div class="row">
               <div class="col-sm-8"> 
                 
                  <ol class="breadcrumb">
                  <li>
                          <a href="javascript:;"><?=__('设置')?></a>
                      </li>
                      <li>
                          <a href="javascript:;"><?=__('资金')?></a>
                      </li>
                      <li>
                          <strong><?=__('结算管理')?></strong>
                      </li>
                     
                  </ol>
              </div>
              <div class="col-sm-4">
                  <div class="title-action pull-right">
                    
                  </div>
              </div>
            </div>
             
          </section>
        <div class="row" id="tab-detail">
            <div class="btn-group  pull-right" style="position: absolute;top:-40px;right: 0px;">
                <button type="button" class="btn btn-default" id="btn-print"><i class="fa fa-print"></i>&nbsp; <?=__('打印')?></button>
                <button type="button" class="btn btn-default" id="btn-export"><i class="fa fa-file-excel-o"></i>&nbsp; <?=__('导出')?></button>

                <a class="btn btn-default btn-single" data-toggle="chat"><i class="fa-question"></i></a>
            </div>
            

            <div class="panel" id="process">
                <div class="panel-heading">  
                    <div class="panel-title pull-left"><?=__('账单进度')?></div> 
                </div>
                <div class="panel-body">

                    <div class="pearls row">
                        <div class="pearl col-xs-3  " :class="{ current: os_state >= 1 }" :data-id="os_state">
                            <div class="pearl-icon ">
                               <svg class="icon" aria-hidden="true">
                                  <use xlink:href="#icon-daohanggouwuche"></use>
                               </svg>
                            </div>
                            <span class="pearl-title"><?=__('已出账单')?></span>
                            <div><?=__('出账日期')?>:</div>
                            <div v-text="os_datetime"></div>
                        </div>
                        <div class="pearl col-xs-3 " :class="{ current: os_state >= 2 }" :data-id="os_state">
                            <div class="pearl-icon ">
                                <svg class="icon" aria-hidden="true">
                                    <use xlink:href="#icon-dingdan"></use>
                                </svg>
                            </div>
                            <span class="pearl-title" v-if="os_state >= 2"><?=__('商户已确认')?></span>
                            <span class="pearl-title" v-else><?=__('等待商户确认')?></span>
                            <div><?=__('店铺名称')?>:</div>
                            <div>{{store_name}}</div>
                        </div>
                        <div class="pearl col-xs-3  " :class="{ current: os_state >= 3 }" :data-id="os_state">
                            <div class="pearl-icon ">
                                <svg class="icon" aria-hidden="true">
                                   <use xlink:href="#icon-jishiben"></use>
                                </svg>
                                <div class="round" v-if="os_state == 2" :data-os_state="os_state" id="btn-review">
                                   <div class="circle"> <svg class="icon" aria-hidden="true">
                                           <use xlink:href="#icon-jishiben"></use>
                                       </svg>
                                   </div>
                                   <div class="circle_bottom animation "></div>
                                   <div class="circle_bottom2 animation2 "></div>
                                </div>
                           </div>
                           <span class="pearl-title" v-if="os_state >= 3"><?=__('已审核')?></span>
                           <span class="pearl-title" v-else><?=__('待审核')?></span>
                        </div>
                        <div class="pearl col-xs-3  " :class="{ current: os_state >= 4 }" :data-id="os_state">
                            <div class="pearl-icon ">
                                <svg class="icon" aria-hidden="true">
                                     <use xlink:href="#icon-shangchengxitongtubiaozitihuayuanwenjian69"></use>
                                </svg>
                                
                                <div class="round" v-if="os_state == 3" :data-os_state="os_state" id="btn-finish">
                                   <div class="circle"> <svg class="icon" aria-hidden="true">
                                           <use xlink:href="#icon-jishiben"></use>
                                       </svg>
                                   </div>
                                   <div class="circle_bottom animation "></div>
                                   <div class="circle_bottom2 animation2 "></div>
                                </div>

                            </div>
                            <template v-if="os_state == 4">
                                <span class="pearl-title" ><?=__('结算完成')?></span>
                                <div><?=__('付款日期')?>:</div>
                                <div v-text="os_pay_date"></div>
                            </template>
                            <div class="pearl-title" v-else ><?=__('完成付款')?></div>
                        </div>
                         
                    </div>
                </div>
            </div>

            <div class="panel panel-default mb0">
                <div class="panel-heading">
                    <div class="panel-title pull-left"><?=__('账单信息')?>
                    </div>

                     <!-- <div class="pull-right">
                        <button type="button" class="btn btn-default J_print"><i class="fa fa-print"></i>&nbsp; 打印</button>
                        <button type="button" class="btn btn-default J_export"><i class="fa fa-file-excel-o"></i>&nbsp; 导出</button>
                        <a class="btn btn-default" id="btn-review" :data-os_state="os_state" v-if="os_state == 2">
                            <i class="fa fa-check-square"></i>&nbsp; <?=__('审核')?>
                        </a>

                    </div> -->

                </div>
                <div class="panel-body">
                    <div class="row bgc">
                        <div class="col-xs-4" style = "padding-top: 20px; padding-left: 90px">
                            <div style = "margin-bottom:10px">
                                <span><?=__('店铺')?>:</span>
                                <span v-text="store_name"></span>
                            </div>
                            <div style = "margin-bottom:10px">
                                <span><?=__('起止日期')?>:</span>
                                <span v-text="os_start_time"></span>
                            </div>
                        </div>
                        <div class="col-xs-4"  style = "padding-top: 20px; padding-left: 30px">
                            <div style = "margin-bottom:10px">
                                <span><?=__('账期时间')?>:</span>
                                <span v-text="os_datetime" ></span>
                            </div>
                            <div style = "margin-bottom:10px">
                                <span><?=__('出账日期')?>:</span>
                                <span v-text="os_end_time" ></span>
                            </div>
                            
                        </div>
                        <div class="col-xs-4"  style = "padding-top: 20px; padding-left: 30px">
                            <div style = "margin-bottom:10px">
                                <span> <?=__('结算单号')?>:</span>
                                <span v-text="os_id"></span>
                            </div>

                            <div style = "margin-bottom:10px">
                            <span><?=__('结算状态')?>:</span>
                            <span><?=__('已出账')?></span>
                            </div>
                            
                        </div>



                        
                    </div>
                    <div class="row bgc">

                    <div class="col-xs-12"  style = "padding-bottom:20px; padding-left: 90px; padding-bottom: 20px">
                            <div style = "display:flex">
                               <span><?=__('平台应付金额')?>:</span>
                               <p>{{os_amount}} = {{os_order_amount}} (<?=__('订单金额')?>) + {{os_redpacket_amount}} (<?=__('红包金额')?>) - {{os_commission_amount}} (<?=__('平台佣金金额')?>) - {{os_order_return_amount}} (<?=__('退单金额')?>) - {{os_redpacket_return_amount}} (<?=__('退还红包金额')?>) + {{os_commission_return_amount}} (<?=__('平台退还佣金')?>)
                               -{{os_subsite_commission_amount}}(<?=__('分站佣金额')?>) + {{os_subsite_commission_return_amount}} (<?=__('分站退还佣金')?>)
                               </p>
                            
                           </div>
                    </div>

                </div>
            </div>
            

            <div class="panel panel-default panel-intro">
                <div class="panel-heading">   
                    <div class="panel-lead"></div>    

                    <ul class="nav nav-tabs">
                        <li class="active" ><a id="tab-order" href="#tab-order-content" data-toggle="tab" data-url="<?=url('Order_Settlement', 'getOrder', '', sprintf('typ=json&os_id=%s', s('os_id')))?>"><?=__('订单列表')?></a></li>
                        <li class="" ><a id="tab-return" href="#tab-return-content" data-toggle="tab" data-url="<?=url('Order_Settlement', 'getReturn', '', sprintf('typ=json&os_id=%s', s('os_id')))?>"><?=__('退单列表')?></a></li>
                    </ul>

                </div>
                

                <div class="panel-body">
                    <div class="tab-content">
                        <div class="tab-pane active" id="tab-order-content">
                            <form class="form-inline title-form">
                                <div class="row" style="margin-top: 10px; display:flex">
                                       <!--  <div class="form-group col-xs-3 form-inline">
                                            <label class="form-label" for="store_name">费用类型:</label>
                                            <select class='selectpicker select-text' name="order_state_id">
                                                <option value='0' selected>订单列表</option>
                                                
                                            </select>

                                        </div>
 -->
                                        <div class='form-group form-inline' >
                                            <label class='form-label' ><?=__('时间筛选')?>:</label>
                            
                                            <div class = "form-control  form-inline chose-time" >
                                                <input type="text" placeholder = "<?=__('开始时间')?>" id="start_datetime">
                                                    <a href="javascript:;"> — </a>
                                                <input type="text" placeholder = "<?=__('结束时间')?>" id="end_datetime">
                                                <span class="caret"></span>

                                            </div>
                                           
                                        </div>

                                        <div class="btn-group col-xs-3 form-inline">
                                            <a href="javascript:;" class="btn btn-default btn-primary btn-defined" id="search"><?=__('查询')?></a>
                                           
                                        </div>

                                </div>
                        
 
                            </form>
                        </div>
                    
                       


                        <div class="tab-pane active" style="display: block !important;margin-top: 30px">
                            <table id="table" class="text-nowrap"></table>
                        </div>
                    </div>

                </div>


              </div>

        </div>
    </div>
</div>



<script type="text/javascript" src="<?= $this->js('vue.min', true) ?>"></script>
<script src="<?=$this->js('bootstrap-select', true)?>"></script>
<script src="<?= $this->js('controllers/order/order_settlement_detail') ?>"></script>
