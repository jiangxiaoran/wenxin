$(function() {
    var $grid = $("#table");
    var $form = $("#manage-form");
    var param = Public.urlParam();
    var defaultPage = Public.getDefaultPage();
    var $handle = $.extend(handle, {
         callbackAccess:function(e, t, i, n) {
                
                if ( "edit" == t )
                {
                    
                                //$grid.bootstrapTable("updateByUniqueId", {id:e[this.$priKey], row:e});

                                $grid.bootstrapTable("refresh");
                                i && i.$api.close()
                }
                else if( 'remove' == t ){
                    
                                // $grid.bootstrapTable("remove",this.$priKey,e.id);
                                 $grid.bootstrapTable("refresh");
                                i && i.$api.close()
                }
                else if( 'add' == t ){
                                
                                $grid.bootstrapTable("refresh");
                                // $grid.bootstrapTable("insertRow",{index:0, row:e});
                                i && i.$api.close()
                }
                else
                {
                                i && i.$api.close()
                }
        },

        initDom: function() {

            return this;
        },

        operate: function (oper, row_id, e)
        {
            var url = this.$url.manage;

            $handle.$w = 550;
            $handle.$h = $(window).height() * 0.45;

            if (oper == 'add')
            {
                var title = __('新增礼包');

             url = SYS.CONFIG.index_url + '?mdu=&ctl=Store_ActivityBase&met=packageAdd&typ=e'+ '&activity_type_id=' + param['activity_type_id'] + '&action=add'


                var data = {oper: oper, callback: this.callbackAccess};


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
          initGridEvent: function() {
            var $handle = this;
            var $grid = this.$grid;
            $grid.on('click', '.operating .btn-delone:not(.disabled)', function(e) {
                e.preventDefault();
                var i = $(this).parent().data('id');
                $handle.del(i + '',e);
            });
             $grid.on("click",".operating .btn-editone:not(.disabled)",function()
            {
                var obj = $(this);
                var package_id = obj.data('id');
                var title = __('新增新人礼包');

                url =  SYS.CONFIG.index_url + '?mdu=&ctl=Store_ActivityBase&met=packageManage&package_id=' + package_id;

                var w = 700;
                var h = $(window).height() * 0.75;

                $.dialog({
                    title: title,
                    content: 'url:' + url,
                    data: [],
                    width: w,
                    height: h,
                    max: true,
                    min: false,
                    cache: false,
                    lock: true
                });
            });
             $grid.on("click",".set-status-store",function(){
            
                var id = $(this).data('id'),
                    is_enable = Number(!$(this).data('enable'));
                $handle.setStatus(id, is_enable);

             });
             $grid.on("click",".set-state",function(){

                var id = $(this).data('id'),
                    is_enable = Number(!$(this).data('enable'));
                $handle.setActivityState(id, is_enable);
             })
        
            return this;
        },
       statusFormatter: function(val, row, index) {
            var text = val == 0 ? __('否') : __('是');
            var cls = val == 0 ? 'label-default' : 'label-success';
            return '<span class="set-status-store label ' + cls + '" data-enable="' + val + '" data-id="' + row.id + '">' + text + '</span>';
        },
       
               //修改状态
        setStatus: function(id, is_enable) {
            if (!id) {
                return;
            }
            $.dialog.confirm(__('请确认是否更改状态？'), function () {
                Public.ajaxPost(SYS.CONFIG.index_url + '?mdu=&ctl=Store_ActivityPackage&met=saveStart&typ=json', {
                    activity_id: id,
                    is_start: is_enable
                }, function (data) {
                    if (data && data.status == 200) {
                        parent.Public.tips({
                            content: __('状态修改成功！')
                        });
                        $('#grid').jqGrid('setCell', id, 'is_start', is_enable);
                         window.location.reload();
                    } else {
                        parent.Public.tips({
                            type: 1,
                            content: __('状态修改失败！') + data.msg
                        });
                    }
                });
            });
        },
         

          //修改状态
        initField: function(rowData) {
            if (rowData.id) {
                $('#activity_id').val(rowData.activity_id);
                $('#activity_title').val(rowData.activity_title);
                $('#activity_starttime').val(rowData.activity_starttime);
                $('#activity_endtime').val(rowData.activity_endtime);
                $('#is_start').val(rowData.is_start);
                $('#is_open').val(rowData.is_open);
                 $('#activity_type').val(rowData.type);
              this.initState();
            } else {
                this.resetForm();
            }
            return this;
    
          },

        resetForm: function(t) {
            $('#activity_id').val('');
            $('#activity_title').val('');
            $('#activity_type').val('');
            $('#activity_starttime').val('');
            $('#activity_endtime').val('');
            $('#is_start').val();
            $('#is_open').val();

            this.initState();

            return this;
        },


    });

    var $col_model = [];

        $col_model = [{
            field: "activity_title",
            title: __("礼包名称"),
            classes: "",
            align: "center",
            width: 200,
            visible: true
        }, {
            field: "activity_starttime",
            title: __("开始时间"),
            classes: "",
            align: "center",
            width: 200,
            visible: true,
        }, {
            field: "activity_endtime",
            title: __("结束时间"),
            classes: "",
            align: "center",
            width: 200,
            visible: true
        }, {
            field: "activity_type",
            title: __("礼包状态"),
            classes: "",
            align: "center",
            width: 200,
            visible: true,
            formatter: function(val, row, index) {
              if(val=="1")
              {
                return "正常";
              }else if(val=="0")
              {
               return "结束";
              }else if(val=="2")
              {
                return "未开启";
              }
           
            }
        }, {
            field: "is_start",
            title: __("是否开启"),
            classes: "",
            align: "center",
            width: 200,
            formatter: $handle.statusFormatter
        },{
            field: "operate",
            title: __("操作"),
            align: "center",
            width: 120,
            formatter:function(val, row, index) {
        var html_con = '<div class="operating" data-id="' + row.activity_id + '"><a href="javascript:;" "  class="btn-editone" data-id="' + row.activity_id + '"  data-toggle="tooltip" title="设置" data-original-title="设置">设置</a><a href="javascript:;"" class="btn-delone" data-toggle="tooltip" title="删除" data-original-title="删除">删除</a></div>';
         return   html_con;
                    
          }
        }];
 
    $handle.init($grid, $form, 'activity_id', 'Store_ActivityPackage', '');


    var activity_type_id = param['activity_type_id'];

    var $opt = {
        sortName :'activity_id',
        sortOrder:'desc',
        queryParams: function(params) {
            var serachParam = $('.search-form').serializeJSON();
            return $.extend({},{
                rows:params.pageSize,
                page:params.pageNumber,
                sidx:params.sortName,
                sord:params.sortOrder,
                'activity_type_id' : activity_type_id
            } ,serachParam);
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