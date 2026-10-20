<?php if (!defined('ROOT_PATH')) exit('No Permission');?>

<link rel="stylesheet" href="<?=$this->css('bootstrap-select', true)?>">
<link rel="stylesheet" href="<?=$this->css('plugins/citypicker/css/city-picker', true)?>">
<div class='page-container'>
    <div class='main-content'>
        <section class='content-header'>
            <div class='row'>
                <div class='col-sm-8'>

                    <ol class='breadcrumb'>
                        <li>
                            <a href='javascript:;'><?=__('问卷调查')?></a>
                        </li>
                        <li>
                            <strong><?=__('题库管理')?></strong>
                        </li>
                    </ol>
                </div>
                <div class='col-sm-4'>
                    <div class='title-action pull-right'>
                        <a class="btn btn-default btn-primary btn-defined" id="btn-add" data-id="btn-add"><?=__('新增')?></a>
                        <a class="btn btn-default btn-primary btn-defined" id="btn-rule" data-id="btn-rule"><?=__('考题设置')?></a>
                    </div>
                </div>
            </div>

        </section>
        <div class='content-wrap'>
            <div class='panel panel-default panel-intro pt-0'>

                <div class='panel-body '>
                    <div class='tab-content'>
                        <div class='tab-pane active' id="tab-all-content">
                            <form class='form-inline title-form search-form'>
                                <div class="row mt-10">
                                    <div class="col-sm-12">

<!--                                        <div class='form-group'>-->
<!--                                            <label class='form-label' >--><?//=__('时间筛选')?><!--:</label>-->
<!--                                            <input type='text' class='form-control input-text' id="start_datetime" name='start_datetime' placeholder='' style="margin-right: 0">-->
<!--                                            <span class="wavy-line">~</span>-->
<!--                                            <input type='text' class='form-control input-text' id="end_datetime" name='end_datetime' placeholder=''>-->
<!--                                        </div>-->

                                            <div class='form-group'>
                                                <label class='form-label'  for='exam_title'><?=__('标题')?>:</label>
                                                <input type='text' class='form-control input-text' id="exam_title" name='exam_title' placeholder=''>
                                            </div>

                                        <div class='form-group '>
                                            <label class='form-label' for='exam_state'><?=__('状态')?>:</label>
                                            <select class='selectpicker select-text' name="exam_state" id="exam_state">
                                                <option value='' selected><?=__('全部状态')?></option>
                                                <option value='1'><?=__('启用')?></option>
                                                <option value='2'><?=__('禁用')?></option>
                                            </select>
                                        </div>

                                        <div class="btn-group pull-right">
                                            <div class="toolbar">

                                                <a class="btn btn-default btn-primary btn-defined" id="btn-search" data-id="btn-search"><?=__('查询')?></a>
                                                <a class="btn btn-default btn-single" id="btn-refresh"><i class="fa fa-refresh" aria-hidden="true"></i> <?=__('刷新')?></a>
                                                <a class="btn btn-default btn-single hide" data-toggle="chat"><i class="fa-question"></i></a>
                                            </div>
                                        </div>

                                    </div>


                                </div>

                            </form>
                        </div>

                        <div class='tab-pane active' style='display: block !important;'>
                            <table id='table' class="text-nowrap"></table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<script src="<?=$this->js('bootstrap-select', true)?>"></script>
