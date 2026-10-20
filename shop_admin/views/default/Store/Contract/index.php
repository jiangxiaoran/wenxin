<?php if (!defined('ROOT_PATH')) {exit('No Permission');}?>
<?php
//    echo '<pre>';
//print_r($data);

?>
<div class="page-container"><!-- add class "sidebar-collapsed" to close sidebar by default, "chat-visible" to make chat appear always -->
    <div class="main-content">
        <div class="row form-inline">
            <form class="form-inline title-form" id="grid-search-form">
                <div class="col-sm-12">
                    <div class="form-group">

                        <select name="store_id" id="store_id" class="form-control select2">
                            <option value="0"><?=__('全部店铺')?></option>
                            <?php foreach($data as $val){?>
                                <option value="<?php echo $val['store_id']?>"><?php echo $val['store_name']?></option>
                            <?php }?>
                        </select>
                        <a class="btn btn-default btn-single" data-color="blue" data-style="slide-left" id="search"><i class="fa fa-search" aria-hidden="true"></i> <?=__('查询')?></a>

                    </div>
                    <div class="btn-group  pull-right">

                        <a class="btn btn-default btn-single" id="btn-refresh"><i class="fa-refresh"></i> <?=__('刷新')?></a><a class="btn btn-default btn-single" data-toggle="chat"><i class="fa-question"></i></a>

                    </div>
                </div>
            </form>
        </div>
        <div class="wrapper">
            <div class="grid-wrap">
                <table id="grid"></table>
                <div id="grid-pager"></div>
            </div>
        </div>
    </div>
</div>
<script>
    var position = 'store';
</script>
<script src="<?=$this->js('controllers/store/store_contract')?>"></script>