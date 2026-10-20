<?php if (!defined('ROOT_PATH')) exit('No Permission');?>

    <div class="page-container">
     <div class="main-content">
          <section class="content-header">
            <div class="row">
               <div class="col-sm-8">

                  <ol class="breadcrumb">
                      <li>
                          <a href="#"><?=__('商品')?></a>
                      </li>
                      <li>
                          <strong><?=__('商品管理')?></strong>
                      </li>
                  </ol>
              </div>
              <div class="col-sm-4">
                  <div class="title-action pull-right">
                      <a id="btn-refresh" href="javascript:;" class="btn btn-default"<?=__('刷新')?>></a>
                  </div>
              </div>
            </div>

          </section>

        <div class="content-wrap">
            <div class="panel panel-default panel-intro" style="padding-top: 0">
                <div class="panel-body">
                    <div class="tab-content">
                          <div class="tab-pane active" id="tab-all-content">
                              <form class="form-inline search-form">
                                <div class="row mt-10">
                                    <div class="col-sm-12">

                                        <div class="form-group">
                                            <label for="goods_name" class="form-label"   ><?=__('商品名称')?>:</label>
                                            <input type="input" class="form-control input-text" name="goods_name" placeholder=""  autocomplete="off" >
                                        </div>

                                        <div class="form-group">
                                            <label for="goods_id" class="form-label"><?=__('产品SPU')?>:</label>
                                            <input type="input" id="goods_id" class="form-control input-text" name="goods_id" placeholder="" autocomplete="off"  >
                                        </div>

                                        <div class="btn-group">
                                            <a class="btn btn-default btn-primary" data-id="btn-search"><?=__('查询')?></a>
                                        </div>
                                        
                                    </div>
                                </div>

                              </form>
                          </div>

                          <div class="tab-pane active" style="display: block !important;margin-top: 30px">

                                <table id="table" class="text-nowrap"></table>
                          </div>
                    </div>

                </div>
              </div>
        </div>

    </div>
    </div>

