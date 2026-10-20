


<?php if (!defined('ROOT_PATH')) exit('No Permission');?>

<link rel="stylesheet" href="<?=$this->css('bootstrap-select', true)?>">

<style>
a {
  color: #5264B3;
}
.content-header {
    background: #ffffff;
    margin-bottom: 10px;
    padding: 8px 10px;
}
.content-header .breadcrumb {
    font-size: 16px;
    margin-bottom: 0px;
}
.content-header .breadcrumb strong {
    color: #5264B3;
}

.panel .panel-heading {
  padding-bottom: 0;
}
.nav.nav-tabs>li>a {
  background:#ffffff;
  font-size: 15px;
  padding-top: 0;
  padding-bottom: 10px;
  padding-left: 0;
  padding-right: 0;
  margin-right: 50px;
} 

.nav.nav-tabs>li.active>a {
    border: 0;
    border-bottom: 2px solid #5264B3;
}
.btn {
  margin-bottom: 0 !important;
}
.btn-primary {
    background: #5264B3 !important;
    border-radius: 5px;
}

.btn-default {
    background: #f4f6ff;
    border-radius: 5px;
} 
.btn-defined {
    margin-right: 15px;
    border-top-left-radius: 3px !important; 
    border-top-right-radius: 3px !important; 
    border-bottom-right-radius: 3px !important;
    border-bottom-left-radius: 3px !important;
}
.form-label {
    margin-right: 15px;
}
.input-text {
    width: 200px;
    margin-right: 20px;
    border-color: #F4F6FF;
    border-radius: 5px;
    background: #f4f6ff;
}
.select-text {
    width: 196px !important;
    margin-right: 20px;
    border-color: #F4F6FF;
     border-radius: 5px;
     background: #f4f6ff;
}

#table {
    font-size: 14px;
}
#table thead {
    background: #F4F6FF;
}
.table>thead>tr>td, .table>thead>tr>th {
    border-bottom: 0 !important;
}
.operating {
    padding: 15px 0;
}
.operating a.btn {
     margin: 0 5px;
}
.btn-detail,
.btn-verify,
.btn-close,
.btn-detail,
.btn-delone,
.btn-editone {
    margin: 0 5px;
}
.operating a.btn.disabled {
    filter: alpha(opacity=65);
    -webkit-box-shadow: none;
    box-shadow: none;
    opacity: .65;
    pointer-events: none;
}
.btn-detail.disabled,
.btn-verify.disabled,
.btn-close.disabled,
.btn-detail.disabled,
.btn-delone.disabled,
.btn-editone.disabled {
    filter: alpha(opacity=65);
    -webkit-box-shadow: none;
    box-shadow: none;
    opacity: .65;
    pointer-events: none;
}


</style>
<div class="page-container">
     <div class="main-content">
          <section class="content-header">
            <div class="row">
               <div class="col-sm-4">
                 
                  <ol class="breadcrumb">
                      <li>
                          <a href="javascript:;"><?=__('设置')?></a>
                      </li>
                      <li>
                          <a href="javascript:;"><?=__('消息设置')?></a>
                      </li>
                      <li>
                          <strong><?=__('站内消息')?></strong>
                      </li>
                  </ol>
              </div>
              <div class="col-sm-8">
                  <div class="title-action pull-right">
                    
                  </div>
              </div>
            </div>
            <!-- <div class="col-sm-12">
                <form class="form-inline title-form" id="grid-search-form">
                <div class="form-group">
                    <span id="user_id"></span>
                    <span id="to_user_id"></span>
                    <input type="text" name="message_content" id="message_content" placeholder="消息内容" class="ui-input form-control ui-input-ph">

                    <a class="btn btn-default btn-single" data-color="blue" data-style="slide-left" id="search"><i class="fa fa-search" aria-hidden="true"></i> 查询</a>

                </div>
                <div class="btn-group  pull-right">
                    <a class="btn btn-default btn-single" id="btn-refresh"><i class="fa fa-refresh" aria-hidden="true"></i> <?=__('刷新')?></a>
                    <a class="btn btn-default btn-single" data-toggle="chat"><i class="fa-question"></i></a>
                </div>
                </form>
            </div> -->
          </section>
          
          <div class="content-wrap">
                <div class="panel panel-default panel-intro">

                    <div class="panel-body">
                        <div class="tab-content">
                              <div class="tab-pane active" style="display: block !important;">
                                <table id="table"></table>
                              </div>
                        </div>
                    </div>


              </div>
          </div>
      
    </div>
</div>

<script type="text/javascript">
    var position = 'store_index';
</script>

