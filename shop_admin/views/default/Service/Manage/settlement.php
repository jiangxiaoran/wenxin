<?php if (!defined('ROOT_PATH')) exit('No Permission');?>
<?php include __DIR__ . '/_grid_boot.php'; ?>
<div class="page-container"><div class="main-content">
<section class="content-header"><ol class="breadcrumb"><li>服务中心</li><li><strong>结算单</strong></li></ol>
<div class="explanation"><ul><li>用户确认完成后自动生成结算并入账技师钱包；退款成功会冲正结算差额。</li></ul></div>
</section>
<div class="content-wrap"><div class="panel panel-default"><div class="panel-body">
<table id="table" class="text-nowrap"></table>
</div></div></div></div></div>
<script>
$(function () {
  $('#table').bootstrapTable({
    url: ServiceAdmin.url('settlementList'),
    sidePagination: 'server', pagination: true, pageSize: 20,
    queryParams: function (p) { return {page: p.pageNumber, rows: p.pageSize}; },
    responseHandler: function (res) {
      if (!res || res.status != 200) return {total:0, rows:[]};
      return {total: res.data.records||0, rows: res.data.items||[]};
    },
    columns: [
      {field:'id', title:'ID', width:60},
      {field:'settlement_no', title:'结算单号'},
      {field:'order_id', title:'订单ID'},
      {field:'technician_id', title:'技师ID'},
      {field:'settle_yuan', title:'技师应结(元)'},
      {field:'platform_yuan', title:'平台(元)'},
      {field:'status', title:'状态'},
      {field:'settled_at', title:'结算时间'}
    ]
  });
});
</script>
