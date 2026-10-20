<?php if (!defined('ROOT_PATH')) {exit('No Permission');}?>
<link rel='stylesheet' href='<?=$this->css('bootstrap-select', true)?>'>

<div class="page-container">
    <div class="main-content">
        <div class='content-wrap'>
            <div class="view-full pt-5">
                <form class='form-inline title-form'>
                    <div class="row">
                        <div class="col-sm-12">
                            <div class="form-group">
                                <label class='form-label' for='brand_name'>品牌名称:</label>
                                <input type='text' class='form-control input-text' name='brand_name' id='brand_name' placeholder=''>
                            </div>
                            <div class="btn-group" id="toolbar" style="margin-bottom: 10px">
                                <a class='btn btn-default btn-primary btn-defined' id='btn-search'><?=__('查询')?></a>
                                <a class="btn btn-default btn-defined" id="btn-refresh"><i class="fa-refresh"></i> <?=__('刷新')?></a>
                                <button type="button" class="btn btn-default btn-single" id="btn-chooser-item"><i class="fa-plus-circle"></i><?=__('新增')?></button>

                            </div>
                        </div>
                    </div>
                </form>

                <table id="grid_reduction_item" class="text-nowrap"></table>

            </div>

        </div>

    </div>
</div>

<script type="text/javascript">

    function init_grid_buy_item()
    {
        var $grid = $("#grid_reduction_item");
        var $form = $("#manage-form");
        var t = Public.urlParam();
        var defaultPage = Public.getDefaultPage();


        if ($grid.length > 0)
        {
            var $handle_item = $.extend(handle, {
                operFormatter : function (val, row, index)
                {
                    var html_con = '<div class="operating" data-id="' + row.id + '"><a href="javascript:;"" class="btn-delone" data-toggle="tooltip" title="删除" data-original-title="删除">删除</a></div>';
                    return html_con;
                },

                initEvent: function() {

                    $('#btn-refresh').on('click', function(e) {
                        e.preventDefault();
                        $("#brand_name").val('')
                        $handle_item.refreshGrid({query:{type_id:t['type_id']}});
                    });

                    $('#btn-search').on('click', function(e) {
                        e.preventDefault();
                        $handle_item.refreshGrid({
                            query:{
                                type_id:t['type_id'],
                                brand_name:$("#brand_name").val()
                            }
                        });
                    });

                    $('#btn-chooser-item').on('click', function (e)
                    {
                        e.preventDefault();

                        function filterProductItem(e, tt, i) {
                            $.dialog({
                                width: 900,
                                height: 650,
                                title: '选择品牌',
                                content: "url:" + SYS.CONFIG.index_url + '?ctl=Base_ProductType&met=brandList',
                                data: {
                                    selectList: tt,
                                    isFilter: !0,
                                    isDelete: 2,
                                    type_id:t['type_id']
                                },
                                ok: function() {
                                    if (e && 'function' == typeof e) {
                                        var t = this.content,
                                            o = t.handle.getSelectionsData(),
                                            i = t.handle.getIdSelections();
                                        e(i,o);
                                    }
                                },
                                cancel: function() {
                                    return !0;
                                }
                            });
                        }


                        filterProductItem(function (ids, obj)
                        {
                            var brand_id = [];

                            for(var i=0; i<ids.length; i++)
                            {
                                var item = obj[ids[i]];
                                brand_id.push(ids[i]);
                            }

                            Public.ajaxPost(SYS.CONFIG.index_url + '?ctl=Base_ProductType&met=saveTypeBindBrand&typ=json', {type_id:t['type_id'], brand_id: brand_id}, function (data)
                            {
                                if (data && data.status == 200)
                                {
                                    if(data.msg != 'success')parent.Public.tips({content: data.msg});
                                }
                                else
                                {
                                    parent.Public.tips({type: 1, content: __('添加失败！') + data.msg});
                                }

                                $('#btn-refresh').click();

                            });


                        }, [], '')

                    });

                    return this;
                },

                del: function (row_ids)
                {
                    var $handle = this;
                    $.dialog.confirm(__('请确认是否删除？'), function ()
                    {
                        var send_data =  {}
                        send_data[$handle.$priKey] = row_ids;
                        send_data.brand_id= row_ids;
                        send_data.type_id= t['type_id'];

                        Public.ajaxPost(SYS.CONFIG.index_url + '?ctl=Base_ProductType&met=delTypeBindBrand&typ=json', send_data, function (data)
                        {
                            if (data && data.status == 200)
                            {
                                var id_arr = data.data[$handle.$priKey] || [];

                                if (row_ids.split(',').length === id_arr.length)
                                {
                                    parent.Public.tips({content: sprintf(__('成功删除 %d 个！'), id_arr.length)});
                                }
                                else
                                {
                                    parent.Public.tips({type: 2, content: data.msg});
                                }


                                $('#btn-refresh').click();

                                window.parent.frames[1].$('#btn-refresh').click();
                            }
                            else
                            {

                                parent.Public.tips({type: 1, content: __('删除失败！') + data.msg});
                            }
                        });
                    });
                },


            });

            $handle_item.init($('#grid_reduction_item'), $form, 'id','Base_ProductType', '');
            $handle_item.$url = {
                lists:  $handle_item.ctl + '&met=getTypeBrandList&typ=json',
            };

            var w = $('.form-section.col-sm-12').width();


            var id = t['type_id'];

            if ($grid.length > 0) {

                if (frameElement && frameElement.api) {
                    //var curRow, curCol, curArrears;
                    var api = frameElement.api;
                    var t = Public.urlParam();

                    var $col_item_model = [{
                        checkbox: true,
                        class:'',
                        width:60,
                    },{
                        field: "brand_id",
                        title: "ID",
                        classes: "",
                        align: "center",
                        visible: true,
                        editable: true

                    },{
                        field: "brand_name",
                        title: "品牌名称",
                        cellEdit: false,
                        classes: "",
                        align: "center",
                        visible: true
                    },{
                        field: "category_name",
                        title: "分类名称",
                        cellEdit: false,
                        classes: "",
                        align: "center",
                        visible: true
                    },{
                        field: "operate",
                        title: "操作",
                        align: "center",
                        visible: true,
                        formatter: $handle_item.operFormatter
                    }];

                    $opt = {
                        queryParams: function(params) {
                            return {
                                type_id: t['type_id'],
                                rows:20,
                                page:params.pageNumber,
                                sidx:params.sortName,
                                sord:params.sortOrder
                            }
                        },
                        colModel: $col_item_model,
                        onPostBody:function(){
                            console.log( 4444 );
                        }

                    };

                }

                $handle_item.initDom().initEvent().initGrid($col_item_model, $opt).initGridEvent();

            }
        }
    }
    $(function() {
        setTimeout(init_grid_buy_item, 400);
    });
</script>