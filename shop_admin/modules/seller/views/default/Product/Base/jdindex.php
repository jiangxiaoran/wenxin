<?php if (!defined('ROOT_PATH')) exit('No Permission');?>
<link rel="stylesheet" href="<?=$this->css('plugins/zTree/css/zTreeStyle/zTreeStyle', true)?>">
<script src="<?=$this->js('plugins/zTree/js/jquery.ztree.all-3.5', true)?>"></script>

<link rel="stylesheet" href="<?=$this->css('bootstrap-select', true)?>">

<div class="page-container">
    <div class="main-content">
          <section class="content-header">
            <div class="row">
               <div class="col-sm-8">
                 
                  <ol class="breadcrumb">
                      <li>
                          <a href="javascript:;"><?=__('京东商品池')?></a>
                      </li>
                      <li>
                          <strong><?=__('京东商品池')?></strong>
                      </li>
                  </ol>
              </div>
              <div class="col-sm-4">
                  <div class="title-action pull-right">
<!--                      <a id="btn-add" href="javascript:;" class="btn btn-primary" data-w="700" data-h="500">--><?//=__('新增商品类型')?><!--</a>-->
                  </div>
              </div>
            </div>
             
          </section>
          
          <div class="content-wrap">
              <div class="panel panel-default panel-intro">
                <div class="panel-body pt-5">
                    <div class="tab-content">

                        <div class="tab-pane active">
                            <form class="form-inline title-form">
                                <div class="row">
                                    <div class="col-sm-12">

                                        <div class="form-group">
                                            <label class="form-label">商品名称:</label>
                                            <input type="text" class="form-control input-text" name="name"  id="name" placeholder="<?=__('商品名称')?>" autocomplete="off" style='width: 213px !important;' >
                                        </div>

                                        <div class="form-group">
                                            <label class="form-label">商品协议价:</label>
                                            <input type="text" class="form-control input-text" name="price_start"  id="price_start" placeholder="<?=__('商品协议价')?>" autocomplete="off" style='width: 213px !important;margin-right: 0' >
                                            <span class="wavy-line">~</span>
                                            <input type="text" class="form-control input-text" name="price_end"  id="price_end" placeholder="<?=__('商品协议价')?>" autocomplete="off" style='width: 213px !important;' >
                                        </div>

                                        <div class="form-group">
                                            <label class="form-label">商品面价:</label>
                                            <input type="text" class="form-control input-text" name="jdPrice_start"  id="jdPrice_start" placeholder="<?=__('商品面价')?>" autocomplete="off" style='width: 213px !important;margin-right: 0' >
                                            <span class="wavy-line">~</span>
                                            <input type="text" class="form-control input-text" name="jdPrice_end"  id="jdPrice_end" placeholder="<?=__('商品面价')?>" autocomplete="off" style='width: 213px !important;' >
                                        </div>

                                    </div>

                                    <div class="col-sm-12" style="    margin-top: 15px;">

                                        <div class="form-group">
                                            <label class="form-label">毛利率:</label>
                                            <input type="text" class="form-control input-text" name="gross_margin_start"  id="gross_margin_start" placeholder="<?=__('毛利率')?>" autocomplete="off" style='width: 213px !important;margin-right: 0' >
                                            <span class="wavy-line">~</span>
                                            <input type="text" class="form-control input-text" name="gross_margin_end"  id="gross_margin_end" placeholder="<?=__('毛利率')?>" autocomplete="off" style='width: 213px !important;' >
                                        </div>


                                        <div class="form-group">
                                            <label class="form-label">分类名称:</label>
                                            <input type="text" class="form-control input-text" name="category_name"  id="category_name" placeholder="<?=__('分类名称')?>" autocomplete="off" style='width: 213px !important;' >
                                        </div>

                                        <div class="btn-group form-group-xy" style="    margin-top: 15px;">
                                            <a class="btn btn-default btn-primary btn-defined" id="btn-search"><?=__('查询')?></a>
                                            <a class="btn btn-default btn-defined" id="btn-reset" ><?=__('重置')?></a>
                                            <a class="btn btn-default btn-defined" id="btn-refresh" ><?=__('刷新')?></a>
                                            <a class="btn btn-default btn-defined" id="btn-put"><?=__('上架')?></a>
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

