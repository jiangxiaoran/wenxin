<?php if (!defined('ROOT_PATH')) {exit('No Permission');}?>
<link rel="stylesheet" href="<?=$this->css('bootstrap-select', true)?>">
<style type="text/css">
    body {
        background-color: #fff;
        min-width: 200px;
    }
</style>
<div id="manage-wrap">
    <div class="manage-edit-box">
        <div class="box-main">
            <form method="post" enctype="multipart/form-data" id="manage-form" name="manage-form">
                <input type="hidden" class="form-control" name="subsite_id" id="subsite_id"  placeholder="<?=__('ID')?>" autocomplete="off" />
               
                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="subsite_name"><?=__('分站名称：')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="subsite_name" id="subsite_name"  placeholder="<?=__('分站名称')?>" autocomplete="off" required />
                    </div>
                    
                </div>
       <!--          <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="subsite_domain"><?=__('分站域名：')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="subsite_domain" id="subsite_domain"  placeholder="<?=__('分站域名')?>" autocomplete="off" />
                    </div>
                    
                </div> -->

                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="subsite_domain"><?=__('分站管理员：')?></label>

                    <div class="col-8">
                        <select class="selectpicker form-control" id="user_id" name="user_id">
                            <option value="" >请选择管理员</option>
                        <?php foreach ($data as $key => $row ) { ?>
                            <option value="<?=$row['user_id']?>" <?php if( $row['subsite_id'] == i('subsite_id')){ echo "selected";  } ?>><?=$row['user_account']?></option>
                        <?php } ?>
                        </select>

                        
                    </div>
                    
                </div>
        

                <!-- <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="subsite_participation_fee"><?=__('加盟费：')?></label>

                    <div class="col-8">
                        <input type="text" class="form-control" name="subsite_participation_fee" id="subsite_participation_fee"  placeholder="<?=__('分站加盟费')?>" autocomplete="off" />
                    </div>
                </div>

                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="subsite_end_time"><?=__('结束时间：')?></label>

                    <div class="col-8">
                        <input type="text" class="form-control" name="subsite_end_time" id="subsite_end_time"  placeholder="<?=__('结束时间')?>" autocomplete="off" />
                    </div>
                </div> -->
              
                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="subsite_commission_rate"><span style="color:red">*</span><?=__('分佣比例：')?></label>

                    <div class="col-8">
                        
                        <div class="input-group">
                            <input type="text" class="form-control" name="subsite_commission_rate" id="subsite_commission_rate"  placeholder="<?=__('分佣比例')?>" autocomplete="off" required />
                            <span class="input-group-btn">
                                <button class="btn" type="button">%</button>
                            </span>
                        </div>

                    </div>
                </div>

                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="subsite_settle_circle"><span style="color:red">*</span><?=__('结算周期：')?></label>

                    <div class="col-8">
                        <div class="input-group">
                            <input type="text" class="form-control" name="subsite_settle_circle" id="subsite_settle_circle"  placeholder="<?=__('结算周期')?>" autocomplete="off" required />
                            <span class="input-group-btn">
                                <button class="btn" type="button">天</button>
                            </span>
                        </div>
                    </div>
                </div>

                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="subsite_enable"  title="是否启用" data-toggle="tooltip">是否启用：</label>
                    <div class="col-8">
                        <div class="switch">
                            <input name="subsite_enable" id="subsite_enable" type="checkbox" value="1"  data-on-text="是" data-off-text="否">
                        </div>
                    </div>
                    
                </div>

                

                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="subsite_is_hot"  title="是否推荐" data-toggle="tooltip">是否推荐：</label>
                    <div class="col-8">
                        <div class="switch">
                            <input name="subsite_is_hot" id="subsite_is_hot" type="checkbox" value="1"  data-on-text="是" data-off-text="否">
                        </div>
                    </div>
                    
                </div>

            </form>
        </div>
    </div>
</div>
<script src="<?=$this->js('bootstrap-select', true)?>"></script>
<script src="<?=$this->js('bootstrap-select-zh_CN', true)?>"></script>
<script type="text/javascript" src="<?= $this->js('plugins/plupload/plupload.full.min', true) ?>"></script>
<script type="text/javascript" src="<?= $this->js('img-upload') ?>"></script>
<!-- <script src="<?=$this->js('modules/subsite/subsite_list')?>"></script> -->