<script type="text/javascript">
$(function() {
    var $grid = $("#table");
    var $form = $("#manage-form");
    var $handle = $.extend(handle, {
        //修改、新增
        initField: function(rowData) {
            if (rowData.id) {
                $('#message_id').val(rowData.message_id);
                $('#message_parent_id').val(rowData.message_parent_id);
                $('#user_id').val(rowData.user_id);
                $('#user_nickname').val(rowData.user_nickname);
                $('#user_other_id').val(rowData.user_other_id);
                $('#user_other_nickname').val(rowData.user_other_nickname);
                $('#message_title').val(rowData.message_title);
                $('#message_content').val(rowData.message_content);
                $('#message_time').val(rowData.message_time);
                $('#message_is_read').bootstrapSwitch('state', rowData.message_is_read);
                $('#message_is_delete').bootstrapSwitch('state', rowData.message_is_delete);
                $("input[name='message_type'][value='" + rowData.message_type + "']").click();
                $("input[name='message_kind'][value='" + rowData.message_kind + "']").click();

                //$('#' + this.$priKey).attr("readonly", "readonly");
                //$('#' + this.$priKey).addClass('ui-input-dis');
                this.initState();
            } else {
                this.resetForm();
            }

            return this;
        },

        resetForm: function(t) {
            $('#message_id').val('');
            $('#message_parent_id').val('');
            $('#user_id').val('');
            $('#user_nickname').val('');
            $('#user_other_id').val('');
            $('#user_other_nickname').val('');
            $('#message_title').val('');
            $('#message_content').val('');
            $('#message_time').val('');
            $('#message_is_read').bootstrapSwitch('state', 0);
            $('#message_is_delete').bootstrapSwitch('state', 0);
            $("input[name='message_type'][value='2']").click();
            $("input[name='message_kind'][value='1']").click();

            this.initState();

            return this;
        }
       
    });

    var $col_model = [
 {
        field: 'message_id',
        title: __('消息编号'),
        align: 'left',
        sortable:false,
        order:'asc',
        visible:true,
    },{
        field: 'user_id',
        title: __('发送用户'),
        align: 'center',
        sortable:false,
        order:'asc',
        visible:true,
    }, {
        field: 'user_nickname',
        title: __('接收用户'),
        align: 'center',
        sortable:false,
        order:'asc',
        visible:false
    }, {
        field: 'user_other_id',
        title: __('短消息相关用户'),
        align: 'center',
        sortable:false,
        order:'asc',
        visible:true
    },
    {
        field: 'message_title',
        title: __('消息标题'),
        align: 'center',
        width:120,
        sortable:false,
        order:'asc',
        visible:true,
    },
    {
        field: 'message_content',
        title: __('短消息内容'),
        align: 'center',
        sortable:false,
        order:'asc',
        visible:true
    },{
        field: 'message_time',
        title: __('短消息发送时间'),
        align: 'center',
        sortable:false,
        order:'asc',
        visible:true,
       
    },
    {
        field: 'message_is_read',
        title: __('是否读取'),
        align: 'center',
        sortable:false,
        order:'asc',
        visible:true,
        formatter: function(value,row,index) {
            var r = [
                __("未读"),
                __("已读")
            ];
            return r[value];
        }
    },
    {
        field: 'message_is_delete',
        title: __('短消息状态'),
        align: 'center',
        sortable:false,
        order:'asc',
        visible:true,
        formatter: function(value,row,index) {
            var r = [
                __("正常状态"),
                __("删除状态")
            ];
            return r[value];
        }
       
    },
    {
        field: 'message_type',
        title: __('消息内容'),
        align: 'center',
        sortable:false,
        order:'asc',
        visible:true,

       
    },
    {
        field: 'message_kind',
        title: __('消息种类'),
        align: 'center',
        sortable:false,
        order:'asc',
        visible:true,
    
       
    },
    {
        field: 'operate',
        title: __('操作'),
        align: 'center',
        width:200,
        sortable:false,
        order:'asc',
        visible:true
        }
    ];

    $handle.init($grid, $form, 'message_id', 'User_Message', 'sns');
    var t = Public.urlParam()
    var $opt = {};


    if ($grid.length > 0) {
        $handle.initEvent().initDom().initGrid($col_model, $opt).initGridEvent();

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
<!-- <script src="<?=$this->js('controllers/store/store_self')?>"></script> -->


























<script>
$(function() {
    var $grid = $("#grid");
    var $form = $("#manage-form");
    var $handle = $.extend(handle, {
        initDom: function() {
            return this;
        },

        initEvent: function() {
            return this;
        },

        initField: function(rowData) {
            if (rowData.id) {
                $('#message_id').val(rowData.message_id);
                $('#message_parent_id').val(rowData.message_parent_id);
                $('#user_id').val(rowData.user_id);
                $('#user_nickname').val(rowData.user_nickname);
                $('#user_other_id').val(rowData.user_other_id);
                $('#user_other_nickname').val(rowData.user_other_nickname);
                $('#message_title').val(rowData.message_title);
                $('#message_content').val(rowData.message_content);
                $('#message_time').val(rowData.message_time);
                $('#message_is_read').bootstrapSwitch('state', rowData.message_is_read);
                $('#message_is_delete').bootstrapSwitch('state', rowData.message_is_delete);
                $("input[name='message_type'][value='" + rowData.message_type + "']").click();
                $("input[name='message_kind'][value='" + rowData.message_kind + "']").click();

                //$('#' + this.$priKey).attr("readonly", "readonly");
                //$('#' + this.$priKey).addClass('ui-input-dis');
                this.initState();
            } else {
                this.resetForm();
            }

            return this;
        },

        resetForm: function(t) {
            $('#message_id').val('');
            $('#message_parent_id').val('');
            $('#user_id').val('');
            $('#user_nickname').val('');
            $('#user_other_id').val('');
            $('#user_other_nickname').val('');
            $('#message_title').val('');
            $('#message_content').val('');
            $('#message_time').val('');
            $('#message_is_read').bootstrapSwitch('state', 0);
            $('#message_is_delete').bootstrapSwitch('state', 0);
            $("input[name='message_type'][value='2']").click();
            $("input[name='message_kind'][value='1']").click();

            this.initState();

            return this;
        }
    });

    var $col_model = [{
        "name": "operate",
        "label": "操作",
        "width": 80,
        "sortable": false,
        "search": false,
        "resizable": false,
        "frozen": true,
        "fixed": true,
        "hidden": true,
        "align": "center",
        "title": false
    }, {
        "name": "message_id",
        "index": "message_id",
        "label": "消息编号",
        "classes": "ui-ellipsis",
        "align": "center",
        "title": false,
        "fixed": true,
        "width": 60
    }, {
        "name": "message_parent_id",
        "index": "message_parent_id",
        "label": "回复短消息message_id",
        "classes": "ui-ellipsis",
        "align": "center",
        "title": false,
        "fixed": true,
        "hidden": true,
        "width": 60
    }, {
        "name": "user_id",
        "index": "user_id",
        "label": "发送用户",
        "classes": "ui-ellipsis",
        "align": "center",
        "title": false,
        "fixed": true,
        "hidden": true,
        "width": 60
    }, {
        "name": "user_nickname",
        "index": "user_nickname",
        "label": "接收用户",
        "classes": "ui-ellipsis",
        "align": "center",
        "title": false,
        "width": 100
    }, {
        "name": "user_other_id",
        "index": "user_other_id",
        "label": "短消相关用户",
        "classes": "ui-ellipsis",
        "align": "center",
        "title": false,
        "fixed": true,
        "hidden": true,
        "width": 60
    }, {
        "name": "user_other_nickname",
        "index": "user_other_nickname",
        "label": "短消相关用户",
        "classes": "ui-ellipsis",
        "align": "center",
        "title": false,
        "width": 100
    }, {
        "name": "message_title",
        "index": "message_title",
        "label": "消息标题",
        "classes": "ui-ellipsis",
        "align": "center",
        "title": false,
        "hidden": true,
        "width": 100
    }, {
        "name": "message_content",
        "index": "message_content",
        "label": "短消息内容",
        "classes": "ui-ellipsis",
        "align": "center",
        "title": false,
        "width": 200
    }, {
        "name": "message_time",
        "index": "message_time",
        "label": "短消息发送时间",
        "classes": "ui-ellipsis",
        "align": "center",
        "title": false,
        "fixed": true,
        "width": 160
    }, {
        "name": "message_is_read",
        "index": "message_is_read",
        "label": "是否读取",
        "classes": "ui-ellipsis",
        "align": "center",
        "title": false,
        "fixed": true,
        "width": 60,
        "formatter": function(val, opt, row) {
            var r = [
                "未读",
                "已读"
            ];
            return r[val];
        }
    }, {
        "name": "message_is_delete",
        "index": "message_is_delete",
        "label": "短消息状态",
        "classes": "ui-ellipsis",
        "align": "center",
        "title": false,
        "fixed": true,
        "hidden": true,
        "width": 60,
        "formatter": function(val, opt, row) {
            var r = [
                "正常状态",
                "删除状态"
            ];
            return r[val];
        }
    }, {
        "name": "message_type",
        "index": "message_type",
        "label": "消息类型",
        "classes": "ui-ellipsis",
        "align": "center",
        "title": false,
        "fixed": true,
        "width": 60,
        "formatter": function(val, opt, row) {
            var r = {
                "1": "系统消息",
                "2": "用户消息",
                "3": "私信"
            };
            return r[val];
        }
    }, {
        "name": "message_kind",
        "index": "message_kind",
        "label": "消息种类",
        "classes": "ui-ellipsis",
        "align": "center",
        "title": false,
        "fixed": true,
        "hidden": true,
        "width": 60,
        "formatter": function(val, opt, row) {
            var r = {
                "1": "发送消息",
                "2": "接收消息"
            };
            return r[val];
        }
    }];

    $handle.init($grid, $form, 'message_id', 'User_Message', 'sns');

    var $opt = {};

    if ($grid.length > 0) {
        $handle.initDom().initGrid($col_model, $opt).initGridEvent();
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