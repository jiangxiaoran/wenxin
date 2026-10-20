<?php if (!defined('ROOT_PATH')) {exit('No Permission');}?>

<div class="page-container"><!-- add class "sidebar-collapsed" to close sidebar by default, "chat-visible" to make chat appear always -->
    <div class="main-content">
        <section class="content-header">
            <div class="row">
                <div class="col-sm-8">

                    <ol class="breadcrumb">
                        <li>
                            <a href="javascript:;"><?=__('营销')?></a>
                        </li>
                        <li>
                            <strong>
                                <?=__("拼团")?>
                            </strong>
                        </li>
                    </ol>
                </div>
                <div class="col-sm-4">
                    <div class="title-action pull-right">
                        <button type="button" class="btn btn-default" id="btn-add"><i class="fa fa-plus-circle" aria-hidden="true"></i> 新增</button>
                    </div>
                </div>
            </div>
        </section>

        <div class="content-wrap">

            <div class="panel panel-default panel-intro">
              <div class="tab-pane" id="content">
                  <form class="form-inline search-form">
                    <div class="row mt-10  hide">
                        <div class="col-sm-12">
                            <div class="form-group">
                                <label class="form-label" for="activity_id"><?=__('活动编号')?>:</label>
                                <input type="input" class="form-control input-text" name="activity_id" placeholder="" id="activity_id" autocomplete="off"  >
                            </div>

                            <div class="form-group">
                                <label class="form-label" for="user_id"><?=__('用户编号')?>:</label>
                                <input type="input" class="form-control input-text" name="user_id" placeholder="" id="user_id" autocomplete="off"   >
                            </div>

                            <div class="form-group">
                                <label class="form-label" for="activity_title"><?=__('活动标题')?>:</label>
                                <input type="input" class="form-control input-text" name="activity_title" placeholder="" autocomplete="off"  >
                            </div>

                            <div class="btn-group">
                                <a class="btn btn-default btn-primary btn-defined" data-id="btn-search"><?=__('查询')?></a>
                                <a class="btn btn-default btn-defined" id="btn-reset" ><?=__('重置')?></a>
                                <a class="btn btn-default btn-single" id="btn-refresh"><i class="fa fa-refresh" aria-hidden="true"></i> <?=__('刷新')?></a>

                            </div>

                    </div>

                  </form>
              </div>
                <div class="panel-body pt-5">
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
<script src="<?=$this->js('controllers/store/store_activity_base3')?>"></script>
<script>
    $("#activity_id").blur(function () {
        var activity_id =$(this).val();
        var re = /^[0-9]+[0-9]*$/; //判断字符串是否为数字 //判断正整数 /^[1-9]+.?[0-9]*]*$/
        if (!re.test(activity_id)) {
            alert(__("活动编号必须为整数"));
            $(this).val("");
            return false;
        }
    })
    $("#user_id").blur(function () {
        var user_id =$(this).val();
        var re = /^[0-9]+[0-9]*$/; //判断字符串是否为数字 //判断正整数 /^[1-9]+.?[0-9]*]*$/
        if (!re.test(user_id)) {
            alert(__("用户编号必须为整数"));
            $(this).val("");
            return false;
        }
    })
</script>

