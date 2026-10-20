
<?php if (!defined('ROOT_PATH')) exit('No Permission');?>

<link rel='stylesheet' href='<?=$this->css('bootstrap-select', true)?>'>
    <div class='page-container'>
     <div class='main-content'>
          <section class='content-header'>
            <div class='row'>
               <div class='col-sm-4'>
                 
                  <ol class='breadcrumb'>
                      <li>
                          <a href='javascript:;'>订单</a>
                      </li>
                      <li>
                          <strong>退货单</strong>
                      </li>
                  </ol>
              </div>
              <div class='col-sm-8'>
                    <div class='title-action pull-right'>
                     
                    </div>
              </div>
            </div>
             
          </section>
          

          <div class='content-wrap'>
              <div class='panel panel-default panel-intro'>
                
                <div class='panel-body' style='padding-top:0 '>

                    <div class='tab-pane active'>
                              <form class='form-inline title-form'>
                                <input   type="hidden" name="return_act"  id="return_act" value="0">
                                <div class='row'>
                                    <div class='col-sm-12'>
                                        <div class='form-group '>
                                            <label class='form-label' for='order_state_id'>订单状态:</label>
                                            <select name="return_state_id" id="grid-search-form" class="selectpicker select-text">
                                                <option value="0" selected>全部状态</option>
                                                <option value="3100">提交退单</option>
                                                <option value="3105">退单审核</option>
                                                <option value="3110">收货确认</option>
                                                <option value="3115">退款确认</option>
                                                <option value="3120">收款确认</option>
                                                <option value="3125">完成</option>
                                                <option value="3130">已拒绝退款</option>
                                                <option value="3135">已取消</option>
                                            </select>

                                        </div>
                                        <div class='form-group'>
                                            <label class='form-label' for='return_id'>退款号:</label>
                                            <input type='email' class='form-control input-text' name='return_id' placeholder=''>
                                        </div>

                                        <div class='form-group'>
                                            <label class='form-label' for='order_id'>订单号:</label>
                                            <input type='text' class='form-control input-text' name='order_id' placeholder=''>
                                        </div>

                                        <div class='form-group'>
                                            <label class='form-label' for='return_refund_amount'>退款金额:</label>
                                            <input type='email' class='form-control input-text' name='return_refund_amount' placeholder=''>
                                        </div>

                                        <div class='form-group form-group-xy'>
                                            <label class='form-label'>添加时间:</label>
                                            <input type='email' class='form-control input-time' id="start_datetime" name='start_datetime' placeholder='' style="margin-right: 0">
                                            <span class="wavy-line">~</span>
                                            <input type='email' class='form-control input-time' id="end_datetime" name='end_datetime' placeholder=''>
                                        </div>
                                        <div class='btn-group'>
                                            <a class='btn btn-default btn-primary btn-defined' id='btn-search'><?=__('查询')?></a>
                                        </div>
                                        

                                    </div>
                                </div>
                              </form>
                        </div>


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
<div id="enlarge-div">
    <div id="inner-div">
        <img id="big-img" src=""/>
    </div>
</div>
<script src='<?=$this->js('bootstrap-select', true)?>'></script>


<script src="<?=$this->js('modules/seller/order/order_return')?>"></script>

<style>
    #enlarge-div {
        position: fixed;
        top: 0;
        left: 0;
        background: rgba(0, 0, 0, 0.7);
        z-index: 1000;
        width: 100%;
        height: 100%;
        display: none;
    }
    #enlarge-div:hover {
        cursor: zoom-out;
    }
    #enlarge-div #inner-div {
        width: 80%;
        height: 85%;
        margin: 0 auto;
        position: relative;
        top: 50%;
        transform: translateY(-50%);
    }
    #enlarge-div #inner-div #big-img {
        max-width: 100%;
        max-height: 100%;
        position: absolute;
        left: 50%;
        top: 50%;
        transform: translateY(-50%) translateX(-50%);
    }
</style>

<script>
    function  showimg(href) {
        $("#big-img").attr("src", href);//设置#big-img元素的src属性

        $("#enlarge-div").fadeIn("fast");//显示弹出层

        $("#enlarge-div").click(function () {//关闭弹出层
            $(this).fadeOut("fast");
        });
    }
</script>

