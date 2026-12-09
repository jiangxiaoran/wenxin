<?php if (!defined('ROOT_PATH')) exit('No Permission');?>
<div class="page">
    <form id="manage-form" class="form-horizontal">
        <div class="form-group">
            <label class="col-sm-3 control-label"><span class="text-danger">*</span> 商城小区</label>
            <div class="col-sm-8">
                <select class="form-control" name="mall_community_id" id="mall_community_id" required>
                    <option value="">请选择已映射小区</option>
                </select>
                <p class="help-block" style="margin:6px 0 0;color:#888;">
                    仅列出「小区映射」中状态为已映射且可用的小区；无选项请先去映射页配置。
                </p>
            </div>
        </div>
        <div class="form-group">
            <label class="col-sm-3 control-label">奖励开关</label>
            <div class="col-sm-8">
                <select class="form-control" name="enabled" id="enabled">
                    <option value="1">开启</option>
                    <option value="0">关闭</option>
                </select>
            </div>
        </div>
        <div class="form-group">
            <label class="col-sm-3 control-label">积分/元</label>
            <div class="col-sm-8">
                <input type="text" class="form-control" name="points_per_yuan" id="points_per_yuan" value="10" placeholder="例如 10 表示 1 元=10 积分">
            </div>
        </div>
        <div class="form-group">
            <label class="col-sm-3 control-label">生效时间</label>
            <div class="col-sm-8">
                <input type="text" class="form-control" name="effective_at" id="effective_at" placeholder="YYYY-MM-DD HH:mm:ss，默认当前时间">
            </div>
        </div>
        <div class="form-group">
            <label class="col-sm-3 control-label">变更原因</label>
            <div class="col-sm-8">
                <input type="text" class="form-control" name="change_reason" id="change_reason">
            </div>
        </div>
    </form>
</div>
<script>
$(function () {
    var api = frameElement && frameElement.api;
    var tipFn = (parent && parent.Public && parent.Public.tips) ? parent.Public.tips : (Public.tips || function () {});
    var postFn = (parent && parent.Public && parent.Public.ajaxPost) ? parent.Public.ajaxPost.bind(parent.Public) : Public.ajaxPost;
    var getFn = (parent && parent.Public && parent.Public.ajaxGet) ? parent.Public.ajaxGet.bind(parent.Public) : Public.ajaxGet;

    getFn(SYS.CONFIG.index_url + '?ctl=Property_Manage&met=mallCommunityOptions&typ=json', {}, function (res) {
        var html = '<option value="">请选择已映射小区</option>';
        if (res && res.status == 200 && res.data && res.data.items && res.data.items.length) {
            $.each(res.data.items, function (_, it) {
                var label = it.mall_community_id + ' · ' + (it.community_name || '未命名');
                if (it.tenants) label += '（租户 ' + it.tenants + '）';
                html += '<option value="' + it.mall_community_id + '">' + label + '</option>';
            });
        } else {
            html = '<option value="">暂无已映射小区，请先配置小区映射</option>';
        }
        $('#mall_community_id').html(html);
    }, function () {
        tipFn.call(parent.Public || Public, {type: 1, content: '加载小区列表失败'});
    });

    if (api) {
        api.button({
            id: 'confirm', name: '发布', focus: true,
            callback: function () {
                var mid = String($('#mall_community_id').val() || '').trim();
                if (!mid || Number(mid) <= 0) {
                    tipFn.call(parent.Public || Public, {type: 1, content: '请选择商城小区'});
                    return false;
                }
                Public.ajaxPost(SYS.CONFIG.index_url + '?ctl=Property_Manage&met=pointsRuleSave&typ=json',
                    $('#manage-form').serialize(), function (data) {
                        if (data && data.status == 200) {
                            parent.Public.tips({content: '已发布版本 ' + (data.data.rule_version || '')});
                            api.data.callback && api.data.callback(data.data, 'add');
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
