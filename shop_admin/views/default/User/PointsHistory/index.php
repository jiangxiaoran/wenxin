<?php if (!defined('ROOT_PATH')) exit('No Permission');?>
<link rel="stylesheet" href="<?=$this->css('plugins/zTree/css/zTreeStyle/zTreeStyle', true)?>">
<script src="<?=$this->js('plugins/zTree/js/jquery.ztree.all-3.5', true)?>"></script>

<link rel="stylesheet" href="<?=$this->css('bootstrap-select', true)?>">

    <div class="page-container">
     <div class="main-content">
          <section class="content-header">
            <div class="row">
               <div class="col-sm-8">
                 
                  <ol class="breadcrumb">
                      <li>
                          <a href="javascript:;"><?=__('会员')?></a>
                      </li>
                       <li>
                          <strong><?=__('会员积分')?></strong>
                      </li>
                  </ol>
              </div>
              <div class="col-sm-4">
                  <div class="title-action pull-right">
                        <a class="btn btn-default btn-primary btn-defined" id="btn-rules"><?=__('积分规则')?></a>
                  </div>
              </div>
            </div>
             
          </section>
          

          <div class="content-wrap">
              <div class="panel panel-default panel-intro">
                
                <div class="panel-body pt-0">
                    <div class="tab-content">
                          <div class="tab-pane active">
                              <form class="form-inline title-form">
                                <div class="row">
                                    <div class="col-sm-12">
                                        <div class="form-group">
                                            <label class="form-label" for="user_id" ><?=__('会员ID')?>:</label>
                                            <input type="text" class="form-control input-text" name="user_id"   id="user_id" oninput="value=value.replace(/[^\d]/g,'')" placeholder="" autocomplete="off"  >
                                        </div>

                                        <div class="form-group">
                                            <label class="form-label" for="user_account" ><?=__('会员名称')?>:</label>
                                            <input type="text" class="form-control input-text" name="user_account"  id="user_account" placeholder="" autocomplete="off"  >
                                        </div>
                                        
                                        <div class="btn-group form-group-xy">
                                            <a class="btn btn-default btn-primary btn-defined" id="btn-search"><?=__('查询')?></a>
                                            <a class="btn btn-default btn-defined" id="btn-reset" ><?=__('重置')?></a>
                                            <a class="btn btn-default btn-defined" id="btn-refresh" ><?=__('刷新')?></a>
                                        </div>

                                    </div>
                                </div>

                              </form>
                          </div>


                          <div class="tab-pane active" style="display: block !important;">
                            <table id="table" class="text-nowrap"></table>
                          </div>
                    </div>

                </div>


              </div>
          </div>
      
    </div>
    </div>
<script type="text/javascript">
    //var points_recharge_enable = <?=Base_ConfigModel::getConfig('points_recharge_enable');?>
</script>

