<?php if (!defined('ROOT_PATH')) {exit('No Permission');}?>
<link rel="stylesheet" href="<?=$this->css('bootstrap-select', true)?>">
<style type="text/css">
    body {
        background-color: #fff;
        min-width: 200px;
    }
</style>
<div id="manage-wrap">
    <div class="manage-edit-box">
        <div class="box-main">
            <form method="post" enctype="multipart/form-data" id="manage-form" name="manage-form">
                <input type="hidden" class="form-control" name="logistics_id" id="logistics_id"  placeholder="<?=__('物流Id')?>" autocomplete="off" />

                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="logistics_name"><?=__('物流名称：')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="logistics_name" id="logistics_name"  placeholder="<?=__('物流名称')?>" autocomplete="off" />
                    </div>
                    
                </div>
                <div class="form-group flex-row hide">
                    <label class="col-3 col-form-label" for="logistics_pinyin"><?=__('物流：')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="logistics_pinyin" id="logistics_pinyin"  placeholder="<?=__('物流')?>" autocomplete="off" />
                    </div>
                    
                </div>
                <div class="form-group flex-row hide">
                    <label class="col-3 col-form-label" for="logistics_number"><?=__('物流公司编号：')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="logistics_number" id="logistics_number"  placeholder="<?=__('物流公司编号')?>" autocomplete="off" />
                    </div>
                    
                </div>
                <div class="form-group flex-row hide">
                    <label class="col-3 col-form-label" for="logistics_state"><?=__('电子面单状态：')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="logistics_state" id="logistics_state"  placeholder="<?=__('电子面单状态')?>" autocomplete="off" />
                    </div>
                    
                </div>

                <div class="form-group flex-row">
                    
                    <label class="col-3 col-form-label" for="express_id"><?=__('物流公司：')?></label>
                    <div class="col-8">

                       <select name="express_id" id="express_id" class="form-control selectpicker">
                           <?php foreach ($data as $key => $row ) { ?>
                               <option value="<?=$row['express_id']?>"><?=$row['express_name']?></option>
                           <?php } ?>
                       </select>
                    </div>

                </div>

                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="logistics_tpl_item"><?=__('默认：')?></label>
                    <div class="col-8">
                        <input id="logistics_is_default" name="logistics_is_default" type="checkbox" value="1"  data-on-text="默认" data-off-text="非默认">
                    </div>
                    
                </div>
                <div class="form-group flex-row  hide">
                    <label class="col-3 col-form-label" for="logistics_tpl_item"><?=__('运单模板：')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="logistics_tpl_item" id="logistics_tpl_item"  placeholder="<?=__('运单模板')?>" autocomplete="off" />
                    </div>
                    
                </div>
                <div class="form-group flex-row  hide">
                    <label class="col-3 col-form-label" for="logistics_tpl_top"><?=__('运单模板上偏移量，单位为毫米mm：')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="logistics_tpl_top" id="logistics_tpl_top"  placeholder="<?=__('运单模板上偏移量，单位为毫米mm')?>" autocomplete="off" />
                    </div>
                    
                </div>
                <div class="form-group flex-row  hide">
                    <label class="col-3 col-form-label" for="logistics_tpl_left"><?=__('运单模板左偏移量，单位为毫米mm：')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="logistics_tpl_left" id="logistics_tpl_left"  placeholder="<?=__('运单模板左偏移量，单位为毫米mm')?>" autocomplete="off" />
                    </div>
                    
                </div>
                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="logistics_phone"><?=__('联系电话：')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="logistics_phone" id="logistics_phone"  placeholder="<?=__('联系电话')?>" autocomplete="off" />
                    </div>
                    
                </div>

                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="logistics_contacter"><?=__('联系人：')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="logistics_contacter" id="logistics_contacter"  placeholder="<?=__('联系人')?>" autocomplete="off" />
                    </div>
                    
                </div>

                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="logistics_mobile"><?=__('商家编码：')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="logistics_mobile" id="logistics_mobile"  placeholder="<?=__('商家编码')?>" autocomplete="off" />
                    </div>

                </div>

                <div class="form-group flex-row  hide">
                    <label class="col-3 col-form-label" for="logistics_tax"><?=__('传真：')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="logistics_tax" id="logistics_tax"  placeholder="<?=__('传真')?>" autocomplete="off" />
                    </div>
                    
                </div>
                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="logistics_address"><?=__('联系地址：')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="logistics_address" id="logistics_address"  placeholder="<?=__('联系地址')?>" autocomplete="off" />
                    </div>
                    
                </div>
                <div class="form-group flex-row  hide">
                    <label class="col-3 col-form-label" for="logistics_fee"><?=__('物流运费：')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="logistics_fee" id="logistics_fee"  placeholder="<?=__('物流运费')?>" autocomplete="off" />
                    </div>
                    
                </div>
                
                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="logistics_fee"><?=__('状态：')?></label>
                    <div class="col-8">
                        <input id="logistics_is_enable" name="logistics_is_enable" type="checkbox" value="1" checked="checked" data-on-text="启用" data-off-text="禁用">
                    </div>
                    
                </div>

            </form>
        </div>
    </div>