<script src='<?=$this->js('bootstrap-select', true)?>'></script>

<script type="text/javascript">
    $(function() {
        var $grid = $("#table");
        var $form = $("#manage-form");
        var t     = Public.urlParam();
        var name         = '';
        var price_start         = '';
        var price_end           = '';
        var gross_margin_start  = '';
        var gross_margin_end    = '';
        var jdPrice_start       = '';
        var jdPrice_end         = '';
        var category_name       = '';
        var $handle = $.extend(handle, {

            operFormatter: function(val, row, index) {

                var html_con = '<div class="operating" data-id="' + row.id + '">'+
                    '<a href="javascript:;" class="btn-detail" data-id="' + row.id + '" data-toggle="tooltip" data-w="400" data-h="300">' + __('上架') + '</a>'+
                    '</div>' ;

                return html_con;
            },
            initDom:function(){
                $("#start_datetime").datetimepicker();
                $("#end_datetime").datetimepicker();

                return this;
            },
            pageInitEvent(){


                $(document).on('click', '#btn-put', function(e){
                    e.preventDefault();
                    var obj     = $(this);
                    var _table  = $('#table');
                    var _tbody  = _table.children('tbody');
                    var _tr     = _tbody.children('tr');
                    var skuIds = [];
                    _tr.each(function() {
                       if($(this).hasClass('selected')){
                           skuIds.push($(this).data("uniqueid"));
                       }
                    });

                    if(skuIds.length <= 0){
                        parent.parent.Public.tips({type: 1, content: __("请先选择产品！")});
                        return false;
                    }

                    var sku_ids = skuIds.toString();

                    var n       = __('上架');
                    $.dialog.confirm( __('点击确定上架到店铺') , function ()
                        {

                            Public.ajaxPost(SYS.CONFIG.base_url + "/index.php?ctl=Product_JingDong&met=putMyStore&typ=json",
                                {
                                    sku_ids:sku_ids
                                }
                                , function (resp)
                                {
                                    if (200 == resp.status)
                                    {
                                        parent.parent.Public.tips({content: n + __("成功！")});
                                        window.location.reload();
                                    }
                                    else
                                    {
                                        parent.parent.Public.tips({type: 1, content: n + __("失败！") + resp.msg})
                                    }
                                })
                        },
                        function ()
                        {

                        });

                   console.log(sku_ids);
                });

                // $(document).on('click', '#btn-put', function(e){
                //     e.preventDefault();
                //     var obj = $(this);
                //     var id = obj.data('id');
                //     var title = __('');
                //     var url = SYS.CONFIG.index_url + '?ctl=&met=&typ=e&='+id;
                //
                //     parent.tab.addTabItem({
                //         tabid: 'central-rules',
                //         text : title,
                //         url  : url
                //     });
                // });

                //manage
                $grid.on('click', '.operating .btn-gState', function(e) {
                    e.preventDefault();
                    var id = $(this).parent().data('id');
                    var url =  SYS.CONFIG.index_url + '?&ctl=&met=&typ=e&='+id;
                    var title = __('');
                    $.dialog({
                        width: 750,
                        height: 300,
                        title: title, //  弹窗的标题
                        content: "url:" + url,  //  弹出窗口的URL设置
                        data: {selectList: e, isFilter: !0, isDelete: 2},
                        // ok: function () {
                        //     var e = this.content;

                        // }
                        // ,
                        // cancel: function () {    //   点击取消执行的回掉操作
                        //     return !0
                        // }
                    });
                });

                return this;
            },
            imageFormatter: function (val, row, index)
            {

                var html = '<div style="min-width:300px;overflow:hidden">' +
                             '<img src="' + val +'" style="width:60px;" />' +
                           '</div>';
                return html;
            },
            initPageGridEvent: function() {

                $grid.on('click', '.operating .btn-editState', function (e) {
                    e.preventDefault();

                    var n = __('');
                    var m = __('');

                    $.dialog.confirm( m , function ()
                        {

                            Public.ajaxPost(SYS.CONFIG.index_url + "?ctl=Store_Central&met=frozenThaw&typ=json",
                                {
                                    user_id:user_id,
                                    user_state:user_state
                                }
                                , function (resp)
                                {
                                    if (200 == resp.status)
                                    {
                                        parent.parent.Public.tips({content: n + __("成功！")});

                                    }
                                    else
                                    {
                                        parent.parent.Public.tips({type: 1, content: n + __("失败！") + resp.msg})
                                    }
                                })
                        },
                        function ()
                        {

                        });

                });



            },
            initField: function(rowData) {
                if (rowData.id) {

                    this.initState();
                } else {
                    this.resetForm();
                }

                return this;
            },

            resetForm: function(t) {

                this.initState();

                return this;
            }
        });


        var $col_model = [
            {
                checkbox: true,
                class:'',
                width:60,
            },
            // {
            //     field: "operate",
            //     title: __("操作"),
            //     align: "center",
            //     visible:true,
            //     width:120,
            //     formatter:$handle.operFormatter
            // },
            {
                field: 'sku_id',
                title: __('sku_id'),
                align: 'left',
                visible:true,
            },{
                field: 'name',
                title: __('商品名称'),
                align: 'center',
                visible:true,
            }, {
                field: 'imagePath',
                title: __('商品图片'),
                align: 'center',
                visible:true,
                formatter:$handle.imageFormatter
            },
            {
                field: 'price',
                title: __('商品协议价(京东结算价)'),
                align: 'center',
                visible:true
            }, {
                field: 'jdPrice',
                title: __('商品面价(出售价)'),
                align: 'center',
                visible:true,
            }, {
                field: 'gross_margin',
                title: __('毛利率'),
                align: 'center',
                visible:true,
            },{
                field: 'state',
                title: __('主站状态'),
                align: 'center',
                visible:true,
                    formatter:function( val,row,index ){
                    var r = {
                        '1' : __('上架中'),
                        '0' : __('已下架')
                    };
                    return r[val];
                }
            }, {
                field: 'category',
                title: __('商品分类'),
                align: 'center',
                visible:true,
            },{
                field: 'saleUnit',
                title: __('售卖单位'),
                align: 'center',
                visible:true,
            }
        ];

        // if( false ){
        //     $col_model.push({
        //         field: "operate",
        //         title: __("操作"),
        //         align: "center",
        //         visible:true,
        //         width:120,
        //         formatter:$handle.operFormatter
        //     });
        // }
        $handle.init($grid, $form, 'sku_id', 'Product_JingDong', '');

        $("#btn-search").click(function () {
            name = $('#name').val();
            price_start        = $('#price_start').val();
            price_end          = $('#price_end').val();
            gross_margin_start = $('#gross_margin_start').val();
            gross_margin_end   = $('#gross_margin_end').val();
            jdPrice_start      = $('#jdPrice_start').val();
            jdPrice_end        = $('#jdPrice_end').val();
            category_name      = $('#category_name').val();
        });


        var $opt = {
            queryParams: function(params) {
                return {
                    name:name,
                    price_start:price_start,
                    price_end:price_end,
                    gross_margin_start:gross_margin_start,
                    gross_margin_end:gross_margin_end,
                    jdPrice_start:jdPrice_start,
                    jdPrice_end:jdPrice_end,
                    category_name:category_name,
                    rows:params.pageSize,
                    page:params.pageNumber,
                    sidx:params.sortName,
                    sord:params.sortOrder
                }
            },
            pageSize:10,
        };

        $handle.$url.lists = SYS.CONFIG.base_url + '/index.php?ctl=Product_JingDong&met=lists&typ=json';
        if ($grid.length > 0) {
            $handle.initDom().initEvent().pageInitEvent().initGrid($col_model, $opt).initPageGridEvent();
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

