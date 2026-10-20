$(function() {
    function rightsGroupHandle() {
        $('#initCombo').append($('.rightsGroupAuto').val(''));
    };

    function rightsGroupElem(value, options) {
        var el = $('.rightsGroupAuto')[0];
        return el;
    };

    function rightsGroupValue(elem, operation, value) {
        if(operation === 'get') {
            if($('.rightsGroupAuto').getCombo().getValue() !== '') {
                return $(elem).val();
            } else {
                var parentTr = $(elem).parents('tr');
                parentTr.removeData('rightsGroupInfo');

                return '';
            }
        } else if(operation === 'set') {
            $('input', elem).val(value);
        }
    };


    var $grid = $("#table");
    var $form = $("#manage-form");
    var $handle = $.extend(handle, {
         callbackAccess:function(e, t, i, n) {
                
                if ( "edit" == t )
                {
                    
                                //$grid.bootstrapTable("updateByUniqueId", {id:e[this.$priKey], row:e});

                                $grid.bootstrapTable("refresh");
                                i && i.$api.close()
                }
                else if( 'remove' == t ){
                    
                                // $grid.bootstrapTable("remove",this.$priKey,e.id);
                                 $grid.bootstrapTable("refresh");
                                i && i.$api.close()
                }
                else if( 'add' == t ){
                                
                                $grid.bootstrapTable("refresh");
                                // $grid.bootstrapTable("insertRow",{index:0, row:e});
                                i && i.$api.close()
                }
                else
                {
                                i && i.$api.close()
                }
        },
        operFormatter : function (value, row, index){
            // var html_con = '<div class="operating" data-id="' + row.id + '"><a href = "javascript:;" class="btn-editone" title="' + __('修改') + '" data-w="700">' + __('修改') + '</a><a href = "javascript:;" class="btn-delone" title="' + __('删除') + '">' + __('删除') + '</a></div>';
            // return html_con;
            var html_con = '';

            if(row.id != 10001){
                var html_con = '<div class="operating" data-id="' + row.id + '"><a href = "javascript:;" class="btn-editone" title="' + __('修改') + '" data-w="700">' + __('修改') + '</a>';
                    html_con+= '<a href = "javascript:;" class="btn-delone" title="' + __('删除') + '">' + __('删除') + '</a></div>';
            }

         
            return html_con;
        },

        statusFormatter: function(e, t, i, f ) {
            var status = [__("锁定"),__("未激活"),__("已激活")];
            r = __(status[e]),
                o = 0 == e ? 'label-default' : 'label-success';

            return '<span class="label ' + o + ' set-status" data-enable="' + e + '" data-id="' + t.id + '" data-name="' + f + '" >' + r + '</span>';
        },

        //修改、新增
        operate: function (oper, row_id, e)
        {
            var url = this.$url.manage

            if (oper == 'add')
            {
                var title = __('新增');

                if (row_id)
                {
                    var data = {oper: oper, rowId: row_id, rowData: this.getRowData(row_id), callback: this.callback.bind(this)};


                    url = url + '&' + this.$priKey + '=' + data['rowData'][this.$priKey];
                }
                else
                {
                    var data = {oper: oper, callback:  this.callbackAccess};
                }

                url = url + '&is_admin=1';  //添加管理员
            }
            else if (oper == 'operate')
            {
                var title = __('操作');

                if (row_id)
                {
                    var data = {oper: oper, rowId: row_id, rowData: this.getRowData(row_id), callback: this.callback.bind(this)};
                    url = url + '&' + this.$priKey + '=' + data['rowData'][this.$priKey];
                }
                else
                {
                    var data = {oper: oper, callback: this.callback.bind(this)};
                }

                url = this.$url.operate;
            }
            else if (oper == 'detail')
            {
                var title = __('操作');

                if (row_id)
                {
                    var data = {oper: oper, rowId: row_id, rowData: this.getRowData(row_id), callback: this.callback.bind(this)};
                    url = url + '&' + this.$priKey + '=' + data['rowData'][this.$priKey];
                }
                else
                {
                    var data = {oper: oper, callback: this.callback.bind(this)};
                }

                url = this.$url.detail;
            }
            else
            {
                var title = __('修改');

                var data = {oper: oper, rowId: row_id, rowData: this.getRowData(row_id), callback: this.callback.bind(this)};
                url = SYS.CONFIG.index_url + '?ctl=User_Base&met=manage&is_admin=1&' + this.$priKey + '=' + data['rowData'][this.$priKey];
               
            }

            var w = this.$w;
            var h = this.$h;
            data.dialogData = this.$dialogData;

            if ($(e.target).data('title'))
            {
                title = $(e.target).data('title');
            }

            if ($(e.target).data('w'))
            {
                w = $(e.target).data('w');
            }

            if ($(e.target).data('h'))
            {
                h = $(e.target).data('h');
            }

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
        },


        initDom: function() {

            window.rightsGroupCombo = Business.categoryCombo($('.rightsGroupAuto'), {
                editable: true,
                extraListHtml: '',
                addOptions: {
                    value: -1,
                    text: __('选择类别')
                },
                defaultSelected: 0,
                trigger: false
            }, 'rights_group_id');

            return this;
        },

        initEvent: function() {

            $('#btn-add').on('click', function(e) {
                e.preventDefault();
                $handle.operate('add', null, e);
            });

            $('#btn-right-group').click(function(){


                var title = __('角色权限设置');
                var url   = SYS.CONFIG.index_url + '?mdu=&ctl=Rights_Group&met=index&typ=e';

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

            //设置状态
            $grid.on('click', '.set-rights:not(.ui-icon-disabled)', function (e)
            {
                e.stopPropagation();
                e.preventDefault();

                var that = $(this);
                var id = $(this).data('id');
                var rights_id = $(this).data('group-rights-id');
                var callback = $handle.setRightsGroupHtml;

                var w = $(window).width() * 0.8;
                var h = $(window).height() * 0.8;

                var url   = SYS.CONFIG.index_url + '?mdu=account&ctl=User_Base&met=rights&typ=e&user_id=' + id + '&group_rights_id=' + rights_id;

                $.dialog({
                    title: __('修改权限组'),
                    content: 'url:' + url,
                    data: {'user_id': id, 'group_rights_id':rights_id},
                    width: w,
                    height: h,
                    max: true,
                    min: false,
                    cache: false,
                    lock: true,
                    ok:function () {
                        if (callback && "function" == typeof callback) {
                            var e = this.content;
                            var rights_group_id = e.rightsGroupIds;
                            var text = callback(rights_group_id);
                            // AJAX操作修改权限

                            Public.ajaxPost(SYS.CONFIG.index_url + '?mdu=account&ctl=User_Info&met=editRightGroupIds&typ=json', {
                                user_id: id,
                                rights_group_id: rights_group_id.join(',')
                            }, function (data) {
                                if (data && data.status == 200) {
                                    that.data('group-rights-id', rights_group_id.join(','));
                                    that.html(text);
                                    parent.Public.tips({content: __('权限修改成功！')});
                                } else {
                                    parent.Public.tips({type: 1, content: __('权限修改失败！') + data.msg});
                                }
                            });

                        }
                    }
                });
            });

            return this;
        },
        setRightsGroupHtml:function (val) {
            var defaultPage = Public.getDefaultPage();
            var $group_list = defaultPage.SYSTEM.rightsGroupList;
            var temp = ['默认权限'];

            for(var i=0; i < $group_list.length;i++){

                $group_list[i].text = $group_list[i].rights_group_name;
                if($.inArray($group_list[i].rights_group_id, val) !== -1) {
                    temp.push($group_list[i].rights_group_name);
                };

            }
            return  temp.join(',');
        },

        initField: function(rowData) {
            //

            var defaultPage = Public.getDefaultPage();


            if (rowData.id) {
                $('#user_id').val(rowData.user_id);
                $('#user_account').val(rowData.user_account);
                $('#user_password').val(rowData.user_password);
                $('#user_nickname').val(rowData.user_nickname);
                $("input[name='user_state'][value='" + rowData.user_state + "']").click();
                $('#user_avatar').val(rowData.user_avatar);
                $('#user_avatar').siblings('img').prop('src', rowData.user_avatar);

                //$('#' + this.$priKey).attr("readonly", "readonly");
                //$('#' + this.$priKey).addClass('ui-input-dis');
                this.initState();
            }else{
                $('#user_id').val('');
                $('#user_account').val('');
                $('#user_password').val('');
                $('#user_nickname').val('');
                $("input[name='user_state'][value='1']").click();
                $('#user_avatar').val('');
                $('#user_avatar').siblings('img').prop('src', '');
                this.resetForm();
            }
            return this;
        },

        resetForm: function(t) {

            $('#user_id').val('');
            $('#user_account').val('');
            $('#user_password').val('');
            $('#user_nickname').val('');
            $("input[name='user_state'][value='1']").click();
            $('#user_avatar').val('');
             $('#user_avatar').siblings('img').prop('src', '');
            this.initState();

            return this;
        }
    });

    var $col_model = [
        {
            field: "user_id",
            title: __("用户ID"),
            align: 'left',
            sortable:false,
            order:'asc',
            visible:true,
           
        },
        {
            field: "user_account",
            title: __("用户名"),
            align: 'center',
            sortable:false,
            order:'asc',
            visible:true
        },
        {
            field: "rights_group_id",
            title: __("权限组"),
            align: 'center',
            ortable:false,
            order:'asc',
            visible:true,
            formatter: function(val, row, index) {
                var defaultPage = Public.getDefaultPage();
                var $group_list = defaultPage.SYSTEM.rightsGroupList;
                var temp = ['默认权限'];

                for(var i=0; i < $group_list.length;i++){

                    $group_list[i].text = $group_list[i].rights_group_name;
                    if($.inArray($group_list[i].rights_group_id, val) !== -1) {

                        temp.push($group_list[i].rights_group_name);
                    };

                }

                var cls = 'label-success';
                if(row.user_id=="10001")
                {
     return '<span class="set-right label ' + cls + '" data-group-rights-id="' + val + '" data-id="' + row.id + '">' + temp.join(',') + '</span>';
            
                }else{
     return '<span class="set-rights label ' + cls + '" data-group-rights-id="' + val + '" data-id="' + row.id + '">' + temp.join(',') + '</span>';
            
                }
           }
        },
        {
            field: "user_state",
            title: __("状态"),
            ortable:false,
            order:'asc',
            align: 'center',
            visible:true,
            formatter: $handle.statusFormatter

        },
        {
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
    $handle.$url.lists = $handle.$url.lists + "&subsite_flag=1";
    $handle.init($grid, $form, 'user_id', 'User_Info','account');

    var $opt = {
        queryParams: function(params) {
            return $.extend({},{
                rows:params.pageSize,
                page:params.pageNumber,
                sidx:params.sortName,
                sord:params.sortOrder,
                'user_is_admin' : 1,
                'user_admin_type' : 1,
            });
        },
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
    if($("#user_account").val()){
        $("#user_account").attr("readonly",true);
    }

});