</div>
<script src="<?=$this->js('bootstrap-select', true)?>"></script>
<script src="<?=$this->js('bootstrap-select-zh_CN', true)?>"></script>
<!-- <script src="<?=$this->js('modules/seller/store/store_express_logistics')?>"></script> -->
<script type="text/javascript">
$(function() {
    var $grid = $("#table");
    var $form = $("#manage-form");
    var $handle = $.extend(handle, {
        initDom: function() {
            return this;
        },

        initEvent: function() {
            $(document).on("click", '#set-express', function(e)
            {

                e.preventDefault();
                var ids = $grid.jqGrid('getGridParam', 'selarrrow').concat();
                if (!ids || ids.length == 0)
                {
                    parent.Public.tips({type: 1, content: __(' 请先选择物流公司')});
                    return;
                }

                $handle.$url.enable = SYS.CONFIG.index_url + '?mdu=seller&ctl=Store_ExpressLogistics&met=selectDefault&typ=json';
                $handle.selectDefault(ids, url);
            });

            $(document).on("click", '#select-enabled', function(e)
            {




            });

            return this;
        },

        selectDefault:function (ids, url) {
            $.dialog.confirm(__('请确认是否更改物流公司？'), function ()
            {
                //根据 name 修改调整如下url即可
                Public.ajaxPost(url, {logistics_id:ids}, function (data)
                {
                    if (data && data.status == 200)
                    {
                        parent.Public.tips({content: __('修改成功！')});
                        for (var i = 0; i < data.data.length; i++)
                        {
                            var id = data.data[i];
                            //$handle.$grid.jqGrid('setCell', id, name, is_enable);


                            //涉及到操作，全部重绘
                            var gridData = $handle.$grid.data('gridData');
                            if (!gridData) {
                                gridData = {};
                                $handle.$grid.data('gridData', gridData);
                            }

                            var rowData = gridData[id];
                            rowData['operate'] = null;
                            rowData[name] = send_data[name];
                            $handle.$grid.jqGrid('setRowData', id, rowData);
                        }
                    }
                    else
                    {
                        parent.Public.tips({type: 1, content: __('修改失败！') + data.msg});
                    }
                });
            });
        },

        initField: function(rowData) {
            if (rowData.id) {
                $('#logistics_id').val(rowData.logistics_id);
                $('#store_id').val(rowData.store_id);
                $('#logistics_name').val(rowData.logistics_name);
                $('#logistics_pinyin').val(rowData.logistics_pinyin);
                $('#logistics_number').val(rowData.logistics_number);
                $('#logistics_state').val(rowData.logistics_state);
                $('#express_id').val(rowData.express_id);
                $('#waybill_tpl_id').val(rowData.waybill_tpl_id);
                $('#logistics_is_default').bootstrapSwitch('state', rowData.logistics_is_default);
                $('#logistics_tpl_item').val(rowData.logistics_tpl_item);
                $('#logistics_tpl_top').val(rowData.logistics_tpl_top);
                $('#logistics_tpl_left').val(rowData.logistics_tpl_left);
                $('#logistics_phone').val(rowData.logistics_phone);
                $('#logistics_mobile').val(rowData.logistics_mobile);
                $('#logistics_contacter').val(rowData.logistics_contacter);
                $('#logistics_tax').val(rowData.logistics_tax);
                $('#logistics_address').val(rowData.logistics_address);
                $('#logistics_fee').val(rowData.logistics_fee);
                $("input[name='fee_type'][value='" + rowData.fee_type + "']").click();
                $('#logistics_is_enable').bootstrapSwitch('state', rowData.logistics_is_enable);

                //$('#' + this.$priKey).attr("readonly", "readonly");
                //$('#' + this.$priKey).addClass('ui-input-dis');
                this.initState();
            } else {
                this.resetForm();
            }

            function selectpicker( ele ){
                $.ajax({
                    type: "get",
                    url: url,
                    dataType: "json",
                    success: function (json) {
                        console.log(json);
                        var Data=json.data,length=Data.length;
                        if(length>0){
                            var html = "<option value=''>请选择</option>";
                            for (var i = 0; i < length; i++) {
                                html += "<option value='" +Data[i].id+ "'>" +Data[i].title+"</option>";
                            }
                            $(ele).html(html);
                        }else{
                            $(ele).html("<option value=''>暂无</option>");
                        }

                        $(ele).selectpicker('refresh');     //设置好内容后刷新，  多用于异步请求

                        if(v>0){
                            $(ele).selectpicker('val',v);        //如果需要同时设置显示指定的val
                        }
                    },
                    error: function () {
                        console.log("请求失败");
                    }
                });
            }

            return this;
        },

        resetForm: function(t) {
            $('#logistics_id').val('');
            $('#store_id').val('');
            $('#logistics_name').val('');
            $('#logistics_pinyin').val('');
            $('#logistics_number').val('');
            $('#logistics_state').val('');
            $('#express_id').val('');
            $('#waybill_tpl_id').val('');
            $('#logistics_is_default').bootstrapSwitch('state', 0);
            $('#logistics_tpl_item').val('');
            $('#logistics_tpl_top').val('');
            $('#logistics_tpl_left').val('');
            $('#logistics_phone').val('');
            $('#logistics_mobile').val('');
            $('#logistics_contacter').val('');
            $('#logistics_tax').val('');
            $('#logistics_address').val('');
            $('#logistics_fee').val('');
            $("input[name='fee_type'][value='0']").click();
            $('#logistics_is_enable').bootstrapSwitch('state', 1);

            this.initState();

            return this;
        }
    });

    var $col_model = [{
        field: "operate",
        title: "操作",
        align: "center",
        visible: true,
        formatter: $handle.operFormatter
    }, {
        field: "logistics_id",
        title: "物流Id",
        classes: "",
        align: "center",
        visible: true
    },{
        field: "logistics_name",
        title: "物流名称",
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "logistics_number",
        title: "物流公司编号",
        classes: "",
        align: "center",
        visible: true
    },{
        field: "express_id",
        title: "快递公司编号",
        classes: "",
        align: "center",
        visible: true
    },  {
        field: "express_name",
        title: "快递公司名称",
        classes: "",
        align: "center",
        visible: true
    },{
        field: "logistics_phone",
        title: "联系电话",
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "logistics_contacter",
        title: "联系人",
        classes: "",
        align: "center",
        visible: true
    },{
        field: "logistics_address",
        title: "联系地址",
        classes: "",
        align: "center",
        visible: true
    },{
        field: "logistics_is_default",
        title: "是否默认",
        classes: "",
        align: "center",
        visible: true,
        formatter: $handle.statusFormatter
    }, {
        field: "logistics_is_enable",
        title: "是否启用",
        classes: "",
        align: "center",
        visible: true,
        formatter: $handle.statusFormatter
    }];

    $handle.init($grid, $form, 'logistics_id', 'Store_ExpressLogistics', 'seller');



    var $opt = {
        autowidth: true,
        shrinkToFit: false,
        forceFit: false,
    };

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
});

</script>