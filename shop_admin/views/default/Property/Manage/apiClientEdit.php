<?php if (!defined('ROOT_PATH')) exit('No Permission');?>
<div class="page">
    <form id="manage-form" class="form-horizontal">
        <input type="hidden" name="id" id="id" value="">
        <div class="form-group">
            <label class="col-sm-3 control-label"><span class="text-danger">*</span> 渠道</label>
            <div class="col-sm-8">
                <select class="form-control" name="channel_id" id="channel_id">
                    <option value="">请选择渠道</option>
                </select>
            </div>
        </div>
        <div class="form-group">
            <label class="col-sm-3 control-label"><span class="text-danger">*</span> Client Id</label>
            <div class="col-sm-8">
                <input type="text" class="form-control" name="client_id" id="client_id"
                       maxlength="64" placeholder="如 property_prod_client" autocomplete="off">
                <p class="help-block" style="margin:6px 0 0;color:#888;">对应请求头 X-Client-Id</p>
            </div>
        </div>
        <div class="form-group">
            <label class="col-sm-3 control-label"><span class="text-danger">*</span> Key Id</label>
            <div class="col-sm-8">
                <input type="text" class="form-control" name="key_id" id="key_id"
                       maxlength="64" placeholder="如 key_v1" autocomplete="off">
                <p class="help-block" style="margin:6px 0 0;color:#888;">对应请求头 X-Key-Id；与 Client Id 组成唯一键</p>
            </div>
        </div>
        <div class="form-group">
            <label class="col-sm-3 control-label"><span class="text-danger">*</span> 租户ID</label>
            <div class="col-sm-8">
                <input type="text" class="form-control" name="property_tenant_id" id="property_tenant_id"
                       maxlength="64" placeholder="如 tenant_001" autocomplete="off">
            </div>
        </div>
        <div class="form-group">
            <label class="col-sm-3 control-label" id="secret_label">密钥</label>
            <div class="col-sm-8">
                <div class="input-group">
                    <input type="text" class="form-control" name="secret" id="secret"
                           maxlength="128" placeholder="" autocomplete="off">
                    <span class="input-group-btn">
                        <button type="button" class="btn btn-default" id="btn-gen-secret">生成</button>
                    </span>
                </div>
                <p class="help-block" id="secret_hint" style="margin:6px 0 0;color:#888;"></p>
                <p class="help-block" id="secret_mask_hint" style="margin:4px 0 0;color:#666;display:none;"></p>
            </div>
        </div>
        <div class="form-group">
            <label class="col-sm-3 control-label">状态</label>
            <div class="col-sm-8">
                <select class="form-control" name="status" id="status">
                    <option value="ACTIVE">启用</option>
                    <option value="DISABLED">停用</option>
                </select>
            </div>
        </div>
        <div class="form-group">
            <label class="col-sm-3 control-label">IP 白名单</label>
            <div class="col-sm-8">
                <input type="text" class="form-control" name="allowed_ips" id="allowed_ips"
                       placeholder="可选，逗号分隔；空=不限制">
            </div>
        </div>
    </form>
