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
                $('#user_id').val(rowData.user_id);

                $('#user_account').val(rowData.user_account);
                $('#user_password').val(rowData.user_password);
                $('#user_nickname').val(rowData.user_nickname);
                //$('#user_state').val(rowData.user_state);
                //$("input[name='user_state'][value=" + rowData.user_state + "]").attr("checked",true); 
                //$("input[name='user_state'][value=" + rowData.user_state + "]").prop("checked", true); 
                $("input[name='user_state'][value=" + rowData.user_state + "]").click(); 

                //$("input[name='user_state']:checked").val() 
                //$("input[name='user_state']:checked", this.$form).val() 

                $('#user_group').val(rowData.user_group);
                $('#user_avatar').val(rowData.user_avatar);
                $('#user_gender').val(rowData.user_gender);
                $('#user_realname').val(rowData.user_realname);
                $('#user_mobile').val(rowData.user_mobile);
                $('#user_tel').val(rowData.user_tel);
                $('#user_email').val(rowData.user_email);
                $('#user_qq').val(rowData.user_qq);
                $('#user_msn').val(rowData.user_msn);
                $('#user_birthday').val(rowData.user_birthday);
                $('#user_province_id').val(rowData.user_province_id);
                $('#user_province').val(rowData.user_province);
                $('#user_city_id').val(rowData.user_city_id);
                $('#user_city').val(rowData.user_city);
                $('#user_county_id').val(rowData.user_county_id);
                $('#user_county').val(rowData.user_county);
                $('#user_address').val(rowData.user_address);
                $('#user_intro').val(rowData.user_intro);
                $('#user_sign').val(rowData.user_sign);
                $('#user_reg_time').val(rowData.user_reg_time);
                $('#user_reg_ip').val(rowData.user_reg_ip);
                $('#user_lastlogin_time').val(rowData.user_lastlogin_time);
                $('#user_lastlogin_ip').val(rowData.user_lastlogin_ip);
                $('#user_count_login').val(rowData.user_count_login);
                $('#user_money').val(rowData.user_money);
                $('#user_points').val(rowData.user_points);
                $('#user_credit').val(rowData.user_credit);
                $('#user_idcard').val(rowData.user_idcard);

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
        
            $('#user_group').val('');
            $('#user_avatar').val('');
            $('#user_gender').val('');
            $('#user_realname').val('');
            $('#user_mobile').val('');
            $('#user_tel').val('');
            $('#user_email').val('');
            $('#user_qq').val('');
            $('#user_msn').val('');
            $('#user_birthday').val('');
            $('#user_province_id').val('');
            $('#user_province').val('');
            $('#user_city_id').val('');
            $('#user_city').val('');
            $('#user_county_id').val('');
            $('#user_county').val('');
            $('#user_address').val('');
            $('#user_intro').val('');
            $('#user_sign').val('');
            $('#user_reg_time').val('');
            $('#user_reg_ip').val('');
            $('#user_lastlogin_time').val('');
            $('#user_lastlogin_ip').val('');
            $('#user_count_login').val('');
            $('#user_money').val('');
            $('#user_points').val('');
            $('#user_credit').val('');
            $('#user_idcard').val('');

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
    },{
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
        visible: true
    }, {
        field: "user_state",
        title: __("状态",
        classes: "",
        align: "center",
        visible: true,
        formatter: $handle.statusFormatter
    }, {
        field: "user_group",
        title: __("用户组"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "user_is_admin",
        title: __("管理员"),
        classes: "",
        align: "center",
        visible: true,
        formatter: function(val, row, index) {
            var r = [
                __("否"),
                __("是")
            ];
            return r[val];
        }
    }, {
        field: "user_avatar",
        title: __("头像"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "user_gender",
        title: __("性别"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "user_realname",
        title: __("真实姓名"),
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
        title: "QQ",
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "user_msn",
        title: "MSN",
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
        field: "user_province_id",
        title: __("省"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "user_province",
        title: __("省份"),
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
        field: "user_city",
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
        field: "user_county",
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
        field: "user_intro",
        title: __("个人简介"),
        classes: "",
        align: "center",
        visible: true,
    }, {
        field: "user_sign",
        title: __("用户签名"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "user_reg_time",
        title: __("注册时间"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "user_reg_ip",
        title: __("注册IP"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "user_lastlogin_time",
        title: __("上次登录时间"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "user_lastlogin_ip",
        title: __("上次登录IP"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "user_count_login",
        title: __("登录次数"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "user_money",
        title: __("用户资金"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "user_points",
        title: __("积分"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "user_credit",
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "user_idcard",
        title: __("身份证"),
        classes: "",
        align: "center",
        visible: true
    }];

    var $opt = {

    };

    $handle.init($grid, $form, 'user_id', 'User_Info', 'seller');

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