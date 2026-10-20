<link rel="stylesheet" href="<?=$this->css('plugins/icheck/skins/all', true)?>">
<style type="text/css">
    .bootstrap-tagsinput {
    background-color: rgb(255, 255, 255);
    display: block;
    color: rgb(125, 127, 127);
    vertical-align: middle;
    max-width: 100%;
    cursor: text;
    border-width: 1px;
    border-style: solid;
    border-color: rgb(228, 228, 228);
    border-image: initial;
    padding: 4px 6px;
    display: flex;
    flex-wrap: wrap;
    line-height: normal !important;
}
</style>
<?php//var_dump($data)?>
<div class="page-container">
    <div class="main-content">
        <section class="content-header">
            <div class="row">
                <div class="col-sm-4">

                    <ol class="breadcrumb">
                        <li>
                            <a href="javascript:;"><?=__('店铺')?></a>
                        </li>
                        <li>
                            <a href="javascript:;"><?=__('店铺入驻')?></a>
                        </li>

                        <li>
                            <strong><?= __('店铺类别设置') ?></strong>
                        </li>
                    </ol>
                </div>
                <div class="col-sm-8">
                    <div class="title-action pull-right">
                        <a href="javascript:;" id="btn-add" class="btn btn-primary" data-toggle="<?=__('新增')?>" data-w="700"><?=__('新增')?></a>
                    </div>
                </div>
            </div>

        </section>

        
        <div class="panel panel-default">
            <div class="panel-heading">
                    <div class="panel-lead"></div>
                    <ul class="nav nav-tabs">
                        <li id="tab-all" class="tab <?php if($data['id']==1){echo 'active';}?>"><a href="#tab-all-content" data-toggle="tab" aria-expanded="true"><?=__('供应商入驻')?></a></li>
                        <li id="tab-verify" class="tab <?php if($data['id']==2){echo 'active';}?>" ><a href="#tab-verify-content" data-toggle="tab" aria-expanded="false"><?=__('经销商入驻')?></a></li>
                      
                    </ul>
                </div>
            <div class="panel-body">     
                    <input type="hidden" id="config-id" value="<?=$data['id']?>">
                    <?php if(count($data['business_category'])>0){ ?>
                    <div class="bootstrap-tagsinput">
                        <?php foreach( $data['business_category'] as $key=>$val){ ?>
                            <span style="margin: 3px;" class="tag label label-info"><?=$val?><span class="remove" data-role="remove"></span></span>
                        <?php }?>
                    </div>
                    <?php } ?>
            </div>
        </div>

    </div>
</div>


<script type="text/javascript" src="<?= $this->js('plugins/plupload/plupload.full.min', true) ?>"></script>
<script type="text/javascript" src="<?= $this->js('img-upload') ?>"></script>
<script type="text/javascript" src="<?=$this->js('controllers/config')?>" charset="utf-8"></script>
<script>

    $('.tab').on('click',function(e){
        var id = $(this).attr('id');
        if(id=='tab-all'){
            id = 1
        }
        if(id=='tab-verify'){
            id = 2
        }
        if(id=='tab-cat'){
            id =3
        }
        window.location.href  = SYS.CONFIG.index_url+'?mdu=&ctl=Store_Base&met=businessCategory&typ=e&menu_id=30604&id='+id;
    })

    $('#btn-add').on('click', function(e) {
        
        var url = SYS.CONFIG.index_url + '?ctl=Store_Base&met=addBusinessCategory&typ=e';
        var id = $('#config-id').val();
        var data = {
                oper: "add",
                id:id,
                callback:callback
        };
        // data.dialogData = this.$dialogData;

        var w = 400 ;
        var h = 150 ;
        var title = "添加店铺类别";
        $.dialog({
            title: title,
            content: 'url:' + url,
            data: data,
            width: w,
            height: h,
            max: !0,
            min: !1,
            cache: !1,
            lock: !0
        });
    });

    $('.remove').on('click',function(e){
        var business_category = $(this).parent().text();
        var id = $('#config-id').val();
        var params = {
            id:id,
            business_category:business_category,
        }
        Public.ajaxPost(SYS.CONFIG.index_url + "?ctl=Store_Base&typ=json&met=removeBusinessCategory", params, function (resp)
        {
            if (200 == resp.status)
            {
                resp.data['id'] = resp.data['id'];
                parent.Public.tips({content:   __("操作成功！")});
                history.go(0);
            }
            else
            {
                parent.Public.tips({type: 1, content:   __("操作失败！") + resp.msg})
            }

            // 提交表单成功后，释放hold，如果不释放hold，就变成了只能提交一次的表单
            
        })
    })

    function callback() {
        history.go(0);
    }
</script>