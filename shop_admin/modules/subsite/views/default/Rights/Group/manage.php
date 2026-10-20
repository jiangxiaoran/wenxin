<?php if (!defined('ROOT_PATH')) {exit('No Permission');}?>
<style type="text/css">
    body {
        background-color: #fff;
        min-width: 200px;
    }
</style>

<div id="manage-wrap">
    <div class="page-container">
        <div class="main-content pt-0">
            <div class="box-content-container pt-0">
                <!--<div class="box-main">-->
                <fieldset>
                    
                    <form method="post" enctype="multipart/form-data" id="manage-form" name="manage-form">
                        <div class="form-group">
                            <input type="hidden" class="input-text form-control" name="rights_group_id" id="rights_group_id"  placeholder="<?=__('权限组id')?>" autocomplete="off" />
                            <div class="row mt20 mb20">
                                <legend class="col-sm-12">
                                    <div class="row mb5 mt20">
                                        <div class="col-sm-4 ">
                                            <?=__('权限组名称')?>
                                        </div>
                                    </div>
                                </legend>
                                <div class="col-sm-12">
                                    <div class="col-sm-10 wrapper">
                                        <input type="text" class="input-text form-control" name="rights_group_name" id="rights_group_name"  placeholder="<?=__('权限组名称')?>" autocomplete="off" />
                                    </div>
                                </div>    
                            </div>
                            <?php
                            foreach($data['base'] as $key => $val){ ?>
                            <div class="form-group">
                                <div class="row mb20">
                                    <legend class="col-sm-12">
                                        <div class="row mt20 mb5">
                                            <div class="col-sm-4">
                                                <div>
                                                    <input type="checkbox" name="" value="" id="" class="select_all" data-type="<?php echo $key ?>" >
                                                    <?php if(!empty($val['rights_name']))echo $val['rights_name'];?>
                                                </div>
                                            </div>
                                            <!--<div class="col-sm-4 text-right">
                                                <label class="f14">
                                                    <span>全选</span>
                                                </label>
                                            </div>-->
                                        </div>
                                    </legend>
                                    <div class="col-sm-12">
                                        <div class="row">
                                            <div class="col-sm-12 vertical-middle-sm">
                                                <div class="row">
                                                <?php if(!empty($val['son'])){
                                                foreach($val['son'] as $skey => $sval){
                                                ?>  
                                                    <label class="col-sm-2">
                                                        <input class="vp" type="checkbox" data="<?php echo $key ?>" name="rights_group_rights_ids[<?php echo $sval['id']?>]" value="<?php echo $sval['id'] ?>"  <?php if(in_array($sval['id'],$data['group']))echo 'checked';?>>
                                                        <?php echo $sval['rights_name'] ?>
                                                    </label>
                                                <?php }}else{ ?>
                                                    <label class="col-sm-2">
                                                        <input class="vp" type="checkbox" data="<?php echo $key ?>" name="rights_group_rights_ids[<?php echo $val['id']?>]" value="<?php echo $val['id'] ?>"  <?php if(in_array($val['id'],$data['group']))echo 'checked';?>>
                                                        <span><?php echo $val['rights_name'] ?></span>
                                                    </label>
                                                <?php }?>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <?php }?>
                        </div>
                    </form>
                <!--</div>-->
                </fieldset>
            </div>
        </div>
    </div>
</div>

<!-- <script src="<?=$this->js('controllers/rights/group')?>"></script> -->
<script type="text/javascript">
    $(function() {
    var $grid = $("#table");
    var $form = $("#manage-form");
    var $handle = $.extend(handle, {
        $w : $(window).width() * 0.6,
        $h : $(window).height() * 0.8,

        operFormatter : function (val, row, index)
    {
        var html_con = '<div class="operating" data-id="' + row.id + '"><span class="ui-icon ui-icon-pencil" title="修改"></div>';
        return html_con;
    },
        initDom: function() {
            return this;
        },

        initEvent: function() {
            return this;
        },

        initField: function(rowData) {
            if (rowData.id) {
                $('#rights_group_id').val(rowData.rights_group_id);
                $('#rights_group_name').val(rowData.rights_group_name);
                $('#rights_group_rights_ids').val(rowData.rights_group_rights_ids);
                $('#rights_group_rights_data').val(rowData.rights_group_rights_data);
                $('#rights_group_add_time').val(rowData.rights_group_add_time);

                //$('#' + this.$priKey).attr("readonly", "readonly");
                //$('#' + this.$priKey).addClass('ui-input-dis');
                this.initState();
            }

            return this;
        },

        resetForm: function(t) {
            $('#rights_group_id').val('');
            $('#rights_group_name').val('');
            $('#rights_group_rights_ids').val('');
            $('#rights_group_rights_data').val('');
            $('#rights_group_add_time').val('');

            this.initState();

            return this;
        }
    });

    var $col_model = [{
        checkbox: true,
        class:'',
        width:60,      
    },{
        field: "rights_group_name",
        title: "权限组名称",
        classes: "",
        align: "center",
        visible: true
    },{
        field: "operate",
        title: "操作",
        width: 120,
        align: "center",
        visible: true,
        formatter: $handle.operFormatter
    }];

    $handle.init($grid, $form, 'rights_group_id', 'Rights_Group', 'subsite');

    var $opt = {};

    if ($grid.length > 0) {
        $handle.initDom().initEvent().initGrid($col_model, $opt).initGridEvent();
    }

    //manage
    if (frameElement && frameElement.api) {
        //var curRow, curCol, curArrears;
        var api = frameElement.api;

        $handle.initPopBtns(api, {
            fields: {},
        });

        $handle.initField(api.data.rowData || {}).initState();
    }
    //全选框
    (function(){
        $("input[data-type]").on("click",function(){
            if($(this).is(":checked")){
                var $val = $(this).attr("data-type");
                $('input[data="'+$val+'"]').prop("checked",true);
                $('input[data="'+$val+'"]').attr("checked",true);
            }else{
                var $val = $(this).attr("data-type");
                $('input[data="'+$val+'"]').removeProp("checked",true);
                $('input[data="'+$val+'"]').removeAttr("checked",true);
            }
            
        });
        $('input[data]').on("click",function(){
            var $data = $(this).attr("data");
            if($(this).attr("checked")=="checked"){
                $(this).removeProp("checked",true);
                $(this).removeAttr("checked",true);

                //移除全选
                $('input[data-type="'+$data+'"]').removeAttr("checked",true);
                $('input[data-type="'+$data+'"]').removeProp("checked",true);
            }else{
                $(this).prop("checked",true);
                $(this).attr("checked",true);
                // 当所有子选项被选择时，勾选全选
                var $state =0;
                $('input[data="'+$data+'"]').each(function(){
                    if($(this).attr("checked")){
                        $state = 1;
                    }else{
                        $state = 0;
                        return false; 
                    }
                });
                if($state){
                    console.log("ok");
                    $('input[data-type="'+$data+'"]').attr("checked",true);
                    $('input[data-type="'+$data+'"]').prop("checked",true);
                }
            }
        });
    })();
    
});
</script>