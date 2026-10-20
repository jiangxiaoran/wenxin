<?php if (!defined('ROOT_PATH')) {exit('No Permission');}?>
<script type="text/javascript" src="https://cdn.bootcss.com/bootstrap-datetimepicker/4.17.47/js/bootstrap-datetimepicker.min.js"></script>
<div class="page-container">
    <div class="main-content">
        <section class="content-header">
            <div class="row">
               <div class="col-sm-4">

                  <ol class="breadcrumb">
                      <li>
                          <a href="javascript:;"><?= __('交易') ?></a>
                      </li>
                      <li>
                          <strong><?= __('咨询管理') ?></strong>
                      </li>
                  </ol>
              </div>
              <div class="col-sm-8">
                  <div class="title-action pull-right">

                  </div>
              </div>
            </div>
         </section>


         <div class='content-wrap'>
          <div class='panel panel-default panel-intro'>
                <div class="tab-pane active" id="tab-all-content">
                    <form class="form-inline search-form" id="search-form">
                       <input type="hidden" name="act_ask_status"  value=""  id="act_ask_status">
                        <div class="row pt-0">
                            <div class="col-sm-12">
                                <div class="form-group">
                                    <label class="form-label" for="product_name"><?= __('商品名称') ?>:</label>
                                    <input type="input" class="form-control input-text" name="product_name" placeholder="" autocomplete="off"  >
                                </div>
                                <div class="form-group">
                                    <label class="form-label" for="user_nickname"><?= __('咨询人') ?>:</label>
                                    <input type="input" class="form-control input-text" name="user_nickname" placeholder="" autocomplete="off"  >
                                </div>

                            </div>
                        </div>


                        <div class='row pt-10'>
                            <div class='col-sm-12'>

                                 <div class="form-group">
                                    <label class="form-label" for="ask_question"><?= __('提问内容') ?>:</label>
                                    <input type="input" class="form-control input-text" name="ask_question" placeholder="" autocomplete="off"  >
                                </div>


                                <div class='form-group date'>
                                    <label class='form-label' ><?= __('时间筛选') ?>:</label>
                                    <input type='text' class='form-control input-text datepicker' id="start_datetime" name='start_datetime' placeholder='' style="margin-right: 0" data-timepicker="true"  autocomplete="off" data-format="Y-m-d H:i:s" >
                                    <span class="wavy-line">~</span>
                                    <input type='text' class='form-control input-text datepicker' id="end_datetime" name='end_datetime' placeholder='' data-timepicker="true"  autocomplete="off" data-format="Y-m-d H:i:s" >
                                </div>

                                <div class="btn-group form-group-xy">
                                    <a class="btn btn-default btn-primary btn-defined" id="btn-search"><?=__('查询')?></a>
                                    <a class="btn btn-default btn-defined" id="btn-refresh" ><?=__('刷新')?></a>
                                    <a class="btn btn-default btn-defined" id="btn-reset"><?=__('重置')?></a>
                                </div>

                            </div>
                        </div>


                    </form>
                </div>

                <div class='panel-body' style='padding-top:0 '>
                    <div class='tab-content'>
                        <div class='tab-pane active' style='display: block !important;'>

                            <table id='table' class="text-nowrap"></table>

                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>

<!-- <script src="<?=$this->js('modules/sns/product/product_ask_base')?>"></script> -->
<script type="text/javascript">
    /**
 * Created by tech1001 on 2017/8/22.
 */
$(function() {
    var $grid = $("#table");
    var $form = $("#manage-form");
    var $query = Public.urlParam();

    var act_ask_status = 0;
    if(typeof $query.act_ask_status !="undefined"){
         act_ask_status = $query.act_ask_status ;
    }
    $("#act_ask_status").val(act_ask_status);


    console.log("请求的参数信息");

    console.log($query);


    var $handle = $.extend(handle, {
        initField: function(rowData) {
            if (rowData.id) {
                $('#ask_id').val(rowData.ask_id);
                $('#ask_type_id').val(rowData.ask_type_id);
                $('#product_id').val(rowData.product_id).attr("readonly", "readonly");
                $('#store_id').val(rowData.store_id);
                $('#user_id').val(rowData.user_id);
                $('#user_nickname').val(rowData.user_nickname);
                $('#ask_question').val(rowData.ask_question);
                $('#ask_time').val(rowData.ask_time);
                $('#ask_answer').val(rowData.ask_answer);
                $('#ask_answer_time').val(rowData.ask_answer_time);
                $('#ask_answer_user_id').val(rowData.ask_answer_user_id);
                $('#ask_answer_user_nickname').val(rowData.ask_answer_user_nickname);
                $('#ask_status').val(rowData.ask_status);
                $('#ask_enable').bootstrapSwitch('state', rowData.ask_enable);
                $('#ask_helpful').val(rowData.ask_helpful);

                //$('#' + this.$priKey).attr("readonly", "readonly");
                //$('#' + this.$priKey).addClass('ui-input-dis');
                this.initState();
            } else {
                this.resetForm();

                $('#product_id').click(function (e) {
                    filterProduct(function(ids){
                        $('#product_id').val(ids[0])
                    }, {}, 'seller')
                })

            }

            return this;
        },

        resetForm: function(t) {
            $('#ask_id').val('');
            $('#ask_type_id').val('');
            $('#product_id').val('');
            $('#store_id').val('');
            $('#user_id').val('');
            $('#user_nickname').val('');
            $('#ask_question').val('');
            $('#ask_time').val('');
            $('#ask_answer').val('');
            $('#ask_answer_time').val('');
            $('#ask_answer_user_id').val('');
            $('#ask_answer_user_nickname').val('');
            $('#ask_status').val('');
            $('#ask_enable').bootstrapSwitch('state', 0);
            $('#ask_helpful').val('');

            this.initState();

            return this;
        }
    });

    {
        var $col_model = [{
            field: "product_name",
            title: __("商品名称"),
            classes: "",
            align: "center",
             formatter:function(val, opt, row)
        {
            return '<p style="white-space:normal;width:200px;color:#666" >'+val+'</p>';

        }
        }, {
            field: "user_nickname",
            title: __("咨询人"),
            classes: "",
            align: "center",
            visible: true
        }, {
            field: "ask_question",
            title: __("提问内容"),
            classes: "",
            align: "center",
            visible: true
        }, {
            field: "ask_time",
            title: __("提问时间"),
            classes: "",
            align: "center",
            visible: true
        }, {
            field: "ask_answer",
            title: __("咨询回复"),
            classes: "",
            align: "center",
            visible: true
        }, {
            field: "ask_answer_time",
            title: __("回答时间"),
            classes: "",
            align: "center"
        }, {
            field: "ask_answer_user_nickname",
            title: __("回复人"),
            classes: "",
            align: "center",
            visible: true
        }];

    }
    $handle.init($grid, $form, 'ask_id', 'Product_AskBase', 'sns');

    var $opt = {
        // queryParams:$('.search-form').serializeJSON()
        // queryParams:{act_ask_status:act_ask_status}
        //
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
