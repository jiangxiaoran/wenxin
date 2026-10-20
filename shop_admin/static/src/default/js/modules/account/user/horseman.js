$(function() {
    var $grid = $("#table");
    var $form = $("#manage-form");
    var $handle = $.extend(handle, {
        operFormatter: function(val, row, index) {

            var html_con = '<div class="operating" data-id="' + row.id + '">' +
                '<a href="javascript:;" class="btn-verify" data-toggle="tooltip" title="' + __('审核') + '" data-original-title="' + __('审核') + '">' + __('审核') + '</a>'+
                '</div>' ;

            return html_con;
        },
        initDom: function() {
            return this;
        },

        initGridEvent: function() {
            // 进行实名认证
            $grid.on('click', '.ui-label-default.set-state:not(.ui-icon-disabled)', function (e)
            {
                e.stopPropagation();
                e.preventDefault();

                var id = $(this).data('id'),
                    is_enable = Number($(this).data('state')),
                    name = $(this).data('name');

                $handle.setCertificationState([id], name, is_enable);
            });

            return this;
        },
        //修改状态
        setCertificationState: function (ids, name, is_enable)
        {
            if (!ids)
            {
                return;
            }

            var $handle = this;
            var send_data =  {}
            send_data[$handle.$priKey] = ids;
            send_data[name]         = Number(is_enable);

            //通用设置
            send_data['enable_name']       = name;
            send_data['enable_id']         = $handle.$priKey;


            $.dialog.confirm(__('请确认是否更改状态？'), function ()
            {
                Public.ajaxPost(SYS.CONFIG.index_url + '?mdu=account&ctl=User_Info&met=editCertification&typ=json', send_data, function (data)
                {
                    if (data && data.status == 200)
                    {
                        parent.Public.tips({content: __('状态修改成功！')});
                        for (var i = 0; i < ids.length; i++)
                        {
                            var id = ids[i];
                            //$handle.$grid.jqGrid('setCell', id, name, is_enable);


                            //涉及到操作，全部重绘
                            var gridData = $handle.$grid.data('gridData');
                            if (!gridData) {
                                gridData = {};
                                $handle.$grid.data('gridData', gridData);
                            }

                            var rowData = gridData[id];
                            rowData['operate'] = null;
                            rowData[name] = send_data[name];
                            $handle.$grid.jqGrid('setRowData', id, rowData);
                        }
                    }
                    else
                    {
                        parent.Public.tips({type: 1, content: __('状态修改失败！') + data.msg});
                    }
                });
            });


        },
        imageFormatter:function(val, row, index) {
            return '<img src="' + val + '"  style="width:35px" />';
        },
        //修改状态
        setExp: function (t, e)
        {
            var url = SYS.CONFIG.index_url + '?&ctl=User_ExpHistory&met=manage&typ=e&user_id='+t;

            var title = sprintf(__('变更用户经验'), t);

            var data = {oper: 'edit', rowId: t, rowData: this.getRowData(t), callback: this.callback.bind(this)};

            $.dialog({
                title: title,
                content: 'url:' + url,
                data: data,
                width: 500,
                height: 300,
                max: true,
                min: false,
                cache: false,
                lock: true
            });
        },
        verify: function (t, e)
        {
            var url = SYS.CONFIG.index_url + '?mdu=account&ctl=User_Info&met=verifyrunner&typ=e&user_id='+t;

            var title = sprintf(__('骑手审核'), t);

            var data = {oper: 'verify', rowId: t, rowData: this.getRowData(t), callback: this.callback.bind(this)};

            $.dialog({
                title: title,
                content: 'url:' + url,
                data: data,
                width: 500,
                height: 300,
                max: true,
                min: false,
                cache: false,
                lock: true
            });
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

                //$('#rights_group_id').val(rowData.rights_group_id);

                $('#user_type_id').val(rowData.user_type_id);
                $('#user_level_id').val(rowData.user_level_id);
                $('#user_group').val(rowData.user_group);
                $('#user_avatar').val(rowData.user_avatar);
                $('#user_avatar').siblings('img').prop('src', rowData.user_avatar);
                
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
                $('#user_certification').val(rowData.user_certification);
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
            $('#user_certification').val('');
            this.initState();

            return this;
        },
        initGridEvent:function(){

            var e = this.$grid,
                t = this;
            //查看详情
            $grid.on('click', '.operating .btn-editone', function(e) {
                e.preventDefault();

                var id = $(this).parent().data('id');
                t.operate('edit', id,e );
            });


            // 审核
            $grid.on('click', '.operating .btn-verify', function(e) {
                // e.stopPropagation();
                e.preventDefault();
                var id = $(this).parent().data('id');
                t.verify( id,e );
                // $handle.storeCategory.operate('verify', id, e);

            });
            // 变更经验值
            $grid.on('click', '.operating .btn-set-exp', function (e)
            {
                e.stopPropagation();
                e.preventDefault();

                var id = $(this).parent().data('id');
                t.setExp( id,e );
            });
            return this;
        }
    });


    var $col_model = [
        {
            field: 'user_id',
            title: __('骑手id'),
            align: 'left',
            sortable:false,
            order:'asc',
            visible:true
      },{
          field: 'user_account',
          title: __('骑手名'),
          align: 'center',
          sortable:false,
          order:'asc',
          visible:true
      }, {
          field: 'user_nickname',
          title: __('骑手昵称'),
          align: 'center',
          sortable:false,
          order:'asc',
          visible:true
      },
      //   {
      //     field: 'user_avatar',
      //     title: __('骑手头像'),
      //     align: 'center',
      //     visible:true,
      //     formatter:$handle.imageFormatter
      // },
        {
          field: 'user_gender',
          title: __('骑手性别'),
          align: 'center',
          sortable:false,
          order:'asc',
          visible:true,
          formatter:function(value, row, index){  
            var r = {
                "1": __("男"),
                "2": __("女")
            };
            return r[value];
          }
      },
        {
            field: "runner_name",
            title: __("真实姓名"),
            align: "center",
            sortable:false,
            order:'asc',
            visible:true
        },
        {
            field: "runner_identity_card",
            title: __("身份证号"),
            align: "center",
            sortable:false,
            order:'asc',
            visible:true
        },
        {
            field: "runner_temporary_card",
            title: __("暂住证号"),
            align: "center",
            sortable:false,
            order:'asc',
            visible:true
        },{
            field: "runner_address",
            title: __("联系地址"),
            align: "center",
            sortable:false,
            order:'asc',
            visible:true
        },{
            field: 'runner_state',
            title: __('骑手认证'),
            align: 'center',
            sortable:false,
            order:'asc',
            visible:true,
            formatter:function(val, row, index){
                var r = {
                    "1001": '<span class="" data-name="' + "user_certification" + '" data-enable="' + val + '" data-state="0" data-id="' + row.id + '">未通过</span>',
                    "1002": '<span class=" ui-label ui-label-success"   data-enable="' + val + '" data-state="1" data-id="' + row.id + '">已通过</span>',
                    "1003": '<span class=" ui-label ui-label-default"    data-enable="' + val + '" data-state="1" data-id="' + row.id + '">已关闭</span>',
                };
                return r[val];
            }
        },{
        field: "user_mobile",
        title: __("手机号码"),
        align: "center",
        sortable:false,
        order:'asc',
        visible:true
    },{
        field: "user_reg_time",
        title: __("注册时间"),
        classes: "ui-ellipsis",
        align: "center",
        visible:true
    },{
        field: "user_lastlogin_time",
        title: __("登陆时间"),
        classes: "ui-ellipsis",
        align: "center",
        visible:true
    },{
          field: 'operate',
          title: __('操作'),
          align: 'center',
          formatter:$handle.operFormatter,//按钮
          width: 150,
          sortable:false,
          order:'asc',
          visible:true
        }
    ];

    $handle.init($grid, $form, 'user_id', 'User_Info', 'account');
    $handle.$url.lists = SYS.CONFIG.index_url + '?ctl=Base_UserLevel&met=horseman&typ=json';
    $handle.$url.edit = SYS.CONFIG.index_url + '?ctl=Base_UserLevel&met=editRunner&typ=json';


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
            fields: {
                'user_mobile': 'required;mobile;'
            }
        });

        $handle.initField(api.data.rowData || {}).initState();
    }
});