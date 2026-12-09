<?php if (!defined('ROOT_PATH')) exit('No Permission'); ?>
<script>
window.ServiceAdmin = window.ServiceAdmin || {
    ctl: 'Service_Manage',
    url: function (met, typ) {
        typ = typ || 'json';
        return SYS.CONFIG.index_url + '?ctl=Service_Manage&met=' + met + '&typ=' + typ;
    },
    initTable: function ($grid, opts) {
        var defaults = {
            method: 'get',
            striped: true,
            pagination: true,
            sidePagination: 'server',
            pageNumber: 1,
            pageSize: 20,
            pageList: [10, 20, 50],
            queryParamsType: '',
            queryParams: function (params) {
                var q = $('#search-form').serializeJSON ? $('#search-form').serializeJSON() : {};
                q.page = params.pageNumber || 1;
                q.rows = params.pageSize || 20;
                return q;
            },
            responseHandler: function (res) {
                if (!res || res.status != 200) {
                    parent.Public && parent.Public.tips({type: 1, content: (res && res.msg) ? res.msg : '加载失败'});
                    return { total: 0, rows: [] };
                }
                return {
                    total: (res.data && res.data.records) ? res.data.records : 0,
                    rows: (res.data && res.data.items) ? res.data.items : []
                };
            }
        };
        $grid.bootstrapTable($.extend(true, {}, defaults, opts));
        $('#btn-search').off('click.sa').on('click.sa', function (e) {
            e.preventDefault();
            $grid.bootstrapTable('refresh', {pageNumber: 1});
        });
        $('#btn-reset').off('click.sa').on('click.sa', function (e) {
            e.preventDefault();
            var f = $('#search-form')[0];
            if (f) f.reset();
            $grid.bootstrapTable('refresh', {pageNumber: 1});
        });
        $('#btn-refresh').off('click.sa').on('click.sa', function (e) {
            e.preventDefault();
            $grid.bootstrapTable('refresh');
        });
    },
    openDialog: function (opts) {
        $.dialog($.extend({
            width: 560,
            height: 480,
            max: false,
            min: false,
            cache: false,
            lock: true,
            padding: '0'
        }, opts));
    },
    tipOk: function (msg) {
        parent.Public && parent.Public.tips({content: msg || '成功'});
    },
    tipErr: function (msg) {
        parent.Public && parent.Public.tips({type: 1, content: msg || '失败'});
    }
};
</script>
