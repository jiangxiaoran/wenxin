<?php if (!defined('ROOT_PATH')) exit('No Permission');?>
<?php include __DIR__ . '/_form_boot.php'; ?>
<div class="svc-form-page">
    <form id="manage-form">
        <input type="hidden" name="id" id="id" value="">
        <div class="form-row">
            <div class="lab"><span class="req">*</span>会员 user_id</div>
            <div class="ctl"><input type="number" class="form-control" name="user_id" id="user_id" min="1" placeholder="商城会员ID"></div>
        </div>
        <div class="form-row">
            <div class="lab"><span class="req">*</span>姓名</div>
            <div class="ctl"><input type="text" class="form-control" name="real_name" id="real_name" maxlength="64"></div>
        </div>
        <div class="form-row">
            <div class="lab">手机</div>
            <div class="ctl"><input type="text" class="form-control" name="mobile" id="mobile" maxlength="20"></div>
        </div>
        <div class="form-row">
            <div class="lab"><span class="req">*</span>通知邮箱</div>
            <div class="ctl">
                <input type="email" class="form-control" name="notify_email" id="notify_email" maxlength="128" placeholder="派单/履约邮件通知（必填）">
                <p class="help">用于派单提醒；同时会发站内信到绑定会员账号</p>
            </div>
        </div>
        <div class="form-row">
            <div class="lab">头像</div>
            <div class="ctl">
                <input type="hidden" name="avatar" id="avatar" value="">
                <div class="img-one" data-input="#avatar">
                    <img src="" alt="" style="display:none;">
                    <div class="ph">点击上传<br>头像</div>
                    <input type="file" accept="image/*">
                </div>
            </div>
        </div>
        <div class="form-row">
            <div class="lab">可接服务</div>
            <div class="ctl">
                <div class="skill-box" id="service_ids_box"></div>
                <p class="help">勾选后保存为已通过技能；技能生效以平台审核为准</p>
            </div>
        </div>
        <div class="form-row">
            <div class="lab">审核状态</div>
            <div class="ctl">
                <select class="form-control" name="audit_status" id="audit_status">
                    <option value="APPROVED">已通过</option>
                    <option value="PENDING">待审核</option>
                    <option value="REJECTED">已拒绝</option>
                </select>
            </div>
        </div>
        <div class="form-row">
            <div class="lab">工作状态</div>
            <div class="ctl">
                <select class="form-control" name="work_status" id="work_status">
                    <option value="ONLINE">在线</option>
                    <option value="OFFLINE">离线</option>
                    <option value="SUSPENDED">暂停</option>
                </select>
            </div>
        </div>
        <div class="form-row">
            <div class="lab">简介</div>
            <div class="ctl"><textarea class="form-control" name="intro" id="intro" rows="2"></textarea></div>
        </div>
    </form>
</div>
<script>
$(function () {
    var api = frameElement && frameElement.api;
    var oper = (api && api.data && api.data.oper) ? api.data.oper : 'add';
    var tipFn = (parent && parent.Public && parent.Public.tips) ? parent.Public.tips : (Public.tips || function () {});
    var postFn = (parent && parent.Public && parent.Public.ajaxPost) ? parent.Public.ajaxPost.bind(parent.Public) : Public.ajaxPost;
    var getFn = (parent && parent.Public && parent.Public.ajaxGet) ? parent.Public.ajaxGet.bind(parent.Public) : Public.ajaxGet;
    var idFromUrl = ($.getUrlParam && $.getUrlParam('id')) || '';

    var fill = function (row) {
        $('#id').val(row.id || '');
        $('#user_id').val(row.user_id || '');
        $('#real_name').val(row.real_name || '');
        $('#mobile').val(row.mobile || '');
        $('#notify_email').val(row.notify_email || '');
        $('#avatar').val(row.avatar || '');
        $('#audit_status').val(row.audit_status || 'APPROVED');
        $('#work_status').val(row.work_status || 'ONLINE');
        $('#intro').val(row.intro || '');
        var ids = (row.service_ids || []).map(String);
        $('#service_ids_box input[type=checkbox]').each(function () {
            this.checked = ids.indexOf(String(this.value)) >= 0;
        });
        $('.img-one').removeData('bound');
        SvcImgUpload.init(document);
    };

    SvcImgUpload.init(document);

    getFn(SYS.CONFIG.index_url + '?ctl=Service_Manage&met=itemOptions&typ=json', {}, function (res) {
        var html = '';
        if (res && res.status == 200 && res.data && res.data.items) {
            $.each(res.data.items, function (_, it) {
                html += '<label><input type="checkbox" name="service_id_chk" value="' + it.id + '">#'
                    + it.id + ' ' + $('<div/>').text(it.service_name || '').html()
                    + ' (' + (it.status || '') + ')</label>';
            });
        }
        if (!html) html = '<span style="color:#999;font-size:12px;">暂无可选服务</span>';
        $('#service_ids_box').html(html);
        if (oper === 'edit' && idFromUrl) {
            getFn(SYS.CONFIG.index_url + '?ctl=Service_Manage&met=technicianGet&typ=json', {id: idFromUrl}, function (r2) {
                if (r2 && r2.status == 200 && r2.data) fill(r2.data);
                else tipFn({type: 1, content: (r2 && r2.msg) || '加载失败'});
            });
        }
    });

    api && api.button({
        id: 'confirm',
        name: '保存',
        focus: true,
        callback: function () {
            if (!$('#user_id').val()) {
                tipFn({type: 1, content: '请填写会员 user_id'});
                return false;
            }
            if (!$.trim($('#real_name').val())) {
                tipFn({type: 1, content: '请填写姓名'});
                return false;
            }
            var selected = [];
            $('#service_ids_box input[type=checkbox]:checked').each(function () {
                selected.push(this.value);
            });
            var data = $('#manage-form').serializeArray();
            data.push({name: 'service_ids', value: selected.join(',')});
            postFn(SYS.CONFIG.index_url + '?ctl=Service_Manage&met=technicianSave&typ=json', data, function (res) {
                if (res && res.status == 200) {
                    tipFn({content: res.msg || '保存成功'});
                    if (api.data && api.data.callback) api.data.callback(res.data);
                    api.close();
                } else {
                    tipFn({type: 1, content: (res && res.msg) || '保存失败'});
                }
            });
            return false;
        }
    });
});
</script>
