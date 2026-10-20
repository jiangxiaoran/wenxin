$(function() {
  var $grid = $("#table");
  var $form = $("#manage-form");
  var $handle = $.extend(handle, {
    initDom: function() {
      return this;
    },

    initEvent: function() {
      return this;
    },


    selfLoadComplete: function(data) {

      $('#user_sms_num').val(data.user_sms_num);
      $('#user_sms_records').val(data.records);
      return data;
    },


    initField: function(rowData) {
      if (rowData.id) {
        $('#sms_record_id').val(rowData.sms_record_id);
        $('#user_id').val(rowData.user_id);
        $('#sms_mobile').val(rowData.sms_mobile);
        $('#sms_content').val(rowData.sms_content);
        $('#sms_date').val(rowData.sms_date);
        $('#sms_time').val(rowData.sms_time);

        //$('#' + this.$priKey).attr("readonly", "readonly");
        //$('#' + this.$priKey).addClass('ui-input-dis');
        this.initState();
      } else {
        this.resetForm();
      }

      return this;
    },

    resetForm: function(t) {
      $('#sms_record_id').val('');
      $('#user_id').val('');
      $('#sms_mobile').val('');
      $('#sms_content').val('');
      $('#sms_date').val('');
      $('#sms_time').val('');

      this.initState();

      return this;
    }
  });

  var $col_model = [{
    field: "operate",
    title: __("操作"),
    formatter: $handle.operFormatter
  }, {
    field: "sms_record_id",
    title: "ID",
    classes: ""
  }, {
    field: "user_id",
    title: __("会员ID"),
    classes: ""
  }, {
    field: "sms_mobile",
    title: __("接收号码"),
    classes: ""
  }, {
    field: "sms_content",
    title: __("短信内容"),
    classes: ""
  }, {
    field: "sms_date",
    title: __("发送日期"),
    classes: ""
  }, {
    field: "sms_time",
    title: __("发送时间"),
    classes: ""
  }];

  $handle.init($grid, $form, 'sms_record_id', 'Sms_Record', 'plantform');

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