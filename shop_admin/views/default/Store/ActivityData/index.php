<?php if (!defined('ROOT_PATH')) {exit('No Permission');}?>
<style type="text/css">
    .link {
        color: #169BD5;
    }
    a.underline {
        text-decoration: underline !important;
    }
</style>

<link rel='stylesheet' href='<?=$this->css('bootstrap-select', true)?>'>
<style>
        .dropdown-menu>.active>a, .dropdown-menu>.active>a:focus, .dropdown-menu>.active>a:hover {
            background-color: #F4F6FF !important;
            color: #000;
        }

</style>


<div class="page-container"><!-- add class "sidebar-collapsed" to close sidebar by default, "chat-visible" to make chat appear always -->
    <div class="main-content">
        <section class="content-header">
            <div class="row">
                <div class="col-sm-8">

                    <ol class="breadcrumb">
                        <li>
                            <a href="javascript:;"><?=__('营销')?></a>
                        </li>
                        <li>
                            <strong>
                                <?php
                                $activity = array(
                                    "1101"=>__("加价购"),
                                    "1103"=>__("限时折扣"),
                                    "1107"=>__("满减"),
                                    "1102"=>__("满即送"),
                                    "1109"=>__("积分兑换"),
                                    "1105"=>__("店铺代金券"),
                                    "1123"=>__("拼团"),
                                    "1124"=>__("砍价"),
                                    '1122'=>__("限时秒杀"),
                                    '1132'=>__("红包"),
                                    '1133'=>__("新人红包"),
                                    '1142'=>__("预售"),
                                    );
                                ?>
                                <?=@$activity[$_REQUEST['activity_type_id']]?>
                            </strong>
                        </li>
                    </ol>
                </div>
                <div class="col-sm-4">
                    <div class="title-action pull-right">
                        <?php if( i('activity_type_id') == '1132'){?>
                            <a href="javascript:;" data-id='1132' data-href="<?=sprintf('%s?mdu=%s&ctl=%s&met=%s&typ=e&%s', Zero_Registry::get('url'), '', 'Config', 'addred', 'activity_type_id=1132')?>" class="btn btn-primary" id="btn-rules"><?=__('新增红包')?></a>

                        <?php } ?>
                    </div>
                </div>
            </div>
        </section>

        <div class="content-wrap">

            <div class="panel panel-default panel-intro">
                <div class="panel-heading">
                    <div class="panel-lead"></div>
                    <ul class="nav nav-tabs">
                        <li id="tab1" class="active"><a href="#tab1-content" data-toggle="tab" aria-expanded="true"><?=__('活动列表')?></a></li>
                        <li id="tab2" class="" ><a href="#tab2-content" data-toggle="tab" aria-expanded="false"><?=__('活动商品')?></a></li>

                        <!-------
                        <li id="tab3" class=""><a href="#tab3-content" data-toggle="tab" aria-expanded="false"><?=__('活动数据')?></a></li>
                        ------------------->
                    </ul>
                </div>
                
                <div class="panel-body">
                    <div class="tab-content">
                        <div class="tab-pane active" id="tab1-content">
                            <form class="form-inline search-form"  >
                                <div class="row mt-10">
                                    <div class="col-sm-12">
                                        <div class="form-group">
                                            <label class="form-label" for="activity_data_id"><?=__('活动编号')?>:</label>
                                            <input type="input" class="form-control input-text" name="activity_data_id" placeholder="" id="activity_data_id" autocomplete="off"  >
                                        </div>

                                      
                                        <div class="form-group">
                                            <label class="form-label" for="activity_title"><?=__('活动标题')?>:</label>
                                            <input type="input" class="form-control input-text" name="activity_title" placeholder="" autocomplete="off"  >
                                        </div>


                                        <div class="btn-group">
                                            <a class="btn btn-default btn-primary btn-defined" data-id="btn-search"><?=__('查询')?></a>
                                          
                                            <a class="btn btn-default" id="btn-add"><?=__('新增')?></a>
                                           

                                        </div>
                                    </div>
                                </div>

                            </form>
                        </div>

                        <div class="tab-pane" id="tab2-content">
                            <form class="form-inline search-form">
                                <div class="row mt-10">
                                    <div class="col-sm-12">

                                
                                        <div class="form-group">
                                            <label class="form-label" for="activity_title"><?=__('活动标题')?>:</label>
                                            <input type="input" class="form-control input-text" name="activity_title" placeholder="" autocomplete="off"  >
                                        </div>
                                        <div class="form-group">
                                            <label class="form-label" for="product_name"><?=__('活动商品')?>:</label>
                                            <input type="input" class="form-control input-text" name="product_name" placeholder="请输入活动商品" autocomplete="off"  >
                                        </div>

                                          <div class="form-group">
                                            <label class="form-label" for="store_name"><?=__('所属店铺')?>:</label>
                                            <input type="input" class="form-control input-text" name="store_name" placeholder="请输入店铺名称" autocomplete="off"  >
                                        </div>

                                        <div class='form-group form-group-xy'>
                                            <label class='form-label' ><?=__('活动时间')?>:</label>
                                            <input type='email' class='form-control input-text' id="activity_product_starttime" name='activity_product_starttime' placeholder='' style="margin-right: 0" autocomplete="off"  >
                                            <span class="wavy-line">~</span>
                                            <input type='email' class='form-control input-text' id="activity_product_endtime" name='activity_product_endtime' placeholder='' autocomplete="off"  >
                                        </div>


                                         <div class='form-group '>
                                            <label class='form-label' for='order_state_id'><?=__('活动状态')?>:</label>
                                            <select class='selectpicker select-text' name="activity_state" id="order_state_id">
                                                <option value='0' selected><?=__('全部状态')?></option>
                                                <option value='1'><?=__('未开启')?></option>
                                                <option value='2'><?=__('已结束')?></option>
                                                <option value='3'><?=__('已经关闭')?></option>
                                                <option value='4'><?=__('待审核')?></option>
                                                <option value='5'><?=__('审核通过')?></option>
                                                <option value='6'><?=__('审核不通过')?></option>
                                                <option value='7'><?=__('上架')?></option>order_state_id
                                                <option value='8'><?=__('下架')?></option>
                                            </select>
                                        </div>


                                      
                                        <div class="btn-group">
                                            <a class="btn btn-default btn-primary btn-defined" data-id="btn-search"><?=__('查询')?></a>
                                           
                                        </div>
                                    </div>
                                </div>

                              </form>
                        </div>

                        <div class="tab-pane" id="tab3-content">
                            
                        </div>

                        <div class="tab-pane active" style="display: block;">
                            <table id="table" class="text-nowrap"></table>
                        </div>
                    </div>

                </div>


            </div>
        </div>

    </div>
