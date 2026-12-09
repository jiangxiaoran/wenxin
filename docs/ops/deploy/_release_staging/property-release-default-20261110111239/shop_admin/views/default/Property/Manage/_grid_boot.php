<?php if (!defined('ROOT_PATH')) exit('No Permission'); ?>
<?php
/** 列表页公共：bootstrap-table 简易封装，避免依赖 handle CRUD */
?>
<script>
window.PropertyAdmin = window.PropertyAdmin || {
    initTable: function($grid, opts) {
        var defaults = {
            method: 'get',
            striped: true,
            pagination: true,
            sidePagination: 'server',
            pageNumber: 1,
            pageSize: 20,
            pageList: [10, 20, 50],
            queryParamsType: '',
            queryParams: function(params) {
                var q = $('.title-form').serializeJSON ? $('.title-form').serializeJSON() : {};
                q.page = params.pageNumber || 1;
                q.rows = params.pageSize || 20;
                return q;
            },
            responseHandler: function(res) {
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
        $('#btn-search').off('click.pa').on('click.pa', function(e) {
            e.preventDefault();
            $grid.bootstrapTable('refresh', {pageNumber: 1});
        });
        $('#btn-reset').off('click.pa').on('click.pa', function(e) {
            e.preventDefault();
            var f = $(this).parents('form')[0];
            if (f) f.reset();
            $grid.bootstrapTable('refresh', {pageNumber: 1});
        });
    }
};
</script>
