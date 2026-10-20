<?php if (!defined('ROOT_PATH')) exit('No Permission');?>
<link rel="stylesheet" href="<?=$this->css('plugins/zTree/css/zTreeStyle/zTreeStyle', true)?>">
<script src="<?=$this->js('plugins/zTree/js/jquery.ztree.all-3.5', true)?>"></script>
<link rel="stylesheet" href="<?=$this->css('bootstrap-select', true)?>">
<link rel="stylesheet" href="<?=$this->css('plugins/citypicker/css/city-picker', true)?>">

<style>
    #bigimg{
        width: 100%;
        height: 100%;
        position: fixed;
        background: rgba(0,0,0,.3);
        top: 0;
        display: none;
        z-index: 999;
    }

    #bigimg img{
        width: 30%;
        margin:auto;
        position: fixed;
        left:0;
        right:0;
        top: 80px;
        cursor: pointer;
    }
</style>

<div class="page-container">
    <div class="main-content">
        <section class="content-header">
            <div class="row">
                <div class="col-sm-8">
                    <ol class="breadcrumb">
                        <li>
                            <a href="javascript:;">交易</a>
                        </li>
                        <li>
                            <strong>开票记录管理</strong>
                        </li>
                    </ol>
                </div>
                <div class="col-sm-4">
                    <div class="title-action pull-right">

                    </div>
                </div>
            </div>

        </section>

        <div class="content-wrap">
            <div class="panel panel-default panel-intro">
                <div class="panel-body pt-5">
                    
                    
                    <div class="tab-content">
                        <div class='tab-pane active'>
                            <form class='form-inline title-form'>
                                <div class='row '>
                                    <div class='col-sm-12'>
                                        <div class="form-group">
                                            <label class='form-label' for='order_id'>订单号:</label>
                                            <input type='input' class='form-control input-text' name='order_id' id='order_id' placeholder=''>
                                        </div>

                                        <div class="form-group">
                                            <label class='form-label' for='store_name'>店铺名:</label>
                                            <input type='input' class='form-control input-text' name='store_name' id='store_name' placeholder=''>
                                        </div>

                                        <div class='form-group'>
                                            <label class='form-label' for='invoice_state_id'><?=__('开票状态')?>:</label>
                                            <select class='selectpicker select-text' name="invoice_state_id" id="invoice_state_id">
                                                <option value='-1' selected><?=__('全部状态')?></option>
                                                <option value='1'><?=__('待开票')?></option>
                                                <option value='2'><?=__('已开票')?></option>
                                            </select>
                                        </div>

                                        <div class='form-group'>
                                            <label class='form-label' for='invoice_is_cancel'><?=__('是否作废')?>:</label>
                                            <select class='selectpicker select-text' name="invoice_is_cancel" id="invoice_is_cancel">
                                                <option value='-1' selected><?=__('全部状态')?></option>
                                                <option value='0'><?=__('未作废')?></option>
                                                <option value='1'><?=__('已作废')?></option>
                                            </select>
                                        </div>


                                        <div class='btn-group form-group-xy'>
                                            <a class='btn btn-default btn-primary btn-defined' id='btn-search'><?=__('查询')?></a>
                                            <a class='btn btn-default btn-defined' id='btn-reset' ><?=__('重置')?></a>
                                            <a id="btn-kaipiao" href="javascript:;" class="btn btn-primary btn-defined" data-w="700" data-h="500">开票</a>
                                        </div>

                                    </div>
                                </div>

                            </form>
                        </div>

                        
                        <div class="tab-pane active" style="display: block !important;">
                            <table id="table" class="text-nowrap"></table>
                        </div>
                    </div>

                </div>
            </div>
        </div>

    </div>
</div>

<div id="bigimg" onclick="closeimg();"></div>

<script type="text/javascript">
    function closeimg() {
        $("#bigimg").css("display","none");
    }
</script>
<script src="<?=$this->js('bootstrap-select', true)?>"></script>
<script src="<?=$this->js('bootstrap-select-zh_CN', true)?>"></script>

