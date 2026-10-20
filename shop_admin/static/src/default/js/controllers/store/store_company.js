$(function() {
    var $grid = $("#table");
    var $form = $("#manage-form");
    var company_row = [];
    var form_row = [];
    var $handle = $.extend(handle, {
        initDom: function() {
            return this;
        },

        initEvent: function() {
            return this;
        },

        initField: function(rowData) {
            if (rowData.id) {
                $('#company_id').val(rowData.company_id);
                $('#user_id').val(rowData.user_id);
                $('#store_id').val(rowData.store_id);
                $('#company_name').val(rowData.company_name);
                $('#company_area').val(rowData.company_area);
                $('#company_address').val(rowData.company_address);
                $('#company_zipcode').val(rowData.company_zipcode);
                $('#company_phone').val(rowData.company_phone);
                $('#company_website').val(rowData.company_website);
                $('#company_description').val(rowData.company_description);
                $('#contacts_name').val(rowData.contacts_name);
                $('#contacts_position').val(rowData.contacts_position);
                $('#contacts_phone').val(rowData.contacts_phone);
                $('#contacts_email').val(rowData.contacts_email);
                $('#company_registered_capital').val(rowData.company_registered_capital);
                $('#company_employee_count').val(rowData.company_employee_count);
                $('#company_taxnum').val(rowData.company_taxnum);
                $('#company_invoice').val(rowData.company_invoice);

                this.initState();
            }else{

                this.resetForm();

            }

            return this;
        },

        resetForm: function(t) {
            $('#company_id').val('');
            $('#user_id').val('');
            $('#store_id').val('');
            $('#company_name').val('');
            $('#company_area').val('');
            $('#company_address').val('');
            $('#company_zipcode').val('');
            $('#company_phone').val('');
            $('#company_website').val('');
            $('#company_description').val('');
            $('#contacts_name').val('');
            $('#contacts_position').val('');
            $('#contacts_phone').val('');
            $('#contacts_email').val('');
            $('#company_registered_capital').val('');
            $('#company_employee_count').val('');
            $('#company_taxnum').val('');
            $('#company_invoice').val('');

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
        field: "company_id",
        title: __("公司Id"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "user_id",
        title: __("所属用户"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "store_id",
        title: __("店铺Id"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "company_name",
        title: __("企业全称"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "company_area",
        title: __("公司所在地"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "company_address",
        title: __("地址"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "company_zipcode",
        title: __("邮编"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "company_phone",
        title: __("电话"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "company_website",
        title: __("公司网址"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "company_description",
        title: __("公司介绍"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "contacts_name",
        title: __("联系人"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "contacts_position",
        title: __("职位"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "contacts_phone",
        title: __("联系人电话"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "contacts_email",
        title: __("联系人email"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "company_registered_capital",
        title: __("注册资金"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "company_employee_count",
        title: __("员工总数"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "company_taxnum",
        title: __("纳税人识别号"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "company_invoice",
        title: __("发票抬头"),
        classes: "",
        align: "center",
        visible: true
    }];

    $handle.init($grid, $form, 'company_id', 'Store_Company', '');

    var $opt = {
        autowidth: true,
        shrinkToFit: false,
        forceFit: false,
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