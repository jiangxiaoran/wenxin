<?php if (!defined('ROOT_PATH')) exit('No Permission');?>
<?php include __DIR__ . '/_grid_boot.php'; ?>
<div class="page-container"><div class="main-content">
<section class="content-header"><ol class="breadcrumb"><li>服务中心</li><li><strong>标准增项</strong></li></ol>
<div class="explanation"><ul><li>增项单价由平台配置，技师现场不可改价；可按服务项目筛选。</li></ul></div>
</section>
<div class="content-wrap"><div class="panel panel-default"><div class="panel-body">
<form class="form-inline" style="margin-bottom:10px;" id="f">
  <input class="form-control" name="service_id" id="service_id" placeholder="服务ID">
  <a class="btn btn-primary" id="btn-search">查询</a>
  <a class="btn btn-default" id="btn-add">新增增项</a>
</form>
<table id="table" class="text-nowrap"></table>
</div></div></div></div></div>
<script>
$(function () {
  var $g = $('#table');
  $g.bootstrapTable({
    url: ServiceAdmin.url('addonList'),
    sidePagination: 'server', pagination: true, pageSize: 20,
    queryParams: function (p) { return {page:p.pageNumber, rows:p.pageSize, service_id:$('#service_id').val()}; },
    responseHandler: function (res) {
      if (!res || res.status != 200) return {total:0, rows:[]};
      return {total: res.data.records||0, rows: res.data.items||[]};
    },
    columns: [
      {field:'id', title:'ID', width:60},
      {field:'service_id', title:'服务ID'},
      {field:'addon_name', title:'增项'},
      {field:'unit_price_yuan', title:'单价(元)'},
      {field:'unit_name', title:'单位'},
      {field:'status', title:'状态'},
      {field:'sort_order', title:'排序'}
    ]
  });
  $('#btn-search').on('click', function(){ $g.bootstrapTable('refresh',{pageNumber:1}); });
  $('#btn-add').on('click', function(){
    var sid = prompt('服务ID'); if(!sid) return;
    var name = prompt('增项名称'); if(!name) return;
    var price = prompt('单价(元)', '10'); if(price===null) return;
    Public.ajaxPost(ServiceAdmin.url('addonSave'), {
      service_id:sid, addon_name:name, unit_price:price, unit_name:'次', status:'ENABLED', sort_order:0
    }, function(res){
      Public.tips({type: res.status==200?3:1, content: res.msg||''});
      $g.bootstrapTable('refresh');
    });
  });
});
</script>
