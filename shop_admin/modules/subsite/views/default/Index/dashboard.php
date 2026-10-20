<?php if (!defined('ROOT_PATH')){exit('No Permission');} ?>
<?php 
echo "<script type='text/javascript' language='javascript' src='//shop.xunyoutest.com/shop_admin/static/src/default/js/al_font/iconfont.js'></script>";
echo "<script type='text/javascript' language='javascript' src='//shop.xunyoutest.com/shop_admin/static/src/default/js/echarts.min.js'></script>";
?>
<script src="<?=$this->js('devexpress-web-14.1/js/globalize.min', true)?>"></script>
<script src="<?=$this->js('devexpress-web-14.1/js/dx.chartjs', true)?>"></script>
 
<!-- Imported styles on this page -->
<link rel="stylesheet" href="<?=$this->font('linecons/css/linecons', true)?>">
<link rel="stylesheet" href="<?=$this->font('meteocons/css/meteocons', true)?>">
<style type="text/css">    
body{

    -webkit-user-select: none;
    -moz-user-select: none;
    -ms-user-select: none;
    user-select: none;
    font-size: 14px;
}
a {
    color: #000;
    text-decoration: none !important;
  }
.bd-bottom {
      border-bottom: 1px solid #f5f5f5;
    }
.bd-right {
  border-right: 1px solid #f5f5f5;
}
.flex-bd {
    border: 1px solid #f5f5f5;
}
.offer-bd-right {
    border-right: 0;
}
.offer-bd-left {
    border-left: 0;
}
.offer-bd-bot {
    border-bottom: 0;
}
.offer-bd-top {
    border-top: 0;
}

.offer-padding-r {
    padding: 0 ;
}
@media (min-width: 576px) {
    .offer-padding-r {
      padding-right: 15px;
      padding-left: 15px;
    }
}

@media (min-width: 768px) {
    .offer-padding-r {
      padding-right: 15px;
      padding-left: 15px;
    }
}
@media (min-width: 992px){
    .offer-padding-r {
        padding-right: 0;
        padding-left: 15px;
    }
}
@media (min-width: 1024px) {
    .offer-padding-r {
        padding-right: 0px;
    }
}


.offer-padding-l {
    padding-left: 0;
}
@media (min-width: 576px) {
    .offer-padding-f {
         padding-right: 15px;
        padding-left: 15px;
    }
}

@media (min-width: 768px) {
    .offer-padding-f {
      padding-right: 15px;
        padding-left: 15px;
    }
}
@media (min-width: 992px){
    .offer-padding-f {
        padding-left: 0;
        padding-right: 15px;
    }
}


.flex {
  display: flex;
  flex-wrap: nowrap;
  justify-content: center;
  align-items: center;
}

.flex .flex-item {
    position: relative;
    min-height: 1px;
    padding-left: 15px;
    padding-right: 15px;
    flex-grow: 1;
    display: flex;
    flex-wrap: wrap;
    justify-content: center;
    align-items: center;
}
.flex .flex-grow-five {
    flex-grow: 5;
}
.flex.flex-wrap {
  flex-wrap: wrap;
} 

.flex .flex-item .item-icon {
  fill: currentColor;
  overflow: hidden;
  padding: 0 10px;
}
.flex .flex-item .item-icon img {

}
.flex .flex-item .item-icon .icon {
    width: 35px;
    height: 35px;
    color: #32438f !important;
}
.flex .flex-item .item-content h4{
    margin: 0;
    font-size: 15px;
    padding: 5px 0;
}
.flex .flex-item .item-content a {
    display: block;
    text-align: center;
    font-size: 20px;
    font-weight: bold;
}
#statistics_store_num {
    color: #418CD4
}
#statistics_product_num {
    color: #5FBEB6
}
#statistics_order_num {
    color: #FFB77E;
}
#statistics_trade_sum {
    color: #A9BBDB;
}
#statistics_settle_sum {
    color: #9F8871;
}
.basic {
    background: #ffffff;
}
.basic .basis-head {
    
}
.basic .basis-head h3 {
    margin: 0;
    padding-top: 15px;
    padding-bottom: 15px;
    padding-left: 30px;
    font-size: 16px;
    font-weight: 600;
}
.basic .basis-content {
  padding: 0;
  margin-bottom: 2px;
}
.basic .basis-content li {
    background: #fff;
    padding: 42px 0;
}
.basic .basis-content li:hover {
     background: #f5f5f5;
     cursor: pointer;
   }