<script>
    $(function() {
        var $grid = $("#table");
        var $form = $("#manage-form");
        var $handle = $.extend(handle, {

            operFormatter: function(val, row, index) {
                var html_con = '<div class="operating" data-id="' + row.id + '">'

                if(row.invoice_state_id == 1)
                {
                    html_con += '<a href="javascript:;" class="btn-editone" data-w="500" data-h="300" data-toggle="tooltip" title="开票" data-original-title="开票">开票</a>'
                }
                else if(row.invoice_state_id == 2)
                {
                    html_con += '<a href="javascript:;" class="btn-details" data-w="500" data-h="300" data-toggle="tooltip" title="发票详情" data-original-title="发票详情">发票详情</a>'
                }

                html_con +=   '</div>' ;

                return html_con;
            },
            initDom: function() {

                return this;
            },
            initField: function(rowData) {
                if (rowData.id) {
                    $('#id').val(rowData.id);
                    $('#order_id').val(rowData.order_id);
                    this.initState();
                } else {
                    this.resetForm();
                }

                return this;
            },
            resetForm: function(t) {
                $('#id').val('');
                $('#order_id').val('');
                this.initState();

                return this;
            },
            initEvent: function() {
                var t = this;
                //搜索
                $('#btn-search').click(function(e){
                    e.preventDefault();
                    var form = $(this).parents('form');
                    var queryConditions = form.serializeJSON();
                    var param = {query:queryConditions};
                    t.refreshGrid(param);
                });

                $('#btn-reset').click(function( e ){
                    e.preventDefault();
                    var form = $(this).parents('form')[0];
                    form.reset();
                });

                //刷新
                $('#btn-refresh').click(function( e ){
                    e.preventDefault();
                    t.refreshGrid({});
                });

                return this;
            },
          
            initGridEvent:function(){
                var e = this.$grid,
                    t = this;

                //查看图片
                $grid.on('click', 'img', function (e)
                {
                    var imgsrc = $(this).attr('src');
                    $("#bigimg").html("<img src="+imgsrc+" />");
                    $("#bigimg").css("display","block");
                });



                $grid.on('click', '.operating .btn-editone', function(e) {
                    e.preventDefault();
                    var that = $handle;
                    var row_id = $(this).parent().data('id');
                    var data = {
                        oper: "edit",
                        rowId: row_id, rowData: that.getRowData(row_id),
                        callback: that.callback.bind(that)
                    };

                    $.dialog({
                        title: "开票管理",
                        content: 'url:' + SYS.CONFIG.index_url + '?ctl=Order_Base&met=invoiceManage&typ=e&id='+row_id,
                        data: data,
                        width: 1000,
                        height: 700,
                        max: true,
                        min: false,
                        cache: false,
                        lock: true
                    });

                });

                $grid.on('click', '.operating .btn-details', function(e) {
                    e.preventDefault();
                    var that = $handle;
                    var row_id = $(this).parent().data('id');
                    var data = {
                        oper: "edit",
                        rowId: row_id, rowData: that.getRowData(row_id),
                        callback: that.callback.bind(that)
                    };

                    $.dialog({
                        title: "发票详情",
                        content: 'url:' + SYS.CONFIG.index_url + '?ctl=Order_Base&met=invoiceDetail&typ=e&id='+row_id,
                        data: data,
                        width: 1000,
                        height: 700,
                        max: true,
                        min: false,
                        cache: false,
                        lock: true
                    });

                });


                $grid.on('click', '.operating .btn-delone', function(e) {
                    e.preventDefault();
                    var i = $(this).parent().data('id');
                    $.dialog.confirm(__('请确认是否删除？'), function ()
                    {
                        Public.ajaxPost(SYS.CONFIG.admin_url + '?ctl=Order_Base&met=removeServiceProduct&typ=json', {id: i}, function (data)
                        {
                            if (data && data.status == 200)
                            {
                                parent.Public.tips({content: __('删除成功！')});
                                $grid.bootstrapTable("removeByUniqueId", i);
                            }
                            else
                            {
                                parent.Public.tips({type: 1, content: __('删除失败！') + data.msg});
                            }
                        });
                    });
                });

                //选择开票
                $('#btn-kaipiao').click(function(e) {
                    e.preventDefault();
                    var that = $handle;

                    var ids = t.getIdSelections();
                    console.log(ids);
                    if (!ids || ids.length == 0)
                    {
                        parent.Public.tips({type: 1, content: __(' 选择需要开票的记录！')});
                        return;
                    }

                    var data = {
                        oper: "edit",
                        callback: that.callback.bind(that)
                    };

                    $.dialog({
                        title: "开票管理",
                        content: 'url:' + SYS.CONFIG.index_url + '?ctl=Order_Base&met=invoiceManage&typ=e&id='+ids,
                        data: data,
                        width: 1000,
                        height: 700,
                        max: true,
                        min: false,
                        cache: false,
                        lock: true
                    });


                });

                return this;

            }
        });

        var $col_model = [
            {
                checkbox: true,
                width:60,
            },
            {
                field: "id",
                title: "编号",
                align: 'center',
                sortable:false,
                order:'asc',
                visible:true
            },
            {
                field: "order_id",
                title: "订单号",
                align: 'center',
                sortable:false,
                order:'asc',
                visible:true
            },{
                field: 'invoice_state_id',
                title: '开票状态',
                align: 'center',
                visible:true,
                formatter:function( val,row,index ){
                    var r = {
                        '0' : __('未开票'),
                        '1' : __('待开票'),
                        '2' : __('已开票')
                    };
                    return r[val];
                }
            },{
                field: 'invoice_is_cancel',
                title: '是否作废',
                align: 'center',
                visible:true,
                formatter:function( val,row,index ){
                    var r = {
                        '0' : __('未作废'),
                        '1' : __('已作废')
                    };
                    return r[val];
                }
            }, {
                field: "store_name",
                title: "店铺名称",
                align: 'center',
                sortable:false,
                order:'asc',
                visible:true
            },{
                field: 'invoice_kind_id',
                title: '发票类型',
                align: 'center',
                visible:true,
                formatter:function( val,row,index ){
                    var r = {
                        '1' : __('普票'),
                        '2' : __('专票')
                    };
                    return r[val];
                }
            }, {
                field: "order_invoice_title",
                title: "发票抬头",
                align: 'center',
                sortable:false,
                order:'asc',
                visible:true
            },{
                field: "invoice_company_code",
                title: "纳税人识别号",
                align: 'center',
                sortable:false,
                order:'asc',
                visible:true
            },{
                field: "invoice_amount",
                title: "开票金额",
                align: 'center',
                sortable:false,
                order:'asc',
                visible:true
            },{
                field: "invoice_company_phone",
                title: "电话",
                align: 'center',
                sortable:false,
                order:'asc',
                visible:true
            },{
                field: "invoice_company_bank",
                title: "开户银行",
                align: 'center',
                sortable:false,
                order:'asc',
                visible:true
            },{
                field: "invoice_company_bank_account",
                title: "开户银行账号",
                align: 'center',
                sortable:false,
                order:'asc',
                visible:true
            },{
                field: "invoice_company_address",
                title: "地址",
                align: 'center',
                sortable:false,
                order:'asc',
                visible:true
            },{
                field: "invoice_delivery_contacter",
                title: "联系人",
                align: 'center',
                sortable:false,
                order:'asc',
                visible:true
            },{
                field: "invoice_delivery_address",
                title: "发票收件地址",
                align: 'center',
                sortable:false,
                order:'asc',
                visible:true
            },{
                field: "invoice_delivery_mobile",
                title: "发票收件人电话",
                align: 'center',
                sortable:false,
                order:'asc',
                visible:true
            },{
                field: "drawer",
                title: "开票人",
                align: 'center',
                sortable:false,
                order:'asc',
                visible:true
            },{
                field: "create_time",
                title: "申请开票时间",
                align: 'center',
                sortable:false,
                order:'asc',
                visible:true
            },{
                field: "invoice_time",
                title: "开票完成时间",
                align: 'center',
                sortable:false,
                order:'asc',
                visible:true
            },
            {
                field: 'operate',
                title: '操作',
                align: 'center',
                formatter:$handle.operFormatter,//按钮
                width: 400,
                sortable:false,
                order:'asc',
                visible:true
            }

        ];

        $handle.init($grid, $form, 'order_invoice_id', 'Order_Base', '');

        var $opt = {
            url: SYS.CONFIG.index_url + '?ctl=Order_Base&met=getOrderInvoicetList&typ=json',
            uniqueId:'order_invoice_id',
            idField:'order_invoice_id',
            sortName:"order_invoice_id",//指定默认排序的列
            sortOrder:"desc",//指定默认排序方式
            jsonReader: {
                root: "data.items",
                records: "data.records",
                total: "data.total",
                repeatitems: false,
                id: "order_invoice_id"
            }
        };

        if ($grid.length > 0) {
            $handle.initDom().initEvent().initGrid($col_model, $opt).initGridEvent();
        }


        if (frameElement && frameElement.api) {

            var api = frameElement.api;

            $handle.initPopBtns(api, {
                fields: {},
            });

            $handle.initField(api.data.rowData || {}).initState();
        }


    });
</script>

