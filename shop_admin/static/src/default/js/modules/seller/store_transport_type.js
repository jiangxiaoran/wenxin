$(function() {
    var $grid = $("#table");
    var $form = $("#manage-form");
    var $handle = $.extend(handle, {

        operFormatter : function (val, row, index)
        {
            var cls = '';
            var free_cls = '';

            if(row.transport_type_buildin == 1){

                cls = 'disabled';
            }


            if(row.transport_type_free == 1){

                free_cls = 'disabled';
            }


            var html_con = '<div class="operating" data-id="' + row.id + '"><a href="javascript:;"" class="btn-editone ' + cls + '" data-toggle="tooltip" title="' + __('编辑') + '" data-original-title="' + __('编辑') + '" data-w="500" data-h="300">' + __('编辑') + '</a><a href="javascript:;"" class="btn-delone ' + cls + '" data-toggle="tooltip" title="' + __('删除') + '" data-original-title="' + __('删除') + '">' + __('删除') + '</a><a href="javascript:;"" class="btn-district ' + cls + '" data-toggle="tooltip" title="' + __('配送区域') + '" data-original-title="' + __('配送区域') + '">' + __('配送区域') + '</a></div>';
            return html_con;
        },


        initDom: function() {

            var $grid = this.$grid;

            var $handle = this;

            $grid.on('click', '.operating .btn-district', function(e) {
                e.preventDefault();
                //
                var id = $(this).parent().data('id');

                handle.operate('item', id,e);

            });


            return this;
        },

        operate: function (oper, row_id, i)
        {
            var url = this.$url.manage

            if (oper == 'add')
            {
                var title = __('新增');

                var data = {oper: oper, callback: this.callback.bind(this)};

                url = url + '&action=add';


            }
            else if (oper == 'operate')
            {
                var title = __('操作');

                if (row_id)
                {
                    var data = {oper: oper, rowId: row_id, rowData: this.getRowData(row_id), callback: this.callback.bind(this)};
                    url = url + '&' + this.$priKey + '=' + data['rowData'][this.$priKey];
                }
                else
                {
                    var data = {oper: oper, callback: this.callback.bind(this)};
                }

                url = this.$url.operate;
            }
            else if(oper == 'item')
            {

                var title = __('详细设置');
                var data = {oper: oper, rowId: row_id, rowData: this.getRowData(row_id), callback: this.callback.bind(this)};

                var url = 'administrator.php?mdu=seller&ctl=Store_TransportItem&met=index&typ=e'+ '&transport_type_id=' + data['rowData'][this.$priKey];

                parent.tab.addTabItem({
                    text:title,
                    url: url
                });

                return;

            }
            else
            {
                var title = __('修改');

                var data = {oper: oper, rowId: row_id, rowData: this.getRowData(row_id), callback: this.callback.bind(this)};
                url = url + '&' + this.$priKey + '=' + data['rowData'][this.$priKey] + '&action=edit';


            }

            var a =$handle.$w;
            var s = $handle.$h;
           
            data.dialogData = this.$dialogData, $(i.target).data('title') && (r = $(i.target).data('title')), $(i.target).data('w') && (a = $(i.target).data('w')), $(i.target).data('h') && (s = $(i.target).data('h'));

            $.dialog({
                title: title,
                content: 'url:' + url,
                data: data,
                width: a,
                height: s,
                max: true,
                min: false,
                cache: false,
                lock: true
            });
        },
        initField: function(rowData) {
            if (rowData.id) {
                $('#transport_type_id').val(rowData.transport_type_id);
                $('#transport_type_name').val(rowData.transport_type_name);
                $('#store_id').val(rowData.store_id);
                $("input[name='transport_type_pricing_method'][value='" + rowData.transport_type_pricing_method + "']").click();
                $('#transport_type_time').val(rowData.transport_type_time);
                $('#transport_type_freight_free').val(rowData.transport_type_freight_free);
                $('#transport_type_buildin').bootstrapSwitch('state', rowData.transport_type_buildin);
                $('#transport_type_free').bootstrapSwitch('state', rowData.transport_type_free);

                //$('#' + this.$priKey).attr("readonly", "readonly");
                //$('#' + this.$priKey).addClass('ui-input-dis');
                this.initState();
            } else {
                this.resetForm();
            }

            return this;
        },

        resetForm: function(t) {
            $('#transport_type_id').val('');
            $('#transport_type_name').val('');
            $('#store_id').val('');
            $("input[name='transport_type_pricing_method'][value='1']").click();
            $('#transport_type_time').val('');
            $('#transport_type_freight_free').val('');
            $('#transport_type_buildin').bootstrapSwitch('state', 0);
            $('#transport_type_free').bootstrapSwitch('state', 0);

            this.initState();

            return this;
        }
    });

    var $col_model = [{
        checkbox: true,
        class:'',
        width:60,      
    },{
        field: "transport_type_name",
        title: __("模板名称"),
        classes: "",
        align: "center",
         width:200,
        visible: true
    },  {
        field: "transport_type_pricing_method",
        title: __("计费规则"),
        classes: "",
        align: "center",
        visible: true,
         width:200,
        formatter: function(val, row, index) {
            var r = {
                "1": __("按件数"),
                "2": __("按重量"),
                "3": __("按体积")
            };
            return r[val];
        }
    }, {
        field: "transport_type_time",
        title: __("最后编辑时间"),
        classes: "",
        align: "center",
         width:200,
        visible: true
    }, {
        field: "transport_type_freight_free",
        title: __("运费额度"),
        classes: "",
        align: "center",
         width:200,
        visible: true
    }, {
        field: "transport_type_free",
        title: __("全免运费"),
        classes: "",
        align: "center",
         width:200,
        visible: true,
        formatter: function(val, row, index) {
            var r = [
                __("不全免"),
                __("全免（不限制地区且免运费）")
            ];
            return r[val];
        }
    },{
        field: "operate",
        title: __("操作"),
        align: "center",
        visible: true,
        width:150,
        formatter: $handle.operFormatter
    }];

    $handle.init($grid, $form, 'transport_type_id', 'Store_TransportType', 'seller');

    var $opt = {
        toolbar:'#toolbar',
        toolbarAlign:'right'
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