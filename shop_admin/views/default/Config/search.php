<link rel="stylesheet" href="<?=$this->css('plugins/icheck/skins/all', true)?>">
<link rel="stylesheet" href="<?=$this->css('plugins/zTree/css/zTreeStyle/zTreeStyle', true)?>">

<div class="page-container">
    <div class="main-content">

              <section class="content-header">
                     <div class="row">
                        <div class="col-sm-8">
                          
                           <ol class="breadcrumb">
							   <li>
							   <a href="javascript:;"><?=__('设置')?></a>
							    </li>
                               <li>
                                   <strong> <?=__('搜索设置')?></strong>
                               </li>
                           </ol>
                       </div>
                       <div class="col-sm-8">
                           <div class="title-action pull-right">
            

                           </div>
                       </div>
                     </div>
                 
              </section>
     <!-- 公共头部结束 -->

		<div class="row">
			<div class="col-sm-6">
				<div class="panel panel-default">
					<div class="panel-heading">
						<div class="panel-title">
                            <?=__('默认搜索')?>
                            
                        </div>
                        <div id="toolbar" class="toolbar pull-right" style="position: relative;bottom: 5px">
                           
                            <a href="javascript:;" id="btn-add" class="btn btn-default" data-w="500" data-h="200">
                                <i class="fa fa-plus" aria-hidden="true"></i>
                            </a>
                               
                        </div>

					</div>
					<div class="panel-body">

						<form method="post" enctype="multipart/form-data" id="default-search-setting-form" name="default-search-setting-form"
							  class="form-horizontal">
							<input type="hidden" name="config_type[]" value="search"/>

							<div class="form-group">
								
								<table id="table"></table>
							</div>

                    

							<div class="form-group">
								<a type="submit"
								   class="btn btn-primary btn-single btn-block"
								   id="submit-btn">
									
									<span><?=__('修改')?></span>
								</a>
							</div>
						</form>
					</div>
				</div>
			</div>

			<div class="col-sm-6">
				<div class="panel panel-default">
					<div class="panel-heading">
						<div class="panel-title"><?=__('热门搜索')?></div>
					</div>
					<div class="panel-body">
						<form role="form" method="post" enctype="multipart/form-data" id="hot-search-setting-form" name="hot-search-setting-form"
							  class="form-horizontal">
							<input type="hidden" name="config_type[]" value="search"/>
							<div class="form-group">
								<label class="col-sm-2 control-label" for="search_hot_words"><?=__('热门搜索默认词')?></label>
								<div class="col-sm-10">
									<input type="text" class="form-control" id="search_hot_words" name="search[search_hot_words]" data-role="tagsinput" value="<?=implode(',', $data['search_hot_words']['config_value'])?>" />
									<p class="help-block"><?=__('搜索默认词设置后，将显示在前台搜索框下面，前台点击时直接作为关键词进行搜索，多个关键词间请用半角逗号 "," 隔开')?>
									</p></div>
							</div>
                            
                            <!--
							<div class="form-group-separator"></div>
							<div class="form-group">
								<label class="control-label" for="tagsinput-1">Custom tag color</label>

								<script type="text/javascript">
									jQuery(document).ready(function($)
									{
										var i = -1,
											colors = ['primary', 'secondary', 'red', 'blue', 'warning', 'success', 'purple'];

										colors = shuffleArray(colors);

										$("#tagsinput-2").tagsinput({
											tagClass: function()
											{
												i++;
												return "label label-" + colors[i%colors.length];
											}
										});
									});

									// Just for demo purpose
									function shuffleArray(array)
									{
										for (var i = array.length - 1; i > 0; i--)
										{
											var j = Math.floor(Math.random() * (i + 1));
											var temp = array[i];
											array[i] = array[j];
											array[j] = temp;
										}
										return array;
									}
								</script>
								<input type="text" class="form-control" id="tagsinput-2" value="Sample tag, Another great tag, Awesome!, Every time, Different Color" />
							</div>-->

							<div class="form-group-separator"></div>

							<div class="form-group">
								<a type="submit"
								   class="btn btn-primary btn-single btn-block"
								   id="submit-btn">
									<span><?=__('修改')?></span>
								</a>
							</div>
						</form>
					</div>
				</div>
			</div>

		</div>
    </div>
</div>


<div id="dialog" style="display: none;">
    <div class="manage-edit-box">
        <div class="box-main">
            <form method="post" enctype="multipart/form-data" id="manage-form" name="manage-form">
                <input type="hidden" class="input-text form-control" name="brand_id" id="brand_id"  placeholder="<?=__('品牌编号')?>" autocomplete="off" />
               
                
                <div class="form-section">
                    <label class="input-label" for="default_search_words"><?=__('搜索显示词')?></label>
                    <input type="text" class="form-control" name="default_search_words" id="default_search_words"  placeholder="<?=__('品牌描述')?>" autocomplete="off" />
                </div>
                
                 <div class="form-section">
                    <label class="input-label" for="default_search_label"><?=__('搜索词')?></label>
                    <input type="text" class="form-control" name="default_search_label" id="default_search_label"  placeholder="<?=__('品牌名称')?>" autocomplete="off" />
                </div>


            </form>
        </div>
    </div>
</div>



