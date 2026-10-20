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
    background:#848db7;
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
    width: 120px;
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
                          <a href="javascript:;">资金</a>
                      </li>
                      <li>
                          <a href="javascript:;">分站结算管理</a>
                      </li>
                      <li>
                          <strong id="os"></strong>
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
                    <div class="panel-title pull-left">账单进度</div> 
                </div>
                <div class="panel-body">
                    <?php if( $this->isPlantformRole ){ ?>
                    <div class="pearls row">
                        <div class="pearl col-xs-3  " :class="{ current: os_state >= 1 }" :data-id="os_state">
                            <div class="pearl-icon ">
                               <svg class="icon" aria-hidden="true">
                                  <use xlink:href="#icon-daohanggouwuche"></use>
                               </svg>
                            </div>
                            <span class="pearl-title">已出账单</span>
                            <div>出账日期:</div>
                            <div v-text="os_datetime"></div>
                        </div>
                        <div class="pearl col-xs-3 " :class="{ current: os_state >= 2 }" :data-id="os_state">
                            <div class="pearl-icon ">
                                <svg class="icon" aria-hidden="true">
                                    <use xlink:href="#icon-dingdan"></use>
                                </svg>
                                
                            </div>
                            <span class="pearl-title" v-if="os_state >= 2">已确认</span>
                            <span class="pearl-title" v-else>待确认</span>
                            <div>站点名称:</div>
                            <div>{{subsite_name}}</div>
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
                           <span class="pearl-title" v-if="os_state >= 3">已审核</span>
                           <span class="pearl-title" v-else>待审核</span>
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
                                <span class="pearl-title" >结算完成</span>
                                <div>付款日期:</div>
                                <div v-text="os_pay_date"></div>
                            </template>
                            <div class="pearl-title" v-else >完成付款</div>
                        </div>
                         
                    </div>

                    <?php } else { ?>
                    <div class="pearls row">
                        <div class="pearl col-xs-3  " :class="{ current: os_state >= 1 }" :data-id="os_state">
                            <div class="pearl-icon ">
                               <svg class="icon" aria-hidden="true">
                                  <use xlink:href="#icon-daohanggouwuche"></use>
                               </svg>
                            </div>
                            <span class="pearl-title">已出账单</span>
                            <div>出账日期:</div>
                            <div v-text="os_datetime"></div>
                        </div>
                        <div class="pearl col-xs-3 " :class="{ current: os_state >= 2 }" :data-id="os_state">
                            <div class="pearl-icon ">
                                <svg class="icon" aria-hidden="true">
                                    <use xlink:href="#icon-dingdan"></use>
                                </svg>
                                <div class="round" v-if="os_state == 1" :data-os_state="os_state" id="btn-confirm">
                                   <div class="circle"> <svg class="icon" aria-hidden="true">
                                           <use xlink:href="#icon-jishiben"></use>
                                       </svg>
                                   </div>
                                   <div class="circle_bottom animation "></div>
                                   <div class="circle_bottom2 animation2 "></div>
                                </div>
                            </div>
                            <span class="pearl-title" v-if="os_state >= 2">已确认</span>
                            <span class="pearl-title" v-else>待确认</span>
                            <div>站点名称:</div>
                            <div>{{subsite_name}}</div>
                        </div>
                        <div class="pearl col-xs-3  " :class="{ current: os_state >= 3 }" :data-id="os_state">
                            <div class="pearl-icon ">
                                <svg class="icon" aria-hidden="true">
                                   <use xlink:href="#icon-jishiben"></use>
                                </svg>
                           </div>
                           <span class="pearl-title" v-if="os_state >= 3">已审核</span>
                           <span class="pearl-title" v-else>待审核</span>
                        </div>
                        <div class="pearl col-xs-3  " :class="{ current: os_state >= 4 }" :data-id="os_state">
                            <div class="pearl-icon ">
                                <svg class="icon" aria-hidden="true">
                                     <use xlink:href="#icon-shangchengxitongtubiaozitihuayuanwenjian69"></use>
                                </svg>
                                
                            </div>
                            
                            <template v-if="os_state == 4">
                                <span class="pearl-title" >结算完成</span>
                                <div>付款日期:</div>
                                <div v-text="os_pay_date"></div>
                            </template>
                            <div class="pearl-title" v-else >等待打款</div>
                        </div>
                         
                    </div>
                    <?php } ?> 
                </div>
            </div>

            <div class="panel panel-default mb0">
                <div class="panel-heading">
                    <div class="panel-title pull-left">账单信息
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
                                <span>分站名称:</span>
                                <span v-text="subsite_name"></span>
                            </div>
                            <div style = "margin-bottom:10px">
                                <span>开始日期:</span>
                                <span v-text="os_start_time"></span>
                            </div>
                        </div>
                        <div class="col-xs-4"  style = "padding-top: 20px; padding-left: 30px">
                            <div style = "margin-bottom:10px">
                                <span>账期时间:</span>
                                <span v-text="os_datetime" ></span>
                            </div>
                            <div style = "margin-bottom:10px">
                                <span>结束日期:</span>
                                <span v-text="os_end_time" ></span>
                            </div>
                            
                        </div>
                        <div class="col-xs-4"  style = "padding-top: 20px; padding-left: 30px">
                            <div style = "margin-bottom:10px">
                                <span> 结算单号:</span>
                                <span v-text="os_id"></span>
                            </div>

                            <div style = "margin-bottom:10px">
                            <span>结算状态:</span>
                            <span>已出账</span>
                            </div>
                            
                        </div>



                        
                    </div>
                    <div class="row bgc">

                    <div class="col-xs-12"  style = "padding-bottom:20px; padding-left: 90px; padding-bottom: 20px">
                            <div style = "display:flex">
                               <span>平台应付金额:</span>
                               <p>{{os_amount}} = {{os_commission_amount}} (佣金金额) - {{os_commission_return_amount}} (退还佣金)</p>
                            
                           </div>
                    </div>

                </div>
            </div>
            

            <div class="panel panel-default panel-intro">
                <div class="panel-heading">   
                    <div class="panel-lead"></div>    

                    <ul class="nav nav-tabs">
                        <li class="active" ><a id="tab-order" href="#tab-order-content" data-toggle="tab" data-url="<?=url('Subsite_Settlement', 'getOrder', 'subsite', sprintf('typ=json&os_id=%s', s('os_id')))?>"><?=__('订单列表')?></a></li>
                        <li class="" ><a id="tab-return" href="#tab-return-content" data-toggle="tab" data-url="<?=url('Subsite_Settlement', 'getReturn', 'subsite', sprintf('typ=json&os_id=%s', s('os_id')))?>"><?=__('退单列表')?></a></li>
                    </ul>

                </div>
                

                <div class="panel-body">
                    <div class="tab-content">
                        <div class="tab-pane active" id="tab-order-content">
                            <form class="form-inline title-form">
                                <div class="row" style="margin-top: 10px; display:flex">
                                       <!--  <div class="form-group col-xs-3 form-inline">
                                            <label class="form-label" for="subsite_name">费用类型:</label>
                                            <select class='selectpicker select-text' name="order_state_id">
                                                <option value='0' selected>订单列表</option>
                                                
                                            </select>

                                        </div>
 -->
                                        <div class='form-group form-inline'  >
                                            <label class='form-label' >时间筛选:</label>
                            
                                            <div class = "form-control  form-inline chose-time" >
                                                <input type="text" placeholder = "开始时间" id="start_datetime">
                                                    <a href="javascript:;"> — </a>
                                                <input type="text" placeholder = "结束时间" id="end_datetime">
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
<!-- <script src="<?= $this->js('controllers/order/order_settlement_detail') ?>"></script> -->

