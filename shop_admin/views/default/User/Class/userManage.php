<?php if (!defined('ROOT_PATH')) {exit('No Permission');}?>
<style type="text/css">
    body {
        background-color: #fff;
        min-width: 200px;
    }
</style>
<div id="manage-wrap">
    <div class="manage-edit-box">
        <form class="form-inline title-form">
        <div class="row" style="height: 0px;">
            <div class="col-sm-12" style="display: flex;flex-direction: row;align-items: center;">
                <div class="form-group" style="display: flex;flex-direction: row;align-items: center;">
                    <label class="form-label" for="user_id"><?=__('用户ID')?>:</label>
                    <input type="text" class="form-control input-text" name="user_id" oninput="value=value.replace(/[^\d]/g,'')" placeholder="" autocomplete="off"  >
                </div>

                <div class="form-group" style="display: flex;flex-direction: row;align-items: center;">
                    <label class="form-label" for="user_account"><?=__('用户名')?>:</label>
                    <input type="text" class="form-control input-text" name="user_account" placeholder="" autocomplete="off"  >
                </div>

              

                <div class="btn-group form-group-xy" style="margin-top:-15px;">
                    <a class="btn btn-default btn-primary btn-defined" id="btn-search"><?=__('查询')?></a>
                   
                </div>
              
            </div>
        </div>
        </form>
        <div class="box-main">

            <form method="post" enctype="multipart/form-data" id="manage-form" name="manage-form" class="form-horizontal">
                
            <input type="hidden" id="user_class_id" name="user_class_id" value="<?=s("user_class_id")?>" >

         
                

            </form>
            <div class="form-group flex-row">
                   <table id="table" class="text-nowrap"></table>
            </div>
        </div>
    </div>
</div>

<script type="text/javascript">
    
$(function() {
    var user_class_id = $('#user_class_id').val();
    var $grid = $("#table");
    var $form = $("#manage-form");
    var $handle = $.extend(handle, {
        initDom: function() {
            return this;
        },

        initEvent: function() {

            return this;
        },
        callbackAccess:function(e, t, i, n) {
                
               
             history.go(0)
                              
        },
        //修改、新增
        operFormatter: function(val, row, index) {

        
        },
        //修改、新增
        operate: function(oper, row_id,e) {
            
           
        },
        

        initField: function(rowData) {
            if (rowData.id) {
              
                this.initState();
            } else {
                this.resetForm();
            }

            return this;
        },
        initEvent: function() {
            var e = this.$grid,
                t = this;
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
            return this;

        },
        initGridEvent: function() {

            
          
            return this;
       },
        resetForm: function(t) {
           
            this.initState();

            return this;
        },
        onCheck:function(row){
          console.log(row);       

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
                if( $.cookie('user_id_row')){
                    user_id_row =$.cookie('user_id_row')
                }
                if( user_id_row.search(val)>=0 ){
                    
                    return '<input type="checkbox" value="'+val+'" checked class="btn-check">';
                }else{
                    
                    return '<input type="checkbox" value="'+val+'" class="btn-check">';
                }
               
                
            }
        },{
            field: 'user_id',
            title: __('ID'),
            align: 'center',
            visible:true,
            width:220
        },{
            field: 'user_account',
            title: __('会员账号'),
            align: 'center',
            visible:true,
            width:220
        },{
            field: 'user_nickname',
            title: __('会员名称'),
            align: 'center',
            visible:true,
            width:220
        }];
    
    $handle.init($grid, $form, 'user_id', 'User_Info', 'account');
    $handle.$url.lists =  $handle.ctl + '&met=classListsNo&typ=json&user_class_id='+user_class_id;
    var $opt = {
        
    };


    if ($grid.length > 0) {
        $handle.initDom().initEvent().initGrid($col_model, $opt).initGridEvent();
    }

    // //manage
    // if (frameElement && frameElement.api) {
    //     //var curRow, curCol, curArrears;
    //     var api = frameElement.api;

    //     $handle.initPopBtns(api, {
    //         fields: {},
    //     });

    //     $handle.initField(api.data.rowData || {}).initState();
    // }

  
    
});
</script>
<script type="text/javascript">
    
    var user_id_row = new Array();

    $(document).on('click','.btn-check',function(){
        var user_id = $(this).val();
        console.log($(this).prop('checked'));
        if($(this).prop('checked')){
            user_id_row.push(user_id);
            $.cookie('user_id_row', user_id_row);

            console.log($.cookie('user_id_row'));
        }else{
            var new_user_id_row = new Array();
            user_id_rows = $.cookie('user_id_row');
            user_id_rows = user_id_rows.split(',');
            for(var i in user_id_rows){
                if(user_id_rows[i]!=user_id){
                    new_user_id_row.push(user_id_rows[i]);
                }
            }
            $.cookie('user_id_row', new_user_id_row);
            console.log($.cookie('user_id_row'));
            user_id_row = new_user_id_row;
        }
        

    })
</script>
<script type="text/javascript">
    var curRow, curCol, curArrears, $_form = $("#manage-form"), $api = frameElement.api, oper = $api.data.oper, rowData = $api.data.rowData || {}, callback = $api.data.callback;

    initPopBtns();
    initField();

    function initField()
    {
        
        
    }
    function initPopBtns()
    {   

        var btn = "bind" == oper ? [__("保存"), __("关闭")] : [__("确定"), __("取消")];
        $api.button({
            id: "confirm", name: btn[0], focus: !0, callback: function ()
            {
                postData(oper);
                return $_form.trigger("submit"), !1;
            }
        }, {id: "cancel", name: btn[1]})
    }

    function postData(oper)
    {
        $_form.validate({
            ignore: ':hidden',
            theme: 'yellow_bottom',
            timely: 1,
            stopOnError: true,
            fields: {
                //'keyword_find': 'required;'
            },
            submitHandler: function (form)
            {   
            var send_data =  {}
            //通用设置
            send_data['user_class_id']       = $("#user_class_id").val();
            send_data['user_id_row']   = $.cookie('user_id_row').split(',');
                var me = this;
                // 提交表单之前，hold住表单，防止重复提交
                
                var n =  __("审核");
                Public.ajaxPost(SYS.CONFIG.index_url + '?mdu=account&ctl=User_Info&met=bindClassUser&typ=json', send_data, function (data)
                {

                    if (data && data.status == 200)
                    {

                        parent.Public.tips({content: __('绑定成功！')});
                        callback && "function" == typeof callback && callback(send_data, 'bind', window)
                        
                    }
                    else
                    {
                        parent.Public.tips({type: 1, content: __('绑定失败！') + data.msg});
                    }
                });
            },
        });

    }

    function cancleGridEdit()
    {
        null !== curRow && null !== curCol && ($grid.jqGrid("saveCell", curRow, curCol), curRow = null, curCol = null)
    }
</script>