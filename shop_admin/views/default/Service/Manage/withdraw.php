<?php if (!defined('ROOT_PATH')) exit('No Permission');?>
<?php include __DIR__ . '/_grid_boot.php'; ?>
<div class="page-container"><div class="main-content">
<section class="content-header"><ol class="breadcrumb"><li>服务中心</li><li><strong>提现审核</strong></li></ol>
<div class="explanation"><ul><li>审核通过即记账打款（线下打款）；拒绝自动解冻钱包。</li></ul></div>
</section>
<div class="content-wrap"><div class="panel panel-default"><div class="panel-body">
<form class="form-inline" style="margin-bottom:10px;">
  <select class="form-control" id="status"><option value="">全部状态</option>
    <option value="PENDING">待审</option><option value="PAID">已打款</option><option value="REJECTED">已拒绝</option>
  </select>
  <a class="btn btn-primary" id="btn-search">查询</a>
</form>
<table id="table" class="text-nowrap"></table>
</div></div></div></div></div>
<script>
$(function () {
  var $g = $('#table');
  $g.bootstrapTable({
    url: ServiceAdmin.url('withdrawList'),
    sidePagination: 'server', pagination: true, pageSize: 20,
    queryParams: function (p) { return {page:p.pageNumber, rows:p.pageSize, status:$('#status').val()}; },
    responseHandler: function (res) {
      if (!res || res.status != 200) return {total:0, rows:[]};
      return {total: res.data.records||0, rows: res.data.items||[]};
    },
    columns: [
      {field:'id', title:'ID', width:60},
      {field:'withdraw_no', title:'提现单号'},
      {field:'technician_id', title:'技师'},
      {field:'amount_yuan', title:'金额(元)'},
      {field:'account_name', title:'户名'},
      {field:'account_no', title:'账号'},
      {field:'status', title:'状态'},
      {field:'created_at', title:'申请时间'},
      {field:'_', title:'操作', formatter: function (v,row) {
        if (row.status !== 'PENDING') return '-';
        return '<a href="javascript:;" class="btn-ok" data-id="'+row.id+'">通过</a> | <a href="javascript:;" class="btn-no" data-id="'+row.id+'">拒绝</a>';
      }}
    ]
  });
  $('#btn-search').on('click', function(){ $g.bootstrapTable('refresh',{pageNumber:1}); });
  $g.on('click', '.btn-ok', function(){
    var id=$(this).data('id');
    Public.ajaxPost(ServiceAdmin.url('withdrawApprove'), {id:id}, function(res){
      Public.tips({type: res.status==200?3:1, content: res.msg||''});
      $g.bootstrapTable('refresh');
    });
  });
  $g.on('click', '.btn-no', function(){
    var id=$(this).data('id');
    var remark = prompt('拒绝原因','');
    if (remark===null) return;
    Public.ajaxPost(ServiceAdmin.url('withdrawReject'), {id:id, remark:remark}, function(res){
      Public.tips({type: res.status==200?3:1, content: res.msg||''});
      $g.bootstrapTable('refresh');
    });
  });
});
</script>
