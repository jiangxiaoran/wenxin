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
    var row_id;
    var $handle = $.extend(handle, {

        //修改、新增
        operate: function (oper, row_id, e)
        {
            var url = SYS.CONFIG.index_url + '?mdu=account&ctl=User_Info&met=manage&typ=e';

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
                    var data = {oper: oper, callback: this.callback.bind(this)};
                }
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
                url = url + '&' + this.$priKey + '=' + data['rowData'][this.$priKey];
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

        operFormatter : function (val, row, index){
            var html_con = '<div class="operating" data-id="' + row.id + '"><a href="javascript:;"" class="btn-editone" data-toggle="tooltip" title="' + __('编辑') + '" data-original-title="' + __('编辑') + '">' + __('编辑') + '</a><a href="javascript:;"" class="btn-delone" data-toggle="tooltip" title="' + __('删除') + '" data-original-title="' + __('删除') + '">' + __('删除') + '</a></div>';
            return html_con;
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

            $('#btn-right-group').click(function(){


                var title = __('角色权限设置');
                var url   = SYS.CONFIG.index_url + '?mdu=seller&ctl=Store_EmployeeRightsGroup&met=index&typ=e';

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
            $grid.on('click', '.set-rights:not(.disabled)', function (e)
            {
                e.stopPropagation();
                e.preventDefault();

                var that = $(this);
                var id = $(this).data('id');
                var rights_id = $(this).data('group-rights-id');
                var callback = $handle.setRightsGroupHtml;

                var w = $(window).width() * 0.8;
                var h = $(window).height() * 0.8;

                var url   = SYS.CONFIG.index_url + '?mdu=seller&ctl=User_Base&met=rights&typ=e&user_id=' + id + '&group_rights_id=' + rights_id;

                $.dialog({
                    title: __('修改权限组'),
                    content: 'url:' + url,
                    data: {'user_id': id, 'group_rights_id': rights_id},
                    width: w,
                    height: h,
                    max: true,
                    min: false,
                    cache: false,
                    lock: true,
                    ok: function () {
                        if (callback && "function" == typeof callback) {
                            var e = this.content;
                            var rights_group_id = e.rightsGroupIds;
                            var text = callback(rights_group_id);
                            // AJAX操作修改权限

                            Public.ajaxPost(SYS.CONFIG.index_url + '?mdu=seller&ctl=Store_Employee&met=editRightGroupIds&typ=json', {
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
            var $group_list = defaultPage.SYSTEM.employeeRightsGroupList;
            var temp = [];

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
                $('#user_key').val(rowData.user_key);
                $('#user_salt').val(rowData.user_salt);
                $('#user_token').val(rowData.user_token);
                $('#rights_group_id').val(rowData.rights_group_id);
                $('#user_is_admin').bootstrapSwitch('state', rowData.user_is_admin);
                $('#store_id').val(rowData.store_id);

                //$('#' + this.$priKey).attr("readonly", "readonly");
                //$('#' + this.$priKey).addClass('ui-input-dis');
                this.initState();
            }else{

                this.resetForm();
            }

            $("#rights_group_id").select2({
                //createSearchChoice:function(term, data) { if ($(data).filter(function() { return this.text.localeCompare(term)===0; }).length===0) {return {id:term, text:term};} },
                width: "100%",
                multiple: true,
                data: defaultPage.SYSTEM.employeeRightsGroupList
            });

            return this;
        },

        resetForm: function(t) {

            $('#user_id').val('');
            $('#user_account').val('');
            $('#user_password').val('');
            $('#user_nickname').val('');
            $("input[name='user_state'][value='1']").click();
            $('#user_key').val('');
            $('#user_salt').val('');
            $('#user_token').val('');
            $('#rights_group_id').val('');
            $('#user_is_admin').bootstrapSwitch('state', 0);
            $('#store_id').val('');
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
        title: __("用户ID"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "user_account",
        title: __("用户名"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "user_nickname",
        title: __("用户昵称"),
        classes: "",
        align: "center",
        visible: true,
        editable: true,
        //nameExt:'<small id="batchStorage">(批量)</small>',
        edittype:'custom',
        editoptions:{custom_element: rightsGroupElem, custom_value: rightsGroupValue, handle: rightsGroupHandle, trigger:'ui-icon-triangle-1-s'}
    }, {
        field: "rights_group_id",
        title: __("权限组"),
        classes: "",
        align: "center",
        visible: true,
        formatter: function (val, row, index) {
            var defaultPage = Public.getDefaultPage();
            var $group_list = defaultPage.SYSTEM.employeeRightsGroupList;
            var temp = [];

            for (var i = 0; i < $group_list.length; i++) {

                $group_list[i].text = $group_list[i].rights_group_name;
                if ($.inArray($group_list[i].rights_group_id, val) !== -1) {

                    temp.push($group_list[i].rights_group_name);
                }
                ;

            }


            var cls = 'label-success';

            return '<span class="set-rights label ' + cls + '" data-group-rights-id="' + val + '" data-id="' + row.id + '">' + temp.join(',') + '</span>';
        }
    }, {
        field: "user_state",
        title: __("状态"),
        classes: "",
        align: "center",
        visible: true,
        formatter: $handle.statusFormatter
    }];

    $handle.init($grid, $form, 'user_id', 'Store_Employee', 'seller');

    var $opt = {navStatus:false, cellEdit:true,
        loadComplete: function (response)
        {
            if (response && response.status == 200)
            {
                var gridData = {};
                data = response.data;
                for (var i = 0; i < data.items.length; i++)
                {
                    var item = data.items[i];
                    item['id'] = item[$handle.$priKey];
                    gridData[item[$handle.$priKey]] = item;

                    var tempId = i + 1;
                    $('#' + tempId).data('rightsGroupInfo', {
                        id: item.id,
                        name: item.user_nickname
                    })

                }

                $grid.data('gridData', gridData);
            }
            else
            {
                var msg = response.status === 250 ? ($handle.searchFlag ? __('没有满足条件的结果哦！') : __('没有数据哦！')) : response.msg;
                parent.Public.tips({type: 2, content: msg});
            }

            var re_records = $grid.getGridParam('records');
            if (re_records==0 || re_records==null)
            {
                if ($grid.parent().find(".norecords").length < 1)
                {
                    $grid.parent().append(__('<div class="norecords">没有符合数据</div>'));
                }


                $(".norecords").show();
            }
            else
            {
                //如果存在记录，则隐藏提示信息。
                $(".norecords").hide();
            }
        },
        afterEditCell: function (rowid,name,val,iRow,iCol){
            //THISPAGE.curID = rowid;
            if(name==='user_nickname') {
                $("#"+iRow+"_user_nickname", $grid).val(val);
                //setTimeout(function(){ $('.rightsGroupAuto').trigger('click'); }, 10)	//自动下拉显示
                window.rightsGroupCombo.selectByText(val);
                // _updateGoodsInfo();
            };

        }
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