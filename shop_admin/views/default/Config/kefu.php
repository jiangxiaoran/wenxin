<link rel="stylesheet" href="<?=$this->css('plugins/icheck/skins/all', true)?>">
<link rel="stylesheet" href="<?=$this->css('plugins/zTree/css/zTreeStyle/zTreeStyle', true)?>">

<div class="page-container">
    <div class="main-content">
        <section class="content-header">
            <div class="row">
                <div class="col-sm-8">
                    <ol class="breadcrumb">
                        <li>
                            <a href="javascript:;"><?=__('设置')?></a>
                        </li>
                        <li>
                            <strong> <?=__('客服设置')?></strong>
                        </li>
                    </ol>
                </div>
            </div>
        </section>
        <!-- 公共头部结束 -->
        <div class="panel panel-default">
            <div class="panel-heading">
                <div id="toolbar" class="toolbar pull-right" style="position: relative;bottom: 5px">
                    <a href="javascript:;" id="btn-add" class="btn btn-default" data-w="500" data-h="200">
                        <i class="fa fa-plus" aria-hidden="true"></i>
                    </a>
                </div>

            </div>
            <div class="panel-body">
                <form method="post" enctype="multipart/form-data" id="setting-form" name="setting-form"
                      class="form-horizontal">
                    <input type="hidden" name="config_type[]" value="kefu"/>

                    <div class="form-group">

                        <table id="table"></table>
                    </div>
                    
                    <div class="form-group">
                        <a type="submit"
                           class="btn btn-primary btn-single btn-block"
                           id="submit-btn">

                            <span><?=__('修改')?></span>
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>


<div id="dialog" style="display: none;">
    <div class="manage-edit-box">
        <div class="box-main">
            <form method="post" enctype="multipart/form-data" id="manage-form" name="manage-form">
                <div class="form-section">
                    <label class="input-label" for="user_account"><?=__('用户名')?></label>
                    <input type="text" class="form-control" name="user_account" id="user_account"  placeholder="<?=__('用户名')?>" autocomplete="off" />
                </div>
            </form>
        </div>
    </div>
</div>



<script type="text/javascript">
    var  custom_service_data = <?=encode_json($data['custom_service']['config_value'])?> ? <?=encode_json($data['custom_service']['config_value'])?> : [];
</script>
<script type="text/javascript" src="<?=$this->js('controllers/config')?>" charset="utf-8"></script>
<script type="text/javascript">
    //搜索默认次
    $(function ()
    {
        var curIndex = custom_service_data.length;
        var itemHandle = {
            del: function (t)
            {
                $.dialog.confirm(__("请确认是否删除？"), function ()
                {
                    parent.parent.Public.tips({content: __("属性删除成功！")});

                    var rowData = $('#table').bootstrapTable('getData')[t];
                    console.log( rowData );

                    $('#table').bootstrapTable('remove', {
                        field: 'index',
                        values: [t]
                    });


                    //$('#table').find('[data-index="'+ t +'"]').remove();

                })
            },
            //修改、新增
            operate: function(oper, row_id,e) {

                if (oper == 'edit'){
                    var title = __('编辑');
                    var data = {
                        oper: oper,
                        rowId: row_id,
                        rowData:  $('#table').bootstrapTable('getData')[row_id],
                        callback: this.callback
                    };

                }
                else
                {
                    var title = __('添加');
                    var data = {
                        oper: oper,
                        rowId: row_id,
                        callback: this.callback
                    };
                }

                $.dialog({
                    title: title,
                    content: 'url:' + SYS.CONFIG.index_url + '?ctl=Config&met=kefuManage',
                    data: data,
                    width: 500,
                    height: 200,
                    max: false,
                    min: false,
                    cache: false,
                    lock: true,
                    ok: function () {
                        var e = this.content,
                            o = e.oper,
                            d = e.formData(),
                            i = e.rowId;
                        if( 'edit' == o ){
                            $('table').bootstrapTable('updateRow',{
                                    index:i,
                                    row:d
                                }
                            );
                        } else {
                            curIndex++;
                            d.index = curIndex;
                            $('table').bootstrapTable('insertRow',{
                                    index:0,
                                    row:d
                                }
                            );
                        }

                    },
                    cancel: function () {    //   点击取消执行的回掉操作
                        return !0
                    }
                });
            },


            //操作项格式化，适用于有“修改、删除”操作的表格
            operFormatter: function (val, row, index )
            {
                var html_con = '<div style="padding:0" class="operating" data-id="' + index + '"><a href="javascript:;" class="btn-delone" data-toggle="tooltip" title="' + __('删除') + '" data-original-title="' + __('删除') + '">' + __('删除') + '</a></div>';

                return html_con;
            },

            callback:function(){

            }
        };


        function initGrid()
        {

            var colModel = [{
                field: "index",
                title: "index",
                classes: "",
                align: "center",
                visible: false
            },{
                field: "user_id",
                title: __("用户ID"),
                classes: "",
                align: "center",
                visible: true
            },{
                field: "user_account",
                title: __("用户名"),
                classes: "",
                align: "center",
                visible: true
            }, {
                field: "operate",
                title: __("操作"),
                align: "center",
                visible: true,
                formatter: itemHandle.operFormatter
            }];

            for( var i = 0; i < custom_service_data.length; i++ ){
                custom_service_data[i].index = i;
            }

            $('#table').bootstrapTable({
                data:custom_service_data,
                columns:colModel,
                sidePagination: 'client',
                uniqueId:'index',
                idField:'index',

            });
            $('#table').bootstrapTable('hideLoading');

        }
        initGrid();
        $('#table').on("click", ".operating .btn-delone", function (t)
        {
            t.preventDefault();
            var e = $(this).parent().data("id");
            itemHandle.del(e)
        });

        $('#table').on("click", ".operating .btn-editone", function (t)
        {
            t.preventDefault();
            var e = $(this).parent().data("id");
            itemHandle.operate('edit',e,t);
        });

        $('#btn-add').click(function( t ){
            t.preventDefault();
            itemHandle.operate('add',null,t)
        })

        if ($('#setting-form').length > 0)
        {
            $('#setting-form').on("click", "a#submit-btn", function (e)
            {
                $.dialog.confirm(__('修改立马生效,是否继续？'), function ()
                    {
                        var por = $('#table').bootstrapTable('getData');
                        var default_kefu_rows = {};

                        $.each(por,function(name, value){
                            var array = {};
                            array['user_id'] = value.user_id;
                            array['user_account'] = value.user_account;
                            //array['user_account_id']  = $(value.operate).data('id');
                            default_kefu_rows[name] = array;
                        });

                        var params = {
                            "config_type[]": 'kefu',
                            "kefu[custom_service]": default_kefu_rows,
                        };

                        Public.ajaxPost(SYS.CONFIG.index_url + '?ctl=Config&met=edit&typ=json', params, function (data)
                        {
                            if (data.status == 200)
                            {
                                parent.Public.tips({content: __('修改操作成功！')});
                            }
                            else
                            {
                                parent.Public.tips({type: 1, content: data.msg || __('操作无法成功，请稍后重试！')});
                            }
                        });
                    },
                    function ()
                    {
                    });
            });
        }
    });
</script>