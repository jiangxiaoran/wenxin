<?php if (!defined('ROOT_PATH')) {exit('No Permission');}?>
<link rel='stylesheet' href='<?=$this->css('bootstrap-select', true)?>'>

<style type="text/css">
    .flex {
        display: flex;
        align-items: center;
    }
    .wavy-line {
        color: #ccc;
        margin: 0 5px;
    }
    .calendar {
        width: 24px;
        height: 24px;
        position: absolute;
        right: 5px;
        top: 6px;
        background-image: url(<?=$this->img('calendar.png')?>);
        background-repeat: no-repeat;
        background-size: 100%;
        opacity: .7;
    }
    .relative {
        position: relative;
    }
    .red {
        color: red;
        margin-right: 5px;
    }
    .blue {
        color: #169BD5;
    }
    .tip {
        margin-left: 10px;
    }
    .w100 {
        width: 100%;
    }
    .btn-bordered {
        border: 1px solid #ccc;
    }
    .form-wraper {
        color: #333;
        padding: 10px 30px 30px;
        width: 900px;
    }
    .mtb0 {
        margin-top: 0 !important;
        margin-bottom: 0 !important;
    } 
    .form-group {
        display: flex;
        margin:20px 0;
    }
    .form-group .control-label {
        width: 120px;
        text-align: right;
        color: #333;
    }
    .form-group .form-input {
        margin-left: 20px;
    }
    .form-group .form-control {
        border:1px solid #ccc;
    } 

    .form-group .form-input input[type="input"] {
        width: 200px;
    }

    .form-group .form-input textarea {
        width: 500px;
        height: 100px;
    }

    .form-group .form-input .help {
        margin-top: 5px; 
    }
    .form-group .btn-group {
        margin: 0 auto;
    }
    .table-wrapper {
        margin-left: 10px;
    }
    .table-manage>tbody>tr>th,
    .table-manage>tbody>tr>td {
        text-align: center;
        vertical-align: middle;
    }
    .table-manage>tbody>tr>th {
        background-color: rgba(242, 242, 242, 1);
    }
    .table-manage>tbody>tr>td .form-control {
        margin: 0 auto;
        text-align: center;
    }
    
    .product-cell {

    }
    .product-cell dl {
        margin-bottom: 0;
        text-align: left;
    }
    .product-cell img,
    .product-cell dl {
        margin-left: 10px;
    }
 

    .input-mini{
        width:65px;
        margin: 0 5px;
        text-align: center;
    }
    [v-cloak] {
        display: none;
    }
	
					   

			   
						   
</style>
<link rel="stylesheet" type="text/css" href="<?=$this->css('plugins/validator/jquery.validator',true)?>" />

<script type="text/javascript" src="<?=$this->js('plugins/validator/jquery.validator',true)?>"></script>
<script type="text/javascript" src="<?=$this->js('plugins/validator/local/zh_CN',true)?>"></script>
<script src='<?=$this->js('bootstrap-select', true)?>'></script>
<script src='<?=$this->js('bootstrap-select-zh_CN', true)?>'></script>



<link rel="stylesheet" type="text/css" href="<?=$this->css('bootstrapdate/css/bootstrap-datetimepicker',true)?>" />
<script src='<?=$this->js('bootstrapdate/js/moment-with-locales', true)?>'></script>
<script src='<?=$this->js('bootstrapdate/js/bootstrap-datetimepicker', true)?>'></script>
<script type="text/javascript">

var activity_type_id = <?=StateCode::ACTIVITY_TYPE_PRE?> ; // 预售的类型 1142

</script>

