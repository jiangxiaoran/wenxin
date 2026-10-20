<link rel="stylesheet" href="<?=$this->css('plugins/icheck/skins/all', true)?>">
<link rel="stylesheet" href="<?=$this->css('plugins/zTree/css/zTreeStyle/zTreeStyle', true)?>">

<div class="page-container">
    <div class="main-content">

              <section class="content-header">
                     <div class="row">
                        <div class="col-sm-8">
                          
                           <ol class="breadcrumb">
                 <li>
                 <a href="javascript:;"><?=__('商家入驻')?></a>
                  </li>
                               <li>
                                   <strong> <?=__('入驻费用模板')?></strong>
                               </li>
                           </ol>
                       </div>
                       <div class="col-sm-8">
                           <div class="title-action pull-right">
            

                           </div>
                       </div>
                     </div>
                     <div class="panel-heading">
                    <div class="panel-lead"></div>
                    <ul class="nav nav-tabs">
                        <li id="tab-all" class="tab <?php if($data['id']==1){echo 'active';}?>"><a href="#tab-all-content" data-toggle="tab" aria-expanded="true"><?=__('供应商入驻')?></a></li>
                        <li id="tab-verify" class="tab <?php if($data['id']==2){echo 'active';}?>" ><a href="#tab-verify-content" data-toggle="tab" aria-expanded="false"><?=__('经销商入驻')?></a></li>
                        
                    </ul>
                </div>
              </section>
     <!-- 公共头部结束 -->

    <div class="row" style="display: flex;
 flex-wrap: wrap;
 height: 100%;">
      <div class="col-sm-6" style="width: 100%;
 margin-bottom: 180px;">
        <div class="panel panel-default">
          <div class="panel-heading">
            <div class="panel-title">
                            <?=__('服务费设置')?>
                            
                        </div>
                       

          </div>

          <div class="panel-body">

            <form method="post" enctype="multipart/form-data" id="default-search-setting-form" name="default-search-setting-form"
                class="form-horizontal">
              

              <div class="form-group">
                
                <table id="table" class="text-nowrap table table-hover"></table>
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


    
      <div class="col-sm-6" style="width: 100%;
 margin-bottom: 180px;">
        <div class="panel panel-default">
          <div class="panel-heading">
            <div class="panel-title">
                            <?=__('保证金设置')?>
                            
                        </div>
                       

          </div>
          <div class="panel-body">

            <form method="post" enctype="multipart/form-data" id="default-search-setting-form1" name="default-search-setting-form1"
                class="form-horizontal">
              

              <div class="form-group">
                
                <table id="table1" class="text-nowrap table table-hover"></table>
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
     

      
      <div class="col-sm-6" style="width: 100%;
 margin-bottom: 180px;">
        <div class="panel panel-default">
          <div class="panel-heading">
            <div class="panel-title">
                            <?=__('提点设置')?>
                            
                        </div>
                       

          </div>
          <div class="panel-body">

            <form method="post" enctype="multipart/form-data" id="default-search-setting-form2" name="default-search-setting-form2"
                class="form-horizontal">
              

              <div class="form-group">
                
                <table id="table2" class="text-nowrap table table-hover"></table>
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

    
    
</div>






<script type="text/javascript">

  var suggest_search_data = <?=encode_json($data['items'])?> ? <?=encode_json($data['items'])?> : [];
  var lab = <?=encode_json($data['lab'])?>;
  
  var lab1 = <?=encode_json($data['lab1'])?>;
 
  var lab2 = <?=encode_json($data['lab2'])?>;
  var business_category_row  = <?=encode_json($data['business_category_row'])?>;
  var shop_type = <?= $data['id']?>;
</script>
<script type="text/javascript" src="<?=$this->js('controllers/config')?>" charset="utf-8"></script>
<script type="text/javascript">
  //搜索默认次
