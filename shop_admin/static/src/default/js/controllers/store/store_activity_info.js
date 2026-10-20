$(function() {
    var $grid = $("#table");
    var $form = $("#manage-form");
    var $handle = $.extend(handle, {

        initField: function(rowData) {
            if (rowData.id) {
                $('#activity_id').val(rowData.activity_id);
                $('#activity_title').val(rowData.activity_type_title);
                $('#start_datetime').val(rowData.activity_starttime);
                $('#end_datetime').val(rowData.activity_endtime);

                $('#activity_type_introduce').val(rowData.activity_type_introduce);
                $('#share_img').val(rowData.share_img);
                $('#share_img').siblings('img').prop('src', rowData.share_img);
                $('#share_title').val(rowData.share_title);
                $('#share_desc').val(rowData.share_desc);
              this.initState();
            } else {
                this.resetForm();
            }
            return this;
    
          },

        resetForm: function(t) {
            $('#activity_id').val('');
            $('#activity_title').val('');
            $('#activity_starttime').val('');
            $('#activity_endtime').val('');
            this.initState();

            return this;
        },


    });

    $handle.init($grid, $form, 'activity_type_id', 'Store_ActivityInfo', '');
    //manage
    if (frameElement && frameElement.api) {
        //var curRow, curCol, curArrears;
        var api = frameElement.api;

        $handle.initPopBtns(api, {
            fields: {},
        });
        console.log(api.data);
        $handle.initField(api.data.rowData || {}).initState();
    }

});