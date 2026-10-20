$(function() {
    var $grid = $('#table');
    var $form = $('#manage-form');
    var $handle = $.extend(handle, {
       
    });


    var $col_model = [
        {
            field: 'order_id',
            title: __('订单Id'),
            align: 'left',
            visible:true    
        },{
            field: 'buyer_user_name',
            title: __('买家姓名'),
            align: 'center',
            visible:true
        },{
            field: 'store_name',
            title: __('卖家店铺名称'),
            align: 'center',
            visible:true
        },{
            field: 'order_payment_amount',
            title: __('订单金额'),
            align: 'center',
            visible:true
        },{
            field: 'subsite_order_commission_fee',
            title: __('佣金金额'),
            align: 'center',
            visible:true
        },{
            field: 'order_time',
            title: __('下单时间'),
            align: 'center',
            visible:true
        },{
            field: 'order_settlement_time',
            title: __('完成时间'),
            align: 'center',
            visible:true
        }];



    $handle.init($grid, $form, 'order_id', 'Order_Base', '');
    $handle.$url.lists = $handle.ctl + '&met=orderCommission&typ=json';

    var t = Public.urlParam()
    var $opt = {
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