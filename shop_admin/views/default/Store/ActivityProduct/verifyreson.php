<?php if (!defined('ROOT_PATH')) {exit('No Permission');}?>
<style type="text/css">
    body {
        background-color: #fff;
        min-width: 200px;
    }
    .flex-between {
        display: flex;
        justify-content: space-between;
    }
    #manage-form {
        width: 250px;
        margin: 0 auto;
    }
</style>

<div id="manage-wrap">
    <div class="manage-edit-box">
        <div class="box-main">
            <form method="post" enctype="multipart/form-data" id="manage-form" name="manage-form">
                
                <div style="margin-top: 10px">
                    <textarea readonly  id="activity_product_verify_message" name="activity_product_verify_message" style="width: 100%;height: 100px" placeholder="请填写不通过理由"></textarea>
                </div>               
            </form>
        </div>
    </div>
</div>

<script type="text/javascript">
    var $_form = $("#manage-form"), $api = frameElement.api, callback = $api.data.callback;
    var rowData = $api.data.rowData || {} ;
    initPopBtns();
    function initPopBtns()
    {
        var btn = [__("确定")];
        $api.button({
            id: "confirm", name: btn[0], focus: !0, callback: function (){}
        })
    }
    function postData()
    {
        
    }
  
    // 显示原因信息
    var APP = {
        init:function(){
            this.initField(rowData);
        },
        initField:function(rowData){
            if (rowData.id) {
                $('#activity_product_verify_message').html(rowData.activity_product_verify_message);
            } 
            return this;
        }
    }

 
  APP.init();

</script>
