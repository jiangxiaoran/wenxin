$(function() {
    var $grid = $("#table");
    var $form = $("#manage-form");
    var $handle = $.extend(handle, {
        
        $w : 500,
        $h : 350,

        initDom: function() {
            return this;
        },

        initField: function(rowData) {

            var defaultPage = Public.getDefaultPage();
            var warehouse_type_list = defaultPage.SYSTEM.warehouseTypeList;

            for(var i=0;i < warehouse_type_list.length;i++){

                $("#warehouse_type_id").append(new Option(warehouse_type_list[i].warehouse_type_name, warehouse_type_list[i].warehouse_type_id, false, true));

            }


            if (rowData.id) {
                $('#warehouse_id').val(rowData.warehouse_id);
                $('#warehouse_number').val(rowData.warehouse_number);
                $('#warehouse_name').val(rowData.warehouse_name);
                $('#warehouse_contact').val(rowData.warehouse_contact);
                $('#warehouse_address').val(rowData.warehouse_address);
                $('#warehouse_phone').val(rowData.warehouse_phone);
                //$('#warehouse_type_id').val(rowData.warehouse_type_id).trigger("change");;
                $('#warehouse_type_id').val(rowData.warehouse_type_id);
                $('#warehouse_enable').bootstrapSwitch('state', rowData.warehouse_enable);
                $('#warehouse_is_default').bootstrapSwitch('state', rowData.warehouse_is_default);
                $("input[name='warehouse_delivery_type'][value='" + rowData.warehouse_delivery_type + "']").click();
                $('#warehouse_delivery_ids').val(rowData.warehouse_delivery_ids);

                //$('#' + this.$priKey).attr("readonly", "readonly");
                //$('#' + this.$priKey).addClass('ui-input-dis');
                this.initState();
            }
            else
            {
                this.resetForm();
            }


            return this;
        },

        resetForm: function(t) {
            $('#warehouse_id').val('');
            $('#warehouse_number').val('');
            $('#warehouse_name').val('');
            $('#warehouse_contact').val('');
            $('#warehouse_address').val('');
            $('#warehouse_phone').val('');
            $('#warehouse_type_id').val('');
            $('#warehouse_enable').bootstrapSwitch('state', 1);
            $('#warehouse_is_default').bootstrapSwitch('state', 1);
            $("input[name='warehouse_delivery_type'][value='1']").click();
            $('#warehouse_delivery_ids').val('');

            this.initState();

            return this;
        }
    });

    var $col_model = [{
        checkbox: true,
        class:'',
        width:60,      
    }, {
        field: "warehouse_number",
        title: __("仓库编号"),
        classes: "",
        align: "center",
        width:200,
        visible: true
    }, {
        field: "warehouse_name",
        title: __("仓库名称"),
        classes: "",
        align: "center",
        width:200,
        visible: true
    }, {
        field: "warehouse_address",
        title: __("仓库地址"),
        classes: "",
        align: "center",
        width:200,
        visible: true
    }, {
        field: "warehouse_type_id",
        title: __("仓库类型"),
        classes: "",
        align: "center",
        width:200,
        visible: true,
        formatter: function(val, row, index) {
            var defaultPage = Public.getDefaultPage();

            for(var i=0;i < defaultPage.SYSTEM.warehouseTypeList.length;i++){
                if(val ==defaultPage.SYSTEM.warehouseTypeList[i].warehouse_type_id){
                    return defaultPage.SYSTEM.warehouseTypeList[i].warehouse_type_name;
                }
            }
            return '';

        }
    }, {
        field: "warehouse_enable",
        title: __("是否启用"),
        classes: "",
        align: "center",
        width:200,
        visible: true,
        formatter: $handle.statusFormatter
    },{
        field: "operate",
        title: __("操作"),
        align: "center",
        visible: true,
        width:120,
        formatter: $handle.operFormatter
    }];

    $handle.init($grid, $form, 'warehouse_id', 'Warehouse_Base', 'invoicing');

    var $opt = {
         toolbar:'#toolbar',
        toolbarAlign:'right'
    };

    if ($grid.length > 0) {

        var defaultPage = Public.getDefaultPage();
        if (defaultPage.SYSTEM.warehouseTypeList.length == 0)
        {
            Public.ajaxGet(SYS.CONFIG.index_url + "?mdu=invoicing&ctl=Warehouse_Base&met=listWarehousType&typ=json", {}, function(data){
                if(data.status === 200) {
                    var defaultPage = Public.getDefaultPage();

                    for(var i=0;i < data.data.items.length;i++){
                        data.data.items[i].text = data.data.items[i].warehouse_type_name;
                    }

                    defaultPage.SYSTEM.warehouseTypeList = data.data.items;

                    $handle.initDom().initEvent().initGrid($col_model, $opt).initGridEvent();
                }
                else
                {
                    Public.tips({type: 1, content : data.msg});
                }
            });
        }
        else
        {
            $handle.initDom().initEvent().initGrid($col_model, $opt).initGridEvent();
        }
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