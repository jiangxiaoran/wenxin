$(function() {
    var $grid = $("#table");
    var $form = $("#manage-form");
    var $handle = $.extend(handle, {

        operFormatter : function (val, row, index)
        {

            var cls = '';
            if(position == 'seller')
            {
                var html_con = '<div class="operating" data-id="' + row.id + '"><span class="ui-icon ui-icon-trash" title="' + __('退出') + '"></div>';
            }
            else
            {

                if(row.contract_state == 9)
                {
                    cls = 'disabled';
                }

                var html_con = '<div class="operating" data-id="' + row.id + '"><span class="ui-icon ui-icon-circle-check ' + cls + '" title="' + __('通过审核') + '"> </div>';
            }

            return html_con;
        },


        initDom: function() {
            return this;
        },

        initEvent: function() {

            var $grid = this.$grid;
            var $handle = this;


            $grid.on('click', '.operating .ui-icon-circle-check:not(.disabled)', function(e) {
                e.preventDefault();

                var id = $(this).parent().data('id');


                $handle.setStatus(id, 'contract_state', 9);

            });

            return this;
        },


        initField: function(rowData) {
            if (rowData.id) {
                $('#contract_id').val(rowData.contract_id);
                $('#contract_type_id').val(rowData.contract_type_id);
                $('#contract_type_name').val(rowData.contract_type_name);
                $('#store_id').val(rowData.store_id);
                $('#store_name').val(rowData.store_name);
                $("input[name='contract_state'][value='" + rowData.contract_state + "']").click();
                $('#contract_use_state').bootstrapSwitch('state', rowData.contract_use_state);
                $('#contract_deposit').val(rowData.contract_deposit);

                //$('#' + this.$priKey).attr("readonly", "readonly");
                //$('#' + this.$priKey).addClass('ui-input-dis');
                this.initState();
            } else {
                this.resetForm();
            }

            return this;
        },

        resetForm: function(t) {
            $('#contract_id').val('');
            $('#contract_type_id').val('');
            $('#contract_type_name').val('');
            $('#store_id').val('');
            $('#store_name').val('');
            $("input[name='contract_state'][value='0']").click();
            $('#contract_use_state').bootstrapSwitch('state', 2);
            $('#contract_deposit').val('');

            this.initState();

            return this;
        }
    });

    var $col_model = [];

    if(position == 'seller')
    {



       $col_model = [{
            field: "operate",
            title: __("操作"),
            align: "center",
            visible: true,
            formatter: $handle.operFormatter
        },  {
            field: "contract_type_name",
            title: __("服务类别名称"),
            classes: "",
            align: "center",
            visible: true
        },  {
            field: "contract_state",
            title: "申请状态",
            classes: "",
            align: "center",
            visible: true,
            formatter: function(val, row, index) {
                var r = {
                    "1": __("申请加入"),
                    "2": __("申请退出"),
                    "9": __("通过")
                };
                return r[val];
            }
        }, {
            field: "contract_use_state",
            title: __("加入状态"),
            classes: "",
            align: "center",
            visible: true,
            formatter: function(val, row, index) {
                var r = {
                    "0": __("申请中"),
                    "1": __("已加入"),
                    "2": __("已退出")
                };
                return r[val];
            }
        }, {
            field: "contract_deposit",
            title: __("保障金余额"),
            classes: "",
            align: "center",
            visible: true
        }];

    }
    else
    {
       $col_model = [ /*{
           field: "operate",
           title: "操作",
           "width": 80,
           "sortable": false,
           "search": false,
           "resizable": false,
           "frozen": true,
           "fixed": true,
           "align": "center",
           "title": false,
           formatter: $handle.operFormatter
       }, */{
            field: "contract_type_name",
            title: __("服务类别名称"),
            classes: "",
            align: "center",
            visible: true
        }, {
            field: "store_id",
            title: __("店铺编号"),
            classes: "",
            align: "center",
            visible: true
        }, {
            field: "store_name",
            title: __("商铺名称"),
            classes: "",
            align: "center",
            visible: true
        }, {
            field: "contract_state",
            title: __("申请状态"),
            classes: "",
            align: "center",
            visible: true,
            formatter: function(val, row, index) {
                var r = {
                    "1": __("申请加入"),
                    "2": __("申请退出"),
                    "9": __("通过")
                };
                return r[val];
            }
        }, {
            field: "contract_use_state",
            title: __("加入状态"),
            classes: "",
            align: "center",
            visible: true,
            formatter: function(val, row, index) {
                var r = {
                    "0": __("申请中"),
                    "1": __("已加入"),
                    "2": __("已退出")
                };
                return r[val];
            }
        }, {
            field: "contract_deposit",
            title: __("保障金余额"),
            classes: "",
            align: "center",
            visible: true
        }];
    }



    var contractCombo = Business.categoryCombo($('#contract_type_id'), {
        editable: false,
        extraListHtml: '',
        addOptions: {
            value: 0,
            text: __('消费者保障服务')
        },
        defaultSelected: 0,
        trigger: true
    }, 'contract_type_id');


    $handle.init($grid, $form, 'contract_id', 'Store_Contract', '');


    var $opt = {};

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