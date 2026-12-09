<?php if (!defined('ROOT_PATH')) exit('No Permission');?>
<?php include __DIR__ . '/_form_boot.php'; ?>
<div class="svc-form-page">
    <form id="manage-form">
        <input type="hidden" name="id" id="id" value="">
        <input type="hidden" name="dispatch_mode" value="MANUAL">
        <div class="form-row">
            <div class="lab"><span class="req">*</span>所属分类</div>
            <div class="ctl">
                <select class="form-control" name="category_id" id="category_id">
                    <option value="">请选择分类</option>
                </select>
            </div>
        </div>
        <div class="form-row">
            <div class="lab"><span class="req">*</span>服务名称</div>
            <div class="ctl"><input type="text" class="form-control" name="service_name" id="service_name" maxlength="100" autocomplete="off"></div>
        </div>
        <div class="form-row">
            <div class="lab">服务编码</div>
            <div class="ctl"><input type="text" class="form-control" name="service_code" id="service_code" maxlength="64" placeholder="留空自动生成"></div>
        </div>
        <div class="form-row">
            <div class="lab">封面图</div>
            <div class="ctl">
                <input type="hidden" name="cover_image" id="cover_image" value="">
                <div class="img-one" data-input="#cover_image">
                    <img src="" alt="" style="display:none;">
                    <div class="ph">点击上传<br>封面</div>
                    <input type="file" accept="image/*">
                </div>
                <p class="help">用于列表/详情主图</p>
            </div>
        </div>
        <div class="form-row">
            <div class="lab">详情图</div>
            <div class="ctl">
                <input type="hidden" name="images_json" id="images_json" value="[]">
                <div class="img-gallery" data-input="#images_json" data-max="6"></div>
                <p class="help">最多 6 张，点击 + 上传</p>
            </div>
        </div>
        <div class="form-row">
            <div class="lab"><span class="req">*</span>价格(元)</div>
            <div class="ctl"><input type="text" class="form-control" name="base_price" id="base_price" value="0.00" placeholder="如 99.00"></div>
        </div>
        <div class="form-row">
            <div class="lab">计价方式</div>
            <div class="ctl">
                <select class="form-control" name="pricing_type" id="pricing_type">
                    <option value="FIXED">固定价</option>
                </select>
                <p class="help">MVP 仅开放固定价</p>
            </div>
        </div>
        <div class="form-row">
            <div class="lab">时长(分)</div>
            <div class="ctl"><input type="number" class="form-control" name="service_duration" id="service_duration" value="60" min="0"></div>
        </div>
        <div class="form-row">
            <div class="lab">简介</div>
            <div class="ctl"><textarea class="form-control" name="description" id="description" rows="2"></textarea></div>
        </div>
        <div class="form-row">
            <div class="lab">服务内容</div>
            <div class="ctl"><textarea class="form-control" name="service_content" id="service_content" rows="2"></textarea></div>
        </div>
        <div class="form-row">
            <div class="lab">排序</div>
            <div class="ctl"><input type="number" class="form-control" name="sort_order" id="sort_order" value="0"></div>
        </div>
        <div class="form-row">
            <div class="lab">可预约</div>
            <div class="ctl">
                <select class="form-control" name="booking_enabled" id="booking_enabled">
                    <option value="1">是</option>
                    <option value="0">否</option>
                </select>
            </div>
        </div>
        <div class="form-row">
            <div class="lab">现场报价</div>
            <div class="ctl">
                <select class="form-control" name="onsite_quote_enabled" id="onsite_quote_enabled">
                    <option value="NONE">关闭</option>
                    <option value="ADDON">仅标准增项</option>
                    <option value="CUSTOM">仅自主报价</option>
                    <option value="BOTH">增项+自主报价</option>
                </select>
                <p class="help">打开后技师到达现场可提交报价，用户确认并补差后才能开始服务</p>
            </div>
        </div>
        <div class="form-row">
            <div class="lab">标准增项</div>
            <div class="ctl">
                <select class="form-control" name="addon_enabled" id="addon_enabled">
                    <option value="1">启用</option>
                    <option value="0">关闭</option>
                </select>
            </div>
        </div>
        <div class="form-row">
            <div class="lab">调价上限%</div>
            <div class="ctl">
                <input type="text" class="form-control" name="percentage_limit" id="percentage_limit" value="0.30" placeholder="0.30=30%">
                <p class="help">相对原应付的比例上限，如 0.5=50%</p>
            </div>
        </div>
        <div class="form-row">
            <div class="lab">调价上限(元)</div>
            <div class="ctl">
                <input type="text" class="form-control" name="amount_limit" id="amount_limit" value="500.00">
            </div>
        </div>
        <div class="form-row">
            <div class="lab">技师分佣</div>
            <div class="ctl">
                <select class="form-control" name="commission_type" id="commission_type" style="width:38%;display:inline-block;">
                    <option value="PERCENT">比例</option>
                    <option value="FIXED">固定额(分)</option>
                </select>
                <input type="text" class="form-control" name="commission_value" id="commission_value" value="0.7000" style="width:58%;display:inline-block;" placeholder="0.70=70%">
                <p class="help">完成确认后按可分佣金额结算到技师钱包</p>
            </div>
        </div>
        <div class="form-row">
            <div class="lab">状态</div>
            <div class="ctl">
                <select class="form-control" name="status" id="status">
                    <option value="DRAFT">草稿</option>
                    <option value="ON_SALE">上架</option>
                    <option value="OFF_SALE">下架</option>
                    <option value="DISABLED">禁用</option>
                </select>
            </div>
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
        $('#category_id').val(row.category_id || '');
        $('#service_name').val(row.service_name || '');
        $('#service_code').val(row.service_code || '');
        $('#cover_image').val(row.cover_image || '');
        $('#images_json').val(row.images_json || '[]');
        $('#base_price').val(row.base_price_yuan || (row.base_price != null ? (Number(row.base_price) / 100).toFixed(2) : '0.00'));
        $('#pricing_type').val(row.pricing_type || 'FIXED');
        $('#service_duration').val(row.service_duration != null ? row.service_duration : 60);
        $('#description').val(row.description || '');
        $('#service_content').val(row.service_content || '');
        $('#sort_order').val(row.sort_order != null ? row.sort_order : 0);
        $('#booking_enabled').val(row.booking_enabled != null ? String(row.booking_enabled) : '1');
        $('#onsite_quote_enabled').val(row.onsite_quote_enabled || 'NONE');
        $('#addon_enabled').val(row.addon_enabled != null ? String(row.addon_enabled) : '1');
        $('#commission_type').val(row.commission_type || 'PERCENT');
        $('#commission_value').val(row.commission_value != null ? row.commission_value : '0.7000');
        if (row.quote_rule) {
            $('#percentage_limit').val(row.quote_rule.percentage_limit != null ? row.quote_rule.percentage_limit : '0.30');
            $('#amount_limit').val(row.quote_rule.amount_limit_yuan || (row.quote_rule.amount_limit != null ? (Number(row.quote_rule.amount_limit)/100).toFixed(2) : '500.00'));
        }
        $('#status').val(row.status || 'DRAFT');
        // 重新绑定上传组件以刷新预览
        $('.img-one,.img-gallery').removeData('bound');
        SvcImgUpload.init(document);
    };

    SvcImgUpload.init(document);

    getFn(SYS.CONFIG.index_url + '?ctl=Service_Manage&met=categoryOptions&typ=json', {}, function (res) {
        var html = '<option value="">请选择分类</option>';
        if (res && res.status == 200 && res.data && res.data.items) {
            $.each(res.data.items, function (_, it) {
                html += '<option value="' + it.id + '">' + $('<div/>').text(it.name || '').html() + '</option>';
            });
        }
        $('#category_id').html(html);
        if (oper === 'edit' && idFromUrl) {
            getFn(SYS.CONFIG.index_url + '?ctl=Service_Manage&met=itemGet&typ=json', {id: idFromUrl}, function (r2) {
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
            if (!$('#category_id').val()) {
                tipFn({type: 1, content: '请选择分类'});
                return false;
            }
            if (!$.trim($('#service_name').val())) {
                tipFn({type: 1, content: '请填写服务名称'});
                return false;
            }
            var payload = $('#manage-form').serialize();
            postFn(SYS.CONFIG.index_url + '?ctl=Service_Manage&met=itemSave&typ=json', payload, function (res) {
                if (!(res && res.status == 200)) {
                    tipFn({type: 1, content: (res && res.msg) || '保存失败'});
                    return;
                }
                var sid = (res.data && res.data.id) || idFromUrl;
                var quoteOn = $('#onsite_quote_enabled').val();
                if (sid && quoteOn && quoteOn !== 'NONE') {
                    postFn(SYS.CONFIG.index_url + '?ctl=Service_Manage&met=quoteRuleSave&typ=json', {
                        service_id: sid,
                        onsite_quote_enabled: quoteOn,
                        addon_enabled: $('#addon_enabled').val(),
                        adjustment_mode: quoteOn,
                        percentage_limit: $('#percentage_limit').val(),
                        amount_limit: $('#amount_limit').val(),
                        allow_addon: quoteOn === 'CUSTOM' ? 0 : 1,
                        allow_custom_quote: (quoteOn === 'ADDON') ? 0 : 1,
                        max_quote_times: 5,
                        quote_expire_minutes: 60
                    }, function () {
                        tipFn({content: res.msg || '保存成功'});
                        if (api.data && api.data.callback) api.data.callback(res.data);
                        api.close();
                    });
                } else {
                    tipFn({content: res.msg || '保存成功'});
                    if (api.data && api.data.callback) api.data.callback(res.data);
                    api.close();
                }
            });
            return false;
        }
    });
});
</script>