<script>
    $(function() {
        var $grid = $("#table");
        var $form = $("#manage-form");
        var $query = Public.urlParam();

        var $handle = $.extend(handle, {
            //修改、新增
            operate: function(oper, row_id,e) {
                var url = SYS.CONFIG.index_url + '?mdu=catering&ctl=Goods_Base&met=manage&typ=e';
                if (oper == 'verify'){
                    var title = sprintf(__('审核商品 [%s]'), row_id);
                    var data = {
                        oper: oper,
                        rowId: row_id,
                        rowData:  this.getRowData(row_id),
                        callback: this.callbackAccess
                    };
                    var met = 'verifyManage&goods_id=' + row_id;
                    url = SYS.CONFIG.index_url + '?mdu=catering&ctl=Goods_Base&met=' + met + '&typ=e';
                }
                else
                {
                    var title = __('详情');
                    var data = {
                        oper: oper,
                        rowId: row_id,
                        rowData:this.getRowData(row_id),
                        callback: this.callback.bind(this)
                    };
                    var met = 'details';

                    url = SYS.CONFIG.index_url + '?mdu=catering&ctl=Goods_Base&met=' + met + '&typ=e';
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
                    max: false,
                    min: false,
                    cache: false,
                    lock: true
                });
            },
            close:function( id ){
                $.dialog.confirm(__('请确认是否下架此商品？'), function ()
                {
                    Public.ajaxPost(SYS.CONFIG.index_url + '?mdu=catering&ctl=Goods_Base&met=close&typ=json', {goods_id:id,goods_state:3}, function (data)
                    {
                        if (data && data.status == 200)
                        {
                            parent.Public.tips({content: __('状态修改成功！')});
                            $grid.bootstrapTable("updateByUniqueId", {id:id, row:data.data});
                        }
                        else
                        {
                            parent.Public.tips({type: 1, content: __('状态修改失败！') + data.msg});
                        }
                    });
                });
            },
            //操作项格式化，适用于有“修改、删除”操作的表格
            operFormatter: function(val, row, index) {

                var html_con = '<div class="operating" data-id="' + row.id + '"><a href="javascript:;" class="btn-detail"  target="_blank" data-toggle="tooltip" title="' + __('详情') + '" data-original-title="' + __('查看商品详情') + '">' + __('详情') + '</a>';

                if( row.goods_verify == 0 ){
                    html_con += '<a href="javascript:;" class="btn-verify" data-toggle="tooltip" title="' + __('审核') + '" data-w="500" data-h="220">' + __('审核') + '</a>';
                }
                if( row.goods_state == 1 ){
                    html_con += '<a href="javascript:;" class="btn-close"  data-toggle="tooltip">下架</a>';
                }

                html_con += '</div>';
                return html_con;
            },
            stateFormatter: function(val, row, index) {
                var text, cls;

                if (val == 10)
                {
                    text = __('违规下架');
                    cls = 'label-default';
                }
                else if (val == 1)
                {
                    text = __('正常');
                    cls = 'label-success';
                }
                else
                {
                    text = __('卖家下架');
                    cls = 'label-default';
                }

                return '<span class="set-status label ' + cls + '" data-enable="' + val + '" data-id="' + row.id + '">' + text + '</span>';
            },
            imageFormatter: function (val, row, index)
            {
                if (row.goods_image)
                {
                    val = '<img src="' + row.goods_image + '">';
                }
                else
                {
                    val = '&#160;';
                }
                var html = '<div style="min-width:300px;overflow:hidden"><img src="' + row.goods_image +'" style="width:60px;float:left" /><dl   class="pro-mainxs" "><dt><span>' + row.goods_name + '</span><dt><dd>' + row.store_name +' </dd></dl></div>';
                return html;
            },
            verifyFormatter: function (val, row, index)
            {
                var text, cls;

                if (val == 10)
                {
                    text = __('待审核');
                    cls = 'label-default';
                }
                else if (val == 1)
                {
                    text = __('通过');
                    cls = 'label-success';
                }
                else
                {
                    text = __('未通过');
                    cls = 'label-default';
                }

                return '<span class="set-status label ' + cls + '" data-enable="' + val + '" data-id="' + row.id + '">' + text + '</span>';

                return val;
            },
            initGridEvent:function(){
                //查看详情
                $grid.on('click', '.operating .btn-detail', function(e) {
                    e.preventDefault();

                    var id = $(this).parent().data('id');
                    handle.operate('edit', id, e);
                });

                //审核
                $grid.on('click', '.operating .btn-verify', function(e) {
                    e.preventDefault();

                    var id = $(this).parent().data('id');
                    handle.operate('verify', id, e);
                });

                //违规下架
                $grid.on('click', '.operating .btn-close', function(e) {
                    e.preventDefault();

                    var id = $(this).parent().data('id');
                    handle.close(id,e);
                });
                return this;
            },

        });

        var $col_model = [
            {
                checkbox: true,
                class:'',
                width:60,
            },{
                field: 'goods_id',
                title: __('产品SPU'),
                align: 'center',
                sortable:false,
                order:'asc',
                visible:true,
            },{
                field: 'goods_name',
                title: __('商品名称'),
                align: 'left',
                sortable:false,
                order:'asc',
                visible:true,
                width:300,
                formatter:$handle.imageFormatter
            }, {
                field: 'store_name',
                title: __('店铺名称'),
                align: 'center',
                sortable:false,
                order:'asc',
                visible:true
            },
            {
                field: 'goods_price',
                title: __('商品单价'),
                align: 'center',
                sortable:false,
                order:'asc',
                visible:true
            },
            {
                field: 'goods_state',
                title: __('商品状态'),
                align: 'center',
                sortable:false,
                order:'asc',
                visible:true,
                formatter:function(value, row, index){
                    var r = {
                        "1": __("销售中"),
                        "2": __("仓库中"),
                        "3": __("违规禁售")
                    };
                    return r[value];
                }
            }, {
                field: "goods_add_time",
                title: __("添加时间"),
                align: "center",
                sortable:false,
                order:'asc',
                visible:false
            },{
                field: 'operate',
                title: __('操作'),
                align: 'center',
                formatter:$handle.operFormatter,//按钮
                sortable:false,
                order:'asc',
                width:150,
                visible:true
            }
        ];

        $handle.init($grid, $form, 'goods_id', 'Goods_Base', 'catering');

        var $opt = {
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

