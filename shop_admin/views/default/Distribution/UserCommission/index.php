
<?php if (!defined('ROOT_PATH')) exit('No Permission');?>



<div class='page-container'>
     <div class='main-content'>
          <section class='content-header'>
            <div class='row'>
               <div class='col-sm-8'>
                 
                  <ol class='breadcrumb'>
                      <li>
                          <a href='javascript:;'><?=__('运营')?></a>
                      </li>
                      <li>
                          <strong><?=__('粉丝订单')?></strong>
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



<script src="<?=$this->js('controllers/distribution/user_commission')?>"></script>
