
<?php if (!defined('ROOT_PATH')) exit('No Permission');?>

<style type="text/css">
    .pagination-info {
        display: none;
    }
</style>
<div class="page-container">
    <div class="main-content">
          <section class="content-header">
            <div class="row">
               <div class="col-sm-8">
                 
                  <ol class="breadcrumb">
                      <li>
                          <a href="#"><?=__('装修')?></a>
                      </li>
                      <li>
                          <a href="#"><?=__('PC装修')?></a>
                      </li>
                      <li>
                          <strong><?=__('首页管理')?></strong>
                      </li>
                  </ol>
              </div>
              <div class="col-sm-4">
                  <div class="title-action pull-right">
                    <button type="button" class="btn btn-default" id="btn-add" data-w="700"><i class="fa fa-plus-circle" aria-hidden="true"></i> <?=__('新增')?></button>
                    <a class="btn btn-default btn-single" id="btn-refresh"><i class="fa-refresh"></i> <?=__('刷新')?></a><a class="btn btn-default btn-single hide" data-toggle="chat"><i class="fa-question"></i></a>
                     
                  </div>
              </div>
            </div>
             
          </section>
          
          <div class="content-wrap">
              <div class="panel panel-default panel-intro pt-5">
                <div class="panel-body">
                    <div class="tab-content">
                          <div class="tab-pane active">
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

    var $handle = $.extend(handle, {

        $queryConditions : {
            'page_type' : 2
        },
        $w : $(window).width(),
        $h : $(window).height(),

        //操作项格式化，适用于有“修改、删除”操作的表格
        operFormatter : function (val, row, index)
        {
            var cls = '';

            if(row.page_buildin == 1){

                cls = 'disabled';
            }
            var html_con = '<div class="operating" data-id="' + row.id + '"><a href = "javascript:;" class="btn-viewone" title="装修">装修</a><a href = "javascript:;" class="btn-editone" title="修改"  data-w="700" data-h="800">修改</a><a href = "javascript:;" class="btn-delone '+ cls +'" title="' + __('删除') + '">' + __('删除') + '</a></div>';
            return html_con;
        },

        enableFormatter: function(e, t, i, f ) {
           var r = {
                "0": '<span class="set-state label label-default" data-name="page_enable" data-state="1" data-id="' + t.id + '">已禁用</span>',
                "1": '<span class="set-state label label-success" data-name="page_enable" data-state="0" data-id="' + t.id + '">已启用</span>',

            };
            return r[e];
        },

        //修改状态
        setEnable: function (id,is_enable)
        {
            var send_data =  {}
            send_data['page_enable']     = Number(is_enable);
            send_data['page_id']         = id;

            $.dialog.confirm(__('请确认是否更改状态？'), function ()
            {
                Public.ajaxPost(SYS.CONFIG.index_url + '?mdu=mobile&ctl=Page_Base&met=editEnable&typ=json', send_data, function (data)
                {
                    if (data && data.status == 200)
                    {
                        parent.Public.tips({content: __('状态修改成功！')});

                        $('#btn-refresh').trigger('click');
                    }
                    else
                    {
                        parent.Public.tips({type: 1, content: __('状态修改失败！') + data.msg});
                    }
                });
            });


        },


        initDom: function() {
            //设置状态
            $grid.on('click', '.set-state:not(.ui-icon-disabled)', function (e)
            {
                e.stopPropagation();
                e.preventDefault();

                var id = $(this).data('id'),
                    is_enable = Number($(this).data('state')),
                    name = $(this).data('name');

                $handle.setEnable(id, is_enable);
            });

            return this;
        },
        initGridEvent(){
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

             e.on('click', '.operating .btn-viewone', function(e) {
                e.preventDefault();
                var i = $(this).parent().data('id');

                var title = __('装修');
                var url = SYS.CONFIG.index_url + '?ctl=Page_Base&met=pcdiy&os_state=2&page_id=' + i;

                parent.tab.addTabItem({
                    tabid: 'Page_Base_operate',
                    text : title,
                    url  : url
                });

            });

            return this;
        },
        initField: function(rowData) {
            if (rowData.id) {
                $('#page_id').val(rowData.page_id);
                $('#page_name').val(rowData.page_name);
                $('#page_code').val(rowData.page_code);
                $('#store_id').val(rowData.store_id);
                $('#page_tpl').val(rowData.page_tpl);
                $('#user_id').val(rowData.user_id);
                $('#subsite_id').val(rowData.subsite_id);
                $('#page_buildin').bootstrapSwitch('state', rowData.page_buildin);

                //$('#' + this.$priKey).attr("readonly", "readonly");
                //$('#' + this.$priKey).addClass('ui-input-dis');
                this.initState();
            }

            return this;
        },

        resetForm: function(t) {
            $('#page_id').val('');
            $('#page_name').val('');
            $('#page_code').val('');
            $('#store_id').val('');
            $('#page_tpl').val('');
            $('#user_id').val('');
            $('#subsite_id').val('');
            $('#page_buildin').bootstrapSwitch('state', 0);

            this.initState();

            return this;
        }
    });

    var $col_model = [{
        field: "page_id",
        title: __("页面编号"),
        classes: "",
        align: "left",
        visible: true
    }, {
        field: "page_name",
        title: __("页面名称"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "page_enable",
        title: __("是否启用"),
        classes: "",
        align: "center",
        visible: true,
        formatter: $handle.enableFormatter
    },{
        field: "operate",
        title: __("操作"),
        align: "center",
        width:120,
        visible: true,
        formatter: $handle.operFormatter
    }];

    $handle.init($grid, $form, 'page_id', 'Page_Base', '');
    $handle.$url.manage += '&page_index=' + Public.urlParam()['page_index'];

    var $opt = {
        queryParams: {
            'page_type': 2,
            'page_index':Public.urlParam()['page_index']
        }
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

