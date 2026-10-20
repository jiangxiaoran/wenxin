<?php if (!defined('ROOT_PATH')) exit('No Permission');?>
<link rel='stylesheet' href='<?=$this->css('bootstrap-select', true)?>'>
<style>
    .dropdown-menu>.active>a, .dropdown-menu>.active>a:focus, .dropdown-menu>.active>a:hover {
        background-color: #F4F6FF !important;
        color: #000;
    }
</style>
    <div class='page-container'>
     <div class='main-content'>
          <section class='content-header'>
            <div class='row'>
               <div class='col-sm-8'>
                  <ol class='breadcrumb'>
                      <li>
                          <a href='javascript:;'><?=__('交易')?></a>
                      </li>
                      <li>
                          <strong><?=__('订单管理')?></strong>
                      </li>
                  </ol>
              </div>
              <div class='col-sm-4'>
                    <div class='title-action pull-right'>

                    </div>
              </div>
            </div>

          </section>
          <div class='content-wrap'>
              <div class='panel panel-default panel-intro'>
                  <div class='panel-body pt-0'>
                    <div class='tab-content'>
                        <div class='tab-pane active' id="order-content" >
                              <form class='form-inline title-form' style="margin-top: 10px">
                                 <input type="hidden" name="act_order_state_id"  value=""  id="act_order_state_id">
                                 <div class='row'>
                                    <div class='col-sm-12'>
                                        <div class='form-group'>
                                            <label class='form-label' name='<?=__('订单编号')?>' for='order_id'><?=__('订单编号')?>:</label>
                                            <input type='input' class='form-control input-text' name='order_id' placeholder='' autocomplete="off"  >
                                        </div>

                                        <div class='btn-group'>
                                            <a class='btn btn-default btn-primary btn-defined' id='btn-search'><?=__('查询')?></a>
                                        </div>
                                    </div>
                                 </div>

                              </form>
                        </div>

                        <div class='tab-pane active' style='display: block !important;'>
                            <table id='table' class="text-nowrap"></table>
                        </div>

                    </div>

                </div>
              </div>
          </div>

    </div>
    </div>
<script src='<?=$this->js('bootstrap-select', true)?>'></script>
<script>
    $(function() {
        var $grid = $('#table');
        var $form = $('#manage-form');
        var $query = Public.urlParam();
        var $handle = $.extend(handle, {});
        var $col_model = [
            {
                field: 'order_id',
                title: __('订单Id'),
                align: 'left',
                visible:true
            },{
                field: 'buyer_name',
                title: __('买家名称'),
                align: 'center',
                visible:true
            },{
                field: 'store_name',
                title: __('店铺名称'),
                align: 'center',
                visible:true
            },{
                field: 'rider_name',
                title: __('骑手名称'),
                align: 'center',
                visible:true
            },{
                field: 'error_content',
                title: __('异常内容'),
                align: 'center',
                visible:true
            },{
                field: 'error_image',
                title: __('异常图片'),
                align: 'center',
                visible:true,
                formatter:function(value, row, index){
                    if(value){
                        return '<img src="'+value+'"  width="35px" vertical-align:middle" />';
                    }

                }
            },{
                field: 'add_time',
                title: __('添加时间'),
                align: 'center',
                visible:true
            }];
        $handle.init($grid, $form, 'id', 'Order_Error', 'catering');
        var $opt = {
            pageSize:10,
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

