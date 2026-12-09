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
                        <div class="btn-group form-group-xy">
                            <a class="btn btn-primary btn-defined" id="btn-search">查询</a>
                            <a class="btn btn-default btn-defined" id="btn-reset">重置</a>
                            <a class="btn btn-primary btn-defined" id="btn-add">发布新版本</a>
                        </div>
                    </form>
                    <p class="text-muted" style="margin-top:8px;">规则按版本追加，不覆盖历史；取整口径当前为向下取整（待业务确认）。小区名称来自「小区映射」。</p>
                    <table id="table" class="text-nowrap"></table>
                </div>
            </div>
        </div>
    </div>
</div>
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
            });
            $('#btn-add').click(function (e) {
                e.preventDefault();
                $.dialog({
                    title: '发布积分规则版本',
                    content: 'url:' + SYS.CONFIG.index_url + '?ctl=Property_Manage&met=ruleEdit&typ=e',
                    data: {oper: 'add', callback: $handle.callback.bind($handle)},
                    width: 560, height: 420, lock: true
                });
            });
            return this;
        },
        initGridEvent: function () { return this; }
    });
    var cols = [
        {field: 'id', title: 'ID', align: 'center', width: 70},
        {
            field: 'mall_community_id', title: '商城小区', align: 'left',
            formatter: function (v, row) {
                var name = row.community_name || '';
                if (name) {
                    return '<strong>' + $('<div/>').text(name).html() + '</strong>'
                        + ' <span class="text-muted">#' + v + '</span>';
                }
                return '#' + (v || '') + ' <span class="text-muted">(未映射名称)</span>';
            }
        },
        {field: 'rule_version', title: '版本', align: 'center'},
        {field: 'enabled', title: '开关', align: 'center', formatter: function (v) { return v == 1 ? '开启' : '关闭'; }},
        {field: 'points_per_yuan', title: '积分/元', align: 'center'},
        {field: 'effective_at', title: '生效时间', align: 'center'},
        {field: 'expired_at', title: '失效时间', align: 'center'},
        {field: 'change_reason', title: '变更原因', align: 'center'},
        {field: 'created_by', title: '操作人', align: 'center'},
        {field: 'created_at', title: '创建时间', align: 'center'}
    ];
    $handle.init($grid, $form, 'id', 'Property_Manage', '');
    $handle.initDom().initEvent().initGrid(cols, {
        url: SYS.CONFIG.index_url + '?ctl=Property_Manage&met=pointsRuleList&typ=json',
        uniqueId: 'id', idField: 'id', sortName: 'id', sortOrder: 'desc',
        jsonReader: {root: 'data.items', records: 'data.records', total: 'data.total', repeatitems: false, id: 'id'}
    }).initGridEvent();
});
</script>
