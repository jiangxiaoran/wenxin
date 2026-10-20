
<?php if (!defined('ROOT_PATH')) exit('No Permission');?>


    <div class="page-container">
        <div class="main-content">
              <section class="content-header">
                <div class="row">
                   <div class="col-sm-8">
                     
                      <ol class="breadcrumb">
                          <li>
                              <a href="index.html">首页</a>
                          </li>
                          <li>
                              <a href="javascript:;">设置</a>
                          </li>
                          <li>
                              <strong>权限组设置</strong>
                          </li>
                      </ol>
                  </div>
                  <div class="col-sm-4">
                      <div class="title-action pull-right">
                          <a href="javascript:;" id="btn-add" class="btn btn-primary">新增权限组 </a>
                      </div>
                  </div>
                </div>
                 
              </section>
              
              <div class="content-wrap">
                  <div class="panel panel-default panel-intro">
                    <div class="panel-body pt-0">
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




<!-- <script src="<?=$this->js('controllers/rights/group')?>"></script> -->
<script type="text/javascript">
  $(function() {
    var $grid = $("#table");
    var $form = $("#manage-form");
    var $handle = $.extend(handle, {
        $w : $(window).width() * 0.6,
        $h : $(window).height() * 0.8,

        operFormatter : function (value, row, index)
        {
            var html_con = '<div class="operating" data-id="' + row.id + '"><a href = "javascript:;" class="btn-editone" title="修改"> 修改</a></div>';
            return html_con;
        },
        initField: function(rowData) {
            if (rowData.id) {
                $('#rights_group_id').val(rowData.rights_group_id);
                $('#rights_group_name').val(rowData.rights_group_name);
                $('#rights_group_rights_ids').val(rowData.rights_group_rights_ids);
                $('#rights_group_rights_data').val(rowData.rights_group_rights_data);
                $('#rights_group_add_time').val(rowData.rights_group_add_time);

                //$('#' + this.$priKey).attr("readonly", "readonly");
                //$('#' + this.$priKey).addClass('ui-input-dis');
                this.initState();
            }

            return this;
        },

        resetForm: function(t) {
            $('#rights_group_id').val('');
            $('#rights_group_name').val('');
            $('#rights_group_rights_ids').val('');
            $('#rights_group_rights_data').val('');
            $('#rights_group_add_time').val('');

            this.initState();

            return this;
        }
    });
    var $col_model = [{
            field: "rights_group_name",
            title: "权限组名称",
            align: 'left',
            sortable:false,
            order:'asc',
            visible:true
         
        },
        {
            field: 'operate',
            title: '操作',
            align: 'center',
            formatter:$handle.operFormatter,//按钮
            width: 150,
            sortable:false,
            order:'asc',
            visible:true
        }
    ];
    $handle.init($grid, $form, 'rights_group_id', 'Rights_Group', 'subsite');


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
    //全选框
    (function(){
        $("input[data-type]").on("click",function(){
            if($(this).is(":checked")){
                var $val = $(this).attr("data-type");
                $('input[data="'+$val+'"]').prop("checked",true);
                $('input[data="'+$val+'"]').attr("checked",true);
            }else{
                var $val = $(this).attr("data-type");
                $('input[data="'+$val+'"]').removeProp("checked",true);
                $('input[data="'+$val+'"]').removeAttr("checked",true);
            }
            
        });
        $('input[data]').on("click",function(){
            var $data = $(this).attr("data");
            if($(this).attr("checked")=="checked"){
                $(this).removeProp("checked",true);
                $(this).removeAttr("checked",true);

                //移除全选
                $('input[data-type="'+$data+'"]').removeAttr("checked",true);
                $('input[data-type="'+$data+'"]').removeProp("checked",true);
            }else{
                $(this).prop("checked",true);
                $(this).attr("checked",true);
                // 当所有子选项被选择时，勾选全选
                var $state =0;
                $('input[data="'+$data+'"]').each(function(){
                    if($(this).attr("checked")){
                        $state = 1;
                    }else{
                        $state = 0;
                        return false; 
                    }
                });
                if($state){
                    console.log("ok");
                    $('input[data-type="'+$data+'"]').attr("checked",true);
                    $('input[data-type="'+$data+'"]').prop("checked",true);
                }
            }
        });
    })();

});
</script>