<div class="page-container" id="app" v-cloak>
    <div class="main-content">
        <section class="content-header">
            <div class="row">
                <div class="col-sm-8">
                    <ol class="breadcrumb">
                        <li>
                            <strong>
                                <?php if( i('activity_id') ) :?> 
                                    编辑预售
                                <?php else:?>
                                    新增预售
                                <?php endif; ?>
                            </strong>
                        </li>   
                    </ol>
                </div>
            </div>
        </section>
        <div class="content-wrap" >
            <div class="form-wraper">
                <form id="form" class="form-horizontal" role="form">
                    <input type="hidden" name="activity_type_id" value="1103">
                    <input type="hidden" id="activity_id" name="activity_id" value="<?=i('activity_id')?>">

                    <div class="form-group">
                        <label  class="control-label"><i class="red">*</i>选择活动</label>
                        <div class="form-input">

                            <select class='selectpicker selectpicker1' name="activity_data_id" v-model="form.activity_data_id" @change="changeHandle">

                                <?php foreach ($data['activity_data'] as $key => $item) :?>
                                
                                <option data-stime="<?=$item['activity_starttime']?>" data-etime="<?=$item['activity_endtime']?>" value='<?=$item['activity_data_id']?>'><?=$item['activity_title']?></option> 
                                <?php endforeach;?>
                            </select>
                            <p v-if="form.activity_data_id>0">{{form.activity_starttime}}~{{form.activity_endtime}}</p>
                        </div>
                    </div>
                    <div class='form-group'>
                        <label class='control-label' ><?=__('预热时间')?>:</label>
                        <input type='email' class='form-control input-text' id="hot_starttime" name='hot_starttime' placeholder='' style="margin-right: 0" autocomplete="off" @keydown="handleNumbrtInput7" @blur="handleNumbrtInput7" @input="handleNumbrtInput7" v-model="form.activity_rule.hot_starttime">
                        <span class="wavy-line">~</span>
                        <input type='email' class='form-control input-text' id="hot_endtime" name='hot_endtime' placeholder='' autocomplete="off"  @keydown="handleNumbrtInput8" @blur="handleNumbrtInput8" @input="handleNumbrtInput8" v-model="form.activity_rule.hot_endtime">
                    </div>
                    
                    <div class='form-group'>
                        <label class='control-label' ><?=__('预售时间')?>:</label>
                        <input type='email' class='form-control input-text' id="pre_starttime" name='pre_starttime' placeholder='' style="margin-right: 0" autocomplete="off" disabled="disabled"  v-model="form.activity_rule.pre_starttime">
                        <span class="wavy-line">~</span>
                        <input type='email' class='form-control input-text' id="pre_endtime" name='pre_endtime' placeholder='' autocomplete="off" @keydown="handleNumbrtInput10" @blur="handleNumbrtInput10" @input="handleNumbrtInput10" v-model="form.activity_rule.pre_endtime" >
                    </div>
                    <div class='form-group'>
                        <label class='control-label' ><?=__('尾款支付时间')?>:</label>
                        <input type='email' class='form-control input-text' id="balance_starttime" name='balance_starttime' placeholder='' style="margin-right: 0" autocomplete="off"  @keydown="handleNumbrtInput11" @blur="handleNumbrtInput11" @input="handleNumbrtInput11" v-model="form.activity_rule.balance_starttime">
                        <span class="wavy-line">~</span>
                        <input type='email' class='form-control input-text' id="balance_endtime" name='balance_endtime' placeholder='' autocomplete="off" @keydown="handleNumbrtInput12" @blur="handleNumbrtInput12" @input="handleNumbrtInput12" v-model="form.activity_rule.balance_endtime" >
                    </div>
                    <div class="form-group">
                        <label  class="control-label"><i class="red">*</i>发货日期</label>
                        <div class="form-input">
                            
                           <!--  <label>
                                <input type="radio" name="deliver_type" v-model="form.activity_rule.deliverType" value="1"> 具体日期
                                <input type='email' class='form-control input-text' id="deliver_time" name='deliver_time' placeholder='' style="margin-right: 0" autocomplete="off"  >
                            </label> -->
                            
                            <label >
                                <!-- <input type="radio" name="deliver_type" v-model="form.activity_rule.deliverType" value="2"> 付款后 -->
                                <input type="number"   min="0"  @keydown="handleNumbrtInput4" @blur="handleNumbrtInput4" @input="handleNumbrtInput3" v-model="form.activity_rule.deliverDay" class="form-control input-mini"/>天
                            </label>    
                         
                        </div>
                    </div>
                     <div class="form-group">
                        <label  class="control-label"><i class="red">*</i>定金膨胀</label>
                        <div class="form-input">
                            
                            <label>
                                <input type="radio" @keydown="expand_type" @blur="expand_type" @input="expand_type" name="expand_type" v-model="form.activity_rule.expandType" value="1"> 开启
                              
                            </label>
                            
                            <label style="margin-left: 20px;">
                                <input type="radio" @keydown="expand_type1" @blur="expand_type1" @input="expand_type1" name="expand_type" v-model="form.activity_rule.expandType" value="2"> 关闭
                               
                            </label>    
                         
                        </div>
                    </div>
                     <div class="form-group">
                        <label  class="control-label"><i class="red">*</i>定金比例</label>
                        <div class="form-input">
                            
                            <label>
                                <input  type="number"   min="0"  @keydown="handleNumbrtInput5" @blur="handleNumbrtInput5" @input="handleNumbrtInput5" v-model="form.activity_rule.deposit" class="form-control input-mini"/>%
                              
                            </label>
                            
                            <label v-if="form.activity_rule.expandType==1" style="margin-left: 20px;">
                                膨胀后可抵<input type="number"   min="0"  @keydown="handleNumbrtInput6" @blur="handleNumbrtInput6" @input="handleNumbrtInput6" v-model="form.activity_rule.expand" class="form-control input-mini"/>%
                               
                            </label>    
                         
                        </div>
                    </div>
                   

                    

                  
                     <div class="form-group">
                        <label for="activity_time" class="control-label"><i class="red">*</i>订单取消</label>
                        <div class="form-input">
                            <span class="moth-txt">买家</span>
                            <input type="number"  min="0"  @keydown="handleNumbrtInput2"  @blur="handleNumbrtInput2" @input="handleNumbrtInput2" v-model="form.activity_rule.payDuration"  class="form-control input-mini"/>分钟内未付款，自动取消订单
                        </div>
                    </div>


                     <div class="form-group">
                        <label  class="control-label"><i class="red">*</i>每人限购</label>
                        <div class="form-input">
                            
                            <label>
                                <input type="radio" name="group_type" v-model="form.activity_rule.limitType" value="1"> 默认
                            </label>
                            
                            <label style="margin-left: 20px;">
                                <input type="radio" name="group_type" v-model="form.activity_rule.limitType" value="2"> 限购
                                <input type="number"   min="0"  @keydown="handleNumbrtInput3" @blur="handleNumbrtInput3" @input="handleNumbrtInput3" v-model="form.activity_rule.limitQuantity" class="form-control input-mini"/>件
                            </label>    
                         
                        </div>
                    </div>
                    
                    
                  
    
                    <!--  <div class="form-group">
                        <label for="activity_time" class="control-label"><i class="red">*</i>活动预告设置</label>
                        <div class="form-input">
                            <div class="radio">
                              <label>
                                <input type="radio" v-model="form.activity_rule.previewType" value="1" >
                                创建成功后就进行活动预告
                              </label>
                            </div>
                            
                            <div class="radio">
                              <label>
                                <input type="radio" v-model="form.activity_rule.previewType" value="2" >
                                不进行活动预告
                              </label>
                            </div>
                            
                            <div class="radio">
                              <label>
                                <input type="radio" v-model="form.activity_rule.previewType" value="3" >
                                活动开始前
                                
                              </label>
                              <input type="number" class="form-control input-mini" v-model="form.activity_rule.previewTime" >小时进行活动预告
                            </div>
                           
                        </div>
                    </div> -->
                    
                  

                    <div class="form-group" style="width:1200px;">
                        <label for="activity_desc" class="control-label"><i class="red">*</i>活动商品</label>
                        <div class="form-input">
                            <a href="javascript:;" class="btn blue" data-target="#productModal" data-toggle="modal" @click="getProduct(1)">选择商品</a>
                            <div style="width: 1000px;">
                                <table class="table table-bordered table-manage w100">
                                    <tr>
                                        <th>商品信息</th>
                                        <th width="150">原价（元）</th>
                                        <th width="150">定金（元）</th>
                                        <th width="150">膨胀金（元）</th>
                                        <th width="150">尾款（元）</th>
                                        <th>操作</th>
                                    </tr>
                                    <tr    :key="index" v-for="(item,index) in selectData">
                                        <td class="product-cell flex">
                                            
                                            <img :src="item.product_image" width="50">
                                            <dl>
                                               <dt>{{item.product_name}}</dt>
                                               <dd>库存：{{item.product_quantity}}</dd>
                                               <dd>已选{{item.items.length}}个规格</dd> 
                                            </dl>
                                        </td>
                                        <td>{{item.product_unit_price}}</td>
                                        <td>
                                   <!--  <input type="text" class="form-control" style="width: 60px" v-model="item.activity_deposit_price" @change="inputHandle(index,$event)"> -->
                                            {{item.activity_deposit_price}}
                                        </td>
                                        <td>
                                         <!--    <input type="text" class="form-control" style="width: 60px" v-model="item.activity_expand_price" @change="inputHandle1(index,$event)"> -->
                                            {{item.activity_expand_price}}
                                        </td>
                                        <td>
                                          <!--   <input type="text" class="form-control" style="width: 60px" v-model="item.activity_balance_price" @change="inputHandle2(index,$event)"> -->
                                            {{item.activity_balance_price}}
                                        </td>
                                        <td>
                                            <a href="javascript:void(0);" class="blue" data-target="#skuModal" data-toggle="modal" @click="setSkuData(item.items)">设置规格预售</a>
                                            <a href="javascript:;" class="blue" @click="removeHandle(item.product_id)">删除</a>
                                        </td>
                                    </tr>
                                </table>

                                 <div class="footer" style="display: none">
                                     <input type="checkbox" name="">
                                     <span>已选0项</span>
                                     <span>批量操作</span>
                                     <a href="javascript:;" class="btn btn-sm btn-bordered">设置规格预售</a>
                                 </div>
                            </div>
                        </div>
                    </div>
                    
                    
                    
                    
                    
                    

                    <div class="form-group">
                        <div class="btn-group">
                            <button type="submit" class="btn btn-default btn-primary" style="margin-right: 20px">确定</button>
                            
                            <a class="btn btn-default" id="btn-back" @click="back">取消</a>
                        </div>
                    </div>
                </form>
            </div>
        </div>

    </div>
    

    <div style="display: none;" class="modal fade" role="dialog" id="productModal" aria-labelledby="productModalLabel" aria-hidden="true">
        <div class="modal-dialog" style="width: 900px">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
                    <form class="form-inline mtb0" style="margin-bottom: 0">
                        <div class="form-group mtb0">
                            <label for="product_name" class="form-label"   ><?=__('商品名称')?>:</label>
                            <input type="input" v-model="searchData.product_name" class="form-control input-text" placeholder=""  autocomplete="off" >
                        </div>


                        <div class="form-group mtb0">
                            <label for="product_id" class="form-label"><?=__('产品SPU')?>:</label>
                            <input type="input"  v-model="searchData.product_id"  id="product_id" class="form-control input-text" placeholder="" autocomplete="off"  >
                        </div>
                        
                        <div class="btn-group">
                            <a class="btn btn-default btn-primary btn-defined" @click="searchHandle"><?=__('查询')?></a>
                        </div>

                    </form>
                </div>
                <div class="modal-body">
                    <div class="table-wrapper w100">
                        <table class="table table-bordered table-manage w100">
                            <tr>
                                <th>商品信息</th>
                                <th>原价（元）</th>
                                <th>操作</th>
                            </tr>
                            <tr :key="index" v-for="(item,index) in productData.items">
                                <td class="product-cell flex">
                                    
                                    <img :src="item.product_image" width="50">
                                    <dl>
                                       <dt>{{item.product_name}}</dt>
                                       <dd>库存：{{item.product_quantity}}</dd>
                                      
                                    </dl>
                                </td>
                                <td>{{item.product_unit_price}}</td>
                                
                                <td>
                                    <span v-if="item.activity_type_id && !checkSelected(item.product_id)">
                                        正在参加{{item.activity_type_title}}活动
                                    </span>
                                    <template v-else>
                                        <a href="javascript:;" class="btn btn-info" @click="clickHandle(item,2)" v-if="checkSelected(item.product_id)" >取消预售</a>
                                        <a href="javascript:;" class="btn btn-primary" @click="clickHandle(item,1)" v-else >参加预售</a>
                                    </template>
                                    
                                </td>
                            </tr>
                        </table>
                        
                        <ul class="pagination" id="pagination" v-if="productData.total　> 1" style="padding: 0;margin: 0"></ul>
                        
                    </div>


                </div>
               
            </div>
            <!-- /.modal-content -->
        </div>
        <!-- /.modal-dialog -->
    </div>
    
    <div style="display: none;" class="modal fade" role="dialog" id="skuModal" aria-labelledby="productModalLabel" aria-hidden="true">
        <div class="modal-dialog" style="width: 900px">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
                </div>
                <div class="modal-body">
                    <div class="table-wrapper w100">
                        <table class="table table-bordered table-manage w100">
                            <tr>
                                <th>规格</th>
                                <th>原价（元）</th>
                                <th>定金（元）</th>
                                <th>膨胀金（元）</th>
                                <th>尾款（元）</th>
                                <th>操作</th>
                            </tr>
                            <tr :key="index" v-for="(item,index) in skuData">
                                <td>
                                    <template v-if="item.item_name">
                                         <span v-for="spec_value in item.item_name" >{{spec_value}}</span>
                                    </template>
                                    <span v-else>无规格</span>
                                </td>
                                <td>{{item.item_unit_price}}</td>
                                <td>
                                   <!--  <input type="text" class="form-control" style="width: 60px" v-model="item.activity_deposit_price" @change="inputHandle(index,$event)"> -->
                                    {{item.activity_deposit_price}}
                                </td>
                                <td>
                                    <!-- <input type="text" class="form-control" style="width: 60px" v-model="item.activity_expand_price" @change="inputHandle1(index,$event)"> -->
                                    {{item.activity_expand_price}}
                                </td>
                                <td>
                                    <!-- <input type="text" class="form-control" style="width: 60px" v-model="item.activity_balance_price" @change="inputHandle2(index,$event)"> -->
                                    {{item.activity_balance_price}}
                                </td>
                                <td>

                                   <a href="javascript:;" class="btn btn-info" @click="skuHandle(item,index,2)" v-if="item.selected" >取消参加</a>
                                    <a href="javascript:;" class="btn btn-primary" @click="skuHandle(item,index,1)" v-else >参加预售</a>
                                    
                                </td>
                            </tr>
                        </table>
                        
                        <div class="footer">
                             <ul class="pagination" id="pagination" v-if="productData.total　> 1"></ul>

                         </div>

                    </div>


                </div>
                <div class="modal-footer">
                    <a rel="nofollow" class="btn btn-default" data-dismiss="modal" ><?=__('取消')?></a>
                </div>
            </div>
            <!-- /.modal-content -->
        </div>
        <!-- /.modal-dialog -->
    </div>


