<?php if (!defined('ROOT_PATH')) exit('No Permission');?>
<link rel="stylesheet" href="<?=$this->css('plugins/zTree/css/zTreeStyle/zTreeStyle', true)?>">
<script src="<?=$this->js('plugins/zTree/js/jquery.ztree.all-3.5', true)?>"></script>

<!--<link rel="stylesheet" href="--><?//=$this->css('bootstrap-select', true)?><!--">-->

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
                            <div class="form-inline title-form">
                                <div class="row">
                                    <div class="col-sm-12" style="margin-bottom: 10px;">

<!--                                        <div class="form-group">-->
<!--                                            <select class="selectpicker select-text" id='customer_intention' name="customer_intention">-->
<!--                                                 <option value="">--><?//=__('意向度')?><!--</option>-->
<!--                                            </select>-->
<!--                                        </div>-->

                                        <div class="form-group">
                                            <input type="text" class="form-control input-text" name="name"  id="name" placeholder="<?=__('商品名称')?>" autocomplete="off" style='width: 213px !important;' >
                                        </div>

                                        <div class="btn-group form-group-xy">
                                            <a class="btn btn-default btn-primary btn-defined" id="btn-search"><?=__('查询')?></a>
                                            <a class="btn btn-default btn-defined" id="btn-reset" ><?=__('重置')?></a>
                                            <a class="btn btn-default btn-defined" id="btn-refresh" ><?=__('刷新')?></a>
                                        </div>

                                    </div>
                                </div>

                            </div>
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

<!--<script src='--><?//=$this->js('bootstrap-select', true)?><!--'></script>-->

<script type="text/javascript">
    $(function() {
        var $grid = $("#table");
        var $form = $("#manage-form");
        var t     = Public.urlParam();
        var name  = '';
        var $handle = $.extend(handle, {

            operFormatter: function(val, row, index) {

                var html_con = '<div class="operating" data-id="' + row.id + '">'+
                    '<a href="javascript:;" class="btn-detail" data-id="' + row.id + '" data-toggle="tooltip" data-w="400" data-h="300">' + __('') + '</a>'+
                    '</div>' ;

                return html_con;
            },
            initDom:function(){
                $("#start_datetime").datetimepicker();
                $("#end_datetime").datetimepicker();

                return this;
            },
            pageInitEvent(){

                // 编辑
                $(document).on('click', '.btn-edit', function(e){
                    e.preventDefault();
                    var obj = $(this);
                    var id = obj.data('id');
                    var title = __('编辑');
                    var url = SYS.CONFIG.index_url + '?ctl=&met=&typ=e&='+id;

                    parent.tab.addTabItem({
                        tabid: 'central-rules',
                        text : title,
                        url  : url
                    });
                });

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
        });


        var $opt = {
            queryParams: function(params) {
                return {
                    name:name,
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
    $('#btn-reset').click(function(){
        $('#name').val('');
    })
</script>

