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
                <div class='col-sm-4'>
                 
                    <ol class='breadcrumb'>
                      <li>
                          <a href='javascript:;'><?=__('订单')?></a>
                      </li>
                      <li>
                          <strong><?=__('订单评价')?></strong>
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


<script src="<?=$this->js('controllers/order/order_comment')?>"></script>

