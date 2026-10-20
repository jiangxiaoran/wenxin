<?php if (!defined('ROOT_PATH')) exit('No Permission');?>

<style type="text/css">
    .treegrid-indent {width:16px; height: 16px; display: inline-block; position: relative;}

    .treegrid-expander {width:16px; height: 16px; display: inline-block; position: relative; cursor: pointer;}
</style>
<div class="page-container">
    <div class="main-content">
          <section class="content-header">
            <div class="row">
               <div class="col-sm-8">
                 
                  <ol class="breadcrumb">
                      <li>
                          <a href="#">社交</a>
                      </li>
                      <li>
                          <a href="#">资讯管理</a>
                      </li>
                      <li>
                          <strong>文章分类</strong>
                      </li>
                  </ol>
              </div>
              <div class="col-sm-4">
                  <div class="title-action pull-right">
                    <button type="button" class="btn btn-primary" id="btn-add" data-w="500"  data-h="300"><?=__('新增')?></button>
                   
                  </div>
              </div>
            </div>
             
          </section>
          
          <div class="content-wrap">
              <div class="panel panel-default panel-intro">
                <div class="panel-body">
                    <div class="tab-content">
                          <div class="tab-pane active" style="display: block !important;">
                            <table id="table" class="text-nowrap"></table>
                          </div> 
                    </div>

                </div>


              </div>
          </div>
  

      
    </div>
</div>

<script src="<?=$this->js('bootstrap-table-treegrid', true)?>"></script>
<script src="<?=$this->js('jquery.treegrid', true)?>"></script>



<script type="text/javascript">
    $(function() {
    var $grid = $("#table");
    var $form = $("#manage-form");
    var $handle = $.extend(handle, {
              operFormatter : function (value, row, index)
        {
            var cls = '';

            if(row.category_buildin == 1){

                cls = '.disabled';
            }
            var html_con = '<div class="operating" data-id="' + row.id + '"><a href="javascript:;" class="btn-editone" title="修改"  data-w="500"  data-h="300">修改</a><a href="javascript:;" class="btn-delone ' + cls + '" title="删除">删除<a href="javascript:;" class="btn-addone" title="添加"  data-w="400"  data-h="300">添加</a></div>';
            return html_con;
        },
        initField: function(rowData, oper) {
            if (rowData.id) {

                if (oper=='edit')
                {
                    $('#category_id').val(rowData.category_id);
                    $('#category_name').val(rowData.category_name);
                    $('#category_alias').val(rowData.category_alias);
                    $('#category_parent_id').val(rowData.category_parent_id);
                    $('#category_image_url').val(rowData.category_image_url);
                    $('#category_keywords').val(rowData.category_keywords);
                    $('#category_desc').val(rowData.category_desc);
                    $('#category_count').val(rowData.category_count);
                    $('#category_template').val(rowData.category_template);
                    $('#category_order').val(rowData.category_order);
                }
                else
                {
                    $('#category_parent_id').val(rowData.category_id);
                }

                $('#category_parent_id').attr("readonly", "readonly");
                //$('#' + this.$priKey).attr("readonly", "readonly");
                //$('#' + this.$priKey).addClass('ui-input-dis');
                this.initState();
            } else {
                this.resetForm();
            }

            return this;
        },

        resetForm: function(t) {
            $('#category_id').val('');
            $('#category_name').val('');
            $('#category_alias').val('');
            $('#category_parent_id').val('');
            $('#category_image_url').val('');
            $('#category_keywords').val('');
            $('#category_desc').val('');
            $('#category_count').val('');
            $('#category_template').val('');
            $('#category_order').val('');
            this.initState();

            return this;
        }
        
    });
    var $col_model = [{
          checkbox: true,
          class:'',
          width:60,      
        },
        {
            field: 'category_name',
            title:'分类名称',
            align: 'center',
            visible:true,
          
        },
        {
            field: 'category_keywords',
            title: '分类关键字',
            align: 'center',
            visible:true
        },
        {
            field: 'category_desc',
            title:'分类描述',
            align: 'center',
            visible:true
        },
        {
            field: 'category_order',
            title:'分类排序',
            align: 'center',
            visible:true
        },
        {
            field: 'operate',
            title:'操作',
            align: 'center',
            visible:true,
            width: 150,
            formatter: $handle.operFormatter

        }
        ];

     $handle.init($grid, $form, 'category_id', 'Article_Category', 'cms');

    var $opt = {
            pageSize:100,
            idField:'category_id',
            //在哪一列展开树形
            treeShowField: 'category_name',
            //指定父id列
            parentIdField: 'category_parent_id',

            onResetView: function(data) {
                //console.log('load');
                $grid.treegrid({
                    //initialState: 'collapsed',// 所有节点都折叠
                    initialState: 'expanded',// 所有节点都展开，默认展开
                    treeColumn: 1,
                    expanderExpandedClass: 'fa fa-minus',  //图标样式
                    expanderCollapsedClass: 'fa fa-plus',
                    onChange: function() {
                        $grid.bootstrapTable('resetWidth');
                    }
                });
              
                //只展开树形的第一级节点
                // var RootNodes = $grid.treegrid('getRootNodes');
                // if( RootNodes.length > 0 ){
                //     RootNodes.treegrid('expand');
                // }
                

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

        $handle.initField(api.data.rowData || {}, api.data.oper).initState();
    }

  

});
</script>
