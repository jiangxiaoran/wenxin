<?php if (!defined('ROOT_PATH')) exit('No Permission');?>
<link rel="stylesheet" href="<?=$this->css('plugins/zTree/css/zTreeStyle/zTreeStyle', true)?>">
<script src="<?=$this->js('plugins/zTree/js/jquery.ztree.all-3.5', true)?>"></script>

<link rel="stylesheet" href="<?=$this->css('bootstrap-select', true)?>">

    <div class="page-container">
     <div class="main-content">
          <section class="content-header">
            <div class="row">
               <div class="col-sm-8">
                 <ol class="breadcrumb">
                      <li>
                          <a href="javascript:;"><?=__('会员')?></a>
                      </li>
                       <li>
                          <strong><?=__('绑定会员')?></strong>
                      </li>
                  </ol>
               
              </div>
              <div class="col-sm-4">
                  <div class="title-action pull-right">
                      <a class="btn btn-default btn-primary btn-defined" id="btn-add"><?=__('继续绑定')?></a>
                  </div>
              </div>
            </div>
             
          </section>
          

          <div class="content-wrap">
              <div class="panel panel-default panel-intro">
                
                <div class="panel-body pt-0">
                    <div class="tab-content">
                         <input type="hidden" id="user_class_id" value="<?php echo i('id');?>">
                          <div class="tab-pane active" style="display: block !important;">
                            <table id="table" class="text-nowrap"></table>
                          </div>
                    </div>

                </div>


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

           var html_con = '<div class="operating" data-id="' + row.id+ '">';
            html_con += '<a href="javascript:;" class="btn-edit" data-toggle="tooltip" data-w="500" data-h="220" title="' + __('删除') + '" data-original-title="' + __('换绑') + '">' + __('换绑') + '</a>';
            html_con += '<a href="javascript:;" class="btn-del" data-toggle="tooltip" data-w="500" data-h="220" title="' + __('删除') + '" data-original-title="' + __('解绑') + '">' + __('解绑') + '</a>';
            html_con += '</div>';
            return html_con;
        },
        //修改、新增
        operate: function(oper, row_id,e) {
            
            var w = this.$w;
            var h = this.$h;

            if (oper == 'edit')
            {
                var title = sprintf(__('换绑'), row_id);
                var data = {
                    oper: oper,
                    rowId: row_id,
                    rowData: this.getRowData(row_id),
                    callback: this.callbackAccess
                };
                url = SYS.CONFIG.index_url + '?ctl=User_Class&met=editClassManage&typ=e&user_id='+row_id;
            }

            if(oper=='add'){
                w = 700;
                h = 600;
              
                var title = sprintf(__('继续绑定'));
                var data = {
                    oper: 'bind',
                    rowId: row_id,
                    rowData: this.getRowData(row_id),
                    callback: this.callbackAccess
                };
                url = SYS.CONFIG.index_url + '?ctl=User_Class&met=userManage&typ=e&user_class_id='+user_class_id;
            }

            data.dialogData = this.$dialogData;

                // 设置高度和宽度信息
                // 设置支付方式的参数
               

            if ($(e.target).data('title'))
            {
                title = $(e.target).data('title');
            }

            $.dialog({
                title: title,
                content: 'url:' + url,
                data: data,
                width: w,
                height: h,
                max: false,
                min: false,
                cache: false,
                lock: true
            });
        },
        del: function (row_ids)
        {
            var $handle = this;
            $.dialog.confirm(__('是否确认解绑？'), function ()
            {
                var send_data =  {}
                send_data.user_id= row_ids;
                Public.ajaxPost(SYS.CONFIG.index_url + '?mdu=account&ctl=User_Info&met=removeClass&typ=json', send_data, function (data)
                {
                    if (data && data.status == 200)
                    {
                        parent.Public.tips({content: __('解绑成功！')});
                        history.go(0)
                    }
                    else
                    {
                        parent.Public.tips({type: 1, content: __('解绑失败！') + data.msg});
                    }
                });
            });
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

            var t = this;
            $('#btn-add').on('click', function(e) {
                e.preventDefault();
                t.operate('add',null, e);
            });
            
            return this;

        },
        initGridEvent: function() {

            
            var e = this.$grid,
            t = this;

            e.on('click', '.operating .btn-edit', function(e) {
                e.preventDefault();
                var i = $(this).parent().data('id');
                t.operate('edit', i, e);
            });
            e.on('click', '.operating .btn-del', function(e) {
                e.preventDefault();
                var id = $(this).parent().data('id');
                t.del(id);
            });
            return this;
       },
        resetForm: function(t) {
           
            this.initState();

            return this;
        }
    });

    var $col_model = [
        {
            field: 'user_id',
            title: __('id'),
            align: 'left',
            visible:true,
        },{
            field: 'user_account',
            title: __('会员账号'),
            align: 'center',
            visible:true
        },{
            field: 'user_nickname',
            title: __('会员名称'),
            align: 'center',
            visible:true
        },{
            field: 'operate',
            title: __('操作'),
            align: 'center',
            formatter:$handle.operFormatter,//按钮
        }];
    
    $handle.init($grid, $form, 'user_id', 'User_Info', 'account');
    $handle.$url.lists =  $handle.ctl + '&met=classLists&typ=json&user_class_id='+user_class_id;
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
            fields: {},
        });

        $handle.initField(api.data.rowData || {}).initState();
    }
});
</script>
