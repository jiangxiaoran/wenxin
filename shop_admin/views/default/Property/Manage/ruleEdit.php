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
                    同一商城小区 ID 发新版本会追加版本号，并自动让旧版在本版「生效时间」失效；
                    计分同一时刻只认一条「当前生效」。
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
            <label class="col-sm-3 control-label">计算方式</label>
            <div class="col-sm-8">
                <select class="form-control" name="rule_strategy" id="rule_strategy">
                    <option value="flat_points_per_yuan">统一积分/元（现网逻辑）</option>
                    <option value="amount_multiplier_by_months">按缴清周期倍率（合同档）</option>
                </select>
                <p class="help-block" style="margin:6px 0 0;color:#888;">
                    合同：1 积分抵 1 元；不足半年 1:1，半年 1:1.2，一年及以上 1:1.5（按实缴金额 × 倍率取整）。
                </p>
            </div>
        </div>
        <div class="form-group" id="row-points-per-yuan">
            <label class="col-sm-3 control-label">积分/元</label>
            <div class="col-sm-8">
                <input type="text" class="form-control" name="points_per_yuan" id="points_per_yuan" value="1" placeholder="例如 1 表示 1 元=1 积分；10 表示 1 元=10 积分">
            </div>
        </div>
        <div id="row-months-tiers" style="display:none;">
            <div class="form-group">
                <label class="col-sm-3 control-label">不足半年倍率</label>
                <div class="col-sm-8">
                    <input type="text" class="form-control" name="under_half_year_multiplier" id="under_half_year_multiplier" value="1">
                    <p class="help-block" style="margin:6px 0 0;color:#888;">月数 1～5：积分 = floor(实缴金额 × 本倍率)，合同默认 1</p>
                </div>
            </div>
            <div class="form-group">
                <label class="col-sm-3 control-label">半年档倍率</label>
                <div class="col-sm-8">
                    <input type="text" class="form-control" name="half_year_multiplier" id="half_year_multiplier" value="1.2">
                    <p class="help-block" style="margin:6px 0 0;color:#888;">月数 6～11：合同默认 1.2</p>
                </div>
            </div>
            <div class="form-group">
                <label class="col-sm-3 control-label">一年及以上倍率</label>
                <div class="col-sm-8">
                    <input type="text" class="form-control" name="full_year_multiplier" id="full_year_multiplier" value="1.5">
                    <p class="help-block" style="margin:6px 0 0;color:#888;">月数 ≥12：合同默认 1.5</p>
                </div>
            </div>
            <div class="form-group">
                <label class="col-sm-3 control-label">其它月数默认倍率</label>
                <div class="col-sm-8">
                    <input type="text" class="form-control" name="default_multiplier" id="default_multiplier" value="1">
                </div>
            </div>
            <div class="form-group">
                <label class="col-sm-3 control-label">未传周期时</label>
                <div class="col-sm-8">
                    <select class="form-control" name="on_unknown_months" id="on_unknown_months">
                        <option value="FLAT_POINTS_PER_YUAN" selected>按积分/元发分（推荐，兼容旧调用）</option>
                        <option value="DEFAULT_MULTIPLIER">用默认倍率</option>
                        <option value="REJECT">不发分</option>
                    </select>
                    <p class="help-block" style="margin:6px 0 0;color:#888;">
                        有 period_start/end 时按日期推算月数命中档位；都不传时按上选项（默认等同原积分/元）。
                    </p>
                </div>
            </div>
        </div>
        <div class="form-group">
            <label class="col-sm-3 control-label">生效时间</label>
            <div class="col-sm-8">
                <input type="text" class="form-control" name="effective_at" id="effective_at" placeholder="YYYY-MM-DD HH:mm:ss，默认当前时间">
                <p class="help-block" style="margin:6px 0 0;color:#888;">
                    填未来时间则为「待生效」；到点后自动成为当前，旧版同时失效。
                </p>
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
    var getFn = (parent && parent.Public && parent.Public.ajaxGet) ? parent.Public.ajaxGet.bind(parent.Public) : Public.ajaxGet;

    function toggleStrategy() {
        var s = $('#rule_strategy').val();
        if (s === 'amount_multiplier_by_months') {
            $('#row-months-tiers').show();
            $('#row-points-per-yuan').hide();
        } else {
            $('#row-months-tiers').hide();
            $('#row-points-per-yuan').show();
        }
    }
    $('#rule_strategy').on('change', toggleStrategy);
    toggleStrategy();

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
                if ($('#rule_strategy').val() === 'amount_multiplier_by_months') {
                    $('#points_per_yuan').val($('#default_multiplier').val() || '1');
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
