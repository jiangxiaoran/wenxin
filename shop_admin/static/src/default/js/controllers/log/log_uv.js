$(function() {
    var $grid = $('#table');
    var $form = $('#manage-form');
    var $handle = $.extend(handle, {

        initDom:function(){
            $("#start_datetime").datetimepicker();
            $("#end_datetime").datetimepicker();

            return this;
        },
        initField: function(rowData) {
            if (rowData.id) {

                this.initState();
            } else {
                this.resetForm();
            }

            return this;
        },

        resetForm: function(t) {


            this.initState();

            return this;
        },
        initGridEvent: function() {
            var e = this.$grid,
                t = this;

            return this;
        },
    });


    var $col_model = [
        {
            field: 'ct',
            title: __('访问时间'),
            align: 'center',
            visible:true
        },{
            field: 'ip',
            title: __('来源IP'),
            align: 'center',
            visible:true
        }];


    $handle.init($grid, $form, 'id', 'Log_Uv', '');

    var $opt = {
         // queryParams:{
         //     // kind_id:1202
         // },
        pageSize:10,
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