<script type="text/javascript">
     $(function() {
    var $grid = $("#table");
    var $form = $("#manage-form");
    var $handle = $.extend(handle, {
        operFormatter : function (val, row, index){
            var html_con = '<div class="operating" data-id="' + row.id + '"><a href="javascript:;" class="btn-editone" data-w="700" data-toggle="tooltip" title="编辑" data-original-title="编辑">编辑</a><a href="javascript:;" class="btn-delone" data-w="700" data-toggle="tooltip" title="删除" data-original-title="删除">删除</a></div>';
            return html_con;
        },
        hotFormatter: function(e, t, i, f ) {

                r = __(0 == e ? '否' : '是'),
                o = 0 == e ? 'label-default' : 'label-success';

            return '<span class="label ' + o + ' set-status" data-enable="' + e + '" data-id="' + t.id + '" data-name="' + f + '" >' + r + '</span>';
        },

        initDom: function() {
            return this;
        },

        initGridEvent: function() {

            $grid.on('click', '.operating .btn-editone', function(e) {
            
                e.preventDefault();
                var i = $(this).parent().data('id');
                $handle.operate('edit', i, e);
            });

            $grid.on('click', '.operating .btn-delone:not(.disabled)', function(e) {
                e.preventDefault();
                var i = $(this).parent().data('id');
                $handle.del(i + '',e);
            });

            //点击区域选择
            $grid.on("click",".add-area-chosebox",function(){
                var obj = $(this);

                var id = obj.data('id');

                var gridData = $handle.getGridData();
                console.log( gridData );

                var all_ids = [];

                for(var i in gridData)
                {
                    if(i != id && gridData[i].subsite_city_ids)
                    {
                        for(var j = 0; j<gridData[i].subsite_city_ids.length; j++)
                        {
                            all_ids.push(gridData[i].subsite_city_ids[j]);

                        }
                    }
                }

                var rowData = gridData[id];
                var areaid = rowData.subsite_city_ids;

                var option = {
                    allareaid: all_ids,
                    areaid:areaid,
                    isScroll:true,                  //是否阻止滚动
                    fnYesBack:function(data){
                        console.log( data );
                        var subsite_item_city_ids = '';
                        for (var x=0; x<data.id.length; x++)
                        {
                            subsite_item_city_ids += data.id[x][1];
                            subsite_item_city_ids += ',';
                        }
                        // 兼容处理，只有空的时候为字符串"1,"
                        if (subsite_item_city_ids === '1,'){
                            data = {
                                NameinJson: [],
                                id        : [],
                                idinJson  : []
                            }
                            subsite_item_city_ids = "";
                        }

                        //涉及到操作，全部重绘
                        $handle.$curRow = rowData['irow']

                        rowData['operate'] = null;
                        rowData['subsite_city_ids'] = data.id;
                        //rowData['subsite_item_city_name'] = data.NameinJson;

                        $grid.bootstrapTable("updateByUniqueId", {id:id, row:rowData});

                        Public.ajaxPost($handle.$url.editCity, {'id':id, 'subsite_item_city_ids':subsite_item_city_ids, 'subsite_city_ids':data.id,subsite_item_city_ifall_ids:data.ifall,subsite_item_city_name:data.NameinJson});
                    }
                };
               
                obj.areaSelection(option);
            });

            $grid.on('click', '.set-status:not(.disabled)', function(e) {
                e.stopPropagation(), e.preventDefault();
                var i = $(this).data('id'),
                    n = Number(!$(this).data('enable')),
                    r = $(this).data('name');
                $handle.setStatus(i, r, n);
            });


            $grid.on('click', '.set-user:not(.ui-icon-disabled)', function (e)
            {
                e.stopPropagation();
                e.preventDefault();

                var that = $(this);
                var id = $(this).data('id');
                var subsite_id = $(this).data('subsite-id');
                var callback = $handle.setUser;

                var w = $(window).width() * 0.8;
                var h = $(window).height() * 0.8;

                var url   = SYS.CONFIG.index_url + '?mdu=subsite&ctl=Subsite_User&met=get&typ=e&subsite_id=' + subsite_id;

                $.dialog({
                    title: __('设置分站管理员'),
                    content: 'url:' + url,
                    data: {'user_id': id, 'subsite_ids':subsite_id},
                    width: 400,
                    height: 200,
                    max: true,
                    min: false,
                    cache: false,
                    lock: true,
                    ok:function () {
                        var e = this.content;
                        if (callback && "function" == typeof callback) {
                        
                            callback(subsite_id, e.user_id);
                        }
                    }
                });
            });


            return this;
        },
        setUser: function (subsite_id,user_id ) {
            var url = sprintf("%s?mdu=%s&ctl=%s&met=%s&typ=json", SYS.CONFIG.index_url, 'subsite','Subsite_Base', 'editUser');
            Public.ajaxPost(url, {subsite_id:subsite_id,user_id:user_id}, function (res)
            {
                if (res && res.status == 200)
                {
                    Public.tips({content: res.msg});
                    $grid.bootstrapTable("updateByUniqueId", {id:res.data.subsite_id, row:res.data});
                }
                else
                {
                    Public.tips({type: 1, content: res.msg});
                }
            });
        },
        initField: function(rowData) {
            if (rowData.id) {
                $('#subsite_id').val(rowData.subsite_id);
                $('#subsite_parent_id').val(rowData.subsite_parent_id);
                $('#subsite_name').val(rowData.subsite_name);
                $('#subsite_domain').val(rowData.subsite_domain);
                $('#subsite_city_ids').val(rowData.subsite_city_ids);
                $('#subsite_logo').val(rowData.subsite_logo);
                $('#subsite_copyright').val(rowData.subsite_copyright);
                $('#subsite_template').val(rowData.subsite_template);
                $('#subsite_wap_template').val(rowData.subsite_wap_template);

                $('#subsite_enable').bootstrapSwitch('state', rowData.subsite_enable);
                $('#subsite_is_hot').bootstrapSwitch('state', rowData.subsite_is_hot);

                $('#subsite_title').val(rowData.subsite_title);
                $('#subsite_keywords').val(rowData.subsite_keywords);
                $('#subsite_description').val(rowData.subsite_description);
                $('#subsite_des').val(rowData.subsite_des);

                $('#subsite_commission_rate').val(rowData.subsite_commission_rate);
                $('#subsite_participation_fee').val(rowData.subsite_participation_fee);
                $('#subsite_settle_circle').val(rowData.subsite_settle_circle);
                $('#subsite_end_time').val(rowData.subsite_end_time);


                //$('#' + this.$priKey).attr("readonly", "readonly");
                //$('#' + this.$priKey).addClass('ui-input-dis');
                this.initState();
            } else {
                this.resetForm();
            }

            return this;
        },


        nameJson : function(data) {

            var nameJson = '';
            for (var y=0; y<data.length; y++)
            {
                if(data[y].ifAll)
                {
                    data[y].ifAll = 1;
                }
                else
                {
                    data[y].ifAll = 0;
                }

                var name = data[y];
                if(name.ifAll)
                {
                    nameJson += name.provinces;
                    nameJson += ';';
                }
                else
                {
                    nameJson += name.provinces;
                    nameJson += '(';

                    for(var z=0; z<name.citys.length; z++ )
                    {
                        nameJson += name.citys[z];
                        nameJson += ',';
                    }
                    nameJson += ');';
                }
            }

            return nameJson;

        },

        //添加地区点击按钮

        showIDSmatter : function (val, row, index)
        {

            var nameJson = '请选择地区';
            if(val && val.length > 0)
            {
                nameJson = $handle.nameJson(val);
            }

            var html = '<a class="add-area-chosebox" href="javascript:void(0)" style="word-wrap:break-word;white-space:pre-wrap;" data-id="' + row.id + '" >'+nameJson+'</a>';
            return html;
        },

        resetForm: function(t) {
            $('#subsite_id').val('');
            $('#subsite_parent_id').val('');
            $('#subsite_name').val('');
            $('#subsite_domain').val('');
            $('#subsite_city_ids').val('');
            $('#subsite_logo').val('');
            $('#subsite_copyright').val('');
            $('#subsite_template').val('');
            $('#subsite_enable').bootstrapSwitch('state', 1);
            $('#subsite_is_hot').bootstrapSwitch('state', 0);

            $('#subsite_title').val('');
            $('#subsite_keywords').val('');
            $('#subsite_description').val('');
            $('#subsite_des').val('');

            $('#subsite_commission_rate').val('');
            $('#subsite_participation_fee').val('');
            $('#subsite_settle_circle').val('');
            $('#subsite_end_time').val('');

            this.initState();

            return this;
        }
    });

    var $col_model = [
        {
            field: 'subsite_id',
            title:'站点ID',
            align: 'left',
            visible:true,
        },
        {
            field: 'subsite_name',
            title:'分站名称',
            align: 'center',
            visible:true,
            
        },
        {
            field: 'subsite_domain',
            title: '域名前缀',
            align: 'center',
            visible:false
        },
        {
            field: 'subsite_item_city_name',
            title:'分站绑定地区',
            align: 'center',
            visible:true,
            formatter:$handle.showIDSmatter

        },
        {
            field: 'user_id',
            title: '管理员',
            align: 'center',
            visible:true,
            formatter: function(val,row,index){
                var text = '设置管理员'
                if( row.user_account ){
                    text = row.user_account;
                }
                var cls = 'label-success';

                return '<span class="set-user label ' + cls + '" data-subsite-id="' + row.subsite_id + '" data-id="' + row.user_id + '">' + text + '</span>';
            }
        },
        {
            field: 'subsite_enable',
            title: '分站状态',
            align: 'center',
            visible:true,
            formatter: $handle.statusFormatter  
        },
        {
            field: 'subsite_is_hot',
            title: '热门分站',
            align: 'center',
            visible:true,
            formatter: $handle.hotFormatter  
        },
        {
            field: 'operate',
            title: '操作',
            align: 'center',
            width: 120,
            visible:true,
            formatter:$handle.operFormatter//按钮
        }];

    $handle.init($grid, $form, 'subsite_id', 'Subsite_Base', 'subsite');
    var $opt = {
        sortName:'subsite_is_hot',
        sortOrder:'DESC',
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