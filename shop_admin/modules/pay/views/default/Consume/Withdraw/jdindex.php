<?php if (!defined('ROOT_PATH')) exit('No Permission');?>

<link rel="stylesheet" href="<?=$this->css('bootstrap-select', true)?>">
<style>
    .dropdown-menu>.active>a, .dropdown-menu>.active>a:focus, .dropdown-menu>.active>a:hover {
        background-color: #F4F6FF !important;
        color: #000;
    }
    .money_info label{
        width: 110px;
        text-align: right;
        font-weight: 600;
        font-size: 16px;
    }
    .money_info span{
        color: red;
        font-size: 16px;
    }
</style>
<div class="page-container">
    <div class="main-content">
        <section class="content-header">
            <div class="row">
                <div class="col-sm-4">

                    <ol class="breadcrumb">
                        <li>
                            <a href="javascript:;"><?=__('京东VOP余额记录')?></a>
                        </li>
                        <li>
                            <strong><?=__('京东VOP余额记录')?></strong>
                        </li>

                    </ol>
                </div>
                <div class="col-sm-8">

                </div>
            </div>
            <div class="row" style="    display: flex;justify-content: center;">
                <div class="col-sm-4 money_info">
                    <div>
                        <label>账户余额：</label><span><?= $data['balance'];?></span>
                    </div>
                    <?php  if($data['geious']):?>
                    <div>
                        <label>金彩账户余额：</label><span><?= $data['geious']['remainLimit'];?></span>
                    </div>
                    <div>
                        <label>金彩违约金金额：</label><span><?= $data['geious']['penaltySumAmt'];?></span>
                    </div>
                    <div>
                        <label>金彩总授信额度：</label><span><?= $data['geious']['creditLimit'];?></span>
                    </div>
                    <div>
                        <label>金彩待还款额度：</label><span><?= $data['geious']['debtSumAmt'];?></span>
                    </div>
                    <?php endif;?>
                </div>
            </div>
        </section>

        <div class="content-wrap">
            <div class="panel panel-default panel-intro pt-0">

                <div class="panel-body">
                    <div class="tab-content">
                        <div class="tab-pane active">
                            <form class="form-inline title-form">
<!--                                <div class="row">-->
<!--                                    <div class="col-sm-12">-->
<!--                                        -->
<!--                                    </div>-->
<!--                                </div>-->

<!--                                <div class="row mt-10">-->
<!--                                    <div class="col-sm-12">-->
<!--                                        -->
<!--                                        <div class="form-group ">-->
<!--                                            <label class="form-label" for="withdraw_state">--><?//=__('提现状态')?><!--:</label>-->
<!--                                            <select name="withdraw_state" class="selectpicker select-text" id="withdraw_state">-->
<!--                                                <option value="0" selected>--><?//=__('全部状态')?><!--</option>-->
<!--                                                <option value="2">--><?//=__('申请中')?><!--</option>-->
<!--                                                <option value="1">--><?//=__('提现通过')?><!--</option>-->
<!--                                            </select>-->
<!--                                        </div>-->

                                        <div class="btn-group form-group-xy">
<!--                                            <a class="btn btn-default btn-primary btn-defined" id="btn-search">--><?//=__('查询')?><!--</a>-->
<!--                                            <a class="btn btn-default btn-defined" id="btn-reset" >--><?//=__('重置')?><!--</a>-->
                                            <a class="btn btn-default btn-defined" id="btn-refresh" ><?=__('刷新')?></a>
                                        </div>
<!---->
<!--                                    </div>-->
<!--                                </div>-->

                            </form>
                        </div>


                        <div class="tab-pane active">
                            <table id="table" class="text-nowrap"></table>
                        </div>
                    </div>

                </div>


            </div>
        </div>

    </div>
</div>


<script src="<?=$this->js('bootstrap-select', true)?>"></script>

<script>
    $(function() {
        var $grid = $("#table");
        var $form = $("#manage-form");
        var $query = Public.urlParam();

        var $handle = $.extend(handle, {

            //操作项格式化，适用于有“修改、删除”操作的表格
            operFormatter: function(val, row, index) {

                return this;
            },
            beizhuFormatter:function(val, row, index)
            {
                var html_con = "<div style='400px;white-space:normal'>"+val+"</div>";

                return html_con;
            },
            initDom:function(){
                $('#start_datetime').datepicker();
                $('#end_datetime').datepicker();


                return this;
            },
            initGridEvent:function(){
                var $grid = this.$grid;

                var $handle = this;


                return this;
            },
            initField: function(rowData) {
                if (rowData.id) {



                    //$('#' + this.$priKey).attr("readonly", "readonly");
                    //$('#' + this.$priKey).addClass('ui-input-dis');
                    this.initState();
                } else {
                    this.resetForm();
                }

                return this;
            },

            resetForm: function(t) {

                this.initState();

                return this;
            }
        });

        var $col_model = [
            {
                field: 'id',
                title: __('明细ID'),
                align: 'left',
                visible:true,
            },{
                field: 'accountType',
                title: __('账户类型'),
                align: 'center',
                visible:true,
                formatter:function( val,row,index ){
                    var r = {
                        '1' : __('可用余额'),
                        '2' : __('锁定余额')
                    };
                    return r[val];
                }
            }, {
                field: 'amount',
                title: __('金额(元)'),
                align: 'center',
                visible:true,
            },
            {
                field: 'pin',
                title: __('京东Pin'),
                align: 'center',
                visible:true
            }, {
                field: 'orderId',
                title: __('订单号'),
                align: 'center',
                visible:true,
            }, {
                field: 'tradeType',
                title: __('业务类型'),
                align: 'center',
                visible:true,
            }, {
                field: 'tradeTypeName',
                title: __('业务类型名称'),
                align: 'center',
                visible:true,
            },{
                field: 'createdDate',
                title: __('余额变动日期'),
                align: 'center',
                visible:true,
            } ,{
                field: 'tradeNo',
                title: __('业务号'),
                align: 'center',
                visible:true,
            },{
                field: 'notePub',
                title: __('备注信息'),
                align: 'center',
                visible:true,
                formatter: $handle.beizhuFormatter
            }

        ];

        $handle.init($grid, $form, '', 'Product_JingDong', '');
        var t = Public.urlParam();
        console.log(t);
        var $opt = {
            queryParams: function(params) {
                return {
                    rows:params.pageSize,
                    page:params.pageNumber,
                    sidx:params.sortName,
                    sord:params.sortOrder,
                    withdraw_state:t['withdraw_state']
                }
            },
        };

        $handle.$url.lists = SYS.CONFIG.base_url + '/index.php?ctl=Product_JingDong&met=balanceLists&typ=json';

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



