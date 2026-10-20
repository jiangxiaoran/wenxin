<?php if (!defined('ROOT_PATH')) exit('No Permission');?>
<link rel="stylesheet" href="<?=$this->css('plugins/zTree/css/zTreeStyle/zTreeStyle', true)?>">
<script src="<?=$this->js('plugins/zTree/js/jquery.ztree.all-3.5', true)?>"></script>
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
                            <a href="javascript:;">设置</a>
                        </li>
                        <li>
                            <strong>渠道管理</strong>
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
                                            <label class='form-label' for='channel_name'>渠道名称:</label>
                                            <input type='input' class='form-control input-text' name='channel_name' id='channel_name' placeholder=''>
                                        </div>
                                        
                                        <div class='btn-group form-group-xy'>
                                            <a class='btn btn-default btn-primary btn-defined' id='btn-search'><?=__('查询')?></a>
                                            <a class='btn btn-default btn-defined' id='btn-reset' ><?=__('重置')?></a>
                                            <a id="btn-add" href="javascript:;" class="btn btn-primary btn-defined" data-w="700" data-h="500">新增渠道</a>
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


<script>
    $(function() {
        var $grid = $("#table");
        var $form = $("#manage-form");
        var $handle = $.extend(handle, {

            operFormatter: function(val, row, index) {
                var html_con = '<div class="operating" data-id="' + row.id + '">'
                html_con += '<a href="javascript:;" class="btn-set" data-w="500" data-h="300" data-toggle="tooltip" title="管理员设置" data-original-title="管理员设置">管理员设置</a>'
                html_con += '<a href="javascript:;" class="btn-editone" data-w="500" data-h="300" data-toggle="tooltip" title="编辑" data-original-title="编辑">编辑</a>'
                html_con += '<a href="javascript:;" class="btn-delone" data-toggle="tooltip" title="删除" data-original-title="删除">删除</a>';

                html_con +=   '</div>' ;

                return html_con;
            },
            initDom: function() {

                return this;
            },
            initField: function(rowData) {
                if (rowData.id) {
                    $('#id').val(rowData.id);
                    $('#channel_name').val(rowData.channel_name);
                    //$("input[name='brand_show_type'][value='" + rowData.brand_show_type + "']").click();
                    this.initState();
                } else {
                    this.resetForm();
                }

                return this;
            },
            resetForm: function(t) {
                $('#id').val('');
                $('#voucher_type_text').val('');
                $("input[name='brand_show_type'][value='1']").click();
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


                $('#btn-add').click(function(e){
                    e.preventDefault();
                    var that = $handle;
                    var data = {
                        oper: "add",
                        callback: that.callback.bind(that)
                    };

                    $.dialog({
                        title: "新增渠道",
                        content: 'url:' + SYS.CONFIG.index_url + '?ctl=Base_Outer&met=externalChannelsManage&typ=e',
                        data: data,
                        width: 700,
                        height: 500,
                        max: true,
                        min: false,
                        cache: false,
                        lock: true
                    });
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
                        title: "编辑渠道信息",
                        content: 'url:' + SYS.CONFIG.index_url + '?ctl=Base_Outer&met=externalChannelsManage&typ=e&id='+row_id,
                        data: data,
                        width: 700,
                        height: 500,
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
                        Public.ajaxPost(SYS.CONFIG.admin_url + '?ctl=Base_Outer&met=removeExternalChannel&typ=json', {id: i}, function (data)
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


                $grid.on('click', '.operating .btn-set', function(e) {
                    e.preventDefault();
                    var that = $handle;
                    var row_id = $(this).parent().data('id');
                    var data = {
                        oper: "edit",
                        rowId: row_id, rowData: that.getRowData(row_id),
                        callback: that.callback.bind(that)
                    };

                    $.dialog({
                        title: "渠道管理员设置",
                        content: 'url:' + SYS.CONFIG.index_url + '?ctl=Base_Outer&met=addChannelManager&typ=e&id='+row_id,
                        data: data,
                        width: 700,
                        height: 300,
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
                field: "id",
                title: "渠道编号",
                align: 'center',
                sortable:false,
                order:'asc',
                visible:true
            },
            {
                field: "channel_code",
                title: "渠道编码",
                align: 'center',
                sortable:false,
                order:'asc',
                visible:true
            },
            {
                field: "channel_name",
                title: "渠道名称",
                align: 'center',
                sortable:false,
                order:'asc',
                visible:true
            },
            {
                field: "admin_channel_name",
                title: "管理员",
                align: 'center',
                sortable:false,
                order:'asc',
                visible:true
            },
            {
                field: 'channel_logo_image',
                title:"渠道专属logo",
                align: 'left',
                width:100,
                visible:true,
                formatter:function(val,row,index ){

                    if(val != ''){
                        return '<img src = "'+ val+'" style="width:80px;height:40px">';
                    }else{
                        return '';
                    }

                }
            },
            {
                field: "user_level_name",
                title: "自动升级会员等级",
                align: 'center',
                sortable:false,
                order:'asc',
                visible:true
            },
            {
                field: "update_time",
                title: "编辑时间",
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

        $handle.init($grid, $form, 'channel_id', 'Base_Outer', '');

        var $opt = {
            url: SYS.CONFIG.index_url + '?ctl=Base_Outer&met=getExternalChannelList&typ=json',
            uniqueId:'channel_id',
            idField:'channel_id',
            sortName:"channel_id",//指定默认排序的列
            sortOrder:"desc",//指定默认排序方式
            jsonReader: {
                root: "data.items",
                records: "data.records",
                total: "data.total",
                repeatitems: false,
                id: "channel_id"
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

