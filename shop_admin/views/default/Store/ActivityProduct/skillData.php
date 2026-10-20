<?php if (!defined('ROOT_PATH')) {exit('No Permission');}?>
<style type="text/css">
    .center {
        text-align: center;
        margin: 0 auto;
        width: 350px;
    }
</style>

<div id="manage-wrap">
    <div class="manage-edit-box">
        <div class="center" id="app">
                <h6>基础数据</h6>
                <table class="table table-bordered">
                    <tr>
                        <td>参与人数</td>
                        <td>参与订单数</td>
                        <td>订单总实时金额</td>
                    </tr>
                    <tr>
                        <td>{{baseInfo.joinPeoNum}}</td>
                        <td>{{baseInfo.joinOrderNum}}</td>
                        <td>{{baseInfo.orderAmounts}}</td>
                    </tr>
                </table>
            </div>
    </div>
</div>

<script src="<?=$this->js('vue.min', true)?>"></script>
<script type="text/javascript">
var rowData = frameElement.api.data.rowData ;
// 活动商品ID信息
var activity_product_id = rowData.activity_product_id ;

    var app = new Vue({
        el: '#app',
        data: {
            baseInfo:{
                joinPeoNum:"0",
                joinOrderNum:"0",
                orderAmounts:"0.00"
            },
            business:{},
            productActivityInfo:{}
        },
        methods:{
            getProductData:function(){
               
                var _this = this;
                var params = {};
                params.activity_product_id = activity_product_id ;
                $.ajax({
                    type: 'post',
                    url:SYS.CONFIG.index_url+'?ctl=Store_ActivityProduct&met=flashSkillData&typ=json',
                    data: params,
                    dataType: 'json',
                    success: function (result)
                    {   
                        
                        if( result.status == 200 ){
                            _this.baseInfo = result.data.baseInfo;
                            _this.business = result.data.business;
                             _this.productActivityInfo = result.data.productActivityInfo;
                            _this.renderBaseInfo();

                        }
                    }
                }); 
            },
            renderBaseInfo:function(){
                // 初始化数据信
            }

        },
        created:function(){
            this.getProductData();
        }
        



    });
</script>
