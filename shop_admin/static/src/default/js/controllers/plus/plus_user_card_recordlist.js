/**
 * Created by Y.fs on 2018/6/25.
 */
$(function() {
    var $grid = $("#table");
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
                $('#id').val(rowData.id);
                $('#card_name').val(rowData.card_name);
                $('#user_name').val(rowData.user_name);
                $('#user_account').val(rowData.user_account);
                $('#card_duration').val(rowData.card_duration);
                $('#status').val(rowData.status);
                $('#pay_time').val(rowData.pay_time);
                //$('#' + this.$priKey).attr("readonly", "readonly");
                //$('#' + this.$priKey).addClass('ui-input-dis');
                this.initState();
            } else {
                this.resetForm();
            }

            return this;
        },
        resetForm: function(t) {
            $('#id').val('');
            $('#card_name').val('');
            $('#user_name').val('');
            $('#user_account').val('');
            $('#card_duration').val('');
            $('#status').val('');
            $('#pay_time').val('');
            this.initState();

            return this;
        }
    });

    var $col_model = [
        {
            field: 'card_name',
            title: __('pluscard名称'),
            align: 'center',
            visible:true
        },{
            field: 'card_price',
            title: __('pluscard价格'),
            align: 'center',
            visible:true
        },{
            field: 'start_time',
            title: __('开始时间'),
            align: 'center',
            visible:true
        },{
            field: 'end_time',
            title: __('结束时间'),
            align: 'center',
            visible:true
        },{
            field: 'status',
            title: __('状态'),
            align: 'center',
            visible:true,
            formatter: function(val, row, index) {
                var r = {
                    '0': __('取消'),
                    '1': __('待付款'),
                    '2': __('已经付款'),
                };
                return r[val];
            }
        },{
            field: 'card_note',
            title: __('备注'),
            align: 'center',
            visible:true
        }];

    var user_id=$("#user_id").val();

    $handle.init($grid, $form, 'id', 'Plus_Base', '');
    $handle.$url.lists =  $handle.ctl + '&met=historyLists&typ=json&user_id='+user_id;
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