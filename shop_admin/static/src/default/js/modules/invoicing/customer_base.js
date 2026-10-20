 $(function() {

    var $grid = $("#table");
    var $form = $("#manage-form");
    var $handle = $.extend(handle, {

        $w : 700,
   
        initDom: function() {
            return this;
        },

    

        initField: function(rowData,data) {

            var defaultPage = Public.getDefaultPage();
            var customer_level_list = defaultPage.SYSTEM.customerLevelList;
            /*
             $("#customer_level_id").select2({
             data: customer_level_id,
             placeholder:'请选择',
             allowClear:true
             })
             */

            for(var i=0;i < customer_level_list.length;i++){

                $("#customer_level_id").append(new Option(customer_level_list[i].customer_level_name, customer_level_list[i].customer_level_id, false, true));

            }


            
            if (rowData.id) {
                //data.dialogData
                $('#customer_id').val(rowData.customer_id);
                $('#customer_number').val(rowData.customer_number);
                $('#customer_name').val(rowData.customer_name);
                $('#customer_type_id').val(rowData.customer_type_id);
                $('#customer_level_id').val(rowData.customer_level_id);
                $('#customer_tax_rate').val(rowData.customer_tax_rate);
                $('#customer_remark').val(rowData.customer_remark);
                $('#seller_id').val(rowData.seller_id);
                $('#customer_bank').val(rowData.customer_bank);
                $('#customer_card').val(rowData.customer_card);
                $('#customer_account_name').val(rowData.customer_account_name);
                $('#customer_taxnum').val(rowData.customer_taxnum);
                $('#customer_invoice').val(rowData.customer_invoice);
                $('#store_id').val(rowData.store_id);
                $('#chain_id').val(rowData.chain_id);
                $('#customer_contacter_id').val(rowData.customer_contacter_id);
                //$('#customer_id').val(rowData.customer_id);
                $('#customer_contacter_name').val(rowData.customer_contacter_name);
                $('#customer_contacter_im').val(rowData.customer_contacter_im);
                $('#customer_contacter_mobile').val(rowData.customer_contacter_mobile);
                $('#customer_contacter_telephone').val(rowData.customer_contacter_telephone);
                $('#customer_contacter_district_ids').val(rowData.customer_contacter_district_ids);
                $('#customer_contacter_address').val(rowData.customer_contacter_address);
                $('#customer_contacter_first').bootstrapSwitch('state', rowData.customer_contacter_first);
                $('#customer_contacter_code').val(rowData.customer_contacter_code);

                //$('#' + this.$priKey).attr("readonly", "readonly");
                //$('#' + this.$priKey).addClass('ui-input-dis');


                $('#user_account').val(rowData.user_account);
                $('#user_nickname').val(rowData.user_nickname);

                $('#user_account').attr("readonly", "readonly");
                $('#user_nickname').attr("readonly", "readonly");

                $('.user_base').hide();

                this.initState();
            }
            else
            {
                this.resetForm();
            }

            return this;
        },

        resetForm: function(t) {
            $('#customer_id').val('');
            $('#customer_number').val('');
            $('#customer_name').val('');
            $('#customer_type_id').val('');
            $('#customer_level_id').val('');
            $('#customer_tax_rate').val('');
            $('#customer_remark').val('');
            $('#seller_id').val('');
            $('#customer_bank').val('');
            $('#customer_card').val('');
            $('#customer_account_name').val('');
            $('#customer_taxnum').val('');
            $('#customer_invoice').val('');
            $('#store_id').val('');
            $('#chain_id').val('');
            $('#customer_contacter_id').val('');
            $('#customer_contacter_name').val('');
            $('#customer_contacter_im').val('');
            $('#customer_contacter_mobile').val('');
            $('#customer_contacter_telephone').val('');
            $('#customer_contacter_district_ids').val('');
            $('#customer_contacter_address').val('');
            $('#customer_contacter_first').bootstrapSwitch('state', 1);
            $('#customer_contacter_code').val('');
            this.initState();

            return this;
        }
    });

    var $col_model = [{
        checkbox: true,
        class:'',
        width:60,      
    }, 
    {   field: "customer_number",
        title: __("客户编号"),
        classes: "",
        align: "center",
        width:200,
        visible: true
    }, {
        field: "customer_name",
        title: __("客户名称"),
        classes: "",
        align: "center",
        width:200,
        visible: true
    }, {
        field: "user_account",
        title: __("客户账号"),
        classes: "",
        align: "center",
        width:200,
        visible: true
    }, {
        field: "user_nickname",
        title: __("客户昵称"),
        classes: "",
        align: "center",
        width:200,
        visible: true
    }, {
        field: "customer_level_id",
        title: __("客户等级"),
        classes: "",
        align: "center",
        width:200,
        visible: true,
        formatter: function(val, row, index) {

            var defaultPage = Public.getDefaultPage();
            var $customer_level_list = defaultPage.SYSTEM.customerLevelList;

            for(var i=0; i < $customer_level_list.length;i++){
                if(val ==$customer_level_list[i].customer_level_id){
                    return $customer_level_list[i].customer_level_name;
                }
            }

            return ''
        }
    }, {
        field: "customer_tax_rate",
        title: __("税率"),
        classes: "",
        align: "center",
        width:200,
        visible: true
    }, {
        field: "customer_remark",
        title: __("备注消息"),
        classes: "",
        align: "center",
        width:200,
        visible: true
    }, {
        field: "seller_id",
        title: __("所属业务员"),
        classes: "",
        align: "center",
        width:200,
        visible: true
    }, {
        field: "customer_bank",
        title: __("开户银行"),
        classes: "",
        align: "center",
        width:200,
        visible: true
    }, {
        field: "customer_card",
        title: __("银行账号"),
        classes: "",
        align: "center",
        width:200,
        visible: true
    }, {
        field: "customer_account_name",
        title: __("开户名称"),
        classes: "",
        align: "center",
        width:200,
        visible: true
    }, {
        field: "customer_taxnum",
        title: __("纳税人识别号"),
        classes: "",
        align: "center",
        width:200,
        visible: true
    }, {
        field: "customer_invoice",
        title: __("发票抬头"),
        classes: "",
        align: "center",
        width:200,
        visible: true
    }, {
        field: "customer_contacter_name",
        title: __("联系人"),
        classes: "",
        align: "center",
        width:200,
        visible: true
    }, {
        field: "customer_contacter_im",
        title: __("联系Im、MSN/QQ"),
        classes: "",
        align: "center",
        width:200,
        visible: true
    }, {
        field: "customer_contacter_mobile",
        title: __("联系人手机"),
        classes: "",
        align: "center",
        width:200,
        visible: true
    }, {
        field: "customer_contacter_telephone",
        title: __("联系人座机"),
        classes: "",
        align: "center",
        width:200,
        visible: true
    }, {
        field: "customer_contacter_district_ids",
        title: __("联系人区域"),
        classes: "",
        align: "center",
        width:200,
        visible: true
    }, {
        field: "customer_contacter_address",
        title: __("联系地址"),
        classes: "",
        align: "center",
        width:200,
        visible: true
    }, {
        field: "operate",
        title: __("操作"),
        align: "center",
        width:120,
        visible: true,
        formatter: $handle.operFormatter
    }];



    $handle.init($grid, $form, 'customer_id', 'Customer_Base', 'invoicing');

    var $opt = {
            toolbar:'#toolbar',
            toolbarAlign:'right',
    };

    if ($grid.length > 0) {
        var defaultPage = Public.getDefaultPage();
        // console.log(defaultPage);
        if (defaultPage.SYSTEM.customerLevelList.length == 0)
        {
            Public.ajaxGet(SYS.CONFIG.index_url + "?mdu=invoicing&ctl=Customer_Base&met=listCustomerLevel&typ=json", {}, function(data){
                if(data.status === 200) {
                    for(var i=0;i < data.data.items.length;i++){
                        data.data.items[i].text = data.data.items[i].customer_level_name;
                    }

                    defaultPage.SYSTEM.customerLevelList = data.data.items;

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

        $handle.initField(api.data.rowData || {},api.data).initState();
    }


});