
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
                    <button type="button" class="btn btn-default" id="btn-add" data-w="500" data-h="200"><i class="fa fa-plus-circle" aria-hidden="true" data-w="500" data-h="200"></i> <?=__('新增')?></button>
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
        //操作项格式化，适用于有“修改、删除”操作的表格
        operFormatter : function (val, row, index)
        {
            var cls = '';

            if(row.page_buildin == 1){

                cls = 'disabled';
            }
            var html_con = '<div class="operating" data-id="' + row.id + '"><a href = "javascript:;" class="btn-viewone" title="装修">装修</a><a href = "javascript:;" class="btn-editone" title="修改"  data-w="500" data-h="200">修改</a><a href = "javascript:;" class="btn-delone '+ cls +'" title="' + __('删除') + '">' + __('删除') + '</a></div>';
            return html_con;
        },

        enableFormatter: function(e, t, i, f ) {
           var r = {
                "0": '<span class="set-state label label-default" data-name="enabled" data-state="1" data-id="' + t.id + '">已禁用</span>',
                "1": '<span class="set-state label label-success" data-name="enabled" data-state="0" data-id="' + t.id + '">已启用</span>',

            };
            return r[e];
        },

        //修改状态
        setEnable: function (id,is_enable)
        {
            var send_data =  {}
            send_data['enabled']     = Number(is_enable);
            send_data['id']         = id;

            $.dialog.confirm(__('请确认是否更改状态？'), function ()
            {
                Public.ajaxPost(SYS.CONFIG.index_url + '?&ctl=Page_Diy&met=editEnable&typ=json', send_data, function (data)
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
                var url = SYS.CONFIG.index_url + '?ctl=Page_Diy&met=diy&id=' + i;
                window.open(url)
            });

            return this;
        },
        initField: function(rowData) {
            if (rowData.id) {
                $('#id').val(rowData.id);
                $('#name').val(rowData.name);
                $('#type').val(rowData.type);
            }else{
                $('#type').val(Public.urlParam()['type']);
            }
            return this;
        },
        resetForm: function(t) {
            $('#id').val('');
            $('#name').val('');
            return this;
        }
    });

    var $col_model = [{
        field: "id",
        title: __("页面ID"),
        classes: "",
        align: "left",
        visible: true
    }, {
        field: "name",
        title: __("页面名称"),
        classes: "",
        align: "center",
        visible: true
    },{
        field: "url",
        title: __("页面地址"),
        classes: "",
        align: "center",
        visible: Public.urlParam()['type'] == 3 ? true : false,
        formatter: function (val, row, index){
            return "<a href='" + SYS.CONFIG.base_url + "?ctl=Page&met=get&page_id=" + row.id +"' target='_blank'>" + SYS.CONFIG.base_url + "?ctl=Page&met=get&page_id=" + row.id + "</a>";
        }
    }, {
        field: "enabled",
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

    $handle.init($grid, $form, 'id', 'Page_Diy', '');
    $handle.$url.manage += '&type=' + Public.urlParam()['type'];

    var $opt = {
        queryParams: {
            'type': Public.urlParam()['type']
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

