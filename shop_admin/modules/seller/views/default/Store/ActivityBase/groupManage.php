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


<div class="page-container" id="app" v-cloak>
    <div class="main-content">
        <section class="content-header">
            <div class="row">
                <div class="col-sm-8">
                    <ol class="breadcrumb">
                        <li>
                            <strong>
                                <?php if( i('activity_id') ) :?> 
                                    编辑拼团活动
                                <?php else:?>
                                    新增拼团活动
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
                    <input type="hidden" name="activity_type_id" value="<?=i('activity_type_id')?>">
                    <input type="hidden" id="activity_id" name="activity_id" value="<?=i('activity_id')?>">

                    <div class="form-group">
                        <label  class="control-label"><i class="red">*</i>选择活动</label>
                        <div class="form-input">
                            <?php if($data['activity_data']):  ?>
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
                        <label for="activity_time" class="control-label"><i class="red">*</i>选择商品分类</label>
                        <div class="form-input">
                            <select class='selectpicker selectpicker2' id="category_id" >
                            <?php foreach ($data['category'] as $key => $item) :?>
                                <option value='<?=$item['category_id']?>' ><?=$item['category_name']?></option>
                            <?php endforeach;?>
                            </select>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="activity_desc" class="control-label"><i class="red">*</i>拼团类型</label>
                        <div class="form-input flex">
                            <label class="radio-inline">
                                <input type="radio" name="group_type" value="1" v-model="form.activity_rule.group_type"> 普通团
                            </label>
                            <span style="display: inline-block;width: 20px"></span>
                            <label class="radio-inline">
                                <input type="radio" name="group_type" value="2" v-model="form.activity_rule.group_type"> 老带新
                            </label>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="activity_desc" class="control-label"><i class="red">*</i>成团人数</label>
                        <div class="form-input flex">
                            <input type="input" class="form-control" id="group_quantity" name="group_quantity" placeholder="成团人数" v-model="form.activity_rule.group_quantity"   @blur="handleInput2($event)"  key="group_quantity" >
                            <span class="tip">填写2-100的自然数</span>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="activity_desc" class="control-label"><i class="red">*</i>成团时间</label>
                        <div class="form-input flex">
                            <input type="input" class="form-control" id="group_time" name="group_time" placeholder="成团时间" v-model="form.activity_rule.group_time">
                            <span class="tip">小时</span>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="activity_desc" class="control-label"><i class="red">*</i>虚拟成团数</label>
                        <div class="form-input ">
                            <input type="input" class="form-control" id="group_success" name="group_success" placeholder="虚拟成团数" v-model="form.activity_rule.group_success">
                          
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
                                        <th>拼团价（元）</th>
                                        <th width="200">操作</th>
                                    </tr>
                                    <tr :key="index" v-for="(item,index) in selectData">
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
                                            <a href="javascript:;" class="blue" data-target="#skuModal" data-toggle="modal" @click="setSkuData(item.items)">设置规格</a>
                                            <a href="javascript:;" class="blue" @click="removeHandle(item.product_id)">删除</a>
                                        </td>
                                    </tr>
                                </table>

                                 <div class="footer" style="display: none">
                                     <input type="checkbox" name="">
                                     <span>已选0项</span>
                                     <span>批量操作</span>
                                     <a href="javascript:;" class="btn btn-sm btn-bordered">设置拼团价</a>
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
                            <input type="input" v-model="searchData.product_id" id="product_id" class="form-control input-text"  placeholder="" autocomplete="off"  >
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
                                        <a href="javascript:;" class="btn btn-info" @click="clickHandle(item,2)" v-if="checkSelected(item.product_id)" >取消拼团</a>
                                        <a href="javascript:;" class="btn btn-primary" @click="clickHandle(item,1)" v-else >参加拼团</a>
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
                                <th>拼团价（元）</th>
                                <th>操作</th>
                            </tr>
                            <tr :key="item.item_id" v-for="(item,index) in skuData">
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
                                 
                                   <a href="javascript:;" class="btn btn-info" @click="skuHandle(item,index,2)" v-if="selectData[item.product_id].items[index].selected" >取消参加</a>
                                    <a href="javascript:;" class="btn btn-primary" @click="skuHandle(item,index,1)" v-else >参加拼团</a>
                                    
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
            hold:false,
            form:{
                activity_type_id:1123,
                activity_data_id:0,
                activity_rule:{
                    group_type:'1',
                    group_quantity:'',
                    group_time:'',
                    group_success:''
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
            time:''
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
                            _this.form = {
                                activity_type_id:result.data.activity_type_id,
                                activity_data_id:result.data.activity_data_id,
                                activity_rule:result.data.activity_rule
                            }

                            $('.selectpicker1').selectpicker('val', result.data.activity_data_id);
                           
                            _this.selectData = result.data.product;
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
                params.activity_type_id = $("input[name='activity_type_id']").val();

              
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
                
                // 选择的分类信息
                if( !this.form.activity_data_id ){
                    return alert('请选择活动');
                }

                if( this.productNumber() == 0 ){
                    return alert('请选择活动商品');
                }

                var category_id = 0 ;
               
                for( var i in this.selectData ){

                    category_id = this.selectData[i].category_id;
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
                data.category_id    = category_id;
                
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
                this.$delete(this.selectData,product_id);
            },
            selectHandle(){

            },
            setSkuData( items ){
                this.skuData = items;
            },
            skuHandle(item,index,type){
                var product_id = item.product_id;

                if( type == 1 ){
                    this.$set(this.selectData[product_id].items[index],'selected',true);

                } else {
                   
                    if( this.selectedNumber(this.selectData[product_id].items) <= 1 ){
                        return alert('至少选择一个规格商品参加活动');
                    }
                    delete(this.selectData[product_id].items[index],'selected');
                    this.$set(this.selectData[product_id].items[index],'selected',false);  
                }
            },
            clickHandle(item,type){
                var product_id = item.product_id;
                for( var i in item.items ){
                    this.$set(item.items[i],'selected',true); 
                }
                if( type === 1 ){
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
            handleInput2(event){
               var val =  event.target.value ;
               if(val >=2){

               }else{
                 this.form.activity_rule.group_quantity = "";
               }

            },
            changeHandle( time,event ){
                this.hold = true;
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
                window.location.href  = SYS.CONFIG.index_url+'?mdu=seller&ctl=Store_ActivityBase&met=show&typ=e&menu_id=20030103&activity_type_id=1123';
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
        },

    });
</script>
