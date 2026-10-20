$(function() {
    var $grid = $("#table");
    var $form = $("#manage-form");

    var $handle = $.extend(handle, {

        operFormatter : function (val, row, index){
            var html_con = '<div class="operating" data-id="' + row.id + '"><a href="javascript:;" class="btn-editone" data-w="500" data-h="250" data-toggle="tooltip" title="' + __('编辑') + '" data-original-title="' + __('编辑') + '">' + __('编辑') + '</a><a href="javascript:;" class="btn-delone" data-toggle="tooltip" title="' + __('删除') + '" data-original-title="' + __('删除') + '">' + __('删除') + '</a></div>';
            return html_con;
        },

        initDom:function(){

            var gridLoaded = [];

            $grid.on('click','.treegrid-expander-load',function( e ){
                e.stopPropagation();

                var $this = $(this);
                var n = $(this).parent('td').parent('tr').data('index'),
                    d = $(this).data('nodeid'),
                    p = $(this).data('parentid'),
                    e = $(this).data('n_level');

                var params = {
                    nodeid:d,
                    parentid : p,
                    n_level : e,

                };
              
                Public.ajaxPost(SYS.CONFIG.index_url + "?mdu=plantform&ctl=Base_District&met=lists&typ=json",params, function ( res )
                {
                    if( res.status ){
                        gridLoaded.push( d );
                        var data = res.data.items;
                        for( var i = 0; i < data.length; i++ ){

                          var district_id = data[i].district_id ;
                          if($('tr[data-uniqueid="'+district_id+'"]').length >0){
                              // 如果已经有这个分类就不加入了
                              continue  ;
                          }


                            $grid.bootstrapTable('insertRow', {
                                index: n+1,
                                row: data[i],
                            })
                            n++;
                        }
                        
                        for( var i = 0; i < gridLoaded.length; i++ ){
                            $('.treegrid-' + gridLoaded[i]).find('.treegrid-expander-load').removeClass('treegrid-expander-load');
                        }
                    
                        $grid.treegrid({
                            //initialState: 'collapsed',// 所有节点都折叠
                            initialState: 'expanded',// 所有节点都展开，默认展开
                            treeColumn: 1,
                            expanderExpandedClass: 'fa fa-minus',  //图标样式
                            expanderCollapsedClass: 'fa fa-plus',
                            treeExpandedDataType:'server',
                            onChange: function() {
                                $grid.bootstrapTable('resetWidth');
                            },
                            onCollapse:function(){
                                
                            },
                            onChange:function(){
                                
                            }
                        });

                    }
            
                })

            })

            return this;
        },

        initField: function(rowData) {
            if (rowData.id) {
                $('#district_id').val(rowData.district_id);
                $('#district_name').val(rowData.district_name);
                $('#district_parent_id').val(rowData.district_parent_id).attr('readonly','readonly');
                
                $('#district_sort').val(rowData.district_sort);
                
                this.initState();
            } else {
                $('#district_id').val('');
                $('#district_name').val('');
               // $('#district_parent_id').val('').attr('readonly','readonly');
                $('#district_parent_id').val('');
                $('#district_sort').val('');

                this.resetForm();
            }

            return this;
        },

        resetForm: function(t) {
            return this;
        }
    });

    var colModel = [{
            field: "district_id",
            title: __("地区id"),
            classes: "",
            align: "left",
            visible: true,
            width:300,
        }, {
            field: "district_name",
            title: __("地区名"),
            classes: "",
            align: "left",
            visible: true,
            width:500,
            formatter(val,row,index ){
                 var district_level = row.district_level*1 - 1  ;
                district_level = district_level >0 ? district_level : 0 ;
                var width = district_level*30 ;
                if( row.district_is_leaf == false ){
                    return '<span  style=" margin-left: '+width+'px;"  class="treegrid-expander treegrid-expander-load fa fa-plus" data-nodeid="'+row.district_id+'" data-nodeid="'+row.district_id+'" data-parentid="'+ row.district_parent_id +'" data-n_level="'+row.district_level+'"></span>' + val
                } else {
                    return '<span style=" margin-left: '+width+'px;"  class="treegrid-expander"></span>' + val
                }
            }
        }, {
            field: "district_parent_id",
            title: __("父类ID"),
            classes: "",
            align: "center",
            visible: true
        },{
            field: "operate",
            title: __("操作"),
            align: "center",
            width:120,
            visible: true,
            formatter: handle.operFormatter
        }];
    $handle.init($grid, $form, 'district_id', 'Base_District', 'plantform');

    var t = Public.urlParam()

    var $opt = {
             toolbar : "#toolbar",
             toolbarAlign: 'right',
             pageSize:10000,
             idField:'district_id',
             pagination:false,
             paginationDetailHAlign:' hidden',
             //在哪一列展开树形
             treeShowField: 'district_name',
             //指定父id列
             parentIdField: 'district_parent_id',
             onResetView: function(data) {
             },
             sortName: 'district_id',
             sortOrder: "asc",

        };

    if ($grid.length > 0) {
        $handle.initDom().initEvent().initGrid(colModel, $opt).initGridEvent();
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