.basic .basis-content .item-content {

}
.basic .basis-content .item-content a {
    text-align: left;
    font-size: 24px;
    color: #5264B3;
    margin-left: 5px;
}
.basic .basis-nav {
    display: flex;
    justify-content: space-between;
    align-items: center;
}
.basic .basis-nav .basis-nav-tab{
  margin-left: 30px;
}
.basic .basis-nav .basis-nav-tab-sub {
  margin-right: 30px;
}
.basic .basis-nav .basis-nav-tab,
.basic .basis-nav .basis-nav-tab-sub {
    display: flex;

}
.basic .basis-nav .basis-nav-tab li,
.basic .basis-nav .basis-nav-tab-sub li {
    padding-top: 11px;
    padding-bottom: 11px;
    padding-left: 5px;
    padding-right: 5px;
    height: 47px;
}
.basic .basis-nav .basis-nav-tab li {
  margin-right: 30px;
}
.basic .basis-nav .basis-nav-tab-sub li {
  margin-left: 30px;
}
.basic .basis-nav .basis-nav-tab li a {
   font-size: 16px;
  display: block;
  height: 100%;
  font-weight: 600; 
}
.basic .basis-nav .basis-nav-tab-sub li a{
  font-size: 14px;
  color: #7b7b7b;
}
.basic .basis-nav .basis-nav-tab .current,
.basic .basis-nav .basis-nav-tab-sub .current {
  
    border-bottom: 3px solid #5264B3;
}
.basic .basis-nav .basis-nav-tab .current a,
.basic .basis-nav .basis-nav-tab-sub .current a {
  color: #5264B3;
}

.basic .basis-group {
      text-align: center;
    margin: 0 40px;
    margin-top: 1px;
    padding-top: 20px;
}
.basic .basis-group .basis-group-inner {
    height: 38px;
    line-height: 38px;
}
.basic .basis-group dt {
   background: #EFF2F9;
   height: 38px;
     line-height: 38px;
 }
.basic .basis-group dd{
   height: 38px;
   line-height: 38px;
   color: #5264B3;
 }
.basic .basis-group dd:nth-child(odd) {
   background:#F7F7F7;
 }
.basic .basis-group {
   background: #fff;
   min-height: 288px;
 }
.basic .basis-group span {
   padding: 0 5px;
   height: 38px;
   overflow:hidden;
 }

  .page-container .main-content {
      padding-top: 15px;
      padding-left: 15px;
  }
  /* 新增店铺，商品，头条，交易 */
  .increase_items {
    background: #fff; 
    padding: 40px 0;
    border-radius: 5px;
  }
