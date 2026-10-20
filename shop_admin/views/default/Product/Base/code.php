<?php if (!defined('ROOT_PATH')) exit('No Permission');?>

<link rel="stylesheet" href="<?=$this->css('bootstrap-select', true)?>">
    <div class="page-container">
     <div class="main-content">
          <section class="content-header">
            <div class="row">
               <div class="col-sm-4">
                 
                  <ol class="breadcrumb">
                      <li>
                          <a href="javascript:;">品牌溯源管理</a>
                      </li>
                      <li>
                          <strong>申请列表</strong>
                      </li>
                     
                  </ol>
              </div>
              <div class="col-sm-8">
                    <div class="title-action pull-right">
                        <!-- <a href="javascript:;" id="btn-add" class="btn btn-primary" data-w="700">新增</a> -->
                        <a href="javascript:;" id="btn-refresh" class="btn btn-default">刷新</a>
                    </div>
              </div>
            </div>
             
          </section>
          
          <div class="content-wrap">
              <div class="panel panel-default panel-intro pt-0">
                
                <div class="panel-body">
                    <div class="tab-content">
                    <form class='form-inline title-form'>
                                <div class='row form-inline pt-10'>
                                    <div class='col-sm-12 '  >
                                        <div class='form-group'>
                                            <label class='form-label' for='user_account'><?=__('采购商名称')?>:</label>
                                            <input type='email' class='form-control input-text' name='user_account' id="user_account" placeholder='' autocomplete="off"  >
                                        </div>

                                        <div class='form-group'>
                                            <label class='form-label' for='store_name'><?=__('店铺名称')?>:</label>
                                            <input type='email' class='form-control input-text' name='store_name' id="store_name" placeholder='' autocomplete="off"  >
                                        </div>

                                        <div class='form-group form-group-xy'>
                                            <label class='form-label' ><?=__('时间筛选')?>:</label>
                                            <input type='email' class='form-control input-text' id="start_datetime" name='start_datetime' placeholder='' style="margin-right: 0" autocomplete="off"  >
                                            <span class="wavy-line">~</span>
                                            <input type='email' class='form-control input-text' id="end_datetime" name='end_datetime' placeholder='' autocomplete="off"  >
                                        </div>

                                        <div class='btn-group form-group-xy'>
                                            <a class='btn btn-default btn-primary btn-defined' id='btn-search'><?=__('查询')?></a>
                                            <a class='btn btn-default btn-defined' id='btn-reset' ><?=__('重置')?></a>
                                            <a class='btn btn-default btn-defined' id='btn-exportlist' ><?=__('导出')?></a>
                                        </div>
                                      
                                    </div>
                                </div>

                              </form>
                        <div class="tab-pane active" style="display: block !important;">
                            <table id="table" class="text-nowrap"></table>
                        </div>
                    </div>

                </div>


              </div>
          </div>
      
    </div>
    </div>


<script src="<?=$this->js('bootstrap-select', true)?>"></script>

