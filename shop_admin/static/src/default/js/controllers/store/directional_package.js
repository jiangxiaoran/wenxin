$(function() {
    var $grid = $("#table");
    var $form = $("#manage-form");
    var company_row = [];
    var form_row = [];
    var $handle = $.extend(handle, {
        initDom: function() {
            return this;
        },

           initEvent:function(){
            var t = this;
            $('#btn-rule').click(function(){
  
                var title = __('新增');
                

                var url = $(this).data('href');;

                parent.tab.addTabItem({
                    tabid: 'Activity_Base-rules',
                    text : title,
                    url  : url
                });
            });
      

            return this;
        },
                     callbackAccess:function(e, t, i, n) {
                
                if ( "edit" == t )
                {
                    
                               
                               history.go(0);
                }
                else if( 'remove' == t ){
                    
                              history.go(0);
                }
                else if( 'add' == t ){
                                
                            history.go(0);
                }
                else
                {
                             history.go(0);
                }
        },
     operate: function(e, t, i) {
        var n = this.$url.manage;

        if ('add' == e) {
            var r = __('新增');
            if (t) {
                var o = {
                    oper: e,
                    rowId: t,
                    rowData: this.getRowData(t),
                    callback: this.callback.bind(this)
                };
                n = n + '&' + this.$priKey + '=' + o.rowData[this.$priKey];
            } else var o = {
                oper: e,
                callback: this.callbackAccess
            };
        } else if ('operate' == e) {
            var r = __('操作');
            if (t) {
                var o = {
                    oper: e,
                    rowId: t,
                    rowData: this.getRowData(t),
                    callback: this.callback.bind(this)
                };
                n = n + '&' + this.$priKey + '=' + o.rowData[this.$priKey];
            } else var o = {
                oper: e,
                callback: this.callback.bind(this)
            };
            n = this.$url.operate;
        } else if ('detail' == e) {

            var r = __('会员详情');
            if (t) {
                var o = {
                    oper: e,
                    rowId: t,
                    rowData: this.getRowData(t),
                    callback: this.callback.bind(this)
                };

                n = SYS.CONFIG.index_url+ '?mdu=&ctl=Directional_Redenvelopes&met=userList&typ=e&' + this.$priKey + '=' + o.rowData[this.$priKey];
            } else var o = {
                oper: e,
                callback: this.callback.bind(this)
            };
          
        } else {
            var r = __('编辑'),
                o = {
                    oper: e,
                    rowId: t,
                    rowData: this.getRowData(t),
                    callback: this.callbackAccess
                };

            n = n + '&' + this.$priKey + '=' + o.rowData[this.$priKey];

        }
        var a = this.$w,
            s = this.$h;

    
        o.dialogData = this.$dialogData, $(i.target).data('title') && (r = $(i.target).data('title')), $(i.target).data('w') && (a = $(i.target).data('w')), $(i.target).data('h') && (s = $(i.target).data('h')),$.dialog({
            title: r,
            content: 'url:' + n,
            data: o,
            width: a,
            height: s,
            max: !0,
            min: !1,
            cache: !1,
            lock: !0
        });
    },
    initGridEvent: function() {

        var e = this.$grid,
            t = this;

        e.on('click', '.operating .btn-addone', function(e) {
            e.preventDefault();
            var i = $(this).parent().data('id');
            t.operate('add', i, e);
        });


        e.on('click', '.operating .btn-editone', function(e) {

            e.preventDefault();
            var i = $(this).parent().data('id');
            t.operate('edit', i, e);
        });
       e.on('click', '.operating .btn-detail', function(e) {

            e.preventDefault();
            var i = $(this).parent().data('id');
            t.operate('detail', i, e);
        });


        return this;
    },
        initField: function(rowData) {
            if (rowData.id) {
                $('#directional_id').val(rowData.directional_id);
                $('#directional_name').val(rowData.directional_name);
                $('#directional_peopal_totoal').val(rowData.directional_peopal_totoal);
                $('#redenvelopes_one').val(rowData.redenvelopes_one);
                $('#redenvelopes_two').val(rowData.redenvelopes_two);
                $('#redenvelopes_three').val(rowData.redenvelopes_three);

                this.initState();
            }else{

                this.resetForm();

            }

            return this;
        },

        resetForm: function(t) {
            $('#directional_id').val('');
            $('#directional_name').val('');
            $('#directional_peopal_totoal').val('');
            $('#redenvelopes_one').val('');
            $('#redenvelopes_two').val('');
            $('#redenvelopes_three').val('');
            this.initState();

            return this;
        }
    });

    var $col_model = [{
        field: "directional_id",
        title: __("活动编号"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "directional_name",
        title: __("活动名称"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "directional_peopal_totoal",
        title: __("发放人数"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "redenvelopes_one",
        title: __("发放红包1"),
        classes: "",
        align: "center",
        formatter: function(val, row, index) {
            if(val)
            {
                var rule_html ="";
                rule_html += '<span>';
                rule_html += row.redenvelopes_one_array.activity_rule.requirement.buy.subtotal ;
                rule_html += '-'+row.redenvelopes_one_array.activity_rule.redenvelopes_price;
                rule_html += '</span>';
                return rule_html;

            }else{
                return " ";
            }
        }
    }, {
        field: "redenvelopes_two",
        title: __("发放红包2"),
        classes: "",
        align: "center",
        formatter: function(val, row, index) {
            if(val)
            {
               var rule_html ="";
                rule_html += '<span>';
                rule_html += row.redenvelopes_two_array.activity_rule.requirement.buy.subtotal ;
                rule_html += '-'+row.redenvelopes_two_array.activity_rule.redenvelopes_price;
                rule_html += '</span>';
                return rule_html;
            }else{
                return " ";
            }
        }
    }, {
        field: "redenvelopes_three",
        title: __("发放红包3"),
        classes: "",
        align: "center",
        formatter: function(val, row, index) {
            if(val)
            {
               var rule_html ="";
                rule_html += '<span>';
                rule_html += row.redenvelopes_three_array.activity_rule.requirement.buy.subtotal ;
                rule_html += '-'+row.redenvelopes_three_array.activity_rule.redenvelopes_price;
                rule_html += '</span>';
                return rule_html;

            }else{
                return " ";
            }
        }
    },{
        field: "operate",
        title: __("操作"),
        align: "center",
        visible: true,
        formatter:function(val, row, index) {
        var html_con = '<div class="operating" data-id="' + row.directional_id + '"><a href="javascript:;" "  class="btn-detail" data-id="' + row.directional_id + '"  data-toggle="tooltip" title="查看" data-original-title="查看">查看</a></div>';
         return   html_con;
                    
          }
    },];

    $handle.init($grid, $form, 'directional_id', 'Directional_Redenvelopes', '');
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