<script type="text/javascript">
	var  suggest_search_data = <?=encode_json($data['suggest_search_words']['config_value'])?> ? <?=encode_json($data['suggest_search_words']['config_value'])?> : [];
</script>
<script type="text/javascript" src="<?=$this->js('controllers/config')?>" charset="utf-8"></script>
<script type="text/javascript">
	//搜索默认次
$(function ()
{
    var curIndex = suggest_search_data.length;
    var itemHandle = {
        del: function (t)
        {
            $.dialog.confirm(__("请确认是否删除？"), function ()
            {
                parent.parent.Public.tips({content: __("属性删除成功！")});

                var rowData = $('#table').bootstrapTable('getData')[t];
                console.log( rowData );

                $('#table').bootstrapTable('remove', {
                    field: 'index',
                    values: [t]
                });


                //$('#table').find('[data-index="'+ t +'"]').remove();
                    
            })
        },
         //修改、新增
        operate: function(oper, row_id,e) {
           
            if (oper == 'edit'){
                var title = __('编辑');
                var data = {
                    oper: oper,
                    rowId: row_id,
                    rowData:  $('#table').bootstrapTable('getData')[row_id],
                    callback: this.callback
                };

            }
            else
            {
                var title = __('添加');
                var data = {
                    oper: oper,
                    rowId: row_id,
                    callback: this.callback
                };
            }

            $.dialog({
                title: title,
                content: 'url:' + SYS.CONFIG.index_url + '?ctl=Config&met=searchManage',
                data: data,
                width: 500,
                height: 200,
                max: false,
                min: false,
                cache: false,
                lock: true,
                ok: function () {
                    var e = this.content,
                        o = e.oper,
                        d = e.formData(),
                        i = e.rowId;
                    if( 'edit' == o ){
                        $('table').bootstrapTable('updateRow',{
                                index:i,
                                row:d
                            }
                        );
                    } else {
                        curIndex++;
                        d.index = curIndex;
                        $('table').bootstrapTable('insertRow',{
                                index:0,
                                row:d
                            }
                        );
                    }
                    
                },
                cancel: function () {    //   点击取消执行的回掉操作
                    return !0
                }
            });
        },


        //操作项格式化，适用于有“修改、删除”操作的表格
        operFormatter: function (val, row, index )
        {	
        	var html_con = '<div style="padding:0" class="operating" data-id="' + index + '"><a href="javascript:;" class="btn-editone" data-toggle="tooltip" title="' + __('编辑') + '" data-original-title="' + __('编辑') + '">' + __('编辑') + '</a><a href="javascript:;" class="btn-delone" data-toggle="tooltip" title="' + __('删除') + '" data-original-title="' + __('删除') + '">' + __('删除') + '</a></div>';

            return html_con;
        },

        callback:function(){

        }
    };


    function initDefaultSearchWordsGrid()
    {
   
        var colModel = [{
            field: "index",
            title: "index",
            classes: "",
            align: "center",
            visible: false
        },{
            field: "default_search_words",
            title: __("搜索词"),
            classes: "",
            align: "center",
            visible: true
        }, {
            field: "default_search_label",
            title: __("搜索显示词"),
            classes: "",
            align: "center",
            visible: true
        },{
            field: "operate",
            title: __("操作"),
            align: "center",
            visible: true,
            formatter: itemHandle.operFormatter
        }];
       
        for( var i = 0; i < suggest_search_data.length; i++ ){
            suggest_search_data[i].index = i;
        }
        
        $('#table').bootstrapTable({
            data:suggest_search_data,
            columns:colModel,
            sidePagination: 'client',
            uniqueId:'index',
            idField:'index',
            
        });
        $('#table').bootstrapTable('hideLoading');

    }

    initDefaultSearchWordsGrid();


    $('#table').on("click", ".operating .btn-delone", function (t)
    {
        t.preventDefault();

        var e = $(this).parent().data("id");

        itemHandle.del(e)
    });

    $('#table').on("click", ".operating .btn-editone", function (t)
    {
        t.preventDefault();

        var e = $(this).parent().data("id");

        itemHandle.operate('edit',e,t);
    });


    $('#btn-add').click(function( t ){
        t.preventDefault();
        itemHandle.operate('add',null,t)
    })



    if ($('#default-search-setting-form').length > 0)
    {
        $('#default-search-setting-form').on("click", "a#submit-btn", function (e)
        {
            $.dialog.confirm(__('修改立马生效,是否继续？'), function ()
                {
                    var por = $('#table').bootstrapTable('getData');
                    var default_search_rows = {};

                    $.each(por,function(name, value){
                        var array = {};
                        array['default_search_label'] = value.default_search_label;
                        array['default_search_words'] = value.default_search_words;
                        //array['default_search_words_id']  = $(value.operate).data('id');
                        default_search_rows[name] = array;
                    });

                    var params = {
                        "config_type[]": 'search',
                        "search[suggest_search_words]": default_search_rows,
                    };

                    Public.ajaxPost(SYS.CONFIG.index_url + '?ctl=Config&met=edit&typ=json', params, function (data)
                    {
                        if (data.status == 200)
                        {
                            parent.Public.tips({content: __('修改操作成功！')});
                        }
                        else
                        {
                            parent.Public.tips({type: 1, content: data.msg || __('操作无法成功，请稍后重试！')});
                        }
                    });
                },
                function ()
                {
                });
        });
    }
});
</script>