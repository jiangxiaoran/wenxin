  $(function() {
    var $grid = $('#table');
    var $form = $('#manage-form');
    var $handle = $.extend(handle, {
        operate:function(oper,row_id,e ){
            var _this = $handle;
            var w = _this.$w;
            var h = _this.$h;

            var url = SYS.CONFIG.index_url + '?ctl=Moments_Base&met=manage';

           if (oper == 'edit')
            {
                var title = __('修改');

                var data = {oper: oper, rowId: row_id, rowData: _this.getRowData(row_id), callback: _this.callback.bind(_this)};

                url = url + '&moments_id=' + row_id;

                //console.log(url);

            }

            else if (oper == 'verify')
            {
                var title = __('审核');

                var data = {oper: oper, rowId: row_id, rowData: _this.getRowData(row_id), callback: _this.callback.bind(_this)};

                var url = SYS.CONFIG.index_url + '?ctl=Moments_Base&met=verifyManage';

                url = url + '&moments_id=' + row_id;

            }

            else if(oper == 'detail')
            {

                var title = __('动态详情');

                var data = {oper: oper, rowId: row_id, rowData: this.getRowData(row_id), callback: this.callback.bind(this)};

                var url = SYS.CONFIG.index_url + '?&ctl=Moments_Base&met=detail&typ=e&moments_id='+row_id;

            }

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
        imageOperFatters: function(e, t, i) {
            if (e)
                if ($.isArray(e)) {
                    var n = '';
                    $.each(e, function(e, t) {
                        n = n + '<button  style="border: none;background-color: rgba(255,255,255,.9);" class="pimg" img="' + t + '" rel="group" ><img  width="35px"  height="35px" src="' + t + '"  rel="' + t + '" /></button>';
                    });
                } else var n = '<button style="border: none;background-color: rgba(255,255,255,.9);"  class="pimg" img="' + e + '" rel="group" ><img  width="35px"  height="35px" src="' + e + '"  rel="' + e + '" /></button>';
            else var n = '&#160';
            return n;
        },
        imgShow:function(outerdiv, innerdiv, bigimg, _this)
        {
            var src = _this.attr("img");//获取当前点击的pimg元素中的src属性
            console.log(src)
            $(bigimg).attr("src", src);//设置#bigimg元素的src属性

            /*获取当前点击图片的真实大小，并显示弹出层及大图*/
            $("<img/>").attr("src", src).load(function(){
                var windowW = $(window).width();//获取当前窗口宽度
                var windowH = $(window).height();//获取当前窗口高度
                var realWidth = this.width;//获取图片真实宽度
                var realHeight = this.height;//获取图片真实高度
                var imgWidth, imgHeight;
                var scale = 0.8;//缩放尺寸，当图片真实宽度和高度大于窗口宽度和高度时进行缩放

                if(realHeight>windowH*scale) {//判断图片高度
                    imgHeight = windowH*scale;//如大于窗口高度，图片高度进行缩放
                    imgWidth = imgHeight/realHeight*realWidth;//等比例缩放宽度
                    if(imgWidth>windowW*scale) {//如宽度扔大于窗口宽度
                        imgWidth = windowW*scale;//再对宽度进行缩放
                    }
                } else if(realWidth>windowW*scale) {//如图片高度合适，判断图片宽度
                    imgWidth = windowW*scale;//如大于窗口宽度，图片宽度进行缩放
                    imgHeight = imgWidth/realWidth*realHeight;//等比例缩放高度
                } else {//如果图片真实高度和宽度都符合要求，高宽不变
                    imgWidth = realWidth;
                    imgHeight = realHeight;
                }
                $(bigimg).css("width",imgWidth);//以最终的宽度对图片缩放

                var w = (windowW-imgWidth)/2;//计算图片与窗口左边距
                var h = (windowH-imgHeight)/2;//计算图片与窗口上边距
                $(innerdiv).css({"top":h, "left":w});//设置#innerdiv的top和left属性
                $(outerdiv).fadeIn("fast");//淡入显示#outerdiv及.pimg
            });

            $(outerdiv).click(function(){//再次点击淡出消失弹出层
                $(this).fadeOut("fast");
            });
        },
        //删除
        status: function( id ) {
            $.dialog.confirm(__('确定要' + __('屏蔽') + '这条动态吗？'), function() {
                Public.ajaxPost(SYS.CONFIG.index_url + '?ctl=Moments_Base&met=status&typ=json', {
                    moments_id: id,moments_status:2
                }, function(data) {
                    if (data && data.status == 200) {
                        var row = $handle.getRowData(id);
                        row.moments_status = data.data.moments_status;
                        $('#table').bootstrapTable("updateByUniqueId", {id:data.data.moments_id, row:row});
                        parent.Public.tips({
                            content: data.msg
                        });
                    } else {
                        parent.Public.tips({
                            type: 1,
                            content: __('操作失败！') + data.msg
                        });
                    }
                });
            });
        },
        operFormatter: function( val, row, index ){
            var html_con = '<div class="operating" data-id="' + row.id + '"><a href="javascript:;" class="btn-detail" title="' + __('详情') + '" data-w="600">' + __('详情') + '</a><a href="javascript:;" class="btn-verify ' + (row.moments_status != 0 ? 'disabled' : '') + '" title="' + __('审核') + '" data-w="500" data-h="150">' + __('审核') + '</a><a href="javascript:;" class="btn-status ' + (row.moments_status == 2 ? 'disabled' : '') +' " title="' + __('屏蔽') + '">' + __('屏蔽') + '</a><a href="javascript:;" class="btn-delone" title="' + __('删除') + '">' + __('删除') + '</a></div>';
            return html_con;
        },
        imageOperFatter: function(e, t, i) {
            if (e)
                if ($.isArray(e)) {
                    var n = '';
                    $.each(e, function(e, t) {
                        n = n + '<a rel="group" href="' + t + '"><img  width="35px" height="35px" src="' + t + '"  rel="' + t + '" style="margin-right:5px"/></a>';
                    });
                } else var n = '<a rel="group" href="' + e + '"><img  width="35px" height="35px" src="' + e + '"  rel="' + e + '" /></a>';
            else var n = '&#160';
            
            return n;
        },
        initGridEvent: function() {

          var e = this.$grid,
              t = this;

          e.on('click', '.operating .btn-detail', function(e) {
              e.preventDefault();
              var i = $(this).parent().data('id');
              t.operate('detail',i,e);
          });

            e.on('click', '.pimg', function(e) {
                var _this = $(this);//将当前的pimg元素作为_this传入函数
                console.log(_this)
                t.imgShow("#outerdiv", "#innerdiv", "#bigimg", _this);
            });

          e.on('click', '.operating .btn-delone:not(.disabled)', function(e) {
              e.preventDefault();
              var i = $(this).parent().data('id');
              t.del(i + '',e);
          });


          e.on('click', '.btn-status:not(.disabled)', function(e) {
              e.stopPropagation(), e.preventDefault();
              var i = $(this).parent().data('id');
              t.status(i,e);
          });

          e.on('click', '.btn-verify:not(.disabled)', function(e) {
              e.preventDefault();
              var id = $(this).parent().data('id');
              t.operate('verify', id, e);

          });


          return this;
      },
              del: function(e) {
        var t = this;
        $.dialog.confirm(__('删除后不可恢复，确认要删除吗？'), function() {
            var i = {};
            //console.log(  t.$priKey );
            //console.log(e);
            i[t.$priKey] = e, Public.ajaxPost(t.$url.remove, i, function(i) {
                //console.log(e);
                if (i && 200 == i.status) {
                    var n = i.data[t.$priKey] || [];

                    e.toString().split(',').length === n.length ? parent.Public.tips({
                        content: sprintf(__('success'), n.length)
                    }) : parent.Public.tips({
                        type: 2,
                        content: i.data.msg
                    });

                    t.$grid.bootstrapTable("remove",{field:t.$priKey,values:n})
                    window.location.reload();

                } else parent.Public.tips({
                    type: 1,
                    content: __('failure') + i.msg
                });
            });
        });
    },
        initDom:function(){
            $("#moments_datetime_start").datetimepicker();
            $("#moments_datetime_end").datetimepicker();
            return this;
        },
        initField: function(rowData) {
            if (rowData.id)
            {
                $('#moments_id').val(rowData.moments_id);
                $('#moments_examine_text').val(rowData.moments_examine_text);
                $('#moments_state').bootstrapSwitch('state', rowData.moments_state);
                $('#moments_examine').bootstrapSwitch('state', rowData.moments_examine);
                this.initState();
            } else {
                this.resetForm();
            }
            return this;
        },
        resetForm: function(t)
        {
          $('#moments_id').val();
          $('#moments_examine').bootstrapSwitch('state', 1003);
          $('#moments_examine_text').val();
          $('#moments_state').bootstrapSwitch('state', 0);
          this.initState();
          return this;
        },
        
    });
    var $col_model = [
        {
            field: 'moments_id',
            title: __('动态编号'),
            align: 'left',
            visible:true
        },{
            field: 'moments_title',
            title: __('动态标题'),
            align: 'center',
            visible:true
        },{
            field: 'moments_user_account',
            title: __('动态主人'),
            align: 'center',
            visible:true
        },{
            field: 'moments_image',
            title: __('图片'),
            align: 'center',
            visible:true,
            formatter:function(val, row, index){
                var imgHtml = '';
                imgHtml +=$handle.imageOperFatters(val);
                return imgHtml;

            }
        },{
            field: 'moments_type',
            title: __('动态类型'),
            align: 'center',
            visible:true,
            formatter: function(val, row, index) {
              var r = {
                  "1": __("图片"),
                  "2": __("文字"),
                  "3": __("音乐"),
                  "4": __("视频"),
                  "5": __("商品")
              };
              return r[val];
            }
        },{
            field: 'moments_status',
            title: __('动态状态'),
            align: 'center',
            visible:false,
            formatter: function(val, row, index) {
              var r = {
                  "0": __("草稿"),
                  "1": __("发布"),
              };
              return r[val];
            }
        },{
            field: 'moments_like_count',
            title: __('点赞数'),
            align: 'center',
            visible:false
        },{
            field: 'moments_collection_count',
            title: __('收藏数'),
            align: 'center',
            visible:false
        },{
            field: 'moments_comment_count',
            title: __('评论数'),
            align: 'center',
            visible:false
        },{
            field: 'moments_time',
            title: __('发布时间'),
            align: 'center',
            visible:true
        },{
            field: "moments_sort",
            title: __("动态排序"),
            cellEdit: false,
            classes: "",
            align: "center",
            visible: true,
            editable: true,
            formatter: function( val,row,index ){
                return '<div class="editable" data-id="' + row.moments_id + '">' + val + '</div>'
            }
        },{
          field: 'operate',
          title: __('操作'),
          align: 'center',
          formatter:$handle.operFormatter,//按钮
          width: 100,
          sortable:false,
          order:'asc',
          visible:true
        }];

    $handle.init($grid, $form, 'moments_id', 'Moments_Base', '');
    var $opt = {
          onPostBody:function(){         
              $('.editable').editable();

              $('.editable').on('save', function(e, params) {
                  var id = $(this).data('id');
                  var params = {
                      moments_id:id,
                      moments_sort:params.newValue
                  };
                  
                  Public.ajaxPost(SYS.CONFIG.index_url + '?ctl=Moments_Base&met=sort&typ=json', params, function(i) {
                      if (i && 200 == i.status) {
                          parent.Public.tips({
                              content: __('success')
                          });
                          
                          $handle.$grid.bootstrapTable("updateCellById", {id:i.data.moments_id,field:'moments_sort',value:i.data.moments_sort});

                      } else parent.Public.tips({
                          type: 1,
                          content: __('failure') + i.msg
                      });
                  });
              });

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
