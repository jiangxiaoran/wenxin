<?php if (!defined('ROOT_PATH')) exit('No Permission');?>

<link rel="stylesheet" href="<?=$this->css('bootstrap-select', true)?>">
    <div class="page-container">
     <div class="main-content">
          <section class="content-header">
            <div class="row">
               <div class="col-sm-4">
                 
                  <ol class="breadcrumb">
                      <li>
                          <a href="javascript:;">定向送红包</a>
                      </li>
                      <li>
                          <strong>会员详情</strong>
                      </li>
                     
                  </ol>
              </div>
              <div class="col-sm-8">
                    <div class="title-action pull-right">
                        <a href="javascript:;" id="btn-refresh" class="btn btn-default">刷新</a>
                    </div>
              </div>
            </div>
             
          </section>
          
          <div class="content-wrap">
              <div class="panel panel-default panel-intro pt-0">
                <div class="panel-body">
                    <div class="tab-content">
                        <div class="tab-pane active" style="display: block !important;">
                            <table id="table" class="text-nowrap"></table>
                        </div>
                    </div>

                </div>


              </div>
          </div>
      
    </div>
    </div>


<script src="<?=$this->js('bootstrap-select', true)?>"></script>

<script>
$(function() {
    var $grid = $("#table");
    var $form = $("#manage-form");
    var $handle = $.extend(handle, {

        callbackGenerate: function(data, oper, $handle, dialogWin) {
            $handle.$api.close();
            return this;
        },
        initGridEvent:function(){
            
        },
        initField: function(rowData) {
            if (rowData.id) {
                $('#user_id').val(rowData.user_id);
                $('#user_account').val(rowData.user_account);
                $('#log_type').val(rowData.log_type);
                $('#store_id').val(rowData.store_id);
                $('#store_name').val(rowData.store_name);
                $('#log_status').val(rowData.log_status);
                $('#log_time').val(rowData.log_time);
              
                this.initState();
            } else {
                this.resetForm();
            }

            return this;
        },

        resetForm: function(t) {
            $('#user_id').val('');
            $('#user_account').val('');
            $('#log_type').val('');
            $('#store_id').val('');
            $('#store_name').val('');
            $('#log_status').val('');
            $('#log_time').val('');
    
            this.initState();

            return this;
        }
    });

    var $col_model = [{
        field: "user_id",
        title: __("用户ID"),
        classes: "ui-ellipsis",
        align: "center",
        visible: true
    },
    {
        field: "user_name",
        title: __("用户名称"),
        classes: "ui-ellipsis",
        align: "center",
        visible: true,
    },
    {
        field: "user_mobile",
        title: __("用户电话"),
        classes: "ui-ellipsis",
        align: "center",
        visible: true
    }, {
        field: "user_gender",
        title: __("用户性别"),
        classes: "ui-ellipsis",
        align: "center",
        visible: true,
        formatter: function(val, row, index) {
            var r = {
                "1": "男",
                "2": "女"
            };
            return r[val];
        }
    }];

    $handle.init($grid, $form, 'code_id', 'Product_Base', 'seller');
    $handle.$url.lists = SYS.CONFIG.index_url +'?mdu=&ctl=Directional_Redenvelopes&met=userLists&typ=json&directional_id='+$.getUrlParam('directional_id');  
    var $opt = {};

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