<script src="<?=$this->js('bootstrap-select-zh_CN', true)?>"></script>
<script type="text/javascript">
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
            operate: function(e, t, i) {

                var _thisCtl = SYS.CONFIG.index_url + '?ctl=Exam_Base&typ=e';


                var n = this.$url.manage;
                var a = 700,
                    s = this.$h;

                if ('add' == e) {
                    var a = 1000,
                        s = 1000;

                    var r = __('新增');
                    if (t) {
                        var o = {
                            oper: e,
                            rowId: t,
                            rowData: this.getRowData(t),
                            callback: this.callback.bind(this)
                        };
                        n = n + '&' + this.$priKey + '=' + o.rowData[this.$priKey];
                    } else var o = {
                        oper: e,
                        callback: this.callbackAccess
                    };
                } else if ('operate' == e) {
                    var r = __('操作');
                    if (t) {
                        var o = {
                            oper: e,
                            rowId: t,
                            rowData: this.getRowData(t),
                            callback: this.callback.bind(this)
                        };
                        n = n + '&' + this.$priKey + '=' + o.rowData[this.$priKey];
                    } else var o = {
                        oper: e,
                        callback: this.callback.bind(this)
                    };
                    n = this.$url.operate;
                } else if ('detail' == e) {

                    var r = __('详情');
                    if (t) {
                        var o = {
                            oper: e,
                            rowId: t,
                            rowData: this.getRowData(t),
                            callback: this.callback.bind(this)
                        };

                        n = n + '&' + this.$priKey + '=' + o.rowData[this.$priKey];
                    } else var o = {
                        oper: e,
                        callback: this.callback.bind(this)
                    };
                    this.$url.detail = SYS.CONFIG.index_url + '?ctl=Base_School&met=recruitDetail&typ=e';

                    n = this.$url.detail;
                } else if('verifty' == e){

                    var r = __('审核');
                    if (t) {
                        var o = {
                            oper: e,
                            rowId: t,
                            rowData: this.getRowData(t),
                            callback: this.callback.bind(this)
                        };

                        n = n + '&' + this.$priKey + '=' + o.rowData[this.$priKey];
                    } else var o = {
                        oper: e,
                        callback: this.callback.bind(this)
                    };

                    n = SYS.CONFIG.index_url + '?ctl=Base_School&met=recruitVerifty&typ=e';

                    o.dialogData = this.$dialogData, $(i.target).data('title') && (r = $(i.target).data('title')), $(i.target).data('w') && (a = $(i.target).data('w')), $(i.target).data('h') && (s = $(i.target).data('h')),$.dialog({
                        title: r,
                        content: 'url:' + n,
                        data: o,
                        width: 500,
                        height: 300,
                        max: !0,
                        min: !1,
                        cache: !1,
                        lock: !0
                    });
                    return false;

                }else {
                    var a = 1000,
                        s = 1000;

                    var r = __('编辑'),
                        o = {
                            oper: e,
                            rowId: t,
                            rowData: this.getRowData(t),
                            callback: this.callback.bind(this)
                        };

                    n = n + '&' + this.$priKey + '=' + o.rowData[this.$priKey];

                }


                o.dialogData = this.$dialogData, $(i.target).data('title') && (r = $(i.target).data('title')), $(i.target).data('w') && (a = $(i.target).data('w')), $(i.target).data('h') && (s = $(i.target).data('h')),$.dialog({
                    title: r,
                    content: 'url:' + n,
                    data: o,
                    // width: a,
                    // height: s,
                    width: 1000,
                    height: 700,
                    max: !0,
                    min: !1,
                    cache: !1,
                    lock: !0
                });
            },
            operFormatter : function (val, row, index)
            {
                var html_con = '<div class="operating" data-id="' + row.id + '">' +
                    '<a href="javascript:;" class="btn-edit" data-toggle="' + __('编辑') + '" title="' + __('编辑') + '">' + __('编辑') + '</a>' +
                    '<a href="javascript:;" class="btn-remove" data-toggle="' + __('删除') + '" title="' + __('删除') + '">' + __('删除') + '</a>' +
                    '</div>';
                return html_con;
            },


            initEvent: function() {

                //新增
                $('#btn-add').on('click', function (e)
                {
                    e.preventDefault();
                    $handle.operate('add', null, e);
                });

                //详情
                $(document).on('click', '.btn-edit', function (e) {
                    var _this = $(this);
                    var id = _this.parent().data('id');
                    e.preventDefault();
                    $handle.operate('edit', id, e);
                });


                //刷新
                $('#btn-refresh').on('click', function (e)
                {
                    e.preventDefault();
                    $handle.refreshGrid({});;
                });

                $('#btn-search').on('click', function(e) {
                    e.preventDefault();
                    var form = $(this).parents('form');
                    var queryConditions = form.serializeJSON();
                    var param = {query:queryConditions};

                    $handle.refreshGrid(param);
                });

                return this;
            },
            initGridEvent:function () {
                var $grid = this.$grid;
                var $handle = this;



                //考题设置
                $(document).on('click', '#btn-rule', function () {

                    var obj = $(this);
                    var title = __('考题设置');
                    var url = SYS.CONFIG.index_url + '?ctl=Exam_Base&met=rule&typ=e';

                    parent.tab.addTabItem({
                        tabid: 'exam-set-rule',
                        text : title,
                        url  : url
                    });
                });


                var e = this.$grid,
                    t = this;

                //删除
                e.on('click', '.operating .btn-remove', function(e) {
                    e.preventDefault();
                    var i = $(this).parent().data('id');
                    t.del(i + '',e);
                });

                return this;
            },
            del: function(e) {
                var t = this;
                $.dialog.confirm(__('删除后不可恢复，确认要删除吗？'), function() {
                    var i = {};
                    var utl = SYS.CONFIG.index_url + '?ctl=Exam_Base&met=remove&typ=json';

                    i[t.$priKey] = e, Public.ajaxPost(utl, i, function(i) {

                        if (i && 200 == i.status) {
                            var n = i.data[t.$priKey] || [];

                            e.toString().split(',').length === n.length ? parent.Public.tips({
                                content: sprintf(__('success'), n.length)
                            }) : parent.Public.tips({
                                content:  __('删除成功！')
                            });

                            t.$grid.bootstrapTable("remove",{field:t.$priKey,values:n});
                             window.location.reload();

                        } else parent.Public.tips({
                            type: 1,
                            content: __('failure') + i.msg
                        });
                    });
                });
            },
            initField: function(rowData) {
                if (rowData.id) {
                    $('#exam_id').val(rowData.exam_id);
                    $('#exam_title').val(rowData.exam_title);
                    $('#exam_type').val(rowData.exam_type);
                    $('#exam_state').val(rowData.exam_state);



                    this.initState();
                } else {
                    this.resetForm();
                }

                return this;
            },
            initDom:function(){
                $("#start_datetime").datetimepicker();
                $("#end_datetime").datetimepicker();

                return this;
            },
            resetForm: function(t) {
                $('#exam_id').val('');
                $('#exam_title').val('');
                $('#exam_type').val('');
                $('#exam_state').val('');
                this.initState();

                return this;
            }
        });

        var $col_model = [
            {
                field: "exam_id",
                title: __("题目ID"),
                classes: "",
                align: "center",
                visible: true
            },
            {
                field: "exam_title",
                title: __("标题"),
                classes: "",
                align: "center",
                visible: true
            },{
                field: "exam_type",
                title: __("类型"),
                classes: "",
                align: "center",
                visible: true,
                formatter: function(val, row, index) {
                    var r = {
                        "1": __("单选"),
                        "2": __("多选"),
                        "3": __("问答"),
                    };
                    return r[val];
                }
            }
            // , {
            //     field: "exam_state",
            //     title: __("状态"),
            //     classes: "",
            //     align: "center",
            //     visible: true,
            //     formatter: function(val, row, index) {
            //         var r = {
            //             "1": __("启用"),
            //             "2": __("禁用")
            //         };
            //         return r[val];
            //     }
            // }
            // , {
            //     field: "exam_save_time",
            //     title: __("保存时间"),
            //     classes: "",
            //     align: "center",
            //     visible: true
            // }
            ,{
                field: 'operate',
                title:__('操作'),
                align: 'center',
                visible:true,
                width: 120,
                formatter: $handle.operFormatter

            }
        ];

        $handle.init($grid, $form, 'exam_id', 'Exam_Base', '');

        $handle.$url.lists = SYS.CONFIG.index_url + '?ctl=Exam_Base&met=lists&typ=json';


        var $opt = {
            // toolbar: '#toolbar',
            // toolbarAlign: 'right',
            queryParams: function(params) {
                var serachParam = $('#search-form').serializeJSON();
                return $.extend({},{
                    rows:params.pageSize,
                    page:params.pageNumber,
                    sidx:params.sortName,
                    sord:params.sortOrder,
                } ,serachParam);
            },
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



