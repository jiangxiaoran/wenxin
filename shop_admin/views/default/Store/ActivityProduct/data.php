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
                        <td>成团人数</td>
                        <td>成团订单数</td>
                        <td>订单总支付金额</td>
                    </tr>
                    <tr>
                        <td>{{data.activity_data.gb_quantity}}</td>
                        <td>{{data.activity_data.gb_order}}</td>
                        <td>{{data.activity_data.gb_amount}}</td>
                    </tr>
                </table>
            </div>
    </div>
</div>

<script src="<?=$this->js('vue.min', true)?>"></script>
<script type="text/javascript">
    var app = new Vue({
        el: '#app',
        data: {
            data:rowData = frameElement.api.data.rowData
        }
    });
</script>
