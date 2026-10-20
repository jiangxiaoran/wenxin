//搜索默认次
$(function ()
{
    var curRow, curCol;
    var itemHandle = {
        del: function (t)
        {
            $.dialog.confirm(__("请确认是否删除？"), function ()
            {
                parent.parent.Public.tips({content: __("属性删除成功！")});
                $("#grid").jqGrid("delRowData", t)
            })
        },

        //操作项格式化，适用于有“修改、删除”操作的表格
        operFormatter: function (val, row, index)
        {
            var html_con = '<div class="operating" data-id="' + opt.rowId + '"><span class="ui-icon ui-icon-plus" title="新增行">&#xe605;</span><span class="ui-icon ui-icon-trash" title="删除行"></span></div>';
            return html_con;
        }
    };


    function initDefaultSearchWordsGrid()
    {
        var grid_row = Public.setGrid();
        var colModel = [{
            field: "operate",
            title: __("操作"),
            align: "center",
            visible: true,
            formatter: itemHandle.operFormatter
        }, {
            field: "default_search_words",
            title: __("搜索词"),
            classes: "",
            align: "center",
            visible: true
        }, {
            field: "default_search_label",
            title: __("搜索显示词"),
            classes: "",
            align: "center",
            visible: true
        }];

        $('#grid').jqGrid({
            data: suggest_search_data,
            datatype: 'local',
            autowidth: true,
            shrinkToFit: true,
            forceFit: true,
            cellEdit: true,
            cellsubmit : 'clientArray',
            cellurl : SYS.CONFIG.index_url + '?ctl=Base_ProductAssistDefaultSearchWords&met=edit&typ=json',
            width: grid_row.w,
            height: 200,
            altRows: true,
            gridview: true,
            onselectrow: false,
            multiselect: false, //多选
            colModel: colModel,
            cmTemplate: {
                sortable: true
            },
            sortname: "default_search_words", //指定默认排序的列
            sortorder: "asc", //指定默认排序方式
            //pager: '#grid-pager',
            viewrecords: false,
            rowNum: 100,
            rowList: [100, 200, 500],
            prmNames: { //向后台传递的参数,重新命名
                //page:"page.currentPage",
                //rows:"page.pageSize"
            },
            //scroll: 1,
            jsonReader: {
                root: "data.items",
                records: "data.records",
                total: "data.total",
                repeatitems: false,
                id: "default_search_words_id"
            },
            beforeEditCell:function(rowid,cellname,v,iRow,iCol){
                curRow = iRow;
                curCol = iCol;

            },
            resizeStop: function (newwidth, index)
            {
            }
        });

    }

    if ($(".grid-wrap").length > 0)
    {
        initDefaultSearchWordsGrid();
    }

    _self = {
        newId: -1
    };

    //新增分录
    $("#grid").on('click', '.ui-icon-plus', function (e)
    {
        var rowId = $(this).parent().data('id');
        var newId = $('#grid tbody tr').length;
        var datarow = {id: _self.newId};
        //$("#grid").jqGrid('resetSelection');
        //$("#grid").jqGrid("restoreCell",curRow,curCol);
        $('#grid').jqGrid('saveCell', curRow, curCol);

        var su = $("#grid").jqGrid('addRowData', _self.newId, datarow, 'before', rowId);
        if (su)
        {
            $(this).parents('td').removeAttr('class');
            $(this).parents('tr').removeClass('selected-row ui-state-hover');
            $("#grid").jqGrid('resetSelection');
            _self.newId--;
        }
    });

    $('#grid').on("click", ".operating .ui-icon-trash", function (t)
    {
        t.preventDefault();

        var e = $(this).parent().data("id");

        itemHandle.del(e)
    });


    if ($('#default-search-setting-form').length > 0)
    {
        $('#default-search-setting-form').on("click", "a#submit-btn", function (e)
        {
            $.dialog.confirm(__('修改立马生效,是否继续？'), function ()
                {

                    $('#grid').jqGrid('saveCell', curRow, curCol);

                    var por = $('#grid').jqGrid('getRowData');
                    var default_search_rows = {};

                    $.each(por,function(name, value){
                        var array = {};
                        array['default_search_label'] = value.default_search_label;
                        array['default_search_words'] = value.default_search_words;
                        //array['default_search_words_id']  = $(value.operate).data('id');
                        default_search_rows[name] = array;
                    });

                    var params = {
                        "config_type[]": 'search',
                        "search[suggest_search_words]": default_search_rows,
                    };

                    Public.ajaxPost(SYS.CONFIG.index_url + '?ctl=Config&met=edit&typ=json', params, function (data)
                    {
                        if (data.status == 200)
                        {
                            parent.Public.tips({content: __('修改操作成功！')});
                        }
                        else
                        {
                            parent.Public.tips({type: 1, content: data.msg || __('操作无法成功，请稍后重试！')});
                        }
                    });
                },
                function ()
                {
                });
        });
    }
});
