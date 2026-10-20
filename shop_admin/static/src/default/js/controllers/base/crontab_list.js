$(function() {
    var $grid = $("#table");
    var $form = $("#manage-form");
    var $handle = $.extend(handle, {

        $w: 800,
        $h: 340,
        operFormatter : function (val, row, index)
        {
            var cls = '';

            if(row.crontab_buildin == 1){

                cls = 'disabled';
            }


            var html_con = '<div class="operating" data-id="' + row.id + '"><a href="javascript:;" class="btn-editone" data-toggle="tooltip" title="' + __('编辑') + '" data-original-title="' + __('编辑') + '">' + __('编辑') + '</a><span class="ui-icon ui-icon-trash ' + cls + '" title="' + __('删除') + '"></span></div>';

            return html_con;
        },

        initDom: function() {
            return this;
        },

        initEvent: function() {
            return this;
        },

        initField: function(rowData) {

            var that = this;
            Public.ajaxPost(SYS.CONFIG.index_url + "?ctl=Category&met=lists&typ=json&isDelete=2&type_number=task_file", {}, function (data)
            {
                if (data && data.status == 200)
                {
                    var items = data.data.items;
                    for(var i=0;i < items.length;i++){
                        $("#crontab_file").append(new Option(items[i].name, items[i].name, false, true));
                    }

                    if (rowData.id) {
                        $('#crontab_id').val(rowData.crontab_id);
                        $('#crontab_name').val(rowData.crontab_name);
                        $('#crontab_file').val(rowData.crontab_file);
                        $('#crontab_last_exe_time').val(rowData.crontab_last_exe_time);
                        $('#crontab_next_exe_time').val(rowData.crontab_next_exe_time);
                        $('#crontab_minute').val(rowData.crontab_minute);
                        $('#crontab_hour').val(rowData.crontab_hour);
                        $('#crontab_day').val(rowData.crontab_day);
                        $('#crontab_month').val(rowData.crontab_month);
                        $('#crontab_week').val(rowData.crontab_week);
                        $("input[name='crontab_enable'][value='" + rowData.crontab_enable + "']").click();
                        $("input[name='crontab_buildin'][value='" + rowData.crontab_buildin + "']").click();

                        $('#crontab_file').attr("readonly", "readonly");
                        $('#crontab_last_exe_time').attr("readonly", "readonly");
                        $('#crontab_next_exe_time').attr("readonly", "readonly");
                        //$('#' + this.$priKey).addClass('ui-input-dis');
                        that.initState();
                    }
                    else
                    {
                        that.resetForm();
                    }
                }
                else
                {
                    parent.Public.tips({type: 1, content: __('删除失败！') + data.msg});
                }
            });
            //
            // $("#crontab_file").select2({
            //     width: "100%",
            //     multiple: true,
            //     data: defaultPage.SYSTEM.rightsGroupList
            // });

            return this;
        },

        resetForm: function(t) {
            $('#crontab_id').val('');
            $('#crontab_name').val('');
            $('#crontab_file').val('');
            $('#crontab_last_exe_time').val('');
            $('#crontab_next_exe_time').val('');
            $('#crontab_minute').val('');
            $('#crontab_hour').val('');
            $('#crontab_day').val('');
            $('#crontab_month').val('');
            $('#crontab_week').val('');
            $("input[name='crontab_enable'][value='1']").click();
            $("input[name='crontab_buildin'][value='0']").click();

            this.initState();

            return this;
        }
    });

    var $col_model = [{
        field: "operate",
        title: __("操作"),
        align: "center",
        visible: true,
        formatter: $handle.operFormatter
    }, {
        field: "crontab_id",
        title: __("任务编号"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "crontab_name",
        title: __("名称"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "crontab_file",
        title: __("脚本"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "crontab_last_exe_time",
        title: __("上次执行时间"),
        classes: "",
        align: "center",
        visible: true,
        formatter: function(val, row, index) {
            return new Date(parseInt(val) * 1000).format('yyyy-MM-dd h:m:s');
        }
    }, {
        field: "crontab_next_exe_time",
        title: __("下次执行时间"),
        classes: "",
        align: "center",
        visible: true,
        formatter: function(val, row, index) {
            return new Date(parseInt(val) * 1000).format('yyyy-MM-dd h:m:s');
        }
    }, {
        field: "crontab_minute",
        title: __("分钟"),
        classes: "",
        align: "center",
        visible: true,
        formatter: function(val, row, index) {
            var r = {
                "*": __("每分"),
                "1": "1",
                "2": "2",
                "3": "3",
                "4": "4",
                "5": "5",
                "6": "6",
                "7": "7",
                "8": "8",
                "9": "9",
                "10": "10",
                "11": "11",
                "12": "12",
                "13": "13",
                "14": "14",
                "15": "15",
                "16": "16",
                "17": "17",
                "18": "18",
                "19": "19",
                "20": "20",
                "21": "21",
                "22": "22",
                "23": "23",
                "24": "24",
                "25": "25",
                "26": "26",
                "27": "27",
                "28": "28",
                "29": "29",
                "30": "30",
                "31": "31",
                "32": "32",
                "33": "33",
                "34": "34",
                "35": "35",
                "36": "36",
                "37": "37",
                "38": "38",
                "39": "39",
                "40": "40",
                "41": "41",
                "42": "42",
                "43": "43",
                "44": "44",
                "45": "45",
                "46": "46",
                "47": "47",
                "48": "48",
                "49": "49",
                "50": "50",
                "51": "51",
                "52": "52",
                "53": "53",
                "54": "54",
                "55": "55",
                "56": "56",
                "57": "57",
                "58": "58",
                "59": "59",
                "60": "60"
            };
            return r[val];
        }
    }, {
        field: "crontab_hour",
        title: __("小时"),
        classes: "",
        align: "center",
        visible: true,
        formatter: function(val, row, index) {
            var r = {
                "*": __("任意"),
                "1": "1",
                "2": "2",
                "3": "3",
                "4": "4",
                "5": "5",
                "6": "6",
                "7": "7",
                "8": "8",
                "9": "9",
                "10": "10",
                "11": "11",
                "12": "12",
                "13": "13",
                "14": "14",
                "15": "15",
                "16": "16",
                "17": "17",
                "18": "18",
                "19": "19",
                "20": "20",
                "21": "21",
                "22": "22",
                "23": "23",
                "24": "24"
            };
            return r[val];
        }
    }, {
        field: "crontab_day",
        title: __("每天"),
        classes: "",
        align: "center",
        visible: true,
        formatter: function(val, row, index) {
            var r = {
                "*": __("任意"),
                "1": "1",
                "2": "2",
                "3": "3",
                "4": "4",
                "5": "5",
                "6": "6",
                "7": "7",
                "8": "8",
                "9": "9",
                "10": "10",
                "11": "11",
                "12": "12",
                "13": "13",
                "14": "14",
                "15": "15",
                "16": "16",
                "17": "17",
                "18": "18",
                "19": "19",
                "20": "20",
                "21": "21",
                "22": "22",
                "23": "23",
                "24": "24",
                "25": "25",
                "26": "26",
                "27": "27",
                "28": "28",
                "29": "29",
                "30": "30"
            };
            return r[val];
        }
    }, {
        field: "crontab_month",
        title: __("每月"),
        classes: "",
        align: "center",
        visible: true,
        formatter: function(val, row, index) {
            var r = {
                "*": __("任意"),
                "1": __("1月"),
                "2": __("2月"),
                "3": __("3月"),
                "4": __("4月"),
                "5": __("5月"),
                "6": __("6月"),
                "7": __("7月"),
                "8": __("8月"),
                "9": __("9月"),
                "10": __("10月"),
                "11": __("11月"),
                "12": __("12月")
            };
            return r[val];
        }
    }, {
        field: "crontab_week",
        title: __("每周"),
        classes: "",
        align: "center",
        visible: true,
        formatter: function(val, row, index) {
            var r = {
                "*": __("每周"),
                "1": __("周一"),
                "2": __("周二"),
                "3": __("周三"),
                "4": __("周四"),
                "5": __("周五"),
                "6": __("周六"),
                "7": __("周日")
            };
            return r[val];
        }
    }, {
        field: "crontab_enable",
        title: __("是否启用"),
        classes: "",
        align: "center",
        visible: true,
        formatter: function(val, row, index) {
            var r = [
                __("禁用"),
                __("启用")
            ];
            return r[val];
        }
    }, {
        field: "crontab_buildin",
        title: __("是否内置"),
        classes: "",
        align: "center",
        visible: true,
        formatter: function(val, row, index) {
            var r = [
                __("否"),
                __("是")
            ];
            return r[val];
        }
    }, {
        field: "crontab_remark",
        title: __("备注"),
        classes: "",
        align: "center",
        visible: true
    }];

    $handle.init($grid, $form, 'crontab_id', 'Base_Crontab', '');

    var $opt = {};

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