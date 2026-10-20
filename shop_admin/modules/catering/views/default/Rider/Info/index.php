<?php if (!defined('ROOT_PATH')) exit('No Permission');?>
<link rel="stylesheet" href="<?=$this->css('zoomify.min', true)?>">
<div class="page-container">
    <div class="main-content">
        <section class="content-header">
            <div class="row">
                <div class="col-sm-4">

                    <ol class="breadcrumb">
                        <li>
                            <a href="javascript:;"><?=__('外卖')?></a>
                        </li>
                        <li>
                            <strong><?=__('骑手管理')?></strong>
                        </li>
                    </ol>
                </div>
                <div class="col-sm-8">
                    <div class="title-action pull-right">

                    </div>
                </div>
            </div>

        </section>

        <div class="content-wrap">
            <div class="panel panel-default panel-intro pt-0">
                <div class="panel-heading" style="height: 53px;line-height: 53px;" >
                    <div class="panel-lead"></div>
                    <ul class="nav nav-tabs">
                        <li id="tab-all" class="active"><a href="#tab-all-content" class="tab-all" data-toggle="tab" aria-expanded="true"><?=__('所有骑手')?></a></li>
                        <li id="tab-verify" class="" ><a href="#tab-verify-content" data-toggle="tab" aria-expanded="false"><?=__('待认证骑手')?></a></li>
                        <li id="tab-cat" class=""><a href="#tab-cat-content" data-toggle="tab" aria-expanded="false"><?=__('已认证骑手')?></a></li>
                    </ul>
                </div>
                <div class="panel-body">
                    <div class="tab-content">
                        <div class="tab-pane active" id="tab-all-content" >
                            <form class="form-inline title-form">
                                <div class="row">
                                    <div class="col-sm-12">
                                        <div class="form-group">
                                            <label class="form-label" for="user_id"><?=__('用户ID')?>:</label>
                                            <input type="text" class="form-control input-text" name="user_id" oninput="value=value.replace(/[^\d]/g,'')" placeholder="" autocomplete="off"  >
                                        </div>