</div>
<script src='<?=$this->js('bootstrap-select', true)?>'></script>

<script>
    $(function() {
        var $grid = $("#table");
        var $form = $(".manage-form");
        var $query = Public.urlParam();
        var $handle = $.extend(handle, {
             initDom:function(){
                $("#activity_product_starttime").datetimepicker();
                $("#activity_product_endtime").datetimepicker();
                return this;
            },
            //修改、新增
            operate: function (oper, row_id, e)
            {

                var w = this.$w;
                var h = this.$h;

                var url = this.$url.manage;

                if(oper == 'detail')
                {

                    var title = __('店铺详细资料');

                    var data = {oper: oper, rowId: row_id, rowData: this.getRowData(row_id), callback: this.callback.bind(this)};

                    var url = SYS.CONFIG.index_url + '?&ctl=Store_Base&met=detail&typ=e&store_id='+row_id;

                }
                else if (oper == 'edit')
                {
                    var rowData = this.getRowData(row_id);

                    var title = __('编辑活动');
                    var url;

                    return window.location.href = SYS.CONFIG.index_url + '?ctl=Store_ActivityData&met=manage&activity_type_id='+rowData.activity_type_id+'&activity_data_id=' + row_id;
                }
                else if(oper == 'product')
                {

                    var title = __('商品详情');

                    var data = {};

                    var url = SYS.CONFIG.index_url + '?&ctl=Store_ActivityProduct&met=detail&typ=e&activity_product_id='+row_id;

                }  
                else if(oper == 'verify')
                {
                    var title = __('商品审核');
                    

                    var data = { 
                        callback: function( e, t, i ){
                            $grid.bootstrapTable("updateByUniqueId", {id:e.activity_product_id, row:e});
                            i && i.$api.close()
                        }};

                    var url = SYS.CONFIG.index_url + '?&ctl=Store_ActivityProduct&met=verify&typ=e&activity_product_id='+row_id;
                } else if(oper == 'verifyreson'){
                    
                    var rowData = this.getRowData(row_id) ;
                    var title = __('审核原因');
                    var data = { 
                        callback: function( e, t, i ){
                            i && i.$api.close()
                        },
                        rowData:rowData
                       };
                       var url = SYS.CONFIG.index_url + '?&ctl=Store_ActivityProduct&met=verifyreson&typ=e&activity_product_id='+row_id;



                }else if(oper == 'data'){
                    var title = __('活动数据');
                    var  rowData = this.getRowData(row_id) ;
                    var data = {rowData: rowData};
                    var url = SYS.CONFIG.index_url + '?&ctl=Store_ActivityProduct&met=data&typ=e&activity_type_id='+rowData.activity_type_id+'&activity_product_id=' + row_id ;
                }

                if ($(e.target).data('title'))
                {

                    title = $(e.target).data('title');
                }

                if ($(e.target).data('w'))
                {

                    w = $(e.target).data('w');
                }

                if ($(e.target).data('h'))
                {
                    h = $(e.target).data('h');
                }
                

                $.dialog({
                    title: title,
                    content: 'url:' + url,
                    data: data,
                    width: w,
                    height: h,
                    max: false,
                    min: false,
                    cache: false,
                    lock: true
                });
            },
            
            operFormatter: function(val, row, index) {
                var html_con = '<div class="operating" data-id="' + row.id + '">';
                if( row.activity_state == 0 ){
                    html_con += '<a href="javascript:;" class="btn-editone" data-toggle="tooltip" title="' + __('编辑') + '">' + __('编辑') + '</a>';
                }

                if( row.activity_state == 0 || row.activity_state == 2 || row.activity_state == 3 ){
                    html_con += '<a href="javascript:;" class="btn-delone" data-toggle="tooltip" title="' + __('删除') + '" data-original-title="' + __('删除') + '">' + __('删除') + '</a>'
                }
                html_con += '</div>';
                return html_con;
            },
            operFormatter2:function(val, row, index){
                var html_con = '<div class="operating" data-id="' + row.activity_product_id + '">';

                if( row.activity_product_verify == 0 || row.activity_product_state == 1 ){
                    
                    if( row.activity_product_verify == 0 ){
                        html_con += '<a href="javascript:;" class="link btn-verify" data-toggle="tooltip" title="' + __('审核') + '" data-original-title="' + __('审核') + '" data-w="350" data-h="200">' + __('审核') + '</a>';
                    }

                    if( row.activity_product_verify == 1 ){
                        html_con += '<a href="javascript:;" class="link btn-close" data-toggle="tooltip" title="' + __('关闭') + '" data-original-title="' + __('关闭') + '">' + __('关闭') + '</a>';
                    }

                } 

                html_con += '</div>';
                return html_con;
            },
            
            initEvent: function() {
                var t = this;

                $('#btn-add').on('click', function(e) {
                    e.preventDefault();

                    // var title = __('新增活动');
                    // var url = SYS.CONFIG.index_url + '?ctl=Store_ActivityData&met=groupManage&activity_type_id='+$query.activity_type_id;
                    // return parent.tab.addTabItem({
                    //     tabid: 'Store_ActivityData-manage',
                    //     text : title,
                    //     url  : url
                    // });

                    window.location.href = SYS.CONFIG.index_url + '?ctl=Store_ActivityData&met=manage&activity_type_id=' + Public.urlParam()['activity_type_id'];
                });

                //活动列表
                $('#tab1').click(function(e){
                    e.preventDefault();

                    t.$priKey = 'activity_data_id';
                    t.$searchForm = $('#tab1').find('.search-form');
                    t.loadGrid( $col_model ,{
                        pageNumber: 1,
                        url:SYS.CONFIG.index_url + '?ctl=Store_ActivityData&met=lists&typ=json&activity_type_id=' + Public.urlParam()['activity_type_id'],
                        
                    })
                });

                 


                //活动商品
                $('#tab2').click(function(e){
                    e.preventDefault();
                     
                    t.$priKey = 'activity_product_id';
                    t.$searchForm = $('#tab2').find('.search-form');



                    handle.loadGrid( $col_model2,{
                        pageNumber: 1,
                        url:SYS.CONFIG.index_url + '?ctl=Store_ActivityProduct&met=lists&typ=json&activity_type_id=' + Public.urlParam()['activity_type_id'],
                        onPostBody:function(){
                             $('.popovers').popover()
                        }
                    })
                });


                //活动数据
                $('#tab3').click(function(e){
                    e.preventDefault();

                    t.$priKey = 'activity_data_id';
                    t.$searchForm = $('#tab3').find('.search-form');
                    t.loadGrid( $col_model ,{
                        pageNumber: 1,
                        url:SYS.CONFIG.index_url + '?ctl=Store_ActivityData&met=lists&typ=json&activity_type_id=' + Public.urlParam()['activity_type_id'],
                    })
                });

                //搜索
                $('a[data-id="btn-search"]').click(function( e ){
                    e.preventDefault();
                    var form = $(this).parents('form');
                    var queryConditions = form.serializeJSON();
                    var param = {query:queryConditions};
                    t.refreshGrid(param);
                });

                $('a[data-id="btn-refresh"]').on('click', function(e) {
                    e.preventDefault();
                    t.refreshGrid({});
                });

                $('a[data-id="btn-reset"]').on('click', function(e) {
                    e.preventDefault();
                    var form = $(this).parents('form')[0];
                    form.reset();
                });

               
                return this;
            },
            initGridEvent:function(){
                var $grid = this.$grid;

                var $handle = this;

                $grid.on('click', '.operating .btn-editone', function(e) {
                    e.preventDefault();

                    var id = $(this).parent().data('id');

                    $handle.operate('edit', id, e);
                });

                $grid.on('click', '.operating .btn-detail', function(e) {
                    e.preventDefault();

                    var id = $(this).parent().data('id');

                    $handle.operate('detail', id, e);
                });

                $grid.on('click', '.operating .btn-close', function(e) {
                    e.preventDefault();

                    var id = $(this).parent().data('id');

                    $.dialog.confirm(__('确定要关闭活动商品吗？'), function ()
                    {
                        Public.ajaxPost(SYS.CONFIG.index_url + "?ctl=Store_ActivityProduct&typ=json&met=editState",{activity_product_id:id,activity_product_state:3}, function (resp)
                        {
                            if (200 == resp.status)
                            {
                                $grid.bootstrapTable("updateByUniqueId", {id:resp.data.activity_product_id, row:resp.data});
                            }
                            else
                            {
                                parent.parent.Public.tips({type: 1, content: __("操作失败！") + resp.msg})
                            }
                        })
                    });
                });

                $grid.on('click', '.operating .btn-shelf', function(e) {
                    e.preventDefault();

                    var id = $(this).parent().data('id');
                    var activity_product_shelf = $(this).data('activity_product_shelf');
                    var title = activity_product_shelf == 2 ? '确定要下架商品吗？' : '确定要上架商品吗？'
                    $.dialog.confirm(__(title), function ()
                    {
                        Public.ajaxPost(SYS.CONFIG.index_url + "?ctl=Store_ActivityProduct&typ=json&met=editShelf",{activity_product_id:id,activity_product_shelf:activity_product_shelf}, function (resp)
                        {
                            if (200 == resp.status)
                            {
                                $grid.bootstrapTable("updateByUniqueId", {id:resp.data.activity_product_id, row:resp.data});
                            }
                            else
                            {
                                parent.parent.Public.tips({type: 1, content: __("操作失败！") + resp.msg})
                            }
                        })
                    });
                });


                $grid.on('click', '.show-product', function(e) {
                    e.preventDefault();

                    var id = $(this).data('id');

                    $handle.operate('product', id, e);
                });

                $grid.on('click', '.operating .btn-verify', function(e) {
                    e.preventDefault();

                    var id = $(this).parent().data('id');

                    $handle.operate('verify', id, e);
                });

                $grid.on('click', '.btn-data', function(e) {
                    e.preventDefault();

                    var id = $(this).data('id');

                    $handle.operate('data', id, e);
                });


                 // 查看审核不通过的原因
                 $grid.on('click', '.verifyreson', function(e) {
                    e.preventDefault();
                    var id = $(this).parent().data('id');
                    $handle.operate('verifyreson', id, e);
                });

                 // 
                 // 删除
                 $grid.on('click', '.operating .btn-delone', function(e) {
                    e.preventDefault();
             
                    var id = $(this).parent().data('id');
                    var title =   '确定要删除活动吗？'
                    $.dialog.confirm(__(title), function ()
                    {
                        Public.ajaxPost(SYS.CONFIG.index_url + "?ctl=Store_ActivityData&typ=json&met=remove",
                            {activity_data_id:id}, function (resp)
                        {
                            if (200 == resp.status)
                            {
                                $grid.bootstrapTable('removeByUniqueId', id);
                                parent.parent.Public.tips({content: __("操作成功！") + resp.msg});
                            }
                            else
                            {
                                parent.parent.Public.tips({type: 1, content: __("操作失败！") + resp.msg})
                            }
                        })
                    });
                });



             
                return this;
            },
        });

        var $col_model = [
            {
                field: 'activity_data_id',
                title: __('活动ID'),
                align: 'left',
                visible:true
            },{
                field: 'activity_title',
                title: __('活动标题'),
                align: 'center',
                visible:true
            },{
                field: 'activity_state',
                title: __('活动状态'),
                align: 'center',
                visible:true,
                formatter:function( val,row,index ){
                   var r = {
                        '0' : '未开启',
                        '1' : '进行中',
                        '2' : '已结束',
                        '3' : '已关闭'
                   }

                   return r[val];
                }
            },  {
                field: 'activity_time',
                title: __('活动时间'),
                align: 'center',
                visible:true,
                formatter:function( val,row,index ){
                   return row.activity_starttime + '~' + row.activity_endtime
                }
            },
            {
                field: 'activity_addtime',
                title: __('创建时间'),
                align: 'center',
                visible:true
            },
            {
                field: 'operate',
                title: __('操作'),
                align: 'center',
                formatter:$handle.operFormatter,//按钮
                width: 250,
                visible:true
            }
        ];

        $col_model2 = [{
            field: 'activity_product_id',
            title: __('活动商品编号'),
            align: 'left',
            visible:true
        },{
            field: 'activity_title',
            title: __('所属活动'),
            align: 'center',
            visible:true
        },
        {
            field: 'product_name',
            title: __('活动商品'),
            align: 'center',
            visible:true,
            formatter:function( val,row,index ){
                return '<a href="javascript:;" class="link underline show-product" data-id="' + row.activity_product_id + '" data-w="800">' + val + '</a>';
            }
        },
        {
            field: 'store_name',
            title: __('所属店铺'),
            align: 'center',
            visible:true
        },
        {
            field: 'activity_product_time',
            title: __('活动时间'),
            align: 'center',
            visible:true,
            formatter:function( val,row,index ){
               return row.activity_product_starttime + '~' + row.activity_product_endtime
            }
        },
        {
            field: 'activity_product_state',
            title: __('活动状态'),
            align: 'center',
            visible:true,
            formatter:function(val, row, index) {
                var name = 'activity_state';
                var r = {
                    "0": '未开启',
                    "1": '正常',
                    "2": '已结束',
                    "3": '管理员关闭',
                    "4": '商家关闭'
                };
                return r[val];
            }
        },
        {
            field: 'activity_product_verify',
            title: __('审核状态'),
            align: 'center',
            visible:true,
            formatter:function(val, row, index) {
                var r = {
                    "0": '等待审核',
                    "1": '审核通过 ',
                    "2": '<a class="link popovers   verifyreson" data-container="body" data-toggle="popover" data-placement="bottom" data-content="'+row.activity_product_verify_message+'"   data-w="350" data-h="200" >审核失败</a>'
                };
                return '<div  data-id="' + row.id + '" style="position: relative;">' + r[val] + '</div>';

            }
        },
        {
            field: 'product_id',
            title: __('商品数据'),
            align: 'center',
            visible:false,
            formatter:function( val,row,index ){
               return '<a href="javascript:;" class="link btn-data" data-id="'+row.id+'" data-w="600" data-h="300">查看</a>';
            }
        },
        {
            field: 'operate',
            title: __('操作'),
            align: 'center',
            formatter:$handle.operFormatter2,//按钮
            width: 150,
            visible:true
        }];

        var $col_model3 = [{
            field: 'activity_visited_number',
            title: __('活动访问次数'),
            align: 'center',
            sortable:false,
            order:'asc',
            visible:true,
        },{
            field: 'activity_visited_users',
            title: __('活动访问人数'),
            align: 'center',
            sortable:false,
            order:'asc',
            visible:true,
        }, {
            field: 'activity_registerd_users',
            title: __('活动注册人数'),
            align: 'center',
            sortable:false,
            order:'asc',
            visible:true
        },{
            field: 'activity_registerd_users_rate',
            title: __('活动注册转化率'),
            align: 'center',
            sortable:false,
            order:'asc',
            visible:true
        },{
            field: 'activity_payed_users',
            title: __('活动付款人数'),
            align: 'center',
            sortable:false,
            order:'asc',
            visible:true
        },{
            field: "activity_payed_users_rate",
            title: __("活动付款转化率"),
            align: "center",
            sortable:false,
            order:'asc',
            visible:true
        }];

        $handle.init($grid, $form, 'activity_data_id', 'Store_ActivityData', '');
        $handle.$url.lists += '&activity_type_id=' + Public.urlParam()['activity_type_id'];
        var t = Public.urlParam()
        var $opt = {
        };

        if ($grid.length > 0) {
            $handle.initEvent().initDom().initGrid($col_model, $opt).initGridEvent();

        }

        //manage
        if (frameElement && frameElement.api) {
            //var curRow, curCol, curArrears;
            var api = frameElement.api;

            $handle.initPopBtns(api, {
                fields: {},
            });

            $handle.initField(api.data.rowData || {}).initState();
        }
    });

    

</script>