.basis-body .icon {
   color: #32438f !important;
}
</style>
<div class="page-container"><!-- add class "sidebar-collapsed" to close sidebar by default, "chat-visible" to make chat appear always -->
    <div class="main-content">
        <div class="" id="dashboard" style="background: #fff">
             <div class="row" style="margin: 0">
                <div class="basic" id="statistics">
                    <div class="basis-head">
                        <div class="basis-nav">
                            <h3>运营数据</h3>
                            <div class="basis-nav-tab-sub">
                                <li class = "current" data-for="date" data-date="today"><a href="javascript:;" >今日</a></li>
                                <li class = "" data-for="date" data-date="yestertoday"><a href="javascript:;" >昨日</a></li>
                                <li data-for="date" data-date="week"><a href="javascript:;" >本周</a></li>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- 新增店铺/新增商品/今日头条/今日交易 -->
            <div class="row">
              
              <div class="col-sm-12 col-md-12">
                <div class="increase_items">
                    <div class="row flex">
                          <div class="flex-item"></div>

                          <div class="flex flex-item flex-grow-five">
                             <div class = "item-icon">
                              <img src="//shop.xunyoutest.com/shop_admin/static/src/default/images/qietu/icon-1.png" alt="">                   
                             </div>
                             <div class = "item-content">
                                <h4>新增店铺</h4>
                               
                                <a href="javascript:;" id="statistics_store_num"><?= intval($data['statistics']['store_num'])?></a>
                             </div> 
                          </div>

                          <div class="flex flex-item flex-grow-five" >
                            <div class = "item-icon">
                                <img src="//shop.xunyoutest.com/shop_admin/static/src/default/images/qietu/icon-2.png" alt="">

                            </div>
                           <div class = "item-content">
                             <h4>新增商品</h4>
                              <a href="javascript:;" id="statistics_product_num"><?=intval($data['statistics']['product_num'])?></a>
                           </div> 
                          </div>
                          
                          <div class="flex flex-item flex-grow-five">
                              <div class = "item-icon">
                              <img src="//shop.xunyoutest.com/shop_admin/static/src/default/images/qietu/icon-3.png" alt="">

                              </div>
                              <div class = "item-content">
                                  <h4>新增订单</h4>
                                  <a href="javascript:;" id="statistics_order_num"><?=intval($data['statistics']['order_num'])?></a>
                              </div>
                          </div>

                          <div class="flex flex-item flex-grow-five">
                               <div class = "icon">
                               <img src="//shop.xunyoutest.com/shop_admin/static/src/default/images/qietu/icon-4.png" alt="">

                               </div>
                               <div class = "item-content">
                                   <h4>新增交易</h4>
                                   <a href="javascript:;" id="statistics_trade_sum"><?=intval($data['statistics']['trade_sum'])?></a>
                               </div>
                          </div>

                          <div class="flex flex-item flex-grow-five">
                            <div class = "item-icon">
                            <img src="//shop.xunyoutest.com/shop_admin/static/src/default/images/qietu/icon-5.png" alt="">

                            </div>
                            <div class = "item-content">
                                <h4>待结算金额</h4>
                                <a href="javascript:;">0</a>
                            </div>
                          </div>
                          
                          <div class="flex-item"></div>
                    </div>
                </div>
                    

              </div>
             </div>
         
       
            <!-- 待处理业务/店铺销量/商品销量 -->
            <div class="row">
                <div class="col-sm-12 col-md-6 offer-padding-r">
                    <div class="basic">
                        <div class="basis-head">
                              <h3>待处理业务</h3>
                        </div>
                        <div class="basis-body">
                            <ul class="basis-content flex flex-wrap">
                                 <li class="flex-item col-4 flex-bd offer-bd-right" id="delay_store_num">
                                     <div class="item-icon">
                                          <svg class="icon" aria-hidden="true">
                                             <use xlink:href="#icon-dianpu2"></use>
                                           </svg>
                                     </div>
                                     <div class="item-content">
                                     <h4>待审核店铺</h4>
                                        <a href="javascript:;" ><?=intval($data['delay']['store_num'])?></a>
                                     </div>
                                </li>
                                <li class="flex-item col-4 flex-bd offer-bd-right" id="delay_product_num">
                                    <div class="item-icon">
                                        <svg class="icon" aria-hidden="true">
                                             <use xlink:href="#icon-shangping"></use>
                                           </svg>
                                     </div>
                                    <div class="item-content">
                                    <h4>待审核商品</h4>
                                      <a href="javascript:;" ><?=intval($data['delay']['product_num'])?></a>
                                    </div>
                                </li>
                                <li class="flex-item col-4 flex-bd offer-bd-right" id="delay_order_num">
                                     <div class="item-icon">
                                       <svg class="icon" aria-hidden="true">
                                               <use xlink:href="#icon-message"></use>
                                             </svg>
                                       </div>
                                     <div class="item-content">
                                     <h4>待回复订单</h4>
                                       <a href="javascript:;" ><?=intval($data['delay']['order_num'])?></a>
                                     </div>
                                </li>
                                <li class="flex-item col-4 flex-bd offer-bd-top offer-bd-right" id="delay_settle_num">
                                    <div class="item-icon">
                                        <svg class="icon" aria-hidden="true">
                                                 <use xlink:href="#icon-tubiaolunkuo-"></use>
                                               </svg>
                                         </div>
                                    <div class="item-content">
                                      <h4>待审核结算</h4>
                                      <a href="javascript:;" ><?=intval($data['delay']['settle_num'])?></a>
                                    </div>
                                </li>
                                <li class="flex-item col-4 flex-bd offer-bd-top offer-bd-right" id="delay_withdraw_num">
                                     <div class="item-icon">
                                          <svg class="icon" aria-hidden="true">
                                             <use xlink:href="#icon-qian"></use>
                                          </svg>
                                     </div>
                                     <div class="item-content">
                                     <h4>待审核提现</h4>
                                       <a href="javascript:;" ><?=intval($data['delay']['withdraw_num'])?></a>
                                     </div>
                                </li>
                                <li class="flex-item col-4 flex-bd offer-bd-top offer-bd-right" id="delay_activity_num">
                                    <div class="item-icon">
                                        <svg class="icon" aria-hidden="true">
                                            <use xlink:href="#icon-jiaoyiguanli"></use>
                                        </svg>
                                     </div>
                                    <div class="item-content">
                                    <h4>待发货订单</h4>
                                      <a href="javascript:;" >0</a>
                                    </div>
                                </li>
                            </ul>
                            
                        </div>
                    </div>

                </div>

                <div class="col-sm-12 col-md-6 offer-padding-f">
                    <div class="basic" id="sales">
                        <div class="basis-head">
                            <div class="basis-nav">
                                <div class="basis-nav-tab">
                                    <li class = "current border" data-for="kind" data-kind="store"><a href="javascript:;" >店铺销量</a></li>
                                    <li data-for="kind" data-kind="product" class = "border"><a href="javascript:;" >商品销量</a></li>
                                </div>
                                <div class="basis-nav-tab-sub">
                                    <li class = "current" data-for="date" data-date="today"><a href="javascript:;" >今日</a></li>
                                    <li data-for="date" data-date="week"><a href="javascript:;" >本周</a></li>
                                </div>
                            </div>


                        </div>
                        <div class="basis-body">
                            <div class="basis-body-content">
                              <dl class = "basis-group" id="sale_group">
                               <dt class = "row basis-group-inner"> 
                                      <span class = "col-xs-3"><?=__('店铺名称')?></span>
                                      <span class = "col-xs-3"><?=__('店铺销量')?></span>
                                      <span class = "col-xs-3"><?=__('商品数量')?></span>
                                      <span class = "col-xs-3"><?=__('店铺收藏')?></span>
                               </dt>

                               <?php foreach ($data['sales']['store'] as $key => $row ) :?> 
                                  <dd class = "row"> 
                                      <span class = "col-xs-3"><?=$row['store_name']?></span>
                                      <span class = "col-xs-3"><?=$row['order_item_nums']?></span>
                                      <span class = "col-xs-3"><?=$row['store_product_num']?></span>
                                      <span class = "col-xs-3"><?=$row['store_favorite_num']?></span>
                                  </dd>
                               <?php endforeach; ?>
                              </dl>
                            </div>
                            
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="row">
                <div class="col-sm-12 col-md-6 offer-padding-r">
                    <div class="basic" id="orders">
                        <div class="basis-head">
                            <div class="basis-nav">
                                <div class="basis-nav-tab">
                                    <li class = "current border" data-for="kind" data-kind="num"><a href="javascript:;" >订单数量</a></li>
                                    <li data-for="kind" data-kind="sum" class = "border"><a href="javascript:;" >订单金额</a></li>
                                </div>
                                <div class="basis-nav-tab-sub">
                                    <li class = "current" data-for="date" data-date="today"><a href="javascript:;" >今日</a></li>
                                    <li class = "" data-for="date" data-date="yestertoday"><a href="javascript:;" >昨日</a></li>
                                    <li data-for="date" data-date="week"><a href="javascript:;" >本周</a></li>
                                </div>
                            </div>


                        </div>
                        <div class="basis-body">
                            <div class="basis-body-content">
                              <div id="main" class = "ect_left" style="height:400px;"></div>  
                            </div>
                            
                        </div>
                    </div>
                </div>

                <div class="col-sm-12 col-md-6 offer-padding-l">
                    <div class="basic" id="users">
                        <div class="basis-head">
                            <div class="basis-nav">
                                <div class="basis-nav-tab">
                                    <li class = "" data-for="kind" data-kind="num"><a href="javascript:;" >新增会员</a></li>
                                </div>
                                <div class="basis-nav-tab-sub">
                                    <li class = "current" data-for="date" data-date="today"><a href="javascript:;" >今日</a></li>
                                    <li class = "" data-for="date" data-date="yestertoday"><a href="javascript:;" >昨日</a></li>
                                    <li data-for="date" data-date="week"><a href="javascript:;" >本周</a></li>
                                </div>
                            </div>


                        </div>
                        <div class="basis-body">
                            <div class="basis-body-content">
                              <div id="ect_left" class = "ect_right" style="height:400px;"></div>  
                            </div>
                            
                        </div>
                    </div>
                </div>
            </div>
        </div>
           
    
    <!-- <div class="ect">
    <div id="main" class = "ect_left" style="height:400px;"></div>
    <div id="ect_left" class = "ect_right" style="height:400px;"></div>

    </div> -->

 
 <!-- 后边div -->
  </div>
