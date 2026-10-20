$(function() {
    var $grid = $("#table");
    var $form = $("#manage-form");
    if ($('#distributor_level_id').length > 0)
    {
        var distributorGradeCombo = Business.categoryCombo($('#distributor_level_id'), {
            editable: false,
            extraListHtml: '',
            width: $('.form-section').width(),
            addOptions: {
                text: __('请选择分销商等级'),
                value: -1,
            },
            callback: {
                onChange: function(data){
                    distributor_level_id = this.getValue();
                },
            },
            defaultSelected: 0,
            trigger: true
        }, 'distributor_level_id');

    }


    var $handle = $.extend(handle, {
        //操作项格式化，适用于有“修改、删除”操作的表格
        operFormatter : function (val, row, index)
        {
           
            var cls = '';

            if(row.distributor_enable != 0 )
            {
                cls = 'disabled';
            }

            var html_con = '<div class="operating" data-id="' + row.id + '"><a class="btn-grade" href="javascript:;" data-toggle="tooltip" title="' + __('等级') + '" data-original-title="' + __('等级') + '">' + __('等级') + '</a><a class="btn-verify ' + cls + '" href="javascript:;" data-toggle="tooltip" title="' + __('审核') + '" data-original-title="' + __('审核') + '">' + __('审核') + '</a><a href="javascript:;" class="btn-delone" data-toggle="tooltip" title="' + __('删除') + '" data-original-title="' + __('删除') + '">' + __('删除') + '</a></div>';

            return html_con;
        },

        initDom: function() {
            return this;
        },

        initGridEvent: function() {
            $grid.on("click", '.operating .data-field,  .btn-grade', function(e)
            {
                e.preventDefault();
                var id = $(this).parent().data('id');
                var url =  SYS.CONFIG.index_url + '?&mdu=seller&ctl=Supplier_Base&met=grade&typ=e&shop_distributor_id='+id;
                var title = __('分销商等级');
                var callback = $handle.distributorGrade; //回掉函数名
               

                $.dialog({
                    width: 450,
                    height: 300,
                    title: title, //  弹窗的标题
                    content: "url:" + url,  //  弹出窗口的URL设置
                    data: {selectList: e, isFilter: !0, isDelete: 2},
                    ok: function () {
                         var e = this.content;
                         
                        if (callback && "function" == typeof callback) {
                            callback(id,e.distributor_level_id);
                            history.go(0);
                        }
                    },
                    cancel: function () {    //   点击取消执行的回掉操作
                        return !0
                    }
                });
            });

            $grid.on('click', '.operating .btn-verify:not(.disabled)', function(e) {
                e.preventDefault();

                var id = $(this).parent().data('id');
                var url =  SYS.CONFIG.index_url + '?&mdu=seller&ctl=Supplier_Base&met=verify&typ=e&shop_distributor_id='+id;
                var title = __('申请审核');
                var callback = $handle.distributorVerify; //回掉函数名

                $.dialog({
                    width: 450,
                    height: 300,
                    title: title, //  弹窗的标题
                    content: "url:" + url,  //  弹出窗口的URL设置
                    data: {selectList: e, isFilter: !0, isDelete: 2},
                    ok: function () {
                        var e = this.content;

                        if (callback && "function" == typeof callback) {
                            callback(id,e.distributor_enable, __('通过'));
                        }
                    },
                    cancel: function () {    //   点击取消执行的回掉操作
                        return !0
                    }
                });
            });

            return this;
        },
        distributorVerify: function (store_distributor_id,distributor_enable,store_distributor_reason) {
            var url = sprintf("%s?&mdu=%s&ctl=%s&met=%s&typ=json", SYS.CONFIG.index_url,'seller','Supplier_Base', 'distributorVerify');
            Public.ajaxPost(url, {store_distributor_id:store_distributor_id,distributor_enable:distributor_enable,store_distributor_reason:store_distributor_reason}, function (res)
            {
                if (res && res.status == 200)
                {
                    Public.tips({content: res.msg});
                }
                else
                {
                    Public.tips({type: 1, content: data.msg});
                }
            });
        },
        distributorGrade: function (store_distributor_id,distributor_level_id) {
           
            var url = sprintf("%s?&mdu=%s&ctl=%s&met=%s&typ=json", SYS.CONFIG.index_url,'seller','Supplier_Base', 'distributorGrade');
            Public.ajaxPost(url, {store_distributor_id:store_distributor_id,distributor_level_id:distributor_level_id }, function (res)
            {
                if (res && res.status == 200)
                {
                    Public.tips({content: data.msg});
                }
                else
                {
                    Public.tips({type: 1, content: data.msg});
                }
            });
        },
        initField: function(rowData) {
            if (rowData.id) {
                $("input[name='service_type_id'][value='" + rowData.service_type_id + "']").click();
                $("input[name='return_state_id'][value='" + rowData.return_state_id + "']").click();
                $('#return_flag').bootstrapSwitch('state', rowData.return_flag);
                $("input[name='return_type'][value='" + rowData.return_type + "']").click();
                this.initState();
            } else {
                this.resetForm();
            }
            return this;
        },

        resetForm: function(t) {
            $('#return_id').val('');
            $("input[name='service_type_id'][value='2']").click();
            $("input[name='plantform_return_state_id'][value='3180']").click();
            $("input[name='return_state_id'][value='3190']").click();
            $('#return_flag').bootstrapSwitch('state', 2);
            this.initState();

            return this;
        }
    });

    {
        var $col_model = [{
            field: "user_name",
            title: __("用户名"),
            classes: "",
            align: "center",
            visible: true
        }, {
            field: "distributor_name",
            title: __("店铺名称"),
            classes: "",
            align: "center",
            visible: true
        },{
            field: "distributor_level_name",
            title: __("批发商等级"),
            classes: "",
            align: "center",
            visible: true
        },{
            field: "distributor_level_discount_rate",
            title: __("批发商折扣"),
            classes: "",
            align: "center",
            visible: true
        }, {
            field: "store_distributor_time",
            title: __("添加时间"),
            classes: "",
            align: "center",
            visible: true
        }, {
            field: "distributor_enable",
            title: __("状态"),
            classes: "",
            align: "center",
            visible: true,
            formatter: function( val, row, index ){
                var status = {
                    '0' : __('等待审核'),
                    '1' : __('审核通过'),
                    '2' : __('审核失败')
                };

                return status[val];
            }
        },{
            field: "operate",
            title: __("操作"),
            align: "center",
            visible: true,
            width:120,
            formatter: $handle.operFormatter
        }];
    }

    $handle.init($grid, $form, 'store_distributor_id', 'Supplier_Base', 'seller');
    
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