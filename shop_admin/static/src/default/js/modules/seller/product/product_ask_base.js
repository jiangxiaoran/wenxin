$(function() {
    var $grid = $('#table');
    var $form = $('#manage-form');
    var $handle = $.extend(handle, {
        operFormatter: function( val, row, index ){
           var html_con = '<div class="operating" data-id="' + row.id + '"><a href="javascript:;"" class="btn-editone" data-toggle="tooltip" title="' + __('编辑') + '" data-original-title="' + __('编辑') + '" data-w="500" data-h="300">' + __('编辑') + '</a><a href="javascript:;"" class="btn-delone" data-toggle="tooltip" title="' + __('删除') + '" data-original-title="' + __('删除') + '">' + __('删除') + '</a></div>';
            return html_con;
        },
        initDom:function(){
            $("#start_datetime").datetimepicker();
            $("#end_datetime").datetimepicker();
            return this;
        },
        initField: function(rowData) {
            if (rowData.id) {
                $('#ask_id').val(rowData.ask_id);
                $('#ask_type_id').val(rowData.ask_type_id);
                $('#product_id').val(rowData.product_id).attr("readonly", "readonly");
                $('#store_id').val(rowData.store_id);
                $('#user_id').val(rowData.user_id);
                $('#user_nickname').val(rowData.user_nickname);
                $('#ask_question').val(rowData.ask_question);
                $('#ask_time').val(rowData.ask_time);
                $('#ask_answer').val(rowData.ask_answer);
                $('#ask_answer_time').val(rowData.ask_answer_time);
                $('#ask_answer_user_id').val(rowData.ask_answer_user_id);
                $('#ask_answer_user_nickname').val(rowData.ask_answer_user_nickname);
                $('#ask_status').val(rowData.ask_status);
                $('#ask_enable').bootstrapSwitch('state', rowData.ask_enable);
                $('#ask_helpful').val(rowData.ask_helpful);

                //$('#' + this.$priKey).attr("readonly", "readonly");
                //$('#' + this.$priKey).addClass('ui-input-dis');
                this.initState();
            } else {
                this.resetForm();

                $('#product_id').click(function (e) {
                    filterProduct(function(ids){
                        $('#product_id').val(ids[0])
                    }, {}, 'seller')
                })

            }

            return this;
        },

        resetForm: function(t) {
            $('#ask_id').val('');
            $('#ask_type_id').val('');
            $('#product_id').val('');
            $('#store_id').val('');
            $('#user_id').val('');
            $('#user_nickname').val('');
            $('#ask_question').val('');
            $('#ask_time').val('');
            $('#ask_answer').val('');
            $('#ask_answer_time').val('');
            $('#ask_answer_user_id').val('');
            $('#ask_answer_user_nickname').val('');
            $('#ask_status').val('');
            $('#ask_enable').bootstrapSwitch('state', 0);
            $('#ask_helpful').val('');

            this.initState();

            return this;
        }
    });

    var $col_model = [
       {
            field: 'ask_id',
            title: __('咨询ID编号'),
            align: 'center',
            visible:true
        },
       {
            field: 'product_id',
            title: __('产品ID'),
            align: 'center',
            visible:true
        },
        {
            field: 'product_name',
            title: __('商品'),
            align: 'left',
            visible:true,
            formatter:function(val,row,index){
                return '<div class="ellipsis">' + val + '</div>'
            }    
        },{
            field: 'user_nickname',
            title: __('咨询人'),
            align: 'center',
            visible:true
        },{
            field: 'ask_question',
            title: __('咨询内容'),
            align: 'center',
            visible:true
        },{
            field: 'ask_time',
            title: __('提问时间'),
            align: 'center',
            visible:true
        },{
            field: 'ask_answer',
            title: __('咨询回复'),
            align: 'center',
            visible:true
        },{
            field: 'ask_answer_time',
            title: __('回答时间'),
            align: 'center',
            visible:true
        },{
            field: 'ask_answer_user_nickname',
            title: __('回复人'),
            align: 'center',
            visible:true
        },{
            field: 'ask_enable',
            title: __('0-未回复 1-已回复'),
            align: 'center',
            visible:true
        },{
          field: 'operate',
          title: __('操作'),
          align: 'center',
          formatter:$handle.operFormatter,//按钮
          width: 120,
          sortable:false,
          order:'asc',
          visible:true
        }];


    $handle.init($grid, $form, 'ask_id', 'Product_AskBase', 'seller');

    var $opt = {
        query:{
            kind_id:1202
        }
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