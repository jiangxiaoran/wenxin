$(function() {
    var $grid = $("#table");
    var $form = $("#manage-form");
    var $handle = $.extend(handle, {
        operFormatter: function(val, row, index) {

            var html_con = '<div class="operating" data-id="' + row.id + '">' +
                '<a href="javascript:;" class="btn-editone" data-toggle="tooltip" title="' + __('编辑') + '" data-original-title="' + __('编辑') + '" data-w="700">' + __('编辑') + '</a>' +
                '<a href="javascript:;" class="btn-set-exp" data-w="500" data-h="300" data-toggle="tooltip" title="' + __('用户经验值') + '" data-original-title="' + __('用户经验值') + '">' + __('变更经验值') + '</a>' +
                '<a href="javascript:;" class="btn-bind-level" data-toggle="tooltip" title="' + __('设置会员等级') + '" data-original-title="' + __('设置会员等级') + '" data-w="500">' + __('设置会员等级') + '</a>' +
                '<a href="javascript:;" class="btn-bind" data-toggle="tooltip" title="' + __('绑定分类') + '" data-original-title="' + __('绑定分类') + '" data-w="700">' + __('绑定分类') + '</a>' +
                '</div>' ;

            return html_con;
        },
        initDom: function() {
            return this;
        },

        initGridEvent: function() {
            // var e = this.$grid,
            //     t = this;
            // 进行实名认证
            // $grid.on('click', '.ui-label-default.set-state:not(.ui-icon-disabled)', function (e)
            // {
            //     // e.stopPropagation();
            //     e.preventDefault();
            //     alert(111);
            //     console.log(222);
            //     var id = $(this).data('id'),
            //         is_enable = Number($(this).data('state')),
            //         name = $(this).data('name');
            //
            //     $handle.setCertificationState([id], name, is_enable);
            // });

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

            var url = SYS.CONFIG.index_url + '?mdu=account&ctl=User_Info&met=editManage&typ=e&user_id='+ids;

            var title = sprintf(__('审核'), ids);

            var data = {oper: 'edit', rowId: ids, rowData: this.getRowData(ids), callback: this.callback.bind(this)};

            $.dialog({
                title: title,
                content: 'url:' + url,
                data: data,
                width: 500,
                height: 150,
                max: true,
                min: false,
                cache: false,
                lock: true
            });
            // $.dialog.confirm(__('请确认是否更改状态？'), function ()
            // {
            //     Public.ajaxPost(SYS.CONFIG.index_url + '?mdu=account&ctl=User_Info&met=editCertification&typ=json', send_data, function (data)
            //     {
            //         if (data && data.status == 200)
            //         {
            //             parent.Public.tips({content: __('状态修改成功！')});
            //             for (var i = 0; i < ids.length; i++)
            //             {
            //                 var id = ids[i];
            //                 //$handle.$grid.jqGrid('setCell', id, name, is_enable);


            //                 //涉及到操作，全部重绘
            //                 var gridData = $handle.$grid.data('gridData');
            //                 if (!gridData) {
            //                     gridData = {};
            //                     $handle.$grid.data('gridData', gridData);
            //                     location.replace(location);
            //                 }

            //                 var rowData = gridData[id];
            //                 rowData['operate'] = null;
            //                 rowData[name] = send_data[name];
            //                 $handle.$grid.jqGrid('setRowData', id, rowData);
            //                 // location.reload();
            //             }
            //         }
            //         else
            //         {
            //             parent.Public.tips({type: 1, content: __('状态修改失败！') + data.msg});
            //         }
            //     });
            // });


        },
        imageOperFatters: function(e, t, i) {
        if (e)
            if ($.isArray(e)) {
                var n = '';
                $.each(e, function(e, t) {
                    n = n + '<button  style="border: none;background-color: rgba(255,255,255,.9);" class="pimg" img="' + t + '" rel="group" ><img  width="35px"  height="35px" src="' + t + '"  rel="' + t + '" /></button>';
                });
            } else var n = '<button style="border: none;background-color: rgba(255,255,255,.9);"  class="pimg" img="' + e + '" rel="group" ><img  width="35px"  height="35px" src="' + e + '"  rel="' + e + '" /></button>';
        else var n = '&#160';
        return n;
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
        setClass: function (t, e)
        {
            var url = SYS.CONFIG.index_url + '?mdu=account&ctl=User_Info&met=classManage&typ=e&user_id='+t;

            var title = sprintf(__('绑定会员分类'), t);

            var data = {oper: 'edit', rowId: t, rowData: this.getRowData(t), callback: this.callback.bind(this)};

            $.dialog({
                title: title,
                content: 'url:' + url,
                data: data,
                width: 800,
                height: 500,
                max: true,
                min: false,
                cache: false,
                lock: true
            });
        },
        setLevel: function (t, e)
        {
            var url = SYS.CONFIG.index_url + '?mdu=account&ctl=User_Info&met=levelManage&typ=e&user_id='+t;

            var title = sprintf(__('设置会员等级'), t);

            var data = {oper: 'edit', rowId: t, rowData: this.getRowData(t), callback: this.callback.bind(this)};

            $.dialog({
                title: title,
                content: 'url:' + url,
                data: data,
                width: 600,
                height: 400,
                max: true,
                min: false,
                cache: false,
                lock: true
            });
        },
        setMessage: function (t, e)
        {
            var url = SYS.CONFIG.index_url + '?mdu=account&ctl=User_Info&met=messageManage&typ=e';

            var title =__('批量发消息');

            var data = {oper: 'message',callback: this.callback.bind(this)};

            $.dialog({
                title: title,
                content: 'url:' + url,
                data: data,
                width: 800,
                height: 500,
                max: true,
                min: false,
                cache: false,
                lock: true
            });
        },
        setCoupon: function (t, e)
        {
            var url = SYS.CONFIG.index_url + '?mdu=account&ctl=User_Info&met=couponManage&typ=e&user_id='+t;

            var title = sprintf(__('批量发放优惠券'), t);

            var data = {oper: 'edit', rowId: t, rowData: this.getRowData(t), callback: this.callback.bind(this)};

            $.dialog({
                title: title,
                content: 'url:' + url,
                data: data,
                width: 800,
                height: 500,
                max: true,
                min: false,
                cache: false,
                lock: true
            });
        },
        initEvent: function() {
            var t = this;

            //所有商品
            $('#tab-all').click(function(e){
                e.preventDefault();
                t.$priKey = 'user_id';
                t.$searchForm = $('#tab-all-content').find('.search-form');
                t.loadGrid( $col_model ,{
                    pageNumber: 1,

                    url:SYS.CONFIG.index_url + '?mdu=account&ctl=User_Info&met=lists&typ=json',
                })
            });

            //等待' + __('审核') + '
            $('#tab-verify').click(function(e){
                e.preventDefault();
                t.$priKey = 'user_id';
                handle.loadGrid( $col_model2,{
                    pageNumber: 1,
                    url:SYS.CONFIG.index_url + '?mdu=account&ctl=User_Info&met=getlists&typ=json&user_certification=2',
                })
            });

            //
            $('#tab-cat').click(function(e){
                e.preventDefault();
                t.$priKey = 'user_id';
                handle.loadGrid( $col_model2,{
                    pageNumber: 1,
                    url:SYS.CONFIG.index_url + '?mdu=account&ctl=User_Info&met=getlists&typ=json&user_certification=1',
                })
            });
            return this;
        },
        imgShow:function(outerdiv, innerdiv, bigimg, _this)
        {
         var src = _this.attr("img");//获取当前点击的pimg元素中的src属性
         console.log(src)
        $(bigimg).attr("src", src);//设置#bigimg元素的src属性
 
        /*获取当前点击图片的真实大小，并显示弹出层及大图*/
        $("<img/>").attr("src", src).load(function(){
            var windowW = $(window).width();//获取当前窗口宽度
            var windowH = $(window).height();//获取当前窗口高度
            var realWidth = this.width;//获取图片真实宽度
            var realHeight = this.height;//获取图片真实高度
            var imgWidth, imgHeight;
            var scale = 0.8;//缩放尺寸，当图片真实宽度和高度大于窗口宽度和高度时进行缩放
 
            if(realHeight>windowH*scale) {//判断图片高度
                imgHeight = windowH*scale;//如大于窗口高度，图片高度进行缩放
                imgWidth = imgHeight/realHeight*realWidth;//等比例缩放宽度
                if(imgWidth>windowW*scale) {//如宽度扔大于窗口宽度
                    imgWidth = windowW*scale;//再对宽度进行缩放
                }
            } else if(realWidth>windowW*scale) {//如图片高度合适，判断图片宽度
                imgWidth = windowW*scale;//如大于窗口宽度，图片宽度进行缩放
                imgHeight = imgWidth/realWidth*realHeight;//等比例缩放高度
            } else {//如果图片真实高度和宽度都符合要求，高宽不变
                imgWidth = realWidth;
                imgHeight = realHeight;
            }
            $(bigimg).css("width",imgWidth);//以最终的宽度对图片缩放
 
            var w = (windowW-imgWidth)/2;//计算图片与窗口左边距
            var h = (windowH-imgHeight)/2;//计算图片与窗口上边距
            $(innerdiv).css({"top":h, "left":w});//设置#innerdiv的top和left属性
            $(outerdiv).fadeIn("fast");//淡入显示#outerdiv及.pimg
        });
 
        $(outerdiv).click(function(){//再次点击淡出消失弹出层
            $(this).fadeOut("fast");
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
            $grid.on('click', '.pimg', function(e) {
              var _this = $(this);//将当前的pimg元素作为_this传入函数
              console.log(_this)
              t.imgShow("#outerdiv", "#innerdiv", "#bigimg", _this);
            });
           $grid.on('click', '.operating .btn-editone', function(e) {
                e.preventDefault();

                var id = $(this).parent().data('id');
                t.operate('edit', id,e );
            });
            //变更经验值
            $grid.on('click', '.operating .btn-set-exp', function (e)
            {
                e.stopPropagation();
                e.preventDefault();

                var id = $(this).parent().data('id');
                t.setExp( id,e );
            });
            //绑定会员等级
            $grid.on('click', '.operating .btn-bind-level', function (e)
            {
                e.stopPropagation();
                e.preventDefault();

                var id = $(this).parent().data('id');
                t.setLevel( id,e );
            });
            //绑定分类
            $grid.on('click', '.operating .btn-bind', function (e)
            {
                e.stopPropagation();
                e.preventDefault();

                var id = $(this).parent().data('id');
                t.setClass( id,e );
            });

            $grid.on('click', '.ui-label-default.set-state:not(.ui-icon-disabled)', function (e)
            {
                e.stopPropagation();
                e.preventDefault();
                var id = $(this).data('id'),
                    is_enable = Number($(this).data('state')),
                    name = $(this).data('name');

                $handle.setCertificationState([id], name, is_enable);
            });

            $('#btn-reset').click(function( e ){
                e.preventDefault();
                var form = $(this).parents('form')[0];
                form.reset();
            });

            //刷新
            $('#btn-refresh').click(function( e ){
                $.cookie('user_id_row_message','');
                e.preventDefault();
                t.refreshGrid({});

            });
            $('#btn-search').click(function( e ){
                e.preventDefault();
                var form = $(this).parents('form');
                var queryConditions = form.serializeJSON();
                var param = {query:queryConditions};
                console.log( param );
                t.refreshGrid(param);
                //t.$grid.bootstrapTable('refresh', {query:queryConditions});

                // handle.refreshGrid(queryConditions);
            });
            //批量发消息
            $('#btn-message').click(function( e ){

                t.setMessage();
            });
            //批量发优惠券
            $('#btn-coupon').click(function( e ){

                t.setCoupon();
            });
            return this;
        }
    });


    var $col_model = [
        {
            field: "user_id",
            classes: "",
            align: "center",
            visible: true,
            formatter:function( val,row,index ){

                var user_id_row = '1';
                if( $.cookie('user_id_row_message')){
                    user_id_row =$.cookie('user_id_row_message')
                }
                if( user_id_row.search(val)>=0 ){
                    
                    return '<input type="checkbox" value="'+val+'" checked class="btn-check">';
                }else{
                    
                    return '<input type="checkbox" value="'+val+'" class="btn-check">';
                }
               
                
            }
        },{
            field: 'user_id',
            title: __('用户id'),
            align: 'left',
            sortable:false,
            order:'asc',
            visible:true
        },{
            field: 'user_account',
            title: __('用户名'),
            align: 'center',
            sortable:false,
            order:'asc',
            visible:true
        }, {
            field: 'user_nickname',
            title: __('用户昵称'),
            align: 'center',
            sortable:false,
            order:'asc',
            visible:true
        }, {
            field: 'user_avatar',
            title: __('用户头像'),
            align: 'center',
            visible:true,
            formatter:$handle.imageFormatter
        },{
            field: 'user_gender',
            title: __('用户性别'),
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
            field: "user_realname",
            title: __("真实姓名"),
            align: "center",
            sortable:false,
            order:'asc',
            visible:true
        },
        {
            field: "user_idcard",
            title: __("身份证号"),
            align: "center",
            sortable:false,
            order:'asc',
            visible:true
        },{
            field: "user_idcard_images",
            title: __("身份证照片"),
            align: "center",
            sortable:false,
            order:'asc',
            visible:true,
            formatter:function(val, row, index){
                var imgHtml = '';
                for( var i in val ){
                    if( val[i] ){
                        imgHtml +=$handle.imageOperFatters(val[i]);
                    }
                }
                return imgHtml;

            }
        },{
            field: 'user_certification',
            title: __('实名认证'),
            align: 'center',
            sortable:false,
            order:'asc',
            visible:true,
            formatter:function(val, row, index){
                var r = {
                    "0": '<span class="" data-name="' + "user_certification" + '" data-enable="' + val + '" data-state="0" data-id="' + row.id + '">未验证</span>',
                    "1": '<span class="set-state ui-label ui-label-success" data-name="' + "user_certification" + '" data-enable="' + val + '" data-state="1" data-id="' + row.id + '">已认证</span>',
                    "2": '<span class="set-state ui-label ui-label-default" data-name="' + "user_certification" + '" data-enable="' + val + '" data-state="1" data-id="' + row.id + '">待审核</span>',
                    "3": '<span class="set-state1 ui-label ui-label-default" data-name="' + "user_certification" + '" data-enable="' + val + '" data-state="1" data-id="' + row.id + '">认证失败</span>',
                };
                return r[val];
            }
        },{
            field: "user_mobile",
            title: __("手机号码"),
            align: "center",
            sortable:false,
            order:'asc',
           formatter:function(value, row, index){
             var myreg = /^[1][3,4,5,7,8,9][0-9]{9}$/;
             if (!myreg.test(value)) {
                 return "未绑定";
             } else {
                return value;
              }
            }
        },{
            field: "user_points",
            title: __("用户积分"),
            align: "center",
            sortable:false,
            order:'asc',
            visible:true
        },{
            field: "user_money",
            title: __("用户余额"),
            align: "center",
            sortable:false,
            order:'asc',
            visible:true
        },{
            field: "user_exp_total",
            title: __("经验值"),
            align: "center",
            sortable:false,
            order:'asc',
            visible:true
        },
        {
            field: "user_level_name",
            title: __("会员等级"),
            align: "center",
            sortable:false,
            order:'asc',
            visible:true
        },
        {
            field: "channel_name",
            title: __("渠道名称"),
            align: "center",
            sortable:false,
            order:'asc',
            visible:true
        },
        {
            field: "user_class_name",
            title: __("分类"),
            align: "center",
            sortable:false,
            order:'asc',
            visible:true
        }
        ,{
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
    var $col_model2 = [
        {
            field: "user_id",
            classes: "",
            align: "center",
            visible: true,
            formatter:function( val,row,index ){

                var user_id_row = '1';
                if( $.cookie('user_id_row_message')){
                    user_id_row =$.cookie('user_id_row_message')
                }
                if( user_id_row.search(val)>=0 ){
                    
                    return '<input type="checkbox" value="'+val+'" checked class="btn-check">';
                }else{
                    
                    return '<input type="checkbox" value="'+val+'" class="btn-check">';
                }
               
                
            }
        },{
            field: 'user_id',
            title: __('用户id'),
            align: 'left',
            sortable:false,
            order:'asc',
            visible:true
        },{
            field: 'user_account',
            title: __('用户名'),
            align: 'center',
            sortable:false,
            order:'asc',
            visible:true
        }, {
            field: 'user_nickname',
            title: __('用户昵称'),
            align: 'center',
            sortable:false,
            order:'asc',
            visible:true
        }, {
            field: 'user_avatar',
            title: __('用户头像'),
            align: 'center',
            visible:true,
            formatter:$handle.imageFormatter
        },{
            field: 'user_gender',
            title: __('用户性别'),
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
            field: "user_realname",
            title: __("真实姓名"),
            align: "center",
            sortable:false,
            order:'asc',
            visible:true
        },
        {
            field: "user_idcard",
            title: __("身份证号"),
            align: "center",
            sortable:false,
            order:'asc',
            visible:true
        },{
            field: "user_idcard_images",
            title: __("身份证照片"),
            align: "center",
            sortable:false,
            order:'asc',
            visible:true,
            formatter:function(val, row, index){
                var imgHtml = '';
                for( var i in val ){
                    if( val[i] ){
                 imgHtml +=$handle.imageOperFatters(val[i]);
                  }
                }
                return imgHtml;

            }
        },{
            field: 'user_certification',
            title: __('实名认证'),
            align: 'center',
            sortable:false,
            order:'asc',
            visible:true,
            formatter:function(val, row, index){
                var r = {
                    "0": '<span class="" data-name="' + "user_certification" + '" data-enable="' + val + '" data-state="0" data-id="' + row.id + '">未验证</span>',
                    "1": '<span class="set-state ui-label ui-label-success" data-name="' + "user_certification" + '" data-enable="' + val + '" data-state="1" data-id="' + row.id + '">已认证</span>',
                    "2": '<span class="set-state ui-label ui-label-default" data-name="' + "user_certification" + '" data-enable="' + val + '" data-state="1" data-id="' + row.id + '">待审核</span>',
                };
                return r[val];
            }
        },{
            field: "user_mobile",
            title: __("手机号码"),
            align: "center",
            sortable:false,
            order:'asc',
             formatter:function(value, row, index){
             var myreg = /^[1][3,4,5,7,8,9][0-9]{9}$/;
             if (!myreg.test(value)) {
                 return "未绑定";
             } else {
                return value;
              }
            }
        },{
            field: "user_points",
            title: __("用户积分"),
            align: "center",
            sortable:false,
            order:'asc',
            visible:true
        },{
            field: "user_money",
            title: __("用户余额"),
            align: "center",
            sortable:false,
            order:'asc',
            visible:true
        },{
            field: "user_exp_total",
            title: __("经验值"),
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
    var $col_model3 = [
        {
            field: "user_id",
            classes: "",
            align: "center",
            visible: true,
            formatter:function( val,row,index ){

                var user_id_row = '1';
                if( $.cookie('user_id_row_message')){
                    user_id_row =$.cookie('user_id_row_message')
                }
                if( user_id_row.search(val)>=0 ){
                    
                    return '<input type="checkbox" value="'+val+'" checked class="btn-check">';
                }else{
                    
                    return '<input type="checkbox" value="'+val+'" class="btn-check">';
                }
               
                
            }
        },{
            field: 'user_id',
            title: __('用户id'),
            align: 'left',
            sortable:false,
            order:'asc',
            visible:true
        },{
            field: 'user_account',
            title: __('用户名'),
            align: 'center',
            sortable:false,
            order:'asc',
            visible:true
        }, {
            field: 'user_nickname',
            title: __('用户昵称'),
            align: 'center',
            sortable:false,
            order:'asc',
            visible:true
        }, {
            field: 'user_avatar',
            title: __('用户头像'),
            align: 'center',
            visible:true,
            formatter:$handle.imageFormatter
        },{
            field: 'user_gender',
            title: __('用户性别'),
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
            field: "user_realname",
            title: __("真实姓名"),
            align: "center",
            sortable:false,
            order:'asc',
            visible:true
        },
        {
            field: "user_idcard",
            title: __("身份证号"),
            align: "center",
            sortable:false,
            order:'asc',
            visible:true
        },{
            field: "user_idcard_images",
            title: __("身份证照片"),
            align: "center",
            sortable:false,
            order:'asc',
            visible:true,
            formatter:function(val, row, index){
                var imgHtml = '';
                for( var i in val ){
                    if( val[i] ){
                 imgHtml +=$handle.imageOperFatters(val[i]);
                 }
                }
                return imgHtml;

            }
        },{
            field: 'user_certification',
            title: __('实名认证'),
            align: 'center',
            sortable:false,
            order:'asc',
            visible:true,
            formatter:function(val, row, index){
                var r = {
                    "0": '<span class="" data-name="' + "user_certification" + '" data-enable="' + val + '" data-state="0" data-id="' + row.id + '">未验证</span>',
                    "1": '<span class="set-state ui-label ui-label-success" data-name="' + "user_certification" + '" data-enable="' + val + '" data-state="1" data-id="' + row.id + '">已认证</span>',
                    "2": '<span class="set-state ui-label ui-label-default" data-name="' + "user_certification" + '" data-enable="' + val + '" data-state="1" data-id="' + row.id + '">待审核</span>',
                };
                return r[val];
            }
        },{
            field: "user_mobile",
            title: __("手机号码"),
            align: "center",
            sortable:false,
            order:'asc',
             formatter:function(value, row, index){
             var myreg = /^[1][3,4,5,7,8,9][0-9]{9}$/;
             if (!myreg.test(value)) {
                 return "未绑定";
             } else {
                return value;
              }
            }
        },{
            field: "user_points",
            title: __("用户积分"),
            align: "center",
            sortable:false,
            order:'asc',
            visible:true
        },{
            field: "user_money",
            title: __("用户余额"),
            align: "center",
            sortable:false,
            order:'asc',
            visible:true
        },{
            field: "user_exp_total",
            title: __("经验值"),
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

    var $opt = {

    };

    if ($grid.length > 0) {

        $handle.initEvent().initDom().initGrid($col_model, $opt).initGridEvent();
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

    var user_id_row = new Array();
    var new_user_id_row = new Array();
    $(document).on('click','.btn-check',function(){
        var user_id = $(this).val();
        console.log($(this).prop('checked'));
       
        if($(this).prop('checked')){
            user_id_row.push(user_id);
            $.cookie('user_id_row_message', user_id_row);

            console.log($.cookie('user_id_row_message'));
        }else{
            
            user_id_rows = $.cookie('user_id_row_message');
            user_id_rows = user_id_rows.split(',');
            for(var i in user_id_rows){
                if(user_id_rows[i]!=user_id){
                    new_user_id_row.push(user_id_rows[i]);
                }
            }
            $.cookie('user_id_row_message', new_user_id_row);
            console.log($.cookie('user_id_row_message'));
            user_id_row = new_user_id_row;
        }
        

    })

   

  
});