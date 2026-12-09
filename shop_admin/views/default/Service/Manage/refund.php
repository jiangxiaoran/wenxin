<?php if (!defined('ROOT_PATH')) exit('No Permission');?>
<?php include __DIR__ . '/_grid_boot.php'; ?>
<div class="page-container"><div class="main-content">
<section class="content-header"><ol class="breadcrumb"><li>服务中心</li><li><strong>退款管理</strong></li></ol>
<div class="explanation"><ul><li>退款独立流水，不改写历史支付成功记录；成功后冲正结算。</li></ul></div>
</section>
<div class="content-wrap"><div class="panel panel-default"><div class="panel-body">
<table id="table" class="text-nowrap"></table>
</div></div></div></div></div>
<script>
$(function () {
  var $g = $('#table');
  $g.bootstrapTable({
    url: ServiceAdmin.url('refundList'),
    sidePagination: 'server', pagination: true, pageSize: 20,
    queryParams: function (p) { return {page:p.pageNumber, rows:p.pageSize}; },
    responseHandler: function (res) {
      if (!res || res.status != 200) return {total:0, rows:[]};
      return {total: res.data.records||0, rows: res.data.items||[]};
    },
    columns: [
      {field:'id', title:'ID', width:60},
      {field:'refund_no', title:'退款单号'},
      {field:'order_id', title:'订单'},
      {field:'amount_yuan', title:'金额(元)'},
      {field:'reason', title:'原因'},
      {field:'status', title:'状态', formatter: function (v) {
        var m = {PENDING:'待审核', SUCCESS:'退款成功', REJECTED:'已拒绝', FAILED:'失败'};
        return m[v] || v;
      }},
      {field:'success_at', title:'完成时间'},
      {field:'created_at', title:'申请时间'},
      {field:'_', title:'操作', formatter: function (v,row) {
        if (row.status !== 'PENDING') return '-';
        return '<a href="javascript:;" class="btn-ok" data-id="'+row.id+'">通过</a> | <a href="javascript:;" class="btn-no" data-id="'+row.id+'">拒绝</a>';
      }}
    ]
  });
  $g.on('click', '.btn-ok', function(){
    var id=$(this).data('id');
    Public.ajaxPost(ServiceAdmin.url('refundApprove'), {id:id, force_mock:1}, function(res){
      Public.tips({type: res.status==200?3:1, content: res.msg||''});
      $g.bootstrapTable('refresh');
    });
  });
  $g.on('click', '.btn-no', function(){
    var id=$(this).data('id');
    Public.ajaxPost(ServiceAdmin.url('refundReject'), {id:id, remark:'admin reject'}, function(res){
      Public.tips({type: res.status==200?3:1, content: res.msg||''});
      $g.bootstrapTable('refresh');
    });
  });
});
</script>