<script>
$(function() {
    var $grid = $("#table");
    var $form = $("#manage-form");
    var $handle = $.extend(handle, {
         callbackAccess:function(e, t, i, n) {
                
                if ( "edit" == t )
                {
                    
                                //$grid.bootstrapTable("updateByUniqueId", {id:e[this.$priKey], row:e});

                                $grid.bootstrapTable("refresh");
                                i && i.$api.close()
                }
                else if( 'remove' == t ){
                    
                                // $grid.bootstrapTable("remove",this.$priKey,e.id);
                                 $grid.bootstrapTable("refresh");
                                i && i.$api.close()
                }
                else if( 'add' == t ){
                                
                                $grid.bootstrapTable("refresh");
                                // $grid.bootstrapTable("insertRow",{index:0, row:e});
                                i && i.$api.close()
                }
                else
                {
                                i && i.$api.close()
                }
        },


        //修改、新增
        operate: function (oper, row_id, e)
        {
            var url = this.$url.manage

            if (oper == 'add')
            {
                var title = __('新增');

                if (row_id)
                {
                    var data = {oper: oper, rowId: row_id, rowData: this.getRowData(row_id), callback: this.callbackGenerate.bind(this)};


                    url = SYS.CONFIG.index_url + '?mdu=pay&ctl=Card_Type&met=generate&typ=e&' + this.$priKey + '=' + data['rowData'][this.$priKey];
                }
                else
                {
                    var data = {oper: oper, callback: this.callbackAccess};
                }
            }
            else if (oper == 'operate')
            {
                var title = __('操作');

                if (row_id)
                {
                    var data = {oper: oper, rowId: row_id, rowData: this.getRowData(row_id), callback: this.callback.bind(this)};
                    url = url + '&' + this.$priKey + '=' + data['rowData'][this.$priKey];
                }
                else
                {
                    var data = {oper: oper, callback: this.callback.bind(this)};
                }

                url = this.$url.operate;
            }
            else if (oper == 'detail')
            {
                var title = __('卡片详情');

                if (row_id)
                {
                    var data = {oper: oper, rowId: row_id, rowData: this.getRowData(row_id), callback: this.callback.bind(this)};
                    url = url + '&' + this.$priKey + '=' + data['rowData'][this.$priKey];
                }
                else
                {
                    var data = {oper: oper, callback: this.callback.bind(this)};
                }

                url = this.$url.detail;

                parent.tab.addTabItem({
                    text:title,
                    url: url + '&' + this.$priKey + '=' + data['rowData'][this.$priKey]
                });

                return;
            }
            else
            {
                var title = __('修改');

                var data = {oper: oper, rowId: row_id, rowData: this.getRowData(row_id), callback: this.callback.bind(this)};
                url = url + '&' + this.$priKey + '=' + data['rowData'][this.$priKey];
            }

            var w = this.$w;
            var h = this.$h;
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
        operFormatter : function (val, row, index)
        {
            var verify_str = row.log_status == 0 ? '' : 'disabled';
            var clr = '';
            if(row.have_check){ //有抽检记录才能审核
                clr +='<a href="javascript:;" class="btn-verify '+verify_str +'" data-toggle="tooltip" title="审核" data-original-title="审核">审核</a>';
            }
            var html_con = '<div class="operating" data-id="' + row.id + '"><a href="javascript:;" class="btn-check" data-toggle="tooltip" title="抽检记录" data-original-title="抽检记录">抽检记录</a>'+clr+'<a href="javascript:;" class="btn-detail" data-toggle="tooltip" title="溯源码列表" data-original-title="溯源码列表">溯源码列表</a></div>';
            return html_con;
        },
        initDom:function(){
            $("#start_datetime").datetimepicker();
            $("#end_datetime").datetimepicker();

            return this;
        },
        callbackGenerate: function(data, oper, $handle, dialogWin) {
            $handle.$api.close();
            return this;
        },
        initGridEvent:function(){
            
            $grid.on('click', '.operating .btn-check:not(.disabled)', function(e) {
                e.preventDefault();

                var id = $(this).parent().data('id');
                var url =  SYS.CONFIG.index_url + '?&ctl=Product_Base&met=verify&typ=e&log_id='+id;
                var title = __('抽检记录');
                var callback = $handle.callbackGenerate; //回掉函数名

                $.dialog({
                    width: 1000,
                    height: 600,
                    title: title, //  弹窗的标题
                    content: "url:" + url,  //  弹出窗口的URL设置
                    data: {isFilter: !0, isDelete: 2}
                });
            });

            $grid.on('click', '.operating .btn-verify:not(.disabled)', function(e) {
                e.preventDefault();

                var id = $(this).parent().data('id');
                var url =  SYS.CONFIG.index_url + '?&ctl=Product_Base&met=verifys&typ=e&log_id='+id;
                var title = __('审核');
                var callback = $handle.callbackGenerate; //回掉函数名

                $.dialog({
                    width: 600,
                    height: 400,
                    title: title, //  弹窗的标题
                    content: "url:" + url,  //  弹出窗口的URL设置
                    data: {isFilter: !0, isDelete: 2}
                });
            });

            $grid.on('click', '.operating .btn-detail', function(e) {
                e.preventDefault();

                var id = $(this).parent().data('id');
                var url =  SYS.CONFIG.index_url + '?&ctl=Product_Base&met=codeLog&typ=e&log_id='+id;
                var title = __('溯源码') + __('列表') + '';
                var callback = $handle.callbackGenerate; //回掉函数名

                $.dialog({
                    width: 950,
                    height: 600,
                    title: title, //  弹窗的标题
                    content: "url:" + url,  //  弹出窗口的URL设置
                    data: {isFilter: !0, isDelete: 2}
                });
            });

            $grid.on('click', '.btn-log', function(e) {
                e.preventDefault();

                var id = $(this).data('id');
                var url =  SYS.CONFIG.index_url + '?&ctl=Product_Base&met=info&typ=e&log_id='+id;
                var title = __('商品信息');

                $.dialog({
                    width: 700,
                    height: 600,
                    title: title, //  弹窗的标题
                    content: "url:" + url,  //  弹出窗口的URL设置
                    data: {isFilter: !0, isDelete: 2}
                });
            });

            
        },
        initField: function(rowData) {
            if (rowData.id) {
                $('#user_id').val(rowData.user_id);
                $('#user_account').val(rowData.user_account);
                $('#log_type').val(rowData.log_type);
                $('#store_id').val(rowData.store_id);
                $('#store_name').val(rowData.store_name);
                $('#log_status').val(rowData.log_status);
                $('#log_time').val(rowData.log_time);
              
                this.initState();
            } else {
                this.resetForm();
            }

            return this;
        },

        resetForm: function(t) {
            $('#user_id').val('');
            $('#user_account').val('');
            $('#log_type').val('');
            $('#store_id').val('');
            $('#store_name').val('');
            $('#log_status').val('');
            $('#log_time').val('');
    
            this.initState();

            return this;
        }
    });

    var $col_model = [{
        field: "user_id",
        title: __("采购商id"),
        classes: "ui-ellipsis",
        align: "center",
        visible: true
    },{
        field: "user_account",
        title: __("采购商名称"),
        classes: "ui-ellipsis",
        align: "center",
        visible: true
    }, {
        field: "log_type",
        title: __("溯源码类型"),
        classes: "ui-ellipsis",
        align: "center",
        visible: true,
        formatter: function(val, row, index) {
            var r = {
                "1": "单品溯源码",
                "2": "组合溯源码"
            };
            return r[val];
        }
    },{
        field: "log_rule",
        title: __("商品信息"),
        classes: "ui-ellipsis",
        align: "center",
        visible: true,
        formatter: function( val,row,index ){
            return '<div class="btn-log" style="color:#5264B3" data-id="' + row.log_id + '">查看</div>'
        }
    }, {
        field: "store_name",
        title: __("批发商店铺"),
        classes: "ui-ellipsis",
        align: "center",
        visible: true
    },{
        field: "log_status",
        title: __("申请状态"),
        classes: "ui-ellipsis",
        align: "center",
        visible: true,
        formatter: function(val, row, index) {
            var r = {
                "1": "申请通过",
                "2": "申请失败",
                "0": "审核中"
            };
            return r[val];
        }
    }, {
        field: "log_time",
        title: __("申请时间"),
        classes: "ui-ellipsis",
        align: "center",
        visible: true
    },{
        field: "operate",
        title: __("操作"),
        align: "center",
        width:100,
        visible: true,
        formatter: $handle.operFormatter
    }];

    $handle.init($grid, $form, 'log_id', 'Product_Base', 'seller');
    $handle.$url.lists =  $handle.ctl + '&met=getApplyLists&typ=json';
    var $opt = {};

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