</div>
<script>
$(function () {
    var api = frameElement && frameElement.api;
    var oper = (api && api.data && api.data.oper) ? api.data.oper : 'add';
    var row = (api && api.data && api.data.rowData) ? api.data.rowData : {};
    var tipFn = (parent && parent.Public && parent.Public.tips) ? parent.Public.tips : (Public.tips || function () {});
    var postFn = (parent && parent.Public && parent.Public.ajaxPost) ? parent.Public.ajaxPost.bind(parent.Public) : Public.ajaxPost;
    var getFn = (parent && parent.Public && parent.Public.ajaxGet) ? parent.Public.ajaxGet.bind(parent.Public) : Public.ajaxGet;
    var idFromUrl = ($.getUrlParam && $.getUrlParam('id')) || '';

    var genSecret = function () {
        var s = '';
        var chars = 'abcdef0123456789';
        if (window.crypto && crypto.getRandomValues) {
            var arr = new Uint8Array(24);
            crypto.getRandomValues(arr);
            for (var i = 0; i < arr.length; i++) s += chars[arr[i] % 16];
            // 补足到 48 hex
            var arr2 = new Uint8Array(24);
            crypto.getRandomValues(arr2);
            for (var j = 0; j < arr2.length; j++) s += chars[arr2[j] % 16];
        } else {
            s = (Math.random().toString(16).slice(2) + Math.random().toString(16).slice(2)
                + Math.random().toString(16).slice(2) + Math.random().toString(16).slice(2)).slice(0, 48);
        }
        return s;
    };

    $('#btn-gen-secret').click(function (e) {
        e.preventDefault();
        $('#secret').val(genSecret());
    });

    var fillForm = function (data) {
        data = data || {};
        $('#id').val(data.id || '');
        if (data.channel_id) $('#channel_id').val(String(data.channel_id));
        $('#client_id').val(data.client_id || '');
        $('#key_id').val(data.key_id || '');
        $('#property_tenant_id').val(data.property_tenant_id || '');
        $('#status').val(data.status || 'ACTIVE');
        $('#allowed_ips').val(data.allowed_ips || '');
        $('#secret').val('');
        if (oper === 'edit') {
            $('#secret_label').html('新密钥');
            $('#secret_hint').text('留空则保持原密钥不变；填写或点「生成」则覆盖原密钥');
            if (data.secret_mask) {
                $('#secret_mask_hint').show().text('当前密钥（脱敏）：' + data.secret_mask
                    + (data.secret_len ? ('，长度 ' + data.secret_len) : ''));
            }
        } else {
            $('#secret_label').html('<span class="text-danger">*</span> 密钥');
            $('#secret_hint').text('可点「生成」；保存成功后明文仅展示一次');
            $('#secret_mask_hint').hide();
            if (!$('#secret').val()) {
                $('#secret').val(genSecret());
            }
        }
    };

    var loadChannels = function (done) {
        getFn(SYS.CONFIG.index_url + '?ctl=Property_Manage&met=channelOptions&typ=json', {}, function (res) {
            var html = '<option value="">请选择渠道</option>';
            if (res && res.status == 200 && res.data && res.data.items) {
                $.each(res.data.items, function (_, it) {
                    html += '<option value="' + it.channel_id + '">'
                        + it.channel_id + ' - ' + it.channel_code + ' (' + it.channel_name + ')</option>';
                });
            }
            $('#channel_id').html(html);
            done && done();
        }, function () {
            tipFn.call(parent.Public || Public, {type: 1, content: '加载渠道失败'});
            done && done();
        });
    };

    loadChannels(function () {
        var rid = row.id || idFromUrl;
        if (oper === 'edit' && rid) {
            getFn(SYS.CONFIG.index_url + '?ctl=Property_Manage&met=apiClientGet&typ=json', {id: rid}, function (res) {
                if (res && res.status == 200 && res.data) {
                    fillForm(res.data);
                } else {
                    fillForm(row);
                }
            }, function () { fillForm(row); });
        } else {
            fillForm({status: 'ACTIVE'});
        }
    });

    if (api) {
        api.button({
            id: 'confirm', name: '保存', focus: true,
            callback: function () {
                var channelId = String($('#channel_id').val() || '').trim();
                var clientId = String($('#client_id').val() || '').trim();
                var keyId = String($('#key_id').val() || '').trim();
                var tenant = String($('#property_tenant_id').val() || '').trim();
                var secret = String($('#secret').val() || '').trim();
                var idRe = /^[A-Za-z0-9_\-\.]{1,64}$/;
                var clientRe = /^[A-Za-z0-9_\-\.]{2,64}$/;

                if (!channelId) {
                    tipFn.call(parent.Public || Public, {type: 1, content: '请选择渠道'});
                    return false;
                }
                if (!clientRe.test(clientId) || !idRe.test(keyId) || !idRe.test(tenant)) {
                    tipFn.call(parent.Public || Public, {type: 1, content: 'Client Id / Key Id / 租户ID 格式非法'});
                    return false;
                }
                if (oper === 'add' && !secret) {
                    tipFn.call(parent.Public || Public, {type: 1, content: '请填写或生成密钥'});
                    return false;
                }
                if (secret && (secret.length < 8 || secret.length > 128)) {
                    tipFn.call(parent.Public || Public, {type: 1, content: '密钥长度需 8～128'});
                    return false;
                }

                var url = SYS.CONFIG.index_url + '?ctl=Property_Manage&met=apiClientSave&typ=json';
                postFn(url, $('#manage-form').serialize(), function (data) {
                    if (data && (data.status == 200 || data.status === '200')) {
                        tipFn.call(parent.Public || Public, {content: data.msg || '保存成功'});
                        try {
                            if (api.data && typeof api.data.callback === 'function') {
                                api.data.callback(data.data, api.data.oper, api.data.rowId || (data.data && data.data.id));
                            }
                        } catch (e) {}
                        try {
                            if (parent.$ && parent.$('#table').length) {
                                parent.$('#table').bootstrapTable('refresh');
                            }
                        } catch (e2) {}
                        api.close();
                    } else {
                        tipFn.call(parent.Public || Public, {
                            type: 1,
                            content: (data && data.msg) ? data.msg : '保存失败'
                        });
                    }
                }, function () {
                    tipFn.call(parent.Public || Public, {type: 1, content: '请求失败或超时'});
                });
                return false;
            }
        });
    }
});
</script>
