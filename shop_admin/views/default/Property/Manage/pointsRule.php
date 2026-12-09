<?php if (!defined('ROOT_PATH')) exit('No Permission');?>
<div class="page-container">
    <div class="main-content">
        <section class="content-header">
            <ol class="breadcrumb">
                <li><a href="javascript:;">物业集成</a></li>
                <li><strong>积分规则</strong></li>
            </ol>
        </section>
        <div class="content-wrap">
            <div class="panel panel-default panel-intro">
                <div class="panel-body pt-5">
                    <form class="form-inline title-form" id="search-form">
                        <div class="form-group">
                            <label>商城小区:</label>
                            <select class="form-control" name="mall_community_id" id="filter_mall_community_id">
                                <option value="">全部</option>
                            </select>
                        </div>
                        <div class="form-group" style="margin-left:8px;">
                            <label class="checkbox-inline" style="padding-top:6px;">
                                <input type="checkbox" name="current_only" id="filter_current_only" value="1"> 仅看当前（生效/关闭）
                            </label>
                        </div>
                        <div class="btn-group form-group-xy">
                            <a class="btn btn-primary btn-defined" id="btn-search">查询</a>
                            <a class="btn btn-default btn-defined" id="btn-reset">重置</a>
                            <a class="btn btn-primary btn-defined" id="btn-add">发布新版本</a>
                            <a class="btn btn-default btn-defined" id="btn-heal" title="把同小区多余的未失效旧版补上失效时间">整理重叠版本</a>
                        </div>
                    </form>
                    <p class="text-muted" style="margin-top:8px;line-height:1.6;">
                        <strong>同一商城小区、同一时刻只有一条「当前生效」</strong>（计分取版本号最大且未失效的那条）。
                        「发布新版本」会给旧版写入失效时间；开关关闭时显示「当前关闭」（仍占当前席位、不发分）。
                        多个物业小区映到同一商城 ID 时名称仅作参考。取整为向下取整。
                    </p>
                    <table id="table" class="text-nowrap"></table>
                </div>
            </div>
        </div>
    </div>