$(function ()
{
    var curIndex = suggest_search_data.length;
  


    function initDefaultSearchWordsGrid()
    {
   
        var colModel = lab
       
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


    function initDefaultSearchWordsGrid1()
    {
   
        var colModel = lab1
       
        for( var i = 0; i < suggest_search_data.length; i++ ){
            suggest_search_data[i].index = i;
        }
        
        $('#table1').bootstrapTable({
            data:suggest_search_data,
            columns:colModel,
            sidePagination: 'client',
            uniqueId:'index',
            idField:'index',
            
        });
        $('#table1').bootstrapTable('hideLoading');

    }

    initDefaultSearchWordsGrid1();

    function initDefaultSearchWordsGrid2()
    {
   
        var colModel = lab2
       
        for( var i = 0; i < suggest_search_data.length; i++ ){
            suggest_search_data[i].index = i;
        }
        
        $('#table2').bootstrapTable({
            data:suggest_search_data,
            columns:colModel,
            sidePagination: 'client',
            uniqueId:'index',
            idField:'index',
            
        });
        $('#table2').bootstrapTable('hideLoading');

    }

    initDefaultSearchWordsGrid2();

   

   

  
    //服务费
    $("#table").on('dblclick','td',function(e){
        var index = $(this).index()-1;
        var index_str = 'business_category_fw'+index;
        var e = $(this).parent().data("index");
        var text="<input type='text' class='set-price' row-id='"+e+"' id='"+index_str+"'/>";
        $(this).html(text);
    });

    //保证金
    $("#table1").on('dblclick','td',function(e){
        var index = $(this).index()-1;
        var index_str = 'business_category_bz'+index;
        var e = $(this).parent().data("index");
        var text="<input type='text' class='set-price' row-id='"+e+"' id='"+index_str+"'/>";
        $(this).html(text);
    });

    //提点
    $("#table2").on('dblclick','td',function(e){
        var index = $(this).index()-1;
        var index_str = 'business_category_td'+index;
        var e = $(this).parent().data("index");
        var text="<input type='text' class='set-price' row-id='"+e+"' id='"+index_str+"'/>";
        $(this).html(text);
    });

    $(document).on('blur','.set-price',function(e){
        var rowid = $(this).attr('row-id');
        var name = $(this).attr('id');
        var text= $(this).val();
        $(this).parent().html(text);
        $('#table').bootstrapTable('updateCell', {
              index: rowid,
              field: name,
              value: text
        })

    })

    $('.tab').on('click',function(e){
        var id = $(this).attr('id');
        if(id=='tab-all'){
            id = 1
        }
        if(id=='tab-verify'){
            id = 2
        }
        window.location.href  = SYS.CONFIG.index_url+'?mdu=&ctl=Store_Base&met=template&typ=e&menu_id=30605&id='+id;
    })


    if ($('#default-search-setting-form').length > 0)
    {
        $('#default-search-setting-form').on("click", "a#submit-btn", function (e)
        {
            $.dialog.confirm(__('修改立马生效,是否继续？'), function ()
                {
                    var por = $('#table').bootstrapTable('getData');
                    var default_search_rows = {};
                    console.log(por);
                    console.log(business_category_row);
                    $.each(por,function(name, value){
                        var array = {};
                        $.each(business_category_row,function(i,v){
                            var key = 'business_category_fw'+i;
                            array[v] = value[key];
                        }) 
                        array['store_category'] = value['store_category'];
                        default_search_rows[name] = array;
                    });

                    var params = {
                        "rows": default_search_rows,
                    };
                    console.log(params);
                    Public.ajaxPost(SYS.CONFIG.index_url + '?ctl=Store_Base&met=editTemplate&typ=json&price_type=1&shop_type='+shop_type, params, function (data)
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

    if ($('#default-search-setting-form1').length > 0)
    {
        $('#default-search-setting-form1').on("click", "a#submit-btn", function (e)
        {
            $.dialog.confirm(__('修改立马生效,是否继续？'), function ()
                {
                    var por = $('#table1').bootstrapTable('getData');
                    var default_search_rows = {};
                    console.log(por);
                    console.log(business_category_row);
                    $.each(por,function(name, value){
                        var array = {};
                        $.each(business_category_row,function(i,v){
                            var key = 'business_category_bz'+i;
                            array[v] = value[key];
                        }) 
                        array['store_category'] = value['store_category'];
                        default_search_rows[name] = array;
                    });

                    var params = {
                        "rows": default_search_rows,
                    };
                    console.log(params);
                    Public.ajaxPost(SYS.CONFIG.index_url + '?ctl=Store_Base&met=editTemplate&typ=json&price_type=2&shop_type='+shop_type, params, function (data)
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

    if ($('#default-search-setting-form2').length > 0)
    {
        $('#default-search-setting-form2').on("click", "a#submit-btn", function (e)
        {
            $.dialog.confirm(__('修改立马生效,是否继续？'), function ()
                {
                    var por = $('#table2').bootstrapTable('getData');
                    var default_search_rows = {};
                    console.log(por);
                    console.log(business_category_row);
                    $.each(por,function(name, value){
                        var array = {};
                        $.each(business_category_row,function(i,v){
                            var key = 'business_category_td'+i;
                            array[v] = value[key];
                        }) 
                        array['store_category'] = value['store_category'];
                        default_search_rows[name] = array;
                    });

                    var params = {
                        "rows": default_search_rows,
                    };
                    console.log(params);
                    Public.ajaxPost(SYS.CONFIG.index_url + '?ctl=Store_Base&met=editTemplate&typ=json&price_type=3&shop_type='+shop_type, params, function (data)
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