<script type="text/javascript">


$(function () {
    var t = Public.urlParam();
    var $order_col_model = [{
        field: "order_id",
        title: "订单Id",
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "order_payment_amount",
        title: "订单金额",
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "subsite_order_commission_fee",
        title: "分站佣金",
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "payment_time",
        title: "下单日期",
        classes: "",
        align: "center",
        visible: true,
    },{
        field: "order_finished_time",
        title: "成交日期",
        classes: "",
        align: "center",
        visible: true,
    }, {
        field: "store_id",
        title: "卖家店铺编号",
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "subsite_name",
        title: "卖家店铺名称",
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "buyer_user_id",
        title: "买家id",
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "buyer_user_name",
        title: "买家姓名",
        classes: "",
        align: "center",
        visible: true
    }];

    var $return_col_model = [{
        field: "return_id",
        title: "退单Id",
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "return_refund_amount",
        title: "退款金额",
        classes: "",
        align: "center",
        visible: true
    },{
        field: "return_subsite_commision_fee",
        title: "退还分站佣金",
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "return_add_time",
        title: "下单日期",
        classes: "",
        align: "center",
        visible: true
    },{
        field: "return_finish_time",
        title: "完成日期",
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "store_id",
        title: "卖家店铺编号",
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "subsite_name",
        title: "卖家店铺名称",
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "buyer_user_id",
        title: "买家id",
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "buyer_user_name",
        title: "买家姓名",
        classes: "",
        align: "center",
        visible: true
    }];

    settlementDetail = {
        loadDetail:function () {
            Public.ajaxPost(SYS.CONFIG.index_url + '?mdu=subsite&ctl=Subsite_Settlement&met=getSettle&typ=json', {os_id:settlementDetail.config.urlParam['os_id']}, function (res)
            {
                if (res && res.status == 200)
                {
                    $("#os").text(res.data.os_id);
                    $detail = res.data;
                    new Vue({
                        el: '#tab-detail',
                        data: $detail,
                    });
                    
                    $("#start_datetime").datetimepicker();
                    $("#end_datetime").datetimepicker();

                    settlementDetail.loadTable($order_col_model,{url:SYS.CONFIG.index_url + "?mdu=subsite&ctl=Subsite_Settlement&met=getOrder&typ=json"});
                }
                else
                {
                    parent.Public.tips({type: 1, content: res.msg});
                }
            });


        },

        loadTable:function (colModel, options ) {
            var Default = {
                columns:colModel,
                sidePagination: 'server',
                method: 'get', //请求方法
                classes:'table table-hover',
                pageNumber:1,
                pageSize: 10,
                pageList: [10, 20, 50, 'All'],
                pagination: true,
                clickToSelect: false, //是否启用点击选中
                singleSelect: false, //是否启用单选
                locale: 'zh-CN',
                escape: true, //是否对内容进行转义
                totalField: 'records',
                dataField: 'items',
                uniqueId:'order_id',
                idField:'order_id',
                queryParams: function(params) { 
                    return {
                        os_id:settlementDetail.config.urlParam['os_id'],
                        typ:'json',
                        rows:params.pageSize,
                        page:params.pageNumber,
                        sidx:params.sortName,
                        sord:params.sortOrder
                    } 
                },
                responseHandler:function( res ){
                     return res.data;
                }
            };

            var options = $.extend(Default, options);
            $('#table').bootstrapTable('destroy');
            $('#table').bootstrapTable(options);
        },
        config: {
            urlParam:Public.urlParam()
        },
        query:{

        },
        init: function () {
            var t = this;
            t.runMethod();
        },
        runMethod: function () {
            var t = this;
            t.loadDetail();
            t.initEvent();
            t.initField();
        },

        initEvent: function () {
          
            var t = this;
            //订单审核，财务审核等
            $('body').on('click', '#btn-confirm', function () {
                var os_state = $(this).data('os_state');
                var os_id =settlementDetail.config.urlParam['os_id'];
                $.dialog.confirm('确认此结算单信息无误吗？',function(){
                    Public.ajax({
                        url: SYS.CONFIG.index_url + '?mdu=subsite&ctl=Subsite_Settlement&met=confirm&typ=json', // 审核
                        dataType: 'json',
                        cache: false,
                        data: {'os_id': os_id,'os_state': os_state},
                        success: function (response) {
                            if (response.status == 200) {
                                // $('#btn-review').remove();
                                $detail.os_state = 2;
                                parent.Public.tips({content: __('操作成功！')});
                            }else
                            {
                                parent.Public.tips({type: 1, content: __(response.msg)});
                            }
                        }
                    });
                })
                
            });


             //订单审核，财务审核等
            $('body').on('click', '#btn-review', function () {
                var os_state = $(this).data('os_state');
                var os_id =settlementDetail.config.urlParam['os_id'];
                $.dialog.confirm('确定审核此结算单吗？',function(){
                    Public.ajax({
                        url: SYS.CONFIG.index_url + '?mdu=subsite&ctl=Subsite_Settlement&met=review&typ=json', // 审核
                        dataType: 'json',
                        cache: false,
                        data: {'os_id': os_id,'os_state': os_state},
                        success: function (response) {
                            if (response.status == 200) {
                                // $('#btn-review').remove();
                                $detail.os_state = 3;
                                parent.Public.tips({content: __('审核成功！')});
                            }else
                            {
                                parent.Public.tips({type: 1, content: __(response.msg)});
                            }
                        }
                    });
                })
            });

             //订单审核，财务审核等
            $('body').on('click', '#btn-finish', function () {
                var os_state = $(this).data('os_state');
                var os_id =settlementDetail.config.urlParam['os_id'];
                $.dialog.confirm('确定已完成结算单的付款吗？',function(){
                    Public.ajax({
                        url: SYS.CONFIG.index_url + '?mdu=subsite&ctl=Subsite_Settlement&met=finish&typ=json', // 审核
                        dataType: 'json',
                        cache: false,
                        data: {'os_id': os_id,'os_state': os_state},
                        success: function (response) {
                            if (response.status == 200) {
                                // $('#btn-review').remove();
                                $detail.os_state = 4;
                                parent.Public.tips({content: __('操作成功！')});
                            }else
                            {
                                parent.Public.tips({type: 1, content: __(response.msg)});
                            }
                        }
                    });
                })
            });


             //打印订单
            $('body').on('click','#search',function () {
               if( $('#start_datetime').val() ){
                    t.query.start_datetime = $('#start_datetime').val();
                }

                if( $('#end_datetime').val() ){
                    t.query.end_datetime = $('#end_datetime').val();
                }

                $('.nav-tabs > li.active > a').trigger('click');
            });

           
            //打印订单
            $('body').on('click','#btn-print',function () {
                window.open(SYS.CONFIG.index_url + '?mdu=seller&ctl=Order_Base&met=push&typ=e&export=0&order_id=' + orderDetail.config.urlParam['order_id']);
            });

            //订单EXCEL导出
            $('body').on('click','#btn-export',function () {
                window.open(SYS.CONFIG.index_url + '?mdu=seller&ctl=Order_Base&met=push&typ=e&export=1&order_id=' + orderDetail.config.urlParam['order_id']);
            });

        },
        initField(){
            
            return this;

        }

    };

    $(function () {
        $detail = {};

        settlementDetail.init();

        $(document).on('click','#tab-order',function(){
            var url = $(this).data('url');
            settlementDetail.loadTable($order_col_model,{
                url:url,
                queryParams:settlementDetail.query
            });
        })

        $(document).on('click','#tab-return',function(){

            var url = $(this).data('url');
            settlementDetail.loadTable($return_col_model,{
                url:url,
                queryParams:settlementDetail.query
            });
        })
    })
});

</script>