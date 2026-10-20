<?php if (!defined('ROOT_PATH')) {exit('No Permission');}?>

<div class="page-container"><!-- add class "sidebar-collapsed" to close sidebar by default, "chat-visible" to make chat appear always -->
    <div class="main-content">

        <section class='content-header'>
            <div class='row'>
                <div class='col-sm-8'>
                 
                    <ol class='breadcrumb'>
                        <li>
                            <a href='javascript:;'>加价购</a>
                        </li>
                        <li>
                            <strong>
                                设置加价购规则
                            </strong>
                        </li>
                    </ol>
                </div>
                    <div class='col-sm-4'>
                        
                    </div>
            </div>
             
        </section>


         <div class='content-wrap'>
            <div class="view-full pt-5">
                <div class="row">
                    <div class="btn-group  pull-right" id="toolbar">
                        <button type="button" class="btn btn-default btn-single" id="btn-chooser-item-rule"><i class="fa-plus-circle"></i><?=__('新增')?></button>
                        <a class="btn btn-default btn-single" id="btn-refresh"><i class="fa-refresh"></i> <?=__('刷新')?></a>
                    </div>
                    <table id="grid_rule_manage" class="text-nowrap"></table>
                </div>
            </div>
            
        </div>

    </div>
</div>



<!-- <script src="<?=$this->js('modules/seller/store_activity_rule_manage')?>"></script> -->
<script type="text/javascript">
    $(function() {
    var $grid = $("#grid_rule_manage");
    var $form = $("#manage-form");
    var t = Public.urlParam();
    var $handle = $.extend(handle, {
          //修改、新增
        operate: function (oper, row_id, e)
        {

            if (oper == 'add')
            {
                var title = __('新增');

                var data = {oper: oper, rowId: row_id, rowData: this.getRowData(row_id), callback: this.callback.bind(this)};


                url = SYS.CONFIG.index_url + '?mdu=seller&ctl=Store_ActivityBase&met=barginRuleManage&activity_id='+ t['activity_id'];
            }
            else
            {
                var title = __('修改');

                var data = {oper: oper, rowId: row_id, rowData: this.getRowData(row_id), callback: this.callback.bind(this)};
                url = SYS.CONFIG.index_url + '?mdu=seller&ctl=Store_ActivityBase&met=barginRuleManage&activity_id='+ t['activity_id']+'&id='+row_id;
            }

            var w = 500;
            var h = 300;
            data.dialogData = this.$dialogData;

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
                max: true,
                min: false,
                cache: false,
                lock: true
            });
        },

        operFormatter : function (val, row, index){
            var html_con = '<div class="operating" data-id="' + row.id + '"><a href="javascript:;"" class="btn-editone" data-toggle="tooltip" title="编辑" data-original-title="编辑">编辑</a><a href="javascript:;"" class="btn-delone" data-toggle="tooltip" title="删除" data-original-title="删除">删除</a></div>';
            return html_con;
        },



        initDom: function() {
            return this;
        },
        initGridEvent: function() {

            var e = this.$grid,
                t = this;


            e.on('click', '.operating .btn-editone', function(e) {

                e.preventDefault();
                var i = $(this).parent().data('id');
                t.operate('edit', i, e);
            });

            e.on('click', '.operating .btn-delone:not(.disabled)', function(e) {
                e.preventDefault();
                var i = $(this).parent().data('id');
                t.del(i + '',e);
            });

            return this;
        },
        initEvent: function() {

            var $handle = this;
            var $grid = this.$grid;

             $('#btn-refresh').on('click', function(e) {
                e.preventDefault();
                $handle.refreshGrid({query:{activity_id:t['activity_id']}});
            });


            $grid.on("click",".rule-items-chosebox",function()
            {
                var obj = $(this);
                var id = obj.data('id');

                var title = __('管理换购商品');

                url =  SYS.CONFIG.index_url + '?mdu=seller&ctl=Store_ActivityBase&met=barginItemManage&activity_id=' + t['activity_id'] + '&total_id=' + id;

                var w =$handle.$w;
                var h = $handle.$h;

                $.dialog({
                    title: title,
                    content: 'url:' + url,
                    data: [],
                    width: w,
                    height: h,
                    max: true,
                    min: false,
                    cache: false,
                    lock: true
                });
            });


            $('#btn-chooser-item-rule').on('click', function (e)
            {

                e.preventDefault();
                $handle.operate('add', null, e);

            });


            $(document).on('click','#btn-chooser-item',function( e ){
                var send_data =  {}

                send_data.activity_id = t['activity_id'];

                Public.ajaxPost(SYS.CONFIG.index_url + '?mdu=seller&ctl=Store_ActivityBuyItem&met=addRule&typ=json', send_data, function (data)
                {
                    if (data && data.status == 200)
                    {
                        if(data.msg != 'success')parent.Public.tips({content: data.msg});

                    }
                    else
                    {
                        parent.Public.tips({type: 1, content: __('新增失败！') + data.msg});
                    }


                    $('#btn-refresh').click();

                    window.parent.frames[1].$('#btn-refresh').click();

                });
            })

           
            return this;
        },

        ruleItems : function (val, row, index)
        {
            var rule = '';
            if(val.length != 0)
            {
                for(var i in val)
                {
                    rule += '<p>';
                    rule  += val[i].product_item_name;
                    rule  += '</p>';
                }
            }
            else
            {
                rule = '请选择商品';
            }


            var html = '<a class="rule-items-chosebox" href="javascript:void(0)" style="word-wrap:break-word;white-space:pre-wrap;"   data-id="' + row.id + '" >'+rule+'</a>';
            return html;
        },


        del: function (row_ids)
        {
            var $handle = this;
            $.dialog.confirm(__('删除的将不能恢复，请确认是否删除？'), function ()
            {
                var send_data =  {}
                send_data[$handle.$priKey] = row_ids;
                send_data.activity_id = t['activity_id'];
                send_data.action = 'rule';

                Public.ajaxPost(SYS.CONFIG.index_url + '?mdu=seller&ctl=Store_ActivityBuyItem&met=removeRule&typ=json', send_data, function (data)
                {
                    if (data && data.status == 200)
                    {
                        var id_arr = data.data[$handle.$priKey] || [];
                        if (row_ids.split(',').length === id_arr.length)
                        {
                            parent.Public.tips({content: sprintf(__('成功删除 %d 个！'), id_arr.length)});
                        }
                        else
                        {
                            parent.Public.tips({type: 2, content: data.data.msg});
                        }
                        for (var i = 0, len = id_arr.length; i < len; i++)
                        {
                            $handle.$grid.jqGrid('setSelection', id_arr[i]);
                            $handle.$grid.jqGrid('delRowData', id_arr[i]);
                        }


                        $('#btn-refresh').click();

                        window.parent.frames[1].$('#btn-refresh').click();                    }
                    else
                    {
                        parent.Public.tips({type: 1, content: __('删除失败！') + data.msg});
                    }
                });
            });
        },

    });

    var $col_model = [{
        checkbox: true,
        class:'',
        width:60,      
    },{
        field: "total",
        title: "购买同一加价购活动商品消费满足金额",
        classes: "",
        align: "center",
        visible: true,
        width:200
    }, {
        field: "max_num",
        title: "可换购商品件数",
        classes: "",
        align: "center",
        visible: true,
        width:200
    }, {
        field: "item",
        title: "换购商品",
        classes: "",
        align: "center",
        width:200,
        formatter:$handle.ruleItems

    },{
        field: "operate",
        title: "操作",
        align: "center",
        visible: true,
        width:120,
        formatter: $handle.operFormatter
    }];

    $handle.init($grid, $form, 'total_id', 'Store_ActivityBuyItem', 'seller');

    $handle.$url = {

        lists:  $handle.ctl + '&met=listBarginRule&typ=json',

    };


    var $opt = {

        queryParams: {activity_id: t['activity_id'], action: 'rule'},
        toolbar:'#toolbar',
        toolbarAlign: 'right',
        cellEdit: true,
        cellsubmit : 'remote',
        cellurl : SYS.CONFIG.index_url+'?mdu=seller&ctl=Store_ActivityBuyItem&met=cellEditRule&typ=json&activity_id='+t['activity_id'],


    };

    if ($grid.length > 0) {
        $handle.initDom().initEvent().initGrid($col_model, $opt).initGridEvent();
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