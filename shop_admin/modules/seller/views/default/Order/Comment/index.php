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
                          <strong>订单评价</strong>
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
            <div class="view-full">
                <table id='table' class="text-nowrap"></table>
            </div>
            
          </div>
      
    </div>
    </div>

<script src='<?=$this->js('bootstrap-select', true)?>'></script>


<script src="<?=$this->js('modules/seller/order/order_comment')?>"></script>

