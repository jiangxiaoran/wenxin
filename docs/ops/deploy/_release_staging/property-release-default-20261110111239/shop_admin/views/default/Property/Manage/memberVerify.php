<?php if (!defined('ROOT_PATH')) exit('No Permission');?>
<div class="page">
    <form id="manage-form" class="form-horizontal">
        <input type="hidden" name="id" id="id">
        <div class="form-group">
            <label class="col-sm-3 control-label">物业会员</label>
            <div class="col-sm-8"><p class="form-control-static" id="pmid_text"></p></div>
        </div>
        <div class="form-group">
            <label class="col-sm-3 control-label">当前状态</label>
            <div class="col-sm-8"><p class="form-control-static" id="status_text"></p></div>
        </div>
        <div class="form-group">
            <label class="col-sm-3 control-label">商城用户ID</label>
            <div class="col-sm-8">
                <input type="number" class="form-control" name="mall_user_id" id="mall_user_id" required>
            </div>
        </div>
        <div class="form-group">
            <label class="col-sm-3 control-label">核验说明</label>
            <div class="col-sm-8">
                <input type="text" class="form-control" name="reason" id="reason" value="manual_verify">
            </div>
        </div>
    </form>
</div>
<script>
$(function () {
    var api = frameElement && frameElement.api;
    var row = (api && api.data && api.data.rowData) ? api.data.rowData : {};
    $('#id').val(row.id || $.getUrlParam('id') || '');
    $('#pmid_text').text((row.property_tenant_id || '') + ' / ' + (row.property_member_id || ''));
    $('#status_text').text(row.link_status || '');
    $('#mall_user_id').val(row.mall_user_id || '');
    if (api) {
        api.button({
            id: 'confirm', name: '确认关联', focus: true,
            callback: function () {
                Public.ajaxPost(SYS.CONFIG.index_url + '?ctl=Property_Manage&met=memberLinkVerify&typ=json',
                    $('#manage-form').serialize(), function (data) {
                        if (data && data.status == 200) {
                            parent.Public.tips({content: '关联成功'});
                            api.data.callback && api.data.callback(data.data, 'edit', api.data.rowId);
                            api.close();
                        } else {
                            parent.Public.tips({type: 1, content: (data && data.msg) ? data.msg : '失败'});
                        }
                    });
                return false;
            }
        });
    }
});
</script>