<script type="text/javascript">
    $(function() {
        var $grid = $("#table");
        var $form = $("#manage-form");
        var t = Public.urlParam();
        var user_account='';
        var user_id='';
        var $handle = $.extend(handle, {

            operFormatter: function(val, row, index) {
                var html_con = '<div class="operating" data-id="' + row.id + '"><a href="javascript:;" class="btn-editone" data-toggle="tooltip" title="' + __('变更用户积分') + '" data-original-title="' + __('变更用户积分') + '" data-w="400" data-h="300">' + __('变更用户积分') + '</a></div>' ;

                return html_con;
            },
            pageInitEvent(){
                $('#btn-rules').click(function(e){
                    e.preventDefault();
                    var obj = $(this);
                    var title = __('积分规则');
                    var url = SYS.CONFIG.index_url + '?ctl=Config&met=points&typ=e&menu_id=40402&config_type%5B%5D=points';

                    parent.tab.addTabItem({
                        tabid: 'User_points-rules',
                        text : title,
                        url  : url
                    });
                });
                return this;
            },
            initPageGridEvent: function() {

                $grid.on('click', '.operating .btn-editone', function (e) {

                    e.preventDefault();
                    var i = $(this).parent().data('id');
                    $handle.operate('edit', i, e);

                });
                return this;
            },
            initField: function(rowData) {
                if (rowData.id) {
                    $('#points_log_id').val(rowData.points_log_id);
                    $("input[name='points_kind_id'][value='" + rowData.points_kind_id + "']").click();
                    $("input[name='points_type_id'][value='" + rowData.points_type_id + "']").click();
                    $('#user_id').val(rowData.user_id);
                    $('#points_log_points').val(rowData.points_log_points);
                    $('#user_points').val(rowData.user_points);
                    $('#points_log_time').val(rowData.points_log_time);
                    $('#points_log_desc').val(rowData.points_log_desc);
                    $('#store_id').val(rowData.store_id);
                    $('#user_account').val(rowData.user_account);

                    //$('#' + this.$priKey).attr("readonly", "readonly");
                    //$('#' + this.$priKey).addClass('ui-input-dis');
                    this.initState();
                } else {
                    this.resetForm();
                }

                return this;
            },

            resetForm: function(t) {
                $('#points_log_id').val('');
                $("input[name='points_kind_id'][value='1']").click();
                $("input[name='points_type_id'][value='0']").click();
                $('#user_id').val('');
                $('#points_log_points').val('');
                $('#user_points').val('');
                $('#points_log_time').val('');
                $('#points_log_desc').val('');
                $('#store_id').val('');
                $("#user_account").val('');

                this.initState();

                return this;
            }
        });


        var $col_model = [
            {
                field: 'points_kind_id',
                title: __('操作类型'),
                align: 'left',
                visible:true,
                formatter: function(val, row, index) {
                    var r = {
                        "1": __("获取积分"),
                        "2": __("消费积分")
                    };
                    return r[val];
                }
            },{
                field: 'points_type_id',
                title: __('积分类型'),
                align: 'center',
                visible:true,
                formatter: function(val, row, index) {
                    var r = {
                        "1": __("会员注册"),
                        "2": __("会员登录"),
                        "3": __("商品评论"),
                        "4": __("购买商品"),
                        "5": __("管理员操作"),
                        "7": __("积分换购商品"),
                        "8": __("积分兑换优惠券")
                    };
                    return r[val];
                }

            }, {
                field: 'user_id',
                title: __('会员ID'),
                align: 'center',
                visible:true
            }, {
                field: 'user_account',
                title: __('会员名称'),
                align: 'center',
                visible:true
            },{
                field: "points_log_points",
                title: __("积分变动值"),
                align: "center",
                visible:true
            },{
                field: "user_points",
                title: __("当前积分"),
                align: "center",
                visible:true,
                formatter: function(val, row, index) {
                    return val + row.points_log_points;
                }
            },{
                field: "points_log_time",
                title: __("创建时间"),
                align: "center",
                visible:true
            },{
                field: "points_log_desc",
                title: __("描述"),
                align: "center",
                visible:true
            }];

        //if( points_recharge_enable ){
        $col_model.push({
            field: "operate",
            title: __("操作"),
            align: "center",
            visible:true,
            width:120,
            formatter:$handle.operFormatter
        })
        //}
        $handle.init($grid, $form, 'points_log_id', 'User_PointsHistory', '');
         $("#btn-search").click(function () {
             user_account=$("#user_account").val();
             user_id=$("#user_id").val();
         });

        var $opt = {
            queryParams: function(params) {
                return {
                    user_id:user_id,
                    user_account:user_account,
                    rows:params.pageSize,
                    page:params.pageNumber,
                    sidx:params.sortName,
                    sord:params.sortOrder
                }
            },
            pageSize:10,
        };
        if ($grid.length > 0) {
            $handle.initDom().initEvent().pageInitEvent().initGrid($col_model, $opt).initPageGridEvent();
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


