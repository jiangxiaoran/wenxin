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
                $('#employee_id').val(rowData.employee_id);
                $('#user_id').val(rowData.user_id);

                $('#user_account').val(rowData.user_account).attr("readonly", "readonly");
                $('#user_password').val(rowData.user_password);
                $('#user_nickname').val(rowData.user_nickname);
                //$('#user_state').val(rowData.user_state);
                //$("input[name='user_state'][value=" + rowData.user_state + "]").attr("checked",true); 
                //$("input[name='user_state'][value=" + rowData.user_state + "]").prop("checked", true); 
                $("input[name='user_state'][value=" + rowData.user_state + "]").click(); 

                //$("input[name='user_state']:checked").val() 
                //$("input[name='user_state']:checked", this.$form).val() 

                //$('#rights_group_id').val(rowData.rights_group_id);

                $('#user_type_id').val(rowData.user_type_id);
                $('#user_level_id').val(rowData.user_level_id);
                $('#user_group').val(rowData.user_group);
                $('#user_avatar').val(rowData.user_avatar);
                $("input[name='user_gender'][value='" + rowData.user_gender + "']").click();
                $('#user_realname').val(rowData.user_realname);
                $('#user_birthday').val(rowData.user_birthday);
                $('#user_mobile').val(rowData.user_mobile);
                $('#user_tel').val(rowData.user_tel);
                $('#user_email').val(rowData.user_email);
                $('#user_qq').val(rowData.user_qq);
                $('#user_ww').val(rowData.user_ww);
                $('#user_idcard').val(rowData.user_idcard);
                $('#user_province_id').val(rowData.user_province_id);
                $('#user_city_id').val(rowData.user_city_id);
                $('#user_county_id').val(rowData.user_county_id);
                $('#user_address').val(rowData.user_address);
                $('#user_sign').val(rowData.user_sign);

                //$('#' + this.$priKey).attr("readonly", "readonly");
                //$('#' + this.$priKey).addClass('ui-input-dis');
                this.initState();
            }

            return this;
        },

        resetForm: function(t) {
            $('#user_id').val('');

            $('#user_account').val('');
            $('#user_password').val('');
            $('#user_nickname').val('');
            $('#user_state').val('');

            $('#user_type_id').val('');
            $('#user_level_id').val('');
            $('#user_group').val('');
            $('#user_avatar').val('');
            $("input[name='user_gender'][value='1']").click();
            $('#user_realname').val('');
            $('#user_birthday').val('');
            $('#user_mobile').val('');
            $('#user_tel').val('');
            $('#user_email').val('');
            $('#user_qq').val('');
            $('#user_ww').val('');
            $('#user_idcard').val('');
            $('#user_province_id').val('');
            $('#user_city_id').val('');
            $('#user_county_id').val('');
            $('#user_address').val('');
            $('#user_sign').val('');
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
        field: "user_id",
        title: __("用户id"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "user_account",
        title: __("用户名"),
        classes: "",
        align: "center",
        visible: true,
    }, {
        field: "user_nickname",
        title: __("用户昵称"),
        classes: "",
        align: "center",
        visible: true,
    }, {
        field: "user_state",
        title: __("状态"),
        classes: "",
        align: "center",
        visible: true,
        formatter: $handle.statusFormatter
    }, {
        field: "user_type_id",
        title: __("用户类别"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "user_level_id",
        title: __("用户等级"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "user_group",
        title: __("用户组"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "user_avatar",
        title: __("头像"),
        classes: "",
        align: "center",
        visible: true,
        formatter: $handle.imageOperFatter
    }, {
        field: "user_gender",
        title: __("性别"),
        classes: "",
        align: "center",
        visible: true,
        formatter: function(val, row, index) {
            var r = {
                "1": __("男"),
                "2": __("女")
            };
            return r[val];
        }
    }, {
        field: "user_realname",
        title: __("真实姓名"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "user_birthday",
        title: __("生日"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "user_mobile",
        title: __("手机号码"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "user_tel",
        title: __("电话"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "user_email",
        title: __("用户邮箱"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "user_qq",
        title: __("QQ"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "user_ww",
        title: __("阿里旺旺"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "user_idcard",
        title: __("身份证"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "user_province_id",
        title: __("省"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "user_city_id",
        title: __("城市"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "user_county_id",
        title: __("县"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "user_address",
        title: __("详细地址"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "user_sign",
        title: __("签名"),
        classes: "",
        align: "center",
        visible: true
    }];

    var $opt = {
        
    };

    $handle.init($grid, $form, 'user_id', 'Store_Employee', 'seller');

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