</div>

<script src="<?=$this->js('vue.min', true)?>"></script>
<script src="<?=$this->js('jquery.twbsPagination', true)?>"></script>
<script type="text/javascript">
    var activity_id = $('#activity_id').val(); 
    var app = new Vue({
        el: '#app',
        data: {
            activity_id:'',
            time:'',
            hold:false,
            form:{
                activity_type_id:activity_type_id,
                activity_data_id:0,
                activity_period:'',
                 category_id:"",
                 activity_starttime:'',
                 activity_endtime:'',
                //activity_pretime:'',//活动预告时间
                activity_rule:{
                   limitQuantity:'',//限购数量
                   limitType:1, //限购类型
                   actDuration:'',//活动持续时间
                   payDuration:'',//付款持续时间
                   expandType:2,
                   deposit:0,
                   expand:0,
                   pre_starttime:''
                }
            },
            productData:{
                page: 1,
                records: 0,
                total: 0,
                items: []
            },
            selectData:{},
            searchData:{
                product_state_id:1001,
                product_name:'',
                product_id:''
            },
            skuData:[],
           
        },
        methods: {
            getActivity( activity_id ){
                var _this = this;
                $.ajax({
                    type: 'get',
                    url:SYS.CONFIG.index_url+'?mdu=seller&ctl=Store_ActivityBase&met=detail&typ=json',
                    data: {activity_id:activity_id},
                    dataType: 'json',
                    success: function (result)
                    {  
                        if( result.status == 200 ){

                            _this.form.activity_type_id = result.data.activity_type_id ;
                            _this.form.activity_data_id = result.data.activity_data_id ;
                            _this.form.activity_period = result.data.activity_period ;
                            _this.form.category_id = result.data.category_id ;
                            _this.form.activity_starttime = result.data.activity_starttime;
                            _this.form.activity_endtime = result.data.activity_endtime;
                            if(Object.prototype.toString.call(result.data.activity_rule) === '[object Object]'){
                                _this.form.activity_rule = result.data.activity_rule;
                            }

                            $('.selectpicker1').selectpicker('val', result.data.activity_data_id);
                            $('.selectpicker2').selectpicker('val', result.data.category_id);
                            $('.selectpicker3').selectpicker('val', result.data.activity_period);
                            
                            if(typeof result.data.product =='object'){
                                _this.selectData = result.data.product;
                            }
                           
                        }
                    }
                });
            },
              getActivityData( activity_data_id ){
                var _this = this;
                $.ajax({
                    type: 'get',
                    url:SYS.CONFIG.index_url+'?mdu=seller&ctl=Store_ActivityData&met=detail&typ=json',
                    data: {activity_data_id:activity_data_id},
                    dataType: 'json',
                    success: function (result)
                    {  
                        if( result.status == 200 ){

                          
                            _this.form.activity_starttime = result.data.activity_starttime;
                            _this.form.activity_endtime = result.data.activity_endtime;
                          
                           
                        }
                    }
                });
            },
            getProduct( page ){
                if( this.hold ){
                    return;
                }

                var _this = this;
                var params = this.searchData;
                params.page = page ? page : 1;
                params.rows = 8;
                params.category_id = $('#category_id').val();
              
                $.ajax({
                    type: 'get',
                    url:SYS.CONFIG.index_url+'?mdu=seller&ctl=Product_Base&met=listsSpu&typ=json',
                    data: params,
                    dataType: 'json',
                    success: function (result)
                    {   
                        _this.hold = false;
                        if( result.status == 200 ){
                            _this.productData = result.data;
                            _this.renderPage();
                        }
                    }
                });
            },
            saveActivity(){
                var _this = this;
                var data = this.form;
                var products = [];
                var items    = [];

                if( !this.form.activity_data_id ){
                    return alert('请选择活动');
                }

                if( this.productNumber() == 0 ){
                    return alert('请选择活动商品');
                }
                if(this.form.activity_rule.hot_endtime<=this.form.activity_rule.hot_starttime){
                    return parent.Public.tips({type: 1, content : __('预热结束时间不能小于预热开始时间')});
                }

                if(this.form.activity_rule.pre_endtime<=this.form.activity_rule.pre_starttime){
                    console.log(this.form.activity_rule);
                    return parent.Public.tips({type: 1, content : __('预售结束时间不能小于预售开始时间')});
                }

                if(this.form.activity_rule.balance_endtime<=this.form.activity_rule.balance_starttime){
                    return parent.Public.tips({type: 1, content : __('付尾款结束时间不能小于付尾款开始时间')});
                }

                if(this.form.activity_rule.pre_starttime<=this.form.activity_rule.hot_endtime){
                    return parent.Public.tips({type: 1, content : __('预售开始时间不能小于预热结束时间')});
                }

                if(this.form.activity_rule.balance_starttime<=this.form.activity_rule.pre_endtime){
                    return parent.Public.tips({type: 1, content : __('付尾款开始时间不能小于预售结束时间')});
                }
                
                if(this.form.activity_starttime>this.form.activity_rule.hot_starttime||this.form.activity_endtime<this.form.activity_rule.hot_starttime){
                    return parent.Public.tips({type: 1, content : __('预热开始时间必须在活动范围时间内')});
                }

                if(this.form.activity_starttime>this.form.activity_rule.hot_endtime||this.form.activity_endtime<this.form.activity_rule.hot_endtime){
                    return parent.Public.tips({type: 1, content : __('预热结束时间必须在活动范围时间内')});
                }

                if(this.form.activity_starttime>this.form.activity_rule.pre_starttime||this.form.activity_endtime<this.form.activity_rule.pre_starttime){
                    return parent.Public.tips({type: 1, content : __('预售开始时间必须在活动范围时间内')});
                }

                if(this.form.activity_starttime>this.form.activity_rule.pre_endtime||this.form.activity_endtime<this.form.activity_rule.pre_endtime){
                    return parent.Public.tips({type: 1, content : __('预售结束时间必须在活动范围时间内')});
                }
                
                if(this.form.activity_starttime>this.form.activity_rule.balance_starttime||this.form.activity_endtime<this.form.activity_rule.balance_starttime){
                    return parent.Public.tips({type: 1, content : __('付尾款开始时间必须在活动范围时间内')});
                }

                if(this.form.activity_starttime>this.form.activity_rule.balance_endtime||this.form.activity_endtime<this.form.activity_rule.balance_endtime){
                    return parent.Public.tips({type: 1, content : __('付尾款结束时间必须在活动范围时间内')});
                }

                if(this.form.activity_rule.deposit>=100){
                    return parent.Public.tips({type: 1, content : __('定金比例不能大于等于百分之百')});
                }
                if(this.form.activity_rule.expand>=100){
                    return parent.Public.tips({type: 1, content : __('膨胀比例不能大于等于百分之百')});
                }
                if(this.form.activity_rule.expand<this.form.activity_rule.deposit){
                    return parent.Public.tips({type: 1, content : __('膨胀比例不能小于等于定金比例')});
                }
                for( var i in this.selectData ){
                    products.push({
                        product_id:this.selectData[i].product_id,
                        category_id:this.selectData[i].category_id,
                        activity_product_price:this.selectData[i].activity_product_price,
                        activity_product_id:this.selectData[i].activity_product_id ? this.selectData[i].activity_product_id : 0,
                        activity_deposit_price:this.selectData[i].activity_deposit_price,
                        activity_expand_price:this.selectData[i].activity_expand_price,
                        activity_balance_price:this.selectData[i].activity_balance_price,
                    })
                    for( var n in this.selectData[i].items ){
                        if( this.selectData[i].items[n].selected ){
                            items.push({
                                product_id:this.selectData[i].product_id,
                                category_id:this.selectData[i].category_id,
                                item_id:this.selectData[i].items[n].item_id,
                                activity_item_id:this.selectData[i].items[n].activity_item_id ? this.selectData[i].items[n].activity_item_id : 0,
                                activity_deposit_price:this.selectData[i].items[n].activity_deposit_price,
                                activity_expand_price:this.selectData[i].items[n].activity_expand_price,
                                activity_balance_price:this.selectData[i].items[n].activity_balance_price,
                            })
                        }
                    }
                }
                data.products = products;
                data.items    = items;

                Public.ajax({
                    type: 'post',
                    url:SYS.CONFIG.index_url+'?mdu=seller&ctl=Store_ActivityBase&met=save&typ=json',
                    data: data,
                    dataType: 'json',
                    success: function (result)
                    {
                        
                        if( result.status == 200 ){
                            _this.back();
                        } else {
                            parent.Public.tips({type: 1, content : __(result.msg)});
                        }
                    }
                });
            },
            validator(){
                var _this = this;
                $('#form').validator({
                    theme: 'yellow_right',
                    timely: true,
                    fields: {
                        'activity_type_id':      'required;',
                        'group_quantity':   'required;number',
                        'group_time':       'required;number',
                        'group_success':       'required;number'
                    },
                    valid: function(form){
                        _this.saveActivity();
                    }
                })
            },
            productNumber(){
                var number = 0;
                for( var i in this.selectData ){
                    number++;
                }
                return number;
            },
            selectedNumber( items ){
                var number = 0;
                for( var i in items ){
                    if( items[i].selected ){
                        number++;
                    }
                }
                return number;
            },
            optionHandle( start_time,end_time ){
                console.log( start_time );
                console.log( end_time );
                //this.time = time;
            },
            removeHandle(product_id){
                this.$delete(this.selectData,product_id);
            },
            selectHandle(){

            },
            setSkuData( items ){
                //this.skuData = items;
                // 刷新数据信息
                this.skuData = [] ;
                for(var  i in items){
                    this.skuData.push(items[i]);
                }

                console.log( this.skuData);
            },
            skuHandle(item,index,type){
                var product_id = item.product_id;

                if( type == 1 ){
                    this.$set(this.selectData[product_id].items[index],'selected',true);
                    this.$set(this.skuData[index],'selected',true);
                    this.$forceUpdate();

                } else {
                    if( this.selectedNumber(this.selectData[product_id].items[index]) <= 1 ){
                        return alert('至少选择一个规格商品参加活动');
                    }
                    this.$set(this.selectData[product_id].items[index],'selected',false);
                    this.$set(this.skuData[index],'selected',false);
                    this.$forceUpdate();
                }
            },
            clickHandle(item,type){
                var product_id = item.product_id;
                var deposit = this.form.activity_rule.deposit;
                var expand = this.form.activity_rule.expand;
                if(!deposit){
                    deposit = 0; 
                }
                if(!expand){
                    expand = 0; 
                }
                for( var i in item.items ){
                    item.items[i].selected = true;
                    item.items[i].activity_deposit_price =  (item.product_unit_price*deposit/100).toFixed(2);
                    item.items[i].activity_balance_price =  (item.product_unit_price-item.items[i].activity_deposit_price).toFixed(2);
                    item.items[i].activity_expand_price =  (item.product_unit_price*expand/100).toFixed(2);
                }
                item.activity_deposit_price =  (item.product_unit_price*deposit/100).toFixed(2);
                item.activity_balance_price =  (item.product_unit_price - item.activity_deposit_price).toFixed(2);
                item.activity_expand_price  =  (item.product_unit_price*expand/100).toFixed(2);
                if( type == 1 ){

                    this.$set(this.selectData,product_id,item);
                    console.log(this.selectData);
                } else {
                    this.$delete(this.selectData,product_id);
                    console.log(this.selectData);
                }
            },
            inputHandle( index,event ){
                console.log(index);

                for( var i in this.selectData ){
                    if(index == i){
                        for( var n in this.selectData[i].items ){
                            this.$set(this.selectData[i].items[n],'activity_deposit_price',event.target.value);
                        }
                    }
                }
                console.log(this.selectData);
            },
            inputHandle1( index,event ){
                for( var i in this.selectData ){
                    if(index == i){
                        for( var n in this.selectData[i].items ){
                            this.$set(this.selectData[i].items[n],'activity_expand_price',event.target.value);
                        }
                    }
                }
            },
            inputHandle2( index,event ){
                for( var i in this.selectData ){
                    if(index == i){
                        for( var n in this.selectData[i].items ){
                            this.$set(this.selectData[i].items[n],'activity_balance_price',event.target.value);
                        }
                    }
                }
            },
            changeHandle( event ){
                this.hold = false;
                this.getActivityData(this.form.activity_data_id);
                console.log(this.form);
            },
            searchHandle(){
                this.hold = false;
                this.getProduct(1);
            },
            checkSelected( product_id ){
                return this.selectData[product_id] ? true : false;
            },
            renderPage(){
                var _this = this;
                this.$nextTick(function () {
                    $('#pagination').pagination({
                        items: _this.productData.total,
                        itemOnPage: 8,
                        currentPage: _this.productData.page,
                        cssStyle: '',
                        prevText: '<span aria-hidden="true">&laquo;</span>',
                        nextText: '<span aria-hidden="true">&raquo;</span>',
                        onPageClick: function (page, evt) {
                            if( page != _this.productData.page ){
                                _this.getProduct( page );
                            }
                        }
                    });
                })
            },
            back(){
                window.location.href  = SYS.CONFIG.index_url+'?mdu=seller&ctl=Store_ActivityBase&met=show&typ=e&menu_id=20030304&activity_type_id=1142';
            },
			ninitTime:function(){
				    var _this = this;
				    $("#hot_starttime").datetimepicker({locale: moment.locale('zh-CN'),format: 'YYYY-MM-DD HH:mm:ss'});
                    $("#hot_endtime").datetimepicker({locale: moment.locale('zh-CN'),format: 'YYYY-MM-DD HH:mm:ss'});
                    // $("#pre_starttime").datetimepicker({locale: moment.locale('zh-CN'),format: 'YYYY-MM-DD HH:mm:ss'});
                    $("#pre_endtime").datetimepicker({locale: moment.locale('zh-CN'),format: 'YYYY-MM-DD HH:mm:ss'});
                    $("#balance_starttime").datetimepicker({locale: moment.locale('zh-CN'),format: 'YYYY-MM-DD HH:mm:ss'});
                    $("#balance_endtime").datetimepicker({locale: moment.locale('zh-CN'),format: 'YYYY-MM-DD HH:mm:ss'});
					 $('#datetimepicker6').datetimepicker({locale: 'zh-cn', format: 'H:s'});
					$('#datetimepicker7').datetimepicker({locale: 'zh-cn', format: 'H:s'});
					$("#datetimepicker6").on("dp.change",function (e) {
                        _this.form.activity_rule.daystime = $('#datetimepicker6').val();
						$('#datetimepicker7').data("DateTimePicker").minDate(e.date);
					});
					$("#datetimepicker7").on("dp.change",function (e) {
						$('#datetimepicker6').data("DateTimePicker").maxDate(e.date);
                         _this.form.activity_rule.dayetime = $('#datetimepicker7').val();
					});
					
					
					$('#datetimepicker8').datetimepicker({locale: 'zh-cn', format: 'H:s'});
					$('#datetimepicker9').datetimepicker({locale: 'zh-cn', format: 'H:s'});
					$("#datetimepicker8").on("dp.change",function (e) {
						$('#datetimepicker9').data("DateTimePicker").minDate(e.date);
                          _this.form.activity_rule.mothstime = $('#datetimepicker8').val();
					});
					$("#datetimepicker9").on("dp.change",function (e) {
						$('#datetimepicker8').data("DateTimePicker").maxDate(e.date);
                        _this.form.activity_rule.mothetime = $('#datetimepicker9').val();
					});
					
		
					
					
			},
            handleNumbrtInput(e) {
                // 去掉负数
                e.target.value=e.target.value.replace(/[^\d]/g,'');
                if(this.form.activity_rule.actDuration>=0){
                }else{
                  this.form.activity_rule.actDuration = e.target.value.replace(/[^\d]/g,'');
                }
                
            },
            handleNumbrtInput2(e) {
                // 去掉负数
                e.target.value=e.target.value.replace(/[^\d]/g,'');
                if(this.form.activity_rule.payDuration>=0){
                }else{
                   this.form.activity_rule.payDuration = e.target.value.replace(/[^\d]/g,'');
                }


            },
            handleNumbrtInput3(e) {
                // 去掉负数
                e.target.value=e.target.value.replace(/[^\d]/g,'');
                if(this.form.activity_rule.limitQuantity>=0){
                }else{
                  this.form.activity_rule.limitQuantity = e.target.value.replace(/[^\d]/g,'') ;
                }


            },
            handleNumbrtInput4(e) {
                // 去掉负数
                e.target.value=e.target.value.replace(/[^\d]/g,'');
                if(this.form.activity_rule.deliverDay>=0){
                }else{
                  this.form.activity_rule.deliverDay = e.target.value.replace(/[^\d]/g,'') ;
                }
            },
 
            handleNumbrtInput5(e) {
                // 去掉负数
                e.target.value=e.target.value.replace(/[^\d]/g,'');
                if(this.form.activity_rule.deposit>100){
                    return parent.Public.tips({type: 1, content : __('定金比例不能大于百分之百')});
                }   
                if(this.form.activity_rule.deposit>=0){
                    
                }else{
                  this.form.activity_rule.deposit = e.target.value.replace(/[^\d]/g,'') ;
                  this.$set(this.form);  
                }
                for( var i in this.selectData){
                        this.selectData[i].activity_deposit_price =  (this.selectData[i].product_unit_price*this.form.activity_rule.deposit/100).toFixed(2);
                        this.selectData[i].activity_balance_price =  (this.selectData[i].product_unit_price-this.selectData[i].activity_deposit_price).toFixed(2);
                        
                        this.$set(this.selectData[i],'activity_deposit_price',this.selectData[i].activity_deposit_price);
                        
                        this.$set(this.selectData[i],'activity_balance_price',this.selectData[i].activity_balance_price);
                        
                        for( var n in this.selectData[i].items ){
                            this.selectData[i].items[n].activity_deposit_price =  (this.selectData[i].items[n].item_unit_price*this.form.activity_rule.deposit/100).toFixed(2);

                            this.selectData[i].items[n].activity_balance_price =  (this.selectData[i].items[n].item_unit_price-this.selectData[i].items[n].activity_deposit_price).toFixed(2);
                            
                            this.$set(this.selectData[i].items[n],'activity_deposit_price',this.selectData[i].items[n].activity_deposit_price);
                            
                            this.$set(this.selectData[i].items[n],'activity_balance_price',this.selectData[i].items[n].activity_balance_price);
                            
                        }
                }
            },

            handleNumbrtInput6(e) {
                // 去掉负数
                e.target.value=e.target.value.replace(/[^\d]/g,'');
                if(this.form.activity_rule.expand>100){
                    return parent.Public.tips({type: 1, content : __('膨胀比例不能大于百分之百')});
                }  
                if(this.form.activity_rule.expand>=0){
                    
                    
                }else{
                   this.form.activity_rule.expand = e.target.value.replace(/[^\d]/g,'') ; 
                   this.$set(this.form);
                }
                for( var i in this.selectData){
                       
                    this.selectData[i].activity_expand_price =  (this.selectData[i].product_unit_price*this.form.activity_rule.expand/100).toFixed(2);
                    this.$set(this.selectData[i],'activity_expand_price',this.selectData[i].activity_expand_price);
                    for( var n in this.selectData[i].items ){
                        this.selectData[i].items[n].activity_expand_price =  (this.selectData[i].items[n].item_unit_price*this.form.activity_rule.expand/100).toFixed(2);
                        this.$set(this.selectData[i].items[n],'activity_expand_price',this.selectData[i].items[n].activity_expand_price);
                    }
                }
            },
            handleNumbrtInput7(e) {
                // 去掉负数
             
                if(this.form.activity_rule.hot_starttime>=0){
                }else{
                  this.form.activity_rule.hot_starttime = e.target.value ;
                }
            },
            handleNumbrtInput8(e) {
                // 去掉负数
               
                if(this.form.activity_rule.hot_endtime>=0){
                }else{
                  this.form.activity_rule.hot_endtime = e.target.value;
                  var second = this.dateAdd(e.target.value,1);
                  console.log(second);
                  this.form.activity_rule.pre_starttime = second;
                  this.$set(this.form);
                }
            },
            handleNumbrtInput9(e) {
                // 去掉负数
              
                if(this.form.activity_rule.pre_starttime>=0){
                }else{
                  this.form.activity_rule.pre_starttime = e.target.value ;
                }
            },
            handleNumbrtInput10(e) {
                // 去掉负数
               
                if(this.form.activity_rule.pre_endtime>=0){
                }else{
                  this.form.activity_rule.pre_endtime = e.target.value ;
                }
            },
            handleNumbrtInput11(e) {
                // 去掉负数
               
                if(this.form.activity_rule.balance_starttime>=0){
                }else{
                  this.form.activity_rule.balance_starttime = e.target.value ;
                }
            },
            handleNumbrtInput12(e) {
                // 去掉负数
               
                if(this.form.activity_rule.balance_endtime>=0){
                }else{
                  this.form.activity_rule.balance_endtime = e.target.value ;
                }
            },
            dateAdd(f,num){
                var f = new Date(f.substring(0,4),
                    f.substring(5,7)-1,
                    f.substring(8,10),
                    f.substring(11,13),
                    f.substring(14,16),
                    f.substring(17,19));
                f.setTime(f.getTime()+num*1000);
                var   y = f.getFullYear();
                      m = "0"+(f.getMonth()+1);
                      d = "0"+f.getDate();
                      h = "0"+f.getHours();
                      i = "0"+f.getMinutes()
                      s = "0"+f.getSeconds();
                return y+"-"+m.substring(m.length-2,m.length)+"-"+d.substring(d.length-2,d.length)+" "+h.substring(h.length-2,h.length)+":"+i.substring(i.length-2,i.length)+":"+s.substring(s.length-2,s.length);
            },
            expand_type(e) {
                // 去掉负数
               
               
                  this.form.activity_rule.expandType = e.target.value;
                  this.$set(this.form);

                
            },
           
            expand_type1(e) {
                // 去掉负数
               
                
                  this.form.activity_rule.expandType = e.target.value;

                  this.$set(this.form);
                
            }
        },
        computed: {
        　　  previewType() {
        　　　　   return this.form.activity_rule.previewType
        　　  },
            limitType() {
                return this.form.activity_rule.limitType
            }
        },
        watch: {
        　　　previewType(newValue, oldValue) {
        　　　　   if( newValue == 1 || newValue == 2 ){
                    this.form.activity_rule.previewTime = ''
                }
        　　  },
            limitType(newValue, oldValue){
                if( newValue == 1 ){
                    this.form.activity_rule.limitQuantity = ''
                }
            }
        },
        mounted() {
            _this = this;
            this.$nextTick(function () {
               _this.validator();

               $('.selectpicker').selectpicker('refresh');
            })
        },
        created() {
            if( Public.urlParam()['activity_id'] ){
                this.getActivity( Public.urlParam()['activity_id'] );
            }
			
			// 初始化日期函数
			
			 _this = this;
			 this.$nextTick(function () {
              
               _this.ninitTime();
            })
			
			
			
        },

    });
</script>
