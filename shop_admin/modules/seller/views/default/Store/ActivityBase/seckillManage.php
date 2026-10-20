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

var activity_type_id = <?=StateCode::ACTIVITY_TYPE_FLASHSALE?> ; // 秒杀的类型 1122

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
                                    编辑限时秒杀
                                <?php else:?>
                                    新增限时秒杀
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

                            <?php   if($data['activity_data']):  ?>
                            <select class='selectpicker selectpicker1' name="activity_data_id" v-model="form.activity_data_id" @change="changeHandle">
                                <?php foreach ($data['activity_data'] as $key => $item) :?>
                                <?php $time = $item['activity_starttime'].'~'.$item['activity_endtime'];?>
                                <option value='<?=$item['activity_data_id']?>'><?=$item['activity_title']?></option @click="optionHandle('<?=$time?>')"> 
                                <?php endforeach;?>
                            </select>
                            <p>{{time}}</p>

                            <?php else: ?>

                                <div class="emptytips">官方未发起</div>


                            <?php  endif; ?>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="activity_time" class="control-label">选择商品分类</label>
                        <div class="form-input">
                            <select class='selectpicker selectpicker2' id="category_id"  v-model="form.category_id"  >
                            <?php foreach ($data['category'] as $key => $item) :?>
                                <option value='<?=$item['category_id']?>' ><?=$item['category_name']?></option>
                            <?php endforeach;?>
                            </select>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="activity_time" class="control-label"><i class="red">*</i>选择专场时间段</label>
                        <div class="form-input">

                            <select class='selectpicker selectpicker3' v-model="form.activity_period" >
                            <?php foreach ($data['period'] as $key => $value) :?>
                                <option value='<?=$key?>' ><?=$value?></option>
                            <?php endforeach;?>
                            </select>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="activity_time" class="control-label"><i class="red">*</i>秒杀时长</label>
                        <div class="form-input">
                            <input type="number" min="0"  @keydown="handleNumbrtInput"  @blur="handleNumbrtInput" @input="handleNumbrtInput" class="form-control input-mini" v-model="form.activity_rule.actDuration" />小时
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
                    
                    
                  
    
                     <div class="form-group">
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
                    </div>
                    
                  

                    <div class="form-group">
                        <label for="activity_desc" class="control-label"><i class="red">*</i>活动商品</label>
                        <div class="form-input">
                            <a href="javascript:void(0);" class="btn blue" data-target="#productModal" data-toggle="modal" @click="getProduct(1)">选择商品</a>
                            <div style="width: 730px">
                                <table class="table table-bordered table-manage w100">
                                    <tr>
                                        <th>商品信息</th>
                                        <th>原价（元）</th>
                                        <th>秒杀价（元）</th>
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
                                            <input type="text" class="form-control" style="width: 60px" v-model="item.activity_product_price" @change="inputHandle(index,$event)">
                                        </td>
                                        <td>
                                            <a href="javascript:void(0);" class="blue" data-target="#skuModal" data-toggle="modal" @click="setSkuData(item.items)">设置规格秒杀</a>
                                            <a href="javascript:;" class="blue" @click="removeHandle(item.product_id)">删除</a>
                                        </td>
                                    </tr>
                                </table>

                                 <div class="footer" style="display: none">
                                     <input type="checkbox" name="">
                                     <span>已选0项</span>
                                     <span>批量操作</span>
                                     <a href="javascript:;" class="btn btn-sm btn-bordered">设置规格秒杀</a>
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
                                        <a href="javascript:;" class="btn btn-info" @click="clickHandle(item,2)" v-if="checkSelected(item.product_id)" >取消秒杀</a>
                                        <a href="javascript:;" class="btn btn-primary" @click="clickHandle(item,1)" v-else >参加秒杀</a>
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
                                <th>秒杀价（元）</th>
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
                                    <input type="text" class="form-control" style="width: 60px" v-model="item.activity_item_price">
                                </td>
                                <td>

                                   <a href="javascript:;" class="btn btn-info" @click="skuHandle(item,index,2)" v-if="item.selected" >取消参加</a>
                                    <a href="javascript:;" class="btn btn-primary" @click="skuHandle(item,index,1)" v-else >参加秒杀</a>
                                    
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
                //activity_pretime:'',//活动预告时间
                activity_rule:{
                   limitQuantity:'',//限购数量
                   limitType:1, //限购类型
                   actDuration:'',//活动持续时间
                   payDuration:'',//付款持续时间
                   previewType:2,//预告类型
                   previewTime:'',//预告时间/小时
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
            skuData:[]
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
                alert( time );
                this.time = time;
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
                for( var i in item.items ){
                    item.items[i].selected = true;
                }
                if( type == 1 ){
                    this.$set(this.selectData,product_id,item);
                } else {
                    this.$delete(this.selectData,product_id);
                }
            },
            inputHandle( index,event ){
                for( var i in this.selectData ){
                    if(index == i){
                        for( var n in this.selectData[i].items ){
                            this.$set(this.selectData[i].items[n],'activity_item_price',event.target.value);
                        }
                    }
                }
            },
            changeHandle( time,event ){
                this.hold = false;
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
                window.location.href  = SYS.CONFIG.index_url+'?mdu=seller&ctl=Store_ActivityBase&met=show&typ=e&menu_id=20030304&activity_type_id=1122';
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
