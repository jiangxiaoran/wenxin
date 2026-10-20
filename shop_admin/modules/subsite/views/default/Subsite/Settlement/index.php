<?php if (!defined('ROOT_PATH')) exit('No Permission');?>

<link rel="stylesheet" href="<?=$this->css('bootstrap-select', true)?>">
<style>
        .dropdown-menu>.active>a, .dropdown-menu>.active>a:focus, .dropdown-menu>.active>a:hover {
            background-color: #F4F6FF !important;
            color: #000;
        }
</style>
    <div class="page-container">
     <div class="main-content">
          <section class="content-header">
            <div class="row">
               <div class="col-sm-8">
                 
                  <ol class="breadcrumb">
                      <li>
                          <a href="javascript:;">资金</a>
                      </li>
                      <li>
                          <strong>分站结算管理</strong>
                      </li>
                     
                  </ol>
              </div>
              <div class="col-sm-4">
                  <div class="title-action pull-right">
                    
                  </div>
              </div>
            </div>
             
          </section>
          
          <div class="content-wrap">
              <div class="panel panel-default panel-intro pt-0">
                
                <div class="panel-body">
                    <div class="tab-content">
                          <div class="tab-pane active">
                              <form class="form-inline title-form" id="search-form">
                                <div class="row">
                                    <div class="col-sm-12">
                                        <div class="form-group">
                                            <label class="form-label" for="os_id">结算单号:</label>
                                            <input type="input" class="form-control input-text" id="os_id" name="os_id" placeholder=""  autocomplete="off" >
                                        </div>

                                        <?php if( $this->isPlantformRole ){ ?>
                                        <div class="form-group">
                                            <label class="form-label" for="subsite_name" align="center">分站名称:</label>
                                            <input type="input" class="form-control input-text" id="subsite_name" name="subsite_name" placeholder="" autocomplete="off"  >
                                        </div>
                                        <?php } ?>

                                        <div class="form-group form-group-xy">
                                            <label class="form-label" for="os_datetime">开始时间:</label>
                                            <input type="input" class="form-control input-text" id="start_datetime" name="start_datetime" placeholder="" style="margin-right: 0" autocomplete="off"  >
                                            <span class="wavy-line">~</span>
                                            <input type="input" class="form-control input-text" id="end_datetime" name="end_datetime" placeholder="" autocomplete="off" >
                                        </div>

                                        
                                         <div class="btn-group form-group-xy">
                                            <a class="btn btn-default btn-primary btn-defined" id="btn-search"><?=__('查询')?></a>
                                            <a class="btn btn-default btn-defined" id="btn-reset" ><?=__('重置')?></a>
                                            <a class="btn btn-default btn-defined" id="btn-refresh" ><?=__('刷新')?></a>
                                            <a class="btn btn-default btn-defined" id="btn-export" ><?=__('导出')?></a>
                                        </div>

                                        
                                    </div>
                                </div>

                              </form>
                          </div>


                          <div class="tab-pane active">
                            <table id="table" class="text-nowrap"></table>
                          </div>
                    </div>

                </div>


              </div>
          </div>
      
    </div>
    </div>


<script src="<?=$this->js('bootstrap-select', true)?>"></script>

<script type="text/javascript">
    $(function() {
    var $grid = $("#table");
    var $form = $("#manage-form");
    var $handle = $.extend(handle, {
        //操作项格式化，适用于有“修改、删除”操作的表格
        operFormatter : function (val, row, index)
        {
            var html_con = '<div class="operating" data-id="' + row.id + '"><a href="javascript:;" class="btn-detail" data-toggle="tooltip" title="详情" data-original-title="详情">详情</a></div>';
            return html_con;
        },
        initDom:function(){
            $('#start_datetime').datepicker();
            $('#end_datetime').datepicker();
            return this;
        },
        initGridEvent:function(){
            var e = this.$grid,
                t = this;
            //查看详情
            $grid.on('click', '.operating .btn-detail', function(e) {
                e.preventDefault();
                var obj = $(this);
                var id = obj.parent().data('id');
                var title = __(id + '-结算单详情');
                var url = SYS.CONFIG.index_url + '?mdu=subsite&ctl=Subsite_Settlement&met=detail&os_id=' + id;

                parent.tab.addTabItem({
                    tabid: 'Subsite_Order_Settlement-detail',
                    text : title,
                    url  : url
                });

            });

            return this;
        },
        initField: function(rowData) {
            return this;
        },

        resetForm: function(t) {
            return this;
        }
    });

    var $col_model = [{
        field: "os_id",
        title: "结算单号",
        classes: "",
        align: "center",
        visible:true
    }, {
        field: "subsite_name",
        title: "分站名称",
        classes: "",
        align: "center",
        visible:true
    },{
        field: "os_start_time",
        title: "结算开始日期",
        classes: "",
        align: "center",
        visible:true
    }, {
        field: "os_end_time",
        title: "结算结束日期",
        classes: "",
        align: "center",
        visible:true
    }, {
        field: "os_order_amount",
        title: "订单金额",
        classes: "",
        align: "center",
        visible:true
    }, {
        field: "os_commission_amount",
        title: "佣金金额",
        classes: "",
        align: "center",
        visible:true
    }, {
        field: "os_order_return_amount",
        title: "退单金额",
        classes: "",
        align: "center",
        visible:true
    },{
        field: "os_commission_return_amount",
        title: "退还佣金",
        classes: "",
        align: "center",
        visible:true
    }, {
        field: "os_amount",
        title: "应结金额",
        classes: "",
        align: "center",
        visible:true
    }, {
        field: "os_datetime",
        title: "生成结算单日期",
        classes: "",
        align: "center",
        visible:true
    },{
        field: "os_state",
        title: "状态",
        classes: "",
        align: "center",
        visible:true,
        formatter: function(val, row, index) {
            var r = {
                "1": "默认已出账",
                "2": "分站已确认",
                "3": "平台已审核",
                "4": "结算完成"
            };
            return r[val];
        }
    }, {
        field: "os_datetime",
        title: "出账日期",
        classes: "",
        align: "center",
        visible:true
    },{
        field: "operate",
        title: "操作",
        width: 100,
        align: "center",
        visible:true,
        formatter: $handle.operFormatter
    }, ];

    $handle.init($grid, $form, 'os_id', 'Subsite_Settlement', 'subsite');
    var $opt = {

        // queryParams:$('#search-form').serializeJSON()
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
</script>
<script>
    $('body').on('click','#btn-export',function () {
        var os_id      = $('#os_id').val();
        var subsite_name   = $('#subsite_name').val();
        var start_datetime   = $('#start_datetime').val();
        var end_datetime   = $('#end_datetime').val();
        
        window.open(SYS.CONFIG.index_url+'?mdu=subsite&ctl=Subsite_Settlement&met=push&export=1&typ=e&os_id='+os_id+'&subsite_name='+subsite_name+'&start_datetime='+start_datetime+'&end_datetime='+end_datetime);
    });
</script>