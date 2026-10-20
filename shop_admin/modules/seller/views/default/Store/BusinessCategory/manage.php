<?php if (!defined('ROOT_PATH')) {exit('No Permission');}?>

<?php
//    print_r($_GET['store_id']);

?>
<div id="manage-wrap">
    <div class="manage-edit-box">
        <div class="box-main">
            <form method="post" enctype="multipart/form-data" id="manage-form" name="manage-form">
                
                <div class="form-group flex-row">
                     <label class="col-3 col-form-label" for="store_business_category_enable"><?=__('商品分类')?></label>
                     <div class="col-8">
                         <span id="category_id"></span>
                     </div>
                </div>
                

            </form>
        </div>
    </div>
</div>

<link rel="stylesheet" href="<?=$this->css('plugins/zTree/css/zTreeStyle/zTreeStyle', true)?>">
<script src="<?=$this->js('plugins/zTree/js/jquery.ztree.all-3.5', true)?>"></script>
<script src="<?=$this->js('controllers/store/store_business_category')?>"></script>