</div>
<script type="text/javascript">
    $(function(){
        $('#delay_store_num').click(function(){
            var title = __('待审核店铺');
            var url = SYS.CONFIG.index_url + '?ctl=Store_Base&met=index&tab=verify';

            parent.tab.addTabItem({
                tabid: 'Store_Base-index',
                text : title,
                url  : url
            });
        });

        $('#delay_product_num').click(function(){
            var title = __('待审核商品');
            var url = SYS.CONFIG.index_url + '?ctl=Product_Base&met=index&tab=verify';

            parent.tab.addTabItem({
                tabid: 'Product_Base-index',
                text : title,
                url  : url
            });
        })

        $('#delay_order_num').click(function(){
            var title = __('待回复订单');
            var url = SYS.CONFIG.index_url + '?mdu=sns&ctl=Product_AskBase&met=index&ask_status=0';

            parent.tab.addTabItem({
                tabid: 'Product_AskBase-index',
                text : title,
                url  : url
            });
        })

        $('#delay_settle_num').click(function(){
            var title = __('待审核结算');
            var url = SYS.CONFIG.index_url + '?ctl=Order_Settlement&met=index&os_state=2';

            parent.tab.addTabItem({
                tabid: 'Order_Settlement-index',
                text : title,
                url  : url
            });
        })


        $('#delay_withdraw_num').click(function(){
            var title = __('待审核提现');
            var url = SYS.CONFIG.index_url + '?mdu=pay&ctl=Consume_Withdraw&met=index&withdraw_state=0';

            parent.tab.addTabItem({
                tabid: 'Consume_Withdraw-index',
                text : title,
                url  : url
            });
        })


        $('#delay_activity_num').click(function(){
            var title = __('待发货订单');
            var url = SYS.CONFIG.index_url + '?ctl=Order_Base&met=index&order_state_id=2030';

            parent.tab.addTabItem({
                tabid: 'Order_Base-delivery',
                text : title,
                url  : url
            });
        })

    })
