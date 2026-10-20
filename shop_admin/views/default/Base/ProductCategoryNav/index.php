
<?php if (!defined('ROOT_PATH')) exit('No Permission');?>


<div class="page-container">
    <div class="main-content">
          <section class="content-header">
            <div class="row">
               <div class="col-sm-8">
                 
                  <ol class="breadcrumb">
                      <li>
                          <a href="javascript:;"><?=__('装修')?></a>
                      </li>
                      <li>
                          <a href="javascript:;"><?=__('PC装修')?></a>
                      </li>
                      <li>
                          <strong><?=__('分类导航')?></strong>
                      </li>
                  </ol>
              </div>
              <div class="col-sm-4">
                  <div class="title-action pull-right">
                  <button type="button" class="btn btn-default" id="btn-add" data-w="700"><i class="fa fa-plus-circle" aria-hidden="true"></i> <?=__('新增')?></button>
                    <a class="btn btn-default btn-single" id="btn-refresh"><i class="fa-refresh"></i> <?=__('刷新')?></a><a class="btn btn-default btn-single hide" data-toggle="chat"><i class="fa-question"></i></a>
                     
                  </div>
              </div>
            </div>
             
          </section>
          
          <div class="content-wrap">
              <div class="panel panel-default panel-intro">
                <div class="panel-body">
                    <div class="tab-content">
                          <div class="tab-pane active">
                            <table id="table" class="text-nowrap"></table>
                          </div>
                    </div>

                </div>


              </div>
          </div>
  

      
    </div>
</div>





