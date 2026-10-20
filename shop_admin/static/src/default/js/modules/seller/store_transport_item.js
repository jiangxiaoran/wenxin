$(function() {
    var $grid = $("#table");
    var $form = $("#manage-form");
    var t = Public.urlParam();
    var $handle = $.extend(handle, {
        initDom: function() {
            return this;
        },


        operate: function (oper, row_id, e)
        {
            var url = this.$url.manage

            $handle.$w = 900;
            $handle.$h = $(window).height() * 0.85;

            if (oper == 'add')
            {
                var title = __('新增');

                var url = this.$url.manage + '&transport_type_id=' + t['transport_type_id'];
                var data = {oper: oper, callback: this.callback.bind(this)};

            }
            else if (oper == 'operate')
            {
                var title = __('操作');

                if (row_id)
                {
                    var data = {oper: oper, rowId: row_id, rowData: this.getRowData(row_id), callback: this.callback.bind(this)};
                    url = url + '&' + this.$priKey + '=' + data['rowData'][this.$priKey] +  + '&transport_type_id=' + t['transport_type_id'];
                }
                else
                {
                    var data = {oper: oper, callback: this.callback.bind(this)};
                }

                url = this.$url.operate;
            }
            else if (oper == 'detail')
            {
                var title = __('操作');

                if (row_id)
                {
                    var data = {oper: oper, rowId: row_id, rowData: this.getRowData(row_id), callback: this.callback.bind(this)};
                    url = url + '&' + this.$priKey + '=' + data['rowData'][this.$priKey] + '&transport_type_id=' + t['transport_type_id'];
                }
                else
                {
                    var data = {oper: oper, callback: this.callback.bind(this)};
                }

                url = this.$url.detail;
            }
            else
            {
                var title = __('修改');

                var data = {oper: oper, rowId: row_id, rowData: this.getRowData(row_id), callback: this.callback.bind(this)};
                url = url + '&' + this.$priKey + '=' + data['rowData'][this.$priKey]  + '&transport_type_id=' + t['transport_type_id'];
            }

            var w =$handle.$w;
            var h = $handle.$h;
            data.dialogData = this.$dialogData;

            if ($(e.target).data('title'))
            {
                title = $(e.target).data('title');
            }

            if ($(e.target).data('w'))
            {
                w = $(e.target).data('w');
            }

            if ($(e.target).data('h'))
            {
                h = $(e.target).data('h');
            }

            $.dialog({
                title: title,
                content: 'url:' + url,
                data: data,
                width: w,
                height: h,
                max: true,
                min: false,
                cache: false,
                lock: true
            });
        },


        operFormatter : function (val, row, index)
        {
            var html_con = '<div class="operating" data-id="' + row.id + '"><a href="javascript:;"" class="btn-editone" data-toggle="tooltip" title="' + __('编辑') + '" data-original-title="' + __('编辑') + '" data-w="500" data-h="300">' + __('编辑') + '</a><a href="javascript:;"" class="btn-delone" data-toggle="tooltip" title="' + __('删除') + '" data-original-title="' + __('删除') + '">' + __('删除') + '</a></div>';
            return html_con;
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


        initGridEvent: function() {

            var $handle = this;
            var $grid = this.$grid;
            $grid.on("click",".operating .btn-editone",function( e ){
                e.preventDefault();
                var i = $(this).parent().data('id');
                $handle.operate('edit', i, e);
            })

            $grid.on('click', '.operating .btn-delone:not(.disabled)', function(e) {
                e.preventDefault();
                var i = $(this).parent().data('id');
                $handle.del(i + '',e);
            });

            //点击区域选择
            $grid.on("click",".add-area-chosebox",function(){
                var obj = $(this);

                var id = obj.data('id');

                var gridData = $handle.getGridData();
                console.log( gridData );
                if (!gridData) {
                    gridData = {};
                    
                }

                var all_ids = [];

                for(var i in gridData)
                {
                    if(i != id && gridData[i].transport_city_ids)
                    {
                        for(var j = 0; j<gridData[i].transport_city_ids.length; j++)
                        {
                            all_ids.push(gridData[i].transport_city_ids[j]);

                        }
                    }
                }

                var rowData = gridData[id];
                var areaid = rowData.transport_city_ids;

                var option = {
                    allareaid: all_ids,
                    areaid:areaid,
                    isScroll:true,                  //是否阻止滚动
                    fnYesBack:function(data){



                        var transport_item_city_ids = '';
                        for (var x=0; x<data.id.length; x++)
                        {
                            transport_item_city_ids += data.id[x][1];
                            transport_item_city_ids += ',';
                        }

                        // 兼容处理，只有空的时候为字符串"1,"
                        if (transport_item_city_ids === '1,'){
                            data = {
                                NameinJson: [],
                                id        : [],
                                idinJson  : []
                            }
                            transport_item_city_ids = "";
                        }

                        //涉及到操作，全部重绘

                        $handle.$curRow = rowData['irow']

                        rowData['operate'] = null;
                        rowData['transport_city_ids'] = data.id;
                        rowData['transport_item_city_name'] = data.NameinJson;

                        $grid.jqGrid('setRowData', id, rowData);

                        Public.ajaxPost($handle.$url.editCity, {'id':id, 'transport_item_city_ids':transport_item_city_ids, 'transport_item_city_name':data.NameinJson, 'transport_city_ids':data.id});
                    }
                };
                obj.areaSelection(option);
            });

            return this;
        },

        initField: function(rowData) {
            if (rowData.id) {
                $('#transport_item_id').val(rowData.transport_item_id);
                $('#transport_type_id').val(rowData.transport_type_id);
                $('#logistics_type').val(rowData.logistics_type);
                $('#transport_item_default_num').val(rowData.transport_item_default_num);
                $('#transport_item_default_price').val(rowData.transport_item_default_price);
                $('#transport_item_add_num').val(rowData.transport_item_add_num);
                $('#transport_item_add_price').val(rowData.transport_item_add_price);
                $('#transport_item_city_ids').val(rowData.transport_item_city_ids);
                $('#transport_city_ids').val(rowData.transport_city_ids);
                $('#transport_item_city_name').val(rowData.transport_item_city_name);

                //$('#' + this.$priKey).attr("readonly", "readonly");
                //$('#' + this.$priKey).addClass('ui-input-dis');
                this.initState();
            } else {
                this.resetForm();
            }

            return this;
        },

        resetForm: function(t) {
            $('#transport_item_id').val('');
            $('#transport_type_id').val('');
            $('#logistics_type').val('');
            $('#transport_item_default_num').val('');
            $('#transport_item_default_price').val('');
            $('#transport_item_add_num').val('');
            $('#transport_item_add_price').val('');
            $('#transport_item_city_ids').val('');
            $('#transport_city_ids').val('');
            $('#transport_item_city_name').val('');

            this.initState();

            return this;
        },

        //添加地区点击按钮

        showIDSmatter : function (val, row, index)
        {

            if(val && val.length > 0)
            {
                var nameJson = $handle.nameJson(val);
            } else {
                var nameJson = __('请选择地区');
            }


            var html = '<a class="add-area-chosebox" href="javascript:void(0)" style="word-wrap:break-word;white-space:pre-wrap;" data-id="' + row.id + '" >'+nameJson+'</a>';
            return html;
        },

    });

    var $col_model = [{
        field: "transport_item_default_num",
        title: __("默认数量"),
        classes: "",
        align: "center",
        visible: true,
        editable: true
    }, {
        field: "transport_item_default_price",
        title: __("默认运费"),
        classes: "",
        align: "center",
        visible: true,
        editable: !0
    }, {
        field: "transport_item_add_num",
        title: __("增加数量"),
        classes: "",
        align: "center",
        visible: true,
        editable: !0
    }, {
        field: "transport_item_add_price",
        title: __("增加运费"),
        classes: "",
        align: "center",
        visible: true,
        editable: !0
    }, {
        field: "transport_item_city_name",
        title: __("区域城市名称"),
        classes: "",
        align: "center",
        visible: true,
        formatter:$handle.showIDSmatter
    },{
        field: "operate",
        title: __("操作"),
        align: "center",
        visible: true,
        formatter: $handle.operFormatter
    }];

    $handle.init($grid, $form, 'transport_item_id', 'Store_TransportItem', 'seller');

    var $opt = {
        toolbar:'#toolbar',
        toolbarAlign:'right',
        cellEdit: true,
        cellsubmit : 'remote',
        cellurl : $handle.$url.cellEdit,
        queryParams : {
            'transport_type_id' : t['transport_type_id'],
        },

    };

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