</script>
<script type="text/javascript">
    // 基于准备好的dom，初始化echarts实例
    var ordersChart = echarts.init(document.getElementById('main'));

    // 指定图表的配置项和数据
    var option =  {
        color: ['#3398DB'],
        tooltip : {
            trigger: 'axis',
            axisPointer : {            // 坐标轴指示器，坐标轴触发有效
                type : 'shadow'        // 默认为直线，可选为：'line' | 'shadow'
            }
        },
        grid: {
            left: '3%',
            right: '4%',
            bottom: '3%',
            containLabel: true
        },
        xAxis : [
            {
                type : 'category',
                data : ['0-4', '4-8', '8-12', '12-16', '16-20', '20-24'],
                axisTick: {
                    alignWithLabel: true
                }
            }
        ],
        yAxis : [
            {
                type : 'value'
            }
        ],
        series : [
            {
                name:'直接访问',
                type:'bar',
                barWidth: 30,
                itemStyle:{
                    normal:{
                        color:'#5e66b5',
                        barBorderRadius: [8, 8, 2, 2]
                    }
                },
                data:<?=json_encode(array_values($data['orders']['num']['items']));?>
            }
        ]
    };


    // 使用刚指定的配置项和数据显示图表。
    ordersChart.setOption(option);
</script>


