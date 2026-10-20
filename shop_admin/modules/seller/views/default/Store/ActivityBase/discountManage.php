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
    [v-cloak] {
        display: none;
    }
	
	
	 				.item-title{
						  position:relative;
						    border-width: 0px;
							height: 18px;
							font-weight: 400;
							font-style: normal;
							margin-bottom:10px;
					   }
					   
					   .checkradio{}
					   .label-title{ margin-left:10px; margin-right:10px;}
					   .item-main{
						    border-width: 0px;
							position:relative;
							width: 887px;
							box-sizing: border-box;
							border-width: 1px;
							border-style: solid;
							border-color: rgba(215, 215, 215, 1);
							border-radius: 0px;
							padding: 20px;
						 }
.rule-contents{

}

.count-ttime{ width:66px;}
.count-daytime{width:50px;}
.rule-01 , .rule-02  , .rule-03{ margin-bottom:15px;}	
.rc-02{padding-left: 20px;}  
.item-ul{ padding:0px;} 
.item-li{ margin-bottom:5px;}
.inc-01{ width:40px;
padding:5px;}

.item-dv{ line-height:20px;}
.item-tip{ font-size:9px;}
.smallradio{ margin-right:5px !important;}
.curtimes{ margin-top: 10px; }	
.ruler-comtents{ padding-left: 125px; }	
.title-model{ color: #333; font-size: 16px; }	
.notempt{ position:relative; width: 100%; text-align: center; }

    .emptytips{
        height: 20px;
        line-height: 20px;
        padding-top: 7px;
        text-align: center;
        font-size: 14px;
        width: 209px;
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

var activity_type_id = "1103" ; // 限时折扣的活动类型 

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
                                    编辑限时折扣
                                <?php else:?>
                                    新增限时折扣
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
                            <?php if($data['activity_data']):  ?>

                            <select class='selectpicker selectpicker1' name="activity_data_id" v-model="form.activity_data_id" @change="changeHandle">
                                <?php foreach ($data['activity_data'] as $key => $item) :?>
                                <?php $time = $item['activity_starttime'].'~'.$item['activity_endtime'];?>
                                <option  @click="optionHandle('><?=$time?>')" value='<?=$item['activity_data_id']?>'  stime="<?=$item['activity_starttime']?>"
                                 etime="<?=$item['activity_endtime']?>"><?=$item['activity_title']?></option> 
                                <?php endforeach;?>
                            </select>
                            <p class="curtimes">{{time}}</p>

                            <?php else: ?>

                            <div class="emptytips">官方未发起</div>


                            <?php  endif; ?>


                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="activity_time" class="control-label"><i class="red">*</i>选择商品分类</label>
                        <div class="form-input">
                            <select class='selectpicker selectpicker2' id="category_id"  v-model="form.category_id" >
                            <?php foreach ($data['category'] as $key => $item) :?>
                                <option value='<?=$item['category_id']?>' ><?=$item['category_name']?></option>
                            <?php endforeach;?>
                            </select>
                        </div>
                    </div>
                  

                     <div class="form-group ruler-comtents">
                       
                        <div class="form-input  rule-contents">
                        	<div class="item-title"><input  id="rule"   v-model="form.activity_rule.rulebasetype"  class="checkradio" type="checkbox"  value="1"  /><label for="rule" class="label-title">按周期重复</label></div>
                             <div class="item-main"  v-if="form.activity_rule.rulebasetype">
                                <div  class="rule-01">
                                   <input  v-model="form.activity_rule.ruletype"  id="ruletype-1" type="radio"  value="1"/>
                                   <label for="ruletype-1" class="label-title">每天重复</label>
                                   <input class="form-control count-ttime"  v-model="form.activity_rule.daystime"  type="text"  id='datetimepicker6'    placeholder="00:00" /> 至
                                   <input     v-model="form.activity_rule.dayetime"  class="form-control count-ttime" type="text"  id='datetimepicker7'  placeholder="00:00" />
                                </div>
                                <div  class="rule-02">
                                 <div class="rc-01">
                                 	<input    v-model="form.activity_rule.ruletype"  id="ruletype-2" type="radio"  value="2" />
                                    <label for="ruletype-2" class="label-title">每周重复</label>
                                    </div>
                                 <div class="rc-02">
                                 	<input class="checkradio"  type="checkbox"  v-model="form.activity_rule.week1"   value="1"/> 周一
                                    <input  class="checkradio" type="checkbox"  v-model="form.activity_rule.week2"  value="2"/> 周二
                                    <input class="checkradio"  type="checkbox"  v-model="form.activity_rule.week3"  value="3"/> 周三
                                    <input  class="checkradio" type="checkbox"  v-model="form.activity_rule.week4"  value="4"/> 周四
                                    <input  class="checkradio" type="checkbox"  v-model="form.activity_rule.week5"  value="5"/> 周五
                                    <input  class="checkradio" type="checkbox"  v-model="form.activity_rule.week6"  value="6"/> 周六
                                    <input class="checkradio"  type="checkbox"  v-model="form.activity_rule.week7"  value="7"/> 周日
                                 </div>

                                </div>
                                <div  class="rule-03">
                                 <div class="rc-01">
                                 <input  v-model="form.activity_rule.ruletype"  id="ruletype-3" type="radio"  value="3" />
                                 <label for="ruletype-3" class="label-title">每月重复</label>
                                </div>
                                 <div class="rc-02">
                                 	<span class="moth-txt">每月</span>
                                    <input  value="1"  min="1" max="31" step="1" type="number"   v-model="form.activity_rule.mothday"  class="form-control count-daytime"/>日
                                    <input class="form-control count-ttime"    v-model="form.activity_rule.mothstime" type="text"  id='datetimepicker8'    placeholder="00:00" /> 至
                                    <input  class="form-control count-ttime" type="text"  v-model="form.activity_rule.mothetime" id='datetimepicker9'   placeholder="00:00" />
                                 </div>
                                
                                </div>
                             </div>

                        </div>
                    </div>
                    
                    
                     <div class="form-group">
                        <label for="activity_time" class="control-label"><i class="red">*</i>活动预告设置</label>
                        <div class="form-input">
                           <ul  class="item-ul">
                             <li class="item-li">
                                <input class="checkradio"  v-model="form.activity_rule.noticetime"   type="radio" value="1"/> 创建成功后就进行活动预告
                             </li>
                             <li class="item-li">
                                <input class="checkradio"  v-model="form.activity_rule.noticetime"   type="radio" value="2"/> 不进行活动预告
                             </li>
                             <li class="item-li">
                                <input class="checkradio"  v-model="form.activity_rule.noticetime"   type="radio" value="3"/> 活动开始前 
                                <input   class="form-control inc-01" v-model="form.activity_rule.noticehour" type="text" value="0"  />小时进行活动预告
                              </li>
                           </ul>
                           
                        </div>
                    </div>
                    
                  

                    <div class="form-group">
                        <label for="activity_desc" class="control-label"><i class="red">*</i>活动商品</label>
                        <div class="form-input">
                            <a href="javascript:;" class="btn blue" data-target="#productModal" data-toggle="modal" @click="getProduct(1)">选择商品</a>
                            <div style="width: 730px">
                                <table class="table table-bordered table-manage w100">
                                    <tr>
                                        <th>商品信息</th>
                                        <th>原价（元）</th>
                                        <th>折扣价（元）</th>
                                        <th>操作</th>
                                    </tr>
                                    <tr :key="index" v-for="(item,index) in selectData">
                                        <td class="product-cell flex">
                                             <input type="checkbox" name=""  v-model="item.ischecked"  @click="checkOneBatSet(item)">
                                            <img :src="item.product_image" width="50">
                                            <dl>
                                               <dt>{{item.product_name}}</dt>
                                               <dd>库存：{{item.product_quantity}}</dd>
                                               <dd>已选{{item.items.length}}个规格</dd> 
                                            </dl>
                                        </td>
                                        <td>{{item.product_unit_price}}</td>
                                        <td>
                                            <input type="text" class="form-control" style="width: 60px" v-model="item.activity_product_price" @change="inputHandle(index,$event)">
                                        </td>
                                        <td>
                                            <a href="javascript:;" class="blue" data-target="#skuModal" data-toggle="modal" @click="setSkuData(item.items)">设置规格折扣</a>
                                            <a href="javascript:;" class="blue" @click="removeHandle(item.product_id)">删除</a>
                                        </td>
                                    </tr>
                                </table>

                                 <div class="footer">
                                     <input type="checkbox" v-model="checkAll"  @click="checkAllBatSet">
                                     <span v-html="'已选' + checkNum + '项' "></span>
                                     <span>批量操作</span>
                                     <a href="javascript:void(0);"  data-target="#skuModal" data-toggle="modal" @click="batchSettings(1)" class="btn btn-sm btn-bordered">设置规格折扣</a>
                                 </div>
                            </div>
                        </div>
                    </div>
                    
                    
                    
                     <div class="form-group"  style="display:none;">
                        <label  class="control-label">促销价抹零设置</label>
                        <div class="form-input">
                           <div class="item-dv">
                           		<input class="smallradio"  v-model="form.activity_rule.small"   type="radio" value="1"/>抹零
                                <div class="item-tip">抹零是指付钱时不计整数以外的尾数；抹零对促销价低于1.00元的商品无效</div>
                           </div>
                        
                           <div class="item-dv">
                           	<input class="smallradio" v-model="form.activity_rule.small"   type="radio" value="2"/>抹去角和分
                            <input class="smallradio" v-model="form.activity_rule.small"   type="radio" value="3"/>抹去分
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
                            <input type="input" v-model="searchData.product_name" class="form-control input-text" name="product_name" placeholder=""  autocomplete="off" >
                        </div>


                        <div class="form-group mtb0">
                            <label for="product_id" class="form-label"><?=__('产品SPU')?>:</label>
                            <input type="input" v-model="searchData.product_id" id="product_id" class="form-control input-text" name="product_id" placeholder="" autocomplete="off"  >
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
                                        <a href="javascript:;" class="btn btn-info" @click="clickHandle(item,2)" v-if="checkSelected(item.product_id)" >取消折扣</a>
                                        <a href="javascript:;" class="btn btn-primary" @click="clickHandle(item,1)" v-else >参加折扣</a>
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
                    <div class="title-model">设置规格折扣</div>
                </div>
                <div class="modal-body">
                    <div class="table-wrapper w100"  v-if="skuData.length >0">
                        <table class="table table-bordered table-manage w100" >
                            <tr>
                                <th>商品名称</th>
                                <th>规格</th>
                                <th>原价（元）</th>
                                <th>折扣价（元）</th>
                                <th>操作</th>
                            </tr>
                            <tr :key="index" v-for="(item,index) in skuData">
                                </td>
                                <td>{{item.product_name}}</td>
                                <td>
                                    <template v-if="item.item_name">
                                         <span v-for="spec_value in item.item_name" >{{spec_value}}</span>
                                    </template>
                                    <span v-else>无规格</span>
                                </td>
                                <td>{{item.item_unit_price}}</td>
                                <td>
                                    <input type="text" class="form-control" style="width: 60px" v-model="item.activity_item_price">
                                </td>
                                <td>

                                   <a href="javascript:;" class="btn btn-info" @click="skuHandle(item,index,2)" 
                                   v-if="item.selected" :ssss = "item.selected" >取消参加</a>
                                    <a href="javascript:;" class="btn btn-primary" @click="skuHandle(item,index,1)" v-else >参加折扣</a>
                                    
                                </td>
                            </tr>
                        </table>
                        
                        <div class="footer">
                             <ul class="pagination" id="pagination" v-if="productData.total　> 1"></ul>

                         </div>

                    </div>
                    <div  v-else class="notempt">请选择商品</div>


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
            hold:false,
            form:{
                activity_type_id:activity_type_id,
                activity_data_id:0,
                category_id:0,
                activity_rule:{
                    group_type:'1',
                    group_quantity:'',
                    group_time:'',
                    group_success:'',
                    rulebasetype:'',
                    ruletype:'',
                    daystime:'',
                    dayetime:'',
                    week1:'',
                    week2:'',
                    week3:'',
                    week4:'',
                    week5:'',
                    week6:'',
                    week7:'',
                    mothday:'',
                    mothstime:'',
                    mothetime:'',
                    noticetime:"",
                    small:'',
                    noticehour:0,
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
            time:'',
            checkAll:false,
            checkNum:0,

           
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
                            
                            var formdata = result.data ;

                            _this.form = formdata ;

                            $('.selectpicker1').selectpicker('val', result.data.activity_data_id);
                            $('.selectpicker2').selectpicker('val', result.data.category_id);
                            _this.selectData = result.data.product;


                            _this.changeHandle();
                        }
                    }
                });
            },
            getProduct( page ){
                // if( this.hold ){
                //     return;
                // }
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
                for( var i in this.selectData ){
                    products.push({
                        product_id:this.selectData[i].product_id,
                        category_id:this.selectData[i].category_id,
                        activity_product_price:this.selectData[i].activity_product_price,
                        activity_product_id:this.selectData[i].activity_product_id ? this.selectData[i].activity_product_id : 0
                    })
                    for( var n in this.selectData[i].items ){
                        if( this.selectData[i].items[n].selected ){
                            items.push({
                                product_id:this.selectData[i].product_id,
                                category_id:this.selectData[i].category_id,
                                item_id:this.selectData[i].items[n].item_id,
                                activity_item_price:this.selectData[i].items[n].activity_item_price,
                                activity_item_id:this.selectData[i].items[n].activity_item_id ? this.selectData[i].items[n].activity_item_id : 0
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
            optionHandle( time ){
                this.time = time;
            },
            removeHandle(product_id){
                var  _this = this ;
                // 删除活动商品信息
                var param = {};
                    param.product_id = product_id ;
                Public.ajax({
                    type: 'post',
                    url:SYS.CONFIG.index_url+'?mdu=seller&ctl=Store_ActivityBase&met=deleteActivityPro&typ=json',
                    data: param,
                    dataType: 'json',
                    success: function (result)
                    {
                       
                        if( result.status == 200 ){
                            _this.$delete(_this.selectData,product_id);
                        } else {
                            parent.Public.tips({type: 1, content : __(result.msg)});
                        }
                    }
                });
            },
            selectHandle(){

            },
            setSkuData( items ){
              
                 this.skuData = [] ;
                for(var  i in items){
                    this.skuData.push(items[i]);
                }

            },
            skuHandle(item,index,type){
                var product_id = item.product_id;
                var skuData  =  this.skuData ;
                if( type == 1 ){
                     this.$set(this.selectData[product_id].items[index],'selected',true);
                     
                     // 为了刷新页面使用
                    this.skuData  = [] ;
                    for(var i in skuData){
                        var it = skuData[i] ;
                        if(i == index){
                           it.selected = true ;
                        }
                        this.skuData.push(it);
                    }

                } else {
                    if( this.selectedNumber(this.selectData[product_id].items) <= 1 ){
                        return alert('至少选择一个规格商品参加活动');
                        return true ;
                    }
                    this.$set(this.selectData[product_id].items[index],'selected',false);
                   // 为了刷新页面使用
                   this.skuData  = [] ;
                    for(var i in skuData){
                        var it = skuData[i] ;
                        if(i == index){
                           it.selected = false ;
                        }
                        this.skuData.push(it);
                    }
                  
                }
            },
            clickHandle(item,type){
                var product_id = item.product_id;
                for( var i in item.items ){
                    item.items[i].selected = true;
                }
                if( type === 1 ){
                    this.$set(this.selectData,product_id,item);
                } else {
                    this.$delete(this.selectData,product_id);
                }
            },
            inputHandle( index,event ){
                for( var i in this.selectData ){
                    if(i == index){
                        for( var n in this.selectData[i].items ){
                            if( !this.selectData[i].items[n].activity_item_price ){
                                this.$set(this.selectData[i].items[n],'activity_item_price',event.target.value);
                            }
                        }
                    }

                }
            },
            changeHandle( time,event ){
                this.hold = true;
                var activity_id = this.form.activity_data_id ;
                var  stime = $("select[name='activity_data_id']").find("option[value='"+activity_id+"']").attr("stime");
                var  etime = $("select[name='activity_data_id']").find("option[value='"+activity_id+"']").attr("etime");
                this.time = stime + "-" + etime ; 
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
                window.location.href  = SYS.CONFIG.index_url+'?mdu=seller&ctl=Store_ActivityBase&met=show&typ=e&menu_id=20030103&activity_type_id=1103';
            },
			ninitTime:function(){
				    var _this = this;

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
            batchSettings(type){
                // 批量设置新
                var _this = this ;
                 _this.skuData = [] ;
                var  selectData = this.selectData ;
                for(var  key  in selectData){
                    var item = selectData[key];
                    if(typeof item.ischecked != 'undefined' && item.ischecked){
                        var items = item.items;
                        for(var  i in items){
                            _this.skuData.push(items[i]);
                        }
                    }
                }
            },
            checkAllBatSet(){
               // 全选择按钮
              //  this.setCheckedDataSelectPro();
                var  _this = this ;
                var  flag = _this.checkAll ;
                var  selectData = this.selectData ;
                for(let key  in selectData){
                    if(flag){
                        _this.$set(_this.selectData[key],'ischecked',true);
                    }else{
                        _this.$set(_this.selectData[key],'ischecked',false);
                    }
                        
                }
                this.checkCheckdeeNum();

            },
            checkOneBatSet(item){
                var  _this = this ;
                if(typeof item.ischecked != 'undefined'){
                }else{
                    _this.$set(item,'ischecked',true);
                }
                this.checkCheckdeeNum();

            },
            setCheckedDataSelectPro:function(){
                var  selectData = this.selectData ;
                var  _this = this ;
                for(let key  in selectData){
                    var item = selectData[key];
                    if(typeof item.ischecked == 'undefined'){
                            _this.$set(_this.selectData[key],'ischecked',false);
                    }
                }


            },
            checkCheckdeeNum:function(){
                var  selectData = this.selectData ;
                var num = 0;
                for(let key  in selectData){
                    var item = selectData[key];
                    if(item.ischecked){
                        num += 1 ;
                    }
                }
                this.checkNum = num ;
            }
        },
        watch:{
            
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
