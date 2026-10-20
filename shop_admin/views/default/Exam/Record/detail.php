<?php if (!defined('ROOT_PATH')) exit('No Permission');?>

<link rel="stylesheet" href="<?=$this->css('bootstrap-select', true)?>">
<link rel="stylesheet" href="<?=$this->css('plugins/citypicker/css/city-picker', true)?>">

<style>

    .phone_content_wrap{ width: 600px; margin: auto; margin-bottom: 50px; margin-top: 50px}
    #appearset_bg {
        position: fixed;
        top: 0;
        width: 100%;
        bottom: 0;
        z-index: -1;
        background-size: cover;
        background-repeat: no-repeat;
        background-position: bottom;
    }
    .phone_content_wrap.show_progress {
        position: relative;
        padding: 0 0 0.72rem;
    }
    #pageTimer, #timeCounter {
        position: fixed;
        left: 0;
        top: 0;
        text-align: center;
        z-index: 100;
        color: #707070;
        font-size: .13rem;
        height: 0.32rem;
        width: 100%;
        line-height: .32rem;
        background: #fff;
        box-shadow: 0 0.02rem 0.04rem 0 rgb(0 0 0 / 10%);
    }
    #pageTimer .icon_time, #timeCounter .icon_time, .question .map-search-result ul.map-search-result-list li i {
        display: inline-block;
        height: 0.2rem;
        width: 0.2rem;
        background: url(/static/images/wjw-page-icon.png?v=20190903) no-repeat;
        background-size: 8.08rem auto;
        vertical-align: middle;
    }
    .cover_wrap, .phone_content_wrap {
        overflow: hidden;
        -webkit-overflow-scrolling: touch;
    }
    .survey_cover {
        position: relative;
        min-height: inherit;
        padding: 0;
    }
    .survey_cover .survey_cover_text {
        margin: 0;
        padding: 0.3rem 0.18rem 0.12rem;
        background-color: transparent;
        box-shadow: none;
    }
    .survey_cover .survey_cover_text .TopBgTitle {
        color: #484848;
        font-weight: 300;
    }
    .survey_cover .survey_cover_text .TopBgTitle, .assess_header_div .wj_title {
        font-size: 0.24rem;
    }
    .TopBgTitle .wj_title {
        overflow: hidden;
        margin: auto;
    }
    .header {
        background-size: contain;
    }
    #begin_content>.desc_begin {
        font-size: 16px;
        text-align: center;
        margin-bottom: 10px;
        margin-top: 10px;
    }
    .phone_content_wrap .phone_content {
        position: relative;
        margin-bottom: 60px;
        margin-top: 50px
    }
    .quer-item{}
    .quer-item .topic_title_wrap {

        font-size: 16px;
        font-weight: bold;
        position: relative;
        overflow: hidden;
        height: 100%;
        max-width: 100%;
        outline: 0;
        direction: ltr;
    }
    .question .option_cell {
        animation: none;
        margin-top: 0;
    }
    .question .checkbox_wrap ul.unstyled li.option_cell .checked_wrap, .question .radio_wrap ul.unstyled li.option_cell .checked_wrap {
        color: #707070;
        font-size: 14px;
        padding: 0;
        position: relative;
        background: #fff;
        display: block;
        margin-left: 0;
        border-radius: 0;
        border: 1px solid #f3f3f3;
        border-bottom-color: transparent;
    }
    .option_txt{font-size: 14px;display: inline-block;padding: 5px 0;}
    input[type=checkbox], input[type=radio] {
        margin: 10px 0 0;
    }
    .init_option{padding-left: 20px;}
    .Phone_bon {
        bottom: 100px;
        width: 100%;
        margin: 10px auto 40px;
        padding: 20px 25px 30px
    }
    .answer-submit-btn {
        background-color: #2672FF;
        background: #2672ff;
        color: #fff;
        font-size: 14px;
        height: 30px
        line-height: 30px
        box-shadow: none;
        cursor: pointer;
    }
    .button:hover {
        background-color: #2672FF;
        background: #2672ff;
        border: 1px solid #2672ff;
    }
    .content-tem{
        position: relative;
        width: 250px;
        height: 100px;
        border: 1px solid #707070;
        margin: 10px;
        margin-left: 25px;
    }
.unstyled{ padding-left:0px;}

</style>


<div class='page-container'>
    <div class='main-content'>
        <section class='content-header'>
            <div class='row'>
                <div class='col-sm-8'>

                    <ol class='breadcrumb'>
                        <li>
                            <a href='javascript:;'><?=__('问卷调查')?></a>
                        </li>
                        <li>
                            <strong><?=__('调查详情')?></strong>
                        </li>
                    </ol>
                </div>
                <div class='col-sm-4'>

