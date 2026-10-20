<?php if (!defined('ROOT_PATH')) {exit('No Permission');}?>
<style type="text/css">
    body {
        background-color: #fff;
        min-width: 200px;
    }
</style>
<div id="manage-wrap">
    <div class="manage-edit-box">
        <div class="box-main">
            <form method="post" enctype="multipart/form-data" id="manage-form" name="manage-form">
                <input type="hidden" class="form-control" name="user_id" id="user_id"  placeholder="用户id" autocomplete="off" />

                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="user_account">用户名：</label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="user_account" id="user_account"  placeholder="用户名" autocomplete="off" />
                    </div>
                    
                </div>
                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="user_password">密码：</label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="user_password" id="user_password"  placeholder="密码" autocomplete="off" />
                    </div>
                    
                </div>

                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="user_mobile"><?=__('手机号码：')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="user_mobile" id="user_mobile"  placeholder="<?=__('手机号码(mobile)')?>" autocomplete="off" />
                    </div>
                    
                </div>

            
                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="user_state">用户状态：</label>
                    <div class="col-8">
<!--                        <label class="col-form-label col-radio-label" title="锁定" for="user_state_0 "><input class="cbr cbr-success" id="user_state_0" name="user_state" value="0" type="radio"  >锁定</label>-->
                        <label class="col-form-label col-radio-label" title="未激活" for="user_state_1"><input class="cbr cbr-success" id="user_state_1" name="user_state" value="1" type="radio" checked >未激活</label>
                        <label class="col-form-label col-radio-label" title="已激活" for="user_state_2"><input class="cbr cbr-success" id="user_state_2" name="user_state" value="2" type="radio"  >已激活</label>
                    </div>
                    
                </div>
                
               
                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="user_avatar">头像：</label>
                    <div class="col-8">
                        <a href="#"  data-toggle="image" class="img-thumbnail picture_upload_replace" id="voucher_image_upload_replace_id" data-target="user_avatar">
                            <input type="hidden" class="form-control" name="user_avatar" id="user_avatar"
                                   value="" placeholder="头像" autocomplete="off"/>
                            <img  src=""  data-placeholder="" width="50" height="50" data-toggle="tooltip" /></a>
                    </div>
                    
                </div>
              
                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="user_gender"><?=__('性别：')?></label>
                    <div class="col-8">
                        <label class="col-form-label col-radio-label" title="男" for="user_gender_1"><input class="cbr cbr-success form-control" id="user_gender_1" name="user_gender" value="1" type="radio" checked >男</label><label class="col-form-label col-radio-label" title="女" for="user_gender_2"><input class="cbr cbr-success form-control" id="user_gender_2" name="user_gender" value="2" type="radio"  >女</label>
                    </div>
                    
                </div>
               
                

            </form>
        </div>
    </div>
</div>

<script type="text/javascript" src="<?= $this->js('plugins/plupload/plupload.full.min', true) ?>"></script>
<script type="text/javascript" src="<?= $this->js('img-upload') ?>"></script>
<script src="<?=$this->js('modules/seller/product/product_select_pic')?>"></script>
<!-- <script src="<?=$this->js('modules/subsite/subsite_user')?>"></script> -->


