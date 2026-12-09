<?php if (!defined('ROOT_PATH')) exit('No Permission');?>
<div class="page-container">
    <div class="main-content">
        <section class="content-header">
            <ol class="breadcrumb">
                <li><a href="javascript:;">物业集成</a></li>
                <li><strong>渠道二维码</strong></li>
            </ol>
        </section>
        <div class="content-wrap">
            <div class="panel panel-default panel-intro">
                <div class="panel-body pt-5">
                    <form class="form-inline title-form" id="search-form">
                        <div class="form-group">
                            <label>渠道:</label>
                            <select class="form-control" name="channel_id" id="channel_id">
                                <option value="">全部</option>
                            </select>
                        </div>
                        <div class="btn-group form-group-xy">
                            <a class="btn btn-primary btn-defined" id="btn-search">查询</a>
                            <a class="btn btn-default btn-defined" id="btn-reset">重置</a>
                            <a class="btn btn-primary btn-defined" id="btn-gen">生成小程序码</a>
                        </div>
                    </form>
                    <p class="text-muted" style="margin-top:8px;">scene 约定：c_{channel_code}；落地页 pages/index/index。生成依赖微信小程序 appid/secret。</p>
                    <table id="table" class="text-nowrap"></table>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
$(function () {
    Public.ajaxGet(SYS.CONFIG.index_url + '?ctl=Property_Manage&met=channelOptions&typ=json', {}, function (res) {
        if (res && res.status == 200 && res.data && res.data.items) {
            var html = '<option value="">全部</option>';
            $.each(res.data.items, function (_, it) {
                html += '<option value="' + it.channel_id + '">' + it.channel_id + ' - ' + it.channel_code + ' (' + it.channel_name + ')</option>';
            });
            $('#channel_id').html(html);
        }
    });

    var $grid = $("#table"), $form = $("#manage-form");
    var $handle = $.extend(handle, {
        operFormatter: function (val, row) {
            var html = '<div class="operating" data-id="' + row.id + '">';
            if (row.gen_status === 'SUCCESS' && row.file_url) {
                html += '<a href="' + row.file_url + '" target="_blank">下载/查看</a> ';
            } else if (row.fail_reason) {
                html += '<span class="text-muted">失败</span> ';
            }
            html += '<a href="javascript:;" class="btn-del-qr text-danger">删除</a></div>';
            return html;
        },
        initDom: function () { return this; },
        initEvent: function () {
            var t = this;
            var refreshWithFilter = function () {
                t.refreshGrid({query: $('#search-form').serializeJSON()});
            };
            $('#btn-search').click(function (e) {
                e.preventDefault();
                refreshWithFilter();
            });
            $('#btn-reset').click(function (e) {
                e.preventDefault();
                $('#search-form')[0].reset();
                refreshWithFilter();
            });
            $('#channel_id').on('change', function () {
                refreshWithFilter();
            });
            $('#btn-gen').click(function (e) {
                e.preventDefault();
                var cid = $('#channel_id').val();
                if (!cid) {
                    parent.Public.tips({type: 1, content: '请先选择渠道'});
                    return;
                }
                $.dialog.confirm('确认为渠道 ' + cid + ' 生成小程序码？', function () {
                    Public.ajaxPost(
                        SYS.CONFIG.index_url + '?ctl=Property_Channel&met=generateQrcode&typ=json',
                        {channel_id: cid},
                        function (data) {
                            if (data && data.status == 200) {
                                parent.Public.tips({content: '生成成功'});
                                refreshWithFilter();
                            } else {
                                parent.Public.tips({
                                    type: 1,
                                    content: (data && data.msg) ? data.msg : '生成失败'
                                });
                                try { refreshWithFilter(); } catch (e) {}
                            }
                        },
                        function () {
                            parent.Public.tips({
                                type: 1,
                                content: '服务端响应错误：请确认本机可访问 api.weixin.qq.com，且已配置真实小程序 AppID/Secret'
                            });
                            try { refreshWithFilter(); } catch (e2) {}
                        }
                    );
                });
            });
            return this;
        },
        initGridEvent: function () {
            var t = this;
            $grid.on('click', '.btn-del-qr', function (e) {
                e.preventDefault();
                var id = $(this).closest('.operating').data('id');
                $.dialog.confirm('确认删除该二维码记录？已打印出去的码仍可扫，仅清理后台记录与本地图片。', function () {
                    Public.ajaxPost(
                        SYS.CONFIG.index_url + '?ctl=Property_Channel&met=deleteQrcode&typ=json',
                        {id: id},
                        function (data) {
                            if (data && data.status == 200) {
                                parent.Public.tips({content: '已删除'});
                                t.refreshGrid({query: $('#search-form').serializeJSON()});
                            } else {
                                parent.Public.tips({type: 1, content: (data && data.msg) ? data.msg : '删除失败'});
                            }
                        }
                    );
                });
            });
            return this;
        }
    });
    var cols = [
        {field: 'id', title: 'ID', align: 'center'},
        {field: 'channel_id', title: '渠道ID', align: 'center'},
        {field: 'channel_code', title: '渠道编码', align: 'center'},
        {field: 'channel_name', title: '渠道名称', align: 'center'},
        {field: 'scene', title: 'scene', align: 'center'},
        {field: 'page', title: '页面', align: 'center'},
        {field: 'gen_status', title: '状态', align: 'center'},
        {field: 'created_at', title: '生成时间', align: 'center'},
        {
            field: 'preview', title: '预览', align: 'center',
            formatter: function (v, row) {
                if (row.file_url) {
                    return '<img src="' + row.file_url + '" style="width:60px;height:60px;">';
                }
                return '';
            }
        },
        {field: 'operate', title: '操作', align: 'center', formatter: $handle.operFormatter, width: 120}
    ];
    $handle.init($grid, $form, 'id', 'Property_Manage', '');
    $handle.initDom().initEvent().initGrid(cols, {
        url: SYS.CONFIG.index_url + '?ctl=Property_Manage&met=channelQrList&typ=json',
        uniqueId: 'id', idField: 'id', sortName: 'id', sortOrder: 'desc',
        jsonReader: {root: 'data.items', records: 'data.records', total: 'data.total', repeatitems: false, id: 'id'}
    }).initGridEvent();
});
</script>
