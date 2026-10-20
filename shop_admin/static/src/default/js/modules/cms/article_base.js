$(function() {
    var $grid = $("#table");
    var $form = $("#manage-form");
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
                      $grid.bootstrapTable("refresh");
                                i && i.$api.close()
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

            var r = __('详情');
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
            n = this.$url.detail;
        } else {
            var r = __('编辑'),
                o = {
                    oper: e,
                    rowId: t,
                    rowData: this.getRowData(t),
                    callback: this.callback.bind(this)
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

        e.on('click', '.operating .btn-delone:not(.disabled)', function(e) {
            e.preventDefault();
            var i = $(this).parent().data('id');
            t.del(i + '',e);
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
        operFormatter : function (value, row, index)
        {
            var html_con = '<div class="operating" data-id="' + row.id + '"><a href="javascript:;" class="btn-editone" title="修改"  data-w="700">修改</a><a href="javascript:;" class="btn-delone" title="删除">删除</a></div>';
            return html_con;
        },
        initDom: function() {
            return this;
        },
        initField: function(rowData) {
            var defaultPage = Public.getDefaultPage();
            var article_category_list = defaultPage.SYSTEM.articleCategoryList;
            for(var i=0;i < article_category_list.length;i++){

                $("#category_id").append(new Option(article_category_list[i].category_name, article_category_list[i].category_id, false, true));

            }

            if (rowData.id) {
                $('#article_id').val(rowData.article_id);
                $('#article_title').val(rowData.article_title);
                $('#article_name').val(rowData.article_name);
                $('#article_excerpt').val(rowData.article_excerpt);
                $('#article_content').val(rowData.article_content);
                $('#article_url').val(rowData.article_url);
                $('#category_id').val(rowData.category_id);
                $('#article_template').val(rowData.article_template);
                $('#article_seo_title').val(rowData.article_seo_title);
                $('#article_seo_keywords').val(rowData.article_seo_keywords);
                $('#article_seo_description').val(rowData.article_seo_description);
                $('#article_reply_flag').bootstrapSwitch('state', rowData.article_reply_flag);
                $('#article_lang').val(rowData.article_lang);
                $("input[name='article_type'][value='" + rowData.article_type + "']").click();
                $('#article_sort').val(rowData.article_sort);
                $("input[name='article_status'][value='" + rowData.article_status + "']").click();

           
                $('#article_add_time').val(rowData.article_add_time);
                $('#article_image').val(rowData.article_image);
                $('#user_id').val(rowData.user_id);

                for (_index in rowData.article_tag_rows){
                    var row = rowData.article_tag_rows[_index];
                    $("#article_tags").append(new Option(row.tag_name, row.tag_id, false, true));
                }
                //新版，直接给select添加option



                //或者
                //$("#article_tag_ids").append("<option value='10002'>PHP</option>");


                $("input[name='article_type'][value='" + rowData.article_type + "']").click();
                //$('#' + this.$priKey).attr("readonly", "readonly");
                //$('#' + this.$priKey).addClass('ui-input-dis');
                this.initState();
            } else {
                this.resetForm();
            }
            //$('#article_tags').tagsinput('add', '啦啦啦')
            return this;
        },

        resetForm: function(t) {
            $('#article_id').val('');
            $('#article_title').val('');
            $('#article_name').val('');
            $('#article_excerpt').val('');
            $('#article_content').val('');
            $('#article_url').val('');
            $('#category_id').val('');
            $('#article_template').val('');
            $('#article_seo_title').val('');
            $('#article_seo_keywords').val('');
            $('#article_seo_description').val('');
            $('#article_reply_flag').bootstrapSwitch('state', 1);
            $('#article_lang').val('');
            $("input[name='article_type'][value='1']").click();
            $('#article_sort').val('');
            $('#article_status').bootstrapSwitch('state', 0);
            $('#article_add_time').val('');
            $('#article_image').val('');
            $('#user_id').val('');

            this.initState();

            return this;
        }
    });

    var $col_model = [{
          checkbox: true,
          class:'',
          width:60,      
      },{
        field: "article_title",
        title: __("标题"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "category_id",
        title: __("所属分类"),
        classes: "",
        align: "center",
        visible: true,
        formatter: function(val, row, index) {

            var defaultPage = Public.getDefaultPage();
            var $article_category_list = defaultPage.SYSTEM.articleCategoryList;

            for(var i=0; i < $article_category_list.length;i++){
                if(val ==$article_category_list[i].category_id){
                    return $article_category_list[i].category_name;
                }
            }

            return ''
        }
    },  {
        field: "article_type",
        title: __("文章类型"),
        classes: "",
        align: "center",
        visible: true,
        formatter: function(val, row, index) {
            var r = {
                "1": __("文章"),
                "2": __("公告")
            };
            return r[val];
        }
    }, {
        field: "article_image",
        title: __("文章图片"),
        classes: "",
        align: "center",
        visible: true,
        formatter: $handle.imageFormatter
    },{
        field: "article_add_time",
        title: __("添加时间"),
        classes: "",
        align: "center",
        visible: true,
    }, {
        field: "article_reply_flag",
        title: __("是否允许评论"),
        classes: "",
        align: "center",
        visible: true,
        formatter: $handle.statusFormatter
    }, {
        field: "article_status",
        title: __("状态"),
        classes: "",
        align: "center",
        visible: true,
        formatter: $handle.statusFormatter
    },  {
        field: "article_sort",
        title: __("排序"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "operate",
        title: __("操作"),
        width: 120,
        align: "center",
        visible: true,
        formatter: $handle.operFormatter
    }];



    $handle.init($grid, $form, 'article_id', 'Article_Base', 'cms');

    var $opt = {
    };


    if ($grid.length > 0) {
        var defaultPage = Public.getDefaultPage();
        // console.log(defaultPage);
        if (defaultPage.SYSTEM.articleCategoryList.length == 0)
        {
            Public.ajaxGet(SYS.CONFIG.index_url + "?mdu=cms&ctl=Article_Category&met=lists&typ=json", {}, function(data){
                if(data.status === 200) {
                    for(var i=0;i < data.data.items.length;i++){
                        data.data.items[i].text = data.data.items[i].category_name;
                    }

                    defaultPage.SYSTEM.articleCategoryList = data.data.items;

                    $handle.initDom().initEvent().initGrid($col_model, $opt).initGridEvent();
                }
                else
                {
                    Public.tips({type: 1, content : data.msg});
                }
            });
        }
        else
        {
            $handle.initDom().initEvent().initGrid($col_model, $opt).initGridEvent();
        }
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

    //two AJAX获取数据方式(每次请求)
    $("#article_tags").select2({
        ajax: {
            type:'GET',
            url: SYS.CONFIG.index_url + '?mdu=cms&ctl=Article_Tag&met=listsUserTag&typ=json&isDelete=2&type_number=date_format',
            dataType: 'json',
            delay: 250,
            data: function (params) {
                return {
                    tag_name: params.term, // search term 请求参数 ， 请求框中输入的参数
                    page: params.page
                };
            },
            processResults: function (data, params) {
                params.page = params.page || 1;
                var rows = data.data.items;

                for (var i in rows) {
                    var row = rows[i];
                    row.id = row['id'];
                    row.text = row['tag_name'];
                }
                return {
                    results: rows,
                    pagination: {
                        more: (params.page * 30) < data.total
                    }
                };
            },
            cache: true
        },
        theme: "bootstrap",
        placeholder : __('添加标签'), //默认文字提示
        language: "zh-CN",
        tags: true,//允许手动添加
        allowClear: true,//允许清空
        escapeMarkup: function (markup) { return markup; }, // 自定义格式化防止xss注入
        minimumInputLength: 0,//最少输入多少个字符后开始查询
        formatResult: function formatRepo(repo){ return repo.tag_name;}, // 函数用来渲染结果
        formatSelection: function formatRepoSelection(repo){return repo.tag_name;} // 函数用于呈现当前的选择
    });
});