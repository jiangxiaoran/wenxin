<?php if (!defined('ROOT_PATH')) {exit('No Permission');} ?>

<style>
    .form-section .wrapper div
    {
        padding-right: 0px;
    }
</style>

<div class="page-container"><!-- add class "sidebar-collapsed" to close sidebar by default, "chat-visible" to make chat appear always -->
    <div class="main-content">
        <section class='content-header'>
            <div class='row'>
                <div class='col-sm-8'>

                    <ol class='breadcrumb'>
                        <li>
                            <a href='javascript:;'><?=__('订单')?></a>
                        </li>
                        <li>
                            <strong><?=__('批量发货')?></strong>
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
                    <div class="tab-content col-xs-12" style="padding: 0">
                        <div class="tab-pane active" id="tab-detail">
                            <div class="panel panel-default mb0">
                                <div class="panel-body pt0">
                                    <form method="post" enctype="multipart/form-data" id="manage-form" name="manage-form" class="form-horizontal config-form" action="<?=$this->registry('url')?>?mdu=seller&ctl=Store_Base&met=edit&typ=json"  data-validator-option="{stopOnError:false, timely:false}">

                                        <div class="form-group">
                                            <div class="col-sm-12 text-inline">
                                            </div>
                                        </div>

                                        <div class="form-group col-sm-12 J_grid_box">
                                            <div class="wrapper" style="">
                                                <div class="grid-wrap grid-wrap-order-detail" style="">
                                                    <table id="table"></table>
                                                </div>

                                            </div>
                                        </div>
                                        <div class="btn-group  pull-right">
                                            <button type="button" style="    margin-right: 800px;" class="btn btn-default" id="btn-fahuo"><i class="fa fa-print"></i>&nbsp; <?=__('确认')?></button>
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

<script type="text/javascript" src="<?= $this->js('vue.min', true) ?>"></script>
<script>
    var $data_detail ={};

    $(function () {
        var t = Public.urlParam();
        {
            var $col_model = [ {
                field: "order_id",
                title: __("订单编号"),
                classes: "",
                align: "center",
                visible: true,
                formatter: function (val, row, index) {

                    return '<input type="text"  class="form-control" name="order_id'+index+'" id="order_id" placeholder="请物流单号" value="'+val+'" readonly >';

                }
            },{
                field: "da_name",
                title: __("收货人"),
                classes: "",
                align: "center",
                visible: true
            }, {
                field: "da_mobile",
                title: __("手机号码"),
                classes: "",
                align: "center",
                visible: true
            },{
                field: "da_postalcode",
                title: __("邮政编码"),
                classes: "",
                align: "center",
                visible: true
            },{
                field: "da_dress",
                title: __("收货地址"),
                classes: "",
                align: "center",
                visible: true,
            }, {
                field: "logistics_id",
                title: __("物流公司"),
                classes: "",
                align: "center",
                visible: true,
                formatter: function (val, row, index) {
                    var data=row.express_row;
                    var html='<select name="logistics_id'+row.order_id+'" id="logistics_id" class="form-control selectpicker">'
                    for(var i=0; i < data.length;i++){
                        html+= '<option value="'+data[i].logistics_id+'">'+data[i].logistics_name+'</option>';
                    }
                    html+='</select>';
                    return html;
                }
            }, {
                field: "order_tracking_number",
                title: __("物流单号"),
                classes: "",
                align: "center",
                visible: true,
                formatter: function (val, row, index) {
                    return '<input type="text"  class="form-control" name="order_tracking_number'+row.order_id+'" id="order_tracking_number" placeholder="请物流单号" required >';

                }
            }];
        }



        orderDetail = {
            config: {
                urlParam:Public.urlParam()
            },
            init: function () {
                var t = this;
                t.runMethod();
            },
            runMethod: function () {
                var t = this;
                t.initGrid();
                t.initEvent();
            },

            initEvent: function () {
                $("#btn-fahuo").click(function(){
                    var order_id=[];
                    for($i=0;$i<10;$i++)
                    {
                        if($("[name='order_id"+$i+"']").val())
                        {
                            order_id.push($("[name='order_id"+$i+"']").val())
                        }
                    }
                    var json=[];
                    order_id.forEach(function (val){
                        var temp={};
                        temp['order_id']=val;
                        temp['logistics_id']=$("[name='logistics_id"+val+"']").val();
                        temp['order_tracking_number']=$("[name='order_tracking_number"+val+"']").val();
                        json.push(temp);
                    })
                    $.ajax({
                        type: "post",
                        url: SYS.CONFIG.index_url + '?mdu=seller&ctl=Order_Base&met=allSaveOrderLogistics&typ=json',
                        data: {josn:json},
                        dataType: "json",
                        success: function(res){
                            if (res && res.status == 200)
                            {
                                parent.Public.tips({content: __('发货成功！')});
                                window.parent.tab.reload(200101);
                                window.parent.tab.removeTabItem('Order_Base-fahuo');

                            }
                            else
                            {
                                parent.Public.tips({type: 1, content: res.msg});
                            }
                        }
                    });

                })
            },
            initGrid:function() {
                var $grid = $('#table');
                Public.ajaxPost(SYS.CONFIG.index_url + '?ctl=Order_Base&met=getOrder&typ=json', {order_id:t.order_ids}, function (res)
                {
                    if (res && res.status == 200)
                    {
                        if(res.data.items.length){
                            $data_detail.delivery_row =  res.data.delivery;
                            $data_detail.order_base_row =  res.data;
                            $data_detail.state_log =  res.data.state_log_items;
                            $('#table').bootstrapTable({
                                pagination: true,
                                striped: true,
                                pagination:false,
                                columns:$col_model,
                                data:res.data.items,
                            });
                        } else {
                            parent.Public.tips({type: 1, content: '无可发货订单'});
                            var title = __('在线订单');
                            var url = SYS.CONFIG.index_url + '?mdu=seller&ctl=Order_Base&met=index';
                            parent.tab.addTabItem({
                                tabid: '200101',
                                text : title,
                                url  : url
                            });
                        }
                    }
                    else
                    {
                        parent.Public.tips({type: 1, content: res.msg});
                    }
                });
            },

        };

        $(function () {

            $data_detail = {
                delivery_row: {},
                order_base_row: {},
                state_log:{}
            };

            var detailCallback = new Vue({
                el: '#tab-detail',
                data: $data_detail,
            });



            orderDetail.init();
        })
    });
</script>
<!--<script src="--><?//=$this->js('controllers/order/order_fahuo')?><!--"></script>-->

