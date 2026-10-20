$(function() {
    var $grid = $("#table");
    var $form = $("#manage-form");
    var $handle = $.extend(handle, {
        //操作项格式化，适用于有“修改、删除”操作的表格
        operFormatter: function(val, row, index)
        {
            var cls = row.app_release == 1 ? 'disabled' : '';

            var html_con = '<div class="operating" data-id="' + row.id + '"><a href="javascript:;"" class="btn-editone ' + cls + '" data-toggle="tooltip" title="' + __('编辑') + '" data-original-title="' + __('编辑') + '">' + __('编辑') + '</a></div>';
            return html_con;
        },

        statusFormatter : function (val, row, index)
        {
            var name = opt['colModel']['name'];

            var text = val == 0 ? __('预发布') : __('已发布');
            var cls = val == 0 ? 'label-success' : 'label-default disabled';

            return '<span class="set-status label ' + cls + '" data-name="' + name + '" data-enable="' + val + '" data-id="' + row.id + '">' + text + '</span>';
        },

        initDom: function() {
            return this;
        },

        initEvent: function() {
            return this;
        },

        initField: function(rowData) {
            if (rowData.id) {
                $('#app_version_release_id').val(rowData.app_version_release_id);
                $('#app_id').val(rowData.app_id);
                $('#app_version').val(rowData.app_version);
                $('#app_pre_version').val(rowData.app_pre_version);
                $('#app_svn_version').val(rowData.app_svn_version);
                $('#app_res_filename').val(rowData.app_res_filename);
                $('#app_res_filesize').val(rowData.app_res_filesize);
                $('#app_package_url').val(rowData.app_package_url);
                $('#app_res_time').val(rowData.app_res_time);
                $('#app_update_log').val(rowData.app_update_log);
                $("input[name='app_reinstall'][value=" + rowData.app_reinstall + "]").click();
                $("input[name='app_release'][value=" + rowData.app_release + "]").click();

                //$('#' + this.$priKey).attr("readonly", "readonly");
                //$('#' + this.$priKey).addClass('ui-input-dis');
                this.initState();
            }

            return this;
        },

        resetForm: function(t) {
            $('#app_version_release_id').val('');
            $('#app_id').val('');
            $('#app_version').val('');
            $('#app_svn_version').val('');
            $('#app_pre_version').val('');
            $('#app_res_filename').val('');
            $('#app_res_filesize').val('');
            $('#app_package_url').val('');
            $('#app_res_time').val('');
            $('#app_update_log').val('');
            $("input[name='app_reinstall'][value=0]").click();
            $("input[name='app_release'][value=0]").click();

            this.initState();

            return this;
        }
    });

    var $col_model = [{
        field: "app_version_release_id",
        title: __("发布版本Id"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "app_id",
        title: "AppId",
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "app_version",
        title: __("当前版本"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "app_svn_version",
        title: __("当前SVN版本"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "app_pre_version",
        title: __("上个版本"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "app_res_filename",
        title: __("资源名称"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "app_res_filesize",
        title: __("文件大小"),
        classes: "",
        align: "center",
        visible: true,
        formatter: function(val, row, index) {
            return bytes_to_size(val);
        }
    }, {
        field: "app_package_url",
        title: __("安装包地址"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "app_res_time",
        title: __("版本时间"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "app_reinstall",
        title: __("更新类型"),
        classes: "",
        align: "center",
        visible: true,
        formatter: function(val, row, index) {
            var r = [
                __("动态增量升级"),
                __("强制APP下载全新安装包")
            ];
            return r[val];
        }
    }, {
        field: "app_release",
        title: __("是否发布"),
        classes: "",
        align: "center",
        visible: true,
        formatter: $handle.statusFormatter
    }, {
        field: "app_update_log",
        title: __("更新日志"),
        classes: "",
        align: "center",
        visible: true
    },{
        field: "operate",
        title: __("操作"),
        align: "center",
        visible: true,
        formatter: $handle.operFormatter
    }];

    var $opt = {};

    $handle.init($grid, $form, 'app_version_release_id', 'Base_AppVersionRelease', 'service');

    if ($grid.length > 0) {
        $handle.initDom().initEvent().initGrid($col_model, $opt).initGridEvent();
    }

    //manage
    if (frameElement && frameElement.api) {
        //var curRow, curCol, curArrears;
        var api = frameElement.api;

        $handle.initPopBtns(api, {
            fields: {},
        });

        $handle.initField(api.data.rowData || {}).initState();
    }
});