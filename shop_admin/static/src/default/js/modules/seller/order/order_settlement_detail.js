var $data_detail ={};
console.log( Public.urlParam() );
$(function () {
    var t = Public.urlParam();
    var $order_col_model = [{
        field: "order_id",
        title: __("订单Id"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "order_payment_amount",
        title: __("订单金额"),
        classes: "",
        align: "center",
        visible: true
    },{
        field: "order_redpacket_price",
        title: __("红包金额"),
        classes: "",
        align: "center",
        visible: true
    },{
        field: "order_shipping_fee",
        title: __("运费"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "order_commission_fee",
        title: __("平台佣金"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "order_time",
        title: __("下单日期"),
        classes: "",
        align: "center",
        visible: true
    },{
        field: "order_finished_time",
        title: __("成交日期"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "store_id",
        title: __("卖家店铺编号"),
        classes: "",
        align: "center",
        visible: true,
    }, {
        field: "store_name",
        title: __("卖家店铺名称"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "buyer_user_id",
        title: __("买家id"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "buyer_user_name",
        title: __("买家姓名"),
        classes: "",
        align: "center",
        visible: true
    }];

    var $return_col_model = [{
        field: "return_id",
        title: __("退单Id"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "order_payment_amount",
        title: __("退单金额"),
        classes: "",
        align: "center",
        visible: true
    },{
        field: "order_redpacket_price",
        title: __("退还红包金额"),
        classes: "",
        align: "center",
        visible: true
    },{
        field: "order_shipping_fee",
        title: __("运费"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "order_commission_fee",
        title: __("退还平台佣金"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "order_time",
        title: __("下单日期"),
        classes: "",
        align: "center",
        visible: true
    },{
        field: "order_finished_time",
        title: __("成交日期"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "store_id",
        title: __("卖家店铺编号"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "store_name",
        title: __("卖家店铺名称"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "buyer_user_id",
        title: __("买家id"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "buyer_user_name",
        title: __("买家姓名"),
        classes: "",
        align: "center",
        visible: true
    }];

    settlementDetail = {
        loadDetail:function () {
            Public.ajaxPost(SYS.CONFIG.index_url + '?ctl=Order_Settlement&met=getSettle&typ=json', {os_id:settlementDetail.config.urlParam['os_id']}, function (res)
            {
                if (res && res.status == 200)
                {
                    new Vue({
                        el: '#tab-detail',
                        data: res.data,
                    });
                }
                else
                {
                    parent.Public.tips({type: 1, content: res.msg});
                }
            });


        },

        loadTable:function (url, colModel,id , data) {
            $('.grid-wrap').html('<table id="grid"></table><div id="grid-pager"></div>');
            var $grid = $('#grid');
            data = $.extend({os_id:settlementDetail.config.urlParam['os_id'],typ:'json'}, data);

            $("#table").jqGrid({
                url:url,
                postData: data,
                datatype: "json",
                autowidth: true,//如果为ture时，则当表格在首次被创建时会根据父元素比例重新调整表格宽度。如果父元素宽度改变，为了使表格宽度能够自动调整则需要实现函数：setGridWidth
                height: 300,
                altRows: true, //设置隔行显示
                gridview: true,
                multiselect: false,
                multiboxonly: true,
                colModel:colModel,
                cmTemplate: {sortable: false, title: false},
                page: 1, 
                sortname: 'number',    
                sortorder: "desc", 
                pager: "#page",  
                rowNum: 10,
                rowList:[10,20,50], 
                viewrecords: true,
                shrinkToFit: false,
                forceFit:false,
                jsonReader: {
                  root: "data.items",
                  records: "data.records",
                  repeatitems : false,
                  total : "data.total",
                  id: id
                },
                loadError : function(xhr,st,err) {
                    
                },
                ondblClickRow : function(rowid, iRow, iCol, e){
                    $('#' + rowid).find('.ui-icon-pencil').trigger('click');
                },
                resizeStop: function(newwidth, index){
                    THISPAGE.mod_PageConfig.setGridWidthByIndex(newwidth, index, 'grid');
                }
            }).navGrid('#page',{edit:false,add:false,del:false,search:false,refresh:false}).navButtonAdd('#page',{
                caption:"",   
                buttonicon:"ui-icon-config",   
                onClickButton: function(){
                    THISPAGE.mod_PageConfig.config();
                },   
                position:"last"  
            });


        },
        config: {
            urlParam:Public.urlParam()
        },
        init: function () {
            var t = this;
            t.runMethod();
        },
        runMethod: function () {
            var t = this;
            t.loadDetail();
            t.initEvent();
        },

        initEvent: function () {

            //订单审核，财务审核等
            $('body').on('click', '#btn-review', function () {
                var os_state = $(this).data('os_state');
                var os_id =settlementDetail.config.urlParam['os_id'];

                Public.ajax({
                    url: SYS.CONFIG.index_url + '?mdu=seller&ctl=Order_Settlement&met=confirm&typ=json', // 审核
                    dataType: 'json',
                    cache: false,
                    data: {'os_id': os_id,'os_state': os_state},
                    success: function (response) {
                        if (response.status == 200) {
                            $('#btn-review').remove();
                            parent.Public.tips({content: __('审核成功！')});
                        }else
                        {
                            parent.Public.tips({type: 1, content: __(response.msg)});
                        }
                    }
                });

            });

            //打印订单
            $('body').on('click','#btn-print',function () {
                window.open(SYS.CONFIG.index_url + '?mdu=seller&ctl=Order_Base&met=push&typ=e&export=0&order_id=' + orderDetail.config.urlParam['order_id']);
            });

            //订单EXCEL导出
            $('body').on('click','#btn-export',function () {
                window.open(SYS.CONFIG.index_url + '?mdu=seller&ctl=Order_Base&met=push&typ=e&export=1&order_id=' + orderDetail.config.urlParam['order_id']);
            });

        }

    };

    $(function () {
        settlementDetail.init();
        settlementDetail.loadTable(SYS.CONFIG.index_url + "?ctl=Order_Settlement&met=getOrder&typ=json",$order_col_model,'order_id');

        $(document).on('click','#tab-order',function(){
            var url = $(this).data('url');
            settlementDetail.loadTable(url,$order_col_model,'order_id');
        })

        $(document).on('click','#tab-return',function(){

            var url = $(this).data('url');
            settlementDetail.loadTable(url,$return_col_model,'return_id');
        })
    })
});