<script type="text/javascript">
    // 基于准备好的dom，初始化echarts实例
    var usersChart = echarts.init(document.getElementById('ect_left'));

    // 指定图表的配置项和数据
    var option =  {
        color: ['#3398DB'],
        tooltip : {
            trigger: 'axis',
            axisPointer : {            // 坐标轴指示器，坐标轴触发有效
                type : 'shadow'        // 默认为直线，可选为：'line' | 'shadow'
            }
        },
        grid: {
            left: '3%',
            right: '4%',
            bottom: '3%',
            containLabel: true
        },
        xAxis : [
            {
                type : 'category',
                data : ['0-4', '4-8', '8-12', '12-16', '16-20', '20-24'],
                axisTick: {
                    alignWithLabel: true
                }
            }
        ],
        yAxis : [
            {
                type : 'value'
            }
        ],
        series : [
            {
                name:'直接访问',
                type:'bar',
                barWidth: 30,
                itemStyle:{
                    normal:{
                        color:'#5e66b5',
                        barBorderRadius: [8, 8, 2, 2]
                    }
                },
                data:<?=json_encode(array_values($data['users']['num']));?>
            }
        ]
    };


    // 使用刚指定的配置项和数据显示图表。
    usersChart.setOption(option);

    $('#statistics [data-for="date"]').click(function(){
        var flag = $(this).hasClass('current');
        $('#statistics').find('[data-for="date"]').removeClass('current');
        $(this).addClass('current');
        
        if( !flag ){
            var date = $(this).data('date');
            renderStatisticsDate( date );
        }
    })

    $('#sales [data-for="kind"]').click(function(){
        var flag = $(this).hasClass('current');
        $('#sales').find('[data-for="kind"]').removeClass('current');
        $(this).addClass('current');
        
        if( !flag ){
            var kind = $(this).data('kind')
            var date = $('#sales').find('[data-for="date"].current').data('date');
            renderSalesTable( kind,date );
        }
    })


    $('#sales [data-for="date"]').click(function(){
        var flag = $(this).hasClass('current');
        $('#sales').find('[data-for="date"]').removeClass('current');
        $(this).addClass('current');
        
        if( !flag ){
            var date = $(this).data('date');
            var kind = $('#sales').find('[data-for="kind"].current').data('kind');
            renderSalesTable( kind,date );
        }
    })

    $('#orders [data-for="kind"]').click(function(){
        var flag = $(this).hasClass('current');
        $(this).addClass('current').siblings('[data-for="kind"]').removeClass('current');

        if( !flag ){
            var kind = $(this).data('kind');
            var date = $(this).siblings('[data-for="date"].current').data('date');
            renderOrdersChart(kind,date);
        }

      
    })

    $('#orders [data-for="date"]').click(function(){
        var flag = $(this).hasClass('current');
        $(this).addClass('current').siblings('[data-for="date"]').removeClass('current');

        if( !flag ){
            var date = $(this).data('date');
            var kind = $(this).siblings('[data-for="kind"].current').data('kind');
            renderOrdersChart(kind,date);
        }
    })

    $('#users [data-for="date"]').click(function(){
      var flag = $(this).hasClass('current');
      $(this).addClass('current').siblings('[data-for="date"]').removeClass('current');
      var date = $(this).data('date');
      
      if( !flag ){
          
          renderUsersChare(date);
      }
    })

    //渲染统计数据
    function renderStatisticsDate( date,sdate,edate ){
        $.ajax({
            url:SYS.CONFIG.index_url + '?ctl=Analytics&met=statisticsData&typ=json',
            data:{date:date,sdate:sdate,edate:edate},
            async:false,
            dataType:'JSON',
            success:function( res ){
                if( res.status == 200 ){
                    $('#statistics_order_num').html(res.data.order_num);
                    $('#statistics_product_num').html(res.data.product_num);
                    $('#statistics_store_num').html(res.data.store_num);
                    $('#statistics_trade_sum').html(res.data.trade_sum);
                }
            },
        })
    }

    
    //绘制销量图表
    function renderSalesTable(kind,date,sdate,edate ){
        $.ajax({
            url:SYS.CONFIG.index_url + '?ctl=Analytics&met=salesData&typ=json',
            data:{ kind:kind,date:date,sdate:sdate,edate:edate },
            dataType:'JSON',
            async:false,
            success:function( res ){
                if( res.status == 200 ){
                    var data = res.data;
                    
                    if ( 'product' == kind  ){
                        var html = '<dt class="row"><span class="col-xs-3">商品名称</span><span class="col-xs-3">商品销量</span><span class="col-xs-3">商品价格</span><span class="col-xs-3">商品收藏</span></dt>';
                        for( var i = 0; i < data.length;i++ ){
                          html += '<dd class="row"><span class="col-xs-3">'+data[i].product_name+'</span><span class="col-xs-3">'+data[i].order_item_nums+'</span><span class="col-xs-3">'+data[i].product_unit_price+'</span><span class="col-xs-3">'+data[i].product_favorite_num+'</span></dd>';
                        }
                    } else {
                        var html = '<dt class="row"><span class="col-xs-3">店铺名称</span><span class="col-xs-3">店铺销量</span><span class="col-xs-3">商品数量</span><span class="col-xs-3">店铺收藏</span></dt>';
                        for( var i = 0; i < data.length;i++ ){
                          html += '<dd class="row"><span class="col-xs-3">'+data[i].store_name+'</span><span class="col-xs-3">'+data[i].order_item_nums+'</span><span class="col-xs-3">'+data[i].store_product_num+'</span><span class="col-xs-3">'+data[i].store_favorite_num+'</span></dd>';
                        }
                    }
                    $('#sale_group').html(html);
                }
            },
        })
    }   

    //绘制订单图标
    function renderOrdersChart( kind,date,sdate,edate ){
        $.ajax({
            url:SYS.CONFIG.index_url + '?ctl=Analytics&met=ordersData&typ=json',
            data:{ kind:kind,date:date,sdate:sdate,edate:edate },
            dataType:'JSON',
            async:false,
            success:function( res ){
                if( res.status == 200 ){
                    ordersChart.setOption({
                        series:[{
                            data: res.data.items                            
                        }],
                        xAxis:[{
                            data: res.data.abscissa
                        }]
                    });
                }
            },
        })
    }


    //绘制会员图表
    function renderUsersChare( date,sdate,edate ){
        $.ajax({
            url:SYS.CONFIG.index_url + '?ctl=Analytics&met=usersData&typ=json',
            data:{ date:date,sdate:sdate,edate:edate },
            dataType:'JSON',
            async:false,
            success:function( res ){
                if( res.status == 200 ){
                    usersChart.setOption({
                        series:[{
                            data: res.data.items                            
                        }],
                        xAxis:[{
                            data: res.data.abscissa
                        }]
                    });
                }
            },
        })
    }

</script>
<!-- Imported scripts on this page -->
<script src="<?=$this->js('plugins/jvectormap/jquery-jvectormap-1.2.2.min', true)?>"></script>
<script src="<?=$this->js('plugins/jvectormap/regions/jquery-jvectormap-world-mill-en', true)?>"></script>
<script src="<?=$this->js('qianyi-widgets')?>"></script>