<script type="text/javascript">
$(function() {
    var $grid = $("#table");
    var $form = $("#manage-form");
    var $handle = $.extend(handle, {
        operFormatter: function(val, row, index) {

            var html_con = '<div class="operating" data-id="' + row.id + '"><a href="javascript:;" class="btn-editone" data-w="700" data-h="500"data-toggle="tooltip" title="编辑" data-original-title="编辑">编辑</a><a href="javascript:;" class="btn-delone" data-toggle="tooltip" title="删除" data-original-title="删除">删除</a></div>' ;

            return html_con;
        },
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
                    var data = {oper: oper, callback: this.callback.bind(this)};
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
                url = url + '&is_admin=1&' + this.$priKey + '=' + data['rowData'][this.$priKey];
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
            return this;
        },
        initGridEvent: function() {

            $grid.on('click', '.operating .btn-editone', function(e) {
            
                e.preventDefault();
                var i = $(this).parent().data('id');
                $handle.operate('edit', i, e);
            });

             $grid.on('click', '.operating .btn-delone', function(e) {
            
                e.preventDefault();
                var i = $(this).parent().data('id');
                $handle.del(i + '', e);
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

                var url   = SYS.CONFIG.index_url + '?mdu=subsite&ctl=Rights_Group&met=select&typ=e&user_id=' + id + '&group_rights_id=' + rights_id;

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
                        var e = this.content;
                        var rights_group_id = e.rightsGroupIds;
                       
                        Public.ajaxPost(SYS.CONFIG.index_url + '?mdu=subsite&ctl=Rights_Group&met=editRightGroupIds&typ=json', {
                            user_id: id,
                            rights_group_id: rights_group_id.join(',')
                        }, function (data) {
                            if (data && data.status == 200) {
                                $grid.bootstrapTable("updateByUniqueId", {id:id, row:data.data});
                                parent.Public.tips({content: __('权限修改成功！')});
                            } else {
                                parent.Public.tips({type: 1, content: __('权限修改失败！') + data.msg});
                            }
                        });
                        
                    }
                });
            });


            $grid.on('click', '.set-subsite:not(.ui-icon-disabled)', function (e)
            {
                e.stopPropagation();
                e.preventDefault();

                var that = $(this);
                var id = $(this).data('id');
                var subsite_id = $(this).data('subsite-id');
                var callback = $handle.setSubsite;

                var w = $(window).width() * 0.8;
                var h = $(window).height() * 0.8;

                var url   = SYS.CONFIG.index_url + '?mdu=subsite&ctl=Subsite_Base&met=get&typ=e&subsite_id=' + subsite_id;

                $.dialog({
                    title: __('设置分站'),
                    content: 'url:' + url,
                    data: {'user_id': id, 'subsite_ids':subsite_id},
                    width: 400,
                    height: 200,
                    max: true,
                    min: false,
                    cache: false,
                    lock: true,
                    ok:function () {
                        var e = this.content;
                        if (callback && "function" == typeof callback) {
                            console.log( e );
                             callback(e.subsite_id, id);
                        }
                    }
                });
            });


            return this;
        },


        setSubsite: function (subsite_id,user_id ) {
            var url = sprintf("%s?mdu=%s&ctl=%s&met=%s&typ=json", SYS.CONFIG.index_url, 'subsite','Subsite_User', 'setSubsite');
            Public.ajaxPost(url, {subsite_id:subsite_id,user_id:user_id}, function (res)
            {
                if (res && res.status == 200)
                {
                    Public.tips({content: res.msg});
                    $grid.bootstrapTable("updateByUniqueId", {id:res.data.user_id, row:res.data});
                }
                else
                {
                    Public.tips({type: 1, content: res.msg});
                }
            });
        },
        initField: function(rowData) {
            

            var defaultPage = Public.getDefaultPage();

            if (rowData.id) {
                $('#user_id').val(rowData.user_id);
                $('#user_account').val(rowData.user_account);
                $('#user_password').val(rowData.user_password);
                $('#user_nickname').val(rowData.user_nickname);
                $("input[name='user_state'][value='" + rowData.user_state + "']").click();
                $('#user_mobile').val(rowData.user_mobile);
                $('#user_avatar').val(rowData.user_avatar);
                $('#user_avatar').siblings('img').prop('src', rowData.user_avatar);
                
                //$('#' + this.$priKey).attr("readonly", "readonly");
                //$('#' + this.$priKey).addClass('ui-input-dis');
                this.initState();
            }else{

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
            $('#user_mobile').val('');
            $('#user_avatar').val('');
            this.initState();

            return this;
        }
         
    });

    var $col_model = [

        
        {
            field: "user_id",
            title: "用户ID",
            align: 'left',
            sortable:false,
            order:'asc',
            visible:true
         
        },
        {
            field: "user_account",
            title: "用户名",
            align: 'center',
            sortable:false,
            order:'asc',
            visible:true
        },
        {
            field: "rights_group_id",
            title: "权限组",
            align: 'center',
            ortable:false,
            order:'asc',
            visible:true,
            formatter: function(val, row, index) {
                var text = '设置权限组'
                if( row.rights_group_name ){
                    text = row.rights_group_name;
                }
                var cls = 'label-success';

                return '<span class="set-rights label ' + cls + '" data-group-rights-id="' + val + '" data-id="' + row.id + '">' + text + '</span>';
            }
        },
        {
            field: "subsite_id",
            title: "分站",
            ortable:false,
            order:'asc',
            align: 'center',
            visible:true,
            formatter: function(val, row, index) {
                var text = '设置分站'
                if( row.subsite_name ){
                    text = row.subsite_name;
                }
                var cls = 'label-success';

                return '<span class="set-subsite label ' + cls + '" data-subsite-id="' + val + '" data-id="' + row.id + '">' + text + '</span>';
            }
        },
        {
            field: "user_state",
            title: "状态",
            ortable:false,
            order:'asc',
            align: 'center',
            visible:true,
           formatter: $handle.statusFormatter

        },
        {
            field: 'operate',
            title: '操作',
            align: 'center',
            formatter:$handle.operFormatter,//按钮
            width: 150,
            sortable:false,
            order:'asc',
            visible:true
        }

    ];

    $handle.$url.lists = $handle.$url.lists + "&subsite_flag=1"
    $handle.init($grid, $form, 'user_id', 'Subsite_User', 'subsite');

    var $opt = {
        postData: {'user_is_admin':1,'subsite_flag':1}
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
</script>