<script type="text/javascript">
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
       
        operFormatter : function (val, row, index)
        {

           if(row.temp_type==1)
           {
 var html_con = '<div class="operating"  data-type="'+row.category_type+'" data-id="' + row.id + '"><a href = "javascript:;" class="btn-editone" title="' + __('修改') + '" data-w="700">' + __('修改') + '</a><a href = "javascript:;" class="btn-delone" title="' + __('删除') + '">' + __('删除') + '</a><a href = "javascript:;" data-w="800" class="btn-operone" title="' + __('设置') + '">' + __('设置') + '</a></div>';
           }else{
 var html_con = '<div class="operating" data-type="'+row.category_type+'" data-type="'+row.category_type+'" data-id="' + row.id + '"><a href = "javascript:;" class="btn-editone" title="' + __('修改') + '" data-w="700">' + __('修改') + '</a><a href = "javascript:;" class="btn-delone" title="' + __('删除') + '">' + __('删除') + '</a></div>';
           }
           

            return html_con;
        },
        operate: function (oper, row_id, e)  {
       
            var url = this.$url.manage


            if (oper == 'add')
            {
                var title = __('新增');


                var data = {oper: oper, callback:  this.callbackAccess};

                url = url + '&action=add';

                $handle.$w = 600;
                $handle.$h = 600;

            }
            else if (oper == 'operate')
            {

                url = this.$url.operate;

                var data = {oper: oper, rowId: row_id, rowData: this.getRowData(row_id), callback: this.callback.bind(this)};

                var url =  url = url + '&' + this.$priKey + '=' + data['rowData'][this.$priKey] + '&action=operate&temp_type=' + data['rowData'].temp_type + '&category_type=' + data['rowData'].category_type;

                var title = data['rowData'].temp_type == 1? __('修改分类'): __('修改商品');

                $handle.$w = 800;
                $handle.$h = $(window).height() * 0.9;

            }
            else
            {
                var title = __('修改');

                var data = {oper: oper, rowId: row_id, rowData: this.getRowData(row_id), callback: this.callback.bind(this)};
                url = url + '&' + this.$priKey + '=' + data['rowData'][this.$priKey] + '&action=edit&temp_type=' + data['rowData'].temp_type;

                $handle.$w = 600;
                $handle.$h = 600;

            }

            var w =$handle.$w;
            var h = $handle.$h;
            data.dialogData = $handle.$dialogData;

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

        initField: function(rowData) {
            if (rowData.id) {
                console.log(rowData);
                $('#category_id').val(rowData.category_id);
                $('#category_ids_recommend').val(rowData.category_ids_recommend);
                $('#brand_ids_recommend').val(rowData.brand_ids_recommend);
                $('#category_nav_adv').val(JSON.stringify(rowData.category_nav_adv));
                $('#category_alias').val(rowData.category_alias);
                $('#category_name').val(rowData.category_name);
                $('#category_image').val(rowData.category_image);
                $('#category_image').siblings('img').prop('src', rowData.category_image);
                //$('#' + this.$priKey).attr("readonly", "readonly");
                //$('#' + this.$priKey).addClass('ui-input-dis');
                $('#category_order').val(rowData.category_order);


                $("input[name='temp_type'][value='" + rowData.temp_type + "']").click();
                $("input[name='temp_type']").attr("disabled", "disabled");


                //$('#' + this.$priKey).attr("readonly", "readonly");
                //$('#' + this.$priKey).addClass('ui-input-dis');
                
                $('#category_image_1').val(rowData.category_nav_adv[0].img);
                $('#category_image_1').siblings('img').prop('src', rowData.category_nav_adv[0].img);
                $('#category_image_1_url').val(rowData.category_nav_adv[0].url);
                
                $('#category_image_2').val(rowData.category_nav_adv[1].img);
                $('#category_image_2').siblings('img').prop('src', rowData.category_nav_adv[1].img);
                $('#category_image_2_url').val(rowData.category_nav_adv[1].url);
                
                $('#category_image_3').val(rowData.category_nav_adv[2].img);
                $('#category_image_3').siblings('img').prop('src', rowData.category_nav_adv[2].img);
                $('#category_image_3_url').val(rowData.category_nav_adv[2].url);
                //$('#category_image_1_url').siblings('img').prop('src', rowData.category_image);


                this.initState();
            } else {
                this.resetForm();
            }

            return this;
        },

        callback: function (data, oper, $handle, dialogWin)
        {

            //计算期初余额字段difMoney
            data.difMoney = data.amount - data.periodMoney;

            var key = data[this.$priKey];

            if (oper == "edit" || oper == "modify")
            {   
                this.$grid.bootstrapTable("updateByUniqueId", {id:key, row:data});

                $handle && $handle.$api.close();
            }
            else
            {
                //this.$grid.jqGrid('setRowData', key, data);
                this.$grid.bootstrapTable("append", data);
                $handle && $handle.resetForm(data) && $handle.$api.close();
            }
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
                var id=$(this).parent().data('id');
                var type=$(this).parent().data('type');
               // alert(1);
             $.dialog.confirm(__('删除后不可恢复,确认要删除吗？'), function() {
                Public.ajaxPost(SYS.CONFIG.index_url + '?ctl=Base_ProductCategoryNav&met=remove&typ=json', {
                    category_id: id,category_type:type
                }, function(data) {
                    if (data && data.status == 200) {
                        var row = $handle.getRowData(id);
                        row.moments_status = data.data.moments_status;
                        $('#table').bootstrapTable("updateByUniqueId", {id:data.data.moments_id, row:row});
                        parent.Public.tips({
                            content: data.msg
                        });
                        window.location.reload()
                    } else {
                        parent.Public.tips({
                            type: 1,
                            content: __('操作失败！') + data.msg
                        });
                    }
                });
            });
        });
        e.on('click', '.operating .btn-operone', function(e) {
            e.stopPropagation(), e.preventDefault();
            var i = $(this).parent().data('id');
            t.operate('operate', i, e);
        });


        return this;
    },
        resetForm: function(t) {
            $('#category_id').val('');
            $('#category_ids_recommend').val('');
            $('#brand_ids_recommend').val('');
            $('#category_nav_adv').val('');
            $('#category_alias').val('');
            $('#category_name').val('');
            $('#category_image').val('');
            $('#category_image').siblings('img').prop('src', '');
            $('#category_order').val(50);


            this.initState();

            return this;
        }

    });
    var $col_model = [
    
        {
            field: 'category_name',
            title:__('分类名称'),
            align: 'left',
            visible:true,
         
        },
        {
            field: 'category_alias',
            title:__('分类别名'),
            align: 'center',
            visible:true,
            
        },
        {
            field: 'temp_type',
            title: __('模板'),
            align: 'center',
            visible:true,
            "formatter": function(val, opt, row) {
            var r = ['', __('分类模板'), __('商品模板')];
            return r[val];
        }
        },
        {
            field: 'category_image',
            title: __('分类图片'),
            align: 'center',
            visible:true,
            "formatter": function(val, opt, row) {
                /*var r = {
                    "1": "是",
                    "0": "否"
                };
                return r[val];*/
                return "<img width=48 height=48 src='" + val + "'>";
            }
        },
        {
            field: 'category_order',
            title: __('排序'),
            align: 'center',
            visible:true,
            /*"formatter": function(val, opt, row) {
                var r = {
                    "1": "是",
                    "0": "否"
                };
                return r[val];
            }*/
        },
        {
            field: 'operate',
            title: __('操作'),
            align: 'center',
            width: 150,
            visible:true,
            formatter: $handle.operFormatter

        }];

        $handle.init($grid, $form, 'category_id', 'Base_ProductCategoryNav', '');
        $handle.$url.lists += '&category_type=' + Public.urlParam()['category_type'];
        $handle.$url.manage += '&category_type=' + Public.urlParam()['category_type'];

        var $opt = {
            sortName:'category_order',//指定默认排序的列
            sortOrder:"asc",//指定默认排序方式
        };

 
    if ($('#category_id').length > 0)
    {
        var param = Public.urlParam()

        var disabled = false;
        var defaultSelected = 0;

        if (param['category_id'] && param['action']!= 'modify')
        {/*
            categoryCombo.selectByValue(parseInt(param['category_id']));
            categoryCombo.disable();*/
            disabled = true;
            defaultSelected = [null, parseInt(param['category_id'])];
        }

        var categoryCombo = Business.categoryCombo($('#category_id'), {
            disabled: disabled,
            editable: false,
            extraListHtml: '',
            addOptions: {
                value: -1,
                text: __('选择分类')
            },
            defaultSelected: defaultSelected,  //默认选中的项。如为数字或转为数字的字符串，视为索引，选中该索引项；如果为数组，第一项视为Key,第二项视为value，匹配对应项
            trigger: true
        }, 'product_category_id');

        /*
        setTimeout(function(){

            var param = Public.urlParam()

            if (param['category_id'] && param['action']!= 'modify')
            {
                categoryCombo.selectByValue(parseInt(param['category_id']));
                categoryCombo.disable();
            }
        }, 400);*/
    }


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
</script>


