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
                <p class="help-block" style="margin:6px 0 0;color:#888;">来自「渠道管理」中的外部渠道</p>
            </div>
        </div>
        <div class="form-group">
            <label class="col-sm-3 control-label"><span class="text-danger">*</span> 物业租户</label>
            <div class="col-sm-8">
                <select class="form-control" name="property_tenant_id" id="property_tenant_id">
                    <option value="">请先选择渠道</option>
                </select>
                <p class="help-block" style="margin:6px 0 0;color:#888;">
                    租户在「API密钥」中登记（property_tenant_id = 物业接入主体，由双方约定，不是渠道ID、也不是小区ID）。
                    无选项请先到 API密钥 新增客户端。
                </p>
            </div>
        </div>
        <div class="form-group">
            <label class="col-sm-3 control-label"><span class="text-danger">*</span> 物业小区ID</label>
            <div class="col-sm-8">
                <input type="text" class="form-control" name="property_community_id" id="property_community_id"
                       maxlength="64" placeholder="物业侧小区唯一标识" autocomplete="off">
            </div>
        </div>
        <div class="form-group">
            <label class="col-sm-3 control-label"><span class="text-danger">*</span> 小区名称</label>
            <div class="col-sm-8">
                <input type="text" class="form-control" name="community_name" id="community_name"
                       maxlength="128" placeholder="展示名称" autocomplete="off">
            </div>
        </div>
        <div class="form-group">
            <label class="col-sm-3 control-label">商城小区ID</label>
            <div class="col-sm-8">
                <input type="number" class="form-control" name="mall_community_id" id="mall_community_id"
                       min="1" placeholder="已映射时必填，如 1">
                <p class="help-block" style="margin:6px 0 0;color:#888;">与积分规则中的「商城小区ID」一致；填写后默认视为已映射</p>
            </div>
        </div>
        <div class="form-group">
            <label class="col-sm-3 control-label">映射状态</label>
            <div class="col-sm-8">
                <select class="form-control" name="mapping_status" id="mapping_status">
                    <option value="MAPPED">已映射</option>
                    <option value="PENDING_MAPPING">待映射</option>
                    <option value="INACTIVE">停用</option>
                </select>
            </div>
        </div>
        <div class="form-group">
            <label class="col-sm-3 control-label">物业状态</label>
            <div class="col-sm-8">
                <select class="form-control" name="property_status" id="property_status">
                    <option value="ACTIVE">ACTIVE（可用）</option>
                    <option value="INACTIVE">INACTIVE（物业侧停用）</option>
                </select>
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

    var loadTenants = function (channelId, selectedTenant, done) {
        var html = '<option value="">请选择物业租户</option>';
        if (!channelId) {
            $('#property_tenant_id').html('<option value="">请先选择渠道</option>');
            done && done();
            return;
        }
        getFn(SYS.CONFIG.index_url + '?ctl=Property_Manage&met=tenantOptions&typ=json',
            {channel_id: channelId}, function (res) {
                var found = false;
                if (res && res.status == 200 && res.data && res.data.items && res.data.items.length) {
                    $.each(res.data.items, function (_, it) {
                        var tid = it.property_tenant_id;
                        var label = tid + '（client: ' + (it.client_id || '-') + '）';
                        html += '<option value="' + tid + '">' + label + '</option>';
                        if (selectedTenant && String(selectedTenant) === String(tid)) found = true;
                    });
                } else {
                    html = '<option value="">该渠道下无租户，请先在 API密钥 登记</option>';
                }
                // 编辑时若历史租户不在 ACTIVE 列表，仍保留选项避免丢数据
                if (selectedTenant && !found) {
                    html += '<option value="' + selectedTenant + '">' + selectedTenant + '（原值）</option>';
                }
                $('#property_tenant_id').html(html);
                if (selectedTenant) {
                    $('#property_tenant_id').val(String(selectedTenant));
                }
                done && done();
            }, function () {
                tipFn.call(parent.Public || Public, {type: 1, content: '加载租户列表失败'});
                done && done();
            });
    };

    var fillForm = function (data) {
        data = data || {};
        $('#id').val(data.id || '');
        if (data.channel_id) {
            $('#channel_id').val(String(data.channel_id));
        }
        $('#property_community_id').val(data.property_community_id || '');
        $('#community_name').val(data.community_name || '');
        $('#mall_community_id').val(data.mall_community_id || '');
        var st = data.mapping_status || 'MAPPED';
        if (oper === 'edit' && st === 'PENDING_MAPPING' && data.mall_community_id) {
            st = 'MAPPED';
        }
        $('#mapping_status').val(st);
        $('#property_status').val(data.property_status || 'ACTIVE');
        loadTenants(data.channel_id || $('#channel_id').val(), data.property_tenant_id || '');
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
            tipFn.call(parent.Public || Public, {type: 1, content: '加载渠道列表失败'});
            done && done();
        });
    };

    $('#channel_id').on('change', function () {
        loadTenants($(this).val(), '');
    });
    $('#mall_community_id').on('change input', function () {
        if (String($(this).val() || '').trim() !== '' && $('#mapping_status').val() === 'PENDING_MAPPING') {
            $('#mapping_status').val('MAPPED');
        }
    });
    $('#mapping_status').on('change', function () {
        if ($(this).val() === 'INACTIVE') {
            $('#property_status').val('INACTIVE');
        }
    });

    loadChannels(function () {
        var rid = row.id || idFromUrl;
        if (oper === 'edit' && rid) {
            getFn(SYS.CONFIG.index_url + '?ctl=Property_Manage&met=communityMapGet&typ=json', {id: rid}, function (res) {
                if (res && res.status == 200 && res.data) {
                    fillForm(res.data);
                } else {
                    fillForm(row);
                    tipFn.call(parent.Public || Public, {
                        type: 1,
                        content: (res && res.msg) ? res.msg : '加载记录失败，已用列表数据填充'
                    });
                }
            }, function () {
                fillForm(row);
            });
        } else {
            fillForm({mapping_status: 'MAPPED', property_status: 'ACTIVE'});
        }
    });

    if (api) {
        api.button({
            id: 'confirm', name: '保存', focus: true,
            callback: function () {
                var channelId = String($('#channel_id').val() || '').trim();
                var tenant = String($('#property_tenant_id').val() || '').trim();
                var pcid = String($('#property_community_id').val() || '').trim();
                var name = String($('#community_name').val() || '').trim();
                var mallId = String($('#mall_community_id').val() || '').trim();
                var mapSt = $('#mapping_status').val();
                var idRe = /^[A-Za-z0-9_\-\.]{1,64}$/;

                if (!channelId) {
                    tipFn.call(parent.Public || Public, {type: 1, content: '请选择渠道'});
                    return false;
                }
                if (!tenant) {
                    tipFn.call(parent.Public || Public, {type: 1, content: '请选择物业租户（在 API密钥 中维护）'});
                    return false;
                }
                if (!pcid) {
                    tipFn.call(parent.Public || Public, {type: 1, content: '物业小区ID 必填'});
                    return false;
                }
                if (!idRe.test(pcid)) {
                    tipFn.call(parent.Public || Public, {type: 1, content: '物业小区ID 仅允许字母数字及 _ - .'});
                    return false;
                }
                if (!name) {
                    tipFn.call(parent.Public || Public, {type: 1, content: '小区名称必填'});
                    return false;
                }
                if (mapSt === 'MAPPED' && (!mallId || Number(mallId) <= 0)) {
                    tipFn.call(parent.Public || Public, {type: 1, content: '已映射时必须填写商城小区ID'});
                    return false;
                }

                var url = SYS.CONFIG.index_url + '?ctl=Property_Manage&met=communityMapSave&typ=json';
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
                    tipFn.call(parent.Public || Public, {type: 1, content: '请求失败或超时，请重试'});
                });
                return false;
            }
        });
    }
});
</script>
