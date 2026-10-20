$(function() {
    var $grid = $("#table");
    var $form = $("#manage-form");
    var $handle = $.extend(handle, {
        initDom: function() {
            return this;
        },

        initEvent: function() {

            //点击区域选择
            $grid.on("click",".add-area-chosebox",function(){
                var obj = $(this);

                var id = obj.data('id');

                var gridData = $grid.data('gridData');
                if (!gridData) {
                    gridData = {};
                    $grid.data('gridData', gridData);
                }

                var all_ids = [];

                for(var i in gridData)
                {
                    if(i != id && gridData[i].subsite_city_ids)
                    {
                        for(var j = 0; j<gridData[i].subsite_city_ids.length; j++)
                        {
                            all_ids.push(gridData[i].subsite_city_ids[j]);

                        }
                    }
                }

                var rowData = gridData[id];
                var areaid = rowData.subsite_city_ids;

                var option = {
                    allareaid: all_ids,
                    areaid:areaid,
                    isScroll:true,                  //是否阻止滚动
                    fnYesBack:function(data){
                        var subsite_item_city_ids = '';
                        for (var x=0; x<data.id.length; x++)
                        {
                            subsite_item_city_ids += data.id[x][1];
                            subsite_item_city_ids += ',';
                        }
                        // 兼容处理，只有空的时候为字符串"1,"
                        if (subsite_item_city_ids === '1,'){
                            data = {
                                NameinJson: [],
                                id        : [],
                                idinJson  : []
                            }
                            subsite_item_city_ids = "";
                        }

                        //涉及到操作，全部重绘
                        $handle.$curRow = rowData['irow']

                        rowData['operate'] = null;
                        rowData['subsite_city_ids'] = data.id;
                        rowData['subsite_item_city_name'] = data.NameinJson;

                        $grid.jqGrid('setRowData', id, rowData);

                        Public.ajaxPost($handle.$url.editCity, {'id':id, 'subsite_item_city_ids':subsite_item_city_ids, 'subsite_item_city_name':data.NameinJson, 'subsite_city_ids':data.id});
                    }
                };
                obj.areaSelection(option);
            });
            return this;
        },

        initField: function(rowData) {
            if (rowData.id) {
                $('#subsite_id').val(rowData.subsite_id);
                $('#subsite_parent_id').val(rowData.subsite_parent_id);
                $('#subsite_name').val(rowData.subsite_name);
                $('#subsite_domain').val(rowData.subsite_domain);
                $('#subsite_city_ids').val(rowData.subsite_city_ids);
                $('#subsite_logo').val(rowData.subsite_logo);
                $('#subsite_copyright').val(rowData.subsite_copyright);
                $('#subsite_template').val(rowData.subsite_template);
                $('#subsite_wap_template').val(rowData.subsite_wap_template);

                $('#subsite_enable').bootstrapSwitch('state', rowData.subsite_enable);
                $('#subsite_title').val(rowData.subsite_title);
                $('#subsite_keywords').val(rowData.subsite_keywords);
                $('#subsite_description').val(rowData.subsite_description);
                $('#subsite_des').val(rowData.subsite_des);
                $('#user_id').val(rowData.user_id);
                //$('#' + this.$priKey).attr("readonly", "readonly");
                //$('#' + this.$priKey).addClass('ui-input-dis');
                this.initState();
            } else {
                $('#subsite_id').val('');
                $('#subsite_parent_id').val('');
                $('#subsite_name').val('');
                $('#subsite_domain').val('');
                $('#subsite_city_ids').val('');
                $('#subsite_logo').val('');
                $('#subsite_copyright').val('');
                $('#subsite_template').val('');
                $('#subsite_wap_template').val('');

                $('#subsite_enable').bootstrapSwitch('state',0);
                $('#subsite_title').val('');
                $('#subsite_keywords').val('');
                $('#subsite_description').val('');
                $('#subsite_des').val('');
                $('#user_id').val('');

                this.resetForm();
            }

            return this;
        },
        nameJson : function(data) {

            var nameJson = '';
            for (var y=0; y<data.length; y++)
            {
                if(data[y].ifAll)
                {
                    data[y].ifAll = 1;
                }
                else
                {
                    data[y].ifAll = 0;
                }

                var name = data[y];
                if(name.ifAll)
                {
                    nameJson += name.provinces;
                    nameJson += ';';
                }
                else
                {
                    nameJson += name.provinces;
                    nameJson += '(';

                    for(var z=0; z<name.citys.length; z++ )
                    {
                        nameJson += name.citys[z];
                        nameJson += ',';
                    }
                    nameJson += ');';
                }
            }

            return nameJson;

        },

        //添加地区点击按钮

        showIDSmatter : function (val, row, index)
        {

            var nameJson = __('请选择地区');
            if(val && val.length > 0)
            {
                nameJson = $handle.nameJson(val);
            }

            var html = '<a class="add-area-chosebox" href="javascript:void(0)" style="word-wrap:break-word;white-space:pre-wrap;"  data-pos="' + (opt.pos-1) + '" data-id="' + row.id + '" >'+nameJson+'</a>';
            return html;
        },

        resetForm: function(t) {
            $('#subsite_id').val('');
            $('#subsite_parent_id').val('');
            $('#subsite_name').val('');
            $('#subsite_domain').val('');
            $('#subsite_city_ids').val('');
            $('#subsite_logo').val('');
            $('#subsite_copyright').val('');
            $('#subsite_template').val('');
            $('#subsite_enable').bootstrapSwitch('state', 1);
            $('#subsite_title').val('');
            $('#subsite_keywords').val('');
            $('#subsite_description').val('');
            $('#subsite_des').val('');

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
        field: "subsite_id",
        title: __("站点ID"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "subsite_parent_id",
        title: __("父id"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "subsite_name",
        title: __("分站名称"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "subsite_domain",
        title: __("域名前缀"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "subsite_item_city_name",
        title: __("区域城市名称"),
        classes: "",
        align: "center",
        visible: true,
        formatter:$handle.showIDSmatter
    }, {
        field: "subsite_logo",
        title: "LOGO",
        classes: "",
        align: "center",
        visible: true,
        formatter: $handle.imageFormatter
    }, {
        field: "subsite_copyright",
        title: __("版权"),
        classes: ""
    }, {
        field: "subsite_template",
        title: __("Web模板"),
        classes: "",
        align: "center",
        visible: true
    },{
        field: "subsite_template",,
        title: __("Wap模板"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "subsite_enable",
        title: __("是否开启"),
        classes: "",
        align: "center",
        visible: true,
        "width": 60,
        formatter: function(val, row, index) {
            var r = [
                __("禁用"),
                __("启用")
            ];
            return r[val];
        }
    }, {
        field: "subsite_title",
        title: __("SEO标题"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "subsite_keywords",
        title: __("SEO关键字"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "subsite_description",
        title: __("SEO描述"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "subsite_des",
        title: __("站点描述"),
        classes: "",
        align: "center",
        visible: true
    }];

    $handle.init($grid, $form, 'subsite_id', 'Subsite_Base', 'subsite');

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