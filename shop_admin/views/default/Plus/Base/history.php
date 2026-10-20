<?php if (!defined('ROOT_PATH')) exit('No Permission');?>
<link rel='stylesheet' href='<?=$this->css('bootstrap-select', true)?>'>
<style>
    .dropdown-menu>.active>a, .dropdown-menu>.active>a:focus, .dropdown-menu>.active>a:hover {
        background-color: #F4F6FF !important;
        color: #000;
    }

    .third-item{
        margin-top: 5px;
    }
    .third-item .item-i{
        font-size: 9px;
    }

</style>
<div class='page-container'>
    <div class='main-content'>
        <div class='content-wrap'>
            <div class='panel panel-default panel-intro'>
                <input type="hidden" value="<?php echo s('user_id'); ?>" id="user_id" >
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
<script src='<?=$this->js('controllers/plus/plus_user_card_recordlist')?>'></script>