<!--                    <div class='title-action pull-right'>-->
<!--                        <a class="btn btn-default btn-primary btn-defined" id="" >--><?//=__('返回')?><!--</a>-->
<!--                    </div>-->
                </div>
            </div>

        </section>
        <div class='content-wrap'>
            <div class='panel panel-default panel-intro pt-0'>

                <div class='panel-body '>
                    <div class='tab-content'>
                        <div class='tab-pane active' id="tab-all-content">

                                <div class="row mt-10">
                                    <div class="col-sm-12">
                                        <div class='form-group'>





                                            <div class="lists wrap clearfix">

                                                <div id="appearset_bg"></div>
                                                <div id="imageVoteDetails"></div>
                                                <div class="phone_content_wrap show_progress" style="margin-top: 3.975px;">

                                                    <div class="cover_wrap">
                                                        <div class="survey_cover">
                                                            <div class="survey_cover_text">
                                                                <div class="TopBgTitle">
                                                                    <div class="wj_title">

                                                                    </div>
                                                                </div>
                                                                <div class="header clear project_title" id="begin_content">
                                                                    <div class="mtop desc_begin"></div>
                                                                </div>

                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="phone_content">
                                                        <form id="form" method="post">
                                                            <div class="Phone_zon" id="survey_page">
                                                                <?php foreach ($data['items'] as $k=>$v): ?>

                                                                <?php $v["index"] = $k+1 ; ?>
                                                                    <div class="quer-item question">
                                                                        <div class="topic_title_wrap">

                                                                            <span class="Qnum"><?=$v["index"]?>.</span><span class="topic_title "><?=$v["title"]?></span>
                                                                        </div>
                                                                        <div class="topic_con checkbox_wrap option_cell_group">
                                                                            <div class="option-group ">
                                                                                <?php if($v["exam_type"] == 2): ?>

                                                                                    <ul class="unstyled  ">
                                                                                        <?php foreach ($v["item_option"] as $kk=>$vv): ?>
                                                                                            <li class="option_cell cell-bottom-border">
                                                                                                <div class="init_option">
                                                                                                    <label class="checked_wrap" for="option_<?=$v["id"]?>_<?=$kk?>">
                                                                                                        <input type="checkbox"  readonly <?php  if($vv["item_check"] == 1){ ?> checked <?php  } ?> name="question_item[<?=$v["exam_id"]?>][]" value="<?=$vv["item_id"]?>"
                                                                                                               id="option_<?=$v["exam_id"]?>_<?=$kk?>" class="option" autocomplete="off">
                                                                                                        <div class="option_txt">
                                                                                                            <span class="label_<?=$v["id"]?>_<?=$kk?>"><?=$vv["item_name"]?></span>
                                                                                                        </div>
                                                                                                    </label>
                                                                                                </div>
                                                                                            </li>
                                                                                        <?php endforeach;?>
                                                                                    </ul>

                                                                                <?php  elseif($v["exam_type"] == 3):?>
                                                                                    <div class="area-item">
                                                                                        <?=$v["item_option"]?>
                                                                                    </div>
                                                                                <?php else: ?>
                                                                                    <ul class="unstyled  ">
                                                                                        <?php foreach ($v["item_option"] as $kk=>$vv): ?>
                                                                                            <li class="option_cell cell-bottom-border">
                                                                                                <div class="init_option">
                                                                                                    <label class="checked_wrap" for="option_<?=$v["id"]?>_<?=$kk?>">
                                                                                                        <input type="radio"   <?php  if($vv["item_check"] == 1){ ?> checked="checked"  <?php  } ?>   name="question_item[<?=$v["id"]?>][]" value="<?=$vv["item_id"]?>"
                                                                                                               id="option_<?=$v["exam_id"]?>_<?=$kk?>" class="option" autocomplete="off">
                                                                                                        <div class="option_txt">
                                                                                                            <span class="label_<?=$v["id"]?>_<?=$kk?>"><?=$vv["item_name"]?></span>
                                                                                                        </div>
                                                                                                    </label>
                                                                                                </div>
                                                                                            </li>
                                                                                        <?php endforeach;?>
                                                                                    </ul>
                                                                                <?php endif;?>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                <?php  endforeach;?>
                                                            </div>
                                                        </form>

                                                    </div>





                                                </div>
                                            </div>







                                        </div>
                                    </div>

                                </div>

                        </div>


                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<script src="<?=$this->js('bootstrap-select', true)?>"></script>
<script src="<?=$this->js('bootstrap-select-zh_CN', true)?>"></script>
<script type="text/javascript">
    $(function() {

    });
</script>