<!--                                        <div class="form-group">-->
<!--                                            <label class="form-label" for="user_account">--><?//=__('用户名')?><!--:</label>-->
<!--                                            <input type="text" class="form-control input-text" name="user_account" placeholder="" autocomplete="off"  >-->
<!--                                        </div>-->

                                        <div class="btn-group form-group-xy">
                                            <a class="btn btn-default btn-primary btn-defined" id="btn-search"><?=__('查询')?></a>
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
<script src="<?=$this->js('plugins/zoomify.min', true)?>"></script>
<script>
    $(function() {
        var $grid = $("#table");
        var $form = $("#manage-form");
        var $handle = $.extend(handle, {
            //修改状态
            cert: function (userId,riderCertification)
            {
                $.dialog.confirm(__('请确认是否更改状态？'), function ()
                {
                    var send_data = {
                        user_id : userId,
                        rider_certification : riderCertification
                    }
                    Public.ajaxPost(SYS.CONFIG.index_url + '?mdu=catering&ctl=Rider_Info&met=cert&typ=json', send_data, function (data)
                    {
                        if (data && data.status == 200)
                        {
                            parent.Public.tips({content: __('状态修改成功！')});
                            $grid.bootstrapTable("updateByUniqueId", {id:data.data.user_id, row:data.data});
                        }
                        else
                        {
                            parent.Public.tips({type: 1, content: __('状态修改失败！') + data.msg});
                        }
                    });
                });

            },
            imageFormatter:function(val, row, index) {
                if(val){
                    return '<img src="' + val + '"  style="width:35px;" />';
                }else{
                    return '';
                }

            },

            initEvent: function() {
                var t = this;

                //所有
                $('#tab-all').click(function(e){
                    e.preventDefault();
                    t.$priKey = 'user_id';
                    t.$searchForm = $('#tab-all-content').find('.search-form');
                    t.loadGrid( $col_model ,{
                        pageNumber: 1,
                        url:SYS.CONFIG.index_url + '?mdu=catering&ctl=Rider_Info&met=lists&typ=json',
                    })
                });

                //等待' + __('审核') + '
                $('#tab-verify').click(function(e){
                    e.preventDefault();
                    t.$priKey = 'user_id';
                    handle.loadGrid( $col_model,{
                        pageNumber: 1,
                        url:SYS.CONFIG.index_url + '?mdu=catering&ctl=Rider_Info&met=lists&typ=json&rider_certification=2',
                    })
                });

                //
                $('#tab-cat').click(function(e){
                    e.preventDefault();
                    t.$priKey = 'user_id';
                    handle.loadGrid( $col_model,{
                        pageNumber: 1,
                        url:SYS.CONFIG.index_url + '?mdu=catering&ctl=Rider_Info&met=lists&typ=json&rider_certification=1',
                    })
                });
                return this;
            },
            initGridEvent:function(){
                var e = this.$grid,
                    t = this;
                $grid.on('click', '.ui-label-default.set-state:not(.ui-icon-disabled)', function (e)
                {
                    e.stopPropagation();
                    e.preventDefault();
                    var id = $(this).data('id'),
                        is_enable = Number($(this).data('state')),
                        name = $(this).data('name');
                    $handle.cert(id, is_enable);
                });

                //刷新
                $('#btn-refresh').click(function( e ){
                    e.preventDefault();
                    t.refreshGrid({});
                });
                //搜索
                $('#btn-search').click(function( e ){
                    e.preventDefault();
                    var form = $(this).parents('form');
                    var queryConditions = form.serializeJSON();
                    var param = {query:queryConditions};
                    t.refreshGrid(param);
                });
                return this;
            }
        });


        var $col_model = [
            {
                field: 'user_id',
                title: __('用户id'),
                align: 'left',
                sortable:false,
                order:'asc',
                visible:true
            },{
                field: 'user_account',
                title: __('用户名'),
                align: 'center',
                sortable:false,
                order:'asc',
                visible:true
            },{
                field: 'user_avatar',
                title: __('用户头像'),
                align: 'center',
                visible:true,
                formatter:$handle.imageFormatter
            },
            {
                field: "rider_realname",
                title: __("真实姓名"),
                align: "center",
                sortable:false,
                order:'asc',
                visible:true
            },
            {
                field: "rider_identity_no",
                title: __("身份证号"),
                align: "center",
                sortable:false,
                order:'asc',
                visible:true
            },{
                field: "rider_idcard_front",
                title: __("身份证正照片"),
                align: "center",
                sortable:false,
                order:'asc',
                visible:true,
                formatter:$handle.imageFormatter
            },{
                field: "rider_idcard_back",
                title: __("身份证反照片"),
                align: "center",
                sortable:false,
                order:'asc',
                visible:true,
                formatter:$handle.imageFormatter
            },{
                field: "rider_idcard_self",
                title: __("手持身份证照"),
                align: "center",
                sortable:false,
                order:'asc',
                visible:true,
                formatter:$handle.imageFormatter
            },{
                field: 'rider_certification',
                title: __('骑手认证'),
                align: 'center',
                sortable:false,
                order:'asc',
                visible:true,
                formatter:function(val, row, index){
                    var r = {
                        "0": '<span class="" data-name="' + "rider_certification" + '" data-enable="' + val + '" data-state="0" data-id="' + row.id + '">未认证</span>',
                        "1": '<span class="set-state ui-label ui-label-success" data-name="' + "rider_certification" + '" data-enable="' + val + '" data-state="1" data-id="' + row.id + '">已认证</span>',
                        "2": '<span class="set-state ui-label ui-label-default" data-name="' + "rider_certification" + '" data-enable="' + val + '" data-state="1" data-id="' + row.id + '">待审核</span>',
                        "3": '<span class="" data-name="' + "rider_certification" + '" data-enable="' + val + '" data-state="4" data-id="' + row.id + '">认证不通过</span>',
                    };
                    return r[val];
                }
            }
        ];
        $handle.init($grid, $form, 'user_id', 'Rider_Info', 'catering');
        var $opt = {
            onResetView: function(data) {
              $('#table img').zoomify();
            }
        };
        $handle.initEvent().initDom().initGrid($col_model, $opt).initGridEvent();

    });
</script>