</div>
<style>
.pr-badge{display:inline-block;padding:2px 8px;border-radius:3px;font-size:12px;line-height:1.4;white-space:nowrap;}
.pr-badge-active{background:#e8f8e8;color:#0a7a0a;font-weight:700;}
.pr-badge-disabled{background:#fff3e0;color:#c26400;font-weight:700;}
.pr-badge-scheduled{background:#e8f1ff;color:#1a5fb4;}
.pr-badge-expired{background:#f0f0f0;color:#888;}
.pr-badge-superseded{background:#f5f5f5;color:#999;}
</style>
<script>
$(function () {
    Public.ajaxGet(SYS.CONFIG.index_url + '?ctl=Property_Manage&met=mallCommunityOptions&typ=json', {}, function (res) {
        var html = '<option value="">全部</option>';
        if (res && res.status == 200 && res.data && res.data.items) {
            $.each(res.data.items, function (_, it) {
                html += '<option value="' + it.mall_community_id + '">'
                    + it.mall_community_id + ' · ' + (it.community_name || '未命名')
                    + '</option>';
            });
        }
        $('#filter_mall_community_id').html(html);
    });

    function lifecycleBadge(row) {
        var code = row.lifecycle || '';
        var label = row.lifecycle_label || '';
        if (!label) {
            if (row.is_active == 1) { code = 'ACTIVE'; label = '当前生效'; }
            else { code = 'SUPERSEDED'; label = '非当前'; }
        }
        var cls = 'pr-badge-superseded';
        if (code === 'ACTIVE') cls = 'pr-badge-active';
        else if (code === 'DISABLED_CURRENT') cls = 'pr-badge-disabled';
        else if (code === 'SCHEDULED') cls = 'pr-badge-scheduled';
        else if (code === 'EXPIRED') cls = 'pr-badge-expired';
        return '<span class="pr-badge ' + cls + '">' + $('<div/>').text(label).html() + '</span>';
    }

    var $grid = $("#table"), $form = $("#manage-form");
    var $handle = $.extend(handle, {
        operFormatter: function () { return ''; },
        initDom: function () { return this; },
        initEvent: function () {
            var t = this;
            $('#btn-search').click(function (e) {
                e.preventDefault();
                t.refreshGrid({query: $('#search-form').serializeJSON()});
            });
            $('#btn-reset').click(function (e) {
                e.preventDefault();
                $('#search-form')[0].reset();
                $('#filter_current_only').prop('checked', false);
            });
            $('#btn-add').click(function (e) {
                e.preventDefault();
                $.dialog({
                    title: '发布积分规则版本（同一小区追加版本）',
                    content: 'url:' + SYS.CONFIG.index_url + '?ctl=Property_Manage&met=ruleEdit&typ=e',
                    data: {
                        oper: 'add',
                        callback: function () {
                            t.refreshGrid({query: $('#search-form').serializeJSON()});
                        }
                    },
                    width: 600, height: 620, lock: true
                });
            });
            $('#btn-heal').click(function (e) {
                e.preventDefault();
                if (!confirm('将同小区「未写失效时间」的旧版本补上失效时间，只保留最高版本为开放。是否继续？')) {
                    return;
                }
                Public.ajaxPost(SYS.CONFIG.index_url + '?ctl=Property_Manage&met=pointsRuleHealOverlaps&typ=json', {}, function (res) {
                    var n = (res && res.data && res.data.closed != null) ? res.data.closed : 0;
                    Public.tips({content: (res && res.msg ? res.msg : '完成') + '（关闭 ' + n + ' 条）'});
                    t.refreshGrid({query: $('#search-form').serializeJSON()});
                }, function () {
                    Public.tips({type: 1, content: '整理失败'});
                });
            });
            return this;
        },
        initGridEvent: function () { return this; }
    });
    var cols = [
        {field: 'id', title: 'ID', align: 'center', width: 70},
        {
            field: 'mall_community_id', title: '商城小区ID', align: 'left', width: 200,
            formatter: function (v, row) {
                var mc = row.map_count ? Number(row.map_count) : 0;
                var name = row.community_name || '';
                var html = '<strong>#' + (v || '') + '</strong>';
                if (mc > 0) {
                    html += ' <span class="text-muted">映' + mc + '个物业小区</span>';
                }
                if (name) {
                    html += '<br/><span class="text-muted">例：' + $('<div/>').text(name).html() + '</span>';
                }
                return html;
            }
        },
        {field: 'rule_version', title: '版本', align: 'center', width: 60},
        {
            field: 'lifecycle', title: '状态', align: 'center', width: 100,
            formatter: function (v, row) { return lifecycleBadge(row); }
        },
        {field: 'enabled', title: '开关', align: 'center', width: 60, formatter: function (v) { return v == 1 ? '开启' : '关闭'; }},
        {
            field: 'strategy_label', title: '计算方式', align: 'left', width: 160,
            formatter: function (v, row) {
                // 优先用后端标注；兼容旧回包再解析 rule_config
                var label = v || '';
                var hint = (row && row.strategy_hint) ? String(row.strategy_hint) : '';
                if (!label) {
                    var cfg = null;
                    var raw = row && row.rule_config;
                    if (raw) {
                        if (typeof raw === 'object') cfg = raw;
                        else {
                            try {
                                var s = String(raw);
                                if (s.indexOf('&quot;') >= 0) {
                                    s = $('<textarea/>').html(s).text();
                                }
                                cfg = JSON.parse(s);
                            } catch (e) { cfg = null; }
                        }
                    }
                    label = (cfg && cfg.strategy === 'amount_multiplier_by_months') ? '按缴清周期' : '统一积分/元';
                }
                var html = $('<div/>').text(label).html();
                if (hint) {
                    html += '<br/><span class="text-muted" style="font-size:12px;">'
                        + $('<div/>').text(hint).html() + '</span>';
                }
                return html;
            }
        },
        {field: 'points_per_yuan', title: '积分/元(兜底)', align: 'center'},
        {field: 'effective_at', title: '生效时间', align: 'center'},
        {
            field: 'expired_at', title: '失效时间', align: 'center',
            formatter: function (v) { return v ? v : '-'; }
        },
        {field: 'change_reason', title: '变更原因', align: 'center'},
        {field: 'created_by', title: '操作人', align: 'center'},
        {field: 'created_at', title: '创建时间', align: 'center'}
    ];
    $handle.init($grid, $form, 'id', 'Property_Manage', '');
    $handle.initDom().initEvent().initGrid(cols, {
        url: SYS.CONFIG.index_url + '?ctl=Property_Manage&met=pointsRuleList&typ=json',
        uniqueId: 'id', idField: 'id', sortName: 'id', sortOrder: 'desc',
        jsonReader: {root: 'data.items', records: 'data.records', total: 'data.total', repeatitems: false, id: 'id'},
        rowStyle: function (row) {
            if (row && row.lifecycle === 'ACTIVE') {
                return {css: {'background-color': '#f3fbf3'}};
            }
            if (row && row.lifecycle === 'DISABLED_CURRENT') {
                return {css: {'background-color': '#fff8f0'}};
            }
            return {};
        }
    }).initGridEvent();
});
</script>
