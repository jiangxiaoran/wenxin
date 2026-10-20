$(function() {
    var $grid = $("#table");
    var $form = $("#manage-form");
    var $handle = $.extend(handle, {
        initDom: function() {
            return this;
        },

        initEvent: function() {

            $('#btn-store-contract').click(function(){


                var title = __('店铺保障服务');
                var url   = SYS.CONFIG.index_url + '?mdu=&ctl=Store_Contract&met=index&typ=e';

                parent.tab.addTabItem({
                    text:title,
                    url: url
                });

                return ;

                var w = $(window).width() * 0.8;
                var h = $(window).height() * 0.8;


                $.dialog({
                    title: title,
                    content: 'url:' + url,
                    data: data,
                    width: w,
                    height: h,
                    max: true,
                    min: false,
                    cache: false,
                    lock: true
                });

            });

            return this;

        },

        initField: function(rowData) {
            if (rowData.id) {
                $('#contract_type_id').val(rowData.contract_type_id);
                $('#contract_type_name').val(rowData.contract_type_name);
                $('#contract_type_text').val(rowData.contract_type_text);
                $('#contract_type_deposit').val(rowData.contract_type_deposit);
                $('#contract_type_icon').val(rowData.contract_type_icon);
                $('#contract_type_url').val(rowData.contract_type_url);
                $('#contract_type_order').val(rowData.contract_type_order);
                $('#contract_type_enable').bootstrapSwitch('state', rowData.contract_type_enable);

                //$('#' + this.$priKey).attr("readonly", "readonly");
                //$('#' + this.$priKey).addClass('ui-input-dis');
                this.initState();
            } else {
                this.resetForm();
            }

            return this;
        },

        resetForm: function(t) {
            $('#contract_type_id').val('');
            $('#contract_type_name').val('');
            $('#contract_type_text').val('');
            $('#contract_type_deposit').val('');
            $('#contract_type_icon').val('');
            $('#contract_type_url').val('');
            $('#contract_type_order').val('');
            $('#contract_type_enable').bootstrapSwitch('state', 1);

            this.initState();

            return this;
        }
    });

    var $col_model = [{
        field: "operate",
        title: __("操作"),
        align: "center",
        visible: true,
        formatter: $handle.operFormatter
    }, {
        field: "contract_type_name",
        title: __("保障名称"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "contract_type_icon",
        title: __("保障图标"),
        classes: "",
        align: "center",
        visible: true,
        formatter: $handle.imageOperFatter
    }, {
        field: "contract_type_text",
        title: __("保障描述"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "contract_type_deposit",
        title: __("保证金"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "contract_type_url",
        title: __("链接地址"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "contract_type_order",
        title: __("排序"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "contract_type_enable",
        title: __("是否开启"),
        classes: "",
        align: "center",
        visible: true,
        formatter: function(val, row, index) {
            var r = [
                __("关闭"),
                __("开启")
            ];
            return r[val];
        }
    }];

    $handle.init($grid, $form, 'contract_type_id', 'Base_ContractType', '');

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